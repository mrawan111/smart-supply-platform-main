<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Front\Home as HomePage;
use App\Livewire\Front\ContactUs as ContactUsPage;
use App\Livewire\Front\Notifications as NotificationsPage;
use App\Livewire\Front\AboutUs as AboutUsPage;
use App\Livewire\Front\PrivacyPolicie as PrivacyPoliciePage;
use App\Livewire\Front\JobOffer as JobOfferPage;
use App\Livewire\Front\ShowJobOffer as ShowJobOfferPage;

Route::middleware(['lang','visitor'])
 ->group(function () {

// Public home page
Route::get('/', HomePage::class)->name('home');
Route::get('/home', HomePage::class)->name('login');
// contact-us
Route::get('/contact-us', ContactUsPage::class)->name('contact');
// about-us
Route::get('/about-us', AboutUsPage::class)->name('about');

// job-offers
Route::get('/job-offers', JobOfferPage::class)->name('job-offers');
// job-offers
Route::get('/job-offers/{id}', ShowJobOfferPage::class)->name('job-offers.show');

// privacy_policies
Route::get('/privacy-policie/{type}',  PrivacyPoliciePage::class)->name('privacy-policie');

// // Notifications.php
// Route::get('/notifications', ContactUsPage::class)->name('notifications');


 });
// ===============================
// Admin + Manager routes
// ===============================
Route::middleware(['auth','checkUserStatus','visitor', 'lang','role:admin,manager'])
    ->prefix('admin')
    ->as('admin.')
    ->group(function () {
        require __DIR__ . '/admin.php';
    });

// ===============================
// Employee + Vendor + Owner routes
// ===============================
Route::middleware([ 'auth','checkUserStatus', 'lang' ,'role:employee,vendor,owner'])
    ->prefix('employee')
    ->as('employee.')
    ->group(function () {
        require __DIR__ . '/vendor.php';
    });

// ===============================
// Customer routes
// ===============================
Route::middleware(['auth','checkUserStatus','visitor', 'lang','role:customer'])
    ->prefix('customer')
    ->as('customer.')
    ->group(function () {
        require __DIR__ . '/customer.php';
    });



Route::get('my-lang/{locale}', function ($locale) {
if (in_array($locale, ['en', 'ar'])) {
Session::put('locale', $locale);
}
return redirect()->back();
})->name('my-lang');





// Add this route in your routes/web.php file inside the employee group

Route::get('/products/download-template', [
    \App\Http\Controllers\Employee\ExcelTemplateController::class, 
    'downloadProductsTemplate'
])->name('employee.products.download-template');