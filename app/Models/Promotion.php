<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    //
    //protected $dates = ['debut','fin'];
    protected $guarded = [];

    public function fournisseur(){
        return $this->belongsTo('App\Models\Fournisseur');
    }
    /* public function rayon(){
        return $this->belongsTo('App\Models\Rayon');
    }
    public function sousrayon(){
        return $this->belongsTo('App\Models\Sousrayon');
    } */

    public function article(){
        return $this->belongsTo('App\Models\Article');
    }
}
