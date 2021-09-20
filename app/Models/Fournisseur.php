<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fournisseur extends Model
{
    //
    protected $guarded = ['id'];
    protected $table = "shops";

    public function articles()
    {
        return $this->hasMany('App\Models\Article');
    }

    public function orders()
    {
        return $this->hasMany('App\Models\Order');
    }

    public function type(){
        return $this->belongsTo('App\Models\Tfournisseur','type_id');
    }



}
