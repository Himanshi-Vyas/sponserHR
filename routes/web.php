<?php


use App\Http\Controllers\BlogController;

use App\Http\Controllers\HomeController;

use App\Http\Controllers\PageController;

use App\Http\Controllers\CurrencyController;

use App\Http\Controllers\LanguageController;

use App\Http\Controllers\AizUploadController;

use App\Http\Controllers\ServicesController;

use App\Http\Controllers\MoreController;

use App\Http\Controllers\Auth\LoginController;


Route::get('/refresh-csrf', function () {

    return csrf_token();

});


// AIZ Uploader 


Route::controller(AizUploadController::class)->group(function () {

    Route::post('/aiz-uploader', 'show_uploader');

    Route::post('/aiz-uploader/upload', 'upload');

    Route::get('/aiz-uploader/get_uploaded_files', 'get_uploaded_files');

    Route::post('/aiz-uploader/get_file_by_ids', 'get_preview_files');

    Route::get('/aiz-uploader/download/{id}', 'attachment_download')->name('download_attachment');

});



Route::group(['middleware' => 'prevent-back-history'], function () {

    Auth::routes(['verify' => true]);

});


// Login


Route::controller(LoginController::class)->group(function () {

    Route::get('/logout', 'logout');

    Route::get('/social-login/redirect/{provider}', 'redirectToProvider')->name('social.login');

    Route::get('/social-login/{provider}/callback', 'handleProviderCallback')->name('social.callback');

    //Apple Callback

    Route::post('/apple-callback', 'handleAppleCallback');

    Route::get('/account-deletion', 'account_deletion')->name('account_delete');



});


Route::controller(VerificationController::class)->group(function () {

    Route::get('/email/resend', 'resend')->name('verification.resend');

    Route::get('/verification-confirmation/{code}', 'verification_confirmation')->name('email.verification.confirmation');

});

Route::controller(HomeController::class)->group(function () {

    Route::get('/email_change/callback', 'email_change_callback')->name('email_change.callback');

    Route::post('/password/reset/email/submit', 'reset_password_with_code')->name('password.update');

    Route::get('/users/login', 'login')->name('user.login');

    Route::get('/seller/login', 'login')->name('seller.login');

    Route::get('/deliveryboy/login', 'login')->name('deliveryboy.login');

    Route::get('/users/registration', 'registration')->name('user.registration');

    Route::post('/register', 'registration_store')->name('register');

    Route::post('/users/login/cart', 'cart_login')->name('cart.login.submit');

    Route::get('/contact-us', 'contact_us')->name('contact.us');

    Route::get('/about-us', 'about_us')->name('about.us');

    Route::get('/sponser-license-requirements', 'sponsor_licence_requirements')->name('sponsor.licence.requirements');

    Route::get('/home-office-interview-audit-preparation', 'home_office_interview')->name('home.office.interview');

    Route::get('/for-employers', 'for_employers')->name('for.employers');

    Route::get('/self-sponsor-route', 'self_sponsor_route')->name('self.sponsor.route');

    Route::get('/sponsor-hr-license-services', 'sponsor_hr_license_services')->name('sponsor.hr.license.services');

    Route::get('/lead-gen', 'lead_gen')->name('lead.gen');

    Route::get('/tender-writing', 'tender_writing')->name('tender.writing');

    Route::get('/why-us', 'why_us')->name('why.us');

    Route::get('/pricing', 'pricing')->name('pricing');

    Route::get('/company-register/{slug}', 'company_register')->name('company.register');

    Route::post('/company-register-store', 'company_register_store')->name('company.register.store');

    Route::get('/company-register/new/{slug}', 'company_register_new')->name('company.register.new');

    Route::post('/company-register-store-new', 'company_register_store_new')->name('company.register.store.new');

    Route::get('/sponsorhr-compliance', 'sponsorhr_compliance')->name('uk.self.sponsorship');

    Route::get('/additional-features-of-sponsorhr-software', 'additional_features')->name('business.for.sale');

    Route::post('/store-contact-us', 'contact_us_store')->name('store.contact.us');

    Route::post('/store-demo-enquiry', 'demo_enquiry_store')->name('demo.enquiry.store');

    Route::get('/stores', 'stores')->name('stores');

    Route::post('/add/prepsun', 'add_prepsun')->name('add.prepsun');

    Route::post('/user/login/custom', 'customLogin')->name('custom_login');

    Route::post('/customer/verify', 'login_check')->name('login-check');

     Route::post('/front/login', 'login_otp')->name('front.login.otp');


    //Home Page

    Route::get('/', 'index')->name('home');


   //login without pop up

    Route::post('/front/login', 'login_otp')->name('front.login.otp');

    Route::post('/customer/verify', 'login_check')->name('login-check');

    Route::get('/terms-conditions', 'terms')->name('terms.condition');

    Route::get('/privacy-policy', 'privacy_policy')->name('privacy.policy');

    


});



// Language Switch

Route::post('/language', [LanguageController::class, 'changeLanguage'])->name('language.change');

// Currency Switch

Route::post('/currency', [CurrencyController::class, 'changeCurrency'])->name('currency.change');


//Stripe END





// Subscribe


Route::resource('subscribers', SubscriberController::class);

Route::group(['middleware' => ['user', 'verified', 'unbanned']], function () {

    Route::controller(HomeController::class)->group(function () {

        Route::get('/dashboard', 'dashboard')->name('dashboard')->middleware(['prevent-back-history']);

        Route::get('/profile', 'profile')->name('profile');

        Route::post('/new-user-verification', 'new_verify')->name('user.new.verify');

        Route::post('/new-user-email', 'update_email')->name('user.change.email');

        Route::post('/user/update-profile', 'userProfileUpdate')->name('user.profile.update');

        Route::get('/stripe/checkout', 'stripe_checkout')->name('stripe.checkout');
    });


    Route::get('/all-notifications', [NotificationController::class, 'index'])->name('all-notifications');

});

//Blog Section

Route::controller(BlogController::class)->group(function () {

    Route::get('/your-business', 'all_blog')->name('services');

    Route::get('/your-business/{slug}', 'blog_details')->name('services.details');

    Route::get('/ajax/search/blogs', 'ajaxSearch')->name('ajax.search.blogs');


});


Route::controller(PageController::class)->group(function () {

    //mobile app balnk page for webview

    Route::get('/mobile-page/{slug}', 'mobile_custom_page')->name('mobile.custom-pages');

    //Custom page

    Route::get('/{slug}', 'show_custom_page')->name('custom-pages.show_custom_page');

});

Route::any('/stripe/payment/response', [HomeController::class, 'stripe_response']);

Route::any('/stripe/checkout', [HomeController::class, 'stripe_checkout']);


use App\Http\Controllers\LeadController;

Route::post('/discovery-call', [LeadController::class, 'storeHome'])->name('lead.home.store');
Route::post('/contact/submit', [LeadController::class, 'storeContact'])->name('lead.contact.store');
