<?php

namespace App;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function username(){
        return 'phone';
    }


    public function agence(){
       return $this->belongsTo('App\Models\Agence');
    }

    public function pay(){
        return $this->belongsTo('App\Models\Pay');
     }


    public function role(){
       return $this->belongsTo('App\Models\Role');
    }

    public function getStatusAttribute(){
        $data = ['color'=>'danger','name'=>'bloque'];
        if($this->active){
            $data = ['color'=>'success','name'=>'actif'];
        }
        return $data;
    }


}
