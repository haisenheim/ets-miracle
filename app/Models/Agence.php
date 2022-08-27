<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agence extends Model
{
    //
    protected $guarded = [];
    public $timestamps = false;

    public function pay()
    {
        return $this->belongsTo('App\Models\Pay');
    }

    public function ville()
    {
        return $this->belongsTo('App\Models\Ville');
    }

    public function operations()
    {
        return $this->hasMany('App\Models\Operation');
    }

    public function users()
    {
        return $this->hasMany('App\User');
    }



}
