<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller {
    //Guardar la reseña asociada a un producto
    public function store(Request $request, Product $product) {
        //Validar los datos
        $request->validate([
            'reviewer_name' => 'required',
            'comment' => 'required',
            'stars' => 'required|integer|min:1|max:5'
        ]);

        //Crear la reseña usando la relación
        //Laravel asigna automáticamente el 'product_id'
        $product->reviews()->create($request->all());

        //Volver al producto
        return redirect()->route('products.show', $product->id);
    }

    //Muestra el formulario para editar una reseña
    public function edit(Review $review) {
        return view('reviews.edit', compact('review'));
    }

    //Guarda los cambios
    public function update(Request $request, Review $review) {
        $request->validate([
            'reviewer_name' => 'required',
            'comment' => 'required',
            'stars' => 'required|integer|min:1|max:5'
        ]);

        $review->update($request->all());

        //Al terminar, volvemos al producto para ver la reseña corregida
        return redirect()->route('products.show', $review->product_id);
    }

    //Borra la review
    public function destroy(Review $review) {
        $productId = $review->product_id; // Guardamos la referencia
        $review->delete();
        
        return redirect()->route('products.show', $productId);
    }
}