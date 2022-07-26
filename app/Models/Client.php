<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Client extends Authenticatable implements JWTSubject
{
    //
    use Notifiable;

    protected $guarded = [];

    protected $hidden = ['password'];

    public function orders()
    {
        return $this->hasMany('App\Models\Order');
    }

    public function categorie(){
        return $this->belongsTo('App\Models\CategorieSocioPro','categorie_id');
    }

    public function parent(){
        return $this->belongsTo('App\Models\Client','parrain_id');
    }

    public function children(){
        return $this->hasMany('App\Models\Client','parrain_id');
    }

    public function tranche(){
        return $this->belongsTo('App\Models\TrancheRevenu','tranche_id');
    }

    public function listes()
    {
        return $this->hasMany('App\Models\ListeCourse','client_id');
    }

    public function getNameAttribute(){
        return $this->first_name . "  ". $this->last_name;
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }

}
