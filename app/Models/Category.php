<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    //


    protected $guarded = [];
    protected $appends = ['nodes','photo'];

    public function articles()
    {
        return $this->hasMany('App\Models\Article','category_id');
    }

    public function children()
    {
        return $this->hasMany('App\Models\Category','parent_id');
    }

    public function getNodesAttribute(){
        return $this->children;
    }

    

    public function parent(){
        return $this->belongsTo('App\Models\Category','parent_id');
    }

    public function getPhotoAttribute(){
        $host = request()->getSchemeAndHttpHost();
        $path = $host ."/img/category_images/".$this->image;
        return $path;
    }
}
