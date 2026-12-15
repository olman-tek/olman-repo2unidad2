<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Equipos')</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f3f4f6; color: #222; }
        header { background: #1f2937; color: #fff; padding: 12px 24px; display: flex; justify-content: space-between; align-items: center; }
        main { max-width: 900px; margin: 24px auto; background: #fff; padding: 24px; border-radius: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #d1d5db; padding: 8px; text-align: left; }
        th { background: #e5e7eb; }
        .btn { display: inline-block; padding: 6px 12px; border: 0; border-radius: 4px; background: #2563eb; color: #fff; text-decoration: none; cursor: pointer; font-size: 14px; }
        .btn-warning { background: #d97706; }
        .btn-danger { background: #dc2626; }
        .btn-gray { background: #6b7280; }
        .alert { padding: 10px 14px; border-radius: 4px; margin-bottom: 16px; }
        .ok { background: #d1fae5; color: #065f46; }
        .error { background: #fee2e2; color: #991b1b; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
        .msg { color: #b91c1c; font-size: 13px; }
        form.inline { display: inline; }
    </style>
</head>
<body>
<header>
    <strong>Gestión de equipos informáticos</strong>
    @auth
        <form method="POST" action="{{ route('logout') }}" class="inline">
            @csrf
            <button type="submit" class="btn btn-gray">Cerrar sesión</button>
        </form>
    @endauth
</header>
<main>
    @if (session('success'))
        <div class="alert ok">{{ session('success') }}</div>
    @endif
    @yield('content')
</main>
</body>
</html>