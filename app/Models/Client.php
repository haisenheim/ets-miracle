<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{

    protected $guarded = [];

    protected $hidden = ['password'];

    public function operations()
    {
        return $this->hasMany('App\Models\Operation');
    }

    public function pay(){
        return $this->belongsTo('App\Models\Pay');
    }


}
