<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //
    protected $guarded = [];

   protected $table = 'product';

   public function media(){
       return $this->hasOne('App\Models\Media','module_id');
   }

}
