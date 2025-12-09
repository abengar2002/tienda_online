@extends('layouts.app')

@section('content')
    <div class="mb-4">
        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary mb-2">&larr; Volver a Categorías</a>
        <h1>Categoría: {{ $category->name }}</h1>
        <p class="lead" style="color: var(--text-muted);">{{ $category->description }}</p>
    </div>

    <hr>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Productos Disponibles</h3>
        <a href="{{ route('products.create', $category->id) }}" class="btn btn-primary">
            + Agregar Producto
        </a>
    </div>

    @if($category->products->count() > 0)
        <div class="row">
            @foreach($category->products as $product)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        
                        @if($product->image_path)
                            <img src="{{ asset('storage/' . $product->image_path) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: contain; background-color: white; padding: 10px;">
                        @else
                            <img src="https://via.placeholder.com/300x200?text=Sin+Imagen" class="card-img-top" alt="Sin imagen" style="height: 200px; object-fit: cover;">
                        @endif

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-truncate">{{ $product->name }}</h5>
                            
                            <p class="card-text text-success fw-bold fs-4 mb-2">${{ number_format($product->price, 2) }}</p>
                            
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <small class="text-muted">
                                    Stock: {{ $product->stock }}
                                </small>
                                
                                <small class="text-muted">
                                    {{ $product->reviews->count() }} Opiniones
                                </small>
                            </div>
                            
                            <div class="mt-auto">
                                <a href="{{ route('products.show', $product->id) }}" class="btn btn-outline-primary w-100">
                                    Ver Detalles
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info">
            Aún no hay productos en esta categoría.
        </div>
    @endif
@endsection