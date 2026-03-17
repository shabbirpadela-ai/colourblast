<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ParentController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SchoolController;
use App\Http\Controllers\Admin\GeneralEnquiryController;
use App\Http\Controllers\Admin\EventEnquiryController;
use App\Http\Controllers\Admin\UserEnquiryController;
use App\Http\Controllers\Admin\ReportingController;
use App\Http\Controllers\StripePaymentController;
use App\Http\Controllers\OrganisationEventController;

 
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AuthController::class, 'showLoginForm'])->name('/');
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/school/list', [SchoolController::class, 'index'])->name('/school/list');
        Route::get('/school/create', [SchoolController::class, 'create'])->name('/school/create');
        Route::post('/school/create-school', [SchoolController::class, 'create'])->name('/school/create-school');
        Route::get('/school/edit/{id}', [SchoolController::class, 'edit'])->name('/school/edit');
        Route::post('/school/update', [SchoolController::class, 'update'])->name('/school/update');
        Route::get('/school/delete/{id}', [SchoolController::class, 'delete'])->name('/school/delete'); 
        Route::get('/school/enquiry', [SchoolController::class, 'enquiry'])->name('/school/enquiry');
        Route::get('/school/search', [SchoolController::class, 'ajaxSearch'])->name('/school/search');

        Route::get('/contact/general', [GeneralEnquiryController::class, 'index'])->name('/contact/general');
        Route::get('/contact/event', [EventEnquiryController::class, 'index'])->name('/contact/event');
        Route::get('/contact/user', [UserEnquiryController::class, 'index'])->name('/contact/user');

        Route::get('/parents/list', [ParentController::class, 'index'])->name('/parents/list');
        Route::get('/students/list', [StudentController::class, 'index'])->name('/students/list');


        Route::get('/events/list', [EventController::class, 'index'])->name('/events/list');
        Route::get('/users/list', [UserController::class, 'index'])->name('/users/list');
        Route::get('/users/create', [UserController::class, 'create'])->name('/users/create');
        Route::post('/users/store', [UserController::class, 'store'])->name('/users/store');
        Route::get('/users/edit/{id}', [UserController::class, 'edit'])->name('/users/edit');
        Route::post('/users/update', [UserController::class, 'update'])->name('/users/update');
        Route::get('/users/delete/{id}', [UserController::class, 'delete'])->name('/users/delete');


        Route::get('/reporitng/profile', [ReportingController::class, 'index'])->name('/reporitng/profile');
        Route::get('ajaxReporting', [ReportingController::class, 'ajaxReporting'])->name('ajaxReporting');
        Route::get('ajaxclass_fundraising_reporting', [ReportingController::class, 'ajaxclass_fundraising_reporting'])->name('ajaxclass_fundraising_reporting');
        
        Route::get('/reporitng/registration', [ReportingController::class, 'registration'])->name('/reporitng/registration');
        Route::get('/reporitng/donation', [ReportingController::class, 'donation'])->name('/reporitng/donation');
        Route::get('/reporitng/packing', [ReportingController::class, 'packing'])->name('/reporitng/packing');
        Route::get('/reporitng/class', [ReportingController::class, 'class'])->name('/reporitng/class');
        Route::get('/reporitng/student', [ReportingController::class, 'student'])->name('/reporitng/student');
        Route::get('/reporitng/sponsor', [ReportingController::class, 'sponsor'])->name('/reporitng/sponsor');
        Route::get('/reporitng/activefund', [ReportingController::class, 'activefund'])->name('/reporitng/activefund');
        Route::get('/reporitng/incentive', [ReportingController::class, 'incentive'])->name('/reporitng/incentive');
        Route::get('/reporitng/product-sale', [ReportingController::class, 'productSale'])->name('/reporitng/product-sale');
        Route::get('/reporitng/school-registration', [ReportingController::class, 'schoolRegistration'])->name('/reporitng/school-registration');
        Route::get('/reporitng/DIY-order', [ReportingController::class, 'DIYOrder'])->name('/reporitng/DIY-order');
    });
});
 

Auth::routes();
Route::get('/',[App\Http\Controllers\HomeController::class, 'index'])->name('/');
Route::get('/findmyschoolorclub', [App\Http\Controllers\HomeController::class, 'findmyschoolorclub'])->name('findmyschoolorclub');
Route::get('/donate', [App\Http\Controllers\HomeController::class, 'donate'])->name('donate');
Route::get('/programs', [App\Http\Controllers\HomeController::class, 'programs'])->name('programs');
Route::get('/about', [App\Http\Controllers\HomeController::class, 'about'])->name('about');
Route::get('/faq', [App\Http\Controllers\HomeController::class, 'faq'])->name('faq');
Route::get('/help-guide', [App\Http\Controllers\HomeController::class, 'helpGuide'])->name('help.guide');
Route::get('/product-safety', [App\Http\Controllers\HomeController::class, 'productSafety'])->name('product-safety');
// Route::get('/online-safety', [App\Http\Controllers\HomeController::class, 'onlineSafety'])->name('online-safety'); 
Route::get('/online-platform', [App\Http\Controllers\HomeController::class, 'onlinePlatform'])->name('online-platform');


Route::get('/update-details', [App\Http\Controllers\HomeController::class, 'updateDetails'])->name('update-details'); 

Route::get('/general-enquiry', [App\Http\Controllers\GeneralEnquiryController::class, 'index'])->name('general-enquiry');  
Route::post('/create-general-enquiry', [App\Http\Controllers\GeneralEnquiryController::class, 'create'])->name('create-general-enquiry');  

Route::get('/event-enquiry', [App\Http\Controllers\EventEnquiryController::class, 'index'])->name('event-enquiry');  
Route::post('/create-event-enquiry', [App\Http\Controllers\EventEnquiryController::class, 'create'])->name('create-event-enquiry');  

Route::get('/user-enquiry', [App\Http\Controllers\UserEnquiryController::class, 'index'])->name('user-enquiry');  
Route::post('/create-user-enquiry', [App\Http\Controllers\UserEnquiryController::class, 'create'])->name('create-user-enquiry');  
Route::get('/terms-condition', [App\Http\Controllers\HomeController::class, 'termsCondition'])->name('terms-condition');  
Route::get('/privacy-policy', [App\Http\Controllers\HomeController::class, 'privacyPolicy'])->name('privacy-policy');  
Route::get('/enviro-focus', [App\Http\Controllers\HomeController::class, 'enviroFocus'])->name('enviro-focus');  

Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');  
Route::get('/create-website-page', [OrganisationEventController::Class, 'create'])->name('create-website-page');  
Route::resource('organisation_events', OrganisationEventController::class);  
Route::get('/campaign', [App\Http\Controllers\DashboardController::class, 'campaign'])->name('campaign');
Route::get('/campaign_summary', [App\Http\Controllers\DashboardController::class, 'campaign_summary'])->name('campaign_summary');
Route::get('/organisation', [App\Http\Controllers\DashboardController::class, 'organisation'])->name('organisation');
Route::post('/get_donations', [App\Http\Controllers\DashboardController::class, 'getDonations'])->name('getDonations');
Route::get('/ajax-profiles', [App\Http\Controllers\DashboardController::class, 'ajaxProfiles'])->name('ajax.profiles');
Route::get('/ajax-reporting', [App\Http\Controllers\DashboardController::class, 'ajaxReporting'])->name('ajax.reporting'); 
Route::get('/ajax-donate-reporting', [App\Http\Controllers\DashboardController::class, 'ajaxdonateReporting'])->name('ajax.donatereporting'); 
Route::get('/ajax-class_fundraising_reporting', [App\Http\Controllers\DashboardController::class, 'ajaxclass_fundraising_reporting'])->name('ajax.class_fundraising_reporting'); 
Route::post('/get_class_child', [App\Http\Controllers\DashboardController::class, 'ajax_get_class_child'])->name('ajax.get_class_child'); 
Route::get('/leader-board', [App\Http\Controllers\DashboardController::class, 'leaderBoard'])->name('leader-board');
Route::get('/leader-board-class', [App\Http\Controllers\DashboardController::class, 'leaderBoardClass']) ->name('leader-board-class'); 
Route::get('/leader-board-fundraise', [App\Http\Controllers\DashboardController::class, 'leaderBoardFundraise']) ->name('leader-board-fundraise');




Route::get('/sponsor', [App\Http\Controllers\SponsorController::class, 'index'])->name('sponsor');
Route::post('/sponsor_form', [App\Http\Controllers\SponsorController::class, 'sponsor_form'])->name('sponsor_form');


Route::post('/school_form', [App\Http\Controllers\HomeController::class, 'school_form'])->name('school_form');
Route::post('/verify_school_email', [App\Http\Controllers\HomeController::class, 'verify_school_email'])->name('verify_school_email');


Route::get('/state/{state}', [App\Http\Controllers\HomeController::class, 'state'])->name('state');  
Route::get('/dstate/{state}', [App\Http\Controllers\HomeController::class, 'dstate'])->name('dstate');  
Route::post('/state_search', [App\Http\Controllers\HomeController::class, 'state_search'])->name('state_search');  
Route::post('/dstate_search', [App\Http\Controllers\HomeController::class, 'dstate_search'])->name('dstate_search');  
Route::get('/registration-time', [App\Http\Controllers\SchoolController::class, 'registrationAvailability'])->name('registration-time');
Route::get('/student-parent-registrations', [App\Http\Controllers\SchoolController::class, 'studentParentRegistrations'])->name('student-parent-registrations');
Route::get('/register-a-fundraiser', [App\Http\Controllers\SchoolController::class, 'studentParentRegistrations_fundraiser'])->name('register-a-fundraiser');
Route::get('/sponsor-a-fundraiser', [App\Http\Controllers\SchoolController::class, 'studentParentRegistrations_sponsor'])->name('sponsor-a-fundraiser');
Route::get('/profile_search', [App\Http\Controllers\SchoolController::class, 'profileSearch'])->name('profile_search');


Route::post('/parent-child-registration', [App\Http\Controllers\ParentsController::class, 'parentChildRegistration'])->name('parent.child.registration'); 

Route::get('/parentDashbaord', [App\Http\Controllers\ParentsController::class, 'parentDashbaord'])->name('parentDashbaord'); 
Route::get('/parent-dashboard-more', [App\Http\Controllers\ParentsController::class, 'parentDashboardMore'])->name('parentDashboardMore');


Route::post('/parentUpdate', [App\Http\Controllers\ParentsController::class, 'parentUpdate'])->name('parentUpdate'); 
Route::post('/password_verify', [App\Http\Controllers\ParentsController::class, 'password_verify'])->name('password_verify'); 
Route::post('/password_update', [App\Http\Controllers\ParentsController::class, 'password_update'])->name('password_update'); 
Route::get('/parent-faqs', [App\Http\Controllers\ParentsController::class, 'parentFaqs'])->name('parent-faqs'); 
Route::get('/invoice', [App\Http\Controllers\ParentsController::class, 'invoice'])->name('invoice');
Route::post('/email_verify', [App\Http\Controllers\ParentsController::class, 'email_verify'])->name('email_verify'); 


Route::post('/updateChild', [App\Http\Controllers\ChildController::class, 'updateChild'])->name('updateChild'); 
Route::post('/social_share',[App\Http\Controllers\SocialController::class, 'socialShare'])->name('social_share');
Route::get('/profile',[App\Http\Controllers\ChildController::class, 'profile'])->name('profile');
Route::get('/profile_rate',[App\Http\Controllers\ChildController::class, 'profileRate'])->name('profile_rate');
Route::get('/corporate', [App\Http\Controllers\ChildController::class, 'corporate'])->name('corporate');
Route::post('/update_note',[App\Http\Controllers\ChildController::class, 'update_note'])->name('update_note');
Route::post('/nickname_verify',[App\Http\Controllers\ChildController::class, 'nickname_verify'])->name('nickname_verify');
 

Route::post('/donate', [App\Http\Controllers\DonationController::class, 'donate'])->name('donate');

//For Stripe Payemnt
Route::get('/checkout', [StripePaymentController::class, 'checkout'])->name('checkout');
Route::post('/payment', [StripePaymentController::class, 'payment'])->name('payment');


Route::get('/download-pdf', [App\Http\Controllers\ParentsController::class, 'downloadPDF'])->name('download-pdf');
Route::get('/print', [App\Http\Controllers\ParentsController::class, 'print'])->name('print');

//For Stripe Webhook
Route::post('/stripe/webhook', [StripePaymentController::class, 'webhook']);