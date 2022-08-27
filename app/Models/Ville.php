<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ville extends Model
{
    //
    protected $guarded = [];

    public function agences()
    {
        return $this->hasMany('App\Models\Agence');
    }

    public function operations()
    {
        return $this->hasMany('App\Models\Operation');
    }
}
