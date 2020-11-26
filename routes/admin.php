<?php

use Illuminate\Support\Facades\Route;
use UniSharp\LaravelFilemanager\Lfm;

Route::group(['middleware' => 'guest:admin'], function()
{
    Route::get('/login', [
        'uses' => 'Auth\LoginController@showLoginForm',
        'as' => 'admin.login'
    ]);
    Route::post('/login', [
        'uses' => 'Auth\LoginController@login',
        'as' => 'admin.login.post'
    ]);
});

Route::group(['middleware' => ['auth:admin']], function()
{
    Route::get('/', [
        'uses' => 'DashboardController@root',
        'as' => 'admin.dashboard.root',
    ]);
    Route::get('/logout', [
        'uses' => 'Auth\LoginController@logout',
        'as' => 'admin.logout'
    ]);
    Route::get('dashboard', [
        'uses' => 'DashboardController@index',
        'as' => 'admin.dashboard.index',
    ]);

    Route::group(['prefix' => 'filemanager'], function () {
        Lfm::routes();
    });

    Route::group(['prefix' => 'util'], function(){
        Route::get('disk-info', [
            'uses' => 'DashboardController@getDiskInfo',
        ]);
    });

    Route::group(['prefix' => 'data-banner'], function ()
    {
        Route::get('/', [
            'uses' => 'BannerController@index',
            'as' => 'admin.banner.index'
        ]);
        Route::get('/datatable', [
            'uses' => 'BannerController@get_datatable',
            'as' => 'admin.banner.dt'
        ]);
        Route::get('/add', [
            'uses' => 'BannerController@create',
            'as' => 'admin.banner.add'
        ]);
        Route::post('/store', [
            'uses' => 'BannerController@store',
            'as' => 'admin.banner.store'
        ]);
        Route::get('/edit/{id}', [
            'uses' => 'BannerController@edit',
            'as' => 'admin.banner.edit'
        ]);
        Route::post('/update/{id}', [
            'uses' => 'BannerController@update',
            'as' => 'admin.banner.update'
        ]);
        Route::post('/delete', [
            'uses' => 'BannerController@destroy',
            'as' => 'admin.banner.delete'
        ]);
        Route::get('/view/{id}', [
            'uses' => 'BannerController@show',
            'as' => 'admin.banner.view'
        ]);
    });

    Route::group(['prefix' => 'data-layanan'], function ()
    {
        Route::get('/', [
            'uses' => 'ServiceController@index',
            'as' => 'admin.service.index'
        ]);
        Route::get('/datatable', [
            'uses' => 'ServiceController@get_datatable',
            'as' => 'admin.service.dt'
        ]);
        Route::get('/add', [
            'uses' => 'ServiceController@create',
            'as' => 'admin.service.add'
        ]);
        Route::post('/store', [
            'uses' => 'ServiceController@store',
            'as' => 'admin.service.store'
        ]);
        Route::get('/edit/{id}', [
            'uses' => 'ServiceController@edit',
            'as' => 'admin.service.edit'
        ]);
        Route::post('/update/{id}', [
            'uses' => 'ServiceController@update',
            'as' => 'admin.service.update'
        ]);
        Route::post('/delete', [
            'uses' => 'ServiceController@destroy',
            'as' => 'admin.service.delete'
        ]);
        Route::get('/view/{id}', [
            'uses' => 'ServiceController@show',
            'as' => 'admin.service.view'
        ]);
    });

    Route::group(['prefix' => 'data-kenapa-memilih'], function ()
    {
        Route::get('/', [
            'uses' => 'WhyChooseController@index',
            'as' => 'admin.why.index'
        ]);
        Route::get('/datatable', [
            'uses' => 'WhyChooseController@get_datatable',
            'as' => 'admin.why.dt'
        ]);
        Route::get('/add', [
            'uses' => 'WhyChooseController@create',
            'as' => 'admin.why.add'
        ]);
        Route::post('/store', [
            'uses' => 'WhyChooseController@store',
            'as' => 'admin.why.store'
        ]);
        Route::get('/edit/{id}', [
            'uses' => 'WhyChooseController@edit',
            'as' => 'admin.why.edit'
        ]);
        Route::post('/update/{id}', [
            'uses' => 'WhyChooseController@update',
            'as' => 'admin.why.update'
        ]);
        Route::post('/delete', [
            'uses' => 'WhyChooseController@destroy',
            'as' => 'admin.why.delete'
        ]);
        Route::get('/view/{id}', [
            'uses' => 'WhyChooseController@show',
            'as' => 'admin.why.view'
        ]);
    });

    Route::group(['prefix' => 'data-customer'], function ()
    {
        Route::get('/', [
            'uses' => 'CustomerController@index',
            'as' => 'admin.customer.index'
        ]);
        Route::get('/datatable', [
            'uses' => 'CustomerController@get_datatable',
            'as' => 'admin.customer.dt'
        ]);
        Route::get('/add', [
            'uses' => 'CustomerController@create',
            'as' => 'admin.customer.add'
        ]);
        Route::post('/store', [
            'uses' => 'CustomerController@store',
            'as' => 'admin.customer.store'
        ]);
        Route::get('/edit/{id}', [
            'uses' => 'CustomerController@edit',
            'as' => 'admin.customer.edit'
        ]);
        Route::post('/update/{id}', [
            'uses' => 'CustomerController@update',
            'as' => 'admin.customer.update'
        ]);
        Route::post('/delete', [
            'uses' => 'CustomerController@destroy',
            'as' => 'admin.customer.delete'
        ]);
        Route::get('/view/{id}', [
            'uses' => 'CustomerController@show',
            'as' => 'admin.customer.view'
        ]);
    });

    Route::group(['prefix' => 'data-peralatan'], function ()
    {
        Route::get('/', [
            'uses' => 'ToolsController@index',
            'as' => 'admin.tools.index'
        ]);
        Route::get('/datatable', [
            'uses' => 'ToolsController@get_datatable',
            'as' => 'admin.tools.dt'
        ]);
        Route::get('/add', [
            'uses' => 'ToolsController@create',
            'as' => 'admin.tools.add'
        ]);
        Route::post('/store', [
            'uses' => 'ToolsController@store',
            'as' => 'admin.tools.store'
        ]);
        Route::get('/edit/{id}', [
            'uses' => 'ToolsController@edit',
            'as' => 'admin.tools.edit'
        ]);
        Route::post('/update/{id}', [
            'uses' => 'ToolsController@update',
            'as' => 'admin.tools.update'
        ]);
        Route::post('/delete', [
            'uses' => 'ToolsController@destroy',
            'as' => 'admin.tools.delete'
        ]);
        Route::get('/view/{id}', [
            'uses' => 'ToolsController@show',
            'as' => 'admin.tools.view'
        ]);
    });

    Route::group(['prefix' => 'data-fasilitas'], function ()
    {
        Route::get('/', [
            'uses' => 'FacilityController@index',
            'as' => 'admin.facility.index'
        ]);
        Route::get('/datatable', [
            'uses' => 'FacilityController@get_datatable',
            'as' => 'admin.facility.dt'
        ]);
        Route::get('/add', [
            'uses' => 'FacilityController@create',
            'as' => 'admin.facility.add'
        ]);
        Route::post('/store', [
            'uses' => 'FacilityController@store',
            'as' => 'admin.facility.store'
        ]);
        Route::get('/edit/{id}', [
            'uses' => 'FacilityController@edit',
            'as' => 'admin.facility.edit'
        ]);
        Route::post('/update/{id}', [
            'uses' => 'FacilityController@update',
            'as' => 'admin.facility.update'
        ]);
        Route::post('/delete', [
            'uses' => 'FacilityController@destroy',
            'as' => 'admin.facility.delete'
        ]);
        Route::get('/view/{id}', [
            'uses' => 'FacilityController@show',
            'as' => 'admin.facility.view'
        ]);
    });

    Route::group(['prefix' => 'data-pengalaman'], function ()
    {
        Route::group(['prefix' => 'tags'], function ()
        {
            Route::get('/', [
                'uses' => 'ExperienceTagsController@index',
                'as' => 'admin.experience-tags.index'
            ]);
            Route::get('/datatable', [
                'uses' => 'ExperienceTagsController@get_datatable',
                'as' => 'admin.experience-tags.dt'
            ]);
            Route::get('/edit/{id}', [
                'uses' => 'ExperienceTagsController@edit',
                'as' => 'admin.experience-tags.edit'
            ]);
            Route::post('/update/{id}', [
                'uses' => 'ExperienceTagsController@update',
                'as' => 'admin.experience-tags.update'
            ]);
            Route::post('/delete', [
                'uses' => 'ExperienceTagsController@destroy',
                'as' => 'admin.experience-tags.delete'
            ]);
        });
        Route::group(['prefix' => 'pengalaman'], function ()
        {
            Route::get('/', [
                'uses' => 'ExperienceController@index',
                'as' => 'admin.experience.index'
            ]);
            Route::get('/datatable', [
                'uses' => 'ExperienceController@get_datatable',
                'as' => 'admin.experience.dt'
            ]);
            Route::get('/add', [
                'uses' => 'ExperienceController@create',
                'as' => 'admin.experience.add'
            ]);
            Route::post('/store', [
                'uses' => 'ExperienceController@store',
                'as' => 'admin.experience.store'
            ]);
            Route::get('/edit/{id}', [
                'uses' => 'ExperienceController@edit',
                'as' => 'admin.experience.edit'
            ]);
            Route::post('/update/{id}', [
                'uses' => 'ExperienceController@update',
                'as' => 'admin.experience.update'
            ]);
            Route::post('/delete', [
                'uses' => 'ExperienceController@destroy',
                'as' => 'admin.experience.delete'
            ]);
            Route::get('/view/{id}', [
                'uses' => 'ExperienceController@show',
                'as' => 'admin.experience.view'
            ]);
        });
    });

    Route::group(['prefix' => 'data-persetujuan'], function ()
    {
        Route::get('/', [
            'uses' => 'ApprovalController@index',
            'as' => 'admin.approval.index'
        ]);
        Route::get('/datatable', [
            'uses' => 'ApprovalController@get_datatable',
            'as' => 'admin.approval.dt'
        ]);
        Route::get('/add', [
            'uses' => 'ApprovalController@create',
            'as' => 'admin.approval.add'
        ]);
        Route::post('/store', [
            'uses' => 'ApprovalController@store',
            'as' => 'admin.approval.store'
        ]);
        Route::get('/edit/{id}', [
            'uses' => 'ApprovalController@edit',
            'as' => 'admin.approval.edit'
        ]);
        Route::post('/update/{id}', [
            'uses' => 'ApprovalController@update',
            'as' => 'admin.approval.update'
        ]);
        Route::post('/delete', [
            'uses' => 'ApprovalController@destroy',
            'as' => 'admin.approval.delete'
        ]);
        Route::get('/view/{id}', [
            'uses' => 'ApprovalController@show',
            'as' => 'admin.approval.view'
        ]);
        Route::get('/image/{id}', [
            'uses' => 'ApprovalController@image',
            'as' => 'admin.approval.image'
        ]);
        Route::post('/image/{id}', [
            'uses' => 'ApprovalController@imagePost',
            'as' => 'admin.approval.image.post'
        ]);
        Route::post('/image/{id}/update/{detail}', [
            'uses' => 'ApprovalController@imageUpdate',
            'as' => 'admin.approval.image.update'
        ]);
        Route::post('/image/{id}/delete/{detail}', [
            'uses' => 'ApprovalController@imageDelete',
            'as' => 'admin.approval.image.delete'
        ]);
    });

    Route::group(['prefix' => 'tentang-kami', 'namespace' => 'About'], function ()
    {
        Route::group(['prefix' => 'tentang'], function ()
        {
            Route::get('/', [
                'uses' => 'AboutController@index',
                'as' => 'admin.about.index'
            ]);
            Route::get('/datatable', [
                'uses' => 'AboutController@get_datatable',
                'as' => 'admin.about.dt'
            ]);
            Route::get('/edit/{id}', [
                'uses' => 'AboutController@edit',
                'as' => 'admin.about.edit'
            ]);
            Route::post('/update/{id}', [
                'uses' => 'AboutController@update',
                'as' => 'admin.about.update'
            ]);
        });
        Route::group(['prefix' => 'visi-misi'], function()
        {
            Route::get('/', [
                'uses' => 'VisionMissionController@index',
                'as' => 'admin.about-vms.index'
            ]);
            Route::get('/datatable', [
                'uses' => 'VisionMissionController@get_datatable',
                'as' => 'admin.about-vms.dt'
            ]);
            Route::get('/add', [
                'uses' => 'VisionMissionController@create',
                'as' => 'admin.about-vms.add'
            ]);
            Route::post('/store', [
                'uses' => 'VisionMissionController@store',
                'as' => 'admin.about-vms.store'
            ]);
            Route::get('/edit/{id}', [
                'uses' => 'VisionMissionController@edit',
                'as' => 'admin.about-vms.edit'
            ]);
            Route::post('/update/{id}', [
                'uses' => 'VisionMissionController@update',
                'as' => 'admin.about-vms.update'
            ]);
            Route::post('/delete', [
                'uses' => 'VisionMissionController@destroy',
                'as' => 'admin.about-vms.delete'
            ]);
            Route::get('/view/{id}', [
                'uses' => 'VisionMissionController@show',
                'as' => 'admin.about-vms.view'
            ]);
        });
        Route::group(['prefix' => 'tujuan'], function()
        {
            Route::get('/', [
                'uses' => 'ObjectiveController@index',
                'as' => 'admin.objective.index'
            ]);
            Route::get('/datatable', [
                'uses' => 'ObjectiveController@get_datatable',
                'as' => 'admin.objective.dt'
            ]);
            Route::get('/add', [
                'uses' => 'ObjectiveController@create',
                'as' => 'admin.objective.add'
            ]);
            Route::post('/store', [
                'uses' => 'ObjectiveController@store',
                'as' => 'admin.objective.store'
            ]);
            Route::get('/edit/{id}', [
                'uses' => 'ObjectiveController@edit',
                'as' => 'admin.objective.edit'
            ]);
            Route::post('/update/{id}', [
                'uses' => 'ObjectiveController@update',
                'as' => 'admin.objective.update'
            ]);
            Route::post('/delete', [
                'uses' => 'ObjectiveController@destroy',
                'as' => 'admin.objective.delete'
            ]);
            Route::get('/view/{id}', [
                'uses' => 'ObjectiveController@show',
                'as' => 'admin.objective.view'
            ]);
        });
        Route::group(['prefix' => 'nilai-perusahaan'], function()
        {
            Route::get('/', [
                'uses' => 'ValuesController@index',
                'as' => 'admin.about-value.index'
            ]);
            Route::get('/datatable', [
                'uses' => 'ValuesController@get_datatable',
                'as' => 'admin.about-value.dt'
            ]);
            Route::get('/add', [
                'uses' => 'ValuesController@create',
                'as' => 'admin.about-value.add'
            ]);
            Route::post('/store', [
                'uses' => 'ValuesController@store',
                'as' => 'admin.about-value.store'
            ]);
            Route::get('/edit/{id}', [
                'uses' => 'ValuesController@edit',
                'as' => 'admin.about-value.edit'
            ]);
            Route::post('/update/{id}', [
                'uses' => 'ValuesController@update',
                'as' => 'admin.about-value.update'
            ]);
            Route::post('/delete', [
                'uses' => 'ValuesController@destroy',
                'as' => 'admin.about-value.delete'
            ]);
            Route::get('/view/{id}', [
                'uses' => 'ValuesController@show',
                'as' => 'admin.about-value.view'
            ]);
        });
    });

    Route::group(['prefix' => 'data-portofolio'], function ()
    {
        Route::get('/', [
            'uses' => 'PortfolioController@index',
            'as' => 'admin.portfolio.index'
        ]);
        Route::get('/datatable', [
            'uses' => 'PortfolioController@get_datatable',
            'as' => 'admin.portfolio.dt'
        ]);
        Route::get('/add', [
            'uses' => 'PortfolioController@create',
            'as' => 'admin.portfolio.add'
        ]);
        Route::post('/store', [
            'uses' => 'PortfolioController@store',
            'as' => 'admin.portfolio.store'
        ]);
        Route::get('/edit/{id}', [
            'uses' => 'PortfolioController@edit',
            'as' => 'admin.portfolio.edit'
        ]);
        Route::post('/update/{id}', [
            'uses' => 'PortfolioController@update',
            'as' => 'admin.portfolio.update'
        ]);
        Route::post('/delete', [
            'uses' => 'PortfolioController@destroy',
            'as' => 'admin.portfolio.delete'
        ]);
        Route::get('/view/{id}', [
            'uses' => 'PortfolioController@show',
            'as' => 'admin.portfolio.view'
        ]);
    });

    Route::group(['prefix' => 'data-tim'], function ()
    {
        Route::get('/', [
            'uses' => 'TeamController@index',
            'as' => 'admin.team.index'
        ]);
        Route::get('/datatable', [
            'uses' => 'TeamController@get_datatable',
            'as' => 'admin.team.dt'
        ]);
        Route::get('/add', [
            'uses' => 'TeamController@create',
            'as' => 'admin.team.add'
        ]);
        Route::post('/store', [
            'uses' => 'TeamController@store',
            'as' => 'admin.team.store'
        ]);
        Route::get('/edit/{id}', [
            'uses' => 'TeamController@edit',
            'as' => 'admin.team.edit'
        ]);
        Route::post('/update/{id}', [
            'uses' => 'TeamController@update',
            'as' => 'admin.team.update'
        ]);
        Route::post('/delete', [
            'uses' => 'TeamController@destroy',
            'as' => 'admin.team.delete'
        ]);
        Route::get('/view/{id}', [
            'uses' => 'TeamController@show',
            'as' => 'admin.team.view'
        ]);
    });

    Route::group(['prefix' => 'data-admin'], function ()
    {
        Route::get('/', [
            'uses' => 'AdminController@index',
            'as' => 'admin.admin.index'
        ]);
        Route::get('/datatable', [
            'uses' => 'AdminController@get_datatable',
            'as' => 'admin.admin.dt'
        ]);
        Route::get('/combo', [
            'uses' => 'AdminController@combo',
            'as' => 'admin.admin.combo'
        ]);
        Route::get('/add', [
            'uses' => 'AdminController@create',
            'as' => 'admin.admin.add'
        ]);
        Route::post('/store', [
            'uses' => 'AdminController@store',
            'as' => 'admin.admin.store'
        ]);
        Route::get('/edit/{id}', [
            'uses' => 'AdminController@edit',
            'as' => 'admin.admin.edit'
        ]);
        Route::post('/update/{id}', [
            'uses' => 'AdminController@update',
            'as' => 'admin.admin.update'
        ]);
        Route::post('/delete', [
            'uses' => 'AdminController@destroy',
            'as' => 'admin.admin.delete'
        ]);
        Route::get('/view/{id}', [
            'uses' => 'AdminController@show',
            'as' => 'admin.admin.view'
        ]);
    });

    Route::group(['prefix' => 'data-penerima'], function ()
    {
        Route::get('/', [
            'uses' => 'RecipientController@index',
            'as' => 'admin.recipient.index'
        ]);
        Route::get('/datatable', [
            'uses' => 'RecipientController@get_datatable',
            'as' => 'admin.recipient.dt'
        ]);
        Route::get('/combo', [
            'uses' => 'RecipientController@combo',
            'as' => 'admin.recipient.combo'
        ]);
        Route::get('/add', [
            'uses' => 'RecipientController@create',
            'as' => 'admin.recipient.add'
        ]);
        Route::post('/store', [
            'uses' => 'RecipientController@store',
            'as' => 'admin.recipient.store'
        ]);
        Route::get('/edit/{id}', [
            'uses' => 'RecipientController@edit',
            'as' => 'admin.recipient.edit'
        ]);
        Route::post('/update/{id}', [
            'uses' => 'RecipientController@update',
            'as' => 'admin.recipient.update'
        ]);
        Route::post('/delete', [
            'uses' => 'RecipientController@destroy',
            'as' => 'admin.recipient.delete'
        ]);
        Route::get('/view/{id}', [
            'uses' => 'RecipientController@show',
            'as' => 'admin.recipient.view'
        ]);
    });

    Route::group(['prefix' => 'laporan-pesan'], function ()
    {
        Route::get('/', [
            'uses' => 'Laporan\PesanController@index',
            'as' => 'admin.laporan.pesan.index'
        ]);
        Route::get('/datatable', [
            'uses' => 'Laporan\PesanController@get_datatable',
            'as' => 'admin.laporan.pesan.dt'
        ]);
        Route::post('/delete', [
            'uses' => 'Laporan\PesanController@destroy',
            'as' => 'admin.laporan.pesan.delete'
        ]);
        Route::get('/view/{id}', [
            'uses' => 'Laporan\PesanController@show',
            'as' => 'admin.laporan.pesan.view'
        ]);
    });

    Route::group(['prefix' => 'cache-manager'], function ()
    {
        Route::get('/', [
            'uses' => 'CacheController@index',
            'as' => 'admin.cache.index'
        ]);
        Route::get('/datatable', [
            'uses' => 'CacheController@get_datatable',
            'as' => 'admin.cache.dt'
        ]);
        Route::post('/delete', [
            'uses' => 'CacheController@destroy',
            'as' => 'admin.cache.delete'
        ]);
        Route::get('/view/{id}', [
            'uses' => 'CacheController@show',
            'as' => 'admin.cache.view'
        ]);
    });

    Route::group(['prefix' => 'konfigurasi'], function ()
    {
        Route::get('/', [
            'uses' => 'ConfigController@index',
            'as' => 'admin.config.index'
        ]);
        Route::get('/datatable', [
            'uses' => 'ConfigController@get_datatable',
            'as' => 'admin.config.dt'
        ]);
        Route::get('/edit/{id}', [
            'uses' => 'ConfigController@edit',
            'as' => 'admin.config.edit'
        ]);
        Route::post('/update/{id}', [
            'uses' => 'ConfigController@update',
            'as' => 'admin.config.update'
        ]);
        Route::get('/view/{id}', [
            'uses' => 'ConfigController@show',
            'as' => 'admin.config.view'
        ]);
    });

    Route::group(['prefix' => 'setup'], function ()
    {
        Route::get('/', [
            'uses' => 'ConfigController@setup',
            'as' => 'admin.setup.index'
        ]);
    });

    Route::group(['prefix' => 'data-pesan'], function ()
    {
        Route::get('/', [
            'uses' => 'MessageController@index',
            'as' => 'admin.message.index'
        ]);
        Route::get('/datatable', [
            'uses' => 'MessageController@get_datatable',
            'as' => 'admin.message.dt'
        ]);
        Route::post('/delete', [
            'uses' => 'MessageController@destroy',
            'as' => 'admin.message.delete'
        ]);
        Route::get('/view/{id}', [
            'uses' => 'MessageController@show',
            'as' => 'admin.message.view'
        ]);
    });

    Route::group(['prefix' => 'data-cp'], function ()
    {
        Route::get('/', [
            'uses' => 'CPController@index',
            'as' => 'admin.cp.index'
        ]);
        Route::get('/datatable', [
            'uses' => 'CPController@get_datatable',
            'as' => 'admin.cp.dt'
        ]);
        Route::get('/add', [
            'uses' => 'CPController@create',
            'as' => 'admin.cp.add'
        ]);
        Route::post('/store', [
            'uses' => 'CPController@store',
            'as' => 'admin.cp.store'
        ]);
        Route::get('/edit/{id}', [
            'uses' => 'CPController@edit',
            'as' => 'admin.cp.edit'
        ]);
        Route::post('/update/{id}', [
            'uses' => 'CPController@update',
            'as' => 'admin.cp.update'
        ]);
        Route::post('/delete', [
            'uses' => 'CPController@destroy',
            'as' => 'admin.cp.delete'
        ]);
        Route::get('/view/{id}', [
            'uses' => 'CPController@show',
            'as' => 'admin.cp.view'
        ]);
    });
});
