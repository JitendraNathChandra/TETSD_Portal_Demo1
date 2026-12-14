<?php

namespace App\Http\Controllers;

// use App\Models\User;
use App\Models\Publications;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\Hash; // jnc off tem
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;

class HomeController extends Controller
{
    public function index()
    {
        // Jnc test purpose 25-11-2026
        $data = [];
        // Job Fair data: skip on local, fetch on live
        if (!app()->environment('local')) {

        $active_jobfair = DB::connection('pgsql2')
            ->table('rojgar_seva_job_fair_details as jfd')
            ->select(
                'jfd.jobfair_id_pk',
                DB::raw("TO_CHAR(jfd.jobfair_date, 'DD-MON-YYYY') AS jobfair_date"),
                'jfd.jobfair_time',
                'jfd.sopc_name',
                'jfd.spoc_desing',
                'jfd.spoc_mobile',
                'jfd.spoc_email',
                'pdvm.vertical_name',
                'pdcm.college_name',
                'ptm.placement_description',
                'pdm.district_name'
            )
            ->leftJoin('placement_drive_vertical_master as pdvm', 'pdvm.vertical_id_pk', '=', 'jfd.venu_id')
            ->leftJoin('placement_drive_college_master as pdcm', 'pdcm.college_id_pk', '=', 'jfd.location_id_fk')
            ->leftJoin('rojgar_seva_placement_type_master as ptm', 'ptm.placement_type_id_pk', '=', 'jfd.placement_type_id_fk')
            ->leftJoin('pbssd_district_master as pdm', 'pdm.district_id_pk', '=', 'pdcm.college_district_id_fk')
            ->where('jfd.active_status', 1)
            ->where('jfd.verification_status_id', 5)
            ->whereRaw("to_char(jfd.jobfair_date, 'YYYY-MM-DD') >= ?", [date('Y-m-d')])
            //->orderByDesc('jfd.jobfair_date')
            ->orderBy('jfd.jobfair_date', 'asc')
            ->limit(5)
            ->get();
            $data = $active_jobfair->isNotEmpty() ? $active_jobfair : [];
        }

        // jnc off 11-12-2026
        // $bgbs =  DB::table('tetsd_activity_details as ad')
        //     ->leftJoin('tetsd_activity_events as a', 'a.activity_id', '=', 'ad.id')
        //     ->where('ad.status', 1)
        //     ->where('a.status', 1)
        //     ->where('ad.title', 'ILIKE', '%BGBS%') // For PostgreSQL
        //     ->select('ad.*', 'a.*')
        //     ->get();

        // gpt 11-12-2026
        // if (app()->environment('local')) {

        //     // Local testing: display BGBS records regardless of status
        //     $bgbs = DB::table('tetsd_activity_details as ad')
        //         ->leftJoin('tetsd_activity_events as a', 'a.activity_id', '=', 'ad.id')
        //         ->where('ad.title', 'ILIKE', '%BGBS%')
        //         ->select('ad.*', 'a.*')
        //         ->get();
        
        // } else {
        
        //     // Live website: retain original active-record filtering
        //     $bgbs = DB::table('tetsd_activity_details as ad')
        //         ->leftJoin('tetsd_activity_events as a', 'a.activity_id', '=', 'ad.id')
        //         ->where('ad.status', 1)
        //         ->where('a.status', 1)
        //         ->where('ad.title', 'ILIKE', '%BGBS%')
        //         ->select('ad.*', 'a.*')
        //         ->get();
        // }

            
        //dd($bgbs);

        // $data = (sizeof($active_jobfair) > 0) ? $active_jobfair : []; // Jnc comment out  test purpose 25-11-2026
        
        // $bgbsdata = (sizeof($bgbs) > 0) ? $bgbs : [];
        $bgbsQuery = DB::table('tetsd_activity_details as ad')
            ->leftJoin('tetsd_activity_events as a', 'a.activity_id', '=', 'ad.id')
            ->where('ad.title', 'ILIKE', '%BGBS%')
            ->select(
                'ad.id as activity_id',
                'ad.title',
                'ad.status as activity_status',
                'a.id as event_id',
                'a.status as event_status',
                'a.doc_name as doc_name'
            );

        if (!app()->environment('local')) {
            $bgbsQuery->where('ad.status', 1)
                    ->where('a.status', 1);
        }

        $bgbsdata = $bgbsQuery->get();


        return view("home", ['active_jobfair' => $data, 'bgbs' => $bgbsdata]);
    }

    public function rti()
    {
        return view("rti");
    }

    public function construction()
    {
        //dd('here');
        //dd($results);
        return view("comming-soon");
    }

    public function contactUs()
    {
        return view("contact-us");
    }
    public function tenders()
    {
        $today = Carbon::today();
        $query = Publications::query();
        $query->where('publication_type', '3');
        $query->where('status', '1');
        $query->where('end_date', '>=', $today);
        $lists = $query->orderBy('publish_date', 'DESC')->paginate(10);
        //dd($lists);

        //return view("publications-list", ['lists' => $lists]);
        return view('tenders', ['lists' => $lists]);
    }


    public function notices()
    {
        $today = Carbon::today();
        $query = Publications::query();
        $query->where('publication_type', '1');
        $query->where('status', '1');
        $query->where('end_date', '>=', $today);
        $lists = $query->orderBy('id', 'DESC')->paginate(10);
        //$lists->withPath(url('tetsd/notices'));
        //dd($lists);

        //return view("publications-list", ['lists' => $lists]);
        return view('notices', ['lists' => $lists]);
    }
    public function policies()
    {
        $today = Carbon::today();
        $query = Publications::query();
        $query->where('publication_type', '2');
        $query->where('status', '1');
        $query->where('end_date', '>=', $today);
        $lists = $query->orderBy('id', 'DESC')->paginate(10);
        //dd($lists);

        //return view("publications-list", ['lists' => $lists]);
        return view('policies', ['lists' => $lists]);
    }
    public function bestPractices()
    {
        $today = Carbon::today();
        $query = Publications::query();
        $query->where('publication_type', '4');
        $query->where('status', '1');
        $query->where('end_date', '>=', $today);
        $lists = $query->orderBy('id', 'DESC')->paginate(10);
        //dd($lists);

        //return view("publications-list", ['lists' => $lists]);
        return view('bestpractices', ['lists' => $lists]);
    }
    public function bgbs()
    {
        $today = Carbon::today();
        $query = Publications::query();
        $query->where('publication_type', '5');
        $query->where('status', '1');
        $query->where('end_date', '>=', $today);
        $lists = $query->orderBy('id', 'DESC')->paginate(10);
        //dd($lists);

        //return view("publications-list", ['lists' => $lists]);
        return view('bgbs', ['lists' => $lists]);
    }
    public function orders()
    {
        $today = Carbon::today();
        $query = Publications::query();
        $query->where('publication_type', '7');
        $query->where('status', '1');
        $query->where('end_date', '>=', $today);
        $lists = $query->orderBy('id', 'DESC')->paginate(10);
        //dd($lists);

        //return view("publications-list", ['lists' => $lists]);
        return view('orders', ['lists' => $lists]);
    }
    public function schemes()
    {
        $today = Carbon::today();
        $query = Publications::query();
        $query->where('publication_type', '8');
        $query->where('status', '1');
        $query->where('end_date', '>=', $today);
        $lists = $query->orderBy('id', 'DESC')->paginate(10);
        //dd($lists);

        //return view("publications-list", ['lists' => $lists]);
        return view('schemes', ['lists' => $lists]);
    }

    public function actRulesNotifications()
    {
        $today = Carbon::today();
        $query = Publications::query();
        $query->where('publication_type', '9');
        $query->where('status', '1');
        $query->where('end_date', '>=', $today);
        $lists = $query->orderBy('id', 'DESC')->paginate(10);
        //dd($lists);

        //return view("publications-list", ['lists' => $lists]);
        return view('act-rules-notifications', ['lists' => $lists]);
    }
    public function achievement()
    {
        $today = Carbon::today();
        $query = Publications::query();
        $query->where('publication_type', '10');
        $query->where('status', '1');
        //$query->where('end_date', '>=', $today);
        $lists = $query->orderBy('id', 'DESC')->paginate(10);
        //dd($lists);

        //return view("publications-list", ['lists' => $lists]);
        return view('achievement', ['lists' => $lists]);
    }

    public function decodePdf($id)
    {
        try {
            //$decryptedId = Crypt::decryptString($id);
            $decryptedId = decrypt($id);
            if (!is_numeric($decryptedId)) {
                abort(404);
            }
            $decryptedId = (int) $decryptedId;
        } catch (DecryptException $e) {
            abort(404);
        }
        $document = DB::table('tetsd_documents_publications')
            ->where('id', $decryptedId)
            ->where('encoded_status', 1)
            ->first();

        if (!$document || empty($document->file_base64)) {
            abort(404, 'PDF not found.');
        }

        $pdfContent = base64_decode($document->file_base64, true);

        if ($pdfContent === false || substr($pdfContent, 0, 5) !== '%PDF-') {
            abort(404, 'Invalid PDF content.');
        }

        return response($pdfContent, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' .
                basename($document->doc_name) . '"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
