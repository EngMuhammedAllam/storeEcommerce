<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Delivery;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        // 'name', 'price', 'qty', 'user_id', 'charge_id'
        "product_name" , "qty", "user_id", "price", "product_id",'charge_id','status' , 'payment_method' , 'delivery_id', 'notes'
    ];
    
    public function user() 
    {  
        return $this->belongsTo('App\Models\User');
    }   

    public function product()
    {
        return $this->belongsTo('App\Models\Product' , 'product_id');
    }

    public function delivery()
    {
        return $this->belongsTo(Delivery::class , 'delivery_id');
    }


}
