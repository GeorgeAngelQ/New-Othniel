<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $primaryKey = 'id_order';
    protected $fillable =[
        'id_customer',
        'id_cart',
        'date',
        'total',
        'status',
        'payment_method'
    ];
    public function customer(){
        return $this->belongsTo(Customer::class, 'id_customer','id_customer');
    }
    public function cart(){
        return $this->belongsTo(Cart::class,'id_cart','id_cart');
    }
    public function OrderDetails(){
        return $this->hasMany(OrderDetail::class,'id_order','id_order');
    }
    public function payments(){
        return $this->hasOne(Payment::class,'id_order','id_order');
    }
}
