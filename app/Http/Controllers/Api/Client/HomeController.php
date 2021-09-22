<?php

namespace App\Http\Controllers\Api\Client;


use App\Http\Controllers\Api\Controller;
use App\Models\Fournisseur;
use App\Models\Order;
use App\User;

class HomeController extends Controller
{

  protected $_user;

  public function __construct()
  {
      $this->_user = User::where('token',request('token'))->first();
  }

  public function index(){
	  $supermaches = Fournisseur::all()->where('type_id',1);
      $legumes = Fournisseur::all()->where('type_id',2);
      $boucheries = Fournisseur::all()->where('type_id',3);
      $chambres = Fournisseur::all()->where('type_id',4);
	  return response()->json(['supermarches'=>$supermaches,'legumes'=>$legumes,'boucheries'=>$boucheries,'chambres'=>$chambres]);
  }



}
