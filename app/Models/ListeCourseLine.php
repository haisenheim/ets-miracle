<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListeCourseLine extends Model
{
    //
    protected $guarded = ['id'];

    public function article(){
       return $this->belongsTo('App\Models\Article');
    }

    public function liste(){
        return $this->belongsTo('App\Models\ListeCourse');
     }
}
