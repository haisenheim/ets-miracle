<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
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

    public function sousrayon()
    {
        return $this->belongsTo('App\Models\Sousrayon');
    }

    public function lignes()
    {
        return $this->hasMany('App\Models\OrderLine');
    }

}
