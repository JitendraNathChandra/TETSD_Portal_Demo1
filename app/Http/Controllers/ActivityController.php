<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Activity;
use App\Models\ActivityDetails;
use App\Models\Publications;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Exception;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ActivityController extends Controller
{
    public function index()
    {
        //dd(env('APP_URL') . 'public/uploads/');
        //$lists = ActivityDetails::where('status', 1)->get();
        return view("upload-activity");
    }

    public function saveActivity(Request $request)
    {
        $validated = $request->validate([
        'venue_name' => 'required|string|max:255',
        'title'      => 'required|string|max:255',
        'description'=> 'required|string',
        'event_date' => 'required|date',

        'doc_name'   => 'required|array|min:1',
        'doc_name.*' => 'required|file|mimes:jpg,jpeg,png,webp,gif|max:2048',

        'caption'    => 'nullable|array',
        'caption.*'  => 'nullable|string|max:255',
    ], [
        'doc_name.required'   => 'Please select at least one image.',
        'doc_name.array'      => 'Invalid image upload.',
        'doc_name.*.required' => 'Please select a valid image.',
        'doc_name.*.file'     => 'Each uploaded item must be a valid file.',
        'doc_name.*.mimes'    => 'Only JPG, JPEG, PNG, WEBP, and GIF images are allowed.',
        'doc_name.*.max'      => 'Each image must not exceed 2 MB.',
        'event_date.required' => 'Please select the event date.',
        'event_date.date'     => 'Please enter a valid event date.',
    ]);
        $caption = $request->caption;

        $doc_name = $request->doc_name;
        //$title_id = $request->title_id;

        $venue_name = $request->venue_name;
        $title = strtoupper($request->title);
        $description = $request->description;
        $start_date = $request->event_date;
        //dd($start_dt);
        // Artisan::call('storage:link');
        // dd('here');
        //dd($request->all());

        DB::beginTransaction();
        try {
            //$publish_date = Carbon::createFromFormat('d/m/Y', $start_date)->format('Y-m-d');

            //dd($start_date);

            $created = ActivityDetails::create([
                'venue_name' => $venue_name,
                'title' =>  $title,
                'description' => $description,
                'event_date' => $start_date,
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
                foreach ($request->file('doc_name') as $index => $image) {
                    $file = $request->file('doc_name');
                    $extension = $image->getClientOriginalExtension();
                    $destinationPath = 'activity';

                    $filePath = base_path('activity');
                    //dd($filePath);
                    // Base64 encode the uploaded file
                        $fileBase64 = base64_encode(
                            file_get_contents($image->getRealPath())
                        );

                    $file_name = 'doc_name_' . time() . '_' . $index; //last digit last inser id

                    // Create a unique filename (you can add user ID or timestamp+index)
                    $filename = 'doc_name_' . time() . '_' . $index . '.' . $extension;

                    $image->move($filePath, $filename);
                    $doc_path = "{$destinationPath}/{$file_name}.{$extension}";
                    Activity::create([
                        'doc_name'         =>  $doc_path,
                        'caption' => $request->caption[$index] ?? '',
                        'activity_id' => $id,
                        'status' => 1,
                        'is_deleted' => 0,
                        'file_base64'    => $fileBase64,
                        'encoded_status' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
            // $created->update([
            //     'doc_name'         =>  $doc_path
            // ]);

            DB::commit();
            return redirect(route("activity-events-list"))->with([
                'success' => 'Data inserted successfully'
            ]);
        } catch (Exception $e) {
            //dd($e->getMessage());
            DB::rollback();
            return redirect(route("upload-activity-events"))->withErrors([
                'errors' => $e->getMessage()
            ]);
        }
    }

    public function saveTitle(Request $request)
    {
        $venue_name = $request->venue_name;
        $title = $request->title;
        $description = $request->description;
        $start_date = $request->event_date;
        //dd($start_dt);
        // Artisan::call('storage:link');
        // dd('here');

        DB::beginTransaction();
        try {
            //$publish_date = Carbon::createFromFormat('d/m/Y', $start_date)->format('Y-m-d');

            //dd($start_date);
            $created = ActivityDetails::create([
                'venue_name' => $venue_name,
                'title' =>  $title,
                'description' => $description,
                'event_date' => $start_date,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $id = $created->id;

            DB::commit();
            return redirect(route("upload-activity-events"))->with([
                'success' => 'Data inserted successfully'
            ]);
        } catch (Exception $e) {
            //dd($e->getMessage());
            DB::rollback();
            return redirect(route("upload-activity-events"))->withErrors([
                'errors' => $e->getMessage()
            ]);
        }
    }
    public function lists(Request $request)
    {
        $query = ActivityDetails::query();
        $lists = $query->with('activities')->orderBy('id', 'DESC')->paginate(10);

        //dd($lists);
        return view("activity-list", ['lists' => $lists]);
    }
    public function changeStatus(Request $request)
    {
        $id = $request->id;
        $status = $request->status;
        $delete_status = $request->deleted;
        //dd($request->all());
        //$data = Activity::find($id);
        $data = ActivityDetails::find($id);
        //dd($data);
        //$activityData = Activity::where('activity_id', $id);
        //dd($activityData);
        if ($data) {
            if (!is_null($delete_status)) {
                $activityDatais_deleted = 1;
                $data->status = 0;
                $activityDatastatus = 0;
                Activity::where('activity_id', $id)->update([
                    'status' => $activityDatastatus,
                    'is_deleted' => $activityDatais_deleted,
                ]);
                $message = "Deleted Successfully";
            } else {
                $data->status = (int)$status;
                $activityDatastatus = (int)$status;
                $message = "Status Changed Successfully!";
                Activity::where('activity_id', $id)->update([
                    'status' => $activityDatastatus,
                    'is_deleted' => 0
                ]);
            }
            //dd($data->is_deleted);
            //$activityData->status = (int)$status;
            $data->save();

            //$activityData->save();
            return response()->json(['success' => $message]);
        } else {
            return response()->json(['error' => 'Something went wrong!']);
        }
    }

    public function showActivityEvents($id)
    {
        // $data = DB::table('tetsd_activity_events')->leftJoin('tetsd_activity_details', 'tetsd_activity_events.activity_id', '=', 'tetsd_activity_details.id')
        //     ->select('tetsd_activity_events.id', 'tetsd_activity_events.caption', 'tetsd_activity_details.title', 'tetsd_activity_details.venue_name', 'tetsd_activity_details.description', 'tetsd_activity_details.event_date')
        //     ->where('tetsd_activity_events.id', $id)
        //     ->where('tetsd_activity_details.status', '1')
        //     ->where('tetsd_activity_events.status', '1')
        //     ->where('tetsd_activity_events.is_deleted', '0')
        //     ->first();

        $data = DB::table('tetsd_activity_details')->leftJoin('tetsd_activity_events', 'tetsd_activity_details.id', '=', 'tetsd_activity_events.activity_id')
            ->select('tetsd_activity_events.id', 'tetsd_activity_events.caption', 'tetsd_activity_events.doc_name','tetsd_activity_events.file_base64','tetsd_activity_events.encoded_status', 'tetsd_activity_details.title', 'tetsd_activity_details.venue_name', 'tetsd_activity_details.description', 'tetsd_activity_details.event_date')
            ->where('tetsd_activity_details.id', $id)
            ->where('tetsd_activity_details.status', '1')
            ->where('tetsd_activity_events.status', '1')
            ->where('tetsd_activity_events.is_deleted', '0')
            ->get();
        //return $data;
        if ($data) {
            //dd($data[0]['caption']);
            return view("activity-details", ['details' => $data, 'id' => $id]);
        }
    }
    public function updateActivity(Request $request)
    {
        $validated = $request->validate([
        'id'          => 'required|integer|exists:tetsd_activity_details,id',
        'venue_name'  => 'required|string|max:255',
        'title'       => 'required|string|max:255',
        'description' => 'required|string',
        'event_date'  => 'required|date_format:Y-m-d',

        // New images are optional during update
        'doc_name'    => 'sometimes|array',
        'doc_name.*'  => 'required|file|mimes:jpg,jpeg,png,webp,gif|max:2048',

        // Captions for new images
        'caption'     => 'nullable|array',
        'caption.*'   => 'nullable|string|max:255',

        // Existing images and their captions
        'existing_images' => 'nullable|array',
        'existing_images.*.caption' => 'nullable|string|max:255',
    ], [
        'id.required' => 'Activity ID is required.',
        'id.exists' => 'The selected activity does not exist.',
        'venue_name.required' => 'Please enter the venue name.',
        'title.required' => 'Please enter the title.',
        'description.required' => 'Please enter the description.',
        'event_date.required' => 'Please select the event date.',
        'event_date.date_format' => 'Please enter a valid event date.',
        'doc_name.*.mimes' => 'Only JPG, JPEG, PNG, WEBP, and GIF images are allowed.',
        'doc_name.*.max' => 'Each image must not exceed 2 MB.',
    ]);
        $venue_name = $request->venue_name;
        $title = $request->title;
        $description = $request->description;
        //$caption = $request->caption;
        $start_date = $request->event_date;
        $id = $request->id;
        $activityDetails = ActivityDetails::find($id);
        //$activity_id = $data->activity_id;
        //$activityDetails = ActivityDetails::find($activity_id);
        DB::beginTransaction();
        try {
            $ids = Activity::where('activity_id', $id)->pluck('id')->toArray();
            $submittedImageIds = array_keys($request->input('existing_images', []));
            $deletedImageIds = array_diff($ids, $submittedImageIds);
            if ($request->has('existing_images')) {
                Activity::whereIn('id', $deletedImageIds)->delete();
                foreach ($submittedImageIds as $imageId) {
                    $image = Activity::find($imageId);
                    if ($image) {
                        $image->caption = $request->existing_images[$imageId]['caption'] ?? null;
                        $image->save();
                    }
                }
            }
            if ($request->has('doc_name')) {
                //Activity::where('activity_id', $id)->delete();
                foreach ($request->file('doc_name') as $index => $image) {
                    $file = $request->file('doc_name');
                    $extension = $image->getClientOriginalExtension();
                    $destinationPath = 'activity';

                    $filePath = base_path('activity');
                    //dd($filePath);
                    // Base64 encode the uploaded file
                    $fileBase64 = base64_encode(
                        file_get_contents($image->getRealPath())
                    );

                    $file_name = 'doc_name_' . time() . '_' . $index; //last digit last inser id

                    // Create a unique filename (you can add user ID or timestamp+index)
                    $filename = 'doc_name_' . time() . '_' . $index . '.' . $extension;

                    $image->move($filePath, $filename);
                    $doc_path = "{$destinationPath}/{$file_name}.{$extension}";
                    Activity::create([
                        'doc_name'         =>  $doc_path,
                        'caption' => $request->caption[$index] ?? '',
                        'activity_id' => $id,
                        'status' => 1,
                        'is_deleted' => 0,
                        'file_base64'    => $fileBase64,
                        'encoded_status' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
            $activityDetails->venue_name = $venue_name;
            $activityDetails->title = $title;
            $activityDetails->description = $description;
            $activityDetails->event_date = $start_date;
            //$data->caption = $caption;
            //$data->updated_at = now();
            $activityDetails->updated_at = now();
            //$data->save();
            $activityDetails->save();
            DB::commit();
            return redirect(route("activity-events-list"))->with([
                'success' => 'Data Updated successfully'
            ]);
        } catch (Exception $e) {
            //dd($e->getMessage());
            DB::rollback();
            return redirect(route("activity-events-details", $id))->withErrors([
                'errors' => $e->getMessage()
            ]);
        }
    }
    public function oldEvents(Request $request)
    {
        $today = Carbon::today();
        $lists = ActivityDetails::where('event_date', '<=', $today)->where('status', 1)->with('activities')->orderBy('event_date', 'desc')->get();
        //dd($lists);
        return view('old-events', ['lists' => $lists]);
    }
    public function upcomingEvents(Request $request)
    {
        $today = Carbon::today();
        $query = Publications::query();
        $query->where('publication_type', '6');
        $query->where('end_date', '>=', $today);
        $lists = $query->orderBy('id', 'DESC')->paginate(10);
        //dd($lists);

        //return view("publications-list", ['lists' => $lists]);
        return view('upcoming-events', ['lists' => $lists]);
    }
}
