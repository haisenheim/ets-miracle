<?php

use App\Models\Client;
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

//Route::get('/login','UserController@login')->name('login');

Route::get('/', function () {
	return view('auth/login');
});

Route::get('/policy',function(){
    return view('policy');
});

Route::get('/ip', function () {
	dd(request());
});

Route::get('/logout',function(){
    Auth::logout();
});



Route::get('/logout', 'Auth\LoginController@logout')->name('logout');
Route::get('/home', 'HomeController@index')->name('home');

Route::get('/search/clients',function(){
    $term = request()->term;
    $clients = Client::where('phone','like',$term)->where('pay_id',auth()->user()->pay_id)->get();
    return response()->json($clients);
});

Route::prefix('admin')
    ->namespace('Admin')
    ->middleware(['auth','admin'])
    ->name('admin.')
    ->group(function(){
        Route::get('/dashboard','DashboardController');
        Route::get('/operations', 'OperationController@index');
        Route::get('/operations/{id}', 'OperationController@show');
        Route::get('/clients/{id}', 'ClientController@show');
        Route::get('/clients', 'ClientController@index');
        Route::resource('/users', 'UserController');
        Route::get('/agences', 'AgenceController@index');
        Route::get('/tarifs', 'TarifController@index');
        Route::get('/tarifs/load','TarifController@load');
        Route::get('/tarifs/generate','TarifController@generate');
        Route::post('/tarifs/save','TarifController@save');
        Route::post('/agences', 'AgenceController@store');

    });

Route::prefix('operateur')
    ->namespace('Operateur')
    ->middleware(['auth','operateur'])
    ->name('operateur.')
    ->group(function(){
        Route::any('/dashboard','DashboardController@index');
        Route::get('/operation/valider/{token}','DashboardController@validerOperation');
        Route::get('/operations/export','DashboardController@export');
       // Route::post('/clients', 'ClientController@store');
       // Route::post('/operations', 'OperaionController@store');
    });
Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');
