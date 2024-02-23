<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DevisePay extends Model
{
    //

    protected $table ='devises_pays';

    public $timestamps = false;


    protected $guarded = [];

    public function devise(){
        return $this->belongsTo('App\Models\Devise');
    }

    public function pay(){
        return $this->belongsTo('App\Models\Pay','pay_id');
    }


}
