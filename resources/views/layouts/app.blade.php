<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Descubra o seu próximo veículo na NextDrive.">
    <meta name="theme-color" content="#f5f7f4">
    <title>@yield('title', 'NextDrive · Veículos selecionados')</title>
    <style>
        :root {
            color-scheme: light;
            --ink: #14211e;
            --muted: #697672;
            --line: #e3e9e5;
            --paper: #f5f7f4;
            --surface: #fff;
            --forest: #183b32;
            --forest-deep: #10271f;
            --lime: #c8f169;
            --lime-dark: #a8d84c;
            --shadow: 0 18px 50px rgba(22, 42, 34, .08);
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            color: var(--ink);
            background: var(--paper);
            font-synthesis: none;
            text-rendering: optimizeLegibility;
        }

        *, *::before, *::after { box-sizing: border-box; }
        body { min-width: 320px; margin: 0; background: var(--paper); }
        a { color: inherit; text-decoration: none; }
        button, input, select { font: inherit; }
        img { display: block; max-width: 100%; }

        .site-header {
            position: relative;
            z-index: 5;
            background: rgba(255, 255, 255, .94);
            border-bottom: 1px solid rgba(20, 33, 30, .07);
        }
        .nav {
            width: min(1180px, 100% - 48px);
            min-height: 78px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 32px;
        }
        .brand { display: inline-flex; align-items: center; gap: 11px; font-size: 1.16rem; font-weight: 800; letter-spacing: -.045em; }
        .brand-mark { width: 36px; height: 36px; display: grid; place-items: center; border-radius: 11px; color: var(--lime); background: var(--forest); }
        .brand-mark svg { width: 22px; height: 22px; }
        .brand-name span { color: #779c3c; }
        .nav-links { display: flex; align-items: center; gap: 34px; color: #53625d; font-size: .9rem; font-weight: 600; }
        .nav-links a { transition: color .18s ease; }
        .nav-links a:hover { color: #426b2c; }
        .nav-cta { padding: 11px 17px; border-radius: 999px; color: white; background: var(--forest); font-size: .86rem; font-weight: 700; transition: background .18s ease, transform .18s ease; }
        .nav-cta:hover { background: var(--forest-deep); transform: translateY(-1px); }

        .container { width: min(1180px, 100% - 48px); margin: 0 auto; padding: 36px 0 76px; }
        .hero { position: relative; overflow: hidden; min-height: 376px; padding: clamp(34px, 6vw, 68px); display: grid; grid-template-columns: 1.15fr .85fr; align-items: center; gap: 36px; color: white; background: radial-gradient(circle at 78% 24%, rgba(200, 241, 105, .15), transparent 23%), linear-gradient(118deg, #10271f 0%, #183b32 58%, #244b3c 100%); border-radius: 26px; box-shadow: 0 24px 60px rgba(19, 50, 39, .15); }
        .hero::after { content: ""; position: absolute; width: 420px; height: 420px; right: 8%; bottom: -340px; border: 1px solid rgba(255,255,255,.1); border-radius: 50%; box-shadow: 0 0 0 34px rgba(255,255,255,.025), 0 0 0 70px rgba(255,255,255,.02); pointer-events: none; }
        .hero-copy, .hero-art { position: relative; z-index: 1; }
        .eyebrow { display: inline-flex; align-items: center; gap: 9px; color: #b6d786; text-transform: uppercase; letter-spacing: .15em; font-size: .7rem; font-weight: 800; }
        .eyebrow::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: var(--lime); box-shadow: 0 0 14px rgba(200, 241, 105, .75); }
        .hero h1 { max-width: 640px; margin: 18px 0 15px; font-size: clamp(2.4rem, 5.2vw, 4.45rem); line-height: .99; letter-spacing: -.065em; }
        .hero h1 span { color: var(--lime); }
        .hero .muted { max-width: 510px; margin: 0; color: #c5d2cb; font-size: 1.02rem; line-height: 1.7; }
        .hero-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 28px; }
        .button { min-height: 46px; padding: 0 19px; display: inline-flex; align-items: center; justify-content: center; gap: 9px; border: 1px solid transparent; border-radius: 999px; cursor: pointer; font-size: .9rem; font-weight: 750; transition: transform .18s ease, background .18s ease, box-shadow .18s ease; }
        .button:hover { transform: translateY(-2px); }
        .button-primary { color: #182318; background: var(--lime); box-shadow: 0 8px 22px rgba(200, 241, 105, .17); }
        .button-primary:hover { background: #d6f78f; }
        .button-quiet { color: white; border-color: rgba(255,255,255,.28); background: rgba(255,255,255,.06); }
        .button-quiet:hover { background: rgba(255,255,255,.13); }
        .button-dark { color: white; background: var(--forest); }
        .button-dark:hover { background: var(--forest-deep); }
        .hero-art { min-height: 220px; display: grid; place-items: center; }
        .hero-art::before { content: ""; position: absolute; width: min(100%, 350px); aspect-ratio: 1; border-radius: 50%; background: radial-gradient(circle, rgba(200,241,105,.18), rgba(200,241,105,.04) 46%, transparent 70%); }
        .hero-car { width: min(100%, 430px); filter: drop-shadow(0 22px 22px rgba(0,0,0,.2)); }
        .hero-note { position: absolute; right: 2px; bottom: 4px; padding: 12px 16px; border: 1px solid rgba(255,255,255,.14); border-radius: 14px; color: #d4dfd8; background: rgba(13,35,27,.68); backdrop-filter: blur(12px); font-size: .72rem; letter-spacing: .04em; }
        .hero-note strong { display: block; margin-top: 3px; color: white; font-size: .92rem; letter-spacing: 0; }

        .spotlight { margin: 28px 0 0; padding: 24px 28px; display: flex; align-items: center; justify-content: space-between; gap: 20px; border: 1px solid #dce8cf; border-radius: 20px; background: linear-gradient(120deg, #f0f7e7, #fff); transition: transform .2s ease, box-shadow .2s ease; }
        .spotlight:hover { transform: translateY(-2px); box-shadow: var(--shadow); }
        .spotlight h2 { margin: 11px 0 5px; font-size: 1.55rem; letter-spacing: -.04em; }
        .spotlight p { margin: 0; }
        .badge { display: inline-flex; align-items: center; padding: 6px 10px; border-radius: 999px; color: #426525; background: #e6f3d2; font-size: .72rem; font-weight: 800; letter-spacing: .015em; }
        .price { color: #315b29; font-size: 1.45rem; font-weight: 850; letter-spacing: -.04em; white-space: nowrap; }

        .catalog { padding-top: 58px; }
        .page-intro { padding: 20px 0 30px; }
        .page-intro h1 { margin: 14px 0 9px; font-size: clamp(2.25rem, 5vw, 3.7rem); line-height: 1; letter-spacing: -.065em; }
        .page-intro p { max-width: 620px; margin: 0; color: var(--muted); font-size: 1rem; line-height: 1.7; }
        .section-heading { margin-bottom: 22px; display: flex; align-items: end; justify-content: space-between; gap: 18px; }
        .section-heading h2 { margin: 7px 0 0; font-size: clamp(1.55rem, 3vw, 2.1rem); letter-spacing: -.055em; }
        .section-heading p { margin: 0; color: var(--muted); font-size: .88rem; }
        .section-heading .eyebrow { color: #6e8c43; }
        .filters { margin: 0 0 28px; padding: 12px; display: grid; grid-template-columns: minmax(200px, 1.55fr) minmax(170px, .9fr) minmax(170px, .9fr) auto; gap: 10px; border: 1px solid var(--line); border-radius: 17px; background: var(--surface); box-shadow: 0 8px 28px rgba(22,42,34,.035); }
        .input { width: 100%; min-height: 46px; padding: 0 14px; border: 1px solid transparent; border-radius: 11px; outline: none; color: var(--ink); background: #f5f7f5; font-size: .88rem; transition: border-color .18s ease, box-shadow .18s ease, background .18s ease; }
        .input:focus { border-color: #8eaf69; background: white; box-shadow: 0 0 0 3px rgba(142,175,105,.16); }
        .input::placeholder { color: #8a9691; }
        .filters .button { border-radius: 11px; }
        .results-count { color: var(--muted); font-size: .83rem; }

        .grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 20px; }
        .card { min-width: 0; overflow: hidden; border: 1px solid var(--line); border-radius: 18px; background: var(--surface); box-shadow: 0 5px 18px rgba(22,42,34,.035); transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease; }
        .card-link { display: block; height: 100%; }
        .card:hover { transform: translateY(-5px); border-color: #d4dfd2; box-shadow: var(--shadow); }
        .card-media { position: relative; overflow: hidden; aspect-ratio: 1.62; background: linear-gradient(135deg, #e9eee8, #dce5dc); }
        .card-media img { width: 100%; height: 100%; object-fit: cover; transition: transform .4s ease; }
        .card:hover .card-media img { transform: scale(1.035); }
        .card-media .badge { position: absolute; top: 13px; left: 13px; }
        .card-body { padding: 18px; }
        .card-title { margin: 0 0 8px; font-size: 1.13rem; letter-spacing: -.035em; }
        .card-title a:hover { color: #567d36; }
        .card-meta { margin: 0; color: var(--muted); font-size: .82rem; }
        .card-bottom { margin-top: 17px; padding-top: 14px; display: flex; align-items: center; justify-content: space-between; gap: 10px; border-top: 1px solid #eef1ee; }
        .card-bottom .price { font-size: 1.1rem; }
        .card-arrow { width: 34px; height: 34px; display: grid; place-items: center; border-radius: 50%; color: var(--forest); background: #eef4e8; font-size: 1rem; transition: color .18s ease, background .18s ease; }
        .card:hover .card-arrow { color: #172318; background: var(--lime); }
        .empty { padding: 42px 24px; border: 1px dashed #cdd8cf; border-radius: 18px; color: var(--muted); background: rgba(255,255,255,.72); text-align: center; }
        .empty strong { display: block; margin-bottom: 7px; color: var(--ink); font-size: 1.08rem; }
        .empty p { margin: 0; line-height: 1.6; }
        .pagination { margin-top: 26px; }

        .detail-back { margin: 0 0 18px; color: #5d7469; font-size: .88rem; font-weight: 650; }
        .detail-back:hover { color: #456b32; }
        .detail { overflow: hidden; display: grid; grid-template-columns: 1.1fr .9fr; border: 1px solid var(--line); border-radius: 24px; background: white; box-shadow: var(--shadow); }
        .detail-media { min-height: 380px; background: linear-gradient(135deg, #e9eee8, #dce5dc); }
        .detail-media img { width: 100%; height: 100%; min-height: 380px; object-fit: cover; }
        .detail-content { padding: clamp(24px, 4vw, 48px); align-self: center; }
        .detail-content h1 { margin: 15px 0 12px; font-size: clamp(2rem, 4vw, 3.1rem); line-height: 1.02; letter-spacing: -.06em; }
        .detail-content .price { margin: 0 0 20px; font-size: 1.8rem; }
        .detail-specs { display: flex; flex-wrap: wrap; gap: 8px; margin: 18px 0; }
        .spec { padding: 8px 11px; border-radius: 9px; color: #46564f; background: #f1f4f1; font-size: .8rem; font-weight: 650; }
        .detail-description { color: #586660; line-height: 1.75; }
        .contact-card { margin-top: 24px; padding: 16px; border-radius: 14px; color: #375c2c; background: #f0f6e8; font-size: .88rem; line-height: 1.55; }
        .contact-card a { font-weight: 750; text-decoration: underline; text-underline-offset: 3px; }
        .category-card { min-height: 190px; padding: 24px; display: flex; flex-direction: column; justify-content: space-between; }
        .category-card h2 { margin: 18px 0 10px; font-size: 1.35rem; letter-spacing: -.04em; }
        .category-card p { margin: 0 0 18px; color: var(--muted); line-height: 1.6; font-size: .88rem; }
        .empty .button { margin-top: 18px; }

        .site-footer { border-top: 1px solid var(--line); background: #fff; }
        .footer-inner { width: min(1180px, 100% - 48px); min-height: 84px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 20px; color: var(--muted); font-size: .8rem; }
        .footer-brand { color: var(--ink); font-weight: 800; letter-spacing: -.03em; }
        .footer-brand span { color: #779c3c; }

        @media (max-width: 900px) {
            .hero { grid-template-columns: 1fr .7fr; gap: 12px; }
            .hero-art { min-height: 180px; }
            .grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .filters { grid-template-columns: 1fr 1fr; }
            .filters .search { grid-column: 1 / -1; }
        }
        @media (max-width: 640px) {
            .nav, .container, .footer-inner { width: min(100% - 32px, 1180px); }
            .nav { min-height: 68px; gap: 12px; }
            .brand { font-size: 1.03rem; }
            .brand-mark { width: 33px; height: 33px; }
            .nav-links { gap: 15px; font-size: .78rem; }
            .nav-cta { display: none; }
            .container { padding: 22px 0 54px; }
            .hero { min-height: auto; padding: 32px 25px; grid-template-columns: 1fr; border-radius: 21px; }
            .hero h1 { max-width: 500px; font-size: clamp(2.35rem, 11vw, 3.6rem); }
            .hero-art { display: none; }
            .spotlight { padding: 20px; align-items: flex-start; flex-direction: column; }
            .catalog { padding-top: 42px; }
            .section-heading { align-items: flex-start; flex-direction: column; }
            .filters { grid-template-columns: 1fr; padding: 10px; }
            .filters .search { grid-column: auto; }
            .filters .button { width: 100%; }
            .grid { grid-template-columns: 1fr; gap: 15px; }
            .card-media { aspect-ratio: 1.75; }
            .detail { grid-template-columns: 1fr; border-radius: 20px; }
            .detail-media, .detail-media img { min-height: 250px; max-height: 340px; }
            .footer-inner { min-height: 76px; align-items: flex-start; justify-content: center; flex-direction: column; gap: 5px; padding: 15px 0; }
        }
    </style>
</head>
<body>
    <header class="site-header">
        <nav class="nav" aria-label="Navegação principal">
            <a class="brand" href="{{ route('veiculos.index') }}" aria-label="NextDrive, página inicial">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M4 15.5 6.2 9a2 2 0 0 1 1.9-1.35h7.8A2 2 0 0 1 17.8 9l2.2 6.5v2a1 1 0 0 1-1 1h-1.2a1 1 0 0 1-1-1v-1H7.2v1a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-2Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M6 13h12M8 16.5h.01M16 16.5h.01" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                </span>
                <span class="brand-name">Next<span>Drive</span></span>
            </a>
            <div class="nav-links">
                <a href="{{ route('veiculos.index') }}">Veículos</a>
                <a href="{{ route('categorias.index') }}">Categorias</a>
                <a href="mailto:contacto@nextdrive.pt">Contactos</a>
            </div>
            <a class="nav-cta" href="{{ route('veiculos.index') }}#inventario">Ver inventário <span aria-hidden="true">↗</span></a>
        </nav>
    </header>

    <main class="container">@yield('content')</main>

    <footer class="site-footer">
        <div class="footer-inner">
            <a class="footer-brand" href="{{ route('veiculos.index') }}">Next<span>Drive</span></a>
            <span>Encontre o veículo certo para o seu próximo caminho.</span>
        </div>
    </footer>
</body>
</html>
