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
