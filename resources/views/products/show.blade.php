@extends('layouts.app')

@section('content')
    <div class="mb-4">
        <a href="{{ route('categories.show', $product->category->id) }}" class="btn btn-outline-secondary mb-2">
            &larr; Volver a {{ $product->category->name }}
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            
            <div class="card mb-4 shadow-sm">
                @if($product->image_path)
                    <img src="{{ asset('storage/' . $product->image_path) }}" class="card-img-top" alt="{{ $product->name }}" style="max-height: 400px; object-fit: contain; background-color: #f8f9fa;">
                @else
                    <img src="https://via.placeholder.com/800x400?text=Sin+Imagen" class="card-img-top" alt="Sin imagen">
                @endif

                <div class="card-body">
                    <h1 class="card-title">{{ $product->name }}</h1>
                    <h2 class="text-success fw-bold">${{ number_format($product->price, 2) }}</h2>
                    <p class="text-muted">Stock disponible: {{ $product->stock }} unidades</p>
                    <p class="card-text">Categoría: <span class="badge bg-secondary">{{ $product->category->name }}</span></p>

                    <div class="mt-4 d-grid gap-2">
                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning fw-bold">
                            Editar Producto
                        </a>

                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="confirmDelete(event)">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100 fw-bold">
                                Eliminar Producto
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="mt-5">
                <h3>Opiniones de usuarios ({{ $product->reviews->count() }})</h3>
                <hr>

                @if($product->reviews->count() > 0)
                    @foreach($product->reviews as $review)
                        <div class="card mb-3 border-light shadow-sm">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="card-title mb-0 fw-bold">{{ $review->reviewer_name }}</h5>
                                    <span class="text-warning fs-5">
                                        @for($i=0; $i < $review->stars; $i++) ★ @endfor
                                        @for($i=$review->stars; $i < 5; $i++) ☆ @endfor
                                    </span>
                                </div>
                                
                                <small class="text-muted d-block my-2">{{ $review->created_at->diffForHumans() }}</small>
                                <p class="card-text-2 bg-light p-3 rounded fst-italic">"{{ $review->comment }}"</p>

                                <div class="mt-2 d-flex justify-content-end gap-2">
                                    <a href="{{ route('reviews.edit', $review->id) }}" class="btn btn-sm btn-outline-secondary">
                                        Editar
                                    </a>

                                    <form action="{{ route('reviews.destroy', $review->id) }}" method="POST" onsubmit="confirmDelete(event)">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="alert alert-light border text-center py-4 bg-white shadow-sm">
                        <p class="mb-0 fs-5">No hay opiniones todavía.</p>
                        <small class="text-muted">¡Sé el primero en opinar sobre este producto!</small>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-md-4">
            <div class="card sticky-top shadow-sm" style="top: 20px; z-index: 1;">
                <div class="card-header bg-primary text-white fw-bold">
                    Deja tu valoración
                </div>
                <div class="card-body">
                    <form action="{{ route('reviews.store', $product->id) }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tu Nombre</label>
                            <input type="text" name="reviewer_name" class="form-control" placeholder="Ej: Alex Gamer" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Puntuación</label>
                            <select name="stars" class="form-select" required>
                                <option value="5">★★★★★ (Excelente)</option>
                                <option value="4">★★★★ (Muy bueno)</option>
                                <option value="3">★★★ (Normal)</option>
                                <option value="2">★★ (Malo)</option>
                                <option value="1">★ (Pésimo)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Comentario</label>
                            <textarea name="comment" class="form-control" rows="4" placeholder="Cuéntanos tu experiencia..." required></textarea>
                        </div>

                        <button type="submit" class="btn btn-success w-100 fw-bold">Publicar Review</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection