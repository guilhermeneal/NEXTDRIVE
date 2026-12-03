<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Descubra o seu próximo veículo na NextDrive.">
    <meta name="theme-color" content="#100e0f">
    <title>@yield('title', 'NextDrive · Veículos selecionados')</title>
    <style>
        :root {
            color-scheme: dark;
            --ink: #f5eeee;
            --muted: #b4a8aa;
            --line: #352b2d;
            --paper: #100e0f;
            --surface: #1b1718;
            --forest: #7f151d;
            --forest-deep: #1b1112;
            --lime: #f04452;
            --shadow: 0 18px 50px rgba(35, 12, 14, .12);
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
            background: rgba(20, 17, 18, .96);
            border-bottom: 1px solid #352b2d;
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
        .brand-name span { color: #cf2635; }
        .nav-links { display: flex; align-items: center; gap: 34px; color: #d0c5c6; font-size: .9rem; font-weight: 600; }
        .nav-links a { transition: color .18s ease; }
        .nav-links a:hover { color: #b31f2b; }
        .nav-cta { border: 0; cursor: pointer; padding: 11px 17px; border-radius: 999px; color: white; background: var(--forest); font-size: .86rem; font-weight: 700; transition: background .18s ease, transform .18s ease; }
        .nav-cta:hover { background: var(--forest-deep); transform: translateY(-1px); }

        .container { width: min(1180px, 100% - 48px); margin: 0 auto; padding: 36px 0 76px; }
        .hero { position: relative; overflow: hidden; min-height: 376px; padding: clamp(34px, 6vw, 68px); display: grid; grid-template-columns: 1.15fr .85fr; align-items: center; gap: 36px; color: white; background: radial-gradient(circle at 78% 24%, rgba(240, 68, 82, .18), transparent 23%), linear-gradient(118deg, #1b1112 0%, #7f151d 58%, #a11c28 100%); border-radius: 26px; box-shadow: 0 24px 60px rgba(35, 12, 14, .16); }
        .hero::after { content: ""; position: absolute; width: 420px; height: 420px; right: 8%; bottom: -340px; border: 1px solid rgba(255,255,255,.1); border-radius: 50%; box-shadow: 0 0 0 34px rgba(255,255,255,.025), 0 0 0 70px rgba(255,255,255,.02); pointer-events: none; }
        .hero-copy, .hero-art { position: relative; z-index: 1; }
        .eyebrow { display: inline-flex; align-items: center; gap: 9px; color: #f08b91; text-transform: uppercase; letter-spacing: .15em; font-size: .7rem; font-weight: 800; }
        .eyebrow::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: var(--lime); box-shadow: 0 0 14px rgba(240, 68, 82, .75); }
        .hero h1 { max-width: 640px; margin: 18px 0 15px; font-size: clamp(2.4rem, 5.2vw, 4.45rem); line-height: .99; letter-spacing: -.065em; }
        .hero h1 span { color: var(--lime); }
        .hero .muted { max-width: 510px; margin: 0; color: #ded4d4; font-size: 1.02rem; line-height: 1.7; }
        .hero-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 28px; }
        .button { min-height: 46px; padding: 0 19px; display: inline-flex; align-items: center; justify-content: center; gap: 9px; border: 1px solid transparent; border-radius: 999px; cursor: pointer; font-size: .9rem; font-weight: 750; transition: transform .18s ease, background .18s ease, box-shadow .18s ease; }
        .button:hover { transform: translateY(-2px); }
        .button-primary { color: #1b1112; background: var(--lime); box-shadow: 0 8px 22px rgba(240, 68, 82, .2); }
        .button-primary:hover { background: #ff6873; }
        .button-quiet { color: white; border-color: rgba(255,255,255,.28); background: rgba(255,255,255,.06); }
        .button-quiet:hover { background: rgba(255,255,255,.13); }
        .button-dark { color: white; background: var(--forest); }
        .button-dark:hover { background: var(--forest-deep); }
        .hero-art { min-height: 220px; display: grid; place-items: center; }
        .hero-art::before { content: ""; position: absolute; width: min(100%, 350px); aspect-ratio: 1; border-radius: 50%; background: radial-gradient(circle, rgba(240,68,82,.2), rgba(240,68,82,.04) 46%, transparent 70%); }
        .hero-car { width: min(100%, 430px); filter: drop-shadow(0 22px 22px rgba(0,0,0,.2)); }
        .hero-note { position: absolute; right: 2px; bottom: 4px; padding: 12px 16px; border: 1px solid rgba(255,255,255,.14); border-radius: 14px; color: #e7dddd; background: rgba(25,12,13,.72); backdrop-filter: blur(12px); font-size: .72rem; letter-spacing: .04em; }
        .hero-note strong { display: block; margin-top: 3px; color: white; font-size: .92rem; letter-spacing: 0; }

        .spotlight { overflow: hidden; margin: 28px 0 0; display: grid; grid-template-columns: minmax(230px, .78fr) minmax(0, 1.55fr) auto; align-items: stretch; gap: 0; border: 1px solid #ead8d9; border-radius: 20px; background: linear-gradient(120deg, #26191b, #1b1718); transition: transform .2s ease, box-shadow .2s ease; }
        .spotlight:hover { transform: translateY(-2px); box-shadow: var(--shadow); }
        .spotlight-media { min-height: 205px; overflow: hidden; background: #211b1c; }
        .spotlight-media img { width: 100%; height: 100%; min-height: 205px; object-fit: cover; transition: transform .35s ease; }
        .spotlight:hover .spotlight-media img { transform: scale(1.035); }
        .spotlight-copy { padding: 24px 28px; align-self: center; }
        .spotlight h2 { margin: 11px 0 5px; font-size: 1.55rem; letter-spacing: -.04em; }
        .spotlight p { margin: 0; }
        .spotlight > .price { align-self: center; padding: 20px 28px 20px 12px; font-size: 1.5rem; }
        .page-intro + .spotlight { margin-bottom: 28px; }
        .badge { display: inline-flex; align-items: center; padding: 6px 10px; border-radius: 999px; color: #a11e2b; background: #f7e4e5; font-size: .72rem; font-weight: 800; letter-spacing: .015em; }
        .price { color: #9f1f2b; font-size: 1.45rem; font-weight: 850; letter-spacing: -.04em; white-space: nowrap; }

        .catalog { padding-top: 58px; }
        .page-intro { padding: 20px 0 30px; }
        .page-intro h1 { margin: 14px 0 9px; font-size: clamp(2.25rem, 5vw, 3.7rem); line-height: 1; letter-spacing: -.065em; }
        .page-intro p { max-width: 620px; margin: 0; color: var(--muted); font-size: 1rem; line-height: 1.7; }
        .section-heading { margin-bottom: 22px; display: flex; align-items: end; justify-content: space-between; gap: 18px; }
        .section-heading h2 { margin: 7px 0 0; font-size: clamp(1.55rem, 3vw, 2.1rem); letter-spacing: -.055em; }
        .section-heading p { margin: 0; color: var(--muted); font-size: .88rem; }
        .section-heading .eyebrow { color: #a11e2b; }
        .filters { margin: 0 0 18px; padding: 12px; display: grid; grid-template-columns: minmax(200px, 1.55fr) minmax(170px, .9fr) auto; gap: 10px; border: 1px solid var(--line); border-radius: 17px; background: var(--surface); box-shadow: 0 8px 28px rgba(35,12,14,.045); }
        .input { width: 100%; min-height: 46px; padding: 0 14px; border: 1px solid transparent; border-radius: 11px; outline: none; color: var(--ink); background: #282122; font-size: .88rem; transition: border-color .18s ease, box-shadow .18s ease, background .18s ease; }
        .input:focus { border-color: #d33b47; background: #211b1c; box-shadow: 0 0 0 3px rgba(211,59,71,.16); }
        .input::placeholder { color: #a99d9f; }
        .filters .button { border-radius: 11px; }
        .sort-controls { margin: 0 0 28px; display: flex; align-items: center; flex-wrap: wrap; gap: 9px; }
        .sort-label { margin-right: 3px; color: var(--muted); font-size: .84rem; font-weight: 700; }
        .button-sort { min-height: 42px; padding: 0 14px; border-color: var(--line); color: var(--ink); background: var(--surface); font-size: .82rem; }
        .button-sort:hover, .button-sort.is-active { border-color: var(--forest); color: white; background: var(--forest); }
        .results-count { color: var(--muted); font-size: .83rem; }

        .grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 20px; }
        .card { min-width: 0; overflow: hidden; border: 1px solid var(--line); border-radius: 18px; background: var(--surface); box-shadow: 0 5px 18px rgba(35,12,14,.045); transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease; }
        .card-link { display: block; height: 100%; }
        .card:hover { transform: translateY(-5px); border-color: #514144; box-shadow: var(--shadow); }
        .card-media { position: relative; overflow: hidden; aspect-ratio: 1.62; background: linear-gradient(135deg, #302728, #211b1c); }
        .card-media img { width: 100%; height: 100%; object-fit: cover; transition: transform .4s ease; }
        .card:hover .card-media img { transform: scale(1.035); }
        .card-media .badge { position: absolute; top: 13px; left: 13px; }
        .card-media .badge-unavailable { right: 13px; left: auto; color: #fff3f3; background: #70262d; }
        .card.is-unavailable .card-media img { filter: grayscale(.72); }
        .card-body { padding: 18px; }
        .vehicle-actions { padding: 0 18px 18px; display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .vehicle-actions .button { min-height: 42px; padding: 0 12px; font-size: .84rem; }
        .vehicle-actions .button:disabled { cursor: not-allowed; opacity: .55; transform: none; }
        .vehicle-actions-note { margin: -10px 18px 18px; color: var(--muted); font-size: .72rem; line-height: 1.4; }
        .vehicle-actions-note.is-sold-note { margin: 0; color: #f08b91; }
        .detail-content .vehicle-actions { margin-top: 12px; padding: 0; }
        .detail-content .vehicle-actions .button { min-height: 48px; font-size: .95rem; }
        .detail-content .vehicle-actions-note { margin: 7px 0 0; }
        .detail-toolbar + .spotlight { margin: 0 0 20px; grid-template-columns: 170px minmax(0, 1fr) auto; border-color: #49373a; border-radius: 18px; }
        .detail-toolbar + .spotlight .spotlight-media,
        .detail-toolbar + .spotlight .spotlight-media img { min-height: 148px; max-height: 148px; }
        .detail-toolbar + .spotlight .spotlight-copy { padding: 16px 20px; }
        .detail-toolbar + .spotlight h2 { margin: 8px 0 4px; font-size: 1.25rem; }
        .detail-toolbar + .spotlight > .price { padding: 16px 20px; font-size: 1.2rem; }
        .button-quiet-dark { color: var(--ink); border-color: #514144; background: #292223; }
        .button-quiet-dark:hover { background: #382d2f; }
        .card-title { margin: 0 0 8px; font-size: 1.13rem; letter-spacing: -.035em; }
        .card-title a:hover { color: #b4222f; }
        .card-meta { margin: 0; color: var(--muted); font-size: .82rem; }
        .card-bottom { margin-top: 17px; padding-top: 14px; display: flex; align-items: center; justify-content: space-between; gap: 10px; border-top: 1px solid #eee7e7; }
        .card-bottom .price { font-size: 1.1rem; }
        .card-arrow { width: 34px; height: 34px; display: grid; place-items: center; border-radius: 50%; color: var(--forest); background: #f6e7e8; font-size: 1rem; transition: color .18s ease, background .18s ease; }
        .card:hover .card-arrow { color: #1b1112; background: var(--lime); }
        .empty { padding: 42px 24px; border: 1px dashed #dbcfd0; border-radius: 18px; color: var(--muted); background: rgba(27,23,24,.8); text-align: center; }
        .empty strong { display: block; margin-bottom: 7px; color: var(--ink); font-size: 1.08rem; }
        .empty p { margin: 0; line-height: 1.6; }
        .pagination { margin-top: 26px; }
        .pagination-nav { padding: 14px; display: flex; align-items: center; justify-content: space-between; gap: 16px; border: 1px solid var(--line); border-radius: 16px; background: var(--surface); }
        .pagination-summary { margin: 0; color: var(--muted); font-size: .82rem; }
        .pagination-summary strong { color: var(--ink); }
        .pagination-links { display: flex; flex-wrap: wrap; align-items: center; justify-content: flex-end; gap: 6px; }
        .pagination-page, .pagination-control { min-width: 38px; min-height: 38px; padding: 0 11px; display: inline-flex; align-items: center; justify-content: center; border: 1px solid var(--line); border-radius: 10px; color: var(--ink); background: #211b1c; font-size: .83rem; font-weight: 700; transition: border-color .18s ease, background .18s ease, color .18s ease; }
        .pagination-control { padding: 0 13px; }
        .pagination-page:hover, .pagination-control:not(.is-disabled):hover { border-color: var(--forest); color: #fff; background: var(--forest); }
        .pagination-page.is-current { border-color: var(--lime); color: #1b1112; background: var(--lime); }
        .pagination-control.is-disabled { color: #75696b; background: #191516; cursor: not-allowed; }
        .pagination-ellipsis { min-width: 22px; color: var(--muted); text-align: center; }
        .contact-layout { display: grid; grid-template-columns: minmax(220px, .7fr) minmax(0, 1.3fr); align-items: start; gap: 22px; }
        .contact-info { padding: 28px; border: 1px solid var(--line); border-radius: 19px; background: radial-gradient(circle at 100% 0, rgba(240,68,82,.14), transparent 42%), var(--surface); }
        .contact-info h2 { margin: 16px 0 10px; font-size: 1.55rem; letter-spacing: -.04em; }
        .contact-info p { color: var(--muted); font-size: .9rem; line-height: 1.65; }
        .contact-note { margin-top: 28px; padding-top: 16px; border-top: 1px solid var(--line); font-size: .8rem !important; }
        .contact-form { min-width: 0; }
        .contact-admin-page { max-width: 1040px; margin: 0 auto; }
        .contact-admin-header { margin: 10px 0 28px; padding: clamp(22px, 4vw, 34px); display: flex; align-items: flex-end; justify-content: space-between; gap: 26px; border: 1px solid var(--line); border-radius: 22px; background: radial-gradient(circle at 100% 0, rgba(240,68,82,.14), transparent 38%), linear-gradient(135deg, #201a1b, #171314); }
        .contact-admin-copy { min-width: 0; }
        .contact-admin-copy h1 { margin: 13px 0 9px; font-size: clamp(2rem, 4.5vw, 3.25rem); line-height: 1; letter-spacing: -.065em; }
        .contact-admin-copy p { max-width: 580px; margin: 0; color: var(--muted); line-height: 1.65; }
        .contact-admin-tools { display: flex; flex: 0 0 auto; align-items: center; gap: 12px; }
        .contact-admin-count { padding: 10px 14px; border: 1px solid var(--line); border-radius: 999px; color: var(--muted); background: rgba(16,14,15,.55); font-size: .82rem; white-space: nowrap; }
        .contact-admin-count strong { margin-right: 3px; color: var(--ink); }
        .contact-admin-list { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        .contact-message { min-width: 0; padding: 22px; border: 1px solid var(--line); border-radius: 18px; background: linear-gradient(145deg, #1d191a, #171415); transition: border-color .18s ease, transform .18s ease, box-shadow .18s ease; }
        .contact-message:hover { transform: translateY(-2px); border-color: #594044; box-shadow: 0 16px 34px rgba(0,0,0,.18); }
        .contact-message-heading { display: flex; align-items: flex-start; justify-content: space-between; gap: 14px; }
        .contact-message-label { display: block; margin-bottom: 7px; color: #f08b91; font-size: .65rem; font-weight: 800; letter-spacing: .13em; text-transform: uppercase; }
        .contact-message-heading h2 { margin: 0; font-size: 1.12rem; line-height: 1.35; overflow-wrap: anywhere; }
        .contact-message time { flex: 0 0 auto; padding: 7px 9px; border: 1px solid var(--line); border-radius: 9px; color: var(--muted); background: rgba(16,14,15,.45); font-size: .7rem; white-space: nowrap; }
        .contact-message time span { margin-right: 3px; color: #f08b91; }
        .contact-message-sender { margin-top: 18px; padding-top: 16px; display: flex; align-items: center; gap: 11px; border-top: 1px solid var(--line); }
        .contact-message-avatar { width: 38px; height: 38px; flex: 0 0 38px; display: grid; place-items: center; border: 1px solid rgba(240,68,82,.24); border-radius: 12px; color: #ff9aa1; background: rgba(127,21,29,.28); font-weight: 800; }
        .contact-message-sender div { min-width: 0; display: grid; gap: 3px; }
        .contact-message-sender strong { font-size: .86rem; }
        .contact-message-sender a { color: var(--muted); font-size: .76rem; overflow-wrap: anywhere; }
        .contact-message-sender a:hover { color: #ff9aa1; }
        .contact-message-body { margin: 17px 0 0; padding: 15px; min-height: 74px; border-radius: 12px; color: #e5dcdd; background: rgba(12,10,11,.42); line-height: 1.65; white-space: pre-wrap; overflow-wrap: anywhere; }
        .contact-admin-empty { grid-column: 1 / -1; }

        .detail-toolbar { margin: 0 0 20px; display: flex; align-items: center; justify-content: space-between; gap: 16px; }
        .detail-back { display: inline-flex; align-items: center; gap: 9px; color: var(--muted); font-size: .88rem; font-weight: 700; transition: color .18s ease; }
        .detail-back span { font-size: 1.15rem; }
        .detail-back:hover { color: var(--ink); }
        .detail { overflow: hidden; display: grid; grid-template-columns: minmax(0, 1.05fr) minmax(0, .95fr); border: 1px solid var(--line); border-radius: 26px; background: linear-gradient(145deg, #201a1b, #171314); box-shadow: 0 26px 70px rgba(0,0,0,.28); }
        .detail-media { position: relative; align-self: start; height: clamp(430px, 48vw, 680px); background: radial-gradient(ellipse at 50% 45%, #423537, #211b1c 70%); }
        .detail-media::after { content: ""; position: absolute; inset: 45% 0 0; pointer-events: none; background: linear-gradient(transparent, rgba(12,9,10,.7)); }
        .detail-media img { width: 100%; height: 100%; object-fit: cover; }
        .detail-image-caption { position: absolute; z-index: 1; left: 24px; bottom: 22px; padding: 10px 14px; border: 1px solid rgba(255,255,255,.15); border-radius: 999px; color: #f7eeee; background: rgba(18,14,15,.6); backdrop-filter: blur(12px); font-size: .75rem; font-weight: 700; }
        .detail-image-caption span { padding: 0 4px; color: #ff727c; }
        .detail-content { min-width: 0; padding: clamp(28px, 3vw, 46px); align-self: start; }
        .detail-heading { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .detail-status { display: inline-flex; align-items: center; gap: 7px; color: #9fdbad; font-size: .75rem; font-weight: 750; }
        .detail-status > span { width: 7px; height: 7px; border-radius: 50%; background: #65c982; box-shadow: 0 0 10px rgba(101,201,130,.5); }
        .detail-status.is-sold { color: #e6b5b8; }
        .detail-status.is-sold > span { background: #d36b75; box-shadow: 0 0 10px rgba(211,107,117,.4); }
        .detail-kicker { margin: 22px 0 7px; color: #ff7b84; font-size: .7rem; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; }
        .detail-content h1 { margin: 0; font-size: clamp(2rem, 3.2vw, 3rem); line-height: 1.04; letter-spacing: -.055em; overflow-wrap: anywhere; }
        .detail-content h1 span { color: #c9bec0; }
        .detail-price-block { margin: 22px 0 0; padding: 16px 0 18px; border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); }
        .detail-label { display: block; color: #9d9092; font-size: .7rem; font-weight: 750; letter-spacing: .1em; text-transform: uppercase; }
        .detail-price-block .price { margin: 5px 0 0; color: #ff5966; font-size: clamp(1.9rem, 3vw, 2.45rem); }
        .detail-specs { margin: 14px 0 0; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
        .detail-spec { padding: 15px 16px; border: 1px solid #3a3032; border-radius: 14px; background: rgba(255,255,255,.035); }
        .detail-spec strong { display: block; margin-top: 7px; color: var(--ink); font-size: 1.02rem; }
        .detail-description-block { margin-top: 20px; }
        .detail-description-block h2 { margin: 0 0 8px; font-size: .94rem; letter-spacing: -.02em; }
        .detail-description { margin: 0; color: #bdb1b3; font-size: .88rem; line-height: 1.7; }
        .detail-contact { width: 100%; margin-top: 20px; justify-content: space-between; padding: 0 20px; border-radius: 13px; }
        .detail-contact span { font-size: 1.1rem; }
        .detail-contact-note { margin: 10px 0 0; color: #8f8385; font-size: .75rem; text-align: center; }
        .category-card { min-width: 0; min-height: 0; display: flex; flex-direction: column; }
        .category-card-media { flex: 0 0 auto; aspect-ratio: 2.05; }
        .category-card-media img { object-position: center 58%; }
        .category-card-content { flex: 1; padding: 16px 20px 0; }
        .category-card h2 { margin: 10px 0 7px; font-size: 1.28rem; letter-spacing: -.04em; }
        .category-card p { margin: 0 0 12px; color: var(--muted); line-height: 1.5; font-size: .86rem; overflow-wrap: anywhere; }
        .category-card > .button { width: calc(100% - 40px); min-height: 44px; margin: 0 20px 18px; }
        .category-cover { width: 100%; height: clamp(260px, 36vw, 420px); margin: 0 0 28px; border: 1px solid var(--line); border-radius: 22px; object-fit: cover; object-position: center 55%; }
        .upload-preview { width: min(100%, 420px); max-height: 260px; border: 1px solid var(--line); border-radius: 12px; object-fit: cover; }
        .empty .button { margin-top: 18px; }

        .management-actions { margin: 0 0 22px; display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }
        .management-actions.compact { margin: 0; justify-content: flex-end; }
        .auth-form { max-width: 720px; margin: 0 auto; }
        .auth-actions { margin: 24px 0 0; }
        .account-page { max-width: 1000px; margin: 8px auto 34px; }
        .account-panel { position: relative; isolation: isolate; overflow: hidden; padding: clamp(24px, 5vw, 48px); border: 1px solid #49373a; border-radius: 26px; background: radial-gradient(ellipse at 92% 0%, rgba(240,68,82,.16), transparent 36%), linear-gradient(145deg, #211a1b, #171314 72%); box-shadow: 0 26px 70px rgba(0,0,0,.28); }
        .account-panel::after { content: ""; position: absolute; z-index: -1; top: -142px; right: -98px; width: 330px; aspect-ratio: 1; border: 1px solid rgba(240,68,82,.13); border-radius: 50%; box-shadow: 0 0 0 28px rgba(240,68,82,.025), 0 0 0 58px rgba(240,68,82,.02); }
        .account-topline, .account-status, .account-identity, .account-section-heading, .account-footer { display: flex; align-items: center; justify-content: space-between; gap: 18px; }
        .account-status { justify-content: flex-start; padding: 8px 12px; border: 1px solid rgba(93,180,125,.22); border-radius: 999px; color: #a6d4b2; background: rgba(50,112,69,.12); font-size: .75rem; font-weight: 700; }
        .account-status span { width: 7px; height: 7px; border-radius: 50%; background: #63c784; box-shadow: 0 0 10px rgba(99,199,132,.55); }
        .account-identity { justify-content: flex-start; margin: 36px 0 30px; }
        .account-avatar { flex: 0 0 82px; width: 82px; height: 82px; display: grid; place-items: center; border: 1px solid rgba(255,255,255,.18); border-radius: 24px; color: #fff; background: linear-gradient(145deg, #f04452, #8b1721); box-shadow: 0 12px 30px rgba(240,68,82,.2), inset 0 1px 0 rgba(255,255,255,.18); font-size: 2.25rem; font-weight: 850; letter-spacing: -.06em; }
        .account-copy h1 { margin: 0 0 9px; font-size: clamp(2.2rem, 5vw, 3.55rem); line-height: 1; letter-spacing: -.065em; }
        .account-copy p { margin: 0; color: var(--muted); font-size: 1rem; line-height: 1.65; }
        .account-details { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
        .account-detail { min-width: 0; padding: 16px 18px; border: 1px solid rgba(255,255,255,.075); border-radius: 14px; background: rgba(255,255,255,.035); }
        .account-detail span, .account-detail strong { display: block; }
        .account-detail span { margin-bottom: 7px; color: #a99b9d; font-size: .72rem; font-weight: 750; letter-spacing: .09em; text-transform: uppercase; }
        .account-detail strong { overflow-wrap: anywhere; color: #f6eded; font-size: .93rem; font-weight: 700; }
        .account-section-heading { align-items: end; margin: 34px 0 15px; }
        .account-section-heading h2 { margin: 7px 0 0; font-size: 1.4rem; letter-spacing: -.04em; }
        .account-section-heading p { margin: 0 0 2px; color: var(--muted); font-size: .82rem; }
        .account-shortcuts { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
        .account-shortcut { min-width: 0; min-height: 82px; padding: 15px 17px; display: flex; align-items: center; gap: 13px; border: 1px solid #3a2e30; border-radius: 15px; background: rgba(255,255,255,.035); transition: transform .18s ease, border-color .18s ease, background .18s ease; }
        .account-shortcut:hover { transform: translateY(-2px); border-color: rgba(240,68,82,.55); background: rgba(240,68,82,.075); }
        .shortcut-icon { flex: 0 0 42px; width: 42px; height: 42px; display: grid; place-items: center; border: 1px solid rgba(240,68,82,.2); border-radius: 12px; color: #ff727c; background: rgba(240,68,82,.1); font-size: 1.2rem; }
        .shortcut-icon svg { width: 22px; height: 22px; }
        .shortcut-copy { min-width: 0; display: grid; gap: 5px; }
        .shortcut-copy strong { font-size: .9rem; }
        .shortcut-copy small { color: var(--muted); font-size: .74rem; line-height: 1.4; }
        .shortcut-arrow { margin-left: auto; color: #f04452; font-size: 1.05rem; }
        .account-footer { margin-top: 28px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,.09); }
        .account-footer > span { color: #95888a; font-size: .78rem; }
        .account-logout-button { padding: 10px 14px; display: inline-flex; align-items: center; gap: 10px; border: 1px solid #49373a; border-radius: 999px; color: #f0dfe1; background: #211a1b; cursor: pointer; font-size: .82rem; font-weight: 700; transition: border-color .18s ease, color .18s ease, background .18s ease; }
        .account-logout-button:hover { border-color: #a72a36; color: #fff; background: #381a1e; }
        .button-quiet-dark { color: var(--forest); border-color: #514144; background: var(--surface); }
        .button-quiet-dark:hover { background: #302728; }
        .button-danger { color: #ff9aa1; border-color: #653038; background: #321b1e; }
        .button-danger:hover { background: #fce6e7; }
        .management-list { overflow: hidden; border: 1px solid var(--line); border-radius: 17px; background: var(--surface); }
        .management-row { padding: 16px 19px; display: flex; align-items: center; justify-content: space-between; gap: 18px; border-bottom: 1px solid var(--line); }
        .management-row:last-child { border-bottom: 0; }
        .management-row > div:first-child { display: grid; gap: 5px; }
        .management-row > div:first-child strong { font-size: .98rem; }
        .management-row > div:first-child span { color: var(--muted); font-size: .83rem; }
        .request-status-form { display: flex; align-items: end; gap: 10px; min-width: min(100%, 330px); }
        .request-status-form .form-field { flex: 1; }
        .request-summary { margin: 24px 0 36px; display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; }
        .request-stat { min-width: 0; padding: 18px 20px; display: grid; gap: 7px; border: 1px solid var(--line); border-radius: 16px; background: linear-gradient(145deg, #211b1c, #191516); }
        .request-stat > span { color: #d3c5c7; font-size: .76rem; font-weight: 750; letter-spacing: .07em; text-transform: uppercase; }
        .request-stat strong { color: var(--ink); font-size: 1.8rem; line-height: 1; letter-spacing: -.05em; }
        .request-stat small { color: var(--muted); font-size: .76rem; }
        .request-stat.is-highlighted { border-color: rgba(240,68,82,.4); background: radial-gradient(circle at 100% 0, rgba(240,68,82,.18), transparent 55%), #211719; }
        .request-stat.is-highlighted strong { color: #ff707b; }
        .request-page-intro { padding-bottom: 4px; }
        .request-page-intro h1 { margin-top: 12px; }
        .request-list-heading { margin: 0 0 14px; display: flex; align-items: end; justify-content: space-between; gap: 16px; }
        .request-list-heading h2 { margin: 0 0 5px; font-size: 1.25rem; letter-spacing: -.035em; }
        .request-list-heading p { margin: 0; color: var(--muted); font-size: .84rem; }
        .request-list { display: grid; gap: 13px; }
        .request-card { min-width: 0; padding: 20px; display: grid; grid-template-columns: minmax(0, 1fr) 260px; align-items: center; gap: 24px; border: 1px solid var(--line); border-radius: 17px; background: linear-gradient(125deg, #1d191a, #191516); transition: border-color .18s ease, transform .18s ease; }
        .request-card:hover { border-color: #514144; transform: translateY(-1px); }
        .request-card-main { min-width: 0; }
        .request-card-title { display: flex; flex-wrap: wrap; align-items: center; gap: 9px; }
        .request-card-title h3 { margin: 0 5px 0 0; font-size: 1.08rem; letter-spacing: -.025em; }
        .request-type, .request-state { padding: 5px 9px; border-radius: 999px; font-size: .69rem; font-weight: 800; letter-spacing: .035em; text-transform: uppercase; }
        .request-type.is-purchase { color: #ffdadd; background: #58232a; }
        .request-type.is-reservation { color: #f8dfb6; background: #48351f; }
        .request-state { color: #d8d0d0; background: #342d2e; }
        .request-state.is-pendente { color: #ffe0a5; background: #49391f; }
        .request-state.is-contactado { color: #b9e3ff; background: #1e3948; }
        .request-state.is-concluido { color: #b7efc2; background: #1c3b27; }
        .request-state.is-recusado { color: #ffc1c4; background: #4b252a; }
        .request-card-meta { margin-top: 17px; display: grid; grid-template-columns: minmax(150px, 1.2fr) minmax(90px, .65fr) minmax(110px, .75fr); gap: 18px; }
        .request-card-meta > div { min-width: 0; display: grid; align-content: start; gap: 4px; }
        .request-card-meta > div > span { color: #938789; font-size: .68rem; font-weight: 750; letter-spacing: .07em; text-transform: uppercase; }
        .request-card-meta strong, .request-card-meta a { overflow-wrap: anywhere; color: #f0e8e9; font-size: .83rem; font-weight: 650; }
        .request-card-meta a { color: #f08b91; font-weight: 500; }
        .request-card-meta small { color: var(--muted); font-size: .75rem; }
        .request-vehicle-link { margin-top: 16px; display: inline-flex; align-items: center; gap: 7px; color: #ff7780; font-size: .78rem; font-weight: 750; }
        .request-vehicle-link:hover { color: #fff; }
        .request-vehicle-link.is-removed { color: var(--muted); }
        .request-status-form { min-width: 0; display: grid; align-items: end; gap: 10px; }
        .request-status-form .form-field { flex: initial; }
        .request-status-form .input { min-height: 44px; }
        .request-status-form .button { width: 100%; }
        .request-status-help { color: #9f9294; font-size: .7rem; line-height: 1.4; }
        .request-empty { margin-top: 4px; }
        .account-empty { margin-top: 12px; }
        .status-pill { padding: 6px 9px; border-radius: 999px; color: #a11e2b; background: #f7e4e5; font-size: .74rem; font-weight: 750; }
        .status-pill.status-sold { color: #6f272c; background: #f6e8e9; }
        .management-form { padding: clamp(20px, 4vw, 34px); border: 1px solid var(--line); border-radius: 19px; background: var(--surface); box-shadow: 0 8px 28px rgba(35,12,14,.045); }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
        .form-field { display: grid; align-content: start; gap: 8px; color: #e3d9da; font-size: .87rem; font-weight: 700; }
        .form-field small { color: var(--muted); font-size: .76rem; font-weight: 450; line-height: 1.5; }
        .form-field textarea { min-height: 130px; padding-top: 12px; resize: vertical; }
        .form-wide { grid-column: 1 / -1; }
        .checkbox-field { display: flex; align-items: center; gap: 9px; color: #e3d9da; font-size: .88rem; }
        .checkbox-field input { width: 17px; height: 17px; accent-color: var(--forest); }
        .notice { margin: 0 0 18px; padding: 15px 17px; border-radius: 13px; font-size: .88rem; line-height: 1.55; }
        .notice ul { margin: 7px 0 0; padding-left: 20px; }
        .notice-success { color: #26613b; border: 1px solid #d5e8d9; background: #edf7ef; }
        .notice-error { color: #ff9aa1; border: 1px solid #653038; background: #321b1e; }

        .site-footer { border-top: 1px solid var(--line); background: var(--surface); }
        .footer-inner { width: min(1180px, 100% - 48px); min-height: 84px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 20px; color: var(--muted); font-size: .8rem; }
        .footer-brand { color: var(--ink); font-weight: 800; letter-spacing: -.03em; }
        .footer-brand span { color: #cf2635; }

        @media (max-width: 900px) {
            .hero { grid-template-columns: 1fr .7fr; gap: 12px; }
            .hero-art { min-height: 180px; }
            .grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .page-intro + .spotlight { grid-template-columns: minmax(180px, .75fr) minmax(0, 1.25fr); }
            .page-intro + .spotlight > .price { grid-column: 2; justify-self: start; padding: 0 28px 22px; }
            .page-intro + .spotlight .spotlight-copy { padding-bottom: 12px; }
            .filters { grid-template-columns: 1fr 1fr; }
            .filters .search { grid-column: 1 / -1; }
            .detail { grid-template-columns: minmax(0, 1fr) minmax(290px, .95fr); }
            .detail-media { height: clamp(390px, 52vw, 560px); }
            .detail-content { padding: 28px; }
            .request-summary { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .request-card { grid-template-columns: minmax(0, 1fr) 220px; gap: 18px; }
            .request-card-meta { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 760px) {
            .detail { grid-template-columns: 1fr; }
            .detail-media { height: clamp(300px, 54vw, 460px); }
            .detail-content { padding: clamp(24px, 5vw, 38px); }
        }
        @media (max-width: 640px) {
            .page-intro + .spotlight { grid-template-columns: 1fr; }
            .page-intro + .spotlight > .price { grid-column: 1; padding: 0 20px 20px; }
            .detail-toolbar + .spotlight { grid-template-columns: 1fr; }
            .detail-toolbar + .spotlight .spotlight-media,
            .detail-toolbar + .spotlight .spotlight-media img { min-height: 165px; max-height: 165px; }
            .detail-toolbar + .spotlight .spotlight-copy { padding: 17px 18px 6px; }
            .detail-toolbar + .spotlight > .price { justify-self: start; padding: 8px 18px 16px; }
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
            .spotlight { grid-template-columns: 1fr; }
            .spotlight-media, .spotlight-media img { min-height: 210px; max-height: 260px; }
            .spotlight-copy { padding: 20px 20px 8px; }
            .spotlight > .price { justify-self: start; padding: 10px 20px 20px; font-size: 1.3rem; }
            .catalog { padding-top: 42px; }
            .section-heading { align-items: flex-start; flex-direction: column; }
            .filters { grid-template-columns: 1fr; padding: 10px; }
            .filters .search { grid-column: auto; }
            .filters .button { width: 100%; }
            .sort-label { width: 100%; }
            .button-sort { flex: 1 1 calc(50% - 9px); padding: 0 10px; }
            .pagination-nav { align-items: flex-start; flex-direction: column; }
            .pagination-links { justify-content: flex-start; }
            .contact-admin-header { align-items: stretch; flex-direction: column; gap: 20px; }
            .contact-admin-tools { justify-content: space-between; flex-wrap: wrap; }
            .contact-admin-list { grid-template-columns: 1fr; }
            .contact-layout { grid-template-columns: 1fr; }
            .contact-info { padding: 22px; }
            .contact-message-heading { flex-direction: column; gap: 8px; }
            .grid { grid-template-columns: 1fr; gap: 15px; }
            .card-media { aspect-ratio: 1.75; }
            .detail-toolbar { align-items: flex-start; flex-direction: column; }
            .detail { grid-template-columns: 1fr; border-radius: 20px; }
            .detail-media { height: clamp(250px, 68vw, 380px); }
            .detail-content { padding: 25px 21px 28px; }
            .detail-kicker { margin-top: 23px; }
            .detail-content h1 { font-size: clamp(2rem, 10vw, 2.8rem); }
            .detail-specs { gap: 8px; }
            .detail-spec { padding: 13px 12px; }
            .management-row { align-items: flex-start; flex-direction: column; }
            .request-status-form { width: 100%; min-width: 0; align-items: stretch; flex-direction: column; }
            .management-actions.compact { justify-content: flex-start; }
            .account-page { margin: 0 auto 20px; }
            .account-panel { border-radius: 20px; }
            .account-identity { align-items: flex-start; gap: 15px; margin: 28px 0 22px; }
            .account-avatar { flex-basis: 60px; width: 60px; height: 60px; border-radius: 18px; font-size: 1.7rem; }
            .account-copy h1 { font-size: clamp(2rem, 9vw, 2.8rem); }
            .account-copy p { font-size: .9rem; }
            .account-details, .account-shortcuts { grid-template-columns: 1fr; }
            .account-section-heading { align-items: flex-start; flex-direction: column; gap: 6px; }
            .account-footer { align-items: flex-start; flex-direction: column; }
            .form-grid { grid-template-columns: 1fr; }
            .form-wide { grid-column: auto; }
            .footer-inner { min-height: 76px; align-items: flex-start; justify-content: center; flex-direction: column; gap: 5px; padding: 15px 0; }
            .request-summary { gap: 8px; margin: 18px 0 28px; }
            .request-stat { padding: 14px; }
            .request-stat strong { font-size: 1.5rem; }
            .request-list-heading { align-items: flex-start; flex-direction: column; }
            .request-card { padding: 16px; grid-template-columns: 1fr; gap: 18px; }
            .request-card-meta { margin-top: 14px; gap: 12px; }
            .request-card-title h3 { width: 100%; }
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
                <a href="{{ route('contactos.index') }}">Contactos</a>
                @auth
                    <a href="{{ route('conta') }}">A minha conta</a>
                    @if(auth()->user()->is_admin)
                        <a href="{{ route('gestao.veiculos.index') }}">Gestão</a>
                    @endif
                @else
                    <a href="{{ route('login') }}">Entrar</a>
                @endauth
            </div>
            @guest
                <a class="nav-cta" href="{{ route('registo') }}">Criar conta</a>
            @else
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="nav-cta" type="submit">Sair</button>
                </form>
            @endguest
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
