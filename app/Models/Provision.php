<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Provision extends Model
{
    //
    //protected $dates = ['debut','fin'];
    protected $guarded = [];

    public function fournisseur(){
        return $this->belongsTo('App\Models\Fournisseur');
    }

    public function client(){
        return $this->belongsTo('App\Models\Client');
    }

    public function lignes(){
        return $this->hasMany('App\Models\ProvisionLine');
    }

}
