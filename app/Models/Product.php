<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model {
    
    use HasFactory;

    protected $fillable = ['category_id', 'name', 'price', 'stock', 'image_path'];

    //Relación: Un Producto pertenece a una Categoría
    public function category() {
        return $this->belongsTo(Category::class);
    }

    //Relación: Un Producto tiene muchas reseñas
    public function reviews() {
        return $this->hasMany(Review::class);
    }
}