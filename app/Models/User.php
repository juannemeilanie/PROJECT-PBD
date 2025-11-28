<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;
    protected $table = 'user';
    protected $primaryKey = 'iduser';

    protected $fillable = [
        'username',
        'password',
        'idrole',
    ];

    public $timestamps = false;

    public function getAuthIdentifierName(){
        return 'username';
    }
    protected $hidden = [
        'password',
    ];


    public function role(){
        return $this->belongsTo(Role::class, 'idrole', 'idrole');
    }


}
