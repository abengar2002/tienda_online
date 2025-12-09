<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model {
    
    use HasFactory;

    protected $fillable = ['product_id', 'reviewer_name', 'comment', 'stars'];

    //Relación: Una Reseña pertenece a un producto
    public function product() {
        return $this->belongsTo(Product::class);
    }
}