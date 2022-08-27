<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarif extends Model
{
    //
    protected $guarded = [];
    public $timestamps = false;

    public function intervalle()
    {
        return $this->belongsTo('App\Models\Intervalle');
    }

    public function start()
    {
        return $this->belongsTo('App\Models\Pay');
    }

    public function end()
    {
        return $this->belongsTo('App\Models\Pay');
    }



}
