<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Facture extends Model
{
    //
    protected $guarded = [];
	protected $dates = ['filled_at'];

	public function mois(){
		return $this->belongsTo('App\Models\Moi', 'moi_id');
	}

	public function fournisseur(){
		return $this->belongsTo('App\Models\Fournisseur', 'fournisseur_id');
	}

	public function payeur(){
		return $this->belongsTo('App\User', 'filled_by');
	}

	public function recharges(){

			return $this->hasMany('App\Models\Recharge');
	}

	public function getMontantAttribute(){
		$achats = Achat::where('facture_id',$this->id)->where('annee',$this->annee)->where('mois',$this->moi_id)->get();

		$montant =0;


		return $montant;
	}



}
