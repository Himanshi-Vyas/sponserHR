<?php


use App\Http\Controllers\AddonController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AizUploadController;
use App\Http\Controllers\BlogCategoryController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BusinessSettingsController;
use App\Http\Controllers\CarrierController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\FlashDealController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\StateController;
use App\Http\Controllers\UpdateController;
use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\EnquiryController;


/*

  |--------------------------------------------------------------------------

  | Admin Routes

  |--------------------------------------------------------------------------



 */



//Update Routes



Route::controller(UpdateController::class)->group(function () {

    Route::post('/update', 'step0')->name('update');

    Route::get('/update/step1', 'step1')->name('update.step1');

    Route::get('/update/step2', 'step2')->name('update.step2');

    Route::get('/update/step3', 'step3')->name('update.step3');
    Route::post('/purchase_code', 'purchase_code')->name('update.code');

});



Route::get('/admin', [AdminController::class, 'admin_dashboard'])->name('admin.dashboard')->middleware(['auth', 'admin', 'prevent-back-history']);

Route::group(['prefix' => 'admin', 'middleware' => ['auth', 'admin', 'prevent-back-history']], function() {


    // category

    Route::resource('categories', CategoryController::class);

    Route::controller(CategoryController::class)->group(function () {

        Route::get('/categories/edit/{id}', 'edit')->name('categories.edit');

        Route::get('/categories/destroy/{id}', 'destroy')->name('categories.destroy');

        Route::post('/categories/featured', 'updateFeatured')->name('categories.featured');

    });



    // Customer

    Route::resource('customers', CustomerController::class);

    Route::controller(CustomerController::class)->group(function () {

        Route::get('customers_ban/{customer}', 'ban')->name('customers.ban');

        Route::get('/customers/login/{id}', 'login')->name('customers.login');

        Route::get('/customers/destroy/{id}', 'destroy')->name('customers.destroy');

        Route::post('/bulk-customer-delete', 'bulk_customer_delete')->name('bulk-customer-delete');

    });




    Route::resource('profile', ProfileController::class);

    // Business Settings

    Route::controller(BusinessSettingsController::class)->group(function () {

        Route::post('/business-settings/update', 'update')->name('business_settings.update');

        Route::post('/business-settings/update/activation', 'updateActivationSettings')->name('business_settings.update.activation');

        Route::get('/general-setting', 'general_setting')->name('general_setting.index');


        Route::get('/activation', 'activation')->name('activation.index');


        Route::get('/payment-method', 'payment_method')->name('payment_method.index');


        Route::get('/file_system', 'file_system')->name('file_system.index');

        Route::get('/social-login', 'social_login')->name('social_login.index');

        Route::get('/smtp-settings', 'smtp_settings')->name('smtp_settings.index');

        Route::get('/google-analytics', 'google_analytics')->name('google_analytics.index');

        Route::get('/google-recaptcha', 'google_recaptcha')->name('google_recaptcha.index');

        Route::get('/google-map', 'google_map')->name('google-map.index');

        Route::get('/google-firebase', 'google_firebase')->name('google-firebase.index');


        //Facebook Settings


        Route::get('/facebook-chat', 'facebook_chat')->name('facebook_chat.index');


        Route::post('/facebook_chat', 'facebook_chat_update')->name('facebook_chat.update');


        Route::get('/facebook-comment', 'facebook_comment')->name('facebook-comment');


        Route::post('/facebook-comment', 'facebook_comment_update')->name('facebook-comment.update');


        Route::post('/facebook_pixel', 'facebook_pixel_update')->name('facebook_pixel.update');

        Route::post('/env_key_update', 'env_key_update')->name('env_key_update.update');

        Route::post('/payment_method_update', 'payment_method_update')->name('payment_method.update');

        Route::post('/google_analytics', 'google_analytics_update')->name('google_analytics.update');

        Route::post('/google_recaptcha', 'google_recaptcha_update')->name('google_recaptcha.update');

        Route::post('/google-map', 'google_map_update')->name('google-map.update');

        Route::post('/google-firebase', 'google_firebase_update')->name('google-firebase.update');


        Route::get('/verification/form', 'seller_verification_form')->name('seller_verification_form.index');

        Route::post('/verification/form', 'seller_verification_form_update')->name('seller_verification_form.update');

        Route::get('/vendor_commission', 'vendor_commission')->name('business_settings.vendor_commission');


        Route::post('/vendor_commission_update', 'vendor_commission_update')->name('business_settings.vendor_commission.update');

        //Shipping Configuration

        Route::get('/shipping_configuration', 'shipping_configuration')->name('shipping_configuration.index');

        Route::post('/shipping_configuration/update', 'shipping_configuration_update')->name('shipping_configuration.update');

        // Order Configuration

        Route::get('/order-configuration', 'order_configuration')->name('order_configuration.index');


    });

    Route::get('/demo/enquiry', [EnquiryController::class, 'domo_enquiry'])->name('admin.domo.enquiry');

    Route::get('/domo/enquiry/destroy/{id}', [EnquiryController::class, 'domo_destroy'])->name('admin.domo.enquiry.destroy');

    Route::get('/contact/enquiry', [EnquiryController::class, 'contact_enquiry'])->name('admin.contact.enquiry');

    Route::get('/contact/enquiry/destroy/{id}', [EnquiryController::class, 'contact_destroy'])->name('admin.contact.enquiry.destroy');

    Route::get('/kyc-form/enquiry', [EnquiryController::class, 'kyc_form_enquiry'])->name('admin.kyc.form.enquiry');

    Route::get('/kyc-form/enquiry/details/{id}', [EnquiryController::class, 'kyc_form_enquiry_details'])->name('admin.kyc.form.enquiry.details');


    Route::get('/risk-form/enquiry', [EnquiryController::class, 'risk_form_enquiry'])->name('admin.risk.form.enquiry');


    Route::get('/risk-form/enquiry/details/{id}', [EnquiryController::class, 'risk_form_enquiry_details'])->name('admin.risk.form.enquiry.details');
    


    // website setting


    Route::group(['prefix' => 'website'], function() {

        Route::controller(WebsiteController::class)->group(function () {

            Route::get('/footer', 'footer')->name('website.footer');

            Route::get('/header', 'header')->name('website.header');

            Route::get('/appearance', 'appearance')->name('website.appearance');

            Route::get('/pages', 'pages')->name('website.pages');


        });

       

        // Custom Page

        Route::resource('custom-pages', PageController::class);

        Route::controller(PageController::class)->group(function () {

            Route::get('/custom-pages/edit/{id}', 'edit')->name('custom-pages.edit');
            Route::get('/custom-pages/destroy/{id}', 'destroy')->name('custom-pages.destroy');
        });

    });


    // Staff Roles

    Route::resource('roles', RoleController::class);

    Route::controller(RoleController::class)->group(function () {

        Route::get('/roles/edit/{id}', 'edit')->name('roles.edit');

        Route::get('/roles/destroy/{id}', 'destroy')->name('roles.destroy');

        // Add Permissiom

        Route::post('/roles/add_permission', 'add_permission')->name('roles.permission');

    });


    // Staff

    Route::resource('staffs', StaffController::class);

    Route::get('/staffs/destroy/{id}', [StaffController::class, 'destroy'])->name('staffs.destroy');


    //Blog cateory

    Route::resource('blog-category', BlogCategoryController::class);

    Route::get('/blog-category/destroy/{id}', [BlogCategoryController::class, 'destroy'])->name('blog-category.destroy');



    // Blog


    Route::resource('services', BlogController::class);

    Route::controller(BlogController::class)->group(function () {

        Route::get('/services/destroy/{id}', 'destroy')->name('services.destroy');

        Route::post('/services/change-status', 'change_status')->name('services.change.status');

    });



    // Countries

    Route::resource('countries', CountryController::class);

    Route::post('/countries/status', [CountryController::class, 'updateStatus'])->name('countries.status');

    // States

    Route::resource('states', StateController::class);

	Route::post('/states/status', [StateController::class, 'updateStatus'])->name('states.status');



    // Zones

    Route::resource('zones', ZoneController::class);

    Route::get('/zones/destroy/{id}', [ZoneController::class, 'destroy'])->name('zones.destroy');

    Route::resource('cities', CityController::class);

    Route::controller(CityController::class)->group(function () {

        Route::get('/cities/edit/{id}', 'edit')->name('cities.edit');

        Route::get('/cities/destroy/{id}', 'destroy')->name('cities.destroy');

        Route::post('/cities/status', 'updateStatus')->name('cities.status');

    });

    Route::view('/system/update', 'backend.system.update')->name('system_update');

    Route::view('/system/server-status', 'backend.system.server_status')->name('system_server');


    // uploaded files

    Route::resource('/uploaded-files', AizUploadController::class);

    Route::controller(AizUploadController::class)->group(function () {

        Route::any('/uploaded-files/file-info', 'file_info')->name('uploaded-files.info');

        Route::get('/uploaded-files/destroy/{id}', 'destroy')->name('uploaded-files.destroy');

        Route::post('/bulk-uploaded-files-delete', 'bulk_uploaded_files_delete')->name('bulk-uploaded-files-delete');

        Route::get('/all-file', 'all_file');

    });

    Route::get('/all-notification', [NotificationController::class, 'index'])->name('admin.all-notification');

    Route::get('/clear-cache', [AdminController::class, 'clearCache'])->name('cache.clear');
  Route::get('/admin-permissions', [RoleController::class, 'create_admin_permissions']);



});



