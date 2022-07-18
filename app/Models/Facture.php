<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Facture extends Model
{
    //
    protected $guarded = [];
	protected $dates = ['filled_at'];

	public function moi(){
		return $this->belongsTo('App\Models\Moi', 'mois');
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

		$montant = $achats->reduce(function($carry,$item){
            return $carry + $item->montant;
        });
		return 5 * $montant/100;
	}

    public function getDataAttribute(){
		$achats = Achat::where('facture_id',$this->id)->where('annee',$this->annee)->where('mois',$this->moi_id)->get();
		$cartes = $achats->groupBy('carte_id');
        //dd($cartes);
		return ['nbcartes'=>count($cartes),'ttc'=>count($cartes)*500*(1+19/100)];
	}

    public function getStatutAttribute(){
        if(!$this->validated_nyota_at){
            return ['color'=>'warning','text'=>'En attente'];
        }else{
            return ['color'=>'success','text'=>'Payée'];
        }
    }



}
