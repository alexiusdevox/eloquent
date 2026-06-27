<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'EloquEnt')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Sora:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        /* === Palette EloquEnt (scala verde fornita) === */
        :root {
            --neon:   #0DFF78;   /* accento brillante */
            --g-400:  #0BDB69;
            --g-500:  #09B355;   /* primario */
            --g-600:  #078A42;   /* primario scuro */
            --g-700:  #05612E;   /* testo / superfici scure */

            --ink:    #06321a;   /* testo principale (verde quasi nero) */
            --muted:  #5b7a66;   /* testo secondario */
            --bg:     #f3faf5;   /* sfondo pagina */
            --surface:#ffffff;   /* card / tabelle */
            --border: #d6ebdd;
            --danger: #c0392b;
            --danger-bg: #fbe6e3;

            --radius: 12px;
            --radius-sm: 8px;
            --shadow: 0 1px 2px rgba(5,97,46,.06), 0 6px 20px rgba(5,97,46,.08);
            --shadow-sm: 0 1px 2px rgba(5,97,46,.08);

            --font-sans: "Manrope", ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            --font-display: "Sora", var(--font-sans);
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: var(--font-sans);
            margin: 0; color: var(--ink); background: var(--bg);
            line-height: 1.55; -webkit-font-smoothing: antialiased;
            overflow-x: clip;
        }
        h1, h2, h3 { font-family: var(--font-display); text-wrap: balance; }

        /* === Header: pillola fluttuante glass (globale) === */
        header {
            position: fixed; top: 1rem; left: 0; right: 0; margin: 0 auto; z-index: 1000;
            width: calc(100% - 2rem); max-width: 1080px;
            display: flex; align-items: center; gap: 2rem;
            border-radius: 999px; border: 1px solid rgba(255,255,255,.6);
            padding: .55rem .7rem .55rem 1.4rem;
            background: rgba(255,255,255,.45);
            backdrop-filter: blur(16px) saturate(1.7); -webkit-backdrop-filter: blur(16px) saturate(1.7);
            box-shadow: 0 10px 34px rgba(20,60,90,.14), inset 0 1px 0 rgba(255,255,255,.85);
            transition: background .3s ease, box-shadow .3s ease, padding .3s ease, max-width .35s cubic-bezier(.16,1,.3,1);
        }
        header.scrolled { max-width: 880px; background: rgba(255,255,255,.62);
            box-shadow: 0 8px 26px rgba(20,60,90,.2), inset 0 1px 0 rgba(255,255,255,.92); }
        header .brand { font-family: var(--font-display); font-size: 1.3rem; font-weight: 700; letter-spacing: -.01em; color: var(--g-700); text-decoration: none; display: flex; align-items: center; gap: .5rem; }
        header .brand .dot { width: 10px; height: 10px; border-radius: 50%; background: var(--neon); box-shadow: 0 0 10px var(--neon); }
        header nav { display: flex; gap: .35rem; margin-left: auto; flex-wrap: wrap; }
        header nav a {
            color: var(--g-700); text-decoration: none; font-weight: 600; font-size: .92rem;
            padding: .45rem .8rem; border-radius: 999px; transition: background .15s, color .15s;
        }
        header nav a:hover { background: rgba(9,90,50,.10); color: var(--g-700); }
        header nav a.active { background: rgba(9,90,50,.14); color: var(--g-700); }
        header nav a.cta { background: rgba(9,179,85,.16); border: 1px solid rgba(9,90,50,.28); color: var(--g-700); }
        header nav a.cta:hover { background: var(--neon); color: var(--g-700); border-color: var(--neon); }
        header .burger { display: none; margin-left: auto; cursor: pointer; font-size: 1.5rem; line-height: 1; color: var(--g-700); padding: .25rem .55rem; border-radius: var(--radius-sm); user-select: none; }
        header .burger:hover { background: rgba(9,90,50,.10); }
        header .burger::before { content: "☰"; }
        header .nav-toggle:checked ~ .burger::before { content: "✕"; }
        header .nav-toggle { display: none; }

        /* === Layout === */
        main { max-width: 1320px; margin: 0 auto; padding: 5rem 1.5rem 0; }
        h1 { color: var(--g-700); margin: 0 0 .25rem; font-size: 1.9rem; letter-spacing: -.02em; }
        h2 { color: var(--g-700); font-size: 1.25rem; margin-top: 2rem; }
        a { color: var(--g-600); }
        a:hover { color: var(--g-500); }
        hr { border: none; border-top: 1px solid var(--border); margin: 2rem 0; }

        /* === Stat cards === */
        .stats { display: flex; gap: 1rem; margin: 1.5rem 0 2rem; flex-wrap: wrap; }
        .card {
            background: rgba(255,255,255,.55); border: 1px solid rgba(255,255,255,.7); border-radius: var(--radius);
            padding: 1.1rem 1.4rem; box-shadow: var(--shadow), inset 0 1px 0 rgba(255,255,255,.6);
            backdrop-filter: blur(10px) saturate(1.4); -webkit-backdrop-filter: blur(10px) saturate(1.4);
            flex: 1; min-width: 150px; position: relative; overflow: hidden;
        }
        .card::before { content: ""; position: absolute; left: 0; top: 0; bottom: 0; width: 4px; background: var(--g-500); }
        .card .big { font-family: var(--font-display); font-size: 1.9rem; font-weight: 700; color: var(--g-600); letter-spacing: -.02em; line-height: 1.1; }
        .card > div:last-child { color: var(--muted); font-size: .85rem; font-weight: 600; text-transform: uppercase; letter-spacing: .03em; }

        /* === Tabelle === */
        table { border-collapse: collapse; width: 100%; background: var(--surface); border-radius: var(--radius); overflow: hidden; box-shadow: var(--shadow); }
        th, td { text-align: left; padding: .8rem 1rem; }
        thead th { background: var(--g-700); color: #fff; font-size: .82rem; text-transform: uppercase; letter-spacing: .04em; font-weight: 700; }
        tbody tr { border-top: 1px solid var(--border); transition: background .12s; }
        tbody tr:hover { background: #effaf2; }
        td a { font-weight: 600; }

        /* === Badge === */
        .badge { display: inline-block; padding: .2rem .6rem; border-radius: 999px; font-size: .78rem; font-weight: 700; white-space: nowrap; }
        .ok { background: #d6ffe8; color: var(--g-700); box-shadow: inset 0 0 0 1px #aef0c6; }
        .ko { background: var(--danger-bg); color: var(--danger); box-shadow: inset 0 0 0 1px #f3c4be; }
        .muted { color: var(--muted); }

        /* === Bottoni === */
        .btn {
            display: inline-block; background: var(--g-600); color: #fff; padding: .6rem 1.2rem;
            border-radius: var(--radius-sm); text-decoration: none; border: none; cursor: pointer;
            font-size: .95rem; font-weight: 700; transition: transform .12s, box-shadow .15s, background .15s;
            box-shadow: var(--shadow-sm);
        }
        .btn:hover { background: var(--g-500); color: #fff; transform: translateY(-1px); box-shadow: 0 4px 14px rgba(9,179,85,.35); }
        .btn:active { transform: translateY(0); }
        .btn.secondary { background: var(--surface); color: var(--g-600); box-shadow: inset 0 0 0 1.5px var(--border); }
        .btn.secondary:hover { background: #effaf2; color: var(--g-600); box-shadow: inset 0 0 0 1.5px var(--g-500); }
        .btn.danger { background: var(--danger); }
        .btn.danger:hover { background: #d9483a; box-shadow: 0 4px 14px rgba(192,57,43,.3); }

        /* === Flash / seal === */
        .flash { background: #d6ffe8; border: 1px solid #aef0c6; color: var(--g-700); padding: .9rem 1.1rem; border-radius: var(--radius-sm); margin-bottom: 1.5rem; font-weight: 600; }
        .seal { border: 1.5px solid var(--g-500); border-radius: var(--radius); padding: 1.1rem 1.5rem; background: #e3f7ea; box-shadow: var(--shadow-sm); }

        /* === Form === */
        form .field { margin-bottom: 1.1rem; }
        label { display: block; font-weight: 600; margin-bottom: .35rem; color: var(--g-700); font-size: .92rem; }
        input[type=text], input[type=number], select {
            width: 100%; padding: .6rem .7rem; border: 1.5px solid var(--border); border-radius: var(--radius-sm);
            font-size: 1rem; font-family: inherit; background: var(--surface); color: var(--ink); transition: border-color .15s, box-shadow .15s;
        }
        input:focus, select:focus { outline: none; border-color: var(--g-500); box-shadow: 0 0 0 3px rgba(13,255,120,.18); }
        .error { color: var(--danger); font-size: .85rem; margin-top: .3rem; font-weight: 600; }
        .grid2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        @media (max-width: 760px) {
            .grid2 { grid-template-columns: 1fr; }
            header { width: calc(100% - 1.4rem); border-radius: 1.6rem; padding: .7rem .9rem; flex-wrap: wrap; column-gap: .8rem; row-gap: 0; }
            header.scrolled { max-width: 1080px; }
            header .burger { display: block; }
            header nav {
                display: flex; flex-direction: column; width: 100%; margin-left: 0; order: 3; gap: .25rem;
                max-height: 0; overflow: hidden; opacity: 0;
                transition: max-height .32s ease, opacity .25s ease, padding-top .32s ease;
            }
            header .nav-toggle:checked ~ nav { max-height: 380px; opacity: 1; padding-top: .4rem; }
            header nav a { width: 100%; padding: .65rem .9rem; }
            header nav a.cta { text-align: center; }
        }
        @media (prefers-reduced-motion: reduce) { header nav { transition: none; } }

        /* === Footer === */
        .site-footer { background: linear-gradient(180deg, #0a5a2e 0%, #063a1f 100%); color: rgba(255,255,255,.82);
            margin: 5rem 1rem 1rem; border-radius: 28px; overflow: hidden;
            border: 1px solid rgba(13,255,120,.28); box-shadow: 0 20px 50px rgba(6,58,31,.22); }
        .footer-inner { max-width: 1200px; margin: 0 auto; padding: 4.5rem 2rem 3.5rem; }
        .footer-brand { margin-bottom: 3rem; padding-bottom: 2.4rem; border-bottom: 1px solid rgba(255,255,255,.1); }
        .footer-logo { display: block; width: 100%; text-decoration: none; }
        .footer-logo svg { display: block; width: 100%; height: auto; }
        .footer-logo text { font-family: var(--font-display); font-weight: 700; font-size: 150px; letter-spacing: -3px; fill: #fff; }
        .footer-brand p { color: rgba(255,255,255,.55); max-width: 46ch; margin: 1.4rem 0 0; font-size: .98rem; line-height: 1.6; }
        .footer-cols { display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; }
        .footer-cols h4 { color: rgba(255,255,255,.5); font-size: .72rem; text-transform: uppercase; letter-spacing: .1em; margin: 0 0 1.1rem; font-weight: 700; }
        .footer-cols a, .footer-cols span { display: block; color: rgba(255,255,255,.78); text-decoration: none; font-size: .95rem; padding: .35rem 0; transition: color .15s ease, transform .15s ease; }
        .footer-cols a:hover { color: var(--neon); transform: translateX(3px); }
        .footer-bottom-wrap { border-top: 1px solid rgba(255,255,255,.1); }
        .footer-bottom { max-width: 1200px; margin: 0 auto; padding: 1.5rem 1.5rem; display: flex; justify-content: space-between; flex-wrap: wrap; gap: .5rem; font-size: .85rem; color: rgba(255,255,255,.5); }
        @media (max-width: 760px) {
            .site-footer { margin: 3rem .6rem .6rem; border-radius: 20px; }
            .footer-inner { padding: 3rem 1.4rem 2.4rem; }
            .footer-brand { margin-bottom: 2.4rem; padding-bottom: 1.8rem; }
            .footer-brand .brand { font-size: 1.7rem; }
            .footer-cols { grid-template-columns: repeat(2, 1fr); gap: 1.5rem; }
        }
    </style>
    @stack('head')
</head>
<body>
    <header>
        <a href="{{ route('home') }}" class="brand"><span class="dot"></span>EloquEnt</a>
        <input type="checkbox" id="nav-toggle" class="nav-toggle">
        <label for="nav-toggle" class="burger" aria-label="Apri menu"></label>
        <nav>
            <a href="{{ route('nodes.index') }}" class="{{ request()->routeIs('nodes.index') || request()->routeIs('nodes.show') || request()->routeIs('nodes.edit') ? 'active' : '' }}">Nodi</a>
            <a href="{{ route('schedule.when') }}" class="{{ request()->routeIs('schedule.*') ? 'active' : '' }}">Quando eseguire</a>
            <a href="{{ route('compliance') }}" class="{{ request()->routeIs('compliance') ? 'active' : '' }}">Conformità UE</a>
            <a href="{{ route('nodes.create') }}" class="cta {{ request()->routeIs('nodes.create') ? 'active' : '' }}">+ Nuovo nodo</a>
        </nav>
    </header>

    <main>
        @if (session('status'))
            <div class="flash">{{ session('status') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="footer-inner">
            <div class="footer-brand">
                <a href="{{ route('home') }}" class="footer-logo" aria-label="EloquEnt — home">
                    <svg viewBox="0 0 1000 150" preserveAspectRatio="xMidYMid meet" aria-hidden="true" focusable="false">
                        <text x="0" y="118" textLength="1000" lengthAdjust="spacingAndGlyphs">EloquEnt</text>
                    </svg>
                </a>
                <p>Green Computing per l'Europa. Misura, riduci e certifica l'impronta digitale della tua infrastruttura.</p>
            </div>
            <nav class="footer-cols">
                <div>
                    <h4>Prodotto</h4>
                    <a href="{{ route('nodes.index') }}">Nodi</a>
                    <a href="{{ route('schedule.when') }}">Quando eseguire</a>
                    <a href="{{ route('compliance') }}">Conformità UE</a>
                </div>
                <div>
                    <h4>Risorse</h4>
                    <a href="{{ route('home') }}#come-funziona">Come funziona</a>
                    <a href="{{ route('nodes.create') }}">Nuovo nodo</a>
                </div>
                <div>
                    <h4>Conformità</h4>
                    <a href="{{ route('compliance') }}">Data residency UE</a>
                    <span>GDPR ready</span>
                </div>
            </nav>
        </div>
        <div class="footer-bottom-wrap">
            <div class="footer-bottom">
                <span>© {{ date('Y') }} EloquEnt</span>
                <span>Dati esclusivamente nell'Unione Europea 🇪🇺</span>
            </div>
        </div>
    </footer>

    <script>
        // header pillola: si stringe allo scroll (globale)
        (function () {
            var h = document.querySelector('header');
            if (!h) return;
            var upd = function () { h.classList.toggle('scrolled', window.scrollY > 40); };
            upd();
            window.addEventListener('scroll', upd, { passive: true });
        })();
    </script>
    @stack('scripts')
</body>
</html>
