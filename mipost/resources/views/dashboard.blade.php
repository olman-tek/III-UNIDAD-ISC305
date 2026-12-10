<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Inicio · {{ config('app.name') }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; background: #f1f5f9; color: #0f172a; font: 16px/1.5 system-ui, sans-serif; }
        header { border-bottom: 1px solid #e2e8f0; background: #fff; }
        .nav, main { width: min(100% - 3rem, 64rem); margin: auto; }
        .nav { display: flex; align-items: center; justify-content: space-between; min-height: 4rem; }
        .nav-links { display: flex; align-items: center; gap: .8rem; }
        .nav-links a { color: #4338ca; font-size: .9rem; font-weight: 600; text-decoration: none; }
        .brand { color: #3730a3; font-weight: 700; text-decoration: none; }
        button { border: 0; border-radius: .5rem; background: transparent; padding: .6rem .8rem; color: #334155; font: inherit; font-size: .9rem; font-weight: 600; cursor: pointer; }
        button:hover { background: #f1f5f9; }
        main { padding: 4rem 0; }
        .eyebrow { color: #4338ca; font-size: .8rem; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; }
        h1 { margin: .75rem 0; font-size: 2rem; line-height: 1.2; letter-spacing: -.04em; }
        .intro { max-width: 42rem; color: #475569; }
        .module-links { display: flex; flex-wrap: wrap; gap: .8rem; margin-top: 1.5rem; }
        .module-links a { border-radius: .55rem; background: #4338ca; padding: .7rem 1rem; color: #fff; font-weight: 650; text-decoration: none; }
        @media (max-width: 700px) { .nav { align-items: flex-start; flex-direction: column; padding: .8rem 0; } .nav-links { flex-wrap: wrap; } }
    </style>
</head>
<body>
    <header class="border-b border-slate-200 bg-white">
        <div class="nav">
            <a href="{{ route('dashboard') }}" class="brand">{{ config('app.name') }}</a>
            <nav class="nav-links" aria-label="Navegación principal">
                <a href="{{ route('departamentos.index') }}">Departamentos</a>
                <a href="{{ route('personas.index') }}">Personas</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Cerrar sesión</button></form>
            </nav>
        </div>
    </header>
    <main>
        <p class="eyebrow">Área privada</p>
        <h1>Bienvenido, {{ auth()->user()->name }}</h1>
        <p class="intro">Administra departamentos y personas. El acceso está protegido por la sesión del usuario autenticado.</p>
        <div class="module-links">
            <a href="{{ route('departamentos.index') }}">Administrar departamentos</a>
            <a href="{{ route('personas.index') }}">Administrar personas</a>
        </div>
    </main>
</body>
</html>
