<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller {
    //Muestra el formulario
    public function create(Category $category) {
        return view('products.create', compact('category'));
    }

    //Guarda el producto
    public function store(Request $request, Category $category) {
    $request->validate([
        'name' => 'required',
        'price' => 'required|numeric',
        'stock' => 'integer',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
    ]);

    //Recogemos todos los datos del formulario
    $data = $request->all();

    //Si el usuario subió una imagen...
    if ($request->hasFile('image')) {
        //La guardamos en la carpeta 'products' dentro del disco 'public'
        $path = $request->file('image')->store('products', 'public');
        //Guardamos la ruta en el array de datos
        $data['image_path'] = $path;
    }

    //Creamos el producto con los datos (incluyendo la ruta de la imagen si hay)
    $category->products()->create($data);

    return redirect()->route('categories.show', $category->id);
}

    //Muestra el producto individual
    public function show(Product $product) {
        return view('products.show', compact('product'));
    }

    //Formulario de edición
    public function edit(Product $product) {
        //Necesitamos las categorías por si queremos cambiarlo de categoría
        $categories = Category::all(); 
        return view('products.edit', compact('product', 'categories'));
    }

    //Actualizar
    public function update(Request $request, Product $product) {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();

        //Si el usuario subió una imagen nueva...
        if ($request->hasFile('image')) {
            
            //Comprobamos si el producto ya tenía una foto y si el archivo existe en el disco y si se le cambia la foto se le borra la antigua
            if ($product->image_path && Storage::disk('public')->exists($product->image_path)) {
                Storage::disk('public')->delete($product->image_path);
            }

            //Subimos la nueva
            $path = $request->file('image')->store('products', 'public');
            $data['image_path'] = $path;
        } else {
            //Si no suben foto, quitamos 'image' para no sobrescribir con null
            unset($data['image']);
        }

        $product->update($data);

        return redirect()->route('products.show', $product->id);
    }

    //Borrar producto
    public function destroy(Product $product) {
        //Si tiene foto, la borramos del disco
        if ($product->image_path && Storage::disk('public')->exists($product->image_path)) {
            Storage::disk('public')->delete($product->image_path);
        }

        //Guardamos la ID de la categoría para volver allí
        $categoryId = $product->category_id;

        //Eliminamos el producto
        $product->delete();

        //Volvemos a la lista de esa categoría
        return redirect()->route('categories.show', $categoryId);
    }
}