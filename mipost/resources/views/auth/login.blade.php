<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Iniciar sesión · {{ config('app.name') }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; background: radial-gradient(circle at 15% 10%, #e0e7ff, transparent 34rem), #f1f5f9; color: #0f172a; font: 16px/1.5 system-ui, sans-serif; }
        .auth-shell { display: flex; flex-direction: column; justify-content: center; width: min(100% - 2rem, 28rem); min-height: 100vh; margin: auto; padding: 3rem 0; }
        .brand { color: #4338ca; font-size: .8rem; font-weight: 700; letter-spacing: .2em; text-decoration: none; text-transform: uppercase; }
        h1 { margin: 1.25rem 0 .4rem; font-size: 2rem; line-height: 1.2; letter-spacing: -.04em; }
        .intro { margin: 0; color: #475569; }
        .error-box { margin-top: 1.5rem; border: 1px solid #fecdd3; border-radius: .75rem; background: #fff1f2; padding: 1rem; color: #9f1239; font-size: .9rem; }
        .error-box p { margin: 0; font-weight: 700; }
        .error-box ul { margin: .5rem 0 0; padding-left: 1.25rem; }
        .login-card { display: grid; gap: 1.25rem; margin-top: 2rem; border: 1px solid #e2e8f0; border-radius: 1rem; background: #fff; padding: 1.5rem; box-shadow: 0 12px 32px #0f172a0d; }
        label { display: block; font-size: .9rem; font-weight: 600; }
        input[type=email], input[type=password] { display: block; width: 100%; margin-top: .5rem; border: 1px solid #cbd5e1; border-radius: .55rem; padding: .7rem .8rem; font: inherit; }
        input:focus { outline: 3px solid #c7d2fe; border-color: #4f46e5; }
        .field-error { margin: .4rem 0 0; color: #be123c; font-size: .85rem; }
        .remember { display: flex; align-items: center; gap: .5rem; color: #475569; font-size: .9rem; font-weight: 400; }
        button { width: 100%; border: 0; border-radius: .6rem; background: #4338ca; padding: .8rem 1rem; color: #fff; font: inherit; font-weight: 700; cursor: pointer; }
        button:hover { background: #3730a3; }
        button:focus-visible { outline: 3px solid #818cf8; outline-offset: 3px; }
    </style>
</head>
<body>
    <main class="auth-shell">
        <a href="{{ url('/') }}" class="brand">{{ config('app.name') }}</a>
        <h1>Iniciar sesión</h1>
        <p class="intro">Usa tu cuenta existente para entrar al proyecto.</p>
        @if ($errors->any())
            <div role="alert" class="error-box">
                <p>No se pudo iniciar sesión.</p>
                <ul>
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif
        <form method="POST" action="{{ route('login.store') }}" class="login-card">
            @csrf
            <div>
                <label for="email">Correo electrónico</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username" autofocus>
                @error('email')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password">Contraseña</label>
                <input id="password" name="password" type="password" required autocomplete="current-password">
                @error('password')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <label class="remember"><input type="checkbox" name="remember" value="1"> Mantener mi sesión</label>
            <button type="submit">Entrar</button>
        </form>
    </main>
</body>
</html>
