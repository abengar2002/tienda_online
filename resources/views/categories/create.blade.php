@extends('layouts.app')

@section('content')
    <h1>Crear Nueva Categoría</h1>
    <hr>

    <form action="{{ route('categories.store') }}" method="POST">
        @csrf <div class="mb-3">
            <label for="name" class="form-label">Nombre de la Categoría</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Descripción</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-success">Guardar Categoría</button>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection