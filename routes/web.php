<?php

use Illuminate\Support\Facades\Route;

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

Route::group(['middleware' => 'defaultconfig'], function ()
{
    Route::get('/', [
        'uses' => 'LandingController@index',
        'as' => 'front.index',
    ]);

    Route::post('/', [
        'uses' => 'LandingController@contact',
        'as' => 'front.contact',
    ]);

    Route::group(['prefix' => 'services'], function ()
    {
        Route::get('/', [
            'uses' => 'ServicesController@index',
            'as' => 'front.services.index'
        ]);
        Route::get('/view/{id}', [
            'uses' => 'ServicesController@show',
            'as' => 'front.services.view'
        ]);
        Route::get('/{id}', [
            'uses' => 'ServicesController@detail',
            'as' => 'front.services.detail'
        ]);
    });

    Route::group(['prefix' => 'customers'], function ()
    {
        Route::get('/', [
            'uses' => 'CustomerController@index',
            'as' => 'front.customer.index'
        ]);
        Route::get('/view/{id}', [
            'uses' => 'CustomerController@show',
            'as' => 'front.customer.view'
        ]);
        Route::get('/{id}', [
            'uses' => 'CustomerController@detail',
            'as' => 'front.customer.detail'
        ]);
    });

    Route::group(['prefix' => 'about'], function ()
    {
        Route::get('/', [
            'uses' => 'AboutController@index',
            'as' => 'front.about.index'
        ]);
    });

    Route::group(['prefix' => 'contact'], function ()
    {
        Route::get('/', [
            'uses' => 'ContactController@index',
            'as' => 'front.contact.index'
        ]);
        Route::post('/', [
            'uses' => 'ContactController@mail',
            'as' => 'front.contact.mail'
        ]);
    });

    Route::group(['prefix' => 'facilities'], function ()
    {
        Route::get('/', [
            'uses' => 'FacilitiesController@index',
            'as' => 'front.facilities.index'
        ]);
    });

    Route::group(['prefix' => 'licenses'], function ()
    {
        Route::get('/', [
            'uses' => 'LicensesController@index',
            'as' => 'front.licenses.index'
        ]);
    });

    Route::group(['prefix' => 'portofolio'], function ()
    {
        Route::get('/', [
            'uses' => 'PortfolioController@index',
            'as' => 'front.portfolio.index'
        ]);
        Route::get('/view/{id}', [
            'uses' => 'PortfolioController@show',
            'as' => 'front.portfolio.view'
        ]);
        Route::get('/{id}', [
            'uses' => 'PortfolioController@detail',
            'as' => 'front.portfolio.detail'
        ]);
    });
});
