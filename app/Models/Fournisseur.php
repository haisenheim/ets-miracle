<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fournisseur extends Model
{
    //
    protected $guarded = ['id'];
    protected $table = "shops";
    protected $appends =['photo'];

   /*  public function articles()
    {
        return $this->hasMany('App\Models\Article');
    } */

    public function categories()
    {
        return $this->hasMany('App\Models\Category');
    }

    public function orders()
    {
        return $this->hasMany('App\Models\Order');
    }

    public function listes()
    {
        return $this->hasMany('App\Models\ListeCourse');
    }

    public function promotions()
    {
        return $this->hasMany('App\Models\Promotion');
    }

    public function cartes(){
        return $this->hasMany('App\Models\Carte');
    }

    public function type(){
        return $this->belongsTo('App\Models\Tfournisseur','type_id');
    }

    public function getPhotoAttribute(){
        $host = request()->getSchemeAndHttpHost();

        $path = $host ."/img/".$this->image;
        return $this->image?$path:null;
    }

    public function getLogoAttribute(){
        $host = request()->getSchemeAndHttpHost();

        $path = $host ."/img/".$this->logo_uri;
        return $this->logo_uri?$path:null;
    }

}
