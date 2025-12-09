@extends('layouts.app')

@section('content')
    <h1>Agregar Producto a: {{ $category->name }}</h1>
    <hr>

    <style>
        .drop-zone {
            width: 100%;
            height: 250px;
            border: 2px dashed #ccc;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            cursor: pointer;
            background-color: #f8f9fa;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .drop-zone:hover {
            background-color: #e9ecef;
            border-color: #0d6efd;
        }

        .drop-zone.dragover {
            background-color: #e2e6ea;
            border-color: #198754;
            transform: scale(1.01);
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .drop-zone-text {
            font-size: 1.1rem;
            color: #6c757d;
            pointer-events: none;
            text-align: center;
        }

        #preview-image {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: none;
            position: absolute;
            top: 0;
            left: 0;
            padding: 10px;
            background: #fff;
        }
    </style>

    <form action="{{ route('products.store', $category->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="row">
            <div class="col-md-7">
                <div class="mb-3">
                    <label class="form-label fw-bold">Nombre del Producto</label>
                    <input type="text" name="name" class="form-control" placeholder="Ej: Monitor 24 pulgadas" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Precio ($)</label>
                        <input type="number" step="0.01" name="price" class="form-control" placeholder="0.00" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Stock Inicial</label>
                        <input type="number" name="stock" class="form-control" value="0">
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="mb-3">
                    <label class="form-label fw-bold">Imagen del Producto</label>
                    
                    <div class="drop-zone" id="drop-zone">
                        <span class="drop-zone-text">
                            <br> Arrastra la imagen aquí <br> 
                            <small class="fs-6 text-muted">o haz clic para buscar</small>
                        </span>
                        <img id="preview-image" alt="Vista previa">
                    </div>

                    <input type="file" name="image" id="real-file-input" class="d-none" accept="image/*">
                    <div class="form-text mt-2 text-center">Formatos: jpg, png. Máx 2MB.</div>
                </div>
            </div>
        </div>

        <hr>
        <button type="submit" class="btn btn-primary btn-lg">Guardar Producto</button>
        <a href="{{ route('categories.show', $category->id) }}" class="btn btn-secondary btn-lg">Cancelar</a>
    </form>

    <script>
        const dropZone = document.getElementById('drop-zone');
        const realInput = document.getElementById('real-file-input');
        const previewImage = document.getElementById('preview-image');
        const dropZoneText = document.querySelector('.drop-zone-text');

        dropZone.addEventListener('click', () => realInput.click());

        realInput.addEventListener('change', (e) => {
            if (realInput.files.length) {
                showPreview(realInput.files[0]);
            }
        });

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => dropZone.classList.add('dragover'), false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => dropZone.classList.remove('dragover'), false);
        });

        dropZone.addEventListener('drop', (e) => {
            const dt = e.dataTransfer;
            const files = dt.files;

            if (files.length) {
                realInput.files = files; 
                showPreview(files[0]);  
            }
        });

        function showPreview(file) {
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.readAsDataURL(file);
                reader.onload = () => {
                    previewImage.src = reader.result;
                    previewImage.style.display = 'block';
                    dropZoneText.style.display = 'none';
                };
            } else {
                alert('Por favor, sube solo archivos de imagen.');
            }
        }
    </script>
@endsection