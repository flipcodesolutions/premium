<?php

use Illuminate\Support\Facades\Route;


// =========================================================
// FRONTEND CONTROLLERS
// =========================================================

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\BlogPostController;
use App\Http\Controllers\CrmMasterController;
use App\Http\Controllers\InspectionAgreementController;
use App\Http\Controllers\SitemapController;


// =========================================================
// ADMIN CONTROLLERS
// =========================================================

use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\QuoteRequestController as AdminQuoteController;
use App\Http\Controllers\Admin\ContactMessageController as AdminMessageController;
use App\Http\Controllers\Admin\BlogPostController as AdminBlogPostController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\InspectionAgreementController as AdminInspectionAgreementController;
use App\Http\Controllers\Admin\CrmMasterController as AdminCrmMasterController;
use App\Http\Controllers\Admin\PasswordController as AdminPasswordController;
use Illuminate\Support\Facades\Artisan;

// =========================================================
// HOME
// =========================================================

// run the migration 

Route::get('/migration', function () {
    Artisan::call('migrate');

    return nl2br(Artisan::output());
});

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

    

// =========================================================
// ABOUT US
// =========================================================

Route::get('/about', function () {

    return view('about.index');

})->name('about');

Route::permanentRedirect('/about-us', '/about');


// =========================================================
// SERVICES
// =========================================================

// ---------------------------------------------------------
// Services Listing
// ---------------------------------------------------------

Route::get(
    '/services',
    [ServiceController::class, 'index']
)->name('services.index');

Route::redirect('/our-services', '/services', 301);


// =========================================================
// SERVICE DETAIL PAGES
// =========================================================


// ---------------------------------------------------------
// 01. PRE-PURCHASE BUILDING & PEST INSPECTION
// ---------------------------------------------------------

Route::get(
    '/services/pre-purchase-building-and-pest-inspection',
    [ServiceController::class, 'showPrePurchase']
)->name('services.pre-purchase');


// ---------------------------------------------------------
// 02. BUILDING STAGE BY STAGE INSPECTION
// ---------------------------------------------------------

Route::get(
    '/services/building-stage-by-stage-inspection',
    [ServiceController::class, 'showBuildingStage']
)->name('services.building-stage');


// ---------------------------------------------------------
// 03. APARTMENT BUILDING INSPECTION
// ---------------------------------------------------------

Route::get(
    '/services/apartment-building-inspection',
    [ServiceController::class, 'showApartment']
)->name('services.apartment');


// ---------------------------------------------------------
// 04. RISING DAMP INSPECTION
// ---------------------------------------------------------

Route::get(
    '/services/rising-damp-inspection',
    [ServiceController::class, 'showRisingDamp']
)->name('services.rising-damp');


// ---------------------------------------------------------
// 05. POOL BARRIER INSPECTION
// ---------------------------------------------------------

Route::get(
    '/services/pool-barrier-inspection',
    [ServiceController::class, 'showPoolBarrier']
)->name('services.pool-barrier');


// ---------------------------------------------------------
// 06. DILAPIDATION INSPECTION
// ---------------------------------------------------------

Route::get(
    '/services/dilapidation-inspection',
    [ServiceController::class, 'showDilapidation']
)->name('services.dilapidation');

Route::permanentRedirect('/our-services/dilapidation-inspection', '/services/dilapidation-inspection');


// ---------------------------------------------------------
// 07. NEW BUILD HANDOVER INSPECTION
// ---------------------------------------------------------

Route::get(
    '/services/new-build-handover-inspection',
    [ServiceController::class, 'showNewBuildHandover']
)->name('services.new-build-handover');

Route::permanentRedirect('/our-services/new-build-handover-inspection', '/services/new-build-handover-inspection');


// ---------------------------------------------------------
// 08. VENDOR INSPECTION
// ---------------------------------------------------------

Route::get(
    '/services/vendor-inspection',
    [ServiceController::class, 'showVendor']
)->name('services.vendor');

Route::permanentRedirect('/our-services/vendor-inspection', '/services/vendor-inspection');
Route::permanentRedirect('/our-services/vendor-inspections', '/services/vendor-inspection');


// ---------------------------------------------------------
// 09. BUILDERS WARRANTY INSPECTION
// ---------------------------------------------------------

Route::get(
    '/services/builders-warranty-inspection',
    [ServiceController::class, 'showBuildersWarranty']
)->name('services.builders-warranty');


// =========================================================
// DATABASE SERVICE DETAIL
// =========================================================
//
// IMPORTANT:
// This dynamic route MUST stay after all fixed service
// routes above.
//
// Example:
// /services/custom-service
//
// =========================================================

Route::get(
    '/services/{slug}',
    [ServiceController::class, 'show']
)->name('services.show');


// =========================================================
// BLOG
// =========================================================


// ---------------------------------------------------------
// Blog Listing
// ---------------------------------------------------------

Route::get(
    '/blog',
    [BlogPostController::class, 'index']
)->name('blog.index');


// ---------------------------------------------------------
// Blog Detail
// ---------------------------------------------------------

Route::get(
    '/blog/{slug}',
    [BlogPostController::class, 'show']
)->name('blog.show');


// =========================================================
// CRM MASTER PUBLIC PAGES
// =========================================================

Route::get(
    '/crm/{slug}',
    [CrmMasterController::class, 'show']
)->name('crm.show');


// =========================================================
// CONTACT
// =========================================================


// ---------------------------------------------------------
// Contact Page
// ---------------------------------------------------------

Route::get('/contact', function () {

    return view('contact.index');

})->name('contact');

Route::permanentRedirect('/contact-us', '/contact');


// ---------------------------------------------------------
// Contact Form Submit
// ---------------------------------------------------------

Route::post(
    '/contact',
    [ContactController::class, 'store']
)->name('contact.store');


// =========================================================
// GALLERY
// =========================================================

Route::get(
    '/gallery',
    [GalleryController::class, 'index']
)->name('gallery.index');

// Route alias to ensure both route('gallery') and route('gallery.index') resolve safely
Route::redirect('/public-gallery', '/gallery')->name('gallery');


// =========================================================
// INSPECTION AGREEMENT
// =========================================================

Route::get(
    '/inspection-agreement',
    [InspectionAgreementController::class, 'index']
)->name('inspection.agreement');

Route::post(
    '/inspection-agreement',
    [InspectionAgreementController::class, 'store']
)->name('inspection.agreement.store');


// =========================================================
// PRIVACY POLICY
// =========================================================

Route::get('/privacy-policy', function () {
    return view('privacy-policy.index');
})->name('privacy-policy');

Route::permanentRedirect('/privacy', '/privacy-policy');
Route::permanentRedirect('/privacy-and-policy', '/privacy-policy');


// =========================================================
// QUOTE / GET AN ESTIMATE
// =========================================================
//
// IMPORTANT:
//
// GET  /quote
//       ↓
// Redirect to /contact
//
// POST /quote
//       ↓
// QuoteController@store
//
// This prevents:
//
// "The GET method is not supported for route quote."
//
// =========================================================


// ---------------------------------------------------------
// GET /quote
// ---------------------------------------------------------
//
// If an old button/link opens:
//
// http://127.0.0.1:8000/quote
//
// it will redirect to Contact page.
//
Route::get('/quote', function () {


    return redirect()->route('contact');

})->name('quote');



// ---------------------------------------------------------
// POST /quote
// ---------------------------------------------------------
//
// Actual quote form submission.
//

Route::post(
    '/quote',
    [QuoteController::class, 'store']
)->name('quote.store');

Route::post(
    '/quote/submit',
    [QuoteController::class, 'store']
)->name('quote.submit');


// =========================================================
// BOOKING / SCHEDULE INSPECTION
// =========================================================

Route::get(
    '/booking',
    [BookingController::class, 'create']
)->name('booking.create');

Route::post(
    '/booking',
    [BookingController::class, 'store']
)->name('booking.store');

Route::redirect('/book-now', '/booking');


// =========================================================
// ADMIN AUTHENTICATION
// =========================================================


// ---------------------------------------------------------
// Admin Login Page
// ---------------------------------------------------------

Route::get(
    '/login',
    [AdminLoginController::class, 'showLogin']
)->name('login');


// ---------------------------------------------------------
// Admin Login Submit
// ---------------------------------------------------------

Route::post(
    '/login',
    [AdminLoginController::class, 'login']
)->name('login.submit');

Route::redirect('/admin/login', '/login');
Route::redirect('/admin', '/admin/dashboard');


// ---------------------------------------------------------
// Admin Registration
// ---------------------------------------------------------

Route::get(
    '/register',
    [AdminLoginController::class, 'showRegister']
)->name('register');

Route::post(
    '/register',
    [AdminLoginController::class, 'register']
)->name('register.submit');


// ---------------------------------------------------------
// Admin Forgot Password
// ---------------------------------------------------------

Route::get(
    '/forgot-password',
    [AdminLoginController::class, 'showForgotPassword']
)->name('password.request');

Route::post(
    '/forgot-password',
    [AdminLoginController::class, 'sendResetLink']
)->name('password.email');


// ---------------------------------------------------------
// Admin Reset Password
// ---------------------------------------------------------

Route::get(
    '/reset-password/{token}',
    [AdminLoginController::class, 'showResetPassword']
)->name('password.reset');

Route::post(
    '/reset-password',
    [AdminLoginController::class, 'resetPassword']
)->name('password.update');


// ---------------------------------------------------------
// Admin Logout
// ---------------------------------------------------------

Route::post(
    '/logout',
    [AdminLoginController::class, 'logout']
)
->middleware('auth')
->name('logout');


// =========================================================
// ADMIN PANEL
// =========================================================
//
// All routes inside this group require:
//
// 1. User must be logged in
// 2. User role must be "admin"
//
// =========================================================

Route::middleware(['admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {


        // =================================================
        // ADMIN DASHBOARD
        // =================================================

        Route::get(
            '/dashboard',
            [AdminDashboardController::class, 'index']
        )->name('dashboard');


        // =================================================
        // ADMIN SERVICES
        // =================================================

        Route::get(
            '/services',
            [AdminServiceController::class, 'index']
        )->name('services.index');

        Route::get(
            '/services/create',
            [AdminServiceController::class, 'create']
        )->name('services.create');

        Route::post(
            '/services',
            [AdminServiceController::class, 'store']
        )->name('services.store');

        Route::get(
            '/services/{service}/edit',
            [AdminServiceController::class, 'edit']
        )->name('services.edit');

        Route::put(
            '/services/{service}',
            [AdminServiceController::class, 'update']
        )->name('services.update');

        Route::delete(
            '/services/{service}',
            [AdminServiceController::class, 'destroy']
        )->name('services.destroy');

        Route::patch(
            '/services/{service}/toggle-status',
            [AdminServiceController::class, 'toggleStatus']
        )->name('services.toggle-status');


        // =================================================
        // ADMIN BOOKINGS
        // =================================================

        Route::get(
            '/bookings',
            [AdminBookingController::class, 'index']
        )->name('bookings.index');

        Route::get(
            '/bookings/create',
            [AdminBookingController::class, 'create']
        )->name('bookings.create');

        Route::post(
            '/bookings',
            [AdminBookingController::class, 'store']
        )->name('bookings.store');

        Route::get(
            '/bookings/{booking}',
            [AdminBookingController::class, 'show']
        )->name('bookings.show');

        Route::patch(
            '/bookings/{booking}/status',
            [AdminBookingController::class, 'updateStatus']
        )->name('bookings.update-status');

        Route::post(
            '/bookings/{booking}/send-email',
            [AdminBookingController::class, 'sendEmail']
        )->name('bookings.send-email');

        Route::get(
            '/bookings/{booking}/report',
            [AdminBookingController::class, 'report']
        )->name('bookings.report');

        Route::post(
            '/bookings/{booking}/email-report',
            [AdminBookingController::class, 'emailReport']
        )->name('bookings.email-report');

        Route::delete(
            '/bookings/{booking}',
            [AdminBookingController::class, 'destroy']
        )->name('bookings.destroy');


        // =================================================
        // ADMIN QUOTE REQUESTS
        // =================================================

        Route::get(
            '/quotes',
            [AdminQuoteController::class, 'index']
        )->name('quotes.index');

        Route::get(
            '/quotes/{quote}',
            [AdminQuoteController::class, 'show']
        )->name('quotes.show');

        Route::patch(
            '/quotes/{quote}/status',
            [AdminQuoteController::class, 'updateStatus']
        )->name('quotes.update-status');

        Route::post(
            '/quotes/{quote}/send-email',
            [AdminQuoteController::class, 'sendEmail']
        )->name('quotes.send-email');

        Route::delete(
            '/quotes/{quote}',
            [AdminQuoteController::class, 'destroy']
        )->name('quotes.destroy');


        // =================================================
        // ADMIN CONTACT MESSAGES
        // =================================================

        Route::get(
            '/messages',
            [AdminMessageController::class, 'index']
        )->name('messages.index');

        Route::get(
            '/messages/{message}',
            [AdminMessageController::class, 'show']
        )->name('messages.show');

        Route::patch(
            '/messages/{message}/toggle-read',
            [AdminMessageController::class, 'toggleRead']
        )->name('messages.toggle-read');

        Route::post(
            '/messages/{message}/reply',
            [AdminMessageController::class, 'reply']
        )->name('messages.reply');

        Route::delete(
            '/messages/{message}',
            [AdminMessageController::class, 'destroy']
        )->name('messages.destroy');


        // =================================================
        // ADMIN BLOG POSTS
        // =================================================

        Route::get(
            '/blogs',
            [AdminBlogPostController::class, 'index']
        )->name('blogs.index');

        Route::get(
            '/blogs/create',
            [AdminBlogPostController::class, 'create']
        )->name('blogs.create');

        Route::post(
            '/blogs',
            [AdminBlogPostController::class, 'store']
        )->name('blogs.store');

        Route::get(
            '/blogs/{post}/edit',
            [AdminBlogPostController::class, 'edit']
        )->name('blogs.edit');

        Route::put(
            '/blogs/{post}',
            [AdminBlogPostController::class, 'update']
        )->name('blogs.update');

        Route::delete(
            '/blogs/{post}',
            [AdminBlogPostController::class, 'destroy']
        )->name('blogs.destroy');

        Route::patch(
            '/blogs/{post}/toggle-status',
            [AdminBlogPostController::class, 'toggleStatus']
        )->name('blogs.toggle-status');


        // =================================================
        // ADMIN GALLERY PHOTOS
        // =================================================

        Route::get(
            '/galleries',
            [AdminGalleryController::class, 'index']
        )->name('galleries.index');

        Route::get(
            '/galleries/create',
            [AdminGalleryController::class, 'create']
        )->name('galleries.create');

        Route::post(
            '/galleries',
            [AdminGalleryController::class, 'store']
        )->name('galleries.store');

        Route::get(
            '/galleries/{gallery}/edit',
            [AdminGalleryController::class, 'edit']
        )->name('galleries.edit');

        Route::put(
            '/galleries/{gallery}',
            [AdminGalleryController::class, 'update']
        )->name('galleries.update');

        Route::delete(
            '/galleries/{gallery}',
            [AdminGalleryController::class, 'destroy']
        )->name('galleries.destroy');

        Route::patch(
            '/galleries/{gallery}/toggle-status',
            [AdminGalleryController::class, 'toggleStatus']
        )->name('galleries.toggle-status');

        Route::post(
            '/galleries/sync-defaults',
            [AdminGalleryController::class, 'syncDefaults']
        )->name('galleries.sync-defaults');


        // =================================================
        // ADMIN INSPECTION AGREEMENTS
        // =================================================

        Route::get(
            '/agreements',
            [AdminInspectionAgreementController::class, 'index']
        )->name('agreements.index');

        Route::get(
            '/agreements/{agreement}',
            [AdminInspectionAgreementController::class, 'show']
        )->name('agreements.show');

        Route::get(
            '/agreements/{agreement}/print',
            [AdminInspectionAgreementController::class, 'print']
        )->name('agreements.print');

        Route::patch(
            '/agreements/{agreement}/status',
            [AdminInspectionAgreementController::class, 'updateStatus']
        )->name('agreements.update-status');

        Route::post(
            '/agreements/{agreement}/send-email',
            [AdminInspectionAgreementController::class, 'sendEmail']
        )->name('agreements.send-email');

        Route::delete(
            '/agreements/{agreement}',
            [AdminInspectionAgreementController::class, 'destroy']
        )->name('agreements.destroy');


        // =================================================
        // ADMIN CRM MASTER
        // =================================================

        Route::get(
            '/crm-masters',
            [AdminCrmMasterController::class, 'index']
        )->name('crm-masters.index');

        Route::get(
            '/crm-masters/create',
            [AdminCrmMasterController::class, 'create']
        )->name('crm-masters.create');

        Route::post(
            '/crm-masters',
            [AdminCrmMasterController::class, 'store']
        )->name('crm-masters.store');

        Route::get(
            '/crm-masters/{crmMaster}/edit',
            [AdminCrmMasterController::class, 'edit']
        )->name('crm-masters.edit');

        Route::put(
            '/crm-masters/{crmMaster}',
            [AdminCrmMasterController::class, 'update']
        )->name('crm-masters.update');

        Route::delete(
            '/crm-masters/{crmMaster}',
            [AdminCrmMasterController::class, 'destroy']
        )->name('crm-masters.destroy');

        Route::patch(
            '/crm-masters/{crmMaster}/toggle-status',
            [AdminCrmMasterController::class, 'toggleStatus']
        )->name('crm-masters.toggle-status');


        // =================================================
        // ADMIN CHANGE PASSWORD
        // =================================================

        Route::get(
            '/change-password',
            [AdminPasswordController::class, 'edit']
        )->name('password.edit');

        Route::put(
            '/change-password',
            [AdminPasswordController::class, 'update']
        )->name('password.update');

        Route::redirect('/inspection-agreements', '/admin/agreements');
        Route::redirect('/inspection-agreement', '/admin/agreements');

    });

// =========================================================
// SITEMAP (DYNAMIC XML & SITEMAP.HTML)
// =========================================================

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/sitemap.html', [SitemapController::class, 'index'])->name('sitemap.html');
Route::get('/sitemap', [SitemapController::class, 'index'])->name('sitemap.index');

// =========================================================
// RUN MIGRATIONS HELPER (FOR LIVE / SHARED HOSTING)
// =========================================================

Route::get('/run-migration', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        $output = \Illuminate\Support\Facades\Artisan::output();
        return response('<div style="font-family:sans-serif;padding:30px;background:#f0fdf4;color:#166534;border-radius:8px;border:1px solid #bbf7d0;"><h2>✅ Migration Completed Successfully!</h2><pre style="background:#fff;padding:15px;border-radius:4px;border:1px solid #ddd;color:#333;">' . e($output) . '</pre><p><a href="/admin/crm-masters" style="display:inline-block;padding:8px 16px;background:#16a34a;color:#fff;text-decoration:none;border-radius:4px;">Go to CRM Master Admin</a></p></div>');
    } catch (\Exception $e) {
        return response('<div style="font-family:sans-serif;padding:30px;background:#fef2f2;color:#991b1b;border-radius:8px;border:1px solid #fecaca;"><h2>❌ Migration Failed</h2><pre style="background:#fff;padding:15px;border-radius:4px;border:1px solid #ddd;color:#333;">' . e($e->getMessage()) . '</pre></div>', 500);
    }
});
