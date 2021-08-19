<?php

namespace App\Http\Controllers\Api\Caissier;


use App\Http\Controllers\Api\Controller;
use App\Models\Order;

class OrderController extends Controller
{

  public function index(){
	  $orders = Order::all();
	  return response()->json($orders);
  }

  public function create(){
      $data = request()->all();
      $data['token'] = sha1(auth('api')->user()->id.date('hdmywis'));
      $data['user_id']= auth('api')->user()->id;
      $data['name'] = auth('api')->user()->fournisseur_id.date('dis/my');
      $order = Order::create($data);
      return response()->json($order);
  }

  public function get($token){
    $order = Order::where('token',$token)->first();

    $panier['order'] = ['name'=>$order->name,'fournisseur'=>$order->fournisseur];
    foreach($order->lignes as $ligne){
        $cart['article'] = $ligne->article?$ligne->article->name:'-';
        $cart['quantity'] = $ligne->quantity;
        $cart['pu'] = $ligne->price;
        $panier['lignes'][] = $cart;
    }

    return response()->json($panier);
  }


}
