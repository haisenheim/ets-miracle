<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProvisionLine extends Model
{
    //
    protected $guarded = ['id'];
    protected $table = 'provision_lines';

    public function article(){
       return $this->belongsTo('App\Models\Article');
    }

    public function Provision(){
        return $this->belongsTo('App\Models\Provision');
    }

    public function fournisseur(){
        return $this->belongsTo('App\Models\Fournisseur');
    }

    public function client(){
        return $this->belongsTo('App\Models\Client');
    }

}
