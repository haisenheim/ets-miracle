<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Api\Controller;
use App\Http\Resources\FournisseurListResource;
use App\Http\Resources\ListeListResource;
use App\Models\Client;
use App\Models\Fournisseur;
use App\Models\Order;
use App\User;

class HomeController extends Controller
{

  protected $_user;

  public function __construct()
  {
      $this->_user = User::where('token',request('user_token'))->first();
  }

  public function index(){
      $token = request()->user_token;
      $user = Client::where('token',$token)->first();
      //dd($token);
      $listes = $user?ListeListResource::collection($user->listes):[];
	  $supermaches = FournisseurListResource::collection(Fournisseur::where('type_id',1)->get());
      $legumes = FournisseurListResource::collection(Fournisseur::where('type_id',2)->get());
      $boucheries = FournisseurListResource::collection(Fournisseur::where('type_id',3)->get());
      $chambres = FournisseurListResource::collection(Fournisseur::where('type_id',4)->get());
	  return response()->json(
          [
            'supermarches'=>$supermaches,
            'legumes'=>$legumes,
            'boucheries'=>$boucheries,
            'chambres'=>$chambres,
            'listes'=>$listes,
        ]);
  }



}
