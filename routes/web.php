<?php

// use Illuminate\Support\Facades\Route;

// // Homepage
// Route::get('/', function () {
//     return view('home', [
//         'active_jobfair' => [],
//         'bgbs' => [],
//     ]);
// })->name('home');

// // Temporary placeholder pages for old portal navigation
// $pages = [
//     'about' => 'About',
//     'contact-us' => 'Contact Us',
//     'industry-registration' => 'Industry Registration',
//     'candidate-registration' => 'Candidate Registration',
//     'organization-structure' => 'Organization Structure',
//     'our-mission' => 'Our Mission',
//     'tenders' => 'Tenders',
//     'notices' => 'Notices',
//     'policies' => 'Policies',
//     'best-practices' => 'Best Practices',
//     'bgbs' => 'BGBS',
//     'orders' => 'Orders',
//     'earlier-events' => 'Earlier Events',
//     'upcoming-events' => 'Upcoming Events',
//     'schemes' => 'Schemes',
//     'act-rules-notifications' => 'Acts, Rules and Notifications',
//     'rti' => 'RTI',
//     'achievement' => 'Achievements',
//     'underconstruction' => 'Coming Soon',
// ];

// foreach ($pages as $routeName => $title) {
//     Route::get('/' . $routeName, function () use ($title) {
//         return response(
//             '<h1>' . htmlspecialchars($title) . '</h1><p>This page will be migrated from Laravel 8 to Laravel 12.</p>'
//         );
//     })->name($routeName);
// }('tenders');

// // Temporary login page
// Route::get('/login', function () {
//     return '<h1>Login page will be migrated from Laravel 8 to Laravel 12.</h1>';
// })->name('login');


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\ActivityController;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', [HomeController::class, "index"])->name("home");
Route::get('/comming-soon', [HomeController::class, "construction"])->name("underconstruction");
Route::get('/about', [AboutController::class, "index"])->name("about");
Route::get('/contact-us', [HomeController::class, "contactUs"])->name("contact-us");
Route::get('/industry-registration', [AboutController::class, "industryRegistration"])->name("industry-registration");
Route::get('/candidate-registration', [AboutController::class, "candidateRegistration"])->name("candidate-registration");
// Route::get('/about-minister-in-charge', [AboutController::class, "ministerInCharge"])->name("minister-in-charge");
// Route::get('/addtional-chief-secretary', [AboutController::class, "ChiefSecretary"])->name("addtional-chief-secretary");
// Route::get('/key-officials', [AboutController::class, "KeyOfficials"])->name("key-officials");
Route::get('/organization-structure', [AboutController::class, "OrganizationStructure"])->name("organization-structure");
Route::get('/our-mission', [AboutController::class, "OurMission"])->name("our-mission");
Route::get('/tenders', [HomeController::class, "tenders"])->name("tenders");
Route::get('/notices', [HomeController::class, "notices"])->name("notices");
// NM New Notice work
Route::get('/notice-lists', [HomeController::class, "noticeLists"])->name("notice-lists");
Route::get('/policies', [HomeController::class, "policies"])->name("policies");
Route::get('/best-practices', [HomeController::class, "bestPractices"])->name("best-practices");
Route::get('/bgbs', [HomeController::class, "bgbs"])->name("bgbs");
Route::get('/orders', [HomeController::class, "orders"])->name("orders");
Route::get('/earlier-events', [ActivityController::class, "oldEvents"])->name("earlier-events");
Route::get('/upcoming-events', [ActivityController::class, "upcomingEvents"])->name("upcoming-events");
Route::get('/schemes', [HomeController::class, "schemes"])->name("schemes");
Route::get('/act-rules-notifications', [HomeController::class, "actRulesNotifications"])->name("act-rules-notifications");
Route::get('/rti', [HomeController::class, "rti"])->name("rti");
Route::get("/test", [AboutController::class, 'test']);
Route::get("/test-sms", [AboutController::class, 'testSms']);
Route::get('/achievements', [HomeController::class, "achievement"])->name("achievement");
Route::get("/bulk-email-sent", [AboutController::class, 'emailSent']);
Route::get('/activity-file/{filename}', function ($filename) {
    $path = base_path($filename);

    abort_unless(is_file($path), 404);

    return response()->file($path);
})->where('filename', '.*');
Route::get("/verify-otp", [AuthController::class, 'showOtpForm'])->name("verify.otp");
Route::post('/validate-otp', [AuthController::class, "validateOtp"])->name("validate.otp");
Route::post('/resend-otp', [AuthController::class, "resendOtp"])->name("resend.otp");
Route::get('/uploads/{filename}', function ($filename) {
    $path = base_path('uploads/' . basename($filename));

    abort_unless(is_file($path), 404);

    return response()->file($path, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline',
    ]);
})->where('filename', '.*');

Route::get('/documents/{id}/decode', [HomeController::class,'decodePdf'
])->name('documents.decode');

Route::middleware("auth")->group(function () {
    Route::view("/dashboard", "dashboard")->name("dashboard");
    Route::get('/upload-publications', [PublicationController::class, "index"])->name("upload-publications");
    // NM new Notice work
    Route::get('/upload-notices', [PublicationController::class, "uploadNotices"])->name("upload-notices");
    Route::get('/notices-list', [PublicationController::class, "noticelists"])->name("notices-list");
    Route::post('/save-notices', [PublicationController::class, "saveNotices"])->name("save-notices");
    //////////////////////
    Route::get('/upload-activity-events', [ActivityController::class, "index"])->name("upload-activity-events");
    Route::post('/save-activity', [ActivityController::class, "saveActivity"])->name("save-activity");
    Route::post('/save-title', [ActivityController::class, "saveTitle"])->name("save-title");
    Route::get('/activity-events-list', [ActivityController::class, "lists"])->name("activity-events-list");
    Route::get('/activity-events-details/{id}', [ActivityController::class, "showActivityEvents"])->name("activity-events-details");
    Route::get('/publications-list', [PublicationController::class, "lists"])->name("publications-list");
    Route::post('/save-publications', [PublicationController::class, "savePublications"])->name("save-publications");
    Route::post('/change-status', [PublicationController::class, "changeStatus"])->name("change-status");
    Route::post('/activity-change-status', [ActivityController::class, "changeStatus"])->name("activity-change-status");
    Route::post('/activity-update', [ActivityController::class, "updateActivity"])->name("activity-update");
    Route::get('/download-pdf-publications/{id}', [PublicationController::class, 'downloadPublicationsPdf'])->name('pdf.publications-download');
});
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, "login"])->name("login");
    //Route::get('/register', [AuthController::class, "register"])->name("register");
    Route::post('/login', [AuthController::class, "authenticate"])->name("login.authenticate");
});

Route::get('logout', [AuthController::class, "logout"])->name("logout")->middleware("auth");
// Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware("auth"); // suggest from gpt jnc 04-12-2026
Route::get('/clear', function () {
    Artisan::call('optimize:clear');
    Artisan::call('cache:clear');
    Artisan::call('route:clear');

    return "Cache cleared successfully";
});
Route::get('/fix-storage-link', function () {
    Artisan::call('storage:link');
    return 'Storage link created successfully!';
});