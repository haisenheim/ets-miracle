<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achat extends Model
{
    //
    protected $guarded = [];
    protected $table = "achats";



    public function client(){
        return $this->belongsTo('App\Models\Client');
    }

    public function fournisseur(){
        return $this->belongsTo('App\Models\Fournisseur');
    }
    public function carte(){
        return $this->belongsTo('App\Models\Carte');
    }

}
