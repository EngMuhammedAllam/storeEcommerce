<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    use HasFactory;
    protected $table = 'deliveries';
    protected $fillable = [
        'name',
        'phone',
        'email',
        'address',
        'national_id',
        'type_car',
        'car_number',
    ];

    public function delivery()
    {
        return $this->hasMany(Order::class);
    }
}
