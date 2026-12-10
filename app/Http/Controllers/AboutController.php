<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Mail\TestMail;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class AboutController extends Controller
{
    public function index()
    {
        return view("about");
    }
    public function industryRegistration()
    {
        //return redirect()->away("https://tetsd.wb.gov.in/rojgar_seva/pre_registration");
        return view('industry_registration');
    }

    public function candidateRegistration()
    {
        //return redirect()->away("https://tetsd.wb.gov.in/rojgar_seva/pre_registration");
        return view('candidate_registration');
    }

    public function ministerInCharge()
    {
        return view("about-minister");
    }
    public function ChiefSecretary()
    {
        return view("about-chief-secretary");
    }
    public function KeyOfficials()
    {
        return view("key-officials");
    }
    public function OrganizationStructure()
    {
        return view("organization-structure");
    }

    public function OurMission()
    {
        return view("our-vision");
    }
    public function test(Request $request)
    {
        $myDate = '25-Aug-2025';
        $var1 = '1st Choice';
        $var2 = 'on 23-Sep-2025';
        $var3 = 'to be';
        $var4 = '23-Sep-2025';
        $var5 = '';
        $template_id = "1107175852785410041";
        //dd($var1);
        /*$version = DB::select("SELECT version();");

        echo $version[0]->version;
        die();*/
        //$template_id = env('SMS_TEMPLATE_ID');
        /*$sms_message_user = "All candidates who got admitted in Polytechnic but didn't get their {$var1} can use the upgrade option on payment of Rs. 1,000/-. Candidates are requested to make their single institute choice {$var2} based on vacancy {$var3} declared on {$var4} . Admission will be strictly based on merit and subject to availability of seat. {$var5} {$var5}

Candidates who have paid for upgrade option earlier need not pay again.

Please visit -  https://scvtwb.in/ for details.

-TETSD, Common Admission";
        $send_sms_user = $this->send_sms('8617031456', $sms_message_user, $template_id);
        dd($send_sms_user);*/

        /*$response = Http::withHeaders([
            'x-api-key'     => 'WEewewTJHFDMFBDJFNJDFHroj99rs',
            'Authorization' => 'Basic cm9qZ2FyX3NldmFfYWRtaW46cm9zZWExMjM=',
        ])
            ->withOptions([
                'verify'  => false,
                'timeout' => 60,
            ])
            ->post('https://banglarshiksha.gov.in/api_bs/getRojgarSevaStudentById', [
                'StudentCode' => '06245519000215'
            ]);
        dd($response);*/


        $total = DB::table('bulk_sms_sent_details')
            ->where('sms_sent_status', 0)
            ->count();

        $limit = 1000;
        $pages = ceil($total / $limit);

        /*$studentList = DB::table('bulk_sms_sent_details')
            ->where('sms_sent_status', 0)
            ->orderBy('id')
            ->offset(0)
            ->limit(1000)
            ->get();
        dd($studentList);*/
        $place = 'www';
        $date = date('d F Y');
        $now = date('Y-m-d H:i:s');
        $otp = rand(1111, 9999);
        $portal_url = 'scvtwb.in/candidate/';
        //$sms_message_user = "Dear Employer/Aggregator,An Apprenticeship Mela is scheduled on {$date} at {$place} .Please visit Rozgar Seva Portal for details.-TETSD, RSP";
        //dd($sms_message_user);
        //$template_id = env('SMS_TEMPLATE_ID');
        for ($page = 1; $page <= $pages; $page++) {
            $offset = ($page - 1) * $limit;
            $studentList = DB::table('bulk_sms_sent_details')
                ->where('sms_sent_status', 0)
                ->orderBy('id')
                ->offset($offset)
                ->limit($limit)
                ->get();
            foreach ($studentList as $key => $row) {
                $sms_message_user = "All candidates who got admitted in Polytechnic but didn't get their {$var1} can use the upgrade option on payment of Rs. 1,000/-. Candidates are requested to make their single institute choice {$var2} based on vacancy {$var3} declared on {$var4} . Admission will be strictly based on merit and subject to availability of seat. {$var5} {$var5}

Candidates who have paid for upgrade option earlier need not pay again.

Please visit -  https://scvtwb.in/ for details.

-TETSD, Common Admission";
                $send_sms_user = $this->send_sms($row->phone, $sms_message_user, $template_id);
                if ($send_sms_user['status'] == 1) {
                    DB::table('bulk_sms_sent_details')
                        ->where('id', $row->id)
                        ->update(['sms_sent_status' => 1, 'updated_at' => $now, 'message_body' => $sms_message_user]);
                    echo 'Sms Sent successfully';
                } else {
                    echo 'SMS sending failed to ' . $row->phone;
                }
            }
        }
    }

    function send_sms($phone_to, $sms_message, $template_id)
    {
        $mbl_no = $phone_to;
        $mob = '91' . trim($mbl_no);
        $uid = env('SMS_UID');
        $pass = env('SMS_PASSWORD');
        $feedid = env('SMS_FIELD_ID');

        $msg_url = 'https://bulkpush.mytoday.com/BulkSms/JsonSingleApi';
        $data_arr = array(
            'feedid' => $feedid,
            'username' => $uid,
            'password' => $pass,
            'mobile' => $mob,
            'messages' => $sms_message,
            'templateid' => $template_id

        );
        $headers = array(
            'Content-Type: application/json',
        );

        $json_data = json_encode($data_arr, TRUE);

        $ch = curl_init($msg_url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_CAINFO, '/etc/pki/tls/certs/ca-bundle.crt');
        $curl_output = curl_exec($ch);

        $result = curl_exec($ch);
        if (!curl_errno($ch)) {
            $info = curl_getinfo($ch);
            if ($info['http_code'] == 200) {
                // Data Send successfully.
                $send_request = array(
                    'http_code' => 200,
                    'status' => 1,
                    'response_data' => $result,
                );
                curl_close($ch);
            } else {
                // Error happened
                $error_message = curl_error($ch);
                $send_request = array(
                    'http_code' => 404,
                    'status' => 0,
                    'response_data' => $error_message,
                );
                curl_close($ch);
            }
        } else {
            // Error happened
            $error_message = curl_error($ch);
            $send_request = array(
                'http_code' => 404,
                'status' => 0,
                'response_data' => $error_message,
            );
            curl_close($ch);
        }
        return $send_request;
    }

    public function testSms(Request $request)
    {
        $var1 = $request->type;
        //dd($var1);
        $var2 = '1st Choice';
        $var3 = 'on 23-Sep-2025';
        $var4 = 'to be';
        $var5 = '23-Sep-2025';
        $var6 = '';
        $var7 = '';
        $template_id = "1107175852791910924";
        //$template_id = env('SMS_SECOND_TEMPLATE_ID');
        /*$sms_message_user = "All candidates who got admitted in ITI but didn't get their {$var2} can use the upgrade option. Candidates are requested to make their single institute choice {$var3} based on vacancy {$var4} declared on {$var5}. Admission will be strictly based on merit and subject to availability of seat. {$var6}{$var7}

Please visit -  https://scvtwb.in/ for details.

-TETSD, Common Admission";
        //dd($template_id);
        $send_sms_user = $this->send_sms_faulty('9239266421', $sms_message_user, $template_id);
        dd('here');*/
        /*$template_id = env('SMS_TEMPLATE_ID');
        $sms_message_user = "Dear Students,
If you have appeared for Class 10 and 12 boards, apply for Technical Education for Diploma Engineering or ITI.
Register through Common Admission Portal at  https://scvtwb.in/ for Diploma (Polytechnic) / ITI admission within {$var1}.
Application can also be done through Bangla Sahayata Kendra.
- TETSD, Common Admission Portal";
        $send_sms_user = $this->send_sms('8961530118', $sms_message_user, $template_id);*/
        // dd($send_sms_user);

        $total = DB::table('sms_sent_details')
            ->where('sms_sent_status', 0)
            ->count();

        $limit = 1000;
        $pages = ceil($total / $limit);

        /*$studentList = DB::table('sms_sent_details')
            ->where('sms_sent_status', 0)
            ->orderBy('id')
            ->offset(0)
            ->limit(1000)
            ->get();
        dd($studentList);*/
        $place = 'www';
        $date = date('d F Y');
        $now = date('Y-m-d H:i:s');
        $otp = rand(1111, 9999);
        $portal_url = 'scvtwb.in/candidate/';
        //$sms_message_user = "Dear Employer/Aggregator,An Apprenticeship Mela is scheduled on {$date} at {$place} .Please visit Rozgar Seva Portal for details.-TETSD, RSP";
        //dd($total);
        //$template_id = env('SMS_TEMPLATE_ID');
        for ($page = 1; $page <= $pages; $page++) {
            $offset = ($page - 1) * $limit;
            $studentList = DB::table('sms_sent_details')
                ->where('sms_sent_status', 0)
                ->orderBy('id')
                ->offset($offset)
                ->limit($limit)
                ->get();
            foreach ($studentList as $key => $row) {
                $sms_message_user = "All candidates who got admitted in ITI but didn't get their {$var2} can use the upgrade option. Candidates are requested to make their single institute choice {$var3} based on vacancy {$var4} declared on {$var5}. Admission will be strictly based on merit and subject to availability of seat. {$var6}{$var7}

Please visit -  https://scvtwb.in/ for details.

-TETSD, Common Admission";
                $send_sms_user = $this->send_sms_faulty($row->phone, $sms_message_user, $template_id);
                if ($send_sms_user['status'] == 1) {
                    DB::table('sms_sent_details')
                        ->where('id', $row->id)
                        ->update(['sms_sent_status' => 1, 'updated_at' => $now, 'message_body' => $sms_message_user]);
                    echo 'Sms Sent successfully';
                } else {
                    echo 'SMS sending failed to ' . $row->phone;
                }
            }
        }
    }

    function send_sms_faulty($phone_to, $sms_message, $template_id)
    {
        $mbl_no = $phone_to;
        $mob = '91' . trim($mbl_no);
        $uid = env('SMS_UID');
        $pass = env('SMS_PASSWORD');
        $feedid = env('SMS_SECOND_FIELD_ID');

        $msg_url = 'https://bulkpush.mytoday.com/BulkSms/JsonSingleApi';
        $data_arr = array(
            'feedid' => $feedid,
            'username' => $uid,
            'password' => $pass,
            'mobile' => $mob,
            'messages' => $sms_message,
            'templateid' => $template_id

        );
        $headers = array(
            'Content-Type: application/json',
        );

        $json_data = json_encode($data_arr, TRUE);

        $ch = curl_init($msg_url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_CAINFO, '/etc/pki/tls/certs/ca-bundle.crt');
        $curl_output = curl_exec($ch);

        $result = curl_exec($ch);
        if (!curl_errno($ch)) {
            $info = curl_getinfo($ch);
            if ($info['http_code'] == 200) {
                // Data Send successfully.
                $send_request = array(
                    'http_code' => 200,
                    'status' => 1,
                    'response_data' => $result,
                );
                curl_close($ch);
            } else {
                // Error happened
                $error_message = curl_error($ch);
                $send_request = array(
                    'http_code' => 404,
                    'status' => 0,
                    'response_data' => $error_message,
                );
                curl_close($ch);
            }
        } else {
            // Error happened
            $error_message = curl_error($ch);
            $send_request = array(
                'http_code' => 404,
                'status' => 0,
                'response_data' => $error_message,
            );
            curl_close($ch);
        }
        return $send_request;
    }

    public function emailSent(Request $request)
    {
        $total = DB::table('email_sent_details')
            ->where('email_sent_status', 0)
            ->count();

        $limit = 600;
        $pages = ceil($total / $limit);

        $type = $request->type;
        $sub = 'Revalidate your OBC Caste certificate from the issuing authority and upload in the portal';
        $body = 'Dear Candidate,<br>
You are requested to revalidate your OBC Caste Certificate  from the issuing authority and update the sub caste related information and upload the validated/ fresh OBC certificate in the portal against your application within 14.08.2025.
Portal URL: https://scvtwb.in/<br><br>

-TETSD, Common Admission
';

        /*if ($type == '1') {
            $year = '1st';
            $sub = 'Common admission portal application for admission in ' . $year . ' year is found faulty';
            // 1st year mail
            //$body = 'Dear Candidate,<br><br>Your application for Admission in Polytechnic 1st year is found faulty. Please login at https://scvtwb.in/ for details. -TETSD, Common Admission Portal.';
            $body = 'Dear Candidate,<br>
Your application for Admission in Polytechnic 1st year is found faulty.
Please login at https://scvtwb.in/ for details. -TETSD, Common Admission Portal.';
            $body ='Dear Candidate,
You are requested to revalidate your OBC Caste Certificate  from the issuing authority and update the sub caste related information and upload the validated/ fresh OBC certificate in the portal against your application within 14.08.2025. (https://scvtwb.in/).
-TETSD, Common Admission';
        } else {
            $year = '2nd';
            $sub = 'Common admission portal application for admission in ' . $year . ' year is found faulty';
            // 2nd year mail
            //$body = 'Dear Candidate,<br><br>Your application for Admission in Polytechnic 2nd year is found faulty. Please login at https://scvtwb.in/ for details. -TETSD, Common Admission Portal.';
            $body = 'Dear Candidate,<br>
Your application for Admission in Polytechnic 2nd year is found faulty.
Please login at https://scvtwb.in/ for details. -TETSD, Common Admission Portal.';
        }*/

        $details = [
            'title' => 'Email for Candidate Revalidate your OBC Caste Certificate',
            'body' => $body,
            'subject' => $sub,
        ];

        $now = Carbon::now();

        // Mail::to(['mukherjeejeet40@gmail.com','jit.chandra7@gmail.com'])->send(new TestMail($details));
        //    Mail::html($body, function ($message) use ($sub) {
        //     $message->to(['mukherjeejeet40@gmail.com', 'jit.chandra7@gmail.com'])
        //             ->subject($sub);
        // });
        // Mail::html($body, function ($message) use ($sub) {
        //                     $message->to(['mukherjeejeet40@gmail.com', 'jit.chandra7@gmail.com'])
        //                         ->subject($sub);
        //                 });
        // dd('hi');

        try {
            for ($page = 1; $page <= $pages; $page++) {
                $offset = ($page - 1) * $limit;

                $studentList = DB::table('email_sent_details')
                    ->where('email_sent_status', 0)
                    ->orderBy('id')
                    ->offset($offset)
                    ->limit($limit)
                    ->get();

                foreach ($studentList as $row) {
                    try {
                        //Mail::to($row->email)->send(new TestMail($details));
                        Mail::html($body, function ($message) use ($sub, $row) {
                            $message->to($row->email)
                                ->subject($sub);
                        });

                        DB::table('email_sent_details')
                            ->where('id', $row->id)
                            ->update([
                                'email_sent_status' => 1,
                                'updated_at' => $now,
                                'created_at' => $now,
                                'message_body' => $body
                            ]);
                    } catch (\Exception $ex) {
                        // Optionally log failure for this particular email
                        DB::table('email_sent_details')
                            ->where('id', $row->id)
                            ->update([
                                'email_sent_status' => 0, // e.g., 2 = failed
                                'updated_at' => $now,
                                'message_body' => 'Failed to send: ' . $ex->getMessage()
                            ]);
                    }
                }
            }

            return response()->json(['status' => 'success', 'message' => 'Emails processed.']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'fail', 'message' => 'Batch failed: ' . $e->getMessage()]);
        }
    }
}
