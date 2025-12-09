<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller {
    //Categorias
    public function index() {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    //Formulario para crear una nueva
    public function create() {
        return view('categories.create');
    }

    //Guarda en la base de datos
    public function store(Request $request) {
        //Validamos el nombre
        $request->validate([
            'name' => 'required',
        ]);

        Category::create($request->all());

        return redirect()->route('categories.index');
    }

    //Mostramos una categoria específica
    public function show(Category $category) {
        return view('categories.show', compact('category'));
    }

    //Muestra el formulario con los datos actuales
    public function edit(Category $category) {
        return view('categories.edit', compact('category'));
    }

    //Guarda los cambios
    public function update(Request $request, Category $category) {
        $request->validate(['name' => 'required']);
        
        $category->update($request->all());

        return redirect()->route('categories.index');
    }

    //Destruccion de una categoria
    public function destroy(Category $category) {
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Categoría eliminada');
    }
}