<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //
    protected $guarded = [];

    public function fournisseur()
    {
        return $this->belongsTo('App\Models\Fournisseur');
    }

    public function rayon()
    {
        return $this->belongsTo('App\Models\Rayon');
    }

    public function lignes()
    {
        return $this->hasMany('App\Models\OrderLine');
    }

}
