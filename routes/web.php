<?php

use App\Http\Controllers\TalkToCeoEmailController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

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

Route::get('locale/{locale}', function($locale) {
    Session::put('locale', $locale);
    return redirect()->back();
});

Auth::routes([
    'register' => false,
    'reset' => false,
    'verify' => false,
]);

Route::get('/', "HomeController@index");

Route::group(['middleware' => ['auth']], function() {
    Route::get('/dashboard/overview', "HomeController@dashboard");
    Route::get('/dashboard/businesses/status/{status}', "BusinessController@status");
    Route::get('/dashboard/businesses', "HomeController@dashboardBusinesses");
    Route::get('/dashboard/careers', "HomeController@dashboardCareers");
    Route::get('/dashboard/clients', "HomeController@dashboardClients");
    Route::get('/dashboard/awards', "HomeController@dashboardAwards");
    Route::get('/dashboard/managements', "HomeController@dashboardManagements");
    Route::get('/dashboard/board-directors', "HomeController@dashboardBoardDirector");
    Route::get('/dashboard/executive-committees', "HomeController@dashboardExecutiveCommittee");
    Route::get('/dashboard/news', "HomeController@dashboardNews");
    Route::get('/dashboard/users', "HomeController@dashboardUsers");

    Route::get('/businesses/search', "BusinessController@search");
    Route::post('/businesses/search', "BusinessController@attemptSearch");
    Route::get('/businesses/sort', "BusinessController@sort");
    Route::post('/businesses/sort', "BusinessController@storeSort");
    Route::get('/businesses/create', "BusinessController@create");
    Route::post('/businesses', "BusinessController@store");
    Route::get('/businesses/{id}/edit', "BusinessController@edit");
    Route::put('/businesses/{id}', "BusinessController@update");
    Route::delete('/businesses/{id}', "BusinessController@destroy");

    Route::get('/careers/search', "CareersController@search");
    Route::post('/careers/search', "CareersController@attemptSearch");
    Route::get('/careers/sort', "CareersController@sort");
    Route::post('/careers/sort', "CareersController@storeSort");
    Route::get('/careers/create', "CareersController@create");
    Route::post('/careers', "CareersController@store");
    Route::get('/careers/{id}/edit', "CareersController@edit");
    Route::put('/careers/{id}', "CareersController@update");
    Route::delete('/careers/{id}', "CareersController@destroy");

    Route::get('/clients/search', "ClientsController@search");
    Route::post('/clients/search', "ClientsController@attemptSearch");
    Route::get('/clients/sort', "ClientsController@sort");
    Route::post('/clients/sort', "ClientsController@storeSort");
    Route::get('/clients/create', "ClientsController@create");
    Route::post('/clients', "ClientsController@store");
    Route::get('/clients/{id}/edit', "ClientsController@edit");
    Route::put('/clients/{id}', "ClientsController@update");
    Route::delete('/clients/{id}', "ClientsController@destroy");

    Route::get('/awards/search', "AwardsController@search");
    Route::post('/awards/search', "AwardsController@attemptSearch");
    Route::get('/awards/sort', "AwardsController@sort");
    Route::post('/awards/sort', "AwardsController@storeSort");
    Route::get('/awards/create', "AwardsController@create");
    Route::post('/awards', "AwardsController@store");
    Route::get('/awards/{id}/edit', "AwardsController@edit");
    Route::put('/awards/{id}', "AwardsController@update");
    Route::delete('/awards/{id}', "AwardsController@destroy");

    Route::get('/managements/search', "ManagementController@search");
    Route::post('/managements/search', "ManagementController@attemptSearch");
    Route::get('/managements/sort', "ManagementController@sort");
    Route::post('/managements/sort', 'ManagementController@storeSort');
    Route::get('/managements/create', "ManagementController@create");
    Route::post('/managements', "ManagementController@store");
    Route::get('/managements/{id}/edit', "ManagementController@edit");
    Route::put('/managements/{id}', "ManagementController@update");
    Route::delete('/managements/{id}', "ManagementController@destroy");

    Route::get('/board-directors/search', "BoardDirectorController@search");
    Route::post('/board-directors/search', "BoardDirectorController@attemptSearch");
    Route::get('/board-directors/sort', "BoardDirectorController@sort");
    Route::post('/board-directors/sort', 'BoardDirectorController@storeSort');
    Route::get('/board-directors/create', "BoardDirectorController@create");
    Route::post('/board-directors', "BoardDirectorController@store");
    Route::get('/board-directors/{id}/edit', "BoardDirectorController@edit");
    Route::put('/board-directors/{id}', "BoardDirectorController@update");
    Route::delete('/board-directors/{id}', "BoardDirectorController@destroy");

    Route::get('/executive-committees/search', "ExecutiveCommitteeController@search");
    Route::post('/executive-committees/search', "ExecutiveCommitteeController@attemptSearch");
    Route::get('/executive-committees/sort', "ExecutiveCommitteeController@sort");
    Route::post('/executive-committees/sort', 'ExecutiveCommitteeController@storeSort');
    Route::get('/executive-committees/create', "ExecutiveCommitteeController@create");
    Route::post('/executive-committees', "ExecutiveCommitteeController@store");
    Route::get('/executive-committees/{id}/edit', "ExecutiveCommitteeController@edit");
    Route::put('/executive-committees/{id}', "ExecutiveCommitteeController@update");
    Route::delete('/executive-committees/{id}', "ExecutiveCommitteeController@destroy");

    Route::get('/news/search', "NewsController@search");
    Route::post('/news/search', "NewsController@attemptSearch");
    Route::get('/news/create', 'NewsController@create');
    Route::post('/news', 'NewsController@store');
    Route::get('/news/{id}/edit', 'NewsController@edit');
    Route::put('/news/{id}', 'NewsController@update');
    Route::delete('/news/{id}', 'NewsController@destroy');
    Route::post('/news/content-images', 'NewsController@uploadContentImage')
    ->name('news.content-images.store');

    Route::get('/users/search', "UsersController@search");
    Route::post('/users/search', "UsersController@attemptSearch");
    Route::get('/users/create', "UsersController@create");
    Route::post('/users', "UsersController@store");
    Route::get('/users/{id}/edit', "UsersController@edit");
    Route::put('/users/{id}', "UsersController@update");
    Route::delete('/users/{id}', "UsersController@destroy");

    Route::post('upload_image/', "ImageController@store");
    Route::get('/preload_image/{id}', "ImageController@preload");
    Route::post('delete_image/', "ImageController@deleteImage");
});

Route::get('/about', "HomeController@about");

Route::get('/businesses', "BusinessController@index");
Route::get('/businesses/{id}', "BusinessController@show");
Route::get('/businesses/category/{category}', "BusinessController@filter");

Route::get('/careers', "CareersController@index");
Route::get('/careers/{id}', "CareersController@show");

Route::get('/awards', "AwardsController@index");
Route::get('/awards/{id}', "AwardsController@show");

Route::get('/clients', "ClientsController@index");
Route::get('/clients/{id}', "ClientsController@show");

Route::get('/news', "NewsController@index");
Route::get('/news/{slug}', 'NewsController@show');

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/image/show/{id}', 'ImageController@show');

Route::post('/talk-to-ceo', [TalkToCeoEmailController::class, 'send'])->name('talk_to_ceo.send');
