<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'EloquEnt')</title>
    <style>
        :root { --green: #1f7a3d; --green-soft: #f0f7f0; --border: #cfe6cf; }
        * { box-sizing: border-box; }
        body { font-family: system-ui, sans-serif; margin: 0; color: #1a2e1a; background: #fafdfa; }
        header { background: var(--green); color: #fff; padding: 1rem 2rem; display: flex; align-items: center; gap: 2rem; }
        header a { color: #fff; text-decoration: none; }
        header .brand { font-size: 1.3rem; font-weight: 700; }
        header nav { display: flex; gap: 1.5rem; }
        header nav a:hover { text-decoration: underline; }
        main { max-width: 1100px; margin: 2rem auto; padding: 0 1.5rem; }
        h1 { color: var(--green); margin-top: 0; }
        a { color: var(--green); }
        .stats { display: flex; gap: 1rem; margin: 1rem 0 2rem; flex-wrap: wrap; }
        .card { background: var(--green-soft); border: 1px solid var(--border); border-radius: 8px; padding: 1rem 1.5rem; }
        .card .big { font-size: 1.8rem; font-weight: 700; color: var(--green); }
        table { border-collapse: collapse; width: 100%; background: #fff; }
        th, td { text-align: left; padding: .6rem .8rem; border-bottom: 1px solid #e0e0e0; }
        th { background: var(--green); color: #fff; }
        .badge { padding: .15rem .5rem; border-radius: 999px; font-size: .8rem; font-weight: 600; white-space: nowrap; }
        .ok { background: #d4f4d4; color: var(--green); }
        .ko { background: #f4d4d4; color: #a32020; }
        .muted { color: #888; }
        .btn { display: inline-block; background: var(--green); color: #fff; padding: .5rem 1rem; border-radius: 6px; text-decoration: none; border: none; cursor: pointer; font-size: .95rem; }
        .btn.secondary { background: #fff; color: var(--green); border: 1px solid var(--green); }
        .btn.danger { background: #a32020; }
        .flash { background: #d4f4d4; border: 1px solid var(--green); color: var(--green); padding: .8rem 1rem; border-radius: 6px; margin-bottom: 1.5rem; }
        form .field { margin-bottom: 1rem; }
        label { display: block; font-weight: 600; margin-bottom: .25rem; }
        input[type=text], input[type=number] { width: 100%; padding: .5rem; border: 1px solid var(--border); border-radius: 6px; font-size: 1rem; }
        .error { color: #a32020; font-size: .85rem; margin-top: .25rem; }
        .grid2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        @stack('head')
    </style>
</head>
<body>
    <header>
        <a href="{{ route('nodes.index') }}" class="brand">🌱 EloquEnt</a>
        <nav>
            <a href="{{ route('nodes.index') }}">Nodi</a>
            <a href="{{ route('compliance') }}">Conformità UE</a>
            <a href="{{ route('nodes.create') }}">+ Nuovo nodo</a>
        </nav>
    </header>

    <main>
        @if (session('status'))
            <div class="flash">{{ session('status') }}</div>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
