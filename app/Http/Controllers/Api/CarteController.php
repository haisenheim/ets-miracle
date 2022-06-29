<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Api\Controller;
use App\Http\Resources\CarteResource;
use App\Http\Resources\OrderListResource;
use App\Http\Resources\OrderResource;
use App\Http\Resources\ProductResource;
use App\Http\Resources\ProvisionLineResource;
use App\Models\Achat;
use App\Models\Article;
use App\Models\BonAchat;
use App\Models\Carte;
use App\Models\Fournisseur;
use App\User;
use Illuminate\Support\Str;

class CarteController extends Controller
{



  public function saveAchat(){
      $rq = request()->all();
      $carte = Carte::find($rq['carte_id']);
      $fournisseur = User::find($carte->fournisseur_id);
      $cashback = $rq['montant'] * $fournisseur->percent / 100;
      $achat = Achat::create([
            'carte_id'=>$carte->id,
            'montant'=>$rq['montant'],
            'fournisseur_id'=>$carte->fournisseur_id,
            'cashback'=>$cashback,
            'user_id'=>$rq['user_id'],
            'client_id'=>$carte->client_id,
            'mois'=>date('m'),
            'annee'=>date('Y')
        ]);
      //return response()->json($order,401);
      $carte->montant = $carte->montant + $cashback;
      $carte->save();
      return response()->json(new CarteResource($carte));
  }

 public function get($token,$fournisseur_id){
    $carte = Carte::where('token',$token)->first();
    if($carte->fournisseur_id != $fournisseur_id){
        return response()->json('Fournisseur invalide',401);
    }
    return response()->json(['carte'=>new CarteResource($carte)]);
 }



}
