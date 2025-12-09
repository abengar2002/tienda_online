<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda Tech Pro</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Rajdhani:wght@500;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-gradient: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0b1120 100%);

            --accent-blue: #3b82f6;
            --accent-cyan: #06b6d4;

            --glass-bg: rgba(15, 23, 42, 0.95);
            --glass-border: rgba(255, 255, 255, 0.15);

            --text-main: #ffffff;
            --text-muted: #cbd5e1;
        }

        body {
            background: var(--bg-gradient);
            background-attachment: fixed;
            color: var(--text-main);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        .navbar-brand {
            font-family: 'Rajdhani', sans-serif;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: white;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
        }

        .navbar {
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--glass-border);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.3);
        }

        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(to right, #3b82f6, #06b6d4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 16px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.4);
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-5px);
            border-color: var(--accent-blue);
            box-shadow: 0 15px 50px rgba(59, 130, 246, 0.15);
        }

        .card-header,
        .card-footer {
            background: rgba(0, 0, 0, 0.3);
            border-color: var(--glass-border);
        }

        .card-title {
            color: #ffffff;
            font-weight: 700;
        }

        .text-muted {
            color: var(--text-muted) !important;
        }

        .text-success {
            color: #4ade80 !important;
            text-shadow: 0 0 10px rgba(74, 222, 128, 0.2);
        }

        .btn {
            border: none;
            border-radius: 8px;
            padding: 8px 20px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            z-index: 1;
        }

        .btn-primary {
            background: linear-gradient(45deg, #2563eb, #06b6d4);
            color: white;
            box-shadow: 0 4px 15px rgba(6, 182, 212, 0.3);
        }

        .btn-primary:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 20px rgba(6, 182, 212, 0.5);
            filter: brightness(1.1);
            color: white;
        }

        .btn-warning {
            background: linear-gradient(45deg, #f59e0b, #d97706);
            color: white;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
        }

        .btn-warning:hover {
            transform: scale(1.05);
            color: white;
            box-shadow: 0 6px 20px rgba(245, 158, 11, 0.5);
        }

        .btn-danger {
            background: linear-gradient(45deg, #ef4444, #b91c1c);
            color: white;
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(239, 68, 68, 0.5);
            color: white;
        }

        .btn-outline-secondary {
            border: 1px solid rgba(255, 255, 255, 0.4);
            color: #e2e8f0;
            background: transparent;
        }

        .btn-outline-secondary:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-color: white;
        }

        .form-control,
        .form-select,
        textarea {
            background-color: rgba(5, 7, 10, 0.8);
            border: 1px solid var(--glass-border);
            color: white !important;
            border-radius: 8px;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: #000;
            border-color: var(--accent-blue);
            color: white !important;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.2);
        }

        ::placeholder {
            color: #64748b !important;
        }

        ::file-selector-button {
            background: var(--accent-blue);
            border: none;
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            margin-right: 10px;
            transition: 0.3s;
        }

        ::file-selector-button:hover {
            background: #2563eb;
            cursor: pointer;
        }

        .list-group-item {
            background: transparent;
            border-color: var(--glass-border);
            color: #e2e8f0;
        }

        .list-group-item:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        hr {
            border-color: rgba(255, 255, 255, 0.2);
        }

        .alert {
            background: rgba(59, 130, 246, 0.2);
            border: 1px solid var(--accent-blue);
            color: #bfdbfe;
        }

        .card-text {
            color: white;
        }

        .card-text-2 {
            color: black;
        }

        .form-label {
            color: white;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top mb-5">
        <div class="container">
            <a class="navbar-brand" href="{{ route('categories.index') }}">
                🔹 TECH_STORE
            </a>
            <div class="ms-auto">
                <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary btn-sm">
                    Ir al Inicio
                </a>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function confirmDelete(event) {
            event.preventDefault();
            const form = event.target;

            Swal.fire({
                title: '¿Estás seguro?',
                text: "¡Esta acción no se puede deshacer!",
                icon: 'warning',
                background: '#1f2937', 
                color: '#fff',
                iconColor: '#f59e0b',
                
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#4b5563',  
                confirmButtonText: 'Sí, eliminarlo',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }
    </script>
</body>

</html>