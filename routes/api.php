<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::prefix('v1')->namespace('App\Http\Controllers')->group(function (){
    $limiter = config('fortify.limiters.login');
    Route::post('register','UserController@register');
    Route::post('site-register','UserController@SiteRegister');
    Route::post('active_account','UserController@active_account');
    Route::post('resend_code','UserController@resend');
    Route::post('forget_password','UserController@forget_password');
    Route::post('reset_password','UserController@change_password');
    Route::post('custom-login','UserController@login')->middleware(['guest']);

    //Possibilities
    Route::get('get-provinces','PossibilitiesController@getProvinces');
    Route::get('get-cities','PossibilitiesController@getCities');
    Route::get('get-properties','PossibilitiesController@getProperties');
    Route::get('get-types','PossibilitiesController@getTypes');
    Route::get('get-categories','PossibilitiesController@getCategries');
    Route::get('get-advertisings','PossibilitiesController@getADS');
    Route::get('get-advertising','PossibilitiesController@get_a_ads');

    //ads
    Route::get('get-category-form-options/{id}','Admin\FormsController@getFormOptionsByCategory_id');

    Route::middleware(['auth:api'])->group(function (){
        Route::get('user-info','UserController@user_info');
        Route::put('user-info','UserController@user_update');
        Route::post('user-info','UserController@user_update');

        //ads
        Route::post('advertising/store',[\App\Http\Controllers\Front\EstateSubmissionController::class,'store']);
    });
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
