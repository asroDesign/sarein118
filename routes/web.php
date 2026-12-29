<?php

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\Front\EstateCommerceController;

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

Route::get('/confirm', [\App\Http\Controllers\UserController::class,'confirm'])->middleware('guest');
Route::post('active_account', [\App\Http\Controllers\UserController::class,'active_account_site'])->middleware(['guest','throttle:5,3'])->name('active_account');
Route::post('resend_code',[\App\Http\Controllers\UserController::class,'resend'])->middleware('guest');
Route::post('forget-password',[\App\Http\Controllers\UserController::class,'forget_password'])->middleware('guest')->name('forget_password');
Route::get('reset-password',[\App\Http\Controllers\UserController::class,'reset_password'])->middleware('guest')->name('reset_password');
Route::post('change-password',[\App\Http\Controllers\UserController::class,'change_password'])->middleware('guest')->name('change_password');
Route::post('send-code',[\App\Http\Controllers\UserController::class,'sendCode'])->middleware('guest')->name('sendCode');



Route::prefix('dashboard')->middleware(['auth:sanctum', 'verified'])
    ->name('dashboard.')->group(function () {
//        Route::get('','Admin\DashboardController@index')->name('main');
        Route::prefix('message')->namespace('App\Http\Controllers')->name('message.')->group(function (){
            Route::post('show','MessageController@show_read')->name('show.read');
            Route::get('get-my-notifications','MessageController@get_my_notifications')->name('get_my_notifications');
        });
        Route::middleware('admin')->namespace('App\Http\Controllers\Admin')->group(function (){
            Route::prefix('tickets')->name('tickets.')->group(function (){

                Route::post('submit','TicketController@submit')->name('submit');
                Route::post('change-status','TicketController@changeTicketStatus')->name('changeTicketStatus');
                Route::get('count','TicketController@getNewCount')->name('getNewTicketCount');
            });

            Route::prefix('users')->name('users.')->group(function () {

                Route::get('create', 'UsersController@create')->name('create');
                Route::post('store', 'UsersController@store')->name('store');
                Route::put('/{id}', 'UsersController@update')->name('update');
                Route::get('view/{id}', 'UsersController@view')->name('view');
                Route::delete('destroy/{id}', 'UsersController@destroy')->name('destroy');
            });
            Route::prefix('setting')->name('settings.')->group(function (){
                Route::get('system','SettingController@index')->name('list');
                Route::get('main','SettingController@main_index')->name('main_list');
                Route::put('submit','SettingController@update')->name('update');
                Route::put('main-submit','SettingController@main_update')->name('main_update');

            });
            Route::prefix('forms')->name('forms.')->group(function (){
                Route::get('','FormsController@index')->name('list');
                Route::post('store','FormsController@store')->name('store');
                Route::put('update','FormsController@store')->name('update');
                Route::post('category-form-store','FormsController@categoryFormStore')->name('categoryFormStore');
                Route::delete('destroy/{id}','FormsController@destroy')->name('destroy');
            });
            Route::prefix('types')->name('types.')->group(function (){
                Route::get('','TypeController@index')->name('list');
                Route::post('store','TypeController@store')->name('store');
                Route::put('update/{id}','TypeController@update')->name('update');
                Route::delete('{id}','TypeController@destroy')->name('destroy');
            });
            Route::prefix('categories')->name('categories.')->group(function (){
                Route::get('','CategoryController@index')->name('list');
                Route::post('store','CategoryController@store')->name('store');
                Route::put('update/{id}','CategoryController@update')->name('update');
                Route::delete('destroy/{id}','CategoryController@destroy')->name('destroy');
            });
            Route::prefix('properties')->name('properties.')->group(function (){
                Route::get('','PropertyController@index')->name('index');
                Route::get('show/{id}','PropertyController@view')->name('view');
                Route::post('store','PropertyController@submit')->name('submit');
                Route::put('update/{id}','PropertyController@submit')->name('update');
                Route::delete('destroy/{id}','PropertyController@destroy')->name('destroy');
            });
            Route::prefix('ads')->name('ads.')->group(function (){

                Route::get('create','AdvertisingController@create')->name('create');
                Route::post('store','AdvertisingController@store')->name('store');
                Route::get('edit-form/{id}','AdvertisingController@view')->name('edit-form');
                Route::put('update/{id}','AdvertisingController@update')->name('update');
                Route::delete('{id}','AdvertisingController@destroy')->name('destroy');
                Route::patch('/{id}','AdvertisingController@changeStatus')->name('changeStatus');
                Route::post('/{id}','AdvertisingController@restore')->name('restore');
            });


            Route::group(['as'=>'sms.','prefix'=>'sms'],function (){
                Route::group(['prefix'=>'contacts','as'=>'contacts.'],function (){
                    Route::get('','ContactController@index')->name('list');
                    Route::post('store','ContactController@store')->name('store');
                    Route::put('update/{id}','ContactController@update')->name('update');
                    Route::delete('{id}','ContactController@destroy')->name('destroy');
//                    Route::resource('','ContactController',['names'=>['index'=>'list']]);
                    Route::get('list','ContactController@get_list')->name('get_list');
                });
//                Route::resource('','SMSController',['names'=>['index'=>'list']]);
                Route::get('','SMSController@index')->name('list');
                Route::post('store','SMSController@store')->name('store');
            });

            //blogs
            Route::group(['as'=>'blogs.','namespace'=>'Blog','prefix'=>'blogs'],function (){
                Route::group(['as'=>'category.','prefix'=>'category'],function (){
                    Route::get('','CategoryController@index')->name('list');
                    Route::post('store','CategoryController@store')->name('store');
                    Route::put('update/{id}','CategoryController@update')->name('update');
                    Route::delete('{id}','CategoryController@destroy')->name('destroy');
                    Route::post('restore','CategoryController@restore')->name('restore');
                });
                Route::get('','BlogController@index')->name('list');
                Route::get('create','BlogController@create')->name('create');
                Route::post('store','BlogController@store')->name('store');
                Route::get('edit/{id}','BlogController@show')->name('view');
                Route::put('update/{id}','BlogController@update')->name('update');
                Route::delete('{id}','BlogController@destroy')->name('destroy');
                Route::post('restore','BlogController@restore')->name('restore');

            });
            Route::prefix('faq')->name('faq.question.')->group(function (){
//                Route::resource('','FaqQuestionController',['names'=> [
//                    'index' => 'list'
//                ]]);
                Route::get('','FaqQuestionController@index')->name('list');
                Route::post('store','FaqQuestionController@store')->name('store');
                Route::delete('{id}','FaqQuestionController@destroy')->name('destroy');
                Route::put('update/{id}','FaqQuestionController@update')->name('update');
            });
            Route::prefix('faq-category')->name('faq.category.')->group(function (){
                Route::get('', 'FaqCategoryController@index')->name('list');
                Route::post('', 'FaqCategoryController@store')->name('store');
                Route::put('{id}', 'FaqCategoryController@update')->name('update');
                Route::delete('{id}', 'FaqCategoryController@destroy')->name('destroy');
            });


        });

        Route::get('get-form-options-data/{id}','App\Http\Controllers\Admin\FormsController@getFormOptionsByForm_option_id')->name('getFormOptions');
        Route::get('get-category-form-options-data/{id}','App\Http\Controllers\Admin\FormsController@getFormOptionsByCategory_id')->name('getCategoryFormOptions');
    });



Route::namespace('App\Http\Controllers\Front')->group(function (){
    Route::prefix('user')->middleware(['auth:sanctum','verified'])->name('user.')->group(function (){


        Route::post('wallet',[EstateCommerceController::class,'charge'])->name('wallet.charge');

        //transactions

        Route::post('ads-submit',[\App\Http\Controllers\Front\EstateSubmissionController::class,'store'])->name('adsStore');
        Route::post('ads-payment',[EstateCommerceController::class,'payListing'])->name('adsPayment');
        Route::get('ads-payment',function (){return redirect(url()->previous());});

        Route::get('package',[EstateCommerceController::class,'packages'])->name('package.list');
        Route::post('package',[EstateCommerceController::class,'buy'])->name('package.buy');
        Route::post('package-pay',[EstateCommerceController::class,'buy'])->name('planInvoicePay');

        Route::post('ticket','TicketController@store')->name('ticket.store');
        Route::post('ticket/submit','TicketController@submit')->name('ticket.submit');

        Route::get('introduction/accept',[EstateCommerceController::class,'accept'])->name('introduction.accept');
        Route::get('introduction-link',[EstateCommerceController::class,'referrals'])->name('getIntroductionLink');
        Route::post('introduction-add-mobile',[EstateCommerceController::class,'refer'])->name('addMobileForMarketing');
    });
    Route::get('','EstateController@index')->name('main');
    Route::post('property-requests','EstateController@requestProperty')
        ->middleware('throttle:5,10,estate-request')->name('estate.requests.store');
    Route::get('location/{city}','EstateController@index')->name('user_location_main_page');
    Route::get('location/{city}/{cat_url}','EstateController@index')->name('categoryPage');
    Route::post('advertising/{id}/inquiry','EstateInteractionController@inquiry')->whereNumber('id')->middleware('throttle:5,10,estate-inquiry');
    Route::post('advertising/{id}/report','EstateInteractionController@report')->whereNumber('id')->middleware('throttle:5,10,estate-report');
    Route::post('estate/event','EstateInteractionController@event')->middleware('throttle:60,1,estate-event');
    Route::get('estate-hints','EstateInteractionController@hints')->middleware('throttle:90,1,estate-hints');
    Route::get('compare','EstateInteractionController@compare');
    Route::match(['get','post'],'valuation','EstateController@valuation')->middleware('throttle:30,1,valuation');
    Route::get('areas/{city}/{district?}','EstatePreferenceController@area')->whereNumber('city')->name('estate.area');
    Route::get('property-tools','EstateInteractionController@tools');
    Route::get('advertising/{id}','EstateController@show')->name('advertisingShow');
    Route::post('share_ads','IndexController@share_product')->name('advertisingShare');

    Route::get('ads/submit','EstateSubmissionController@create')->name('adsSubmit');
    Route::post('ads/submit','EstateSubmissionController@store')->middleware('auth:sanctum')->name('adsStore');

    //blog
    Route::get('blogs','EstateController@magazine')->name('blogsPage');
    Route::get('blog/{url}','EstateController@article')->name('blogShow');

    //user panel
    Route::prefix('user')->name('user.')->group(function (){

        Route::get('bookmark/{id}','UsersPanelController@bookmark')->name('bookmark');
        Route::get('get-bookmarked-ads','UsersPanelController@getBookmarkedAds')->name('getBookmarkedAds');
    });

    //sitemap
    Route::get('blog/{page}/sitemap-blogs.xml', [\App\Http\Controllers\SiteMapController::class,'sitemap_blogs'])->whereNumber('page');
    Route::get('sitemap.xml', 'EstateController@sitemap');

    Route::get('about-us','EstateController@page');
    Route::get('contact-us','EstateController@page');
    Route::post('site-register',[\App\Http\Controllers\UserController::class,'SiteRegister']);
    Route::post('active-account-site',[\App\Http\Controllers\UserController::class,'active_account']);
    //ajax
    Route::post('ads-filter','IndexController@filterAds')->name('filterAds');
    Route::post('search','IndexController@search')->name('search');
    Route::get('blog-list','IndexController@getBlogList')->name('get_blog_list');
    Route::get('get-blog-side-info','IndexController@getBlogSideInfo')->name('getBlogSideInfo');
});
//Route::get('/', function () {
//    return redirect('/login');
////    return Inertia::render('Welcome', [
////        'canLogin' => Route::has('login'),
////        'canRegister' => Route::has('register'),
////        'laravelVersion' => Application::VERSION,
////        'phpVersion' => PHP_VERSION,
////    ]);
//});

//Route::middleware(['auth:sanctum', 'verified'])->get('/dashboard', function () {
//    return Inertia::render('Dashboard');
//})->name('dashboard');



Route::get('logout',function (){
    \Illuminate\Support\Facades\Auth::logout();
});

Route::get('/robots.txt', [\App\Http\Controllers\Front\EstateController::class,'robots']);
Route::get('/admin', [\App\Http\Controllers\Front\EstatePanelController::class,'redirectAdmin'])->middleware(['auth:sanctum','verified'])->name('admin.home');
Route::middleware(['auth:sanctum','verified'])->prefix('dashboard/seo')->group(function(){
    Route::get('/', [\App\Http\Controllers\Admin\EstateSeoController::class,'edit'])->name('estate.seo');
    Route::put('/', [\App\Http\Controllers\Admin\EstateSeoController::class,'update'])->name('estate.seo.update');
    Route::put('/{id}', [\App\Http\Controllers\Admin\EstateSeoController::class,'listing'])->name('estate.seo.listing');
});

Route::post('/estate/bookmark/{id}', [\App\Http\Controllers\Front\EstateController::class,'bookmark'])->middleware('auth')->name('estate.bookmark');

Route::get('/login', [\App\Http\Controllers\Front\EstateController::class,'page'])->middleware('guest')->name('login');

// Server-rendered estate panels; authorization is enforced by EstatePanelController.
Route::middleware(['auth:sanctum','verified'])->group(function () {
    $panel = \App\Http\Controllers\Front\EstatePanelController::class;
    Route::get('/dashboard', [$panel,'index'])->name('dashboard.main');
    $prefs = \App\Http\Controllers\Front\EstatePreferenceController::class;
    Route::post('/user/searches',[$prefs,'saveSearch']);
    Route::match(['patch','delete'],'/user/searches/{id}',[$prefs,'changeSearch'])->whereNumber('id');
    Route::patch('/user/sms-consent',[$prefs,'consent']);
    Route::get('/dashboard/estate-settings',[$prefs,'settings']);
    Route::post('/dashboard/estate-settings',[$prefs,'saveSettings']);
    Route::post('/dashboard/estate-paths',[$prefs,'redirectPath']);
    Route::delete('/dashboard/estate-paths/{id}',[$prefs,'removePath'])->whereNumber('id');
    $crm = \App\Http\Controllers\Front\EstateCrmController::class;
    Route::get('/dashboard/property-requests/export', [$crm,'export']);
    Route::get('/dashboard/property-requests/{id}', [$crm,'lead'])->whereNumber('id');
    Route::get('/dashboard/visits', [$crm,'visits']);
    Route::post('/dashboard/visits', [$crm,'slots']);
    Route::patch('/dashboard/visits/{id}', [$crm,'changeVisit'])->whereNumber('id');
    Route::delete('/dashboard/visit-slots/{id}', [$crm,'removeSlot'])->whereNumber('id');
    Route::get('/dashboard/insights', [$crm,'insights']);
    Route::patch('/dashboard/reports/{id}', [$crm,'resolve'])->whereNumber('id');
    Route::get('/dashboard/property-requests', [$crm,'propertyRequests'])->name('dashboard.requests.index');
    Route::patch('/dashboard/property-requests/{id}', [$crm,'contacted'])->whereNumber('id')->name('dashboard.requests.contacted');
    Route::patch('/dashboard/estate-listing/{id}/label', [$panel,'label'])->whereNumber('id')->name('dashboard.ads.label');
    Route::get('/dashboard/ads', [$panel,'listings'])->name('dashboard.ads.list');
    Route::get('/dashboard/ads/edit/{id}', [$panel,'edit'])->name('dashboard.ads.view');
    Route::put('/dashboard/estate-listing/{id}', [$panel,'update']);
    Route::put('/dashboard/estate-listing/{id}/status', [$panel,'status'])->name('dashboard.ads.status');
    Route::get('/dashboard/users', [$panel,'users'])->name('dashboard.users.list');
    Route::get('/dashboard/tickets', [$panel,'tickets'])->name('dashboard.tickets.list');
    Route::get('/dashboard/tickets/{id}/edit', [$panel,'ticket'])->name('dashboard.tickets.show');
    Route::post('/dashboard/tickets/{id}/reply', [$panel,'reply']);
    Route::get('/user', [$panel,'index'])->name('user.panel');
    Route::get('/user/dashboard', [$panel,'index'])->name('user.dashboard');
    Route::get('/user/ads-list', [$panel,'listings'])->name('user.ads.list');
    Route::get('/user/ads/{id}', [$panel,'edit'])->name('user.ads.show');
    Route::put('/user/estate-listing/{id}', [$panel,'update']);
    Route::get('/user/saved', [$panel,'saved'])->name('user.saved');
    Route::get('/confirmphone', [$panel,'mobile']);
    Route::post('/changeMobileNumber', [$panel,'changeMobile'])->middleware('throttle:5,3');
    Route::get('/user/profile', [$panel,'profile'])->name('user.profile.show');
    Route::put('/user/profile', [$panel,'saveProfile'])->name('user.profile.update');
    Route::get('/user/wallet', [$panel,'wallet'])->name('user.wallet.show');
    Route::get('/user/ticket', [$panel,'tickets'])->name('user.ticket.list');
    Route::post('/user/estate-ticket', [$panel,'createTicket']);
    Route::get('/user/tickets/{id}', [$panel,'ticket']);
    Route::post('/user/tickets/{id}/reply', [$panel,'reply']);
});

Route::get('invitation/{referrer}', [EstateCommerceController::class,'invitation'])->middleware('signed')->name('estate.referral');
Route::match(['get','post'], 'user/wallet/charge/verify', [EstateCommerceController::class,'callback'])
    ->middleware('throttle:60,1')->name('user.walletChargeVerify');
Route::middleware(['auth:sanctum','verified'])->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('packages',[EstateCommerceController::class,'packages'])->name('packages.list');
    Route::post('packages',[EstateCommerceController::class,'savePackage'])->name('packages.store');
    Route::put('packages/{id}',[EstateCommerceController::class,'savePackage'])->whereNumber('id')->name('packages.update');
    Route::get('referrals',[EstateCommerceController::class,'referrals'])->name('referrals.list');
});
