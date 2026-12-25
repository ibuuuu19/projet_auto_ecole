@extends('layouts.app')

@section('title', __('clients.title'))

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400&family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@endpush

@section('content')
<style>
/* ═══════════════════════════════════════════════════════════════
   CLIENTS INDEX — AE-FAGARU PRESTIGE
   Bebas Neue · Cormorant Garamond · DM Sans · DM Mono
   Gold Vermeil · Encre · Dark & Light
═══════════════════════════════════════════════════════════════ */

/* ── DARK ── */
:root {
    --bg:#050508; --k1:#09090f; --k2:#0f1018; --k3:#141521; --k4:#1b1d2c;
    --t1:#eceae0; --t2:#aaacbe; --t3:#60627a; --t4:#3a3d54;
    --b1:rgba(255,255,255,.042); --b2:rgba(255,255,255,.082); --b3:rgba(255,255,255,.15);
    --gold:#c9a84c; --gh:#eacc7c; --gd:#9e7c28;
    --gx:rgba(201,168,76,.07); --gxx:rgba(201,168,76,.16); --glow:rgba(201,168,76,.30);
    --amb:#d4870e; --amb2:#f0a030;
    --red:#bf2f3e; --rx:rgba(191,47,62,.12);
    --grn:#2ea876; --gnx:rgba(46,168,118,.11);
    --blue:#2d88d0; --bx:rgba(45,136,208,.10);
    --fD:'Bebas Neue',sans-serif; --fS:'Cormorant Garamond',serif;
    --fB:'DM Sans',sans-serif; --fM:'DM Mono',monospace;
    --eL:cubic-bezier(.19,1,.22,1); --eS:cubic-bezier(.34,1.56,.64,1); --eC:cubic-bezier(.77,0,.175,1);
}

/* ── LIGHT ── */
html:not(.dark) {
    --bg:#f5f4ef; --k1:#ffffff; --k2:#f0ede6; --k3:#e8e4da; --k4:#ddd9ce;
    --t1:#0a0b15; --t2:#2e3248; --t3:#6a6e8a; --t4:#a0a4bc;
    --b1:rgba(0,0,0,.05); --b2:rgba(0,0,0,.09); --b3:rgba(0,0,0,.16);
    --gold:#9e7c28; --gh:#c8972a; --gd:#78580e;
    --gx:rgba(158,124,40,.07); --gxx:rgba(158,124,40,.15); --glow:rgba(158,124,40,.22);
    --amb:#b05c08; --amb2:#d47010;
    --red:#c02030; --rx:rgba(192,32,48,.08);
    --grn:#20906a; --gnx:rgba(32,144,106,.09);
    --blue:#1a6aaa; --bx:rgba(26,106,170,.09);
}

/* ── RESET ── */
.cl*, .cl *::before, .cl *::after { box-sizing:border-box; margin:0; padding:0; }
.cl {
    background:var(--bg); color:var(--t1); font-family:var(--fB);
    min-height:100vh; overflow-x:hidden; transition:background .38s,color .38s;
}

/* ════════════════════
   KEYFRAMES
════════════════════ */
@keyframes clGold  { 0%{background-position:-300% center}100%{background-position:300% center} }
@keyframes clPulse { 0%,100%{transform:scale(1);opacity:1}50%{transform:scale(2.2);opacity:.25} }
@keyframes clAur1  { 0%,100%{transform:translate(0,0) scale(1)}50%{transform:translate(2%,4%) scale(1.06)} }
@keyframes clAur2  { 0%,100%{transform:translate(0,0) scale(1)}50%{transform:translate(-4%,-3%) scale(1.09)} }
@keyframes clGrain { 0%,100%{transform:translate(0,0)}20%{transform:translate(-2%,-3%)}40%{transform:translate(3%,-1%)}60%{transform:translate(-1%,4%)}80%{transform:translate(2%,-2%)} }
@keyframes clReveal{ from{opacity:0;transform:translateY(36px);filter:blur(5px)}to{opacity:1;transform:none;filter:none} }
@keyframes clScan  { 0%{top:-80%}100%{top:180%} }
@keyframes clShim  { 0%{left:-60%}40%{left:130%}100%{left:130%} }
@keyframes clSlideD{ from{opacity:0;transform:scale(.94) translateY(14px)}to{opacity:1;transform:none} }
@keyframes clCount { from{transform:scale(1.5);filter:blur(8px);opacity:0}to{transform:none;filter:none;opacity:1} }
@keyframes clAvRing{ 0%,100%{box-shadow:0 0 0 0 var(--glow)}50%{box-shadow:0 0 0 5px transparent} }

/* ════════════════════
   BACKGROUND
════════════════════ */
.cl-noise {
    position:fixed;inset:0;z-index:9997;pointer-events:none;
    background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
    background-size:200px; animation:clGrain .42s steps(1) infinite;
}
html.dark       .cl-noise { opacity:.022; }
html:not(.dark) .cl-noise { opacity:.006; }

.cl-aurora { position:fixed;inset:0;z-index:0;pointer-events:none;overflow:hidden; }
.cl-orb { position:absolute;border-radius:50%;filter:blur(100px); }
.cl-orb-1 { width:64vw;height:64vw;top:-22%;left:-12%;background:radial-gradient(circle,rgba(201,168,76,.07) 0%,transparent 65%);animation:clAur1 28s ease-in-out infinite; }
.cl-orb-2 { width:52vw;height:52vw;bottom:-26%;right:-12%;background:radial-gradient(circle,rgba(212,135,14,.055) 0%,transparent 65%);animation:clAur2 22s ease-in-out infinite; }
.cl-orb-3 { width:28vw;height:28vw;top:44%;left:60%;background:radial-gradient(circle,rgba(45,136,208,.04) 0%,transparent 65%);animation:clAur1 34s ease-in-out infinite reverse; }

.cl-grid {
    position:fixed;inset:0;z-index:0;pointer-events:none;
    background-image:linear-gradient(rgba(201,168,76,.022) 1px,transparent 1px),
                     linear-gradient(90deg,rgba(201,168,76,.022) 1px,transparent 1px);
    background-size:80px 80px;
    mask-image:radial-gradient(ellipse 82% 60% at 50% 18%,#000 12%,transparent 100%);
}
.cl-prog {
    position:fixed;top:0;left:0;right:0;height:2px;z-index:9999;
    background:linear-gradient(90deg,var(--red),var(--gh),var(--gold),var(--amb2));
    background-size:300% auto;animation:clGold 4s linear infinite;
    transform-origin:left;transform:scaleX(0);box-shadow:0 0 12px var(--glow);
}

/* ════════════════════
   LAYOUT
════════════════════ */
.cl-wrap { max-width:1340px;margin:0 auto;padding:4.5rem 2.5rem 7rem;position:relative;z-index:10; }
@media(max-width:900px){ .cl-wrap{ padding:3.5rem 1.4rem 5rem; } }

/* ════════════════════
   REVEAL
════════════════════ */
.rv { opacity:0;transform:translateY(36px);filter:blur(4px);transition:opacity .9s var(--eL),transform .9s var(--eL),filter .78s; }
.rv.on { opacity:1;transform:none;filter:none; }
.d1{transition-delay:.06s} .d2{transition-delay:.13s} .d3{transition-delay:.20s}
.d4{transition-delay:.27s} .d5{transition-delay:.34s}

/* ════════════════════
   UTILS
════════════════════ */
.g-txt {
    background:linear-gradient(90deg,var(--amb) 0%,var(--gh) 40%,#f5e49a 55%,var(--gh) 70%,var(--amb) 100%);
    background-size:260% auto;
    -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
    animation:clGold 5s linear infinite;
}
.cl-rule { height:1px;background:linear-gradient(to right,transparent,rgba(201,168,76,.45),transparent); }
.cl-rule--hv { height:1px;background:linear-gradient(to right,transparent,rgba(201,168,76,.65) 30%,rgba(201,168,76,.65) 70%,transparent); }

/* ════════════════════
   HERO
════════════════════ */
.cl-hero { margin-bottom:3.5rem;position:relative; }
.cl-hero__inner { display:flex;align-items:flex-end;justify-content:space-between;gap:2rem;flex-wrap:wrap;margin-bottom:2.6rem; }
.cl-hero__vline { position:absolute;left:-1.8rem;top:.4rem;bottom:.3rem;width:1px;background:linear-gradient(to bottom,var(--gold),transparent);opacity:.4; }

.cl-eyebrow {
    font-family:var(--fM);font-size:.58rem;letter-spacing:.32em;text-transform:uppercase;
    color:var(--gold);display:inline-flex;align-items:center;gap:12px;margin-bottom:1.3rem;
}
.cl-eyebrow::before { content:'';width:28px;height:1px;background:var(--gold);flex-shrink:0;opacity:.7; }
.cl-eyebrow-dot { width:7px;height:7px;border-radius:50%;background:var(--gold);animation:clPulse 2.4s ease infinite;flex-shrink:0;display:inline-block;margin-right:-4px; }

.cl-hero__title {
    font-family:var(--fD);font-size:clamp(3.2rem,7vw,7rem);
    letter-spacing:.04em;line-height:.88;color:var(--t1);transition:color .35s;
}
.cl-hero__sub {
    font-size:.94rem;color:var(--t3);margin-top:.85rem;font-weight:300;
    font-style:italic;line-height:1.9;max-width:480px;
}

/* Back link */
.cl-back {
    display:inline-flex;align-items:center;gap:7px;
    font-family:var(--fM);font-size:.6rem;letter-spacing:.16em;text-transform:uppercase;
    color:var(--t3);text-decoration:none;margin-bottom:2rem;
    border-bottom:1px solid var(--b1);padding-bottom:3px;
    transition:color .3s,border-color .3s;
}
.cl-back:hover { color:var(--gold);border-color:var(--gxx); }
.cl-back-arr { transition:transform .3s; }
.cl-back:hover .cl-back-arr { transform:translateX(-5px); }

/* CTA button */
.cl-cta {
    display:inline-flex;align-items:center;gap:10px;padding:.95rem 2.2rem;
    background:linear-gradient(135deg,var(--gold) 0%,#8b6914 60%,var(--gold) 100%);
    background-size:200% auto;
    color:#030308;border:none;border-radius:2px;cursor:pointer;
    font-family:var(--fM);font-size:.68rem;font-weight:600;letter-spacing:.18em;text-transform:uppercase;
    position:relative;overflow:hidden;text-decoration:none;
    transition:background-position .5s,transform .35s var(--eL),box-shadow .35s;
    box-shadow:0 8px 28px var(--glow);white-space:nowrap;flex-shrink:0;
}
.cl-cta::before { content:'';position:absolute;top:0;left:-60%;width:40%;height:100%;background:linear-gradient(90deg,transparent,rgba(255,255,255,.26),transparent);transform:skewX(-20deg);animation:clShim 3.5s ease-in-out infinite; }
.cl-cta > * { position:relative;z-index:1; }
.cl-cta:hover { background-position:right center;transform:translateY(-2px);box-shadow:0 14px 44px var(--glow); }
.cl-cta .arr { transition:transform .3s; }
.cl-cta:hover .arr { transform:translateX(5px); }

/* ════════════════════
   PANEL
════════════════════ */
.cl-panel {
    background:rgba(255,255,255,.028);border:1px solid var(--b2);border-radius:2px;
    position:relative;overflow:visible;backdrop-filter:blur(14px);
    transition:border-color .38s,background .32s,box-shadow .38s;
}
html.dark    .cl-panel { box-shadow:0 4px 24px rgba(0,0,0,.45); }
html:not(.dark) .cl-panel { background:#fff;border-color:rgba(0,0,0,.09);box-shadow:0 2px 20px rgba(0,0,0,.06);backdrop-filter:none; }
.cl-panel::before { content:'';position:absolute;top:0;left:0;right:0;height:1px;background:linear-gradient(90deg,transparent,var(--gold),transparent);opacity:.6;pointer-events:none;clip-path:inset(0); }
.cl-panel:focus-within { border-color:var(--gxx); }

.cl-ph { display:flex;align-items:center;gap:1.4rem;padding:1.45rem 2rem;border-bottom:1px solid var(--b1);background:rgba(201,168,76,.018);transition:background .3s; }
html:not(.dark) .cl-ph { background:rgba(249,248,244,.9);border-bottom-color:rgba(0,0,0,.07); }
.cl-art { font-family:var(--fM);font-size:.5rem;letter-spacing:.25em;text-transform:uppercase;color:var(--gold);white-space:nowrap;display:flex;align-items:center;gap:8px; }
.cl-art::after { content:'';width:18px;height:1px;background:rgba(201,168,76,.35); }
.cl-ph-icon {
    width:42px;height:42px;flex-shrink:0;border-radius:2px;
    border:1px solid rgba(201,168,76,.22);background:var(--gx);
    display:flex;align-items:center;justify-content:center;
    color:var(--gold);font-size:.88rem;
    transition:all .42s var(--eS);
}
html:not(.dark) .cl-ph-icon { border-color:rgba(158,124,40,.3);background:rgba(158,124,40,.07); }
.cl-ph:hover .cl-ph-icon { background:var(--gold);color:#030308;border-color:var(--gold);transform:rotate(-6deg) scale(1.14);box-shadow:0 8px 24px var(--glow); }
.cl-ph-title { font-family:var(--fS);font-size:1.08rem;font-weight:600;color:var(--t1);line-height:1.2; }
.cl-ph-sub { font-family:var(--fM);font-size:.5rem;letter-spacing:.16em;text-transform:uppercase;color:var(--t3);margin-top:.2rem; }

/* ════════════════════
   SEARCH
════════════════════ */
.cl-search-body { padding:1.4rem 1.8rem; }
.cl-iw {
    position:relative;display:flex;align-items:center;
    background:var(--k1);border:1px solid var(--b2);border-radius:2px;
    transition:border-color .28s,box-shadow .28s,background .22s,transform .18s;
    overflow:hidden;flex:1;
}
.cl-iw:focus-within { border-color:var(--gold);background:var(--k2);box-shadow:0 0 0 3px var(--gx);transform:translateY(-1px); }
html:not(.dark) .cl-iw { background:#fff;border-color:rgba(0,0,0,.14); }
html:not(.dark) .cl-iw:focus-within { background:#fffef8;box-shadow:0 0 0 3px rgba(158,124,40,.12);border-color:var(--gold); }
.cl-iw-ico { padding:0 .55rem 0 .9rem;color:var(--t3);flex-shrink:0;font-size:.88rem;transition:color .28s;width:2.1rem;text-align:center; }
.cl-iw:focus-within .cl-iw-ico { color:var(--gold); }
.cl-iw-shim { position:absolute;bottom:0;left:10%;right:10%;height:1px;background:linear-gradient(to right,transparent,var(--gold),transparent);opacity:0;transition:opacity .32s; }
.cl-iw:focus-within .cl-iw-shim { opacity:1; }
.cl-input { flex:1;padding:.88rem 1rem;background:transparent;border:none;outline:none;color:var(--t1);font-family:var(--fB);font-size:.9rem;min-width:0; }
.cl-input::placeholder { color:var(--t4);font-weight:300; }

.cl-search-btn {
    display:inline-flex;align-items:center;gap:8px;padding:.88rem 1.5rem;
    background:linear-gradient(135deg,var(--gold) 0%,#8b6914 60%,var(--gold) 100%);
    background-size:200% auto;
    color:#030308;border:none;border-radius:2px;cursor:pointer;
    font-family:var(--fM);font-size:.62rem;letter-spacing:.16em;text-transform:uppercase;font-weight:500;
    white-space:nowrap;position:relative;overflow:hidden;flex-shrink:0;
    transition:background-position .5s,transform .35s var(--eL),box-shadow .35s;
    box-shadow:0 6px 24px var(--glow);
}
.cl-search-btn::before { content:'';position:absolute;top:0;left:-60%;width:40%;height:100%;background:linear-gradient(90deg,transparent,rgba(255,255,255,.24),transparent);transform:skewX(-20deg);animation:clShim 3.5s ease-in-out infinite; }
.cl-search-btn > * { position:relative;z-index:1; }
.cl-search-btn:hover { background-position:right center;transform:translateY(-2px);box-shadow:0 12px 36px var(--glow); }

.cl-clear-btn {
    display:inline-flex;align-items:center;gap:7px;padding:.88rem 1.2rem;
    background:var(--k2);border:1px solid var(--b2);border-radius:2px;
    color:var(--t3);font-family:var(--fM);font-size:.62rem;letter-spacing:.12em;text-transform:uppercase;
    cursor:pointer;text-decoration:none;transition:all .28s;white-space:nowrap;flex-shrink:0;
}
.cl-clear-btn:hover { border-color:var(--gxx);color:var(--gold);background:var(--gx); }

/* ════════════════════
   TABLE
════════════════════ */
.cl-tscroll { overflow-x:auto;-webkit-overflow-scrolling:touch; }
.cl-tscroll::-webkit-scrollbar { height:3px; }
.cl-tscroll::-webkit-scrollbar-thumb { background:linear-gradient(90deg,var(--gold),var(--amb));border-radius:2px; }

.cl-tbl { width:100%;border-collapse:collapse;min-width:860px; }
.cl-tbl thead tr { border-bottom:1px solid rgba(201,168,76,.14); }
html:not(.dark) .cl-tbl thead tr { border-bottom-color:rgba(0,0,0,.08);background:rgba(249,248,244,.9); }
.cl-tbl th {
    padding:1.1rem 1.4rem;text-align:left;
    font-family:var(--fM);font-size:.54rem;letter-spacing:.2em;text-transform:uppercase;
    color:var(--gold);font-weight:500;white-space:nowrap;user-select:none;
}
html:not(.dark) .cl-tbl th { color:var(--gold); }

.cl-tbl tbody tr { border-bottom:1px solid var(--b1);transition:background .22s;position:relative; }
.cl-tbl tbody tr:last-child { border-bottom:none; }
.cl-tbl tbody tr:hover { background:rgba(201,168,76,.025); }
html:not(.dark) .cl-tbl tbody tr { border-bottom-color:rgba(0,0,0,.055); }
html:not(.dark) .cl-tbl tbody tr:hover { background:rgba(201,168,76,.035); }

.cl-tbl td { padding:1.05rem 1.4rem;vertical-align:middle;color:var(--t2);font-size:.88rem; }
html:not(.dark) .cl-tbl td { color:#3a3f52; }

/* ── Avatar cell ── */
.cl-av-wrap { display:flex;align-items:center;gap:.9rem; }
.cl-av {
    width:42px;height:42px;flex-shrink:0;border-radius:2px;
    border:1px solid rgba(201,168,76,.22);overflow:hidden;
    position:relative;transition:all .38s var(--eS);
    display:flex;align-items:center;justify-content:center;
    font-family:var(--fD);font-size:1.2rem;letter-spacing:.04em;color:var(--gold);
    background:rgba(201,168,76,.06);
}
html:not(.dark) .cl-av { border-color:rgba(158,124,40,.25);background:rgba(158,124,40,.07); }
.cl-av img { width:100%;height:100%;object-fit:cover;position:absolute;inset:0; }
/* Gold overlay on row hover */
.cl-tbl tbody tr:hover .cl-av { border-color:var(--gold);box-shadow:0 0 0 2px var(--gxx); }
.cl-av::after { content:'';position:absolute;inset:0;background:var(--gold);opacity:0;transition:opacity .3s;z-index:1; }
.cl-tbl tbody tr:hover .cl-av::after { opacity:.15; }

/* ── Name cell ── */
.cl-name {
    font-family:var(--fS);font-size:1rem;font-weight:600;color:var(--t1);
    text-decoration:none;transition:color .25s;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:140px;display:block;
}
html:not(.dark) .cl-name { color:#0a0b15; }
.cl-tbl tbody tr:hover .cl-name { color:var(--gold); }
html:not(.dark) .cl-tbl tbody tr:hover .cl-name { color:var(--gd); }

.cl-email {
    font-family:var(--fM);font-size:.62rem;letter-spacing:.05em;color:var(--t3);
    text-decoration:none;transition:color .25s;display:block;margin-top:.06rem;
    white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:200px;
}
.cl-email:hover { color:var(--gold); }

/* ── Identity badge ── */
.cl-id-badge {
    display:inline-flex;align-items:center;gap:5px;
    font-family:var(--fM);font-size:.62rem;letter-spacing:.08em;
    color:var(--t2);padding:.3rem .7rem;
    border:1px solid var(--b2);border-radius:2px;background:var(--k2);
    transition:border-color .25s,background .25s;
}
html:not(.dark) .cl-id-badge { background:rgba(240,237,230,.8);border-color:rgba(0,0,0,.08);color:#3a3f52; }
.cl-tbl tbody tr:hover .cl-id-badge { border-color:var(--gxx);background:var(--gx); }

/* ── Creator cell ── */
.cl-creator-name { font-weight:500;color:var(--t1);font-size:.86rem;transition:color .25s; }
html:not(.dark) .cl-creator-name { color:#0a0b15; }
.cl-creator-email { font-family:var(--fM);font-size:.6rem;letter-spacing:.04em;color:var(--t3);margin-top:.06rem; }

/* ════════════════════
   DROPDOWN
════════════════════ */
.cl-dw { position:relative;display:inline-block; }
.cl-dbtn {
    width:34px;height:34px;border-radius:2px;
    border:1px solid rgba(201,168,76,.2);background:rgba(201,168,76,.05);
    display:flex;align-items:center;justify-content:center;
    color:var(--gold);font-size:.8rem;cursor:pointer;
    transition:all .35s var(--eS);
}
html:not(.dark) .cl-dbtn { border-color:rgba(158,124,40,.28);background:rgba(158,124,40,.06); }
.cl-dbtn:hover { background:var(--gold);color:#030308;border-color:var(--gold);transform:rotate(90deg) scale(1.1);box-shadow:0 6px 20px var(--glow); }

.cl-dmenu {
    position:absolute;right:0;top:calc(100% + 8px);
    min-width:210px;z-index:50;
    background:var(--k2);border:1px solid var(--b2);border-radius:2px;
    overflow:hidden;display:none;
    box-shadow:0 28px 80px rgba(0,0,0,.65),0 0 0 1px rgba(201,168,76,.06) inset;
}
html:not(.dark) .cl-dmenu { background:#fff;border-color:rgba(0,0,0,.12);box-shadow:0 16px 48px rgba(0,0,0,.16); }
.cl-dmenu.open { display:block;animation:clSlideD .2s var(--eS) both; }
.cl-dmenu::before { content:'';display:block;height:1px;background:linear-gradient(90deg,transparent,var(--gold),transparent); }

.cl-ditem {
    display:flex;align-items:center;gap:.85rem;padding:.8rem 1.1rem;
    font-size:.8rem;color:var(--t2);text-decoration:none;
    background:none;border:none;cursor:pointer;width:100%;text-align:left;
    border-left:2px solid transparent;
    transition:all .22s var(--eL);position:relative;overflow:hidden;
}
html:not(.dark) .cl-ditem { color:#3a3f52; }
.cl-ditem:hover { border-left-color:var(--gold);color:var(--t1);background:var(--gx);padding-left:1.4rem; }
html:not(.dark) .cl-ditem:hover { color:#0a0b15; }
.cl-ditem.del { color:var(--red); }
.cl-ditem.del:hover { background:rgba(191,47,62,.06);border-left-color:var(--red); }
.cl-ditem > i { width:15px;text-align:center;flex-shrink:0; }
.cl-dsep { height:1px;background:var(--b1);margin:3px 0; }
html:not(.dark) .cl-dsep { background:rgba(0,0,0,.06); }

/* ════════════════════
   EMPTY STATE
════════════════════ */
.cl-empty { display:flex;flex-direction:column;align-items:center;padding:5rem 2rem;gap:1.2rem;text-align:center; }
.cl-empty-ic {
    width:64px;height:64px;border-radius:2px;
    border:1px solid var(--b2);background:rgba(201,168,76,.04);
    display:flex;align-items:center;justify-content:center;
    font-size:1.7rem;color:var(--gold);opacity:.38;
}
.cl-empty-txt { font-family:var(--fM);font-size:.78rem;letter-spacing:.1em;color:var(--t3); }

/* ════════════════════
   PAGINATION
════════════════════ */
.cl-pag { display:flex;justify-content:center;padding:1.2rem 1.5rem;border-top:1px solid var(--b1);background:rgba(201,168,76,.015); }
html:not(.dark) .cl-pag { border-top-color:rgba(0,0,0,.07); }
.cl-pag nav { display:flex;align-items:center;gap:.35rem;flex-wrap:wrap;justify-content:center; }
.cl-pag a,.cl-pag span {
    display:inline-flex;align-items:center;justify-content:center;
    min-width:34px;height:34px;padding:0 .55rem;
    border-radius:2px;font-size:.82rem;font-weight:500;
    transition:background .2s,color .2s,border-color .2s;
    border:1px solid transparent;
}
.cl-pag a { color:var(--t3);text-decoration:none;border-color:var(--b2); }
.cl-pag a:hover { border-color:var(--gold);color:var(--gold);background:var(--gx); }
.cl-pag .active span { background:linear-gradient(135deg,var(--gold),#8b6914);color:#030308;font-weight:700;border-color:transparent;box-shadow:0 2px 12px var(--glow); }
.cl-pag .disabled span { color:var(--t4);cursor:not-allowed; }

@media(max-width:640px){ .cl-wrap{padding:3rem 1.2rem 5rem} .cl-prog{display:none} }
</style>

<!-- Overlays -->
<div class="cl-noise" aria-hidden="true"></div>
<div class="cl-prog" id="cl-prog"></div>

<div class="cl">
    <div class="cl-aurora" aria-hidden="true">
        <div class="cl-orb cl-orb-1"></div>
        <div class="cl-orb cl-orb-2"></div>
        <div class="cl-orb cl-orb-3"></div>
    </div>
    <div class="cl-grid" aria-hidden="true"></div>

<div class="cl-wrap">

    {{-- ══ BACK LINK ══ --}}
    <a href="{{ route('profile.show') }}" class="cl-back rv">
        <i class="fas fa-arrow-left cl-back-arr" style="font-size:.62rem"></i>
        {{ __('profile_show.back_profile') }}
    </a>

    {{-- ══ HERO ══ --}}
    <header class="cl-hero rv">
        <div class="cl-hero__inner">
            <div style="position:relative">
                <div class="cl-hero__vline"></div>
                <div class="cl-eyebrow">
                    <span class="cl-eyebrow-dot"></span>
                    AE-Fagaru &nbsp;·&nbsp; Répertoire clients
                </div>
                <h1 class="cl-hero__title">
                    <span class="g-txt">{{ __('clients.title') }}</span>
                </h1>
                <p class="cl-hero__sub">{{ __('clients.subtitle') }}</p>
            </div>

            <a href="{{ route('admin.clients.create') }}" class="cl-cta rv d2">
                <i class="fas fa-plus"></i>
                <span>{{ __('clients.actions.add') }}</span>
                <i class="fas fa-arrow-right arr"></i>
            </a>
        </div>
        <div class="cl-rule--hv"></div>
    </header>

    {{-- ══ SEARCH ══ --}}
    <div class="cl-panel rv d1" style="margin-bottom:1.4rem">
        <div class="cl-ph">
            <span class="cl-art">Recherche</span>
            <div class="cl-ph-icon"><i class="fas fa-sliders"></i></div>
            <div>
                <div class="cl-ph-title">Filtrer les clients</div>
                <div class="cl-ph-sub">Nom · Email · Pièce d'identité</div>
            </div>
        </div>
        <div class="cl-search-body">
            <form method="GET" style="display:flex;gap:.8rem;flex-wrap:wrap;align-items:center">
                <div class="cl-iw" style="flex:1;min-width:220px">
                    <span class="cl-iw-ico"><i class="fas fa-search"></i></span>
                    <input type="search" name="search" value="{{ request('search') }}"
                           placeholder="{{ __('clients.messages.search_placeholder') }}"
                           class="cl-input">
                    <div class="cl-iw-shim"></div>
                </div>
                <button type="submit" class="cl-search-btn">
                    <i class="fas fa-search"></i>
                    <span>{{ __('clients.actions.search') }}</span>
                </button>
                @if(request('search'))
                <a href="{{ route('admin.clients.index') }}" class="cl-clear-btn">
                    <i class="fas fa-times" style="font-size:.6rem"></i>
                </a>
                @endif
            </form>
        </div>
    </div>

    {{-- ══ TABLE ══ --}}
    <div class="cl-panel rv d2">
        <div class="cl-ph">
            <span class="cl-art">Art. I</span>
            <div class="cl-ph-icon"><i class="fas fa-users"></i></div>
            <div style="flex:1">
                <div class="cl-ph-title">{{ __('clients.title') }}</div>
                <div class="cl-ph-sub">{{ $clients->total() }} client{{ $clients->total() > 1 ? 's' : '' }} enregistré{{ $clients->total() > 1 ? 's' : '' }}</div>
            </div>
            <span style="font-family:var(--fM);font-size:.55rem;letter-spacing:.16em;color:var(--t3);padding:.3rem .75rem;border:1px solid var(--b2);border-radius:999px">
                <i class="fas fa-circle-dot" style="color:var(--grn);font-size:.5rem;margin-right:4px;animation:clPulse 2s ease infinite"></i>Live
            </span>
        </div>

        <div class="cl-tscroll">
            <table class="cl-tbl">
                <thead>
                    <tr>
                        <th style="min-width:60px">{{ __('clients.fields.avatar') }}</th>
                        <th style="min-width:170px">{{ __('clients.fields.name') }}</th>
                        <th style="min-width:200px">{{ __('clients.fields.email') }}</th>
                        <th style="min-width:150px">{{ __('clients.fields.identity') }}</th>
                        <th style="min-width:160px">{{ __('clients.fields.creator') }}</th>
                        <th style="min-width:70px;text-align:center">{{ __('clients.fields.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($clients as $client)
                <tr>
                    {{-- Avatar --}}
                    <td>
                        <a href="{{ route('admin.clients.show', $client->id) }}" class="cl-av-wrap">
                            <div class="cl-av">
                                @if($client->photo)
                                    <img src="{{ asset('storage/'.$client->photo) }}" alt="{{ $client->nom }}">
                                @else
                                    {{ strtoupper(substr($client->nom, 0, 1)) }}
                                @endif
                            </div>
                        </a>
                    </td>

                    {{-- Nom --}}
                    <td>
                        <a href="{{ route('admin.clients.show', $client->id) }}" class="cl-name">{{ $client->nom }}</a>
                        @if($client->telephone)
                        <span style="font-family:var(--fM);font-size:.6rem;letter-spacing:.05em;color:var(--t3);display:block;margin-top:.05rem">{{ $client->telephone }}</span>
                        @endif
                    </td>

                    {{-- Email --}}
                    <td>
                        <a href="mailto:{{ $client->email }}" class="cl-email">{{ $client->email }}</a>
                    </td>

                    {{-- Identité --}}
                    <td>
                        <span class="cl-id-badge">
                            <i class="fas fa-id-card" style="font-size:.55rem;color:var(--gold);opacity:.7"></i>
                            {{ $client->piece_identite ?: '—' }}
                        </span>
                    </td>

                    {{-- Créateur --}}
                    <td>
                        @if($client->creator)
                        <div class="cl-creator-name">{{ $client->creator->name }}</div>
                        <div class="cl-creator-email">{{ $client->creator->email }}</div>
                        @else
                        <span style="color:var(--t4);font-style:italic;font-size:.82rem">{{ __('clients.messages.no_creator') ?? '—' }}</span>
                        @endif
                    </td>

                    {{-- Actions --}}
                    <td style="text-align:center">
                        <div class="cl-dw">
                            <button class="cl-dbtn" onclick="clToggleDrop(this)" type="button">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <div class="cl-dmenu">
                                <a href="{{ route('admin.clients.show', $client) }}" class="cl-ditem">
                                    <i class="fas fa-eye" style="color:var(--blue)"></i>
                                    <span>{{ __('clients.actions.view') }}</span>
                                </a>
                                <a href="{{ route('admin.clients.edit', $client) }}" class="cl-ditem">
                                    <i class="fas fa-pen" style="color:var(--grn)"></i>
                                    <span>{{ __('clients.actions.edit') }}</span>
                                </a>
                                <div class="cl-dsep"></div>
                                <form method="POST" action="{{ route('admin.clients.destroy', $client) }}"
                                      onsubmit="return confirm('{{ __('clients.actions.confirm_delete') }}')" style="margin:0">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="cl-ditem del">
                                        <i class="fas fa-trash-alt"></i>
                                        <span>{{ __('clients.actions.delete') }}</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="cl-empty">
                            <div class="cl-empty-ic"><i class="fas fa-users"></i></div>
                            <p class="cl-empty-txt">{{ __('clients.messages.empty') }}</p>
                            <a href="{{ route('admin.clients.create') }}" class="cl-cta" style="margin-top:.5rem;padding:.8rem 1.8rem;font-size:.62rem">
                                <i class="fas fa-plus"></i><span>{{ __('clients.actions.add') }}</span>
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($clients->hasPages())
        <div class="cl-pag">
            {{ $clients->links('pagination::tailwind') }}
        </div>
        @endif
    </div>

    {{-- Signature --}}
    <div style="text-align:center;margin-top:4rem" class="rv d3">
        <div class="cl-rule" style="margin-bottom:1.4rem"></div>
        <p style="font-family:var(--fM);font-size:.52rem;letter-spacing:.25em;text-transform:uppercase;color:var(--t3)">
            AE-Fagaru &nbsp;·&nbsp; Répertoire Clients &nbsp;·&nbsp; Dakar, Sénégal &nbsp;·&nbsp; {{ date('Y') }}
        </p>
    </div>

</div>{{-- /cl-wrap --}}
</div>{{-- /cl --}}

<script>
const clProg = document.getElementById('cl-prog');
window.addEventListener('scroll', () => {
    const h = document.documentElement;
    clProg.style.transform = `scaleX(${h.scrollTop / (h.scrollHeight - h.clientHeight) || 0})`;
}, { passive: true });

document.querySelectorAll('.rv').forEach(el => {
    new IntersectionObserver(([e]) => { if (e.isIntersecting) el.classList.add('on'); }, { threshold: .07 }).observe(el);
});

function clToggleDrop(btn) {
    const menu = btn.nextElementSibling;
    const isOpen = menu.classList.contains('open');
    document.querySelectorAll('.cl-dmenu').forEach(m => m.classList.remove('open'));
    if (!isOpen) menu.classList.add('open');
}
document.addEventListener('click', e => {
    if (!e.target.closest('.cl-dw')) document.querySelectorAll('.cl-dmenu').forEach(m => m.classList.remove('open'));
});
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') document.querySelectorAll('.cl-dmenu').forEach(m => m.classList.remove('open'));
});

new MutationObserver(() => {
    const n = document.querySelector('.cl-noise');
    if (n) { n.style.display = 'none'; requestAnimationFrame(() => n.style.display = ''); }
}).observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
</script>
@endsection