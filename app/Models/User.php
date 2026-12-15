<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, HasApiTokens;
    protected $primaryKey = 'id_user';
    protected $fillable = [
        'name',
        'email',
        'password',
        'role'
    ];
    public function carts(){
        return $this->hasMany(Cart::class,'id_user','id_user');
    }
    public function orders(){
        return $this->hasMany(Order::class,'id_user','id_user');
    }
    public function customers(){
        return $this->hasMany(Customer::class,'id_user','id_user');
    }
}
