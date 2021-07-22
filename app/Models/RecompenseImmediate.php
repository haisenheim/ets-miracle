<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecompenseImmediate extends Model
{
    //

    protected $table = "recompenses_immediates";
    protected $guarded = ['id'];

    public function fournisseur()
    {
        return $this->belongsTo('App\Models\Fournisseur');
    }
}
