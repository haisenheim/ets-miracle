<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BonAchat extends Model
{
    //
    protected $guarded = [];
    protected $table = "bons_achats";



    public function client(){
        return $this->belongsTo('App\Models\Client');
    }

    public function carte(){
        return $this->belongsTo('App\Models\Carte');
    }

    public function fournisseur(){
        return $this->belongsTo('App\Models\Fournisseur');
    }

}
