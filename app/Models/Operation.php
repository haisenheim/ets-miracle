<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Operation extends Model
{
    //
    protected $guarded = [];

    protected $dates =['received_at'];

    public function client(){
        return $this->belongsTo('App\Models\Client');
    }

    public function devise(){
        return $this->belongsTo('App\Models\Devise');
    }

    public function user(){
        return $this->belongsTo('App\User');
    }

    public function pays(){
        return $this->belongsTo('App\Models\Pay','pay_id');
    }

    public function agence(){
        return $this->belongsTo('App\Models\Agence','agence_id');
    }

    public function ville(){
        return $this->belongsTo('App\Models\Ville','ville_id');
    }

    public function getMtpAttribute(){
        $de = $this->agence->pay->devise;
        $dd = $this->pays->devise;
        //$t = Taux::where('pay_id',$this->agence->pay_id)->where('devise_id',$de->id)->first();
        //return $de->valeur?$this->montant*($de->valeur/$dd->valeur):$this->montant;
        $dp = DevisePay::where('pay_id',$this->agence->pay->id)->where('devise_id',$dd->id)->first();
        return $dp->change?$this->montant*($dp->change):$this->montant;
    }

    public function getNetAttribute(){
        return $this->montant + $this->frais;
    }

}
