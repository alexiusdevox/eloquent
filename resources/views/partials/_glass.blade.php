{{-- Pezzi del design-system liquid-glass condivisi tra le pagine nodi. --}}
<style>
    /* === Header dashboard: pannello liquid-glass con KPI integrati === */
    .dash { position: relative; overflow: hidden; border-radius: var(--radius);
        display: grid; grid-template-columns: 1fr auto; gap: 2rem; align-items: center;
        padding: 1.9rem 2.1rem; margin-bottom: 2.5rem;
        background:
            radial-gradient(120% 140% at 100% 0%, rgba(13,255,120,.16), transparent 55%),
            linear-gradient(135deg, rgba(255,255,255,.55), rgba(255,255,255,.2));
        backdrop-filter: blur(18px) saturate(1.8); -webkit-backdrop-filter: blur(18px) saturate(1.8);
        border: 1px solid rgba(255,255,255,.6);
        box-shadow: inset 0 1px 0 rgba(255,255,255,.95), inset 0 0 0 1px rgba(255,255,255,.22), 0 14px 36px rgba(20,60,90,.16); }
    .dash::after { content: ""; position: absolute; inset: 0; border-radius: inherit; z-index: 0; pointer-events: none;
        background: linear-gradient(135deg, rgba(255,255,255,.5) 0%, rgba(255,255,255,0) 40%); }
    .dash > * { position: relative; z-index: 1; }
    .dash h1 { margin: 0; font-size: clamp(1.7rem, 3.4vw, 2.3rem); letter-spacing: -.022em; line-height: 1.08; }
    .dash .sub { display: inline-flex; align-items: center; gap: .5rem; color: var(--muted);
        margin-top: .5rem; font-size: .98rem; }
    .dash .pulse { width: 8px; height: 8px; border-radius: 50%; background: var(--neon);
        box-shadow: 0 0 0 0 rgba(13,255,120,.6); animation: pulse 2.2s ease-out infinite; }
    @keyframes pulse { 70% { box-shadow: 0 0 0 8px rgba(13,255,120,0); } 100% { box-shadow: 0 0 0 0 rgba(13,255,120,0); } }
    @media (prefers-reduced-motion: reduce) { .dash .pulse { animation: none; } }
    .dash-kpis { display: flex; }
    .dash-kpis > div { padding: 0 1.7rem; text-align: center; border-left: 1px solid rgba(18,48,71,.12); }
    .dash-kpis > div:first-child { border-left: none; }
    .dash-kpis .n { font-family: var(--font-display); font-weight: 700; font-size: 1.9rem;
        color: var(--g-600); letter-spacing: -.02em; line-height: 1; font-variant-numeric: tabular-nums; }
    .dash-kpis .t { color: var(--muted); font-size: .76rem; font-weight: 600; text-transform: uppercase;
        letter-spacing: .04em; margin-top: .45rem; }
    @media (max-width: 760px) {
        .dash { grid-template-columns: 1fr; gap: 1.4rem; }
        .dash-kpis { justify-content: space-between; }
        .dash-kpis > div { padding: 0 .6rem; }
    }

    /* === Card liquid-glass (come .visual / .feature della home) === */
    .glass { position: relative; overflow: hidden; border-radius: var(--radius); padding: 1.4rem;
        background: linear-gradient(135deg, rgba(255,255,255,.5), rgba(255,255,255,.18));
        backdrop-filter: blur(16px) saturate(1.8); -webkit-backdrop-filter: blur(16px) saturate(1.8);
        border: 1px solid rgba(255,255,255,.6);
        box-shadow: inset 0 1px 0 rgba(255,255,255,.95), inset 0 0 0 1px rgba(255,255,255,.2), 0 12px 30px rgba(20,60,90,.16); }
    .glass::after { content: ""; position: absolute; inset: 0; border-radius: inherit; z-index: 0; pointer-events: none;
        background: linear-gradient(135deg, rgba(255,255,255,.55) 0%, rgba(255,255,255,0) 42%); }
    .glass > * { position: relative; z-index: 1; }
    .glass-head { display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 1rem; }
    .glass-head h2 { margin: 0; font-size: 1.15rem; color: var(--g-700); }
    .glass-head .unit { font-size: .72rem; text-transform: uppercase; letter-spacing: .1em; color: #5a7488; }

    /* la tabella vive dentro il vetro: sfondo trasparente, niente doppia ombra */
    .glass table { background: transparent; box-shadow: none; border-radius: 0; }
    .glass thead th { background: rgba(5,97,46,.08); color: var(--g-700); }
    .glass tbody tr:hover { background: rgba(255,255,255,.45); }

    /* pallino intensità (eco della heatmap), bandiera, stato */
    .co2-dot { display: inline-block; width: 9px; height: 9px; border-radius: 50%; margin-right: .5rem;
        vertical-align: middle; box-shadow: 0 0 0 1px rgba(255,255,255,.7), 0 1px 2px rgba(20,60,90,.25); }
    .flag { font-size: 1.05rem; vertical-align: -1px; }
    .status { display: inline-flex; align-items: center; gap: .42rem; font-size: .8rem; font-weight: 600;
        color: var(--muted); padding: .22rem .6rem .22rem .5rem; border-radius: 999px;
        background: linear-gradient(135deg, rgba(255,255,255,.55), rgba(255,255,255,.2));
        backdrop-filter: blur(10px) saturate(1.6); -webkit-backdrop-filter: blur(10px) saturate(1.6);
        border: 1px solid rgba(255,255,255,.65);
        box-shadow: inset 0 1px 0 rgba(255,255,255,.9), 0 2px 8px rgba(20,60,90,.1); }
    .status .d { width: 8px; height: 8px; border-radius: 50%; }
    .status.on { color: var(--g-700); }
    .status.on .d { background: #22c55e; box-shadow: 0 0 7px rgba(34,197,94,.7); }
    .status.off .d { background: #cbd5e1; }

    /* === Controlli form dentro il vetro: translucidi, focus neon === */
    .glass input[type=text], .glass input[type=number], .glass select {
        background: rgba(255,255,255,.6);
        border: 1px solid rgba(255,255,255,.75);
        box-shadow: inset 0 1px 2px rgba(20,60,90,.06), inset 0 1px 0 rgba(255,255,255,.85);
        transition: background .15s, border-color .15s, box-shadow .15s; }
    .glass input::placeholder { color: #8aa499; }
    .glass input[type=text]:focus, .glass input[type=number]:focus, .glass select:focus {
        background: rgba(255,255,255,.92); border-color: var(--g-500);
        box-shadow: 0 0 0 3px rgba(13,255,120,.2); }
    .glass select { appearance: none; -webkit-appearance: none; padding-right: 2.1rem;
        background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%23078A42' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'><polyline points='6 9 12 15 18 9'/></svg>");
        background-repeat: no-repeat; background-position: right .75rem center; }

    /* toggle on/off al posto della checkbox grezza */
    .toggle { display: inline-flex; align-items: center; gap: .6rem; cursor: pointer;
        font-weight: 600; color: var(--g-700); user-select: none; }
    .toggle input { position: absolute; opacity: 0; width: 0; height: 0; }
    .toggle .track { width: 42px; height: 24px; border-radius: 999px; position: relative; flex: none;
        background: rgba(20,60,90,.18); box-shadow: inset 0 1px 3px rgba(20,60,90,.2);
        transition: background .2s; }
    .toggle .track::after { content: ""; position: absolute; top: 3px; left: 3px; width: 18px; height: 18px;
        border-radius: 50%; background: #fff; box-shadow: 0 1px 3px rgba(0,0,0,.3); transition: transform .2s; }
    .toggle input:checked + .track { background: linear-gradient(135deg, var(--g-500), var(--neon));
        box-shadow: inset 0 1px 2px rgba(0,0,0,.12), 0 0 10px rgba(13,255,120,.55); }
    .toggle input:checked + .track::after { transform: translateX(18px); }
    .toggle input:focus-visible + .track { box-shadow: inset 0 1px 3px rgba(20,60,90,.2), 0 0 0 3px rgba(13,255,120,.35); }

    /* === Bottoni liquid-glass: stesso recipe della hero === */
    .glass .btn {
        display: inline-flex; align-items: center; justify-content: center; vertical-align: middle;
        text-decoration: none; line-height: 1;
        position: relative; overflow: hidden; border-radius: 999px; isolation: isolate; border: none;
        background: rgba(255,255,255,.08);
        backdrop-filter: blur(6px) saturate(1.5) brightness(1.08);
        -webkit-backdrop-filter: blur(6px) saturate(1.5) brightness(1.08);
        box-shadow: inset 0 0 0 1px rgba(255,255,255,.35),
                    inset 0 2px 3px rgba(255,255,255,.85),
                    inset 0 -3px 6px rgba(255,255,255,.25),
                    inset 2px 0 6px rgba(255,255,255,.18),
                    inset -2px 0 6px rgba(255,255,255,.18),
                    0 4px 16px rgba(20,60,40,.18);
        color: var(--g-700); text-shadow: 0 1px 1px rgba(255,255,255,.5); font-weight: 600;
        transition: transform .35s cubic-bezier(.2,.9,.3,1.2), box-shadow .35s ease, background .35s ease; }
    .glass .btn::before { content: ""; position: absolute; inset: 0; border-radius: inherit; z-index: 1; pointer-events: none;
        background:
            radial-gradient(120% 60% at 30% 0%, rgba(255,255,255,.7), transparent 60%),
            radial-gradient(80% 50% at 80% 110%, rgba(255,255,255,.3), transparent 60%);
        transition: opacity .35s ease, transform .35s ease; }
    .glass .btn:not(.secondary):not(.danger) { background: rgba(13,255,120,.14); }
    /* secondary = vetro base (identico a "Come funziona" della hero) */
    .glass .btn.danger { background: rgba(192,57,43,.16); color: var(--danger); text-shadow: 0 1px 1px rgba(255,255,255,.4); }
    .glass .btn:hover { transform: translateY(-2px) scale(1.015); background: rgba(255,255,255,.14);
        box-shadow: inset 0 0 0 1px rgba(255,255,255,.5),
                    inset 0 2px 4px rgba(255,255,255,1),
                    inset 0 -3px 8px rgba(255,255,255,.35),
                    inset 2px 0 6px rgba(255,255,255,.18),
                    inset -2px 0 6px rgba(255,255,255,.18),
                    0 10px 28px rgba(20,60,40,.26); }
    .glass .btn:hover::before { transform: translateY(-6%) scale(1.05); }
    .glass .btn:not(.secondary):not(.danger):hover { background: rgba(13,255,120,.2); }
    .glass .btn.danger:hover { background: rgba(192,57,43,.24); }
    .glass .btn + .btn { margin-left: .6rem; }
    @media (prefers-reduced-motion: reduce) { .glass .btn { transition: none; } }
</style>
