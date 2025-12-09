@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    Editar Reseña de: <strong>{{ $review->product->name }}</strong>
                </div>
                <div class="card-body">
                    <form action="{{ route('reviews.update', $review->id) }}" method="POST">
                        @csrf
                        @method('PUT') <div class="mb-3">
                            <label class="form-label">Tu Nombre</label>
                            <input type="text" name="reviewer_name" class="form-control" value="{{ $review->reviewer_name }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Puntuación</label>
                            <select name="stars" class="form-select" required>
                                <option value="5" {{ $review->stars == 5 ? 'selected' : '' }}>★★★★★ (Excelente)</option>
                                <option value="4" {{ $review->stars == 4 ? 'selected' : '' }}>★★★★ (Muy bueno)</option>
                                <option value="3" {{ $review->stars == 3 ? 'selected' : '' }}>★★★ (Normal)</option>
                                <option value="2" {{ $review->stars == 2 ? 'selected' : '' }}>★★ (Malo)</option>
                                <option value="1" {{ $review->stars == 1 ? 'selected' : '' }}>★ (Pésimo)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Comentario</label>
                            <textarea name="comment" class="form-control" rows="4" required>{{ $review->comment }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Actualizar Opinión</button>
                        <a href="{{ route('products.show', $review->product_id) }}" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection