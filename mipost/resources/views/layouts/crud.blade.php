<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') · {{ config('app.name') }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; background: #f1f5f9; color: #0f172a; font: 15px/1.5 system-ui, sans-serif; }
        a { color: #4338ca; }
        header { background: #fff; border-bottom: 1px solid #e2e8f0; }
        .topbar { width: min(100% - 2rem, 72rem); min-height: 4.2rem; margin: auto; display: flex; align-items: center; justify-content: space-between; gap: 1rem; }
        .brand { color: #312e81; font-weight: 750; text-decoration: none; }
        .nav-links { display: flex; flex-wrap: wrap; align-items: center; gap: .8rem; }
        .nav-links a { font-size: .9rem; font-weight: 600; text-decoration: none; }
        .nav-links a:hover, a:hover { text-decoration: underline; }
        .logout-form { margin: 0; }
        button, .button { display: inline-flex; align-items: center; justify-content: center; min-height: 2.35rem; border: 1px solid #cbd5e1; border-radius: .55rem; background: #fff; padding: .45rem .75rem; color: #1e293b; font: inherit; font-size: .9rem; font-weight: 650; text-decoration: none; cursor: pointer; }
        button:hover, .button:hover { background: #f8fafc; text-decoration: none; }
        .button-primary, button.primary { border-color: #4338ca; background: #4338ca; color: #fff; }
        .button-primary:hover, button.primary:hover { background: #3730a3; }
        .button-danger, button.danger { border-color: #fecaca; background: #fff; color: #b91c1c; }
        .button-small { min-height: 2rem; padding: .3rem .55rem; font-size: .82rem; }
        main { width: min(100% - 2rem, 72rem); margin: auto; padding: 2rem 0 4rem; }
        h1 { margin: 0; font-size: clamp(1.6rem, 4vw, 2.2rem); line-height: 1.2; letter-spacing: -.035em; }
        h2 { margin: 0 0 .8rem; font-size: 1.15rem; }
        p { margin: .4rem 0; }
        .muted { color: #64748b; }
        .page-heading, .toolbar, .actions, .filters, .pagination { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: .7rem; }
        .page-heading { margin-bottom: 1.25rem; }
        .toolbar { margin: 1rem 0; }
        .filters { justify-content: flex-start; margin: 1rem 0 .25rem; border: 1px solid #e2e8f0; border-radius: .8rem; background: #fff; padding: 1rem; }
        label { display: grid; gap: .3rem; color: #334155; font-size: .85rem; font-weight: 650; }
        input, select { min-height: 2.5rem; border: 1px solid #cbd5e1; border-radius: .5rem; background: #fff; padding: .5rem .65rem; color: #0f172a; font: inherit; }
        input:focus, select:focus, button:focus-visible, a:focus-visible { outline: 3px solid #c7d2fe; outline-offset: 2px; border-color: #4f46e5; }
        .field { margin: .9rem 0; }
        .field input, .field select { width: 100%; }
        .field-error { color: #b91c1c; font-size: .85rem; }
        .alert { margin: 1rem 0; border-radius: .65rem; padding: .8rem 1rem; }
        .alert-success { border: 1px solid #a7f3d0; background: #ecfdf5; color: #065f46; }
        .alert-error { border: 1px solid #fecaca; background: #fef2f2; color: #991b1b; }
        .card, .table-wrap { border: 1px solid #e2e8f0; border-radius: .8rem; background: #fff; box-shadow: 0 8px 24px #0f172a08; }
        .card { max-width: 48rem; padding: 1.25rem; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th, td { border-bottom: 1px solid #e2e8f0; padding: .75rem .85rem; vertical-align: top; }
        th { background: #f8fafc; color: #475569; font-size: .78rem; letter-spacing: .06em; text-transform: uppercase; }
        tr:last-child td { border-bottom: 0; }
        .actions { justify-content: flex-start; }
        .actions form { display: inline; margin: 0; }
        .table-summary, .pagination { padding: .85rem; color: #64748b; font-size: .88rem; }
        .pagination { justify-content: flex-end; }
        .empty { padding: 2rem 1rem; text-align: center; color: #64748b; }
        .details { display: grid; grid-template-columns: repeat(auto-fit, minmax(12rem, 1fr)); gap: .9rem; }
        .details div { border-radius: .55rem; background: #f8fafc; padding: .8rem; }
        .details dt { color: #64748b; font-size: .8rem; }
        .details dd { margin: .25rem 0 0; font-weight: 650; }
        [data-list-status] { min-height: 1.4rem; margin: .2rem 0 .5rem; color: #475569; font-size: .85rem; }
        [aria-busy="true"] { opacity: .65; }
        @media (max-width: 700px) { .topbar { align-items: flex-start; flex-direction: column; padding: .9rem 0; } .nav-links { gap: .65rem; } .filters > * { width: 100%; } }
    </style>
</head>
<body>
    <header>
        <div class="topbar">
            <a class="brand" href="{{ route('dashboard') }}">{{ config('app.name') }}</a>
            <nav class="nav-links" aria-label="Navegación principal">
                <a href="{{ route('dashboard') }}">Inicio</a>
                <a href="{{ route('departamentos.index') }}">Departamentos</a>
                <a href="{{ route('personas.index') }}">Personas</a>
                <form class="logout-form" method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Cerrar sesión</button></form>
            </nav>
        </div>
    </header>
    <main>
        @if (session('status'))
            <p class="alert alert-success" role="status">{{ session('status') }}</p>
        @endif
        @if ($errors->any())
            <div class="alert alert-error" role="alert">
                <p><strong>Revisa la información enviada:</strong></p>
                <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('content')
    </main>
    @if (request()->routeIs('departamentos.index', 'departamentos.trash', 'personas.index', 'personas.trash'))
        <script type="module" src="{{ asset('js/listado-dinamico.js') }}"></script>
    @endif
</body>
</html>
