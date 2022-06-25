<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carte extends Model
{
    //
    protected $guarded = [];

    public function orders()
    {
        return $this->hasMany('App\Models\Order');
    }

    public function achats()
    {
        return $this->hasMany('App\Models\Achat');
    }

    public function client(){
        return $this->belongsTo('App\Models\Client');
    }

    public function fournisseur(){
        return $this->belongsTo('App\Models\Fournisseur');
    }
}
