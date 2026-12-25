@extends('layouts.app')

@section('title', $voiture->marque . ' ' . $voiture->modele)

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400&family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@endpush

@section('content')
<style>
/* ═══════════════════════════════════════════════════════════════
   VOITURE SHOW — AE-FAGARU PRESTIGE
   Cinematic split · Gold Vermeil · Encre · Dark & Light
   Bebas Neue · Cormorant Garamond · DM Sans · DM Mono
═══════════════════════════════════════════════════════════════ */

/* ── TOKENS DARK ── */
:root {
    --bg:#050508; --k1:#09090f; --k2:#0f1018; --k3:#141521; --k4:#1b1d2c;
    --t1:#eceae0; --t2:#aaacbe; --t3:#60627a; --t4:#3a3d54;
    --b1:rgba(255,255,255,.042); --b2:rgba(255,255,255,.082); --b3:rgba(255,255,255,.15);

    --gold:#c9a84c; --gh:#eacc7c; --gd:#9e7c28;
    --gx:rgba(201,168,76,.07); --gxx:rgba(201,168,76,.16);
    --glow:rgba(201,168,76,.30); --glow2:rgba(201,168,76,.55);
    --amb:#d4870e; --amb2:#f0a030;
    --red:#bf2f3e; --rx:rgba(191,47,62,.12);
    --grn:#2ea876; --gnx:rgba(46,168,118,.11); --grnG:rgba(46,168,118,.28);
    --blue:#2d88d0; --bx:rgba(45,136,208,.10);

    --fD:'Bebas Neue',sans-serif;
    --fS:'Cormorant Garamond',serif;
    --fB:'DM Sans',sans-serif;
    --fM:'DM Mono',monospace;
    --eL:cubic-bezier(.19,1,.22,1);
    --eS:cubic-bezier(.34,1.56,.64,1);
    --eC:cubic-bezier(.77,0,.175,1);
}

/* ── TOKENS LIGHT ── */
html:not(.dark) {
    --bg:#f5f4ef; --k1:#ffffff; --k2:#f0ede6; --k3:#e8e4da; --k4:#ddd9ce;
    --t1:#0a0b15; --t2:#2e3248; --t3:#6a6e8a; --t4:#a0a4bc;
    --b1:rgba(0,0,0,.05); --b2:rgba(0,0,0,.09); --b3:rgba(0,0,0,.16);
    --gold:#9e7c28; --gh:#c8972a; --gd:#78580e;
    --gx:rgba(158,124,40,.07); --gxx:rgba(158,124,40,.15);
    --glow:rgba(158,124,40,.22); --glow2:rgba(158,124,40,.45);
    --amb:#b05c08; --amb2:#d47010;
    --red:#c02030; --rx:rgba(192,32,48,.08);
    --grn:#20906a; --gnx:rgba(32,144,106,.09); --grnG:rgba(32,144,106,.22);
    --blue:#1a6aaa; --bx:rgba(26,106,170,.09);
}

/* ── RESET ── */
.vs *, .vs *::before, .vs *::after { box-sizing:border-box; margin:0; padding:0; }
.vs {
    background:var(--bg); color:var(--t1); font-family:var(--fB);
    min-height:100vh; overflow-x:hidden;
    transition:background .38s, color .38s;
}

/* ════════════════════════════
   KEYFRAMES
════════════════════════════ */
@keyframes vsGold  { 0%{background-position:-300% center}100%{background-position:300% center} }
@keyframes vsPulse { 0%,100%{transform:scale(1);opacity:1}50%{transform:scale(2.2);opacity:.25} }
@keyframes vsAur1  { 0%,100%{transform:translate(0,0) scale(1)}50%{transform:translate(2%,4%) scale(1.06)} }
@keyframes vsAur2  { 0%,100%{transform:translate(0,0) scale(1)}50%{transform:translate(-4%,-3%) scale(1.09)} }
@keyframes vsGrain { 0%,100%{transform:translate(0,0)}20%{transform:translate(-2%,-3%)}40%{transform:translate(3%,-1%)}60%{transform:translate(-1%,4%)}80%{transform:translate(2%,-2%)} }
@keyframes vsReveal{ from{opacity:0;transform:translateY(36px);filter:blur(5px)}to{opacity:1;transform:none;filter:none} }
@keyframes vsScan  { 0%{top:-80%}100%{top:180%} }
@keyframes vsShim  { 0%{left:-60%}40%{left:130%}100%{left:130%} }
@keyframes vsCount { from{transform:scale(1.5);filter:blur(8px);opacity:0}to{transform:none;filter:none;opacity:1} }
@keyframes vsImgKen{ from{transform:scale(1)}to{transform:scale(1.06)} }
@keyframes vsSlideL{ from{opacity:0;transform:translateX(-48px)}to{opacity:1;transform:none} }
@keyframes vsSlideR{ from{opacity:0;transform:translateX(48px)}to{opacity:1;transform:none} }
@keyframes vsStatusIn{ from{opacity:0;transform:translateY(-12px) scale(.9)}to{opacity:1;transform:none} }
@keyframes vsBreadIn { from{opacity:0;transform:translateY(-16px)}to{opacity:1;transform:none} }

/* ════════════════════════════
   BACKGROUND LAYERS
════════════════════════════ */
.vs-noise {
    position:fixed;inset:0;z-index:9997;pointer-events:none;
    background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
    background-size:200px; animation:vsGrain .42s steps(1) infinite;
}
html.dark       .vs-noise { opacity:.022; }
html:not(.dark) .vs-noise { opacity:.006; }

.vs-aurora { position:fixed;inset:0;z-index:0;pointer-events:none;overflow:hidden; }
.vs-orb { position:absolute;border-radius:50%;filter:blur(100px); }
.vs-orb-1 { width:62vw;height:62vw;top:-22%;left:-13%;
    background:radial-gradient(circle,rgba(201,168,76,.07) 0%,transparent 65%);
    animation:vsAur1 28s ease-in-out infinite; }
.vs-orb-2 { width:50vw;height:50vw;bottom:-26%;right:-13%;
    background:radial-gradient(circle,rgba(212,135,14,.055) 0%,transparent 65%);
    animation:vsAur2 22s ease-in-out infinite; }
.vs-orb-3 { width:28vw;height:28vw;top:45%;left:60%;
    background:radial-gradient(circle,rgba(45,136,208,.04) 0%,transparent 65%);
    animation:vsAur1 34s ease-in-out infinite reverse; }

.vs-grid {
    position:fixed;inset:0;z-index:0;pointer-events:none;
    background-image:linear-gradient(rgba(201,168,76,.022) 1px,transparent 1px),
                     linear-gradient(90deg,rgba(201,168,76,.022) 1px,transparent 1px);
    background-size:80px 80px;
    mask-image:radial-gradient(ellipse 85% 60% at 50% 20%,#000 15%,transparent 100%);
}

.vs-prog {
    position:fixed;top:0;left:0;right:0;height:2px;z-index:9999;
    background:linear-gradient(90deg,var(--red),var(--gh),var(--gold),var(--amb2));
    background-size:300% auto;animation:vsGold 4s linear infinite;
    transform-origin:left;transform:scaleX(0);
    box-shadow:0 0 12px var(--glow);
}

/* ════════════════════════════
   LAYOUT WRAPPER
════════════════════════════ */
.vs-wrap {
    max-width:1340px; margin:0 auto;
    padding:3.5rem 2.5rem 6rem;
    position:relative; z-index:10;
}
@media(max-width:900px){ .vs-wrap{ padding:3rem 1.4rem 5rem; } }

/* ════════════════════════════
   REVEAL
════════════════════════════ */
.rv { opacity:0;transform:translateY(36px);filter:blur(4px);
    transition:opacity .9s var(--eL),transform .9s var(--eL),filter .78s; }
.rv.on { opacity:1;transform:none;filter:none; }
.d1{transition-delay:.06s} .d2{transition-delay:.13s}
.d3{transition-delay:.20s} .d4{transition-delay:.27s} .d5{transition-delay:.34s}

/* ════════════════════════════
   UTILS
════════════════════════════ */
.g-txt {
    background:linear-gradient(90deg,var(--amb) 0%,var(--gh) 40%,#f5e49a 55%,var(--gh) 70%,var(--amb) 100%);
    background-size:260% auto;
    -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
    animation:vsGold 5s linear infinite;
}
.vs-rule { height:1px;background:linear-gradient(to right,transparent,rgba(201,168,76,.45),transparent); }
.vs-eyebrow {
    font-family:var(--fM);font-size:.58rem;letter-spacing:.32em;text-transform:uppercase;
    color:var(--gold);display:inline-flex;align-items:center;gap:12px;
}
.vs-eyebrow::before { content:'';width:28px;height:1px;background:var(--gold);flex-shrink:0;opacity:.7; }

/* ════════════════════════════
   BREADCRUMB — nouvelle version
════════════════════════════ */
.vs-bread {
    display:inline-flex;align-items:center;gap:0;
    background:rgba(255,255,255,.025);border:1px solid var(--b2);border-radius:999px;
    padding:.4rem .6rem;backdrop-filter:blur(8px);
    margin-bottom:3rem;
    animation:vsBreadIn .7s var(--eL) both;
}
html:not(.dark) .vs-bread { background:rgba(255,255,255,.85);border-color:rgba(0,0,0,.1);box-shadow:0 2px 10px rgba(0,0,0,.06); }

.vs-bread-item {
    display:inline-flex;align-items:center;
    font-family:var(--fM);font-size:.6rem;letter-spacing:.12em;
    color:var(--t3);text-decoration:none;padding:.3rem .7rem;border-radius:999px;
    transition:color .25s,background .25s;white-space:nowrap;
}
.vs-bread-item:hover { color:var(--gold);background:var(--gx); }
.vs-bread-item.active { color:var(--gold);background:var(--gxx);font-weight:600; }
html:not(.dark) .vs-bread-item.active { color:var(--gd); }
.vs-bread-sep { color:var(--t4);font-size:.5rem;opacity:.5;flex-shrink:0; }

/* ════════════════════════════
   MAIN CARD — CINEMATIC SPLIT
════════════════════════════ */
.vs-card {
    display:grid;
    grid-template-columns:1.05fr .95fr;
    min-height:700px;
    border:1px solid var(--b2);border-radius:3px;
    overflow:hidden;
    position:relative;
    backdrop-filter:blur(12px);
    animation:vsReveal .85s var(--eL) both;
}
html.dark    .vs-card { box-shadow:0 24px 80px rgba(0,0,0,.65),0 0 0 1px rgba(201,168,76,.06) inset; }
html:not(.dark) .vs-card { box-shadow:0 16px 60px rgba(0,0,0,.12); }

/* Top gold shimmer line */
.vs-card::before {
    content:'';position:absolute;top:0;left:0;right:0;height:1px;z-index:10;
    background:linear-gradient(90deg,transparent,var(--gold),transparent);
    opacity:.65;pointer-events:none;
}

@media(max-width:860px) { .vs-card { grid-template-columns:1fr; min-height:auto; } }

/* ════════════════════════════
   IMAGE PANE
════════════════════════════ */
.vs-img-pane {
    position:relative;overflow:hidden;
    background:linear-gradient(160deg,#0d0e14,#1a1a28);
    animation:vsSlideL .9s var(--eL) .1s both;
}
@media(max-width:860px){ .vs-img-pane{ min-height:380px; } }

.vs-img {
    width:100%;height:100%;object-fit:cover;
    transition:transform 8s ease, filter .6s;
    animation:vsImgKen 8s ease-out forwards;
}
.vs-img-pane:hover .vs-img { transform:scale(1.07); filter:brightness(1.08); }

/* Gradient overlay bas */
.vs-img-overlay {
    position:absolute;inset:0;
    background:linear-gradient(to top,rgba(5,5,8,.82) 0%,rgba(5,5,8,.28) 40%,transparent 70%);
    pointer-events:none;
}
html:not(.dark) .vs-img-overlay { background:linear-gradient(to top,rgba(0,0,0,.55) 0%,rgba(0,0,0,.18) 40%,transparent 70%); }

/* Scanline animée sur l'image */
.vs-img-scan {
    position:absolute;left:0;right:0;height:2px;z-index:3;
    background:linear-gradient(90deg,transparent,rgba(201,168,76,.4),transparent);
    animation:vsScan 5s linear infinite;pointer-events:none;
}

/* Status badge — repositionné en bas gauche */
.vs-status {
    position:absolute;bottom:1.8rem;left:1.8rem;z-index:5;
    display:inline-flex;align-items:center;gap:8px;
    padding:.5rem 1.1rem;border-radius:999px;
    font-family:var(--fM);font-size:.58rem;letter-spacing:.14em;text-transform:uppercase;
    backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,.15);
    font-weight:600;
    animation:vsStatusIn .7s var(--eS) .4s both;
}
.vs-status--disponible  { background:rgba(46,168,118,.22);color:#4dd8a0;border-color:rgba(46,168,118,.35); box-shadow:0 0 18px rgba(46,168,118,.28); }
.vs-status--louee       { background:rgba(45,136,208,.22);color:#6eb8e8;border-color:rgba(45,136,208,.35); box-shadow:0 0 18px rgba(45,136,208,.28); }
.vs-status--maintenance { background:rgba(212,135,14,.22);color:#f0b040;border-color:rgba(212,135,14,.35); box-shadow:0 0 18px rgba(212,135,14,.28); }
.vs-status--indisponible{ background:rgba(191,47,62,.22);color:#e8788a;border-color:rgba(191,47,62,.35);  box-shadow:0 0 18px rgba(191,47,62,.28); }
.vs-status-dot { width:6px;height:6px;border-radius:50%;background:currentColor;animation:vsPulse 2.2s ease infinite;flex-shrink:0; }

/* Immatriculation flottante sur l'image */
.vs-plate {
    position:absolute;top:1.8rem;right:1.8rem;z-index:5;
    font-family:var(--fM);font-size:.68rem;letter-spacing:.22em;text-transform:uppercase;
    color:var(--gh);
    padding:.45rem 1rem;
    border:1px solid rgba(201,168,76,.35);border-radius:2px;
    background:rgba(5,5,8,.62);backdrop-filter:blur(12px);
    animation:vsStatusIn .7s var(--eS) .3s both;
}

/* Brand + Model overlay sur l'image (visible uniquement mobile) */
.vs-img-label {
    position:absolute;bottom:5rem;left:1.8rem;right:1.8rem;z-index:5;
    display:none;
}
@media(max-width:860px){ .vs-img-label{ display:block; } }
.vs-img-brand { font-family:var(--fM);font-size:.58rem;letter-spacing:.22em;text-transform:uppercase;color:var(--gold);opacity:.85;margin-bottom:.3rem }
.vs-img-model { font-family:var(--fD);font-size:clamp(2.5rem,8vw,5rem);letter-spacing:.04em;line-height:.9;color:#fff }

/* ════════════════════════════
   INFO PANE
════════════════════════════ */
.vs-info-pane {
    background:var(--k1);
    display:flex;flex-direction:column;justify-content:space-between;
    padding:3rem 2.8rem;
    animation:vsSlideR .9s var(--eL) .1s both;
    position:relative;overflow:hidden;
}
html:not(.dark) .vs-info-pane { background:#fff; }

/* Grain léger sur le pane d'info */
.vs-info-pane::after {
    content:'';position:absolute;inset:0;pointer-events:none;z-index:0;
    background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.85' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
    background-size:160px;opacity:.018;
}

.vs-info-pane > * { position:relative;z-index:1; }

/* ── Header ── */
.vs-info-header { margin-bottom:2.2rem; }

.vs-brand {
    font-family:var(--fM);font-size:.58rem;letter-spacing:.28em;text-transform:uppercase;
    color:var(--gold);display:inline-flex;align-items:center;gap:10px;margin-bottom:.8rem;
}
.vs-brand::before { content:'';width:22px;height:1px;background:var(--gold);opacity:.6;flex-shrink:0; }

.vs-model {
    font-family:var(--fD);
    font-size:clamp(2.8rem,5vw,4.2rem);
    letter-spacing:.04em;line-height:.9;
    color:var(--t1);
    margin-bottom:1rem;
    transition:color .35s;
}
/* Numéro Art en coin */
.vs-art-num {
    font-family:var(--fM);font-size:.48rem;letter-spacing:.28em;text-transform:uppercase;
    color:var(--gold);opacity:.4;display:flex;align-items:center;gap:8px;margin-bottom:1.5rem;
}
.vs-art-num::after { content:'';flex:1;height:1px;background:rgba(201,168,76,.2); }

/* ── Specs grid ── */
.vs-specs { display:grid;grid-template-columns:1fr 1fr;gap:.9rem;margin-bottom:2rem; }
@media(max-width:480px){ .vs-specs{ grid-template-columns:1fr; } }

.vs-spec {
    padding:1.2rem 1.4rem;
    background:var(--k2);
    border:1px solid var(--b1);border-radius:2px;
    position:relative;overflow:hidden;cursor:default;
    transition:background .22s,border-color .28s,transform .32s var(--eL);
}
html:not(.dark) .vs-spec { background:rgba(248,246,240,.8);border-color:rgba(0,0,0,.07); }

/* Barre gauche animée */
.vs-spec::before {
    content:'';position:absolute;left:0;top:0;bottom:0;width:2px;
    background:linear-gradient(to bottom,var(--sc,var(--gold)),var(--amb));
    transform:scaleY(0);transform-origin:bottom;transition:transform .38s var(--eL);
}
/* Scanline hover */
.vs-spec::after {
    content:'';position:absolute;left:0;right:0;height:45%;
    background:linear-gradient(180deg,rgba(201,168,76,.04),transparent);
    top:-80%;pointer-events:none;
}
.vs-spec:hover { background:var(--k3);border-color:rgba(201,168,76,.22);transform:translateY(-3px); }
html:not(.dark) .vs-spec:hover { background:rgba(243,240,234,.95); }
.vs-spec:hover::before { transform:scaleY(1); }
.vs-spec:hover::after { animation:vsScan 1.1s ease-out 1; }

[data-sc="gold"]  { --sc:var(--gold) }
[data-sc="grn"]   { --sc:var(--grn) }
[data-sc="blue"]  { --sc:var(--blue) }
[data-sc="amb"]   { --sc:var(--amb) }

.vs-spec-ico {
    width:34px;height:34px;flex-shrink:0;border-radius:2px;
    border:1px solid rgba(201,168,76,.2);background:var(--gx);
    display:flex;align-items:center;justify-content:center;
    color:var(--sc,var(--gold));font-size:.82rem;
    transition:all .38s var(--eS);margin-bottom:.75rem;
}
html:not(.dark) .vs-spec-ico { border-color:rgba(158,124,40,.22);background:rgba(158,124,40,.06); }
.vs-spec:hover .vs-spec-ico { background:var(--sc,var(--gold));color:var(--bg);border-color:var(--sc,var(--gold));transform:rotate(-7deg) scale(1.12);box-shadow:0 8px 22px rgba(201,168,76,.22); }

.vs-spec-label {
    font-family:var(--fM);font-size:.5rem;letter-spacing:.2em;text-transform:uppercase;
    color:var(--t3);margin-bottom:.32rem;display:block;
}
.vs-spec-val {
    font-family:var(--fS);font-size:1.18rem;font-weight:600;
    color:var(--t1);line-height:1.2;transition:color .25s;display:block;
}
.vs-spec:hover .vs-spec-val { color:var(--sc,var(--gold)); }
html:not(.dark) .vs-spec:hover .vs-spec-val { color:var(--sc,var(--gd)); }

/* Tarif en grand — spec pleine largeur */
.vs-spec--price {
    grid-column:1/-1;
    display:flex;align-items:center;justify-content:space-between;
    padding:1.4rem 1.8rem;
    border-color:var(--gxx);background:var(--gx);
}
html:not(.dark) .vs-spec--price { background:rgba(158,124,40,.07);border-color:rgba(158,124,40,.2); }
.vs-spec--price::before { background:linear-gradient(to bottom,var(--gold),var(--amb));transform:scaleY(1); }
.vs-spec--price .vs-spec-val {
    font-family:var(--fD);font-size:2.4rem;letter-spacing:.04em;
    color:var(--gold);line-height:1;
}
html:not(.dark) .vs-spec--price .vs-spec-val { color:var(--gd); }
.vs-spec-fcfa { font-family:var(--fM);font-size:.62rem;letter-spacing:.1em;color:var(--t3);margin-top:.2rem;display:block; }

/* ── Separator ── */
.vs-sep { height:1px;background:linear-gradient(to right,transparent,var(--b2) 20%,var(--b2) 80%,transparent);margin:1.6rem 0; }
html:not(.dark) .vs-sep { background:linear-gradient(to right,transparent,rgba(0,0,0,.09) 20%,rgba(0,0,0,.09) 80%,transparent); }

/* ── Action buttons ── */
.vs-actions { display:flex;flex-direction:column;gap:.65rem; }

.vs-btn {
    display:inline-flex;align-items:center;justify-content:center;gap:10px;
    padding:.95rem 1.8rem;width:100%;
    background:linear-gradient(135deg,var(--gold) 0%,#8b6914 60%,var(--gold) 100%);
    background-size:200% auto;
    color:#030308;border:none;border-radius:2px;cursor:pointer;
    font-family:var(--fM);font-size:.68rem;font-weight:600;letter-spacing:.18em;text-transform:uppercase;
    position:relative;overflow:hidden;text-decoration:none;
    transition:background-position .5s,transform .35s var(--eL),box-shadow .35s;
    box-shadow:0 8px 28px var(--glow);
}
.vs-btn::before {
    content:'';position:absolute;top:0;left:-60%;width:40%;height:100%;
    background:linear-gradient(90deg,transparent,rgba(255,255,255,.26),transparent);
    transform:skewX(-20deg);animation:vsShim 3.5s ease-in-out infinite;
}
.vs-btn > * { position:relative;z-index:1; }
.vs-btn:hover { background-position:right center;transform:translateY(-2px);box-shadow:0 14px 44px var(--glow); }
.vs-btn .arr { transition:transform .3s; }
.vs-btn:hover .arr { transform:translateX(5px); }

.vs-btn-o {
    display:inline-flex;align-items:center;justify-content:center;gap:8px;
    padding:.9rem 1.8rem;width:100%;
    font-family:var(--fM);font-size:.68rem;letter-spacing:.16em;text-transform:uppercase;
    color:var(--t2);border:1px solid var(--b2);border-radius:2px;
    background:transparent;cursor:pointer;text-decoration:none;
    transition:color .28s,border-color .28s,background .28s,transform .28s;
}
.vs-btn-o:hover { color:var(--gold);border-color:var(--gxx);background:var(--gx);transform:translateY(-1px); }
html:not(.dark) .vs-btn-o { border-color:rgba(0,0,0,.12); }

/* ════════════════════════════
   FOOTER SIGNATURE
════════════════════════════ */
.vs-footer {
    text-align:center;margin-top:3.5rem;padding-top:1.8rem;
}
</style>

<!-- Overlays fixes -->
<div class="vs-noise" aria-hidden="true"></div>
<div class="vs-prog" id="vs-prog"></div>

<div class="vs">
    <div class="vs-aurora" aria-hidden="true">
        <div class="vs-orb vs-orb-1"></div>
        <div class="vs-orb vs-orb-2"></div>
        <div class="vs-orb vs-orb-3"></div>
    </div>
    <div class="vs-grid" aria-hidden="true"></div>

<div class="vs-wrap">

    {{-- ══ BREADCRUMB ══ --}}
    <div class="vs-bread">
        <a href="{{ route('voitures.index') }}" class="vs-bread-item">
            <i class="fas fa-car-side" style="font-size:.58rem;margin-right:5px;color:var(--gold)"></i>
            {{ __('voiture.fleet') }}
        </a>
        <span class="vs-bread-sep">/</span>
        <span class="vs-bread-item">{{ $voiture->marque }}</span>
        <span class="vs-bread-sep">/</span>
        <span class="vs-bread-item active">{{ $voiture->modele }}</span>
    </div>

    {{-- ══ MAIN CARD ══ --}}
    <div class="vs-card">

        {{-- ── Image pane ── --}}
        <div class="vs-img-pane">
            @if($voiture->image)
                <img class="vs-img"
                     src="{{ asset('storage/' . $voiture->image) }}"
                     alt="{{ $voiture->modele }}"
                     onerror="this.src='https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&q=80&w=1400'">
            @else
                <img class="vs-img"
                     src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&q=80&w=1400"
                     alt="{{ $voiture->modele }}">
            @endif

            <div class="vs-img-overlay"></div>
            <div class="vs-img-scan"></div>

            {{-- Plaque immatriculation flottante --}}
            <div class="vs-plate">{{ $voiture->immatriculation }}</div>

            {{-- Statut badge en bas --}}
            @php
                $statut = $voiture->statutReel();
                $statusClass = match($statut) {
                    'disponible'   => 'vs-status--disponible',
                    'louée'        => 'vs-status--louee',
                    'maintenance'  => 'vs-status--maintenance',
                    default        => 'vs-status--indisponible',
                };
            @endphp
            <div class="vs-status {{ $statusClass }}">
                <span class="vs-status-dot"></span>
                {{ __('voiture.status.' . $statut) }}
            </div>

            {{-- Label mobile (masqué sur desktop) --}}
            <div class="vs-img-label">
                <div class="vs-img-brand">{{ $voiture->marque }}</div>
                <div class="vs-img-model">{{ $voiture->modele }}</div>
            </div>
        </div>

        {{-- ── Info pane ── --}}
        <div class="vs-info-pane">

            {{-- Header --}}
            <div class="vs-info-header">
                <div class="vs-brand">{{ $voiture->marque }}</div>
                <div class="vs-art-num">
                    <span>Réf. véhicule</span>
                </div>
                <h1 class="vs-model">
                    <span class="g-txt">{{ $voiture->modele }}</span>
                </h1>
            </div>

            {{-- Specs grid --}}
            <div class="vs-specs">

                <div class="vs-spec" data-sc="gold">
                    <div class="vs-spec-ico"><i class="fas fa-calendar"></i></div>
                    <span class="vs-spec-label">{{ __('voiture.year') }}</span>
                    <span class="vs-spec-val">{{ $voiture->annee }}</span>
                </div>

                <div class="vs-spec" data-sc="blue">
                    <div class="vs-spec-ico"><i class="fas fa-gas-pump"></i></div>
                    <span class="vs-spec-label">{{ __('voiture.fuel') }}</span>
                    <span class="vs-spec-val">{{ __('voiture.fuels.' . $voiture->carburant) }}</span>
                </div>

                <div class="vs-spec" data-sc="amb">
                    <div class="vs-spec-ico"><i class="fas fa-road"></i></div>
                    <span class="vs-spec-label">{{ __('voiture.mileage') }}</span>
                    <span class="vs-spec-val">{{ number_format($voiture->kilometrage ?? 0, 0, ',', ' ') }} km</span>
                </div>

                @if($voiture->transmission)
                <div class="vs-spec" data-sc="grn">
                    <div class="vs-spec-ico"><i class="fas fa-gears"></i></div>
                    <span class="vs-spec-label">Transmission</span>
                    <span class="vs-spec-val">{{ ucfirst($voiture->transmission) }}</span>
                </div>
                @endif

                @if($voiture->couleur)
                <div class="vs-spec" data-sc="gold">
                    <div class="vs-spec-ico"><i class="fas fa-palette"></i></div>
                    <span class="vs-spec-label">Couleur</span>
                    <span class="vs-spec-val">{{ $voiture->couleur }}</span>
                </div>
                @endif

                {{-- Tarif — full width --}}
                <div class="vs-spec vs-spec--price" data-sc="gold">
                    <div>
                        <span class="vs-spec-label">{{ __('voiture.price_per_day') }}</span>
                        <span class="vs-spec-val">{{ number_format($voiture->tarif_journalier, 0, ',', ' ') }}</span>
                        <span class="vs-spec-fcfa">FCFA / jour</span>
                    </div>
                    <div class="vs-spec-ico" style="margin-bottom:0;width:44px;height:44px">
                        <i class="fas fa-coins"></i>
                    </div>
                </div>

            </div>

            <div class="vs-sep"></div>

            {{-- Actions --}}
            <div class="vs-actions">
                @if(auth()->check() && auth()->user()->is_admin)
                <a href="{{ route('admin.voitures.edit', $voiture->id) }}" class="vs-btn">
                    <i class="fas fa-pen arr"></i>
                    <span>{{ __('voiture.edit') }}</span>
                </a>
                @endif
                <a href="{{ route('voitures.index') }}" class="vs-btn-o">
                    <i class="fas fa-arrow-left" style="font-size:.62rem"></i>
                    {{ __('voiture.back') }}
                </a>
            </div>

        </div>
    </div>

    {{-- ══ SIGNATURE ══ --}}
    <div class="vs-footer rv">
        <div class="vs-rule" style="margin-bottom:1.4rem"></div>
        <p style="font-family:var(--fM);font-size:.52rem;letter-spacing:.26em;text-transform:uppercase;color:var(--t3)">
            AE-Fagaru &nbsp;·&nbsp; Parc automobile &nbsp;·&nbsp; Dakar, Sénégal &nbsp;·&nbsp; {{ date('Y') }}
        </p>
    </div>

</div>{{-- /vs-wrap --}}
</div>{{-- /vs --}}

<script>
/* ── Progress ── */
const vsProg = document.getElementById('vs-prog');
window.addEventListener('scroll', () => {
    const h = document.documentElement;
    vsProg.style.transform = `scaleX(${h.scrollTop / (h.scrollHeight - h.clientHeight) || 0})`;
}, { passive: true });

/* ── Reveal ── */
document.querySelectorAll('.rv').forEach(el => {
    new IntersectionObserver(([e]) => { if (e.isIntersecting) el.classList.add('on'); }, { threshold: .07 }).observe(el);
});

/* ── Noise resync on theme toggle ── */
new MutationObserver(() => {
    const n = document.querySelector('.vs-noise');
    if (n) { n.style.display = 'none'; requestAnimationFrame(() => n.style.display = ''); }
}).observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
</script>
@endsection