<?php

use App\Models\Agence;
use App\Models\Client;
use App\Models\Devise;
use App\Models\Intervalle;
use App\Models\Operation;
use App\Models\Pay;
use App\Models\Tarif;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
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


Route::get('/clear-cache', function() {
    Artisan::call('cache:clear');
    return "Cache is cleared";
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

Route::get('init/frais/{devise_id}/{from}/{to}',function($devise_id, $from, $to){
    $intervalles = Intervalle::where('devise_id',$devise_id)->get();
    //dd($intervalles);
    foreach($intervalles as $intervalle){
        Tarif::Create(['start_id'=>$from,'end_id'=>$to,'intervalle_id'=>$intervalle->id]);
    }

    return response()->json('ok');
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
        Route::get('/compte/enable/{id}','UserController@enable');
        Route::get('/compte/disable/{id}','UserController@disable');
        Route::get('/agences', 'AgenceController@index');
        Route::get('/tarifs', 'TarifController@index');
        Route::get('/devises', 'TarifController@getDevises');
        Route::post('/devises', 'TarifController@saveDevises');
        Route::get('/tarifs/load','TarifController@load');
        //Route::get('/tarifs/generate','TarifController@generate');
        Route::post('/tarifs/save','TarifController@save');
        Route::post('/agences', 'AgenceController@store');
        Route::get('/search','OperationController@search');

    });


Route::prefix('operateur')
    ->namespace('Operateur')
    ->middleware(['auth','operateur'])
    ->name('operateur.')
    ->group(function(){
        Route::any('/dashboard','DashboardController@index');
        Route::get('/operation/valider/{token}','DashboardController@validerOperation');
        Route::get('/operations/export','DashboardController@export');
        Route::get('/print/{token}','DashboardController@imprimer');
        Route::get('/operation/get-by-name','TransactionController@getByName');
        Route::get('/operation/confirm-retrait/{token}','TransactionController@confirmRetrait');
        Route::resource('transactions', TransactionController::class);
        Route::post('/search/phone','DashboardController@searchPhone');
        Route::get('saisie/{id}',function($id){
            $client = Client::find($id);
            $pays = Pay::all();
            $devises = Devise::all();
            return view('Operateur.saisie_client')->with(compact('client','pays','devises'));
        });
        Route::post('/save','DashboardController@save');
        /*
        Route::get('/search/phone',function(Request $request){
            if(request('beneficiaire')){
                $agence = Agence::find(auth()->user()->agence_id);
                if(request()->client_id){
                    $client = Client::find(request()->client_id);
                }else{
                    $client = Client::create([
                        'name'=>request('name'),
                        'phone'=>request('phone'),
                        'user_id'=>auth()->user()->id,
                        'pay_id'=>$agence->pay_id,
                    ]);
                }
                $tarifs = Tarif::where('start_id',auth()->user()->pay_id)->where('end_id',request()->pay_id)->get();
                if(!empty($tarifs)){
                    $tarif = null;
                    $montant = request('montant');
                    foreach($tarifs as $t){
                        if($t->intervalle->min<$montant && $t->intervalle->max>$montant){
                            $tarif = $t;
                        }
                    }
                    if($tarif){
                        $op = Operation::create([
                            'name'=>date('ymdHis'). auth()->user()->id,
                            'montant'=>request()->montant,
                            'beneficiaire'=>request()->beneficiaire,
                            'phone'=>request()->ben_phone,
                            'user_id'=>auth()->user()->id,
                            'pay_id'=>request()->pay_id,
                            'agence_id'=>$agence->id,
                            'devise_id'=>request()->devise_id,
                            'ville_id'=>$agence->ville_id,
                            'mois'=>date('m'),
                            'annee'=>date('Y'),
                            'client_id'=>$client->id,
                            'token'=>sha1(date('ymdHis'). auth()->user()->id),
                            'tarif_id'=>$tarif->id,
                            'frais'=>$tarif->montant,
                        ]);
                        $request->session()->flash('success','Saisie terminee, Vous devez maintenant valider cette operation !!!');
                        return view('Operateur/after_saisie')->with(compact('op'));
                    }else{
                        $request->session()->flash('danger','Pas de tarif pour ce montant !!!');
                        return back();
                    }

                }else{
                    $request->session()->flash('danger','Pas de tarif pour ce pays !!!');
                    return back();
                }

            }
            else{
                $request->session()->flash('warning','Le beneficiaire n\'exite pas !!!');
                return back();
            }
        }); */
       // Route::post('/clients', 'ClientController@store');
       // Route::post('/operations', 'OperaionController@store');
    });
Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');
