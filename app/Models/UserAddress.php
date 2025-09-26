<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserAddress extends Model
{
    use HasFactory;

    protected $table = 'user_address';

    protected $fillable = [
        'id', 'user_id','name' , 'email' , 'phone',  'country' ,  'governorate' , 'city', 'street' , 'floor_number' , 'apartment_number' , 'Building_number', 
        'notes' , 'created_at', 'updated_at', 'deleted_at'
    ];

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
    
}
