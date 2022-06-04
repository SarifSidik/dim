<?php

use Illuminate\Support\Facades\Auth;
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
//  frontends
Route::get('/', 'frontend\IndexController@index');
Route::get('/kontak', 'frontend\IndexController@contacts');
Route::get('/tentang-kami', 'frontend\IndexController@abouts');
Route::get('/services', 'frontend\IndexController@services');
Route::get('/experiences', 'frontend\IndexController@experiences');
Route::get('/experiences-list/{title}', 'frontend\IndexController@experienceslist');
Route::get('/experiences-details/{id}', 'frontend\IndexController@experiencesdetails');

Route::get('/berita', 'frontend\IndexController@news');
Route::get('/berita-details/{id}', 'frontend\IndexController@newsdetails');
Route::get('/download-zip', 'admin\Compro\ComproController@downloadZip');



// admin

Auth::routes();
Route::middleware('auth')->group(
    function () {
        Route::get('/admin', 'HomeController@index')->name('home');
        Route::resource('/news', 'admin\News\NewsController');
        Route::resource('/sliders', 'admin\Sliders\SliderController');
        Route::resource('/clients', 'admin\Clients\ClientsController');
        Route::resource('/projects', 'admin\Projects\ProjectsController');
        Route::resource('/categories', 'admin\Category\CategoriesController');
        Route::resource('/profiles', 'admin\Profiles\ProfilesController');
        Route::resource('/performances', 'admin\Performances\PerformancesController');
        Route::resource('/service', 'admin\Services\ServicesController');
    }
);
