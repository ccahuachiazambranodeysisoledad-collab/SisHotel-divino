<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Hotel Divino</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            color: #1e293b;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(15, 41, 74, 0.08);
            overflow: hidden;
            background-color: #ffffff;
        }
        .login-header {
            background-color: #0f294a;
            color: #ffffff;
            padding: 1.5rem;
            text-align: center;
        }
        .login-header small {
            color: #cbd5e1;
        }
        .btn-hotel {
            background-color: #0f294a;
            border-color: #0f294a;
            font-weight: 600;
        }
        .btn-hotel:hover {
            background-color: #1e3a5f;
            border-color: #1e3a5f;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center vh-100 px-3">
    <div class="login-card">
        <div class="login-header">
            <h4 class="mb-1 fw-bold">Hotel Divino</h4>
            <small>Sistema de Gestión Hotelera</small>
        </div>

        <div class="p-4">
            @if ($errors->any())
                <div class="alert alert-danger py-2 small mb-3">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small">Correo electrónico</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-control"
                        placeholder="correo@hoteldivino.com"
                        autocomplete="email"
                        required
                        autofocus
                    >
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-semibold small">Contraseña</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="••••••••"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary btn-hotel w-100 py-2">
                    Ingresar al sistema
                </button>
            </form>
        </div>
    </div>
</body>
</html>