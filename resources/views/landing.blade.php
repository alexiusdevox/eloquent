@extends('layouts.app')

@section('title', 'EloquEnt — Green Computing per l\'Europa')

@push('head')
<style>
    /* su questa pagina lo sfondo è il cielo della hero, continuo fino al footer */
    body { background: #d8eefb; }

    /* Header: barra fluttuante a pillola, centrata (glass) */
    header {
        position: fixed; top: 1rem; left: 0; right: 0; margin: 0 auto;
        width: calc(100% - 2rem); max-width: 1080px;
        border-radius: 999px; border: 1px solid rgba(255,255,255,.6);
        padding: .55rem .7rem .55rem 1.4rem;
        background: rgba(255,255,255,.45);
        backdrop-filter: blur(16px) saturate(1.7); -webkit-backdrop-filter: blur(16px) saturate(1.7);
        box-shadow: 0 10px 34px rgba(20,60,90,.14), inset 0 1px 0 rgba(255,255,255,.85);
        transition: background .3s ease, box-shadow .3s ease, padding .3s ease, max-width .35s cubic-bezier(.16,1,.3,1);
    }
    header .brand { color: var(--g-700); }
    header nav a { color: var(--g-700); transition: background .15s, color .15s; }
    header nav a:hover { background: rgba(9,90,50,.10); color: var(--g-700); }
    header nav a.active { background: rgba(9,90,50,.14); color: var(--g-700); }
    header nav a.cta { background: rgba(9,179,85,.16); border: 1px solid rgba(9,90,50,.28); color: var(--g-700); box-shadow: none; }
    header nav a.cta:hover { background: var(--neon); color: var(--g-700); border-color: var(--neon); }
    header .burger { color: var(--g-700); }
    /* allo scroll: la pillola si stringe e si fa più presente */
    header.scrolled { max-width: 880px; background: rgba(255,255,255,.62);
        box-shadow: 0 8px 26px rgba(20,60,90,.2), inset 0 1px 0 rgba(255,255,255,.92); }

    .hero {
        position: relative;
        min-height: 100vh; /* header ora è fixed/overlay → hero a tutto schermo */
        display: flex; align-items: center;
        background: #d8eefb; /* cielo azzurrino */
        width: 100vw; margin: -2.2rem 0 0 calc(50% - 50vw); /* annulla il margin-top di main */
    }
    .hero-grid { display: grid; grid-template-columns: 1.05fr .95fr; gap: 3.5rem; align-items: center; width: 100%; max-width: 1320px; margin: 0 auto; padding: 0 1.5rem; }
    .hero-inner { max-width: 620px; }

    /* Sole: disco giallo opaco con percentuale al centro */
    .hero-visual { display: flex; flex-direction: column; align-items: center; gap: 1.1rem; }
    .globe3d {
        width: min(360px, 72vw); aspect-ratio: 1; border-radius: 50%;
        background: #ffd21a;
        box-shadow: inset 0 0 50px rgba(255,255,220,.55),
                    0 0 90px 22px rgba(255,205,40,.75),   /* alone acceso */
                    0 0 40px 6px rgba(255,230,120,.6);
        display: flex; align-items: center; justify-content: center;
    }
    .sun-stat { display: flex; flex-direction: column; align-items: center; line-height: 1;
        color: #7a4d00; text-align: center; font-weight: 600;
        font-size: 1.05rem; text-transform: uppercase; letter-spacing: .12em; }
    .sun-stat strong { font-size: 3.4rem; font-weight: 600; letter-spacing: -.02em; }
    /* === Terra + erba radicata === */
    .ground { position: relative; background: #5e3f26; width: 100vw; margin-left: calc(50% - 50vw); padding: 2.8rem 0 0; }
    .ground .grass { position: absolute; left: 0; bottom: 100%; width: 100%; height: clamp(140px, 14vw, 205px); margin-bottom: calc(clamp(140px, 14vw, 205px) * -0.122); pointer-events: none; display: block; }

    /* Rack server stile datacenter — flat (CSS puro) */
    .racks { display: flex; justify-content: center; align-items: flex-end; gap: 1.4rem; flex-wrap: wrap;
        max-width: 1100px; margin: 0 auto 2rem; padding: 0 1.5rem; }
    .rack { width: 132px; background: #222d36; border-radius: 4px; padding: 8px;
        display: flex; flex-direction: column; gap: 5px; }
    .rack .u { height: 16px; border-radius: 2px; display: flex; align-items: center; gap: 4px; padding: 0 6px;
        background: #36454f; }
    .rack .led { width: 5px; height: 5px; border-radius: 50%; background: #2bd576; }
    .rack .led.amber { background: #f4b740; }
    .rack .led.blink { animation: led-blink 1.6s steps(1) infinite; }
    .rack .vents { margin-left: auto; width: 38px; height: 7px; border-radius: 2px;
        background: repeating-linear-gradient(90deg, #1c252b 0 2px, #36454f 2px 4px); }
    @keyframes led-blink { 50% { opacity: .2; } }
    @media (prefers-reduced-motion: reduce) { .rack .led.blink { animation: none; } }
    /* rack che fluttuano nello spazio: inclinati, sparsi in altezza, bob lento */
    .problem-dark .racks { margin-top: 3.5rem; margin-bottom: 0; align-items: center; gap: 2.2rem; }
    .problem-dark .rack { transform: rotate(var(--tilt, 0deg)) translateY(var(--fy, 0px));
        animation: rack-float 7s ease-in-out infinite; }
    @keyframes rack-float {
        0%, 100% { transform: rotate(var(--tilt, 0deg)) translateY(var(--fy, 0px)); }
        50%      { transform: rotate(calc(var(--tilt, 0deg) * .5)) translateY(calc(var(--fy, 0px) - 16px)); }
    }
    @media (prefers-reduced-motion: reduce) { .problem-dark .rack { animation: none; } }

    .logos-marquee { overflow: hidden; }
    .logos-marquee + .logos-marquee { margin-top: 1.4rem; }
    .logos-track { display: flex; align-items: center; gap: 2.6rem; width: max-content; animation: marquee 24s linear infinite; }
    .logos-track.rev { animation-direction: reverse; }   /* scorre nel verso opposto */
    .logos-marquee:hover .logos-track { animation-play-state: paused; }
    .logo-img { height: 26px; width: auto; opacity: .8; transition: opacity .15s; }
    .logo-img:hover { opacity: 1; }
    @keyframes marquee { to { transform: translateX(-50%); } }
    @media (prefers-reduced-motion: reduce) { .logos-track { animation: none; } }
    .eyebrow { display: inline-block; background: #e3f7ea; color: var(--g-700); font-weight: 700;
        font-size: .82rem; padding: .35rem .8rem; border-radius: 999px; box-shadow: inset 0 0 0 1px #aef0c6; }
    .hero h1 { font-size: 3.3rem; font-weight: 700; line-height: 1.08; letter-spacing: -.02em; margin: .5rem 0 .9rem; }
    .hero h1 .hl { color: var(--g-600); box-shadow: 0 .12em 0 var(--neon); }
    .hero .lead { font-size: 1.18rem; color: var(--muted); margin-bottom: 1.8rem; }
    .hero-actions { display: flex; gap: .8rem; flex-wrap: wrap; }
    /* Bottoni hero (e CTA finale): liquid glass */
    .hero-actions .btn, .cta-band .btn {
        position: relative; overflow: hidden; border-radius: 999px; isolation: isolate;
        background: rgba(255,255,255,.08);
        backdrop-filter: blur(6px) saturate(1.5) brightness(1.08);
        -webkit-backdrop-filter: blur(6px) saturate(1.5) brightness(1.08);
        border: none;
        box-shadow: inset 0 0 0 1px rgba(255,255,255,.35),
                    inset 0 2px 3px rgba(255,255,255,.85),
                    inset 0 -3px 6px rgba(255,255,255,.25),
                    inset 2px 0 6px rgba(255,255,255,.18),
                    inset -2px 0 6px rgba(255,255,255,.18),
                    0 4px 16px rgba(20,60,40,.18);
        color: var(--g-700); text-shadow: 0 1px 1px rgba(255,255,255,.5); font-weight: 600;
        transition: transform .35s cubic-bezier(.2,.9,.3,1.2), box-shadow .35s ease, background .35s ease;
    }
    .hero-actions .btn::before, .cta-band .btn::before {
        content: ""; position: absolute; inset: 0; border-radius: inherit; z-index: 1; pointer-events: none;
        background:
            radial-gradient(120% 60% at 30% 0%, rgba(255,255,255,.7), transparent 60%),
            radial-gradient(80% 50% at 80% 110%, rgba(255,255,255,.3), transparent 60%);
        transition: opacity .35s ease, transform .35s ease;
    }
    .hero-actions .btn:not(.secondary), .cta-band .btn { background: rgba(13,255,120,.14); }
    .hero-actions .btn:hover, .cta-band .btn:hover {
        transform: translateY(-2px) scale(1.015);
        background: rgba(255,255,255,.14);
        box-shadow: inset 0 0 0 1px rgba(255,255,255,.5),
                    inset 0 2px 4px rgba(255,255,255,1),
                    inset 0 -3px 8px rgba(255,255,255,.35),
                    inset 2px 0 6px rgba(255,255,255,.18),
                    inset -2px 0 6px rgba(255,255,255,.18),
                    0 10px 28px rgba(20,60,40,.26);
    }
    .hero-actions .btn:hover::before, .cta-band .btn:hover::before { transform: translateY(-6%) scale(1.05); }
    .hero-actions .btn:not(.secondary):hover, .cta-band .btn:hover { background: rgba(13,255,120,.2); }
    @media (prefers-reduced-motion: reduce) { .hero-actions .btn, .cta-band .btn { transition: none; } }

    section { scroll-margin-top: 80px; }
    .section-title { text-align: center; max-width: 720px; margin: 0 auto; }
    .section-title h2 { font-size: clamp(2.2rem, 4.6vw, 3.3rem); font-weight: 600; letter-spacing: -.022em; line-height: 1.05; }
    .section-title p { color: var(--muted); font-size: 1.18rem; margin-top: 1.1rem; }

    .band { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius);
        padding: 3.8rem 3rem; margin: 7rem 0; box-shadow: var(--shadow-sm); }

    .stat-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; text-align: center; }
    .stat-row .n { font-family: var(--font-display); font-size: 2.8rem; font-weight: 700; color: var(--g-600); letter-spacing: -.02em; line-height: 1; }
    .stat-row .t { color: var(--muted); margin-top: .5rem; font-size: .95rem; max-width: 22ch; margin-inline: auto; }
    /* impatto: numeri giganti in card di vetro */
    .stat-row.impact { gap: 1.5rem; }
    .stat-row.impact > div { display: flex; flex-direction: column; justify-content: center;
        padding: 2.8rem 1.6rem; border-radius: var(--radius);
        background: linear-gradient(135deg, rgba(255,255,255,.5), rgba(255,255,255,.18));
        backdrop-filter: blur(16px) saturate(1.8); -webkit-backdrop-filter: blur(16px) saturate(1.8);
        border: 1px solid rgba(255,255,255,.6);
        box-shadow: inset 0 1px 0 rgba(255,255,255,.9), 0 12px 30px rgba(20,60,90,.14); }
    .stat-row.impact .n { font-size: clamp(2.8rem, 6.5vw, 4.4rem); font-weight: 600; letter-spacing: -.022em; }
    .stat-row.impact .t { font-size: 1.02rem; margin-top: .8rem; max-width: none; }

    /* Divisori tra i dati nella band "costo nascosto" */
    .band .stat-row { gap: 0; }
    .band .stat-row > div { padding: .2rem 2rem; border-left: 1px solid var(--border); }
    .band .stat-row > div:first-child { border-left: none; }

    /* === Sezione "costo nascosto": nera, full-bleed, numeri luminosi === */
    .problem-dark { position: relative; width: 100vw; margin: 0 0 0 calc(50% - 50vw); padding: 11rem 0 8rem;
        background:
            radial-gradient(2px 2px at 12% 18%, rgba(255,255,255,.55), transparent 60%),
            radial-gradient(1.5px 1.5px at 26% 62%, rgba(200,224,255,.45), transparent 60%),
            radial-gradient(1px 1px at 40% 28%, rgba(255,255,255,.4), transparent 60%),
            radial-gradient(2px 2px at 55% 75%, rgba(255,255,255,.5), transparent 60%),
            radial-gradient(1.5px 1.5px at 68% 38%, rgba(200,224,255,.4), transparent 60%),
            radial-gradient(1px 1px at 80% 66%, rgba(255,255,255,.45), transparent 60%),
            radial-gradient(2px 2px at 90% 22%, rgba(255,255,255,.5), transparent 60%),
            radial-gradient(1px 1px at 33% 86%, rgba(255,255,255,.35), transparent 60%),
            radial-gradient(1.5px 1.5px at 60% 14%, rgba(255,255,255,.4), transparent 60%),
            radial-gradient(1px 1px at 8% 72%, rgba(200,224,255,.4), transparent 60%),
            radial-gradient(1px 1px at 73% 90%, rgba(255,255,255,.4), transparent 60%),
            #080b0d; }
    .problem-inner { max-width: 1240px; margin: 0 auto; padding: 0 1.5rem; }
    .mine-ceiling { position: absolute; top: 0; left: 0; width: 100%; line-height: 0; pointer-events: none; }
    .mine-ceiling svg { display: block; width: 100%; height: 115px; }
    .problem-dark .section-title h2 { color: #f1f6fb; font-size: 2.5rem; font-weight: 600; letter-spacing: -.022em; line-height: 1.1; }
    .problem-dark .section-title p { color: #9aa7b3; }
    .problem-dark .stat-row { gap: 0; }
    .problem-dark .stat-row > div { padding: .2rem 2rem; border-left: 1px solid rgba(255,255,255,.09); }
    .problem-dark .stat-row > div:first-child { border-left: none; }
    .problem-dark .stat-row .t { color: #93a1ad; }
    .problem-dark .stat-row .t .muted { color: #6f7d88; }
    .problem-dark .stat-row .n {
        position: relative; z-index: 0; color: #eef5ff; font-size: 3.6rem;
        text-shadow: 0 0 8px rgba(200,224,255,.9), 0 0 22px rgba(140,190,255,.7), 0 0 46px rgba(110,170,255,.45);
    }
    .problem-dark .eyebrow-dark { display: inline-block; font-size: .78rem; font-weight: 700;
        letter-spacing: .18em; text-transform: uppercase; color: #8fb8ff; margin-bottom: 1rem;
        text-shadow: 0 0 14px rgba(110,170,255,.6); }
    .problem-dark .stat-row .n::before {
        content: ""; position: absolute; left: 50%; top: 48%; width: 110px; height: 110px;
        transform: translate(-50%,-50%); border-radius: 50%;
        background: rgba(150,196,255,.22); filter: blur(26px); z-index: -1; pointer-events: none;
    }

    /* === "Costo nascosto" in stile Apple: un numero gigante, tanto respiro === */
    .problem-dark .problem-inner { text-align: center; }
    .problem-dark .kicker { font-size: .85rem; text-transform: uppercase; letter-spacing: .22em;
        color: #7f93a8; margin: 0 0 3rem; }
    .problem-dark .hero-stat { position: relative; }
    .problem-dark .hero-stat .n { display: block; font-family: var(--font-display); font-weight: 600;
        font-size: clamp(5rem, 17vw, 13rem); line-height: .92; letter-spacing: -.045em; color: #eef5ff;
        text-shadow: 0 0 34px rgba(140,190,255,.55), 0 0 80px rgba(110,170,255,.35); }
    .problem-dark .hero-stat .cap { font-size: clamp(1.1rem, 2.4vw, 1.65rem); color: #aeb9c6;
        margin: 1.6rem auto 0; max-width: 26ch; line-height: 1.4; }
    .problem-dark .stat-mini { display: flex; justify-content: center; gap: 5rem; flex-wrap: wrap; margin-top: 7rem; }
    .problem-dark .stat-mini > div { display: flex; flex-direction: column; gap: .5rem; max-width: 20ch; }
    .problem-dark .stat-mini .n { font-family: var(--font-display); font-size: 2.4rem; font-weight: 700; color: #d3e2f6; letter-spacing: -.02em; }
    .problem-dark .stat-mini .t { font-size: .95rem; color: #8295a6; line-height: 1.4; }

    .features { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.2rem; margin: 1.5rem 0; }
    .feature { display: block; text-decoration: none; color: inherit; background: var(--surface);
        border: 1px solid var(--border); border-radius: var(--radius); padding: 1.6rem;
        box-shadow: var(--shadow-sm); transition: transform .15s, box-shadow .15s, border-color .15s; }
    .feature:hover { transform: translateY(-3px); box-shadow: var(--shadow); border-color: var(--g-500); color: inherit; }
    .feature .ico { width: 40px; height: 40px; display: block; }
    .feature h3 { color: var(--g-700); margin: .6rem 0 .4rem; font-size: 1.15rem; }
    .feature p { color: var(--muted); margin: 0; font-size: .95rem; }
    .feature .more { display: inline-block; margin-top: .8rem; color: var(--g-600); font-weight: 700; font-size: .9rem; }

    /* Sezione "Tre leve": alba dopo la notte = la soluzione */
    .solution { position: relative; width: 100vw; margin-left: calc(50% - 50vw);
        /* vista dallo spazio: nero profondo → atmosfera luminosa → cielo (come la hero) */
        background: linear-gradient(180deg,
            #080b0d 0px,        /* spazio (continua la sezione buia) */
            #0a1322 36px,
            #103456 74px,       /* alta atmosfera */
            #2d6fa3 104px,
            #6db4dd 128px,
            #bfe6f8 146px,      /* airglow */
            #d8eefb 162px);     /* cielo (resta fino in fondo) */
        padding: 10rem 0 7rem; }
    .solution-inner { max-width: 1240px; margin: 0 auto; padding: 0 1.5rem; }
    .solution .features { gap: 1.8rem; margin: 3.5rem 0 0; }
    .solution .feature { padding: 2.3rem 2rem; }
    .solution .feature .ico { width: 46px; height: 46px; }
    .solution .feature h3 { font-size: 1.35rem; margin-top: 1rem; }
    .solution .feature p { font-size: 1rem; line-height: 1.5; }
    /* card liquid glass sul cielo */
    .solution .feature { position: relative; overflow: hidden;
        background: linear-gradient(135deg, rgba(255,255,255,.5), rgba(255,255,255,.16));
        backdrop-filter: blur(16px) saturate(1.8); -webkit-backdrop-filter: blur(16px) saturate(1.8);
        border: 1px solid rgba(255,255,255,.6);
        box-shadow: inset 0 1px 0 rgba(255,255,255,.95),
                    inset 0 0 0 1px rgba(255,255,255,.22),
                    inset 0 -14px 26px rgba(255,255,255,.18),
                    0 12px 30px rgba(20,60,90,.18); }
    /* riflesso lucido diagonale */
    .solution .feature::after { content: ""; position: absolute; inset: 0; border-radius: inherit; z-index: 0; pointer-events: none;
        background: linear-gradient(135deg, rgba(255,255,255,.6) 0%, rgba(255,255,255,0) 42%); }
    /* luce che attraversa il vetro all'hover */
    .solution .feature::before { content: ""; position: absolute; top: 0; left: -120%; width: 55%; height: 100%; z-index: 0; pointer-events: none;
        background: linear-gradient(100deg, transparent, rgba(255,255,255,.65), transparent);
        transform: skewX(-18deg); transition: left .7s cubic-bezier(.16,1,.3,1); }
    .solution .feature:hover::before { left: 135%; }
    .solution .feature > * { position: relative; z-index: 1; }
    .solution .feature:hover { transform: translateY(-3px);
        background: linear-gradient(135deg, rgba(255,255,255,.62), rgba(255,255,255,.24));
        border-color: rgba(255,255,255,.85);
        box-shadow: inset 0 1px 0 rgba(255,255,255,1),
                    inset 0 0 0 1px rgba(255,255,255,.3),
                    inset 0 -14px 28px rgba(255,255,255,.22),
                    0 18px 40px rgba(20,60,90,.24); }

    .split { display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center; margin: 7rem 0; }
    .split.flip .visual { order: -1; }
    .split h3 { font-size: clamp(1.6rem, 3.4vw, 2.4rem); color: var(--g-700); margin: .5rem 0 .8rem; line-height: 1.1; letter-spacing: -.02em; }
    .split p { color: var(--muted); font-size: 1.1rem; line-height: 1.55; }
    .split .tag { font-size: .8rem; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: var(--g-500); }
    .split ul { color: var(--muted); padding-left: 1.1rem; }
    .split li { margin: .3rem 0; }
    /* card dati: liquid glass come le feature */
    .visual { position: relative; overflow: hidden; border-radius: var(--radius); padding: 1.6rem;
        background: linear-gradient(135deg, rgba(255,255,255,.5), rgba(255,255,255,.18));
        backdrop-filter: blur(16px) saturate(1.8); -webkit-backdrop-filter: blur(16px) saturate(1.8);
        border: 1px solid rgba(255,255,255,.6);
        box-shadow: inset 0 1px 0 rgba(255,255,255,.95), inset 0 0 0 1px rgba(255,255,255,.2), 0 12px 30px rgba(20,60,90,.16); }
    .visual::after { content: ""; position: absolute; inset: 0; border-radius: inherit; z-index: 0; pointer-events: none;
        background: linear-gradient(135deg, rgba(255,255,255,.55) 0%, rgba(255,255,255,0) 42%); }
    .visual > * { position: relative; z-index: 1; }
    .visual .vhead { display: flex; justify-content: space-between; align-items: baseline; margin-bottom: .7rem; padding-bottom: .6rem; border-bottom: 1px solid rgba(255,255,255,.5); }
    .visual .vhead span:first-child { font-weight: 600; color: #123047; font-size: .98rem; letter-spacing: -.01em; }
    .visual .vhead .unit { font-size: .72rem; text-transform: uppercase; letter-spacing: .1em; color: #5a7488; }
    .vrow { display: flex; justify-content: space-between; align-items: center; padding: .62rem 0; border-bottom: 1px solid rgba(255,255,255,.5); }
    .vrow:last-child { border-bottom: none; }
    .vrow .lbl { font-weight: 700; color: #123047; }
    .vrow .val { font-family: var(--font-display); font-weight: 600; color: #0a7f44; min-width: 70px; text-align: right; font-variant-numeric: tabular-nums; }
    .vrow .bar { flex: 1; height: 8px; margin: 0 1rem; border-radius: 5px; background: rgba(18,48,71,.12); overflow: hidden; box-shadow: inset 0 1px 1px rgba(18,48,71,.12); }
    .vrow .bar i { display: block; height: 100%; border-radius: 5px; box-shadow: 0 0 8px rgba(0,0,0,.12); }
    .bars { display: flex; align-items: flex-end; gap: .45rem; height: 142px; }
    .bars .bar { flex: 1; border-radius: 5px 5px 2px 2px;
        background: linear-gradient(180deg, #bcdcc0, #93c69d); box-shadow: inset 0 1px 0 rgba(255,255,255,.6); }
    .bars .bar.now  { background: linear-gradient(180deg, #6aa6ff, #2563eb);
        box-shadow: inset 0 1px 0 rgba(255,255,255,.5), 0 0 10px rgba(37,99,235,.4); }
    .bars .bar.best { background: linear-gradient(180deg, #2bd576, #09b355);
        box-shadow: inset 0 1px 0 rgba(255,255,255,.6), 0 0 18px rgba(13,255,120,.6); }
    .bars-legend { display: flex; justify-content: center; gap: 1.4rem; margin-top: .9rem;
        font-size: .82rem; font-weight: 600; color: #46627a; }
    .bars-legend span { display: inline-flex; align-items: center; gap: .4rem; }
    .bars-legend .dot { width: 9px; height: 9px; border-radius: 50%; }
    .bars-legend .dot.now  { background: #2563eb; box-shadow: 0 0 6px rgba(37,99,235,.5); }
    .bars-legend .dot.best { background: #0DFF78; box-shadow: 0 0 7px rgba(13,255,120,.7); }

    .steps { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; counter-reset: step; margin-top: 1.5rem; }
    .step { position: relative; padding-left: 3rem; }
    .step::before { counter-increment: step; content: counter(step); position: absolute; left: 0; top: 0;
        width: 2.1rem; height: 2.1rem; border-radius: 50%; background: var(--g-600); color: #fff;
        display: flex; align-items: center; justify-content: center; font-weight: 600; }
    .steps { gap: 2.2rem; margin-top: 2.5rem; }
    .step h3 { margin: 0 0 .4rem; color: var(--g-700); font-size: 1.2rem; }
    .step p { margin: 0; color: var(--muted); font-size: 1rem; line-height: 1.5; }

    .faq { max-width: 760px; margin: 0 auto; interpolate-size: allow-keywords; }
    .faq details { background: none; border: none; border-bottom: 1px solid var(--border); border-radius: 0;
        box-shadow: none; padding: 0; margin: 0; }
    .faq summary { cursor: pointer; list-style: none; display: flex; justify-content: space-between; align-items: center; gap: 1rem;
        font-size: 1.2rem; font-weight: 600; color: var(--ink); padding: 1.6rem 0; transition: color .15s; }
    .faq summary:hover { color: var(--g-600); }
    .faq summary::-webkit-details-marker { display: none; }
    /* "+" che ruota in "×" all'apertura */
    .faq summary::after { content: "+"; font-size: 1.7rem; font-weight: 300; color: var(--g-500); line-height: 1;
        transition: transform .3s cubic-bezier(.16,1,.3,1); }
    .faq details[open] summary::after { transform: rotate(135deg); }
    /* apertura/chiusura fluida del contenuto (Chromium moderni; altrove istantaneo) */
    .faq details::details-content {
        height: 0; overflow: clip; opacity: 0;
        transition: height .35s cubic-bezier(.16,1,.3,1), opacity .3s ease, content-visibility .35s allow-discrete;
        transition-behavior: allow-discrete;
    }
    .faq details[open]::details-content { height: auto; opacity: 1; }
    .faq p { color: var(--muted); font-size: 1.05rem; line-height: 1.6; margin: 0 0 1.5rem; max-width: 62ch; }

    .cta-band { background: none; border: none; box-shadow: none; border-radius: 0; color: var(--ink);
        text-align: center; margin: 6rem auto 0; max-width: none;
        padding: clamp(5rem, 10vw, 8rem) 1.5rem;
        border-top: 1px solid var(--border); }
    .cta-band h2 { color: var(--g-700); margin: 0 0 .8rem; font-size: clamp(2.2rem, 5vw, 3.4rem); font-weight: 600; letter-spacing: -.022em; line-height: 1.04; }
    .cta-band p { color: var(--muted); margin: 0 0 2.2rem; font-size: 1.2rem; }


    /* ===== Animazioni stile Apple: comparsa morbida + reveal allo scroll ===== */
    @media (prefers-reduced-motion: no-preference) {
        /* hero: sale e sfuma al caricamento, in cascata */
        .hero-inner > *, .hero-visual { animation: apple-up .9s cubic-bezier(.16,1,.3,1) both; }
        .hero-inner h1 { animation-delay: .05s; }
        .hero-inner .lead { animation-delay: .16s; }
        .hero-inner .hero-actions { animation-delay: .28s; }
        .hero-visual { animation-name: apple-fade; animation-delay: .2s; }

        /* navbar: brand + link entrano in cascata al caricamento */
        header .brand { animation: apple-up .8s cubic-bezier(.16,1,.3,1) both; animation-delay: .05s; }
        header nav a { animation: apple-up .7s cubic-bezier(.16,1,.3,1) both; }
        header nav a:nth-child(1) { animation-delay: .18s; }
        header nav a:nth-child(2) { animation-delay: .26s; }
        header nav a:nth-child(3) { animation-delay: .34s; }
        header nav a:nth-child(4) { animation-delay: .42s; }

        /* reveal generico pilotato da JS: i figli diretti salgono in cascata */
        .reveal.r-init > * {
            opacity: 0; transform: translateY(40px);
            transition: opacity .9s ease, transform .9s cubic-bezier(.16,1,.3,1);
        }
        .reveal.shown > * { opacity: 1; transform: none; }
        .reveal.shown > *:nth-child(2) { transition-delay: .10s; }
        .reveal.shown > *:nth-child(3) { transition-delay: .20s; }
        .reveal.shown > *:nth-child(4) { transition-delay: .30s; }
        .reveal.shown > *:nth-child(5) { transition-delay: .40s; }

        /* barre orizzontali (intensità nodi): si riempiono quando la card entra */
        .reveal.r-init .vrow .bar i { transform: scaleX(0); transform-origin: left;
            transition: transform .9s cubic-bezier(.2,.7,.3,1); }
        .reveal.shown .vrow .bar i { transform: scaleX(1); }
        .reveal.shown .vrow:nth-child(2) .bar i { transition-delay: .30s; }
        .reveal.shown .vrow:nth-child(3) .bar i { transition-delay: .38s; }
        .reveal.shown .vrow:nth-child(4) .bar i { transition-delay: .46s; }
        .reveal.shown .vrow:nth-child(5) .bar i { transition-delay: .54s; }

        /* barre verticali (carbon-aware): crescono dal basso in cascata */
        .reveal.r-init .bars .bar { transform: scaleY(0); transform-origin: bottom;
            transition: transform .8s cubic-bezier(.2,.7,.3,1); }
        .reveal.shown .bars .bar { transform: scaleY(1); }
        .reveal.shown .bars .bar:nth-child(1) { transition-delay: .25s; }
        .reveal.shown .bars .bar:nth-child(2) { transition-delay: .31s; }
        .reveal.shown .bars .bar:nth-child(3) { transition-delay: .37s; }
        .reveal.shown .bars .bar:nth-child(4) { transition-delay: .43s; }
        .reveal.shown .bars .bar:nth-child(5) { transition-delay: .49s; }
        .reveal.shown .bars .bar:nth-child(6) { transition-delay: .55s; }
        .reveal.shown .bars .bar:nth-child(7) { transition-delay: .61s; }

        /* sezione nera (stile Apple): kicker → numero gigante → fatti di contorno */
        .problem-dark.anim-init .kicker,
        .problem-dark.anim-init .hero-stat,
        .problem-dark.anim-init .stat-mini > div {
            opacity: 0; transform: translateY(40px);
            transition: opacity .9s ease, transform .9s cubic-bezier(.16,1,.3,1);
        }
        .problem-dark.revealed .kicker,
        .problem-dark.revealed .hero-stat,
        .problem-dark.revealed .stat-mini > div { opacity: 1; transform: none; }
        .problem-dark.revealed .hero-stat               { transition-delay: .12s; }
        .problem-dark.revealed .stat-mini > div:nth-child(1) { transition-delay: .35s; }
        .problem-dark.revealed .stat-mini > div:nth-child(2) { transition-delay: .45s; }

        /* "Tre cose": reveal in cascata pilotato da JS (titolo → paragrafo → card) */
        .solution.anim-init .section-title h2,
        .solution.anim-init .section-title p,
        .solution.anim-init .feature {
            opacity: 0; transform: translateY(40px);
            transition: opacity .9s ease, transform .9s cubic-bezier(.16,1,.3,1);
        }
        .solution.revealed .section-title h2,
        .solution.revealed .section-title p,
        .solution.revealed .feature { opacity: 1; transform: none; }
        .solution.revealed .section-title p          { transition-delay: .10s; }
        .solution.revealed .feature:nth-child(1)     { transition-delay: .22s; }
        .solution.revealed .feature:nth-child(2)     { transition-delay: .32s; }
        .solution.revealed .feature:nth-child(3)     { transition-delay: .42s; }
        /* hover delle card resta reattivo */
        .solution .feature:hover { transition: transform .18s ease, box-shadow .18s ease, background .18s ease; }
    }
    @keyframes apple-up     { from { opacity: 0; transform: translateY(40px); } to { opacity: 1; transform: none; } }
    @keyframes apple-fade   { from { opacity: 0; transform: scale(.96); }       to { opacity: 1; transform: none; } }
    @keyframes apple-reveal { from { opacity: 0; transform: translateY(40px); } to { opacity: 1; transform: none; } }

    @media (max-width: 760px) {
        /* hero full height anche su mobile, con spazio in cima per la header fixed */
        .hero { min-height: 100vh; align-items: center; padding: 5.5rem 0 2rem; }
        .hero h1 { font-size: 2.1rem; }
        .hero-grid { grid-template-columns: 1fr; gap: 2rem; }
        /* header mobile: barra arrotondata (non pillola piena, così il menu aperto sta bene) */
        header { width: calc(100% - 1.4rem); border-radius: 1.6rem; padding: .7rem .9rem; }
        header.scrolled { max-width: 1080px; }
        header .nav-toggle:checked ~ nav { margin-top: .5rem; }
        .hero-grid { grid-template-columns: 1fr; gap: 2rem; }
        .features, .steps, .stat-row { grid-template-columns: 1fr; }
        .band .stat-row > div { border-left: none; border-top: 1px solid var(--border); padding: 1.3rem 0 0; }
        .band .stat-row > div:first-child { border-top: none; padding-top: 0; }
        .problem-dark .stat-row > div { border-left: none; border-top: 1px solid rgba(255,255,255,.09); padding: 1.6rem 0 0; }
        .problem-dark .stat-row > div:first-child { border-top: none; padding-top: 0; }
        .split { grid-template-columns: 1fr; gap: 1.2rem; }
        .split.flip .visual { order: 0; }
        /* rack: tutti su una riga, si rimpiccioliscono per stare orizzontali */
        .racks { flex-wrap: nowrap; gap: .5rem; }
        .rack { width: auto; flex: 1 1 0; min-width: 0; padding: 5px; gap: 4px; }
        .rack .u { padding: 0 4px; gap: 3px; }
        .rack .vents { flex: 0 1 38px; min-width: 10px; }
    }
</style>
@endpush

@section('content')
    {{-- ============ HERO ============ --}}
    <section class="hero">
        <div class="hero-grid">
        <div class="hero-inner">
        <h1>Ogni server inquina.<br>EloquEnt ti dice <span class="hl">quanto, dove e come ridurlo</span>.</h1>
        <p class="lead">
            Monitora le emissioni di CO₂ di ogni nodo della tua infrastruttura e individua il
            <strong>momento ottimale</strong> per eseguire i carichi riducendone l'impatto. In più,
            documenti che i dati restano in Europa, nel pieno rispetto del GDPR.
        </p>
        <div class="hero-actions">
            <x-button :href="route('nodes.index')" size="lg">Apri la dashboard</x-button>
            <x-button variant="secondary" href="#come-funziona" size="lg">Come funziona</x-button>
        </div>
        </div>
        <div class="hero-visual">
            <div class="globe3d" role="img" aria-label="Energia pulita: 100% rinnovabile">
                <span class="sun-stat"><strong>100%</strong>rinnovabile</span>
            </div>
        </div>
        </div>
    </section>

    {{-- ============ TERRA + SERPENTINO LOGHI (full-bleed) ============ --}}
    <section class="ground">
        <x-grass />
        @php
            $brands = ['scaleway', 'hetzner', 'infomaniak', 'ionos', 'gandi', 'contabo'];
            $brandsRev = array_reverse($brands);
        @endphp
        <div class="logos-marquee" aria-hidden="true">
            <div class="logos-track">
                {{-- due metà identiche (ognuna ripetuta più volte per riempire schermi larghi) → loop continuo --}}
                @for ($half = 0; $half < 2; $half++)
                    @for ($rep = 0; $rep < 4; $rep++)
                        @foreach ($brands as $slug)
                            <img class="logo-img" src="https://cdn.simpleicons.org/{{ $slug }}/ece0c2" alt="" loading="lazy">
                        @endforeach
                    @endfor
                @endfor
            </div>
        </div>
        <div class="logos-marquee" aria-hidden="true">
            <div class="logos-track rev">
                @for ($half = 0; $half < 2; $half++)
                    @for ($rep = 0; $rep < 4; $rep++)
                        @foreach ($brandsRev as $slug)
                            <img class="logo-img" src="https://cdn.simpleicons.org/{{ $slug }}/ece0c2" alt="" loading="lazy">
                        @endforeach
                    @endfor
                @endfor
            </div>
        </div>
    </section>

    {{-- ============ IL PROBLEMA (sezione nera full-bleed) ============ --}}
    <section class="problem-dark">
        <div class="mine-ceiling" aria-hidden="true">
            <svg viewBox="0 0 1440 130" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                @php
                    $w = 1440; $step = 34; $top = 44;
                    $edge = ''; $edgeBack = '';
                    for ($x = $w - $step; $x >= $step; $x -= $step) {
                        $i = intdiv($x, $step);
                        if ($i % 2 === 0) {
                            $d = $top + (($i * 13) % 12);            // cresta vicino al suolo
                        } else {
                            $d = $top + 24 + (($i * 19) % 32);       // valle
                            if ($i % 8 === 0) { $d = $top + 64; }    // punta rocciosa profonda
                        }
                        $edge .= ' L '.$x.' '.$d;
                        $edgeBack .= ' L '.$x.' '.($d + 8);
                    }
                @endphp
                {{-- ombra/strato dietro (più scuro) --}}
                <path d="M 0 0 H {{ $w }} V {{ $top + 8 }}{{ $edgeBack }} L 0 {{ $top + 8 }} Z" fill="#42301c"/>
                {{-- terra del soffitto --}}
                <path d="M 0 0 H {{ $w }} V {{ $top }}{{ $edge }} L 0 {{ $top }} Z" fill="#5e3f26"/>
            </svg>
        </div>
        <div class="problem-inner">
            <p class="kicker">«Il cloud» è fatto di server</p>
            <div class="hero-stat">
                <span class="n">2–4%</span>
                <p class="cap">delle emissioni globali di gas serra<br>arrivano dal digitale.</p>
            </div>
            <div class="stat-mini">
                <div>
                    <span class="n">~1,5%</span>
                    <span class="t">dell'elettricità mondiale va ai data center</span>
                </div>
                <div>
                    <span class="n">10×</span>
                    <span class="t">tra la rete UE più pulita e la più sporca</span>
                </div>
            </div>
            <div class="racks" aria-hidden="true">
                @php $tilts = [-11, 8, -6, 13]; $fy = [18, -24, 8, -14]; @endphp
                @for ($r = 0; $r < 4; $r++)
                    <div class="rack" style="--tilt:{{ $tilts[$r] }}deg; --fy:{{ $fy[$r] }}px; animation-delay:-{{ $r }}s">
                        @for ($u = 0; $u < 6; $u++)
                            <div class="u">
                                <span class="led {{ ($r + $u) % 3 === 0 ? 'amber' : '' }} blink" style="animation-delay:-{{ (($r * 5 + $u * 3) % 18) / 10 }}s"></span>
                                <span class="led blink" style="animation-delay:-{{ (($r * 3 + $u * 7) % 18) / 10 }}s"></span>
                                <span class="vents"></span>
                            </div>
                        @endfor
                    </div>
                @endfor
            </div>
        </div>
    </section>

    {{-- ============ 3 PILASTRI (alba: la soluzione) ============ --}}
    <section class="solution">
        <div class="solution-inner">
        <div class="section-title">
            <h2>Tre cose che fa, davvero</h2>
            <p>Ti mostra quanto consuma ogni nodo. Ti dice l'ora migliore per i carichi pesanti. E, se serve, certifica che i dati non lasciano l'Europa.</p>
        </div>
        <div class="features">
            <a href="{{ route('nodes.index') }}" class="feature">
                <svg class="ico" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                    <rect x="5" y="7" width="6" height="18" rx="1.6" fill="#bdeccd"/>
                    <rect x="13" y="12" width="6" height="13" rx="1.6" fill="#7fd8a3"/>
                    <rect x="21" y="17" width="6" height="8" rx="1.6" fill="#0DFF78"/>
                    <path d="M4 27h24" stroke="#0a7f44" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
                <h3>Monitoraggio CO₂</h3>
                <p>Per ogni server vedi quanta CO₂ produce: dipende da quanto consuma e da quanto è sporca la rete elettrica lì. Con mappa e storico.</p>
                <span class="more">Vai alla dashboard →</span>
            </a>
            <a href="{{ route('schedule.when') }}" class="feature">
                <svg class="ico" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                    <circle cx="16" cy="16" r="12" fill="#d6f3e1"/>
                    <path d="M16 16V4A12 12 0 0 1 26.4 10Z" fill="#0DFF78"/>
                    <circle cx="16" cy="16" r="12" stroke="#0a7f44" stroke-width="1.8"/>
                    <path d="M16 16V8.5M16 16l5.5 3.2" stroke="#0a7f44" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <h3>Carbon-aware</h3>
                <p>Backup, CI, job batch: te li fa partire quando la rete è più pulita. Stesso lavoro, meno CO₂.</p>
                <span class="more">Quando eseguire →</span>
            </a>
            <a href="{{ route('compliance') }}" class="feature">
                <svg class="ico" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                    <path d="M16 4l10 3.2v7.3c0 6.2-4.2 10.4-10 13.5-5.8-3.1-10-7.3-10-13.5V7.2L16 4z" fill="#d6f3e1" stroke="#0a7f44" stroke-width="1.8" stroke-linejoin="round"/>
                    <g fill="#0DFF78">
                        <circle cx="16" cy="10.4" r=".95"/>
                        <circle cx="20.2" cy="12.2" r=".95"/>
                        <circle cx="21.6" cy="16.4" r=".95"/>
                        <circle cx="10.4" cy="16.4" r=".95"/>
                        <circle cx="11.8" cy="12.2" r=".95"/>
                    </g>
                    <path d="M12 17.5l3 3 6-6.5" stroke="#0a7f44" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <h3>Sovranità dei dati</h3>
                <p>Controlla che ogni nodo stia in UE e ti stampa il certificato GDPR, nero su bianco.</p>
                <span class="more">Vedi la conformità →</span>
            </a>
        </div>
        </div>
    </section>

    {{-- ============ APPROFONDIMENTO 1: MONITORAGGIO ============ --}}
    <section class="split reveal">
        <div>
            <span class="tag">Monitoraggio</span>
            <h3>Dai Watt alla CO₂ senza fare conti</h3>
            <p>Metti consumo e paese del nodo. Al resto pensa lui: prende la potenza, la incrocia con quanto è sporca la rete di quel paese, e tira fuori la CO₂.</p>
            <ul>
                <li>Formula trasparente: <em>(Watt ÷ 1000) × gCO₂/kWh</em></li>
                <li>Mappa geografica dei nodi (Leaflet + OpenStreetMap)</li>
                <li>Storico orario per vedere l'andamento nel tempo</li>
            </ul>
        </div>
        <div class="visual">
            <div class="vhead"><span>Emissioni per nodo</span><span class="unit">gCO₂/h</span></div>
            <div class="vrow"><span class="lbl">Frankfurt DC-1</span><span class="bar"><i style="width:100%;background:#e0584a"></i></span><span class="val">1216</span></div>
            <div class="vrow"><span class="lbl">Milano DC-1</span><span class="bar"><i style="width:47%;background:#f4b740"></i></span><span class="val">576</span></div>
            <div class="vrow"><span class="lbl">Paris DC-2</span><span class="bar"><i style="width:12%;background:#09B355"></i></span><span class="val">118</span></div>
            <div class="vrow"><span class="lbl">Stockholm DC-1</span><span class="bar"><i style="width:9%;background:#09B355"></i></span><span class="val">103</span></div>
        </div>
    </section>

    {{-- ============ APPROFONDIMENTO 2: CARBON-AWARE ============ --}}
    <section class="split flip reveal">
        <div>
            <span class="tag">Carbon-aware</span>
            <h3>Sposta il lavoro nell'ora più verde</h3>
            <p>La rete non è sempre uguale: di notte o quando tira vento è piena di rinnovabili. Per i lavori che possono aspettare, ti dice qual è l'ora migliore nelle prossime 24h.</p>
            <ul>
                <li>Ideale per backup, pipeline CI, job batch, training</li>
                <li>"Esegui adesso" oppure "aspetta fino alle 03:00 → −40%"</li>
                <li>Stesso identico lavoro, meno CO₂</li>
            </ul>
        </div>
        <div class="visual">
            <div class="vhead"><span>Intensità prossime 24h</span><span class="unit">gCO₂/kWh</span></div>
            <div class="bars">
                <div class="bar now" style="height:90%"></div>
                <div class="bar" style="height:78%"></div>
                <div class="bar" style="height:64%"></div>
                <div class="bar best" style="height:48%"></div>
                <div class="bar" style="height:55%"></div>
                <div class="bar" style="height:70%"></div>
                <div class="bar" style="height:85%"></div>
            </div>
            <div class="bars-legend">
                <span><i class="dot now"></i> ora</span>
                <span><i class="dot best"></i> finestra più verde</span>
            </div>
        </div>
    </section>

    {{-- ============ APPROFONDIMENTO 3: SOVRANITÀ ============ --}}
    <section class="split reveal">
        <div>
            <span class="tag">Sovranità dei dati</span>
            <h3>La conformità UE la controlla, non la promette</h3>
            <p>Un nodo può stare solo in uno dei 27 paesi UE: lo verifica l'app e lo blocca anche il database. Alla fine ti dà un certificato da archiviare.</p>
            <ul>
                <li>Validazione su tutti i 27 paesi UE (ISO 3166-1)</li>
                <li>Vincolo a livello DB: nemmeno una query grezza può sgarrare</li>
                <li>Report GDPR stampabile in PDF, con esito e dettaglio</li>
            </ul>
        </div>
        <div class="visual">
            <div class="vrow"><span class="lbl">Nodi conformi</span><x-badge tone="eu">12 / 12 UE ✓</x-badge></div>
            <div class="vrow"><span class="lbl">Fuori UE</span><span class="val" style="color:var(--g-600)">0</span></div>
            <div class="vrow"><span class="lbl">Stato certificato</span><span class="val">✅ Conforme</span></div>
        </div>
    </section>

    {{-- ============ COME FUNZIONA ============ --}}
    <div class="band reveal" id="come-funziona">
        <div class="section-title" style="margin-bottom:1rem;">
            <h2>Come funziona</h2>
            <p>Tre passi e sei operativo.</p>
        </div>
        <div class="steps">
            <div class="step">
                <h3>Registra i nodi</h3>
                <p>Aggiungi i tuoi server: nome, paese UE, consumo e intensità di carbonio.</p>
            </div>
            <div class="step">
                <h3>Monitora</h3>
                <p>Vedi emissioni totali, posizione sulla mappa e andamento nel tempo.</p>
            </div>
            <div class="step">
                <h3>Agisci</h3>
                <p>Sposta nella regione più verde, esegui nell'ora giusta, certifica la conformità.</p>
            </div>
        </div>
    </div>

    {{-- ============ IMPATTO / EQUIVALENZE ============ --}}
    <section class="reveal">
        <div class="section-title">
            <h2>Numeri che si capiscono</h2>
            <p>Una cifra di CO₂ da sola non dice niente. Tradotta in alberi o chilometri in auto, sì.</p>
        </div>
        <div class="stat-row impact" style="margin-top:3.5rem;">
            <div><div class="n">4.200</div><div class="t">alberi all'anno per assorbire la stessa CO₂</div></div>
            <div><div class="n">180k</div><div class="t">km in auto, come emissione equivalente</div></div>
            <div><div class="n">−40%</div><div class="t">spostando i carichi nell'ora più verde</div></div>
        </div>
    </section>

    {{-- ============ FAQ ============ --}}
    <section class="reveal" style="margin-top:7rem;">
        <div class="section-title" style="margin-bottom:3rem;">
            <h2>Domande frequenti</h2>
        </div>
        <div class="faq">
            <details open>
                <summary>Come viene calcolata la CO₂?</summary>
                <p>Moltiplicando il consumo del nodo (in kW) per l'intensità di carbonio della rete elettrica del suo paese (gCO₂/kWh). È un valore stimato e trasparente, non una misura certificata da terzi.</p>
            </details>
            <details>
                <summary>I dati di intensità di carbonio sono in tempo reale?</summary>
                <p>Nella versione attuale sono valori di riferimento per paese. L'architettura è pronta per collegare una fonte live (es. Electricity Maps / CO2 Signal) senza cambiare il resto.</p>
            </details>
            <details>
                <summary>Cosa garantisce la "sovranità dei dati"?</summary>
                <p>Ogni nodo deve risiedere in uno dei 27 stati UE: la regola è applicata sia in validazione sia con un vincolo a livello di database. Il report di conformità lo certifica nero su bianco.</p>
            </details>
            <details>
                <summary>Devo installare qualcosa sui miei server?</summary>
                <p>No. Registri i nodi manualmente con i loro dati. Un'integrazione di telemetria automatica (consumo reale) è uno sviluppo previsto, non un requisito.</p>
            </details>
        </div>
    </section>

    {{-- ============ CTA FINALE ============ --}}
    <section class="cta-band reveal">
        <h2>Pronto a ridurre l'impronta?</h2>
        <p>Inizia dai tuoi nodi: bastano nome e paese.</p>
        <x-button :href="route('nodes.create')" size="lg">+ Aggiungi il primo nodo</x-button>
    </section>

    <script>
        (function () {
            var h = document.querySelector('header');
            if (!h) return;
            var upd = function () { h.classList.toggle('scrolled', window.scrollY > 40); };
            upd();
            window.addEventListener('scroll', upd, { passive: true });
        })();

        // sole: la percentuale conta da 0 a 100 al caricamento
        (function () {
            var el = document.querySelector('.sun-stat strong');
            if (!el || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            var dur = 1800, start = null;
            el.textContent = '0%';
            function step(t) {
                if (!start) start = t;
                var p = Math.min((t - start) / dur, 1);
                var eased = 1 - Math.pow(1 - p, 3);   // ease-out
                el.textContent = Math.round(eased * 100) + '%';
                if (p < 1) requestAnimationFrame(step);
            }
            requestAnimationFrame(step);
        })();

        // reveal in cascata all'ingresso: [sezione da animare, elemento che fa da trigger]
        [['.problem-dark', '.problem-dark'], ['.solution', '.solution .section-title']].forEach(function (pair) {
            if (matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) return;
            var sec = document.querySelector(pair[0]), trig = document.querySelector(pair[1]);
            if (!sec || !trig) return;
            sec.classList.add('anim-init');
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (e) { if (e.isIntersecting) { sec.classList.add('revealed'); io.disconnect(); } });
            }, { threshold: 0.15 });
            io.observe(trig);
        });

        // reveal generico per le altre sezioni (split, come funziona, numeri, faq, cta)
        if (!matchMedia('(prefers-reduced-motion: reduce)').matches && 'IntersectionObserver' in window) {
            document.querySelectorAll('.reveal').forEach(function (sec) {
                sec.classList.add('r-init');
                var io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (e) { if (e.isIntersecting) { sec.classList.add('shown'); io.disconnect(); } });
                }, { threshold: 0.2 });
                io.observe(sec);
            });
        }

        // statistiche "costo nascosto": contano quando entrano in vista (formati misti)
        (function () {
            var nums = document.querySelectorAll('.problem-dark .n');
            if (!nums.length || matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) return;
            function animate(el) {
                var parts = el.textContent.match(/(\d+(?:[.,]\d+)?)|(\D+)/g) || [];
                var dur = 1500, start = null;
                function render(p) {
                    var eased = 1 - Math.pow(1 - p, 3);
                    el.textContent = parts.map(function (tok) {
                        var m = tok.match(/^(\d+)(?:([.,])(\d+))?$/);
                        if (!m) return tok;
                        var dec = m[3] ? m[3].length : 0;
                        var s = (parseFloat(tok.replace(',', '.')) * eased).toFixed(dec);
                        return m[2] === ',' ? s.replace('.', ',') : s;
                    }).join('');
                }
                function step(t) { if (!start) start = t; var p = Math.min((t - start) / dur, 1); render(p); if (p < 1) requestAnimationFrame(step); }
                requestAnimationFrame(step);
            }
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (e) { if (e.isIntersecting) { animate(e.target); io.unobserve(e.target); } });
            }, { threshold: 0.6 });
            nums.forEach(function (n) { io.observe(n); });
        })();
    </script>
@endsection
