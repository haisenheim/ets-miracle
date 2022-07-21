<?php

namespace App\Http\Controllers\Marchand;

use App\Http\Controllers\Controller;
use App\Models\Achat;
use App\Models\Cashback;
use App\Models\Secteur;
use Illuminate\Http\Request;

class DashboardController extends Controller
{

	public function __invoke()
	{
        $m = date('m');
        $y = date('Y');
        $mp = $m==1?12:$m-1;
        $yp=$m==12?$y-1:$y;
        $achats = Achat::where('fournisseur_id',auth()->user()->fournisseur_id)->where('mois',$m)->where('annee',$y)->get();
        $achats_prev = Achat::where('fournisseur_id',auth()->user()->fournisseur_id)->where('mois',$mp)->where('annee',$yp)->get();
        $cashback_prev = Cashback::where('fournisseur_id',auth()->user()->fournisseur_id)->where('moi_id',date('m'))->where('annee',date('Y'))->first();
		return view('Marchand/dashboard')->with(compact('achats','cashback_prev','achats_prev'));
	}
}
