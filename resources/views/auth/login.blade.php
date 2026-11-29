<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ingresar | {{ config('gestautos.negocio.nombre') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { color-scheme:light; --bg:#edf2f7; --panel:#f8fafc; --line:#dce4ed; --red:#e11d48; --muted:#64748b; }
        body { min-height:100vh; display:grid; place-items:center; padding:24px 14px; color:#1f2937; background:radial-gradient(ellipse at 50% 0,rgba(225,29,72,.06),transparent 42%),var(--bg); font-family:Inter,ui-sans-serif,system-ui,sans-serif; }
        .login-shell { width:min(100%,460px); }
        .login-card { overflow:hidden; color:#1f2937; background:var(--panel); border:1px solid var(--line); border-radius:12px; box-shadow:0 18px 46px rgba(15,23,42,.12); }
        .login-card:before { content:''; display:block; height:3px; background:linear-gradient(90deg,transparent,var(--red),#fb7185,transparent); }
        .login-card .card-body { padding:clamp(24px,6vw,38px); }
        .login-title { margin:0; font-family:'Barlow Condensed',sans-serif; font-size:2.35rem; font-weight:800; letter-spacing:.06em; text-transform:uppercase; }
        .login-brand { color:var(--muted); }
        .form-label,.form-check-label { color:#334155; }
        .form-control { min-height:48px; color:#1f2937; background:#f4f7fb; border:1px solid #cbd5e1; border-radius:7px; }
        .form-control:focus { color:#111827; background:#f8fafc; border-color:var(--red); box-shadow:0 0 0 .2rem rgba(225,29,72,.12); }
        .form-check-input { background-color:#f4f7fb; border-color:#94a3b8; }
        .form-check-input:checked { background-color:var(--red); border-color:var(--red); }
        .btn-primary { min-height:48px; color:#fff; background:var(--red); border-color:var(--red); font-weight:700; letter-spacing:.05em; text-transform:uppercase; }
        .btn-primary:hover,.btn-primary:focus { color:#fff; background:#be123c; border-color:#be123c; box-shadow:0 0 15px rgba(225,29,72,.4); }
        .login-back { color:var(--muted); text-decoration:none; }
        .login-back:hover { color:#be123c; }
        .alert-danger { color:#9f1239; background:#fff1f2; border-color:#fecdd3; }
    </style>
</head>
<body>
<main class="login-shell">
    <div class="card login-card">
        <div class="card-body">
            <h1 class="login-title">GestAutos</h1>
            <p class="login-brand small mb-4">{{ config('gestautos.negocio.nombre') }}</p>

            @if($errors->any())
                <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Correo electronico</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           class="form-control" required autofocus>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Contraseña</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>
                <div class="form-check mb-3">
                    <input type="checkbox" id="remember" name="remember" class="form-check-input">
                    <label for="remember" class="form-check-label small">Mantener sesion iniciada</label>
                </div>
                <button type="submit" class="btn btn-primary w-100">Ingresar</button>
            </form>

            <div class="text-center mt-3">
                <a href="{{ route('catalogo.index') }}" class="small login-back">Volver al catálogo</a>
            </div>
        </div>
    </div>
</main>
</body>
</html>
