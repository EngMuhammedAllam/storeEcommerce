<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    use HasFactory;
    protected $fillable = [
        'id', 'images' , 'product_color_size_id', 'created_at', 'updated_at'
    ];
    protected $table = 'product_images';
    
    public function product(){
        return $this->belongsTo(Product::class, 'product_id');
    }
    
}
