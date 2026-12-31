<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="themeManager()" x-init="initTheme()" :class="{ 'dark': isDark }">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Auto-École AE-FAGARU | Formation & Excellence')</title>
  <link rel="icon" href="{{ asset('images/logo_fagaru.png') }}" type="image/x-icon">
  <meta name="description" content="@yield('meta_description', 'Auto-École AE-FAGARU – Formation de conduite premium, sécurité, excellence et réussite garantie.')">
  <meta name="robots" content="index, follow">
  <meta name="theme-color" content="#080c14">
  <meta property="og:type" content="website">
  <meta property="og:title" content="@yield('title')">
  <meta property="og:description" content="@yield('meta_description')">
  <meta property="og:image" content="{{ asset('images/og-cover.jpg') }}">
  <meta property="og:url" content="{{ url()->current() }}">
  <meta name="twitter:card" content="summary_large_image">

  <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
  <link rel="dns-prefetch" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;0,9..144,600;0,9..144,700;1,9..144,400&family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap">

  @livewireScripts
  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <style>
  /* ══════════ AE-FAGARU Layout v5 — Aurora + Responsive Navbar ══════════ */
  :root {
    --red:#c0253b; --red2:#e63950; --gold:#b8923a; --gold2:#d4aa55; --gold3:#f4d03f;
    --ink:#070b12; --ink2:#0d1520; --ink3:#141e2e; --ink4:#1c2a3c;
    --line:rgba(255,255,255,.08); --line2:rgba(255,255,255,.12);
    --fog:rgba(255,255,255,.06); --fog2:rgba(255,255,255,.1); --fog3:rgba(255,255,255,.14);
    --text:rgba(255,255,255,.88); --muted:rgba(255,255,255,.4); --muted2:rgba(255,255,255,.58);
    --sans:'Inter',-apple-system,sans-serif; --serif:'Fraunces',Georgia,serif; --mono:'JetBrains Mono',monospace;
    --ease-out:cubic-bezier(.16,1,.3,1); --ease-spring:cubic-bezier(.34,1.56,.64,1); --ease-smooth:cubic-bezier(.4,0,.2,1);
    --shadow-sm:0 2px 8px rgba(0,0,0,.3); --shadow-md:0 8px 24px rgba(0,0,0,.4);
    --shadow-lg:0 16px 48px rgba(0,0,0,.5); --shadow-xl:0 24px 64px rgba(0,0,0,.6);
    --shadow-gold:0 12px 40px rgba(212,170,85,.25);
  }
  html:not(.dark) {
    --page-bg:#f8f9fc; --page-text:#1a2236; --page-muted:#718096;
    --shadow-sm:0 2px 8px rgba(0,0,0,.08); --shadow-md:0 8px 24px rgba(0,0,0,.12);
    --shadow-lg:0 16px 48px rgba(0,0,0,.16); --shadow-gold:0 12px 40px rgba(184,146,58,.2);
  }
  *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
  html{scroll-behavior:smooth}
  body{font-family:var(--sans);background:var(--page-bg,var(--ink));color:var(--page-text,var(--text));-webkit-font-smoothing:antialiased;overflow-x:hidden;transition:background .4s var(--ease-smooth),color .4s var(--ease-smooth)}
  body.nav-open{overflow:hidden}
  html:not(.dark) .aurora-bg, html:not(.dark) .grid-pattern{opacity:.15}
  a{text-decoration:none;color:inherit}
  [x-cloak]{display:none!important}

  /* Aurora */
  .aurora-bg{position:fixed;inset:0;z-index:0;pointer-events:none;overflow:hidden}
  .aurora-orb{position:absolute;border-radius:50%;filter:blur(120px);opacity:.35;animation:auroraFloat 30s ease-in-out infinite}
  .aurora-orb-1{width:800px;height:800px;top:-300px;right:-200px;background:radial-gradient(circle,rgba(192,37,59,.12) 0%,transparent 70%);animation-duration:35s}
  .aurora-orb-2{width:600px;height:600px;bottom:-200px;left:-150px;background:radial-gradient(circle,rgba(184,146,58,.1) 0%,transparent 70%);animation-duration:28s;animation-delay:-10s}
  .aurora-orb-3{width:500px;height:500px;top:40%;left:50%;background:radial-gradient(circle,rgba(59,130,246,.08) 0%,transparent 70%);animation-duration:32s;animation-delay:-5s}
  @keyframes auroraFloat{0%,100%{transform:translate(0,0) scale(1)}33%{transform:translate(50px,-50px) scale(1.15)}66%{transform:translate(-40px,40px) scale(.9)}}
  .grid-pattern{position:fixed;inset:0;z-index:0;pointer-events:none;background-image:radial-gradient(circle,rgba(212,170,85,.04) 1px,transparent 1px);background-size:40px 40px;mask-image:radial-gradient(ellipse 70% 50% at 50% 30%,#000 20%,transparent 100%)}
  html:not(.dark) .grid-pattern{background-image:radial-gradient(circle,rgba(0,0,0,.04) 1px,transparent 1px)}

  /* ══════════ TOPBAR ══════════ */
  .topbar{position:fixed;top:0;left:0;right:0;z-index:60;height:48px;background:var(--ink2);border-bottom:1px solid var(--line);overflow:hidden}
  html:not(.dark) .topbar{background:#0d1520;border-bottom-color:rgba(255,255,255,.08)}
  .topbar::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,transparent 0%,var(--red) 20%,var(--gold) 50%,var(--red2) 80%,transparent 100%);background-size:200% 100%;animation:shimmer 3s linear infinite}
  @keyframes shimmer{0%{background-position:200% 0}100%{background-position:-200% 0}}
  .topbar-in{max-width:1400px;margin:0 auto;padding:0 32px;height:100%;display:flex;align-items:center;justify-content:space-between;position:relative;z-index:1;gap:16px}
  .tb-left{display:flex;align-items:center;gap:24px;min-width:0}
  .tb-link{display:flex;align-items:center;gap:8px;font-size:13px;font-weight:500;color:rgba(255,255,255,.6);transition:all .2s var(--ease-smooth);position:relative;white-space:nowrap}
  .tb-link::after{content:'';position:absolute;bottom:-4px;left:0;width:0;height:1px;background:var(--gold);transition:width .3s var(--ease-out)}
  .tb-link:hover{color:rgba(255,255,255,.9);transform:translateY(-1px)}
  .tb-link:hover::after{width:100%}
  .tb-link svg{width:14px;height:14px;flex-shrink:0;transition:transform .2s var(--ease-spring)}
  .tb-link:hover svg{transform:scale(1.15) rotate(-5deg)}
  .tb-sep{width:1px;height:20px;background:var(--line);margin:0 4px;flex-shrink:0}
  .tb-right{display:flex;align-items:center;gap:14px;flex-shrink:0}
  .tb-social{width:32px;height:32px;display:flex;align-items:center;justify-content:center;font-size:14px;color:rgba(255,255,255,.5);border-radius:8px;transition:all .25s var(--ease-spring);position:relative;overflow:hidden;flex-shrink:0}
  .tb-social::before{content:'';position:absolute;inset:0;background:var(--gold);opacity:0;transition:opacity .2s}
  .tb-social:hover{color:#0a0a0f;transform:translateY(-2px) scale(1.1)}
  .tb-social:hover::before{opacity:1}
  .tb-social>*{position:relative;z-index:1}

  /* ══════════ NAVBAR ══════════ */
  .navbar{position:fixed;top:48px;left:0;right:0;z-index:50;height:72px;background:rgba(8,12,22,.85);backdrop-filter:blur(32px) saturate(180%);-webkit-backdrop-filter:blur(32px) saturate(180%);border-bottom:1px solid var(--line);transition:all .4s var(--ease-smooth)}
  html:not(.dark) .navbar{background:rgba(255,255,255,.92);border-bottom:1px solid rgba(0,0,0,.08)}
  .navbar.scrolled{background:rgba(8,12,22,.98);box-shadow:var(--shadow-lg);border-bottom-color:rgba(255,255,255,.1)}
  html:not(.dark) .navbar.scrolled{background:rgba(255,255,255,.98);border-bottom-color:rgba(0,0,0,.12)}
  .navbar::after{content:'';position:absolute;bottom:-1px;left:0;right:0;height:1px;background:linear-gradient(90deg,transparent,var(--gold),transparent);opacity:0;transition:opacity .4s var(--ease-smooth)}
  .navbar.scrolled::after{opacity:.6}
  .nav-in{max-width:1400px;margin:0 auto;padding:0 32px;height:100%;display:flex;align-items:center;justify-content:space-between;gap:24px}

  .logo{display:flex;align-items:center;gap:12px;flex-shrink:0;cursor:pointer;transition:transform .3s var(--ease-spring)}
  .logo:hover{transform:scale(1.03)}
  .logo-box{position:relative;width:44px;height:44px;border-radius:12px;overflow:hidden;flex-shrink:0;box-shadow:var(--shadow-sm);transition:all .3s var(--ease-spring)}
  .logo:hover .logo-box{box-shadow:var(--shadow-gold);transform:rotate(4deg)}
  .logo-box::before{content:'';position:absolute;inset:0;background:linear-gradient(135deg,var(--red) 0%,#7c1525 50%,var(--gold) 100%)}
  .logo-box-inner{position:relative;z-index:1;width:100%;height:100%;display:flex;align-items:center;justify-content:center}
  .logo-box-inner svg{width:20px;height:20px;color:#fff;transition:transform .3s var(--ease-spring)}
  .logo:hover .logo-box-inner svg{transform:scale(1.15)}
  .logo-text{display:flex;flex-direction:column;gap:2px}
  .logo-name{font-family:var(--serif);font-size:19px;font-weight:700;color:#fff;letter-spacing:-.02em;line-height:1.1;white-space:nowrap}
  html:not(.dark) .logo-name{color:#111827}
  .logo-name em{font-style:italic;color:var(--gold2);font-weight:400}
  .logo-sub{font-size:10px;font-weight:600;text-transform:uppercase;letter-spacing:.16em;color:rgba(255,255,255,.35)}
  html:not(.dark) .logo-sub{color:rgba(0,0,0,.4)}

  .nav-center{display:flex;align-items:center;gap:4px;flex:1;justify-content:center;min-width:0}

  .nl{position:relative;display:flex;align-items:center;gap:8px;padding:10px 18px;border-radius:12px;font-size:14.5px;font-weight:600;color:rgba(255,255,255,.65);background:none;border:none;cursor:pointer;transition:all .25s var(--ease-smooth);white-space:nowrap}
  .nl svg{width:15px;height:15px;flex-shrink:0;transition:transform .25s var(--ease-spring)}
  .nl::before{content:'';position:absolute;inset:0;border-radius:12px;background:var(--fog);opacity:0;transition:opacity .25s}
  .nl:hover{color:#fff}
  .nl:hover::before{opacity:1}
  .nl:hover svg{transform:scale(1.1) rotate(-5deg)}
  .nl.active{color:#fff;background:var(--fog)}
  .nl.active::after{content:'';position:absolute;bottom:6px;left:50%;transform:translateX(-50%);width:20px;height:3px;border-radius:3px;background:linear-gradient(90deg,var(--red),var(--gold))}
  .nl>*{position:relative;z-index:1}
  html:not(.dark) .nl{color:rgba(17,24,39,.6)}
  html:not(.dark) .nl:hover{color:#111827}
  html:not(.dark) .nl.active{color:#111827}

  .dash-pill{display:inline-flex;align-items:center;gap:8px;padding:9px 18px;border-radius:12px;font-size:13.5px;font-weight:700;border:1.5px solid;cursor:pointer;transition:all .3s var(--ease-spring);white-space:nowrap;position:relative;overflow:hidden}
  .dash-pill::before{content:'';position:absolute;inset:0;background:linear-gradient(135deg,transparent,rgba(255,255,255,.2),transparent);transform:translateX(-100%);transition:transform .5s}
  .dash-pill:hover{transform:translateY(-2px);box-shadow:var(--shadow-md)}
  .dash-pill:hover::before{transform:translateX(100%)}
  .dash-pill svg{width:14px;height:14px;flex-shrink:0}
  html:not(.dark) .dash-pill{filter:brightness(.92) saturate(1.15)}

  /* Dropdowns */
  .drop-wrap{position:relative}
  .drop-panel{position:absolute;top:calc(100% + 14px);left:50%;transform:translateX(-50%);background:rgba(11,17,30,.98);backdrop-filter:blur(32px);border:1px solid rgba(255,255,255,.12);border-radius:20px;overflow:hidden;box-shadow:var(--shadow-xl),0 0 0 1px rgba(255,255,255,.04);padding:8px}
  html:not(.dark) .drop-panel{background:rgba(255,255,255,.98);border-color:rgba(0,0,0,.12);box-shadow:var(--shadow-xl)}
  .drop-panel::before{content:"";position:absolute;top:0;left:0;right:0;height:1px;background:linear-gradient(90deg,transparent,rgba(255,255,255,.15),transparent)}
  .drop-panel::after{content:"";position:absolute;top:-6px;left:50%;transform:translateX(-50%) rotate(45deg);width:12px;height:12px;background:rgba(11,17,30,.98);border-top:1px solid rgba(255,255,255,.12);border-left:1px solid rgba(255,255,255,.12)}
  html:not(.dark) .drop-panel::after{background:rgba(255,255,255,.98);border-color:rgba(0,0,0,.12)}
  .drop-panel.drop-right{left:auto;right:0;transform:none}
  .drop-panel.drop-right::after{left:auto;right:18px;transform:rotate(45deg)}

  .di{display:flex;align-items:center;gap:12px;padding:12px 16px;border-radius:12px;font-size:14px;font-weight:500;color:rgba(255,255,255,.7);transition:all .2s var(--ease-smooth);cursor:pointer;background:none;border:none;width:100%;text-align:left;font-family:var(--sans)}
  .di:hover{background:var(--fog);color:#fff;transform:translateX(4px)}
  .di:hover .di-arr{opacity:1;transform:translateX(4px)}
  html:not(.dark) .di{color:rgba(17,24,39,.7)}
  html:not(.dark) .di:hover{background:rgba(0,0,0,.05);color:#111827}
  .di-ic{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:13px;color:#fff;transition:transform .25s var(--ease-spring)}
  .di:hover .di-ic{transform:scale(1.1) rotate(-6deg)}
  .di-label{flex:1}
  .di-arr{font-size:12px;color:rgba(255,255,255,.3);opacity:0;transition:all .2s var(--ease-smooth)}
  html:not(.dark) .di-arr{color:rgba(0,0,0,.3)}
  .di-sep{height:1px;background:var(--line);margin:6px 8px}
  html:not(.dark) .di-sep{background:rgba(0,0,0,.08)}

  /* Services panel */
  .services-trigger{gap:8px;padding-right:16px}
  .services-panel{width:min(760px,calc(100vw - 48px));max-height:min(80vh,calc(100vh - 150px));padding:0;border-radius:28px;overflow:hidden;overscroll-behavior:contain}
  .services-panel::before{background:linear-gradient(90deg,rgba(212,170,85,.08),rgba(212,170,85,.5),rgba(192,37,59,.3),transparent)}
  .services-panel-inner{padding:16px;max-height:min(80vh,calc(100vh - 150px));overflow-y:auto;overscroll-behavior:contain;scrollbar-gutter:stable}
  .services-panel-inner::-webkit-scrollbar{width:8px}
  .services-panel-inner::-webkit-scrollbar-thumb{background:rgba(212,170,85,.3);border-radius:999px}
  .services-panel-inner::-webkit-scrollbar-track{background:transparent}
  .services-head{display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:10px 10px 16px}
  .services-kicker{display:inline-flex;align-items:center;gap:8px;margin-bottom:10px;font-size:10px;font-weight:800;letter-spacing:.22em;text-transform:uppercase;color:var(--gold2)}
  .services-kicker::before{content:"";width:22px;height:1px;background:linear-gradient(90deg,transparent,var(--gold2))}
  .services-title{margin:0 0 6px;font-family:var(--serif);font-size:28px;line-height:1.05;letter-spacing:-.03em;color:#fff}
  .services-subtitle{margin:0;max-width:430px;font-size:13.5px;line-height:1.6;color:rgba(255,255,255,.6)}
  .services-chip{display:inline-flex;align-items:center;gap:8px;padding:10px 14px;border-radius:999px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.08);font-size:11px;font-weight:700;color:rgba(255,255,255,.72);white-space:nowrap}
  .services-chip svg{width:13px;height:13px;color:var(--gold2)}
  .services-feature{display:flex;align-items:center;gap:16px;margin:0 10px 14px;padding:16px 18px;border-radius:20px;background:linear-gradient(135deg,rgba(212,170,85,.16),rgba(192,37,59,.14)),rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);transition:transform .18s ease,box-shadow .18s ease}
  .services-feature:hover{transform:translateY(-2px);box-shadow:0 18px 36px rgba(0,0,0,.24)}
  .services-feature-icon,.service-card-icon{display:flex;align-items:center;justify-content:center;color:#fff;flex-shrink:0}
  .services-feature-icon{width:50px;height:50px;border-radius:16px;font-size:18px}
  .services-feature-copy,.service-card-copy{min-width:0;flex:1}
  .services-feature-label{display:flex;align-items:center;gap:10px;margin-bottom:6px;font-size:15px;font-weight:700;color:#fff}
  .services-feature-desc,.service-card-desc{margin:0;line-height:1.55;color:rgba(255,255,255,.6)}
  .services-feature-desc{font-size:12.5px}
  .services-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;padding:0 10px 10px}
  .services-group{padding:12px;border-radius:20px;background:rgba(255,255,255,.035);border:1px solid rgba(255,255,255,.06)}
  .services-group-title{margin:0 0 10px;font-size:10.5px;font-weight:800;letter-spacing:.18em;text-transform:uppercase;color:rgba(255,255,255,.4)}
  .service-card-shell{border-radius:18px;border:1px solid rgba(255,255,255,.06);background:linear-gradient(180deg,rgba(255,255,255,.04),rgba(255,255,255,.025));overflow:hidden;transition:all .18s ease}
  .service-card-shell:hover{transform:translateY(-2px);border-color:rgba(212,170,85,.2);box-shadow:0 16px 32px rgba(0,0,0,.18)}
  .service-card{display:flex;align-items:flex-start;gap:12px;padding:14px;transition:all .16s ease}
  .service-card:hover{background:rgba(255,255,255,.04)}
  .service-card-icon{width:42px;height:42px;border-radius:14px;font-size:15px}
  .service-card-top{display:flex;align-items:center;gap:8px;margin-bottom:5px}
  .service-card-title{font-size:13.5px;font-weight:700;color:#fff;line-height:1.3}
  .service-card-desc{font-size:12.25px}
  .service-badge{display:inline-flex;align-items:center;padding:4px 8px;border-radius:999px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.07);font-size:9px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:rgba(255,255,255,.68);white-space:nowrap}
  .service-card-arrow{align-self:center;font-size:13px;color:rgba(255,255,255,.26);transition:all .16s ease}
  .service-card:hover .service-card-arrow{transform:translateX(3px);color:rgba(255,255,255,.72)}
  .service-subtoggle{display:flex;align-items:center;gap:10px;width:100%;padding:10px 12px;border:none;border-top:1px solid rgba(255,255,255,.06);background:rgba(255,255,255,.03);color:rgba(255,255,255,.76);font:inherit;cursor:pointer;transition:all .16s ease}
  .service-subtoggle:hover{background:rgba(255,255,255,.06);color:#fff}
  .service-subtoggle-label{display:flex;align-items:center;gap:8px;font-size:11.5px;font-weight:700;letter-spacing:.08em;text-transform:uppercase}
  .service-subtoggle-label svg{width:12px;height:12px;transition:transform .18s ease}
  .service-subcount{display:inline-flex;align-items:center;justify-content:center;min-width:22px;height:22px;padding:0 7px;border-radius:999px;background:rgba(212,170,85,.14);border:1px solid rgba(212,170,85,.22);color:var(--gold2);font-size:10px;font-weight:800}
  .service-sublinks{display:grid;gap:8px;padding:12px;border-top:1px solid rgba(255,255,255,.06);background:linear-gradient(180deg,rgba(255,255,255,.035),rgba(255,255,255,.02))}
  .service-sublink{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;padding:10px 12px;border-radius:14px;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.05);transition:all .16s ease}
  .service-sublink:hover{background:rgba(255,255,255,.08);border-color:rgba(212,170,85,.18)}
  .service-sublink-copy{min-width:0}
  .service-sublink-title{display:block;margin-bottom:3px;font-size:12px;font-weight:700;color:#fff}
  .service-sublink-desc{margin:0;font-size:11.5px;line-height:1.45;color:rgba(255,255,255,.56)}
  .service-sublink-arrow{font-size:12px;color:rgba(255,255,255,.28)}
  .service-sublink:hover .service-sublink-arrow{transform:translateX(2px);color:rgba(255,255,255,.75)}
  .services-all-toggle{display:flex;align-items:center;justify-content:space-between;gap:14px;width:calc(100% - 20px);margin:2px 10px 14px;padding:13px 16px;border-radius:18px;border:1px solid rgba(255,255,255,.08);background:linear-gradient(135deg,rgba(212,170,85,.09),rgba(255,255,255,.03));color:#fff;font:inherit;cursor:pointer;transition:all .18s ease}
  .services-all-toggle:hover{background:linear-gradient(135deg,rgba(212,170,85,.14),rgba(255,255,255,.05));border-color:rgba(212,170,85,.22)}
  .services-all-toggle-main{display:flex;align-items:center;gap:12px;min-width:0}
  .services-all-toggle-ic{width:38px;height:38px;border-radius:13px;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,rgba(212,170,85,.28),rgba(192,37,59,.24));color:#fff;flex-shrink:0}
  .services-all-toggle-copy strong{display:block;font-size:13px;font-weight:800}
  .services-all-toggle-copy span{display:block;margin-top:2px;font-size:11.5px;color:rgba(255,255,255,.58)}
  .services-all-toggle-meta{display:flex;align-items:center;gap:10px;flex-shrink:0}
  .services-all-toggle-meta svg{width:14px;height:14px;transition:transform .18s ease}
  .services-all-panel{display:grid;gap:12px;margin:0 10px 14px;padding:14px;border-radius:20px;border:1px solid rgba(255,255,255,.07);background:rgba(255,255,255,.03)}
  .services-all-grid{display:grid;grid-template-columns:1fr;gap:12px}
  .services-all-group{padding:14px;border-radius:18px;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.05)}
  .services-all-group-head{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:10px}
  .services-all-group-title{font-size:12px;font-weight:800;color:#fff}
  .services-all-links{display:grid;gap:8px}
  .services-all-link{display:flex;align-items:flex-start;justify-content:space-between;gap:10px;padding:10px 12px;border-radius:14px;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.05);transition:all .16s ease}
  .services-all-link:hover{background:rgba(255,255,255,.08);border-color:rgba(212,170,85,.18)}
  .services-all-link-copy{min-width:0}
  .services-all-link-title{display:block;margin-bottom:3px;font-size:12px;font-weight:700;color:#fff}
  .services-all-link-desc{margin:0;font-size:11.5px;line-height:1.45;color:rgba(255,255,255,.56)}
  .services-all-link-arrow{font-size:12px;color:rgba(255,255,255,.28)}
  .services-foot{display:flex;align-items:center;justify-content:space-between;gap:14px;padding:10px 14px 14px;font-size:11.5px;color:rgba(255,255,255,.42)}
  .services-foot span:last-child{color:var(--gold2);font-weight:700}
  html:not(.dark) .services-title,html:not(.dark) .services-feature-label,html:not(.dark) .service-card-title,html:not(.dark) .service-sublink-title{color:#111827}
  html:not(.dark) .services-subtitle,html:not(.dark) .services-feature-desc,html:not(.dark) .service-card-desc,html:not(.dark) .services-foot,html:not(.dark) .services-group-title,html:not(.dark) .service-sublink-desc{color:rgba(17,24,39,.58)}
  html:not(.dark) .services-chip,html:not(.dark) .service-badge{background:rgba(17,24,39,.04);border-color:rgba(17,24,39,.08);color:rgba(17,24,39,.72)}
  html:not(.dark) .services-feature{background:linear-gradient(135deg,rgba(212,170,85,.12),rgba(192,37,59,.08)),rgba(17,24,39,.015);border-color:rgba(17,24,39,.08)}
  html:not(.dark) .service-card-shell{background:linear-gradient(180deg,rgba(255,255,255,.92),rgba(255,255,255,.78));border-color:rgba(17,24,39,.05)}
  html:not(.dark) .service-card:hover{background:#fff}
  html:not(.dark) .service-subtoggle{background:rgba(17,24,39,.025);border-top-color:rgba(17,24,39,.06);color:rgba(17,24,39,.72)}
  html:not(.dark) .service-sublinks{background:linear-gradient(180deg,rgba(17,24,39,.015),rgba(17,24,39,.01));border-top-color:rgba(17,24,39,.06)}
  html:not(.dark) .service-sublink{background:rgba(255,255,255,.88);border-color:rgba(17,24,39,.05)}
  html:not(.dark) .services-all-toggle{background:linear-gradient(135deg,rgba(184,146,58,.12),rgba(17,24,39,.02));border-color:rgba(17,24,39,.06);color:#111827}
  html:not(.dark) .services-all-panel{background:rgba(17,24,39,.015);border-color:rgba(17,24,39,.06)}
  html:not(.dark) .services-all-group{background:rgba(255,255,255,.84);border-color:rgba(17,24,39,.05)}
  html:not(.dark) .services-all-group-title,html:not(.dark) .services-all-link-title{color:#111827}
  html:not(.dark) .services-all-link{background:#fff;border-color:rgba(17,24,39,.05)}

  .nav-right{display:flex;align-items:center;gap:10px;flex-shrink:0}
  .lang-btn{display:flex;align-items:center;gap:8px;padding:8px 14px;border-radius:12px;background:var(--fog);border:1px solid var(--line);font-size:13px;font-weight:600;color:rgba(255,255,255,.75);cursor:pointer;font-family:var(--sans);transition:all .2s var(--ease-smooth)}
  .lang-btn:hover{background:var(--fog2);color:#fff;transform:translateY(-1px)}
  html:not(.dark) .lang-btn{background:rgba(0,0,0,.05);border-color:rgba(0,0,0,.1);color:rgba(17,24,39,.75)}
  html:not(.dark) .lang-btn:hover{background:rgba(0,0,0,.09);color:#111827}
  .lang-btn img{width:18px;height:18px;border-radius:50%;object-fit:cover}
  .lang-btn svg{width:11px;height:11px;transition:transform .2s var(--ease-spring)}
  .lang-panel{width:180px}
  .li{display:flex;align-items:center;gap:12px;padding:12px 16px;border-radius:10px;font-size:14px;font-weight:500;color:rgba(255,255,255,.7);transition:all .18s var(--ease-smooth);cursor:pointer}
  .li:hover{background:var(--fog);color:#fff;transform:translateX(4px)}
  html:not(.dark) .li{color:rgba(17,24,39,.7)}
  html:not(.dark) .li:hover{background:rgba(0,0,0,.05);color:#111827}
  .li img{width:22px;height:22px;border-radius:50%}

  .notif-btn{position:relative;width:42px;height:42px;border-radius:12px;background:var(--fog);border:1px solid var(--line);display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .2s var(--ease-smooth);color:rgba(255,255,255,.65);flex-shrink:0}
  .notif-btn:hover{background:var(--fog2);color:#fff;transform:translateY(-2px)}
  html:not(.dark) .notif-btn{background:rgba(0,0,0,.05);border-color:rgba(0,0,0,.1);color:rgba(17,24,39,.6)}
  html:not(.dark) .notif-btn:hover{background:rgba(0,0,0,.09);color:#111827}
  .notif-btn svg{width:18px;height:18px;transition:transform .25s var(--ease-spring)}
  .notif-btn:hover svg{transform:scale(1.15) rotate(-8deg)}
  .notif-dot{position:absolute;top:6px;right:6px;min-width:18px;height:18px;border-radius:9px;background:var(--red);border:2px solid var(--ink2);font-size:9.5px;font-weight:700;color:#fff;display:flex;align-items:center;justify-content:center;padding:0 4px;animation:pulseDot 2s ease-in-out infinite}
  html:not(.dark) .notif-dot{border-color:#fff}
  @keyframes pulseDot{0%,100%{box-shadow:0 0 0 0 rgba(192,37,59,.5)}50%{box-shadow:0 0 0 6px rgba(192,37,59,0)}}
  .notif-panel{width:400px}
  .np-head{display:flex;align-items:center;justify-content:space-between;padding:14px 18px;border-bottom:1px solid rgba(255,255,255,.08)}
  html:not(.dark) .np-head{border-bottom-color:rgba(0,0,0,.08)}
  .np-ttl{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.14em;color:rgba(255,255,255,.4)}
  html:not(.dark) .np-ttl{color:rgba(0,0,0,.4)}
  .np-count{padding:3px 10px;border-radius:12px;background:rgba(192,37,59,.16);border:1px solid rgba(192,37,59,.25);font-size:11px;font-weight:700;color:var(--red2)}
  .ni{display:flex;align-items:flex-start;gap:14px;padding:14px 18px;border-bottom:1px solid rgba(255,255,255,.06);transition:background .18s}
  html:not(.dark) .ni{border-bottom-color:rgba(0,0,0,.06)}
  .ni:hover{background:var(--fog)}
  html:not(.dark) .ni:hover{background:rgba(0,0,0,.03)}
  .ni:last-of-type{border-bottom:none}
  .ni-ic{width:40px;height:40px;border-radius:10px;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;flex-shrink:0;color:#fff;transition:transform .25s var(--ease-spring)}
  .ni:hover .ni-ic{transform:scale(1.1) rotate(-6deg)}
  .ni-ic svg{width:16px;height:16px}
  .ni-t{font-size:13.5px;font-weight:600;color:rgba(255,255,255,.88);display:block;margin-bottom:4px}
  html:not(.dark) .ni-t{color:#111827}
  .ni-s{font-size:12.5px;color:rgba(255,255,255,.4);font-family:var(--mono)}
  html:not(.dark) .ni-s{color:rgba(0,0,0,.5)}
  .ni-r{font-size:11.5px;color:rgba(255,255,255,.3);margin-top:4px;display:block}
  html:not(.dark) .ni-r{color:rgba(0,0,0,.35)}
  .np-all{width:100%;padding:14px;text-align:center;font-size:13px;font-weight:700;color:rgba(255,255,255,.4);background:none;border:none;border-top:1px solid rgba(255,255,255,.07);cursor:pointer;font-family:var(--sans);transition:all .2s var(--ease-smooth)}
  html:not(.dark) .np-all{color:rgba(0,0,0,.5);border-top-color:rgba(0,0,0,.07)}
  .np-all:hover{color:#fff;background:var(--fog)}
  html:not(.dark) .np-all:hover{color:#111827;background:rgba(0,0,0,.04)}

  .user-pill{display:flex;align-items:center;gap:11px;padding:6px 14px 6px 6px;border-radius:999px;background:var(--fog);border:1px solid var(--line);cursor:pointer;transition:all .25s var(--ease-smooth)}
  .user-pill:hover{background:var(--fog2);transform:translateY(-1px)}
  html:not(.dark) .user-pill{background:rgba(0,0,0,.05);border-color:rgba(0,0,0,.1)}
  html:not(.dark) .user-pill:hover{background:rgba(0,0,0,.09)}
  .user-av-wrap{position:relative;flex-shrink:0}
  .user-av{width:34px;height:34px;border-radius:50%;object-fit:cover;display:block;border:2px solid rgba(255,255,255,.18);transition:transform .2s var(--ease-spring)}
  html:not(.dark) .user-av{border-color:rgba(0,0,0,.12)}
  .user-pill:hover .user-av{transform:scale(1.08)}
  .user-online{position:absolute;bottom:0;right:0;width:10px;height:10px;border-radius:50%;background:#22c55e;border:2px solid var(--ink2)}
  html:not(.dark) .user-online{border-color:#fff}
  .user-name{font-size:14px;font-weight:600;color:rgba(255,255,255,.8);max-width:140px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
  html:not(.dark) .user-name{color:rgba(17,24,39,.8)}
  .user-ch{width:13px;height:13px;color:rgba(255,255,255,.35);transition:transform .25s var(--ease-spring);flex-shrink:0}
  html:not(.dark) .user-ch{color:rgba(0,0,0,.35)}
  .user-menu{width:260px}
  .um-hd{padding:18px 20px;border-bottom:1px solid rgba(255,255,255,.08)}
  html:not(.dark) .um-hd{border-bottom-color:rgba(0,0,0,.08)}
  .um-name{font-family:var(--serif);font-size:17px;font-weight:600;color:#fff;margin-bottom:4px;line-height:1.2}
  html:not(.dark) .um-name{color:#111827}
  .um-role{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.12em;color:var(--gold2)}

  .login-btn{display:inline-flex;align-items:center;gap:10px;padding:11px 24px;border-radius:12px;background:linear-gradient(135deg,#111827,#1f2937);color:#fff;font-size:14px;font-weight:700;font-family:var(--sans);cursor:pointer;border:none;white-space:nowrap;transition:all .3s var(--ease-spring);position:relative;overflow:hidden;box-shadow:var(--shadow-sm)}
  .login-btn::after{content:'';position:absolute;inset:0;background:linear-gradient(135deg,var(--red),var(--gold));transform:scaleX(0);transform-origin:left;transition:transform .4s var(--ease-out)}
  .login-btn:hover{transform:translateY(-2px);box-shadow:var(--shadow-md)}
  .login-btn:hover::after{transform:scaleX(1)}
  .login-btn>*{position:relative;z-index:1}
  .login-btn svg{width:15px;height:15px}

  /* ── Hamburger animé (3 barres → croix) ── */
  .ham{
    display:none;width:44px;height:44px;border-radius:12px;
    background:var(--fog);border:1px solid var(--line);
    flex-direction:column;align-items:center;justify-content:center;gap:5px;
    cursor:pointer;transition:all .25s var(--ease-smooth);
    position:relative;z-index:60;flex-shrink:0;
  }
  .ham-bar{display:block;width:18px;height:2px;border-radius:2px;background:rgba(255,255,255,.7);transition:all .3s var(--ease-spring)}
  html:not(.dark) .ham-bar{background:rgba(17,24,39,.7)}
  .ham:hover{background:var(--fog2)}
  .ham:hover .ham-bar{background:var(--gold)}
  .ham-open .ham-bar:nth-child(1){transform:translateY(7px) rotate(45deg);background:var(--gold)}
  .ham-open .ham-bar:nth-child(2){opacity:0;transform:scaleX(0)}
  .ham-open .ham-bar:nth-child(3){transform:translateY(-7px) rotate(-45deg);background:var(--gold)}

  /* ══════════ BREAKPOINTS NAVBAR ══════════ */
  @media(max-width:1140px){
    .nav-center{display:none}
    .ham{display:flex}
  }
  @media(max-width:640px){
    .topbar-in{padding:0 16px;gap:12px}
    .tb-left{gap:12px}
    .tb-link .tb-hide-sm{display:none}
    .tb-sep{display:none}
    .nav-in{padding:0 16px;gap:12px}
    .logo-text{gap:0}
    .logo-sub{display:none}
    .logo-name{font-size:17px}
    .user-name{display:none}
    .user-pill{padding:4px}
    .notif-btn{width:38px;height:38px}
    .lang-btn{padding:6px 10px;gap:6px}
    .drop-panel{position:fixed!important;left:12px!important;right:12px!important;top:128px!important;transform:none!important;max-height:calc(100vh - 140px);overflow-y:auto}
    .drop-panel::after{display:none}
    .drop-panel.drop-right{left:12px!important;right:12px!important}
    .notif-panel{width:auto!important}
    .user-menu{width:auto!important}
  }
  @media(max-width:420px){
    .tb-left .tb-link:first-child{display:none}
    .tb-social:nth-child(n+3){display:none}
  }

  /* ── Menu mobile plein écran ── */
  .mob-menu{
    position:fixed;top:120px;left:0;right:0;bottom:0;z-index:55;
    background:rgba(8,12,22,.98);
    backdrop-filter:blur(32px);-webkit-backdrop-filter:blur(32px);
    border-top:1px solid rgba(255,255,255,.08);
    overflow-y:auto;overscroll-behavior:contain;-webkit-overflow-scrolling:touch;
  }
  html:not(.dark) .mob-menu{background:rgba(255,255,255,.98);border-top-color:rgba(0,0,0,.08);box-shadow:var(--shadow-lg)}
  .mob-in{padding:20px 20px 100px;max-width:640px;margin:0 auto}
  .mob-user{display:flex;align-items:center;gap:14px;padding:14px 18px;margin-bottom:10px;border-radius:14px;background:var(--fog);border:1px solid var(--line)}
  html:not(.dark) .mob-user{background:rgba(0,0,0,.04);border-color:rgba(0,0,0,.08)}
  .mob-user img{width:44px;height:44px;border-radius:50%;object-fit:cover}
  .mob-user-name{font-size:15px;font-weight:600;color:#fff}
  html:not(.dark) .mob-user-name{color:#111827}
  .mob-user-role{font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.12em;color:var(--gold2)}
  .ml{display:flex;align-items:center;gap:14px;padding:13px 16px;border-radius:12px;font-size:14.5px;font-weight:500;color:rgba(255,255,255,.65);transition:all .2s var(--ease-smooth);cursor:pointer;background:none;border:none;width:100%;text-align:left;font-family:var(--sans)}
  .ml:hover{background:var(--fog);color:#fff;transform:translateX(6px)}
  html:not(.dark) .ml{color:rgba(17,24,39,.65)}
  html:not(.dark) .ml:hover{background:rgba(0,0,0,.05);color:#111827}
  .ml svg{width:18px;height:18px;flex-shrink:0}
  .ml.danger{color:rgba(230,57,80,.75)}
  .ml.danger:hover{background:rgba(192,37,59,.12);color:var(--red2)}
  .mob-sep{height:1px;background:rgba(255,255,255,.08);margin:8px 0}
  html:not(.dark) .mob-sep{background:rgba(0,0,0,.08)}
  .mob-sub{margin-left:20px}
  .mob-services-intro{margin:12px 0 14px;padding:0 8px;font-size:11.5px;font-weight:700;letter-spacing:.16em;text-transform:uppercase;color:var(--gold2)}
  .mob-service-shell{margin-bottom:8px;border-radius:18px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);overflow:hidden}
  .mob-service-card{display:flex;align-items:flex-start;gap:12px;padding:12px;transition:all .14s ease}
  .mob-service-card:hover{background:rgba(255,255,255,.08)}
  .mob-service-icon{width:38px;height:38px;border-radius:13px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:13px;flex-shrink:0}
  .mob-service-copy{min-width:0;flex:1}
  .mob-service-top{display:flex;align-items:center;gap:8px;margin-bottom:5px}
  .mob-service-title{font-size:13.5px;font-weight:700;color:#fff;line-height:1.3}
  .mob-service-desc{font-size:12px;line-height:1.45;color:rgba(255,255,255,.56)}
  .mob-service-toggle{display:flex;align-items:center;justify-content:space-between;gap:10px;width:100%;padding:10px 12px;border:none;border-top:1px solid rgba(255,255,255,.07);background:rgba(255,255,255,.04);color:rgba(255,255,255,.78);font:inherit;cursor:pointer}
  .mob-service-toggle span{display:flex;align-items:center;gap:8px;font-size:11px;font-weight:800;letter-spacing:.12em;text-transform:uppercase}
  .mob-service-toggle svg{width:12px;height:12px;transition:transform .18s ease}
  .mob-service-links{display:grid;gap:8px;padding:10px 12px 12px;border-top:1px solid rgba(255,255,255,.07);background:rgba(255,255,255,.03)}
  .mob-service-link{display:flex;align-items:flex-start;justify-content:space-between;gap:10px;padding:10px 12px;border-radius:14px;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.06)}
  .mob-service-link-copy{min-width:0}
  .mob-service-link-title{display:block;margin-bottom:3px;font-size:12px;font-weight:700;color:#fff}
  .mob-service-link-desc{margin:0;font-size:11.5px;line-height:1.45;color:rgba(255,255,255,.56)}
  .mob-service-link-arrow{font-size:12px;color:rgba(255,255,255,.3)}
  html:not(.dark) .mob-service-shell{background:rgba(17,24,39,.025);border-color:rgba(17,24,39,.07)}
  html:not(.dark) .mob-service-title{color:#111827}
  html:not(.dark) .mob-service-desc{color:rgba(17,24,39,.58)}
  html:not(.dark) .mob-service-toggle{background:rgba(17,24,39,.03);border-top-color:rgba(17,24,39,.06);color:rgba(17,24,39,.72)}
  html:not(.dark) .mob-service-links{background:rgba(17,24,39,.015);border-top-color:rgba(17,24,39,.06)}
  html:not(.dark) .mob-service-link{background:rgba(255,255,255,.88);border-color:rgba(17,24,39,.05)}
  html:not(.dark) .mob-service-link-title{color:#111827}
  html:not(.dark) .mob-service-link-desc{color:rgba(17,24,39,.58)}
  .mob-lang-row{display:flex;gap:8px;padding:4px 14px}
  .mob-lang-item{flex:1;display:flex;align-items:center;justify-content:center;gap:7px;padding:10px;border-radius:9px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.08);font-size:12.5px;font-weight:700;color:rgba(255,255,255,.55);transition:all .15s}
  .mob-lang-item:hover{background:rgba(255,255,255,.1);color:#fff}
  html:not(.dark) .mob-lang-item{background:rgba(0,0,0,.04);border-color:rgba(0,0,0,.08);color:rgba(17,24,39,.6)}
  html:not(.dark) .mob-lang-item:hover{background:rgba(0,0,0,.08);color:#111827}
  .mob-lang-item img{width:18px;height:18px;border-radius:50%}

  /* Flash */
  .flash-dock{position:fixed;top:132px;left:50%;transform:translateX(-50%);z-index:9999;width:100%;max-width:580px;padding:0 24px}
  .flash-card{display:flex;align-items:flex-start;gap:14px;padding:18px 20px;border-radius:16px;margin-bottom:12px;background:rgba(11,17,30,.98);backdrop-filter:blur(24px);border:1px solid rgba(255,255,255,.08);box-shadow:var(--shadow-xl);position:relative;overflow:hidden}
  html:not(.dark) .flash-card{background:rgba(255,255,255,.98);border-color:rgba(0,0,0,.1);box-shadow:var(--shadow-lg)}
  .flash-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:var(--flash-color,var(--gold))}
  .flash-card.ok{border-color:rgba(34,197,94,.3);--flash-color:#22c55e}
  .flash-card.err{border-color:rgba(192,37,59,.3);--flash-color:var(--red)}
  .flash-progress{position:absolute;bottom:0;left:0;right:0;height:3px;background:var(--flash-color,var(--gold));animation:progressShrink 7.5s linear forwards}
  @keyframes progressShrink{from{width:100%}to{width:0%}}
  .flash-ico{width:42px;height:42px;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;color:#fff;transition:transform .25s var(--ease-spring)}
  .flash-ico svg{width:18px;height:18px}
  .flash-ico.ok{background:linear-gradient(135deg,#16a34a,#059669)}
  .flash-ico.err{background:linear-gradient(135deg,var(--red),#9f1239)}
  .flash-card:hover .flash-ico{transform:scale(1.1) rotate(-6deg)}
  .flash-body{flex:1}
  .flash-ttl{font-size:13px;font-weight:700;margin-bottom:4px}
  .flash-ttl.ok{color:#4ade80}
  html:not(.dark) .flash-ttl.ok{color:#16a34a}
  .flash-ttl.err{color:var(--red2)}
  .flash-msg{font-size:13.5px;color:rgba(255,255,255,.6);line-height:1.6}
  html:not(.dark) .flash-msg{color:rgba(17,24,39,.65)}
  .flash-x{cursor:pointer;color:rgba(255,255,255,.3);padding:4px;flex-shrink:0;transition:all .2s var(--ease-smooth)}
  html:not(.dark) .flash-x{color:rgba(0,0,0,.3)}
  .flash-x:hover{color:#fff;transform:scale(1.1) rotate(90deg)}
  html:not(.dark) .flash-x:hover{color:#111827}
  .flash-x svg{width:16px;height:16px}

  .page-main{position:relative;z-index:1;padding-top:120px;min-height:100vh}

  .theme-fab{position:fixed;bottom:32px;left:32px;z-index:50;width:52px;height:52px;border-radius:50%;background:rgba(13,21,32,.95);backdrop-filter:blur(16px);border:1.5px solid rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:20px;line-height:1;box-shadow:var(--shadow-lg);transition:all .3s var(--ease-spring)}
  html:not(.dark) .theme-fab{background:rgba(255,255,255,.95);border-color:rgba(0,0,0,.12);box-shadow:var(--shadow-md)}
  .theme-fab:hover{transform:scale(1.15) rotate(20deg);border-color:var(--gold);box-shadow:var(--shadow-gold)}

  @keyframes fadeUp{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:translateY(0)}}
  .fade-in-up{animation:fadeUp .6s var(--ease-out) both}

  ::-webkit-scrollbar{width:6px}
  ::-webkit-scrollbar-track{background:transparent}
  ::-webkit-scrollbar-thumb{background:rgba(128,128,128,.25);border-radius:6px}
  ::-webkit-scrollbar-thumb:hover{background:var(--gold)}

  .dd-enter{transition:opacity 180ms var(--ease-out),transform 180ms var(--ease-out)}
  .dd-enter-start{opacity:0;transform:translateY(-8px) scale(.97)}
  .dd-enter-end{opacity:1;transform:translateY(0) scale(1)}
  .dd-leave{transition:opacity 120ms ease-in,transform 120ms ease-in}
  .dd-leave-start{opacity:1;transform:scale(1)}
  .dd-leave-end{opacity:0;transform:scale(.97)}

  @media (prefers-reduced-motion: reduce){*,*::before,*::after{animation-duration:.01ms!important;transition-duration:.01ms!important}}
  :focus-visible{outline:2px solid var(--gold);outline-offset:2px}
  </style>
</head>

<body>

<div class="aurora-bg" aria-hidden="true">
  <div class="aurora-orb aurora-orb-1"></div>
  <div class="aurora-orb aurora-orb-2"></div>
  <div class="aurora-orb aurora-orb-3"></div>
</div>
<div class="grid-pattern" aria-hidden="true"></div>

{{-- TOPBAR --}}
<div class="topbar">
  <div class="topbar-in">
    <div class="tb-left">
      <a href="mailto:contact@fagaru.com" class="tb-link">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        <span class="tb-hide-sm">contact@fagaru.com</span>
      </a>
      <div class="tb-sep"></div>
      <a href="tel:+221775316596" class="tb-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.81a19.79 19.79 0 01-3.07-8.67A2 2 0 012 0h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 14.93"/></svg>
        <span class="tb-hide-sm">77 531 65 96 · 78 126 27 19</span>
      </a>
    </div>
    <div class="tb-right">
      <a href="https://facebook.com" class="tb-social" target="_blank" rel="noopener"><i class="fab fa-facebook-f"></i></a>
      <a href="https://instagram.com" class="tb-social" target="_blank" rel="noopener"><i class="fab fa-instagram"></i></a>
      <a href="https://wa.me/221775316596" class="tb-social" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i></a>
    </div>
  </div>
</div>

{{-- NAVBAR --}}
<nav class="navbar" id="mainNav">
  <div class="nav-in">
    <a href="{{ route('home') }}" class="logo">
      <div class="logo-box"><div class="logo-box-inner">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
      </div></div>
      <div class="logo-text">
        <span class="logo-name">AE-<em>Fagaru</em></span>
        <span class="logo-sub">Excellence &amp; Formation</span>
      </div>
    </a>

    <div class="nav-center">
      @auth
        @if(auth()->user()->isSuperAdmin())
          <a href="{{ route('principal.dashboard') }}" class="dash-pill" style="color:#d4aa55;border-color:rgba(212,170,85,.28);background:rgba(212,170,85,.1)">
            <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"/></svg>
            {{ __('ui.dashboard_super_admin') }}
          </a>
        @elseif(auth()->user()->isPrincipalAdmin())
          <a href="{{ route('principal.dashboard') }}" class="dash-pill" style="color:#a78bfa;border-color:rgba(167,139,250,.28);background:rgba(167,139,250,.1)">
            <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
            {{ __('ui.dashboard_principal_admin') }}
          </a>
        @elseif(auth()->user()->isAdmin())
          <a href="{{ route('admin.dashboard') }}" class="dash-pill" style="color:#60a5fa;border-color:rgba(96,165,250,.28);background:rgba(96,165,250,.1)">
            <svg viewBox="0 0 20 20" fill="currentColor"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/></svg>
            {{ __('ui.dashboard_admin') }}
          </a>
        @else
          <a href="{{ route('user.dashboard') }}" class="dash-pill" style="color:#4ade80;border-color:rgba(74,222,128,.28);background:rgba(74,222,128,.1)">
            <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
            {{ __('ui.dashboard_user') }}
          </a>
        @endif
      @endauth

      <a href="{{ url('a-propos') }}" class="nl">AE-FAGARU</a>

      {{-- ══ SERVICES DROPDOWN ══ --}}
      @php
      $canSeeServiceItem = fn ($item) => ($item["public"] ?? false) || (auth()->check() && ($item["auth"] ?? false) && (!($item["admin"] ?? false) || ($item["check"] ?? false)));
      $serviceHref = fn ($target) => $target === "/" ? url("/") : (str_starts_with($target, "/") ? url($target) : route($target));
      $serviceItems = [
        ["route"=>"/","label"=>__("ui.info_sheet"),"icon"=>"fa-id-card-alt","color"=>"linear-gradient(135deg,#14b8a6,#06b6d4)","public"=>true,"badge"=>"Ouvert","desc"=>"Préparez votre dossier et découvrez les informations utiles avant l'inscription.","featured"=>true,"children"=>[
          ["route"=>"contact.index","label"=>"Contacter l'équipe","desc"=>"Rejoignez rapidement un conseiller AE-FAGARU.","public"=>true],
          ["route"=>"/a-propos","label"=>"Découvrir AE-FAGARU","desc"=>"Parcourez la vision, les valeurs et l'histoire du service.","public"=>true],
          ["route"=>"/termes","label"=>"Infos légales","desc"=>"Consultez les conditions et documents utiles.","public"=>true],
        ]],
        ["route"=>"devis.create","label"=>__("ui.quote_request"),"icon"=>"fa-file-invoice","color"=>"linear-gradient(135deg,#8b5cf6,#db2777)","public"=>true,"badge"=>"Ouvert","desc"=>"Demandez un devis précis selon votre rythme et vos objectifs.","children"=>[
          ["route"=>"devis.create","label"=>"Nouveau devis","desc"=>"Lancez une demande guidée en quelques étapes.","public"=>true],
          ["route"=>"contact.index","label"=>"Aide à la demande","desc"=>"Obtenez un accompagnement avant de soumettre votre devis.","public"=>true],
          ["route"=>"devis.index","label"=>"Mes devis","desc"=>"Retrouvez vos demandes déjà enregistrées.","auth"=>true],
        ]],
        ["route"=>"previsions.index","label"=>__("ui.forecasts"),"icon"=>"fa-chart-line","color"=>"linear-gradient(135deg,#f97316,#ef4444)","public"=>true,"badge"=>"Temps réel","desc"=>"Repérez rapidement les créneaux et disponibilités utiles.","children"=>[
          ["route"=>"previsions.prevision","label"=>"Faire une prévision","desc"=>"Simulez un besoin précis en quelques clics.","public"=>true],
          ["route"=>"previsions.disponibles","label"=>"Disponibilités du parc","desc"=>"Voyez les voitures directement disponibles.","public"=>true],
        ]],
        ["route"=>"voitures.index","label"=>__("ui.parking"),"icon"=>"fa-parking","color"=>"linear-gradient(135deg,#475569,#334155)","public"=>true,"badge"=>"Parc","desc"=>"Explorez le parc avec une présentation plus claire et premium.","children"=>[
          ["route"=>"voitures.disponibles","label"=>"Voitures disponibles","desc"=>"Affichez uniquement les véhicules prêts à sortir.","public"=>true],
          ["route"=>"voitures.louees","label"=>"Voitures louées","desc"=>"Consultez les véhicules actuellement affectés.","public"=>true],
          ["route"=>"voitures.maintenance","label"=>"En maintenance","desc"=>"Repérez les véhicules temporairement indisponibles.","public"=>true],
          ["route"=>"favoris.index","label"=>"Mes favoris","desc"=>"Retrouvez vos voitures enregistrées.","auth"=>true],
          ["route"=>"super.admin.favorites.index","label"=>"Favoris clients","desc"=>"Analysez les véhicules favoris de chaque client depuis la vue super admin.","auth"=>true,"admin"=>true,"check"=>auth()->check() && auth()->user()->is_super_admin],
        ]],
        ["route"=>"devis.index","label"=>__("ui.quotes_history"),"icon"=>"fa-history","color"=>"linear-gradient(135deg,#3b82f6,#6366f1)","auth"=>true,"badge"=>"Compte","desc"=>"Retrouvez vos demandes et suivez leur progression.","children"=>[
          ["route"=>"devis.index","label"=>"Historique complet","desc"=>"Revoyez toutes vos demandes et leur statut.","auth"=>true],
          ["route"=>"devis.create","label"=>"Créer un nouveau devis","desc"=>"Démarrez une nouvelle demande sans quitter le menu.","auth"=>true],
        ]],
        ["route"=>"factures.index","label"=>"Facturation","icon"=>"fa-file-invoice-dollar","color"=>"linear-gradient(135deg,#a33a2e,#d97745)","auth"=>true,"admin"=>true,"check"=>auth()->check() && auth()->user()->isAnyAdmin(),"badge"=>"Admin","desc"=>"Créez, consultez et imprimez les factures de l'auto-école.","children"=>[
          ["route"=>"factures.create","label"=>"Nouvelle facture","desc"=>"Composez une facture avec vos lignes, quantités et montants.","auth"=>true,"admin"=>true,"check"=>auth()->check() && auth()->user()->isAnyAdmin()],
          ["route"=>"factures.index","label"=>"Historique des factures","desc"=>"Consultez ou imprimez les factures déjà émises.","auth"=>true,"admin"=>true,"check"=>auth()->check() && auth()->user()->isAnyAdmin()],
        ]],
        ["route"=>"code-course.index","label"=>"Cours de code","icon"=>"fa-book-open-reader","color"=>"linear-gradient(135deg,#c79b39,#d58a18)","auth"=>true,"admin"=>true,"check"=>auth()->check() && auth()->user()->canAccessCodeCoursePage(),"badge"=>"Formation","desc"=>"Accédez au cours de code illustré, privé et commenté image par image."],
        ["route"=>"exercise-code.index","label"=>"Exercices de code","icon"=>"fa-clipboard-question","color"=>"linear-gradient(135deg,#d9414f,#35b6a6)","auth"=>true,"admin"=>true,"check"=>auth()->check() && auth()->user()->canAccessCodeCoursePage(),"badge"=>"Évaluation","desc"=>"Répondez aux séries d'exercices avec cases à cocher, réponses écrites et score final.","children"=>[
          ["route"=>"exercise-code.index","label"=>"Faire une série","desc"=>"Ouvrez les séries d'entraînement et envoyez vos réponses.","auth"=>true,"admin"=>true,"check"=>auth()->check() && auth()->user()->canAccessCodeCoursePage()],
          ["route"=>"code-course.index","label"=>"Revoir le cours","desc"=>"Revenez aux planches de cours avant de vous évaluer.","auth"=>true,"admin"=>true,"check"=>auth()->check() && auth()->user()->canAccessCodeCoursePage()],
        ]],
        ["route"=>"alertes.index","label"=>__("ui.alerts"),"icon"=>"fa-exclamation-triangle","color"=>"linear-gradient(135deg,#dc2626,#be123c)","auth"=>true,"badge"=>"Compte","desc"=>"Surveillez les rappels et points d'attention importants."],
        ["route"=>"contrats.index","label"=>__("ui.contracts_history"),"icon"=>"fa-history","color"=>"linear-gradient(135deg,#22c55e,#059669)","auth"=>true,"badge"=>"Compte","desc"=>"Accédez à vos contrats passés et au suivi associé.","children"=>[
          ["route"=>"contrats.index","label"=>"Tous les contrats","desc"=>"Accédez à l'historique et au détail de vos contrats.","auth"=>true],
          ["route"=>"contrats.available","label"=>"Véhicules disponibles","desc"=>"Préparez un contrat à partir du parc disponible.","auth"=>true],
          ["route"=>"contrats.create","label"=>"Nouveau contrat","desc"=>"Démarrez une création de contrat plus rapidement.","auth"=>true,"admin"=>true,"check"=>auth()->check() && (auth()->user()->is_super_admin || auth()->user()->is_principal_admin || auth()->user()->is_admin)],
        ]],
        ["route"=>"admin.contacts.index","label"=>__("ui.contacts_history"),"icon"=>"fa-history","color"=>"linear-gradient(135deg,#f97316,#dc2626)","auth"=>true,"admin"=>true,"check"=>auth()->check() && (auth()->user()->is_super_admin || auth()->user()->is_principal_admin),"badge"=>"Admin","desc"=>"Centralisez les échanges entrants dans un historique exploitable.","children"=>[
          ["route"=>"admin.contacts.inbox","label"=>"Boîte de réception","desc"=>"Traitez les nouveaux messages entrants.","auth"=>true,"admin"=>true,"check"=>auth()->check() && (auth()->user()->is_super_admin || auth()->user()->is_principal_admin)],
          ["route"=>"admin.contacts.index","label"=>"Historique des échanges","desc"=>"Revenez sur tous les contacts déjà traités.","auth"=>true,"admin"=>true,"check"=>auth()->check() && (auth()->user()->is_super_admin || auth()->user()->is_principal_admin)],
        ]],
        ["route"=>"contrats.create","label"=>__("ui.generate_contract"),"icon"=>"fa-file-contract","color"=>"linear-gradient(135deg,#f59e0b,#b45309)","auth"=>true,"admin"=>true,"check"=>auth()->check() && (auth()->user()->is_super_admin || auth()->user()->is_principal_admin || auth()->user()->is_admin),"badge"=>"Admin","desc"=>"Créez rapidement un contrat structuré dans un parcours plus direct.","children"=>[
          ["route"=>"contrats.available","label"=>"Sélectionner un véhicule","desc"=>"Commencez depuis les voitures immédiatement disponibles.","auth"=>true],
          ["route"=>"contrats.index","label"=>"Contrats existants","desc"=>"Consultez les contrats avant d'en générer un nouveau.","auth"=>true],
        ]],
        ["route"=>"admin.clients.index","label"=>__("ui.client_management"),"icon"=>"fa-users-cog","color"=>"linear-gradient(135deg,#8b5cf6,#a78bfa)","auth"=>true,"admin"=>true,"check"=>auth()->check() && (auth()->user()->is_super_admin || auth()->user()->is_principal_admin),"badge"=>"Admin","desc"=>"Pilotez les fiches clients avec une vue plus professionnelle.","children"=>[
          ["route"=>"admin.clients.index","label"=>"Liste des clients","desc"=>"Accédez à toutes les fiches clients en un point.","auth"=>true,"admin"=>true,"check"=>auth()->check() && (auth()->user()->is_super_admin || auth()->user()->is_principal_admin)],
          ["route"=>"principal.users.index","label"=>"Utilisateurs","desc"=>"Passez rapidement à la gestion des comptes liés.","auth"=>true,"admin"=>true,"check"=>auth()->check() && (auth()->user()->is_super_admin || auth()->user()->is_principal_admin)],
        ]],
        ["route"=>"import.historique.index","label"=>__("ui.import_history"),"icon"=>"fa-file-import","color"=>"linear-gradient(135deg,#3b82f6,#60a5fa)","auth"=>true,"admin"=>true,"check"=>auth()->check() && (auth()->user()->is_super_admin || auth()->user()->is_principal_admin),"badge"=>"Admin","desc"=>"Vérifiez les imports et sécurisez le suivi des opérations de données.","children"=>[
          ["route"=>"import.historique.index","label"=>"Centre d'import","desc"=>"Ouvrez le tableau de bord d'import historique.","auth"=>true,"admin"=>true,"check"=>auth()->check() && (auth()->user()->is_super_admin || auth()->user()->is_principal_admin)],
          ["route"=>"import.historique.template","label"=>"Télécharger le modèle","desc"=>"Récupérez le fichier type pour préparer vos données.","auth"=>true,"admin"=>true,"check"=>auth()->check() && (auth()->user()->is_super_admin || auth()->user()->is_principal_admin)],
          ["route"=>"ml.status","label"=>"Statut ML","desc"=>"Suivez l'état des traitements de synchronisation.","auth"=>true],
        ]],
      ];
      $visibleServiceItems = collect($serviceItems)
        ->map(function ($item) use ($canSeeServiceItem, $serviceHref) {
          $item["href"] = $serviceHref($item["route"]);
          $item["children"] = collect($item["children"] ?? [])
            ->filter($canSeeServiceItem)
            ->map(function ($child) use ($serviceHref) { $child["href"] = $serviceHref($child["route"]); return $child; })
            ->values()->all();
          return $item;
        })
        ->filter($canSeeServiceItem)->values();
      $featuredService = $visibleServiceItems->firstWhere("featured", true) ?? $visibleServiceItems->first();
      $gridServiceItems = $featuredService
        ? $visibleServiceItems->reject(fn ($item) => ($item["route"] ?? null) === ($featuredService["route"] ?? null))->values()
        : $visibleServiceItems;
      $serviceItemsWithChildren = $visibleServiceItems->filter(fn ($item) => !empty($item["children"]))->values();
      $totalServiceSublinks = $visibleServiceItems->sum(fn ($item) => count($item["children"] ?? []));
      @endphp

      <div class="drop-wrap services-wrap"
           x-data="{ o:false, allMenuOpen:false, closeTimer:null, openPanel(){ clearTimeout(this.closeTimer); this.o=true; }, closePanel(){ this.closeTimer=setTimeout(() => this.o=false, 110); } }">
        <button class="nl services-trigger" @mouseenter="openPanel()" @mouseleave="closePanel()" @focus="openPanel()" :aria-expanded="o.toString()">
          {{ __("ui.services") }}
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" :style="o&&'transform:rotate(180deg)'"><polyline points="6 9 12 15 18 9"/></svg>
        </button>
        <div class="drop-panel services-panel" style="display:none" x-show="o" @mouseenter="openPanel()" @mouseleave="closePanel()"
             x-transition:enter="dd-enter" x-transition:enter-start="dd-enter-start" x-transition:enter-end="dd-enter-end"
             x-transition:leave="dd-leave" x-transition:leave-start="dd-leave-start" x-transition:leave-end="dd-leave-end" x-cloak>
          <div class="services-panel-inner" @wheel.stop @touchmove.stop>
            <div class="services-head">
              <div>
                <div class="services-kicker">Navigation premium</div>
                <h3 class="services-title">Tous vos services, organisés avec clarté</h3>
                <p class="services-subtitle">Retrouvez les parcours AE-FAGARU, du premier contact au suivi administratif, dans une navigation plus fluide et plus élégante.</p>
              </div>
              <div class="services-chip"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3l7 4v5c0 5-3.5 8-7 9-3.5-1-7-4-7-9V7l7-4z"/></svg><span>Accès guidé par profil</span></div>
            </div>
            @if($serviceItemsWithChildren->isNotEmpty())
              <button type="button" class="services-all-toggle" @click="allMenuOpen=!allMenuOpen" :aria-expanded="allMenuOpen.toString()">
                <span class="services-all-toggle-main">
                  <span class="services-all-toggle-ic"><i class="fas fa-stream"></i></span>
                  <span class="services-all-toggle-copy">
                    <strong>Tous les sous-liens du menu</strong>
                    <span>Déroulez ici pour voir tous les accès disponibles immédiatement.</span>
                  </span>
                </span>
                <span class="services-all-toggle-meta">
                  <span class="service-subcount">{{ $totalServiceSublinks }}</span>
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" :style="allMenuOpen&&'transform:rotate(180deg)'"><polyline points="6 9 12 15 18 9"/></svg>
                </span>
              </button>
              <div class="services-all-panel" x-show="allMenuOpen" x-transition x-cloak>
                <div class="services-all-grid">
                  @foreach($serviceItemsWithChildren as $item)
                    <div class="services-all-group">
                      <div class="services-all-group-head">
                        <span class="services-all-group-title">{{ $item["label"] }}</span>
                        <span class="service-subcount">{{ count($item["children"]) }}</span>
                      </div>
                      <div class="services-all-links">
                        @foreach($item["children"] as $child)
                          <a href="{{ $child["href"] }}" class="services-all-link">
                            <div class="services-all-link-copy">
                              <span class="services-all-link-title">{{ $child["label"] }}</span>
                              <p class="services-all-link-desc">{{ $child["desc"] }}</p>
                            </div>
                            <span class="services-all-link-arrow">↗</span>
                          </a>
                        @endforeach
                      </div>
                    </div>
                  @endforeach
                </div>
              </div>
            @endif
            @if($featuredService)
              <a href="{{ $featuredService["href"] }}" class="services-feature">
                <div class="services-feature-icon" style="background:{{ $featuredService["color"] }}"><i class="fas {{ $featuredService["icon"] }}"></i></div>
                <div class="services-feature-copy">
                  <div class="services-feature-label"><span>{{ $featuredService["label"] }}</span>@if(!empty($featuredService["badge"]))<span class="service-badge">{{ $featuredService["badge"] }}</span>@endif</div>
                  <p class="services-feature-desc">{{ $featuredService["desc"] }}</p>
                </div>
                <span class="service-card-arrow">↗</span>
              </a>
            @endif
            <div class="services-grid">
              @foreach($gridServiceItems as $item)
                <article class="service-card-shell" x-data="{ open:false }">
                  <a href="{{ $item["href"] }}" class="service-card">
                    <div class="service-card-icon" style="background:{{ $item["color"] }}"><i class="fas {{ $item["icon"] }}"></i></div>
                    <div class="service-card-copy">
                      <div class="service-card-top"><span class="service-card-title">{{ $item["label"] }}</span>@if(!empty($item["badge"]))<span class="service-badge">{{ $item["badge"] }}</span>@endif</div>
                      <p class="service-card-desc">{{ $item["desc"] }}</p>
                    </div>
                    <span class="service-card-arrow">›</span>
                  </a>
                  @if(!empty($item["children"]))
                    <div style="padding:0 0 6px">
                      <button type="button" class="service-subtoggle" @click="open=!open" :aria-expanded="open.toString()">
                        <span class="service-subtoggle-label">
                          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" :style="open&&'transform:rotate(180deg)'"><polyline points="6 9 12 15 18 9"/></svg>
                          Voir les sous-liens
                        </span>
                        <span class="service-subcount">{{ count($item["children"]) }}</span>
                      </button>
                    </div>
                    <div class="service-sublinks" x-show="open" x-transition x-cloak>
                      @foreach($item["children"] as $child)
                        <a href="{{ $child["href"] }}" class="service-sublink">
                          <div class="service-sublink-copy">
                            <span class="service-sublink-title">{{ $child["label"] }}</span>
                            <p class="service-sublink-desc">{{ $child["desc"] }}</p>
                          </div>
                          <span class="service-sublink-arrow">↗</span>
                        </a>
                      @endforeach
                    </div>
                  @endif
                </article>
              @endforeach
            </div>
            <div class="services-foot"><span>Les accès évoluent selon votre profil et vos autorisations.</span><span>{{ $visibleServiceItems->count() }} services visibles • {{ $totalServiceSublinks }} sous-liens</span></div>
          </div>
        </div>
      </div>

      <a href="{{ route('contact.index') }}" class="nl">{{ __('ui.contact') }}</a>
    </div>

    <div class="nav-right">
      {{-- Language --}}
      <div style="position:relative" x-data="{ o:false }">
        <button class="lang-btn" @click="o=!o" @click.outside="o=false">
          @if(app()->getLocale()==='fr')
            <img src="{{ asset('images/flags/fr.png') }}" alt="FR"> Fr
          @else
            <img src="{{ asset('images/flags/en.png') }}" alt="EN"> En
          @endif
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" :style="o&&'transform:rotate(180deg)'"><polyline points="6 9 12 15 18 9"/></svg>
        </button>
        <div class="drop-panel lang-panel drop-right" style="display:none" x-show="o"
             x-transition:enter="dd-enter" x-transition:enter-start="dd-enter-start" x-transition:enter-end="dd-enter-end"
             x-transition:leave="dd-leave" x-transition:leave-start="dd-leave-start" x-transition:leave-end="dd-leave-end" x-cloak>
          <a href="{{ route('lang.switch','fr') }}" class="li"><img src="{{ asset('images/flags/fr.png') }}" alt="FR"> Français</a>
          <a href="{{ route('lang.switch','en') }}" class="li"><img src="{{ asset('images/flags/en.png') }}" alt="EN"> English</a>
        </div>
      </div>

      {{-- Notifications --}}
      @auth
      @if(auth()->user()->unreadNotifications->count() > 0)
      <div style="position:relative" x-data="{ o:false }">
        <button class="notif-btn" @click="o=!o" @click.outside="o=false">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
          <span class="notif-dot" id="notif-badge">{{ auth()->user()->unreadNotifications->count() }}</span>
        </button>
        <div class="drop-panel notif-panel drop-right" style="display:none" x-show="o"
             x-transition:enter="dd-enter" x-transition:enter-start="dd-enter-start" x-transition:enter-end="dd-enter-end"
             x-transition:leave="dd-leave" x-transition:leave-start="dd-leave-start" x-transition:leave-end="dd-leave-end" x-cloak>
          <div class="np-head">
            <span class="np-ttl">Notifications</span>
            <span class="np-count">{{ auth()->user()->unreadNotifications->count() }} nouvelles</span>
          </div>
          @foreach(auth()->user()->unreadNotifications as $notif)
          <a href="{{ $notif->data['url'] ?? '#' }}"
             onclick="fetch('{{ route('notifications.read.one', $notif->id) }}',{method:'POST',headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json'}})"
             class="ni">
            <div class="ni-ic"><svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/></svg></div>
            <div>
              <span class="ni-t">{{ $notif->data['message'] ?? 'Nouveau contrat créé' }}</span>
              @if(isset($notif->data['reference']))<span class="ni-s">Réf: {{ $notif->data['reference'] }}</span>@endif
              <span class="ni-r">{{ $notif->created_at->diffForHumans() }}</span>
            </div>
          </a>
          @endforeach
          <form method="POST" action="{{ route('notifications.read') }}">
            @csrf
            <button class="np-all">Tout marquer comme lu</button>
          </form>
        </div>
      </div>
      @endif
      @endauth

      {{-- User pill --}}
      @auth
      <div style="position:relative" x-data="{ o:false }">
        <button class="user-pill" @click="o=!o" @click.outside="o=false">
          <div class="user-av-wrap">
            <img class="user-av" src="{{ auth()->user()->profile_photo ? asset(auth()->user()->profile_photo) : asset('images/default-avatar.png') }}" alt="{{ auth()->user()->name }}">
            <span class="user-online"></span>
          </div>
          <span class="user-name">{{ Str::limit(Auth::user()->name, 16) }}</span>
          <svg class="user-ch" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" :style="o&&'transform:rotate(180deg)'"><polyline points="6 9 12 15 18 9"/></svg>
        </button>
        <div class="drop-panel user-menu drop-right" style="display:none" x-show="o"
             x-transition:enter="dd-enter" x-transition:enter-start="dd-enter-start" x-transition:enter-end="dd-enter-end"
             x-transition:leave="dd-leave" x-transition:leave-start="dd-leave-start" x-transition:leave-end="dd-leave-end" x-cloak>
          <div class="um-hd">
            <div class="um-name">{{ Auth::user()->name }}</div>
            <div class="um-role">
              @if(auth()->user()->is_super_admin||auth()->user()->is_admin_principal) Super Administrateur
              @elseif(auth()->user()->is_admin) Administrateur
              @else Élève @endif
            </div>
          </div>
          <div class="di-sep"></div>
          <a href="{{ route('profile.show') }}" class="di">
            <div class="di-ic" style="background:linear-gradient(135deg,#3b82f6,#6366f1)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px;height:14px"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg></div>
            <span class="di-label">{{ __('ui.profile_settings') }}</span>
            <span class="di-arr">›</span>
          </a>
          <div class="di-sep"></div>
          <form method="POST" action="{{ route('logout') }}" style="margin:0">
            @csrf
            <button type="submit" class="di" style="color:rgba(230,57,80,.65)">
              <div class="di-ic" style="background:rgba(192,37,59,.12);border:1px solid rgba(192,37,59,.18)"><svg viewBox="0 0 24 24" fill="none" stroke="#e63950" stroke-width="2" style="width:14px;height:14px"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg></div>
              <span class="di-label">{{ __('ui.logout') }}</span>
            </button>
          </form>
        </div>
      </div>
      @else
      <a href="{{ route('login') }}" class="login-btn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
        <span>{{ __('ui.login') }}</span>
      </a>
      @endauth

      {{-- Hamburger animé --}}
      <button class="ham"
              x-data="{ open: false }"
              @click="open = !open; $dispatch('nav-toggle', { open: open })"
              :class="{ 'ham-open': open }"
              aria-label="Menu">
        <span class="ham-bar"></span>
        <span class="ham-bar"></span>
        <span class="ham-bar"></span>
      </button>
    </div>
  </div>
</nav>

{{-- MOBILE MENU --}}
<div class="mob-menu"
     x-data="{ o: false }"
     @nav-toggle.window="o = $event.detail.open"
     x-show="o"
     x-transition:enter="transition ease-out duration-250"
     x-transition:enter-start="opacity-0 -translate-y-3"
     x-transition:enter-end="opacity-100 translate-y-0"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0 -translate-y-2"
     x-cloak>
  <div class="mob-in">
    @auth
    <div class="mob-user">
      <img src="{{ auth()->user()->profile_photo ? asset(auth()->user()->profile_photo) : asset('images/default-avatar.png') }}" alt=" {{ auth()->user()->name }}" class="mob-user-av">
      <div>
        <div class="mob-user-name">{{ Auth::user()->name }}</div>
        <div class="mob-user-role">
          @if(auth()->user()->is_super_admin||auth()->user()->is_admin_principal) Super Admin
          @elseif(auth()->user()->is_admin) Administrateur
          @else Élève @endif
        </div>
      </div>
    </div>
    @endauth

    <a href="{{ url('a-propos') }}" class="ml">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
      {{ __('footer.links.home') }}
    </a>

    <div x-data="{ o:false }">
      <button class="ml" style="justify-content:space-between" @click="o=!o">
        <span style="display:flex;align-items:center;gap:12px">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px;flex-shrink:0"><path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
          {{ __("ui.services") }}
        </span>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:13px;height:13px;transition:.2s;flex-shrink:0" :style="o&&'transform:rotate(180deg)'"><polyline points="6 9 12 15 18 9"/></svg>
      </button>
      <div x-show="o" x-transition class="mob-sub">
        <div class="mob-services-intro">Accès rapides</div>
        @foreach($visibleServiceItems as $item)
          <article class="mob-service-shell" x-data="{ open:false }">
            <a href="{{ $item["href"] }}" class="mob-service-card">
              <div class="mob-service-icon" style="background:{{ $item["color"] }}"><i class="fas {{ $item["icon"] }}"></i></div>
              <div class="mob-service-copy">
                <div class="mob-service-top"><span class="mob-service-title">{{ $item["label"] }}</span>@if(!empty($item["badge"]))<span class="service-badge">{{ $item["badge"] }}</span>@endif</div>
                <div class="mob-service-desc">{{ $item["desc"] }}</div>
              </div>
            </a>
            @if(!empty($item["children"]))
              <button type="button" class="mob-service-toggle" @click="open=!open" :aria-expanded="open.toString()">
                <span>Dérouler les sous-liens</span>
                <span style="display:flex;align-items:center;gap:10px">
                  <span class="service-subcount">{{ count($item["children"]) }}</span>
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" :style="open&&'transform:rotate(180deg)'"><polyline points="6 9 12 15 18 9"/></svg>
                </span>
              </button>
              <div class="mob-service-links" x-show="open" x-transition x-cloak>
                @foreach($item["children"] as $child)
                  <a href="{{ $child["href"] }}" class="mob-service-link">
                    <div class="mob-service-link-copy">
                      <span class="mob-service-link-title">{{ $child["label"] }}</span>
                      <p class="mob-service-link-desc">{{ $child["desc"] }}</p>
                    </div>
                    <span class="mob-service-link-arrow">↗</span>
                  </a>
                @endforeach
              </div>
            @endif
          </article>
        @endforeach
      </div>
    </div>

    <a href="{{ route('contact.index') }}" class="ml">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
      {{ __('ui.contact') }}
    </a>

    <div class="mob-sep"></div>

    @auth
    <a href="{{ route('profile.show') }}" class="ml">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
      {{ __('ui.profile_settings') }}
    </a>
    <div class="mob-lang-row">
      <a href="{{ route('lang.switch','fr') }}" class="mob-lang-item"><img src="{{ asset('images/flags/fr.png') }}" alt="FR"> FR</a>
      <a href="{{ route('lang.switch','wo') }}" class="mob-lang-item"><img src="{{ asset('images/flags/wo.png') }}" alt="WO"> WO</a>
      <a href="{{ route('lang.switch','en') }}" class="mob-lang-item"><img src="{{ asset('images/flags/en.png') }}" alt="EN"> EN</a>
    </div>
    <form method="POST" action="{{ route('logout') }}" style="margin:4px 0 0">
      @csrf
      <button type="submit" class="ml danger">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        {{ __('ui.logout') }}
      </button>
    </form>
    @else
    <a href="{{ route('login') }}" style="display:flex;align-items:center;justify-content:center;gap:8px;padding:13px;margin:4px 0;border-radius:11px;background:#fff;color:#070b12;font-size:13px;font-weight:700">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width:14px;height:14px"><path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
      {{ __('ui.login') }}
    </a>
    @endauth
  </div>
</div>

{{-- FLASH MESSAGES --}}
@if(session('success') || session('error') || $errors->any())
<div class="flash-dock" x-data="{ show:true }" x-show="show" x-init="setTimeout(()=>show=false, 7500)"
     x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-3" x-transition:enter-end="opacity-100 translate-y-0"
     x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0 translate-y-3" x-cloak>
  @if(session('success'))
  <div class="flash-card ok">
    <div class="flash-ico ok"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg></div>
    <div class="flash-body"><div class="flash-ttl ok">Succès</div><div class="flash-msg">{{ session('success') }}</div></div>
    <button class="flash-x" @click="show=false"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
    <div class="flash-progress"></div>
  </div>
  @endif
  @if(session('error'))
  <div class="flash-card err">
    <div class="flash-ico err"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg></div>
    <div class="flash-body"><div class="flash-ttl err">Erreur</div><div class="flash-msg">{{ session('error') }}</div></div>
    <button class="flash-x" @click="show=false"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
    <div class="flash-progress"></div>
  </div>
  @endif
  @if($errors->any())
  <div class="flash-card err">
    <div class="flash-ico err"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></div>
    <div class="flash-body"><div class="flash-ttl err">Erreurs de validation</div><div class="flash-msg">@foreach($errors->all() as $err)<div>· {{ $err }}</div>@endforeach</div></div>
    <button class="flash-x" @click="show=false"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
    <div class="flash-progress"></div>
  </div>
  @endif
</div>
@endif

<main class="page-main">
  @yield('content')
</main>

@include('components.footer')

<button class="theme-fab" @click="toggle()" title="Changer le thème">
  <span x-show="!isDark">🌙</span>
  <span x-show="isDark">☀️</span>
</button>

<audio id="notification-sound" src="{{ asset('sounds/notifications.mp3') }}" preload="auto"></audio>

@auth
<script>window.userId={{ auth()->id() }};</script>
@endauth

<script>
function playNotificationSound(){
  const s=document.getElementById('notification-sound');
  if(s){s.currentTime=0;s.play().catch(()=>{});}
}
(function(){
  const nav=document.getElementById('mainNav');
  let ticking=false;
  window.addEventListener('scroll',function(){
    if(!ticking){
      requestAnimationFrame(function(){
        nav.classList.toggle('scrolled', window.scrollY > 28);
        ticking=false;
      });
      ticking=true;
    }
  });
})();

/* Verrouillage du scroll body quand le menu mobile est ouvert */
document.addEventListener('nav-toggle', (e) => {
    document.body.classList.toggle('nav-open', e.detail.open);
});
/* Fermer le menu mobile dès qu'on clique sur un lien interne */
document.addEventListener('click', (e) => {
    const link = e.target.closest('.mob-menu a[href]');
    if (link && !link.getAttribute('href').startsWith('#')) {
        document.body.classList.remove('nav-open');
    }
});
</script>

@auth
<script>
document.addEventListener('DOMContentLoaded',()=>{
  if(!window.Echo||!window.userId) return;
  const badge=document.getElementById('notif-badge');
  let n=parseInt(badge?.innerText||0);
  window.Echo.private(`App.Models.User.${window.userId}`).notification((notif)=>{
    playNotificationSound();
    n++;
    if(badge) badge.innerText=n;
  });
});
</script>
@endauth

<script>
document.addEventListener('alpine:init',()=>{
  Alpine.store('dropdowns',{
    openDropdown:null,
    open(n){this.openDropdown=n;},
    close(n){if(this.openDropdown===n)this.openDropdown=null;},
    isOpen(n){return this.openDropdown===n;}
  });
});
function themeManager(){
  return {
    isDark:false,
    initTheme(){
      const t=localStorage.getItem('theme');
      if(t==='dark'){this.isDark=true;document.documentElement.classList.add('dark');}
      else if(t==='light'){this.isDark=false;document.documentElement.classList.remove('dark');}
      else{this.isDark=window.matchMedia('(prefers-color-scheme:dark)').matches;if(this.isDark)document.documentElement.classList.add('dark');}
    },
    toggle(){
      this.isDark=!this.isDark;
      document.documentElement.classList.toggle('dark',this.isDark);
      localStorage.setItem('theme',this.isDark?'dark':'light');
    }
  };
}
</script>

{{-- CHATBOT --}}
<div class="chatbot-shell" x-data="aiChatbot()" x-init="init()" x-cloak>
  <div class="chatbot-container" x-show="isOpen"
       x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-3 scale-[.98]" x-transition:enter-end="opacity-100 translate-y-0 scale-100"
       x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 scale-100" x-transition:leave-end="opacity-0 translate-y-3 scale-[.98]"
       @keydown.escape.window="closeChat()" style="display:none">
    <div class="chatbot-window">
      <div class="chatbot-header">
        <div>
          <div class="chatbot-presence"><span class="chatbot-status-dot"></span><span>Assistant disponible</span></div>
          <div class="chatbot-title">Assistant AE-FAGARU</div>
          <div class="chatbot-subtitle">Une aide rapide pour les tarifs, les inscriptions, les horaires et l'orientation générale.</div>
        </div>
        <button type="button" @click="closeChat()" class="chatbot-close" aria-label="Fermer l'assistant">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>
      <div class="chatbot-messages" x-ref="messages">
        <div class="chatbot-chips" x-show="messages.length <= 1" style="display:none">
          <template x-for="prompt in quickPrompts" :key="prompt"><button type="button" class="chatbot-chip" @click="sendMessage(prompt)" x-text="prompt"></button></template>
        </div>
        <template x-for="(message, index) in messages" :key="`${message.type}-${index}`">
          <div class="message" :class="message.type">
            <div class="message-label" x-text="message.type === 'user' ? 'Vous' : 'Assistant'"></div>
            <div class="message-text" x-text="message.text"></div>
          </div>
        </template>
        <div class="message loading" x-show="isWaiting" style="display:none">
          <div class="message-label">Réponse en cours</div>
          <div class="chatbot-loading-dots"><span></span><span></span><span></span></div>
        </div>
      </div>
      <div class="chatbot-note">Pour une demande urgente ou sensible, l'équipe peut confirmer les détails par téléphone au 77 531 65 96.</div>
      <div class="chatbot-input">
        <input type="text" x-ref="input" x-model="userInput" @keydown.enter.prevent="sendMessage()" placeholder="Posez votre question ici..." :disabled="isWaiting" />
        <button type="button" @click="sendMessage()" :disabled="isWaiting || !userInput.trim()"><span x-show="!isWaiting">Envoyer</span><span x-show="isWaiting">Patientez</span></button>
      </div>
    </div>
  </div>
  <button class="chatbot-toggle" type="button" @click="toggleChat()" x-show="!isOpen" style="display:flex">
    <span class="chatbot-toggle-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg></span>
    <span class="chatbot-toggle-copy"><strong>Besoin d'aide ?</strong><span>Tarifs, horaires, inscription</span></span>
  </button>
</div>

<style>
@keyframes pulse{0%,100%{opacity:1}50%{opacity:.45}}
@keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-6px)}}
@keyframes bounce{0%,100%{transform:translateY(0)}50%{transform:translateY(-5px)}}
.chatbot-shell{position:fixed;right:22px;bottom:20px;z-index:1000}
.chatbot-container{position:fixed;right:22px;bottom:96px;width:min(420px,calc(100vw - 36px));height:min(640px,calc(100vh - 150px));border-radius:24px;overflow:hidden;background:linear-gradient(180deg,rgba(13,21,32,.98),rgba(7,11,18,.98));border:1px solid rgba(255,255,255,.08);box-shadow:0 28px 90px rgba(0,0,0,.42);backdrop-filter:blur(26px)}
html:not(.dark) .chatbot-container{background:linear-gradient(180deg,rgba(255,255,255,.98),rgba(248,250,252,.98));border-color:rgba(15,23,42,.08);box-shadow:0 26px 70px rgba(15,23,42,.16)}
.chatbot-window{display:flex;flex-direction:column;height:100%}
.chatbot-header{padding:18px 18px 16px;background:radial-gradient(circle at top right,rgba(212,170,85,.18),transparent 42%),linear-gradient(135deg,rgba(192,37,59,.96),rgba(101,27,35,.94) 52%,rgba(184,146,58,.94));color:#fff;display:flex;align-items:flex-start;justify-content:space-between;gap:12px}
.chatbot-presence{display:inline-flex;align-items:center;gap:8px;margin-bottom:10px;font-size:10px;font-weight:800;letter-spacing:.18em;text-transform:uppercase;color:rgba(255,255,255,.82)}
.chatbot-status-dot{width:8px;height:8px;border-radius:999px;background:#7df2af;box-shadow:0 0 0 6px rgba(125,242,175,.16);animation:pulse 2s infinite}
.chatbot-title{margin-bottom:6px;font-family:var(--serif);font-size:24px;line-height:1;letter-spacing:-.03em}
.chatbot-subtitle{max-width:280px;font-size:12.5px;line-height:1.5;color:rgba(255,255,255,.78)}
.chatbot-close{width:40px;height:40px;border-radius:12px;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;color:#fff;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.14);cursor:pointer;transition:all .16s ease}
.chatbot-close svg{width:18px;height:18px}
.chatbot-close:hover{transform:rotate(90deg);background:rgba(255,255,255,.14)}
.chatbot-messages{flex:1;display:flex;flex-direction:column;gap:12px;padding:16px;overflow-y:auto;background:radial-gradient(circle at 0 0,rgba(212,170,85,.06),transparent 34%),linear-gradient(180deg,rgba(255,255,255,.02),rgba(255,255,255,0))}
html:not(.dark) .chatbot-messages{background:radial-gradient(circle at 0 0,rgba(212,170,85,.07),transparent 34%),linear-gradient(180deg,rgba(15,23,42,.015),rgba(15,23,42,0))}
.chatbot-chips{display:flex;flex-wrap:wrap;gap:8px}
.chatbot-chip{padding:8px 12px;border-radius:999px;border:1px solid rgba(255,255,255,.08);background:rgba(255,255,255,.05);color:rgba(255,255,255,.8);font-size:11.5px;font-weight:600;cursor:pointer;transition:all .16s ease}
.chatbot-chip:hover{background:rgba(255,255,255,.09);border-color:rgba(212,170,85,.24);color:#fff}
html:not(.dark) .chatbot-chip{background:rgba(15,23,42,.035);border-color:rgba(15,23,42,.08);color:rgba(17,24,39,.78)}
.message{max-width:88%;padding:12px 14px;border-radius:18px;font-size:13px;line-height:1.6;white-space:pre-line;animation:fadeUp .22s ease-out}
.message.bot{align-self:flex-start;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.06);color:rgba(255,255,255,.86)}
.message.user{align-self:flex-end;margin-left:auto;background:linear-gradient(135deg,var(--red),#7c1525);box-shadow:0 14px 28px rgba(192,37,59,.22);color:#fff}
html:not(.dark) .message.bot{background:rgba(15,23,42,.04);border-color:rgba(15,23,42,.06);color:#1f2937}
.message-label{margin-bottom:6px;font-size:10px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:rgba(255,255,255,.42)}
.message.user .message-label{color:rgba(255,255,255,.65)}
html:not(.dark) .message-label{color:rgba(17,24,39,.42)}
.chatbot-loading-dots{display:inline-flex;align-items:center;gap:6px}
.chatbot-loading-dots span{width:7px;height:7px;border-radius:999px;background:rgba(255,255,255,.45);animation:bounce 1.2s infinite}
.chatbot-loading-dots span:nth-child(2){animation-delay:.15s}
.chatbot-loading-dots span:nth-child(3){animation-delay:.3s}
.chatbot-note{padding:0 16px 12px;font-size:11px;line-height:1.5;color:rgba(255,255,255,.42)}
html:not(.dark) .chatbot-note{color:rgba(17,24,39,.46)}
.chatbot-input{display:flex;align-items:center;gap:10px;padding:14px 16px 16px;background:rgba(255,255,255,.02);border-top:1px solid rgba(255,255,255,.06)}
html:not(.dark) .chatbot-input{background:rgba(15,23,42,.02);border-top-color:rgba(15,23,42,.06)}
.chatbot-input input{flex:1;height:48px;padding:0 16px;border-radius:14px;border:1px solid rgba(255,255,255,.08);background:rgba(255,255,255,.05);color:rgba(255,255,255,.9);font-family:var(--sans);font-size:13px;transition:all .16s ease}
.chatbot-input input::placeholder{color:rgba(255,255,255,.35)}
.chatbot-input input:focus{outline:none;border-color:rgba(212,170,85,.4);box-shadow:0 0 0 4px rgba(212,170,85,.12)}
html:not(.dark) .chatbot-input input{background:#fff;border-color:rgba(15,23,42,.1);color:#111827}
html:not(.dark) .chatbot-input input::placeholder{color:rgba(17,24,39,.36)}
.chatbot-input button{min-width:108px;height:48px;padding:0 18px;border:none;border-radius:14px;background:linear-gradient(135deg,var(--red),#7c1525);color:#fff;font-size:12.5px;font-weight:800;letter-spacing:.04em;cursor:pointer;transition:all .16s ease}
.chatbot-input button:hover:not(:disabled){transform:translateY(-1px);box-shadow:0 12px 24px rgba(192,37,59,.26)}
.chatbot-input button:disabled{opacity:.55;cursor:not-allowed;box-shadow:none}
.chatbot-toggle{display:inline-flex;align-items:center;gap:12px;min-width:208px;padding:12px 15px;border:none;border-radius:999px;background:linear-gradient(135deg,rgba(192,37,59,.98),rgba(113,28,39,.98) 58%,rgba(184,146,58,.98));color:#fff;cursor:pointer;box-shadow:0 18px 36px rgba(192,37,59,.24);animation:float 3s ease-in-out infinite;transition:all .16s ease}
.chatbot-toggle:hover{transform:translateY(-2px);box-shadow:0 22px 42px rgba(192,37,59,.3)}
.chatbot-toggle-icon{width:42px;height:42px;border-radius:999px;display:inline-flex;align-items:center;justify-content:center;background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.14)}
.chatbot-toggle-icon svg{width:20px;height:20px}
.chatbot-toggle-copy{display:flex;flex-direction:column;align-items:flex-start;text-align:left;gap:2px}
.chatbot-toggle-copy strong{font-size:13px;font-weight:800}
.chatbot-toggle-copy span{font-size:11px;color:rgba(255,255,255,.78)}
.chatbot-messages::-webkit-scrollbar{width:5px}
.chatbot-messages::-webkit-scrollbar-thumb{background:rgba(212,170,85,.28);border-radius:999px}
@media(max-width:640px){.chatbot-shell,.chatbot-container{right:14px}.chatbot-container{left:14px;width:auto;bottom:94px;height:min(620px,calc(100vh - 132px))}.chatbot-toggle{min-width:0;width:60px;height:60px;padding:0;justify-content:center}.chatbot-toggle-copy{display:none}.chatbot-toggle-icon{width:60px;height:60px;background:transparent;border:none}}
@media(max-width:420px){.chatbot-header{padding:16px 16px 14px}.chatbot-title{font-size:22px}.chatbot-subtitle{font-size:12px}.chatbot-input{padding:12px 12px 14px}.chatbot-input input{height:44px;padding:0 14px;font-size:12.5px}.chatbot-input button{min-width:92px;height:44px}}
</style>

<script>
function aiChatbot() {
  return {
    isOpen: false,
    userInput: "",
    messages: [],
    isWaiting: false,
    endpoint: @json(route("ai.chat")),
    quickPrompts: ["Quels sont vos tarifs ?", "Comment s'inscrire ?", "Quels sont vos horaires ?"],
    init() {
      this.messages = [{ type: "bot", text: `Bonjour, je suis l'assistant AE-FAGARU.\nJe peux vous guider sur les formules, les tarifs, l'inscription, les disponibilités et les démarches utiles.\nDites-moi simplement ce que vous cherchez.` }];
    },
    toggleChat() {
      this.isOpen = !this.isOpen;
      if (this.isOpen) this.$nextTick(() => { this.scrollToEnd(); this.$refs.input?.focus(); });
    },
    closeChat() { this.isOpen = false; },
    scrollToEnd() {
      if (!this.$refs.messages) return;
      this.$refs.messages.scrollTo({ top: this.$refs.messages.scrollHeight, behavior: "smooth" });
    },
    async sendMessage(preset = null) {
      const message = (preset ?? this.userInput).trim();
      if (!message || this.isWaiting) return;
      this.userInput = "";
      this.messages.push({ type: "user", text: message });
      this.isWaiting = true;
      this.$nextTick(() => this.scrollToEnd());
      try {
        const response = await this.getAIResponse(message);
        this.messages.push({ type: "bot", text: response });
      } catch {
        this.messages.push({ type: "bot", text: this.getFallbackResponse(message) });
      } finally {
        this.isWaiting = false;
        this.$nextTick(() => { this.scrollToEnd(); this.$refs.input?.focus(); });
      }
    },
    async getAIResponse(userMessage) {
      const fallback = this.getFallbackResponse(userMessage);
      try {
        const response = await fetch(this.endpoint, {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            "Accept": "application/json",
            "X-Requested-With": "XMLHttpRequest",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')?.content || "",
          },
          body: JSON.stringify({ message: userMessage, context: "general" }),
        });
        if (!response.ok) {
          if ([401, 419, 422].includes(response.status)) return fallback;
          throw new Error(`Chat request failed with status ${response.status}`);
        }
        const data = await response.json();
        return (data.answer || data.response || "").trim() || fallback;
      } catch (error) {
        console.error("AE-FAGARU chatbot error:", error);
        return fallback;
      }
    },
    getFallbackResponse(message) {
      const text = message.toLowerCase();
      if (/(prix|tarif|co[uû]t|montant|paiement)/.test(text)) return "Nos formules varient selon le parcours choisi. Pour un montant exact et à jour, le plus fiable reste une demande de devis ou un appel au 77 531 65 96.";
      if (/(inscription|inscrire|devis|formule|permis)/.test(text)) return "Vous pouvez démarrer avec la fiche de renseignements ou une demande de devis. Si vous le souhaitez, je peux aussi vous orienter vers les étapes d'inscription adaptées.";
      if (/(horaire|horaires|disponibilit|planning|rendez-vous|reservation|réservation)/.test(text)) return "AE-FAGARU vous accueille du lundi au samedi, de 8h à 18h. Pour confirmer un créneau précis, contactez directement l'équipe.";
      if (/(contact|telephone|téléphone|email|mail|adresse)/.test(text)) return "Vous pouvez joindre AE-FAGARU au 77 531 65 96 ou au 78 126 27 19, ou écrire à contact@fagaru.com.";
      return "Je peux vous aider sur les formules, les tarifs, l'inscription, les horaires et les disponibilités. Si votre demande est très spécifique, l'équipe AE-FAGARU pourra la confirmer directement par téléphone.";
    },
  };
}
</script>
@livewireScripts
</body>
</html>