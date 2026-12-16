<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class AuthController extends Controller
{
    // Show login page
    public function login()
    {
        return view('login');
    }

    // Authenticate email and password, then send OTP
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email is required',
            'email.email' => 'Enter a valid email address',
            'password.required' => 'Password is required',
        ]);

        // Verify credentials without logging the user in
        if (!Auth::validate($credentials)) {
            return back()->withErrors([
                'authenticate' => 'Wrong credentials!',
            ])->withInput($request->only('email'));
        }

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'User account not found.',
            ]);
        }

        $otp = (string) random_int(1000, 9999);

        $now = Carbon::now();
        $expiry = $now->copy()->addMinutes(2);

        $subject = 'Your login verification OTP';

        $body = 'Dear Candidate,<br><br>
            Your login verification OTP is:
            <strong>' . $otp . '</strong><br><br>
            This OTP is valid for 2 minutes.
            Please do not share it with anyone.<br><br>
            -TETSD';

        try {
            // Send OTP to the actual user's email address
            Mail::html($body, function ($message) use ($subject, $user) {
                $message->to($user->email)
                    ->subject($subject);
            });

            // Replace previous OTP
            DB::table('otp')
                ->where('username', $user->email)
                ->delete();

            // Store hashed OTP
            DB::table('otp')->insert([
                'username' => $user->email,
                'otp' => Hash::make($otp),
                'otp_created_on' => $now,
                'otp_expired_on' => $expiry,
            ]);

            // Store only email and cooldown in session
            $request->session()->put([
                'otp_email' => $user->email,
                'otp_last_sent_at' => $now->toDateTimeString(),
            ]);

            return redirect()->route('verify.otp')
                ->with('success', 'OTP sent successfully.');

        } catch (\Throwable $e) {

            Log::error('OTP sending failed', [
                'message' => $e->getMessage(),
            ]);

            return back()->withErrors([
                'email' => 'Unable to send OTP. Please try again.',
            ])->withInput($request->only('email'));
        }
    }

    // Show OTP verification page
    public function showOtpForm()
    {
        // dd(array_keys(session()->all()));
        if (!session()->has('otp_email')) {
            return redirect()->route('login');
        }

        return view('verify-otp');
    }

    // Validate OTP
    public function validateOtp(Request $request)
    {
        $request->validate([
            // 'otp' => ['required', 'digits:4'],
            'otp' => ['required', 'array', 'size:4'],
            'otp.*' => ['required', 'digits:1'],
        ]);

        $submittedOtp = implode('', $request->input('otp'));

        $email = session('otp_email');

        if (!$email) {
            return redirect()->route('login')
                ->withErrors([
                    'otp' => 'Session expired. Please log in again.',
                ]);
        }

        $otpRecord = DB::table('otp')
            ->where('username', $email)
            ->first();

        if (!$otpRecord) {
            return back()->withErrors([
                'otp' => 'OTP not found. Please request a new OTP.',
            ]);
        }

        // Check expiry
        if (Carbon::now()->greaterThan(
            Carbon::parse($otpRecord->otp_expired_on)
        )) {
            DB::table('otp')->where('username', $email)->delete();

            session()->forget([
                'otp_email',
                'otp_last_sent_at',
            ]);

            return redirect()->route('login')
                ->withErrors([
                    'otp' => 'OTP expired. Please log in again.',
                ]);
        }

        // Verify hashed OTP
        if (!Hash::check($submittedOtp, $otpRecord->otp)) {
            return back()->withErrors([
                'otp' => 'Invalid OTP. Please try again.',
            ]);
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('login')
                ->withErrors([
                    'email' => 'User account not found.',
                ]);
        }

        // Delete OTP so it cannot be reused
        DB::table('otp')->where('username', $email)->delete();

        // ==========================================
        // SINGLE ACTIVE WEB LOGIN JNC 
        // ==========================================

        // Authenticate only after successful OTP
        Auth::login($user);

        $request->session()->regenerate(); // Regenerate session ID

        // JNC 16-12-2026 Delete all previous sessions belonging to this user
        // Keep the current session untouched
        DB::table('sessions')
            ->where('user_id', $user->id)
            ->where('id', '!=', $request->session()->getId())
            ->delete();


        session()->forget([
            'otp_email',
            'otp_last_sent_at',
        ]);

        return redirect()->intended(route('dashboard'));
    }

    // Resend OTP
    public function resendOtp(Request $request)
    {
        $email = session('otp_email');

        if (!$email) {
            return response()->json([
                'status' => false,
                'message' => 'Session expired. Please log in again.',
            ], 401);
        }

        $lastSentAt = session('otp_last_sent_at');

        if (
            $lastSentAt &&
            Carbon::parse($lastSentAt)->addSeconds(60)->isFuture()
        ) {
            return response()->json([
                'status' => false,
                'message' => 'Please wait 60 seconds before requesting another OTP.',
            ], 429);
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User account not found.',
            ], 404);
        }

        $otp = (string) random_int(1000, 9999);
        // JNC generated OTP in your Laravel log for testing purpose 
        if (app()->environment('local')) {
            Log::debug('Local OTP generated', [
                'email' => $user->email,
                'otp' => $otp,
            ]);
        }

        $now = Carbon::now();
        $expiry = $now->copy()->addMinutes(2);

        try {
            $subject = 'Your login verification OTP';

            $body = 'Dear Candidate,<br><br>
                Your login verification OTP is:
                <strong>' . $otp . '</strong><br><br>
                This OTP is valid for 2 minutes.
                Please do not share it with anyone.<br><br>
                -TETSD';

            Mail::html($body, function ($message) use ($subject, $user) {
                $message->to($user->email)
                    ->subject($subject);
            });

            DB::table('otp')
                ->where('username', $email)
                ->delete();

            DB::table('otp')->insert([
                'username' => $email,
                'otp' => Hash::make($otp),
                'otp_created_on' => $now,
                'otp_expired_on' => $expiry,
            ]);

            session([
                'otp_last_sent_at' => $now->toDateTimeString(),
            ]);

            return response()->json([
                'status' => true,
                'message' => 'OTP sent successfully.',
            ]);

        } catch (\Throwable $e) {

            Log::error('Resend OTP failed', [
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Unable to resend OTP. Please try again.',
            ], 500);
        }
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}

