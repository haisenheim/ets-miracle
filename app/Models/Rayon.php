<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rayon extends Model
{
    //
    protected $guarded = [];

    public function articles()
    {
        return $this->hasMany('App\Models\Article');
    }

    public function sousrayons()
    {
        return $this->hasMany('App\Models\Sousrayon');
    }
}
