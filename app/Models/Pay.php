<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pay extends Model
{
    //


    protected $guarded = [];

    public function villes()
    {
        return $this->hasMany('App\Models\Ville');
    }

    public function agences()
    {
        return $this->hasMany('App\Models\Agence');
    }

    public function operations()
    {
        return $this->hasMany('App\Models\Operation');
    }

    public function taux()
    {
        return $this->hasMany('App\Models\Taux','pay_id');
    }

    public function devise(){
        return $this->belongsTo('App\Models\Devise');
    }



}
