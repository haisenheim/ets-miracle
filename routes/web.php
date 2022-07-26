<?php

use App\Models\Achat;
use App\Models\Article;
use App\Models\Carte;
use App\Models\Cashback;
use App\Models\Facture;
use App\Models\Fournisseur;
use App\Models\Moi;
use App\Models\Param;
use App\Models\Product;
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


Route::get('/articles/normalize', function () {
	$articles = Article::all();
    foreach($articles as $article){
        if($article->price==0){
            $article->is_active = 0;
        }else{
            $article->is_active = 1;
        }
        $article->save();
    }
    return back();
});

Auth::routes();
Route::get('/logout', 'Auth\LoginController@logout')->name('logout');
Route::get('/home', 'HomeController@index')->name('home');

Route::prefix('admin')
    ->namespace('Admin')
    ->middleware(['auth','admin'])
    ->name('admin.')
    ->group(function(){
        Route::get('/dashboard','DashboardController');
        Route::get('/articles', 'ArticleController@index');
        Route::get('/clients', 'ClientController@index');
        Route::get('/fournisseurs', 'FournisseurController@index');
        Route::post('/fournisseurs', 'FournisseurController@store');
        Route::get('/fidelite', 'FideliteController@index');
        Route::get('/ventes', 'VenteController@index');
        Route::get('/litiges', 'LitigeController@index');
        Route::get('/rapports', 'RapportController@index');
        Route::get('/telechargements', 'CompteController@getdownloads');
        Route::get('/compte', 'CompteController@index');
        Route::get('/compte/enable/{id}', 'CompteController@enable');
        Route::get('/compte/disable/{id}', 'CompteController@disable');
        Route::get('/fournisseur/reset', 'FournisseurController@reset');
        Route::get('/fournisseur/{id}', 'FournisseurController@show');
        Route::post('/fournisseurs/update', 'FournisseurController@save');
        Route::resource('/tfournisseurs', 'TfournisseurController');
        Route::get('/tfournisseur/enable/{id}', 'TFournisseurController@enable');
        Route::get('/tfournisseur/disable/{id}', 'TFournisseurController@disable');
    });



Route::prefix('marchand')
    ->namespace('Marchand')
    ->middleware(['auth','marchand'])
    ->name('marchand.')
    ->group(function(){
        Route::get('/dashboard','DashboardController');
        Route::get('/parametres',function(){
            $frn = Fournisseur::find(auth()->user()->fournisseur_id);

            return view('Marchand.parametres')->with(compact('frn'));
        });
        Route::post('/parametres',function(){
            $frn = Fournisseur::find(auth()->user()->fournisseur_id);
            $frn->min_bon_achat = request('min_bon_achat');
            $frn->validite_bon_achat = request('validite_bon_achat');
            $frn->percent = request('percent');
            $frn->save();
            return back();
        });
        Route::get('/budget',function(){
            $cashback = Cashback::where('moi_id',date('m'))->where('annee',date('Y'))->where('fournisseur_id',auth()->user()->fournisseur_id)->first();
            $achats = Achat::where('fournisseur_id',auth()->user()->fournisseur_id)->where('mois',date('m'))->where('annee',date('Y'))->get();
                //$cartes = Carte::where('fournisseur_id',auth()->user()->fournisseur_id)->get();
            $total_ventes = $achats->reduce(function($carry,$item){
                return $carry + $item->montant;
            });
            $total_cartes = $achats->groupBy('carte_id');

            $total_cashback = $achats->reduce(function($carry,$item){
                return $carry + $item->cashback;
            });
            if(!$cashback){

                $mois = Moi::find(date('m'));
                Cashback::create([
                    'name' => $mois->name . ' - '.date('Y'),
                    'moi_id'=>date('m'),
                    'annee'=>date('Y'),
                    'total_cartes'=>count($total_cartes),
                    'total_cashback'=>$total_cashback,
                    'total_ventes'=>$total_ventes,
                    'fournisseur_id'=>auth()->user()->fournisseur_id,
                    'token'=>sha1(date('Ymhdis').auth()->user()->id),
                ]);
            }else{
                $cashback->total_ventes = $total_ventes;
                $cashback->total_cashback = $total_cashback;
                $cashback->total_cartes = count($total_cartes);
                $cashback->save();
            }
            $cashbacks = Cashback::where('fournisseur_id',auth()->user()->fournisseur_id)->get();
            $factures = Facture::where('fournisseur_id',auth()->user()->fournisseur_id)->get();
            return view('Marchand.budget')->with(compact('cashbacks','factures'));
        });
        Route::get('/cartes', 'CarteController@index');
        
        Route::get('/articles', 'ArticleController@index');
        Route::get('/articles/list', 'ArticleController@getAll');
        Route::get('/categories', 'ArticleController@getCategories');
        Route::get('/category/{id}', 'ArticleController@getCategory');
        Route::get('/articles/categories', 'ArticleController@showCategories');
        Route::get('/promos', 'ArticleController@getPromotions');
        Route::get('/promo/enable/{token}', 'ArticleController@enablePromo');
        Route::get('/promo/disable/{token}', 'ArticleController@disablePromo');
        Route::post('/promo/save', 'ArticleController@savePromo');
        Route::get('/promo/add/{id}', 'ArticleController@storePromotion');


        Route::get('/commandes', 'CommandeController@index');
        Route::get('/commandes/{token}', 'CommandeController@show');

        Route::get('/clients', 'ClientController@index');
        Route::get('/fidelite', 'FideliteController@index');
        Route::get('/ventes', 'VenteController@index');
        Route::get('/litiges', 'LitigeController@index');
        Route::get('/rapports', 'RapportController@index');
        Route::get('/compte', 'CompteController@index');
        Route::get('/compte/enable/{token}', 'CompteController@enable');
        Route::get('/compte/disable/{token}', 'CompteController@disable');
        Route::post('/comptes', 'CompteController@store');
        Route::get('/rayon/{token}', 'ArticleController@getRayon');
        Route::get('/sous-rayon/{token}', 'ArticleController@getSousRayon');

        Route::post('/category', 'ArticleController@saveCategory');
        Route::post('/category/update', 'ArticleController@updateCategory');
        Route::post('/update/article', 'ArticleController@updateArticle');

        Route::get('/categories/grid', 'ArticleController@showGridCategories');
        Route::get('/article/{sku}','ArticleController@show');
        Route::get('/article/publish/{id}/{val}','ArticleController@publish');

        Route::post('/sous-rayon', 'ArticleController@saveSousRayon');
        Route::post('/article/save', 'ArticleController@save');

        Route::post('/category/import', 'ArticleController@importIntoCategory');

        Route::post('/import-into-rayon', 'ArticleController@importIntoRayon');
        Route::post('/import-into-sous-rayon', 'ArticleController@importIntoSousRayon');
    });

    Route::prefix('caissier')
    ->namespace('Caissier')
    ->middleware(['auth','caissier'])
    ->name('caissier.')
    ->group(function(){
        Route::get('/dashboard','DashboardController');
        Route::get('/ventes', 'VenteController@index');
        Route::get('/litiges', 'FactureController@index');
    });



Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');

Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');
