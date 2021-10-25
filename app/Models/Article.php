<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    //
    protected $guarded = [];
    protected $table = "produits";
    public $timestamps = false;

    public function fournisseur()
    {
        return $this->belongsTo('App\Models\Fournisseur');
    }

    public function category()
    {
        return $this->belongsTo('App\Models\Category');
    }

    public function rayon()
    {
        return $this->belongsTo('App\Models\Rayon');
    }

    public function sousrayon()
    {
        return $this->belongsTo('App\Models\Sousrayon');
    }

    public function lignes()
    {
        return $this->hasMany('App\Models\OrderLine');
    }

    public function promotion(){
        return $this->hasOne('App\Models\Promotion');
    }

    public function getPhotoAttribute(){
        $artv = ArticleView::find($this->id);
        //dd($artv);
        $host = request()->getSchemeAndHttpHost();
        if($artv)
            //$path = $host ."/img/uploads/".$artv->image;
            $path = "http://nyota-app.com/storage/tmp/uploads/".$artv->image;
        else
            $path = '';
        return $path;
    }

}
