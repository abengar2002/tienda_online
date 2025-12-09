@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Categorías</h1>
        <a href="{{ route('categories.create') }}" class="btn btn-primary">
            + Nueva Categoría
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="list-group">
        @foreach($categories as $category)
            <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" style="border: 1px solid rgba(255,255,255,0.1); margin-bottom: 10px; border-radius: 8px;">
                
                <a href="{{ route('categories.show', $category->id) }}" class="text-decoration-none text-white flex-grow-1">
                    <div class="d-flex w-100 justify-content-between">
                        <h5 class="mb-1 fw-bold">{{ $category->name }}</h5>
                    </div>
                    <p class="mb-1" style="color: #cbd5e1;">{{ $category->description }}</p>
                </a>

                <div class="d-flex gap-2 align-items-center ms-3">
                    <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-sm btn-warning">
                        Editar
                    </a>

                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST" onsubmit="confirmDelete(event)">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger fw-bold">
                            Eliminar
                        </button>
                    </form>
                </div>
                
            </div>
        @endforeach
    </div>
@endsection