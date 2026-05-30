<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecer Contraseña - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.0/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; }
        .auth-box { background: white; border-radius: 12px; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3); width: 100%; max-width: 450px; padding: 2.5rem; margin: 1rem; }
        .password-toggle { position: relative; }
        .password-toggle .btn-toggle { position: absolute; right: 10px; top: 50%; transform: translateY(-50%); border: none; background: none; cursor: pointer; color: #999; z-index: 10; }
        .form-control:focus { border-color: #667eea; box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25); }
        .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; width: 100%; padding: 0.75rem; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4); }
    </style>
</head>
<body>
    <div class="auth-box mx-auto">
        <h2 class="mb-4"><i class="bi bi-key-fill me-2"></i>Nueva Contraseña</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('reset-password') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nueva Contraseña</label>
                <div class="password-toggle">
                    <input type="password" class="form-control" id="password" name="password" required>
                    <button type="button" class="btn-toggle" onclick="togglePass('password')">
                        <i class="bi bi-eye-fill"></i>
                    </button>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Confirmar Contraseña</label>
                <div class="password-toggle">
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                    <button type="button" class="btn-toggle" onclick="togglePass('password_confirmation')">
                        <i class="bi bi-eye-fill"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Cambiar Contraseña</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePass(id) {
            const input = document.getElementById(id);
            const btn = input.nextElementSibling;
            if (input.type === 'password') {
                input.type = 'text';
                btn.innerHTML = '<i class="bi bi-eye-slash-fill"></i>';
            } else {
                input.type = 'password';
                btn.innerHTML = '<i class="bi bi-eye-fill"></i>';
            }
        }
    </script>
</body>
</html>
