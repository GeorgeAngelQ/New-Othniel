<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $primaryKey = 'id_customer';
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address'
    ];
    public function orders(){
        return $this->hasMany(Order::class,'id_customer','id_customer');
    }
    public function carts(){
        return $this->hasMany(Cart::class,'id_customer','id_customer');
    }
    public function user(){
        return $this->belongsTo(User::class,'id_user','id_user');
    }
}
