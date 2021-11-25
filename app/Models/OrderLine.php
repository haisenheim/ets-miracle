<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderLine extends Model
{
    //
    protected $guarded = ['id'];

    public function article(){
       return $this->belongsTo('App\Models\Article');
    }

    public function order(){
        return $this->belongsTo('App\Models\Order');
     }

     public function getMontantAttribute(){
       return $this->price * $this->quantity;

     }
}
