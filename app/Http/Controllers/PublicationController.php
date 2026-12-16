<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Publications;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Exception;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class PublicationController extends Controller
{
    public function index()
    {
        //Artisan::call('storage:link');
        //dd('here');
        return view("upload-publications");
    }

    // NM New 15-12-2026
    public function uploadNotices()
    {
        return view('upload-notices');
    }

    public function savePublications(Request $request)
    {
        //dd($request->all());
        $publication_type = $request->publication_type;
        $title = $request->title;
        $description = $request->description;
        $doc_no = ($request->doc_no != 'null') ? $request->doc_no : NULL;

        $doc_name = $request->doc_name;
        $publish_dt = $request->publish_date;
        // if ($request->start_date == null) {
        //     echo 'here';
        // }
        //dd($request->start_date, $request->end_date);
        $start_date = ($request->start_date != null) ? $request->start_date : NULL;

        $end_date = ($request->end_date != null) ? $request->end_date : NULL;
        //dd($end_date);

        DB::beginTransaction();
        try {
            //$publish_date = Carbon::createFromFormat('d/m/Y', $publish_dt)->format('Y-m-d');
            $validator = Validator::make($request->all(), [
                'doc_name' => 'required|file|mimetypes:application/pdf|max:5120', // 5 MB
            ], [
                'doc_name.required' => 'Please upload a PDF document.',
                'doc_name.file' => 'The file must be a valid file.',
                'doc_name.mimetypes' => 'Only PDF files are allowed.',
                'doc_name.max' => 'Maximum allowed file size is 5 MB.',
            ]);
            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            //dd($start_date);
            $created = Publications::create([
                'publication_type' => $publication_type,
                'title' =>  $title,
                'description' => $description,
                'publish_date' => $publish_dt,
                'doc_no' => $doc_no,
                'start_date' => $start_date,
                'end_date' => $end_date,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $id = $created->id;
            $random_no = date('Y') . $id;
            // Artisan::call('storage:link');
            // if (!File::exists('public/attachments/' . $random_no)) {
            //     Storage::makeDirectory('public/attachments/' . $random_no);
            // }
            if ($request->has('doc_name')) {
                $file = $request->file('doc_name');
                $extension = $file->extension();
                 // Base64 encode the uploaded file
                $fileBase64 = base64_encode(
                    file_get_contents($file->getRealPath())
                );

                //$file_name = 'doc_name' . time() . $id; //last digit last inser id
                //$file->move(public_path() . '/storage/attachments/' . $random_no, "{$file_name}.{$extension}");
                $destinationPath = 'uploads';
                $filePath = base_path('uploads');
                $file_name = 'doc_name' . time() . $id; //last digit last inser id
                $filename = 'doc_name' . time() . $id . '.' . $extension; //last digit last inser id
                $file->move($filePath, $filename);
                $doc_path = "{$destinationPath}/{$file_name}.{$extension}"; //"storage/attachments/{$random_no}/{$file_name}.{$extension}";
            }
            $created->update([
                'doc_name'         =>  $doc_path,
                'file_base64'    => $fileBase64,
                'encoded_status' => 1,
                'updated_at'     => now(),
            ]);

            DB::commit();
            return redirect(route("publications-list"))->with([
                'success' => 'Data inserted successfully'
            ]);
        } catch (Exception $e) {
            //dd($e->getMessage());
            DB::rollback();
            return redirect(route("upload-publications"))->withErrors([
                'errors' => $e->getMessage()
            ]);
        }
    }

// public function savePublications(Request $request)
// {
//     // Step 1: Validate before starting the database transaction
//     $validator = Validator::make($request->all(), [
//         'publication_type' => 'required',
//         'title'            => 'required|string|max:255',
//         'description'      => 'nullable|string',
//         'publish_date'     => 'required|date',
//         'doc_no'           => 'nullable|string|max:255',
//         'start_date'       => 'nullable|date',
//         'end_date'         => 'nullable|date',
//         'doc_name'         => 'required|file|mimetypes:application/pdf|max:5120',
//     ], [
//         'doc_name.required'  => 'Please upload a PDF document.',
//         'doc_name.file'      => 'The uploaded document must be a valid file.',
//         'doc_name.mimetypes' => 'Only PDF files are allowed.',
//         'doc_name.max'       => 'Maximum allowed file size is 5 MB.',
//     ]);

//     if ($validator->fails()) {
//         return redirect()->back()
//             ->withErrors($validator)
//             ->withInput();
//     }

//     // Step 2: Confirm that the PDF was uploaded successfully
//     if (!$request->hasFile('doc_name') ||
//         !$request->file('doc_name')->isValid()) {

//         return redirect()->back()
//             ->withErrors(['doc_name' => 'PDF upload failed. Please try again.'])
//             ->withInput();
//     }

//     $file = $request->file('doc_name');

//     $filePath = base_path('uploads');
//     $savedFilePath = null;

//     try {
//         // Step 3: Create uploads directory if it does not exist
//         File::ensureDirectoryExists($filePath);

//         DB::beginTransaction();

//         // Step 4: Insert publication details
//         $created = Publications::create([
//             'publication_type' => $request->publication_type,
//             'title'             => $request->title,
//             'description'       => $request->description,
//             'publish_date'      => $request->publish_date,
//             'doc_no'            => $request->doc_no,
//             'start_date'        => $request->start_date,
//             'end_date'          => $request->end_date,
//             'status'            => 1,
//             'created_at'        => now(),
//             'updated_at'        => now(),
//         ]);

//         // Step 5: Generate one consistent filename
//         $extension = strtolower($file->extension());

//         $filename = 'doc_name' . time() . $created->id . '.' . $extension;

//         // Step 6: Save the PDF
//         $file->move($filePath, $filename);

//         $savedFilePath = $filePath . DIRECTORY_SEPARATOR . $filename;

//         // Step 7: Store the relative path and Base64 content
//         $docPath = 'uploads/' . $filename;

//         $fileBase64 = base64_encode(
//             file_get_contents($savedFilePath)
//         );

//         $created->update([
//             'doc_name'       => $docPath,
//             'file_base64'    => $fileBase64,
//             'encoded_status' => 1,
//             'updated_at'     => now(),
//         ]);

//         DB::commit();

//         return redirect()->route('publications-list')
//             ->with('success', 'Publication uploaded successfully.');

//     } catch (\Throwable $e) {

//         DB::rollBack();

//         // Remove uploaded file if database operation fails
//         if ($savedFilePath && File::exists($savedFilePath)) {
//             File::delete($savedFilePath);
//         }

//         Log::error('Publication upload failed', [
//             'message' => $e->getMessage(),
//             'file'    => $e->getFile(),
//             'line'    => $e->getLine(),
//         ]);

//         return redirect()->route('upload-publications')
//             ->withErrors([
//                 'errors' => 'Publication upload failed. Please check the Laravel log.'
//             ]);
//     }
// }
// NM New Notice work 15-12-2026
public function saveNotices(Request $request)
    {
        //dd($request->all());
        $publication_type = $request->publication_type;
        $title = $request->title;
        $description = $request->description;
        $doc_no = ($request->doc_no != 'null') ? $request->doc_no : NULL;

        $doc_name = $request->doc_name;
        $publish_dt = $request->publish_date;
        // if ($request->start_date == null) {
        //     echo 'here';
        // }
        //dd($request->start_date, $request->end_date);
        $start_date = ($request->start_date != null) ? $request->start_date : NULL;

        $end_date = ($request->end_date != null) ? $request->end_date : NULL;
        //dd($end_date);

        DB::beginTransaction();
        try {
            //$publish_date = Carbon::createFromFormat('d/m/Y', $publish_dt)->format('Y-m-d');
            $validator = Validator::make($request->all(), [
                'doc_name' => 'required|file|mimetypes:application/pdf|max:5120', // 5 MB
            ], [
                'doc_name.required' => 'Please upload a PDF document.',
                'doc_name.file' => 'The file must be a valid file.',
                'doc_name.mimetypes' => 'Only PDF files are allowed.',
                'doc_name.max' => 'Maximum allowed file size is 5 MB.',
            ]);
            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            //dd($start_date);
            $created = Publications::create([
                'publication_type' => $publication_type,
                'title' =>  $title,
                'description' => $description,
                'publish_date' => $publish_dt,
                'doc_no' => $doc_no,
                'start_date' => $start_date,
                'end_date' => $end_date,
                'status' => 1,
                'updated_by' => Auth::user()->id,
                'updated_by_user_type' => Auth::user()->user_type,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $id = $created->id;
            $random_no = date('Y') . $id;
            // Artisan::call('storage:link');
            // if (!File::exists('public/attachments/' . $random_no)) {
            //     Storage::makeDirectory('public/attachments/' . $random_no);
            // }
            if ($request->has('doc_name')) {
                $file = $request->file('doc_name');
                $extension = $file->extension();
                 // Base64 encode the uploaded file
                $fileBase64 = base64_encode(
                    file_get_contents($file->getRealPath())
                );

                //$file_name = 'doc_name' . time() . $id; //last digit last inser id
                //$file->move(public_path() . '/storage/attachments/' . $random_no, "{$file_name}.{$extension}");
                $destinationPath = 'uploads';
                $filePath = base_path('uploads');
                $file_name = 'doc_name' . time() . $id; //last digit last inser id
                $filename = 'doc_name' . time() . $id . '.' . $extension; //last digit last inser id
                $file->move($filePath, $filename);
                $doc_path = "{$destinationPath}/{$file_name}.{$extension}"; //"storage/attachments/{$random_no}/{$file_name}.{$extension}";
            }
            $created->update([
                'doc_name'         =>  $doc_path,
                'file_base64'    => $fileBase64,
                'encoded_status' => 1,
                'updated_at'     => now(),
            ]);

            DB::commit();
            return redirect(route("notices-list"))->with([
                'success' => 'Data inserted successfully'
            ]);
        } catch (Exception $e) {
            //dd($e->getMessage());
            DB::rollback();
            return redirect(route("upload-notices"))->withErrors([
                'errors' => $e->getMessage()
            ]);
        }
    }
    public function lists(Request $request)
    {
        $query = Publications::query();
        if ($request->has('publication_type')) {
            $type = $request->publication_type;
            $query->where('publication_type', $type);
        }
        $lists = $query->orderBy('id', 'DESC')->paginate(10)->withQueryString();


        return view("publications-list", ['lists' => $lists]);
    }
    // NM New Notice work 15-12-2026
    public function noticelists(Request $request)
    {
        $query = Publications::query();
        $query->where('publication_type', 11);
        // if ($request->has('publication_type')) {
        //     $type = $request->publication_type;
        //     $query->where('publication_type', $type);
        // }
        $lists = $query->orderBy('id', 'DESC')->paginate(10)->withQueryString();


        return view("notices-list", ['lists' => $lists]);
    }
    public function changeStatus(Request $request)
    {
        $id = $request->id;
        $status = $request->status;
        $data = Publications::find($id);
        if ($data) {
            $data->status = (int)$status;
            $data->save();
            return response()->json(['success' => 'Status Changed Successfully!']);
        } else {
            return response()->json(['error' => 'Something went wrong!']);
        }
    }

    public function downloadPublicationsPdf($id)
    {
        $random = env('ENC_KEY');
        $decrypted_id  =   decryptHEXFormat($id, $random);
        //dd($decrypted_id);
        $document = Publications::findOrFail($decrypted_id);
        $app_url = env('APP_URL');

        //dd(encryptHEXFormat($id, $random));


        //$fullPath = $app_url . '' . $document->doc_name;
        $fullPath = rtrim($app_url, '/') . '/' . ltrim($document->doc_name, '/');
        $cusPath = base_path('/' . $document->doc_name);
        return response()->file($cusPath);

        //dd($cusPath);
        //return redirect()->away($fullPath);
        //dd(base_path('public/' . $document->doc_name));
        //$fileContent = file_get_contents($fullPath);
        //dd($fileContent);
        //dd($fullPath);
        /*if (file_exists($cusPath)) {
            $fileContent = file_get_contents($cusPath);
            //dd($fileContent);
            return response($fileContent)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'attachment; filename="document.pdf"');
            //return response()->download($cusPath, 'document.pdf');
        }*/
        /*$headers = @get_headers($fullPath);
        dd($headers);
        if ($headers && strpos($headers[0], '200')) {
            $fileContent = file_get_contents($fullPath);

            return response($fileContent)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'attachment; filename="document.pdf"');
        }*/
        //abort(404, 'File not found.');
        //abort(404, 'File not found');
    }
}
