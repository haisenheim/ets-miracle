<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cashback extends Model
{
    //
    protected $guarded = [];
    protected $dates = ['generated_at'];



    public function moi(){
        return $this->belongsTo('App\Models\Moi');
    }

    public function fournisseur(){
        return $this->belongsTo('App\Models\Fournisseur');
    }

    public function getStatutAttribute(){
        if(!$this->generated_at){
            return ['color'=>'warning','text'=>'En attente'];
        }else{
            return ['color'=>'success','text'=>'Bons générés'];
        }
    }
}
