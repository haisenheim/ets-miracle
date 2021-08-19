<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    //
    protected $guarded = [];
    
    public function client()
    {
        return $this->belongsTo('App\Models\Client');
    }

    public function fournisseur()
    {
        return $this->belongsTo('App\Models\Fournisseur');
    }

    public function lignes()
    {
        return $this->hasMany('App\Models\OrderLine');
    }

    public function user(){
        return $this->belongsTo('App\Models\User');
    }
}
