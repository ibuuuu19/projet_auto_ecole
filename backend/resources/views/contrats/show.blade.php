@extends('layouts.app')

@section('title', __('contrats.details_title'))

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400&family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@endpush

@section('content')
<style>
/* ═══════════════════════════════════════════════════════════════
   CONTRAT SHOW — AE-FAGARU PRESTIGE
   Bebas Neue · Cormorant Garamond · DM Sans · DM Mono
   Gold Vermeil · Encre · Dark & Light
═══════════════════════════════════════════════════════════════ */

/* ── DARK ── */
:root {
    --bg:        #050508; --k1:#09090f; --k2:#0f1018; --k3:#141521;
    --t1:#eceae0; --t2:#aaacbe; --t3:#60627a; --t4:#3a3d54;
    --b1:rgba(255,255,255,.042); --b2:rgba(255,255,255,.082); --b3:rgba(255,255,255,.15);

    --gold:#c9a84c; --gh:#eacc7c; --gd:#9e7c28;
    --gx:rgba(201,168,76,.07); --gxx:rgba(201,168,76,.16); --glow:rgba(201,168,76,.3);
    --amb:#d4870e; --amb2:#f0a030;
    --red:#bf2f3e; --rx:rgba(191,47,62,.12); --rglow:rgba(191,47,62,.3);
    --grn:#2ea876; --gnx:rgba(46,168,118,.11); --grnG:rgba(46,168,118,.28);
    --blue:#2d88d0; --bx:rgba(45,136,208,.11); --bG:rgba(45,136,208,.28);
    --purple:#8b5cf6; --px:rgba(139,92,246,.11);

    --fD:'Bebas Neue',sans-serif; --fS:'Cormorant Garamond',serif;
    --fB:'DM Sans',sans-serif;    --fM:'DM Mono',monospace;
    --eL:cubic-bezier(.19,1,.22,1); --eS:cubic-bezier(.34,1.56,.64,1); --eC:cubic-bezier(.77,0,.175,1);
}

/* ── LIGHT ── */
html:not(.dark) {
    --bg:#f5f4ef; --k1:#ffffff; --k2:#f0ede6; --k3:#e8e4da;
    --t1:#0a0b15; --t2:#2e3248; --t3:#6a6e8a; --t4:#a0a4bc;
    --b1:rgba(0,0,0,.05); --b2:rgba(0,0,0,.09); --b3:rgba(0,0,0,.16);
    --gold:#9e7c28; --gh:#c8972a; --gd:#78580e;
    --gx:rgba(158,124,40,.07); --gxx:rgba(158,124,40,.15); --glow:rgba(158,124,40,.22);
    --amb:#b05c08; --amb2:#d47010;
    --red:#c02030; --rx:rgba(192,32,48,.08); --rglow:rgba(192,32,48,.22);
    --grn:#20906a; --gnx:rgba(32,144,106,.09); --grnG:rgba(32,144,106,.22);
    --blue:#1a6aaa; --bx:rgba(26,106,170,.09); --bG:rgba(26,106,170,.22);
    --purple:#7c3aed; --px:rgba(124,58,237,.09);
}

/* ── RESET ── */
.cs *, .cs *::before, .cs *::after { box-sizing:border-box; margin:0; padding:0; }

.cs {
    background:var(--bg); color:var(--t1); font-family:var(--fB);
    min-height:100vh; overflow-x:hidden;
    transition:background .38s, color .38s;
}

/* ════════════════════
   KEYFRAMES
════════════════════ */
@keyframes csGold   { 0%{background-position:-300% center}100%{background-position:300% center} }
@keyframes csPulse  { 0%,100%{transform:scale(1);opacity:1}50%{transform:scale(2.2);opacity:.25} }
@keyframes csAur1   { 0%,100%{transform:translate(0,0)scale(1)}50%{transform:translate(2%,4%)scale(1.06)} }
@keyframes csAur2   { 0%,100%{transform:translate(0,0)scale(1)}50%{transform:translate(-4%,-3%)scale(1.09)} }
@keyframes csGrain  { 0%,100%{transform:translate(0,0)}20%{transform:translate(-2%,-3%)}40%{transform:translate(3%,-1%)}60%{transform:translate(-1%,4%)}80%{transform:translate(2%,-2%)} }
@keyframes csReveal { from{opacity:0;transform:translateY(32px);filter:blur(4px)}to{opacity:1;transform:none;filter:none} }
@keyframes csScan   { 0%{top:-80%}100%{top:180%} }
@keyframes csShim   { 0%{left:-60%}40%{left:130%}100%{left:130%} }
@keyframes csCount  { from{transform:scale(1.5);filter:blur(8px);opacity:0}to{transform:none;filter:none;opacity:1} }
@keyframes csSpin   { to{transform:rotate(360deg)} }

/* ════════════════════
   BACKGROUND
════════════════════ */
.cs-noise {
    position:fixed;inset:0;z-index:9997;pointer-events:none;
    background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
    background-size:200px;animation:csGrain .42s steps(1) infinite;
}
html.dark       .cs-noise{opacity:.022}
html:not(.dark) .cs-noise{opacity:.006}

.cs-bg{position:fixed;inset:0;z-index:0;pointer-events:none;overflow:hidden}
.cs-orb{position:absolute;border-radius:50%;filter:blur(110px)}
.cs-orb-a{width:62vw;height:62vw;top:-20%;left:-13%;background:radial-gradient(circle,rgba(201,168,76,.07) 0%,transparent 65%);animation:csAur1 30s ease-in-out infinite}
.cs-orb-b{width:50vw;height:50vw;bottom:-24%;right:-13%;background:radial-gradient(circle,rgba(212,135,14,.055) 0%,transparent 65%);animation:csAur2 24s ease-in-out infinite}
.cs-orb-c{width:32vw;height:32vw;top:44%;left:58%;background:radial-gradient(circle,rgba(45,136,208,.04) 0%,transparent 65%);animation:csAur1 36s ease-in-out infinite reverse}

.cs-grid {
    position:fixed;inset:0;z-index:0;pointer-events:none;
    background-image:linear-gradient(rgba(201,168,76,.022) 1px,transparent 1px),linear-gradient(90deg,rgba(201,168,76,.022) 1px,transparent 1px);
    background-size:80px 80px;
    mask-image:radial-gradient(ellipse 80% 55% at 50% 15%,#000 10%,transparent 100%);
}

.cs-prog {
    position:fixed;top:0;left:0;right:0;height:2px;z-index:9999;
    background:linear-gradient(90deg,var(--red),var(--gh),var(--gold),var(--amb2));
    background-size:300% auto;animation:csGold 4s linear infinite;
    transform-origin:left;transform:scaleX(0);box-shadow:0 0 12px var(--glow);
}

/* ════════════════════
   LAYOUT
════════════════════ */
.cs-wrap {
    max-width:1100px;margin:0 auto;
    padding:5.5rem 2.5rem 8rem;
    position:relative;z-index:10;
}
@media(max-width:800px){.cs-wrap{padding:4.5rem 1.4rem 7rem}}

/* ════════════════════
   REVEAL
════════════════════ */
.rv{opacity:0;transform:translateY(32px);filter:blur(4px);
    transition:opacity .88s var(--eL),transform .88s var(--eL),filter .78s}
.rv.on{opacity:1;transform:none;filter:none}
.d1{transition-delay:.06s}.d2{transition-delay:.13s}.d3{transition-delay:.2s}.d4{transition-delay:.27s}.d5{transition-delay:.34s}

/* ════════════════════
   UTILS
════════════════════ */
.g-txt {
    background:linear-gradient(90deg,var(--amb) 0%,var(--gh) 40%,#f5e49a 55%,var(--gh) 70%,var(--amb) 100%);
    background-size:260% auto;
    -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
    animation:csGold 5s linear infinite;
}
.cs-rule{height:1px;background:linear-gradient(90deg,transparent,var(--gxx) 20%,rgba(201,168,76,.52) 50%,var(--gxx) 80%,transparent)}
.cs-eyebrow{
    font-family:var(--fM);font-size:.58rem;letter-spacing:.32em;text-transform:uppercase;
    color:var(--gold);display:inline-flex;align-items:center;gap:14px;
}
.cs-eyebrow::before{content:'';width:32px;height:1px;background:var(--gold);flex-shrink:0;opacity:.7}

/* ════════════════════
   HERO
════════════════════ */
.cs-hero{margin-bottom:4rem;position:relative}
.cs-hero__inner{display:flex;align-items:flex-start;justify-content:space-between;gap:2rem;flex-wrap:wrap}
.cs-hero__vline{position:absolute;left:-2rem;top:.4rem;bottom:.3rem;width:1px;background:linear-gradient(to bottom,var(--gold),transparent);opacity:.4}

.cs-hero__title{
    font-family:var(--fD);font-size:clamp(3.5rem,8vw,7rem);
    letter-spacing:.04em;line-height:.88;color:var(--t1);transition:color .35s;
}
.cs-hero__ref{
    display:inline-flex;align-items:center;gap:8px;margin-top:1rem;
    font-family:var(--fM);font-size:.72rem;letter-spacing:.16em;
    color:var(--gold);padding:.3rem .9rem;
    border:1px solid var(--gxx);border-radius:999px;background:var(--gx);
}
.cs-hero__sub{font-size:.92rem;color:var(--t3);margin-top:.65rem;font-weight:300;font-style:italic;line-height:1.8}

/* Action buttons */
.cs-actions{display:flex;flex-wrap:wrap;gap:.65rem;flex-shrink:0;align-self:flex-start}

.cs-btn {
    display:inline-flex;align-items:center;gap:9px;
    padding:.88rem 1.8rem;
    background:linear-gradient(135deg,var(--gold) 0%,#8b6914 60%,var(--gold) 100%);
    background-size:200% auto;
    color:#030308;border:none;border-radius:2px;cursor:pointer;
    font-family:var(--fM);font-size:.65rem;font-weight:600;letter-spacing:.18em;text-transform:uppercase;
    position:relative;overflow:hidden;text-decoration:none;
    transition:background-position .5s,transform .35s var(--eL),box-shadow .35s;
    box-shadow:0 8px 28px var(--glow);white-space:nowrap;
}
.cs-btn::before{content:'';position:absolute;top:0;left:-60%;width:40%;height:100%;background:linear-gradient(90deg,transparent,rgba(255,255,255,.26),transparent);transform:skewX(-20deg);animation:csShim 3.5s ease-in-out infinite}
.cs-btn>*{position:relative;z-index:1}
.cs-btn:hover{background-position:right center;transform:translateY(-2px);box-shadow:0 14px 44px var(--glow)}

.cs-btn-o{
    display:inline-flex;align-items:center;gap:8px;padding:.85rem 1.6rem;
    font-family:var(--fM);font-size:.65rem;letter-spacing:.16em;text-transform:uppercase;
    color:var(--t2);border:1px solid var(--b2);border-radius:2px;
    background:transparent;cursor:pointer;text-decoration:none;
    transition:color .28s,border-color .28s,background .28s,transform .28s;
    white-space:nowrap;
}
.cs-btn-o:hover{color:var(--gold);border-color:var(--gxx);background:var(--gx);transform:translateY(-1px)}
html:not(.dark) .cs-btn-o{border-color:rgba(0,0,0,.12)}

.cs-btn-amber {
    display:inline-flex;align-items:center;gap:8px;padding:.85rem 1.6rem;
    background:var(--gnx);border:1px solid rgba(46,168,118,.3);border-radius:2px;
    color:var(--grn);font-family:var(--fM);font-size:.65rem;letter-spacing:.16em;text-transform:uppercase;
    cursor:pointer;text-decoration:none;
    transition:all .3s var(--eS);white-space:nowrap;
}
.cs-btn-amber:hover{background:var(--grn);color:#030308;border-color:var(--grn);transform:translateY(-2px);box-shadow:0 10px 28px var(--grnG)}

.cs-btn-ia {
    display:inline-flex;align-items:center;gap:8px;padding:.85rem 1.6rem;
    background:var(--bx);border:1px solid rgba(45,136,208,.3);border-radius:2px;
    color:var(--blue);font-family:var(--fM);font-size:.65rem;letter-spacing:.16em;text-transform:uppercase;
    cursor:pointer;text-decoration:none;
    transition:all .3s var(--eS);white-space:nowrap;
}
.cs-btn-ia:hover{background:var(--blue);color:#030308;border-color:var(--blue);transform:translateY(-2px);box-shadow:0 10px 28px var(--bG)}

/* ════════════════════
   KPI CARDS
════════════════════ */
.cs-kpi-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1.2rem}
@media(max-width:720px){.cs-kpi-grid{grid-template-columns:1fr 1fr}}
@media(max-width:480px){.cs-kpi-grid{grid-template-columns:1fr}}

.cs-kpi {
    padding:1.75rem 1.7rem;
    border:1px solid var(--b2);border-radius:2px;
    background:var(--k1);
    position:relative;overflow:hidden;cursor:default;
    transition:transform .42s var(--eL),box-shadow .42s,border-color .3s;
    backdrop-filter:blur(12px);
}
html.dark    .cs-kpi{box-shadow:0 2px 20px rgba(0,0,0,.4)}
html:not(.dark) .cs-kpi{box-shadow:0 2px 14px rgba(0,0,0,.06);background:#fff}

/* scan + bottom accent */
.cs-kpi::before{
    content:'';position:absolute;left:0;right:0;height:2px;
    background:linear-gradient(90deg,transparent,var(--sc,var(--gold)),transparent);
    opacity:.28;animation:csScan 4s linear infinite;pointer-events:none;
}
.cs-kpi::after{
    content:'';position:absolute;bottom:0;left:0;right:0;height:2px;
    background:linear-gradient(90deg,transparent,var(--sc,var(--gold)),transparent);
    transform:scaleX(0);transform-origin:left;transition:transform .45s var(--eL);
}
.cs-kpi:hover{transform:translateY(-5px);border-color:var(--sc,var(--gxx))}
html.dark    .cs-kpi:hover{box-shadow:0 18px 56px rgba(0,0,0,.55),0 0 0 1px rgba(201,168,76,.1) inset}
html:not(.dark) .cs-kpi:hover{box-shadow:0 16px 44px rgba(0,0,0,.10)}
.cs-kpi:hover::after{transform:scaleX(1)}
.cs-kpi:hover::before{opacity:.44}

[data-a="gold"]   {--sc:var(--gold)}
[data-a="amber"]  {--sc:var(--amb)}
[data-a="green"]  {--sc:var(--grn)}
[data-a="blue"]   {--sc:var(--blue)}
[data-a="red"]    {--sc:var(--red)}
[data-a="purple"] {--sc:var(--purple)}

.cs-kpi__corner{position:absolute;top:0;right:0;width:0;height:0;border-style:solid;border-width:0 22px 22px 0;border-color:transparent var(--sc,var(--gold)) transparent transparent;opacity:.18;transition:opacity .35s}
.cs-kpi:hover .cs-kpi__corner{opacity:.34}

.cs-kpi-label{font-family:var(--fM);font-size:.52rem;letter-spacing:.2em;text-transform:uppercase;color:var(--t3);margin-bottom:.7rem;display:flex;align-items:center;gap:8px}
.cs-kpi-label::before{content:'';width:14px;height:1px;background:var(--sc,var(--gold));opacity:.5;flex-shrink:0}
.cs-kpi-value{font-family:var(--fD);font-size:2.4rem;letter-spacing:.04em;line-height:1;margin-bottom:.4rem;color:var(--sc,var(--t1));animation:csCount .65s var(--eL) both}
.cs-kpi-value.serif{font-family:var(--fS);font-size:2rem;font-weight:700;letter-spacing:-.01em}
.cs-kpi-caption{font-size:.72rem;color:var(--t3);font-weight:300;line-height:1.4}

/* ════════════════════
   INFO PANELS — CLIENT / VEHICLE
════════════════════ */
.cs-panels{display:grid;grid-template-columns:1fr 1fr;gap:1.4rem}
@media(max-width:720px){.cs-panels{grid-template-columns:1fr}}

.cs-panel {
    background:var(--k1);
    border:1px solid var(--b2);border-radius:2px;
    position:relative;overflow:visible;
    backdrop-filter:blur(14px);
    transition:border-color .38s,background .32s,box-shadow .38s;
}
html.dark    .cs-panel{box-shadow:0 4px 24px rgba(0,0,0,.45)}
html:not(.dark) .cs-panel{background:#fff;box-shadow:0 2px 20px rgba(0,0,0,.06)}
.cs-panel::before{
    content:'';position:absolute;top:0;left:0;right:0;height:1px;
    background:linear-gradient(90deg,transparent,var(--gold),transparent);
    opacity:.6;pointer-events:none;clip-path:inset(0);
}

/* Panel head */
.cs-ph{
    display:flex;align-items:center;gap:1.4rem;padding:1.4rem 2rem;
    border-bottom:1px solid var(--b1);background:rgba(201,168,76,.018);
    transition:background .3s;
}
html:not(.dark) .cs-ph{background:rgba(249,248,244,.9);border-bottom-color:rgba(0,0,0,.07)}
.cs-ph-num{font-family:var(--fM);font-size:.5rem;letter-spacing:.28em;text-transform:uppercase;color:var(--gold);display:flex;align-items:center;gap:8px;white-space:nowrap;flex-shrink:0}
.cs-ph-num::after{content:'';width:18px;height:1px;background:rgba(201,168,76,.35)}
.cs-ph-icon{
    width:44px;height:44px;flex-shrink:0;border-radius:2px;
    border:1px solid rgba(201,168,76,.22);background:var(--gx);
    display:flex;align-items:center;justify-content:center;
    color:var(--gold);font-size:.9rem;
    transition:all .42s var(--eS);
}
html:not(.dark) .cs-ph-icon{border-color:rgba(158,124,40,.28);background:rgba(158,124,40,.07)}
.cs-ph:hover .cs-ph-icon{background:var(--gold);color:#030308;border-color:var(--gold);transform:rotate(-7deg) scale(1.14);box-shadow:0 10px 30px var(--glow)}
.cs-ph-title{font-family:var(--fS);font-size:1.1rem;font-weight:600;color:var(--t1);line-height:1.2}
.cs-ph-sub{font-family:var(--fM);font-size:.5rem;letter-spacing:.16em;text-transform:uppercase;color:var(--t3);margin-top:.2rem}

/* Panel body */
.cs-pb{padding:1.75rem 2rem}
@media(max-width:600px){.cs-pb{padding:1.4rem}}

/* Data cells */
.cs-cells{display:flex;flex-direction:column;gap:.8rem}
.cs-cells-2{display:grid;grid-template-columns:1fr 1fr;gap:.8rem;margin-top:.8rem}
@media(max-width:400px){.cs-cells-2{grid-template-columns:1fr}}

.cs-cell {
    padding:1.1rem 1.4rem;background:var(--k2);
    border:1px solid var(--b1);border-radius:2px;
    position:relative;overflow:hidden;cursor:default;
    transition:background .22s,border-color .28s,transform .32s var(--eL);
}
html:not(.dark) .cs-cell{background:rgba(248,246,240,.8);border-color:rgba(0,0,0,.06)}
.cs-cell::before{content:'';position:absolute;left:0;top:0;bottom:0;width:2px;background:linear-gradient(to bottom,var(--gold),var(--amb));transform:scaleY(0);transform-origin:bottom;transition:transform .38s var(--eL)}
.cs-cell:hover::before{transform:scaleY(1)}
.cs-cell:hover{background:var(--k3);border-color:var(--gxx);transform:translateY(-2px)}
html:not(.dark) .cs-cell:hover{background:rgba(243,240,234,.95)}

.cs-cell__after{content:'';position:absolute;left:0;right:0;height:45%;background:linear-gradient(180deg,rgba(201,168,76,.035),transparent);top:-80%;pointer-events:none}
.cs-cell:hover .cs-cell__after{animation:csScan 1.1s ease-out 1}

.cs-cell-l{font-family:var(--fM);font-size:.5rem;letter-spacing:.2em;text-transform:uppercase;color:var(--t3);margin-bottom:.4rem;display:flex;align-items:center;gap:5px}
.cs-cell-l i{font-size:.48rem;color:var(--gold);opacity:.8}
html:not(.dark) .cs-cell-l i{color:var(--gd)}
.cs-cell-v{font-family:var(--fS);font-size:1.12rem;font-weight:600;color:var(--t1);transition:color .25s;line-height:1.3}
.cs-cell:hover .cs-cell-v{color:var(--gold)}
html:not(.dark) .cs-cell:hover .cs-cell-v{color:var(--gd)}
.cs-cell-v.mono{font-family:var(--fM);font-size:.88rem;letter-spacing:.1em;font-weight:500}
.cs-cell-v.large{font-family:var(--fD);font-size:1.6rem;letter-spacing:.04em;color:var(--gold)}
html:not(.dark) .cs-cell-v.large{color:var(--gd)}

/* ════════════════════
   EDIT SECTION
════════════════════ */
.cs-edit-toggle {
    display:flex;align-items:center;justify-content:space-between;
    width:100%;padding:1.4rem 2rem;
    background:rgba(201,168,76,.05);border:1px solid var(--gxx);border-radius:2px;
    cursor:pointer;transition:background .28s,border-color .28s;
}
html:not(.dark) .cs-edit-toggle{background:rgba(158,124,40,.06);border-color:rgba(158,124,40,.2)}
.cs-edit-toggle:hover{background:var(--gx);border-color:rgba(201,168,76,.35)}

.cs-edit-body {
    background:var(--k1);border:1px solid var(--gxx);border-radius:2px;
    border-top:none;padding:2.2rem;
}
html:not(.dark) .cs-edit-body{background:#fff}
.cs-edit-title{font-family:var(--fS);font-size:1.25rem;font-weight:700;color:var(--t1);margin-bottom:1.6rem}

/* Edit fields */
.cs-ef{display:flex;flex-direction:column;gap:.5rem}
.cs-ef-label{font-family:var(--fM);font-size:.52rem;letter-spacing:.2em;text-transform:uppercase;color:var(--t3);display:flex;align-items:center;gap:6px}
.cs-ef-label i{font-size:.48rem;color:var(--gold)}
html:not(.dark) .cs-ef-label i{color:var(--gd)}

.cs-input-wrap{
    position:relative;display:flex;align-items:center;
    background:var(--k1);border:1px solid var(--b2);border-radius:2px;
    transition:border-color .28s,box-shadow .28s,background .22s,transform .18s;
    overflow:hidden;
}
.cs-input-wrap:focus-within{border-color:var(--gold);background:var(--k2);box-shadow:0 0 0 3px var(--gx);transform:translateY(-1px)}
.cs-input-wrap .cs-ico{padding:0 .55rem 0 .9rem;color:var(--t3);flex-shrink:0;font-size:.88rem;transition:color .28s;width:2.1rem;text-align:center}
.cs-input-wrap:focus-within .cs-ico{color:var(--gold)}
.cs-input-shimmer{position:absolute;bottom:0;left:10%;right:10%;height:1px;background:linear-gradient(to right,transparent,var(--gold),transparent);opacity:0;transition:opacity .32s}
.cs-input-wrap:focus-within .cs-input-shimmer{opacity:1}

.cs-input,.cs-select{
    flex:1;padding:.9rem 1rem;background:transparent;border:none;outline:none;
    color:var(--t1);font-family:var(--fB);font-size:.9rem;font-weight:400;
    min-width:0;width:100%;appearance:none;-webkit-appearance:none;transition:color .3s;
}
.cs-input::placeholder{color:var(--t4);font-weight:300}
.cs-select{padding-right:2.5rem;cursor:pointer}
.cs-select-arr{position:absolute;right:.9rem;top:50%;transform:translateY(-50%);color:var(--gold);font-size:.7rem;pointer-events:none;transition:transform .3s}
.cs-input-wrap:focus-within .cs-select-arr{transform:translateY(-50%) rotate(180deg)}
html.dark  .cs-select option{background:#0f1018;color:#eceae0}
html:not(.dark) .cs-select option{background:#fff;color:#0a0b15}

/* Computed bar */
.cs-computed{
    display:grid;grid-template-columns:1fr 1px 1fr;
    border:1px solid var(--gxx);border-radius:2px;overflow:hidden;
    background:var(--k1);margin-top:.75rem;
}
html:not(.dark) .cs-computed{background:#fff}
.cs-comp-div{background:rgba(201,168,76,.18);align-self:stretch}
.cs-comp-item{padding:1.2rem 1.6rem;text-align:center}
.cs-comp-lbl{font-family:var(--fM);font-size:.48rem;letter-spacing:.2em;text-transform:uppercase;color:var(--t3);margin-bottom:.45rem}
.cs-comp-val{font-family:var(--fD);font-size:1.9rem;letter-spacing:.04em;line-height:1;color:var(--gold)}
html:not(.dark) .cs-comp-val{color:var(--gd)}

/* Submit btn */
.cs-submit{
    display:flex;align-items:center;justify-content:center;gap:10px;
    width:100%;padding:1rem 2rem;
    background:linear-gradient(135deg,var(--gold) 0%,#8b6914 60%,var(--gold) 100%);
    background-size:200% auto;
    color:#030308;border:none;border-radius:2px;cursor:pointer;
    font-family:var(--fM);font-size:.7rem;font-weight:600;letter-spacing:.2em;text-transform:uppercase;
    position:relative;overflow:hidden;
    transition:background-position .5s,transform .35s var(--eL),box-shadow .35s;
    box-shadow:0 8px 28px var(--glow);margin-top:1.5rem;
}
.cs-submit::before{content:'';position:absolute;top:0;left:-60%;width:40%;height:100%;background:linear-gradient(90deg,transparent,rgba(255,255,255,.26),transparent);transform:skewX(-20deg);animation:csShim 3.5s ease-in-out infinite}
.cs-submit>*{position:relative;z-index:1}
.cs-submit:hover{background-position:right center;transform:translateY(-2px);box-shadow:0 14px 44px var(--glow)}

/* ════════════════════
   CONTENT IA
════════════════════ */
.cs-ia-panel{
    background:var(--k1);border:1px solid rgba(139,92,246,.28);border-radius:2px;
    position:relative;overflow:hidden;
    backdrop-filter:blur(14px);
}
html:not(.dark) .cs-ia-panel{background:#fff}
.cs-ia-panel::before{content:'';position:absolute;top:0;left:0;right:0;height:1px;background:linear-gradient(90deg,transparent,var(--purple),transparent);opacity:.7;pointer-events:none}

.cs-ia-body{
    padding:2rem;font-family:var(--fM);font-size:.72rem;letter-spacing:.06em;
    color:var(--t2);line-height:2;
    border-top:1px solid rgba(139,92,246,.14);
    white-space:pre-wrap;
}
html:not(.dark) .cs-ia-body{color:#2e3248}

/* ════════════════════
   FOOTER / SIGNATURE
════════════════════ */
.cs-footer{text-align:center;margin-top:5rem;padding-top:2rem;border-top:1px solid var(--b1)}
.cs-footer-line{font-family:var(--fM);font-size:.52rem;letter-spacing:.25em;text-transform:uppercase;color:var(--t4)}
.cs-footer-date{font-family:var(--fS);font-size:.9rem;color:var(--gold);opacity:.55;margin-top:.4rem;display:block;font-style:italic}

/* Responsive */
@media(max-width:640px){
    .cs-kpi-grid{grid-template-columns:1fr 1fr}
    .cs-panels{grid-template-columns:1fr}
    .cs-prog{display:none}
    .cs-actions{flex-direction:column}
}
</style>

<!-- Overlays -->
<div class="cs-noise" aria-hidden="true"></div>
<div class="cs-prog" id="cs-prog"></div>

<div class="cs">
    <div class="cs-bg" aria-hidden="true">
        <div class="cs-orb cs-orb-a"></div>
        <div class="cs-orb cs-orb-b"></div>
        <div class="cs-orb cs-orb-c"></div>
    </div>
    <div class="cs-grid" aria-hidden="true"></div>

<div class="cs-wrap" x-data="{
    date_debut: '{{ $contrat->date_debut->format('Y-m-d') }}',
    date_fin:   '{{ $contrat->date_fin->format('Y-m-d') }}',
    tarif:   {{ $contrat->tarif_journalier }},
    jours:   {{ $contrat->jours }},
    montant: {{ $contrat->montant_total }},
    editOpen: false,
    update() {
        if (!this.date_debut || !this.date_fin) return;
        const d1=new Date(this.date_debut), d2=new Date(this.date_fin);
        d1.setHours(0,0,0,0); d2.setHours(0,0,0,0);
        this.jours = Math.max(1, Math.ceil((d2-d1)/86400000)+1);
        this.montant = this.tarif * this.jours;
    },
    fmt(v){ return new Intl.NumberFormat('fr-FR',{style:'currency',currency:'XOF',minimumFractionDigits:0}).format(v); }
}">

    {{-- ══ HERO ══ --}}
    <header class="cs-hero rv">
        <div class="cs-hero__inner">
            <div style="position:relative">
                <div class="cs-hero__vline"></div>
                <div style="margin-bottom:1.3rem">
                    <span class="cs-eyebrow">
                        <span style="width:7px;height:7px;border-radius:50%;background:var(--gold);animation:csPulse 2.4s ease infinite;display:inline-block;flex-shrink:0"></span>
                        AE-Fagaru &nbsp;·&nbsp; Contrats de location
                    </span>
                </div>
                <h1 class="cs-hero__title">
                    Détail du<br><span class="g-txt">Contrat</span>
                </h1>
                <div class="cs-hero__ref">
                    <i class="fas fa-hashtag" style="font-size:.55rem"></i>
                    {{ $contrat->reference }}
                </div>
                <p class="cs-hero__sub">Créé le {{ $contrat->created_at->format('d/m/Y à H:i') }}</p>
            </div>

            <div class="cs-actions rv d2">
                <a href="{{ route('contrats.index') }}" class="cs-btn-o">
                    <i class="fas fa-arrow-left" style="font-size:.62rem"></i>Retour
                </a>
                <a href="{{ route('contrats.download', $contrat) }}" class="cs-btn">
                    <i class="fas fa-file-pdf" style="font-size:.62rem"></i>
                    <span>PDF</span>
                </a>
                @auth
                @if(auth()->user()->is_admin)
                <button @click="editOpen=!editOpen" class="cs-btn-amber">
                    <i class="fas fa-pen" style="font-size:.62rem"></i>Éditer
                </button>
                <form method="POST" action="{{ route('contrats.generateIA', $contrat) }}" style="margin:0">
                    @csrf
                    <button type="submit" class="cs-btn-ia">
                        <i class="fas fa-bolt" style="font-size:.62rem"></i>IA
                    </button>
                </form>
                @endif
                @endauth
            </div>
        </div>

        <div style="margin-top:2.5rem" class="cs-rule"></div>
    </header>

    {{-- ══ KPI CARDS ══ --}}
    <div class="cs-kpi-grid rv d1" style="margin-bottom:2rem">

        <div class="cs-kpi" data-a="gold">
            <div class="cs-kpi__corner"></div>
            <div class="cs-kpi-label">Type de contrat</div>
            <div class="cs-kpi-value" style="font-size:1.6rem;font-family:var(--fS);font-weight:700;letter-spacing:-.01em">
                {{ ucfirst(str_replace('_', ' ', $contrat->type_contrat)) }}
            </div>
            <div class="cs-kpi-caption">Créé le {{ $contrat->created_at->format('d/m/Y') }}</div>
        </div>

        <div class="cs-kpi" data-a="amber">
            <div class="cs-kpi__corner"></div>
            <div class="cs-kpi-label">Période</div>
            <div class="cs-kpi-value" style="font-family:var(--fM);font-size:1.1rem;letter-spacing:.06em;color:var(--amb)">
                {{ $contrat->date_debut->format('d/m/Y') }}
                <span style="opacity:.5;margin:0 4px">→</span>
                {{ $contrat->date_fin->format('d/m/Y') }}
            </div>
            <div class="cs-kpi-caption">{{ $contrat->jours }} jour{{ $contrat->jours > 1 ? 's' : '' }} · {{ number_format($contrat->tarif_journalier,0,',',' ') }} FCFA/j</div>
        </div>

        <div class="cs-kpi" data-a="green">
            <div class="cs-kpi__corner"></div>
            <div class="cs-kpi-label">Montant total</div>
            <div class="cs-kpi-value">{{ number_format($contrat->montant_total/1000,0) }}<span style="font-family:var(--fM);font-size:1rem;opacity:.55">k</span></div>
            <div class="cs-kpi-caption">{{ number_format($contrat->montant_total,0,',',' ') }} FCFA · {{ $contrat->jours }} j × {{ number_format($contrat->tarif_journalier,0,',',' ') }}</div>
        </div>
    </div>

    {{-- ══ CLIENT + VEHICLE ══ --}}
    <div class="cs-panels rv d2" style="margin-bottom:1.5rem">

        {{-- Client --}}
        <div class="cs-panel">
            <div class="cs-ph">
                <span class="cs-ph-num">Art. I</span>
                <div class="cs-ph-icon"><i class="fas fa-user"></i></div>
                <div>
                    <div class="cs-ph-title">Client · Locataire</div>
                    <div class="cs-ph-sub">Données personnelles</div>
                </div>
            </div>
            <div class="cs-pb">
                <div class="cs-cells">
                    <div class="cs-cell">
                        <div class="cs-cell__after"></div>
                        <div class="cs-cell-l"><i class="fas fa-user-pen"></i>Nom complet</div>
                        <div class="cs-cell-v">{{ $contrat->client->nom }}</div>
                    </div>
                    <div class="cs-cell">
                        <div class="cs-cell__after"></div>
                        <div class="cs-cell-l"><i class="fas fa-envelope"></i>Email</div>
                        <div class="cs-cell-v mono">{{ $contrat->client->email }}</div>
                    </div>
                    @if($contrat->client->telephone)
                    <div class="cs-cell">
                        <div class="cs-cell__after"></div>
                        <div class="cs-cell-l"><i class="fas fa-phone"></i>Téléphone</div>
                        <div class="cs-cell-v">{{ $contrat->client->telephone }}</div>
                    </div>
                    @endif
                    <div class="cs-cells-2">
                        <div class="cs-cell">
                            <div class="cs-cell__after"></div>
                            <div class="cs-cell-l"><i class="fas fa-id-card"></i>Pièce d'identité</div>
                            <div class="cs-cell-v mono">{{ $contrat->client->piece_identite }}</div>
                        </div>
                        @if($contrat->client->date_naissance)
                        <div class="cs-cell">
                            <div class="cs-cell__after"></div>
                            <div class="cs-cell-l"><i class="fas fa-cake-candles"></i>Naissance</div>
                            <div class="cs-cell-v">{{ \Carbon\Carbon::parse($contrat->client->date_naissance)->format('d/m/Y') }}</div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Véhicule --}}
        <div class="cs-panel">
            <div class="cs-ph">
                <span class="cs-ph-num">Art. II</span>
                <div class="cs-ph-icon"><i class="fas fa-car"></i></div>
                <div>
                    <div class="cs-ph-title">Véhicule · Location</div>
                    <div class="cs-ph-sub">Caractéristiques &amp; immatriculation</div>
                </div>
            </div>
            <div class="cs-pb">
                <div class="cs-cells">
                    <div class="cs-cell">
                        <div class="cs-cell__after"></div>
                        <div class="cs-cell-l"><i class="fas fa-car-side"></i>Modèle</div>
                        <div class="cs-cell-v">{{ $contrat->voiture->marque }} <span style="color:var(--gold)">{{ $contrat->voiture->modele }}</span></div>
                    </div>
                    <div class="cs-cell">
                        <div class="cs-cell__after"></div>
                        <div class="cs-cell-l"><i class="fas fa-hashtag"></i>Immatriculation</div>
                        <div class="cs-cell-v" style="font-family:var(--fM);letter-spacing:.14em;text-transform:uppercase">{{ $contrat->voiture->immatriculation }}</div>
                    </div>
                    <div class="cs-cells-2">
                        <div class="cs-cell">
                            <div class="cs-cell__after"></div>
                            <div class="cs-cell-l"><i class="fas fa-palette"></i>Couleur</div>
                            <div class="cs-cell-v">{{ $contrat->voiture->couleur }}</div>
                        </div>
                        <div class="cs-cell">
                            <div class="cs-cell__after"></div>
                            <div class="cs-cell-l"><i class="fas fa-gas-pump"></i>Carburant</div>
                            <div class="cs-cell-v">{{ ucfirst($contrat->voiture->carburant) }}</div>
                        </div>
                        <div class="cs-cell">
                            <div class="cs-cell__after"></div>
                            <div class="cs-cell-l"><i class="fas fa-gears"></i>Transmission</div>
                            <div class="cs-cell-v">{{ ucfirst($contrat->voiture->transmission) }}</div>
                        </div>
                        <div class="cs-cell">
                            <div class="cs-cell__after"></div>
                            <div class="cs-cell-l"><i class="fas fa-coins"></i>Tarif / jour</div>
                            <div class="cs-cell-v large">{{ number_format($contrat->tarif_journalier,0,',',' ') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ══ EDIT SECTION ══ --}}
    @auth
    @if(auth()->user()->is_admin)
    <div class="rv d3" style="margin-bottom:1.5rem">
        <button @click="editOpen=!editOpen" class="cs-edit-toggle">
            <div style="display:flex;align-items:center;gap:.9rem">
                <i class="fas fa-pen" style="color:var(--gold);font-size:.85rem"></i>
                <span style="font-family:var(--fS);font-size:1.05rem;font-weight:600;color:var(--t1)">
                    <span x-text="editOpen ? 'Masquer' : 'Afficher'"></span> le formulaire d'édition
                </span>
            </div>
            <div style="width:26px;height:26px;border-radius:50%;border:1px solid var(--b2);display:flex;align-items:center;justify-content:center;color:var(--t3);transition:all .35s var(--eS)"
                 :style="editOpen ? 'background:var(--gxx);border-color:var(--gold);color:var(--gold);transform:rotate(180deg)' : ''">
                <i class="fas fa-chevron-down" style="font-size:.6rem"></i>
            </div>
        </button>

        <div x-show="editOpen"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="cs-edit-body">

            <div class="cs-edit-title">Modifier les détails du contrat</div>

            <form method="POST" action="{{ route('contrats.update', $contrat) }}" style="display:flex;flex-direction:column;gap:1.4rem">
                @csrf @method('PUT')
                <input type="hidden" name="client_id"       value="{{ $contrat->client_id }}">
                <input type="hidden" name="tarif_journalier" :value="tarif">
                <input type="hidden" name="jours"           :value="jours">
                <input type="hidden" name="montant_total"   :value="montant">

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.2rem">
                    {{-- Véhicule --}}
                    <div class="cs-ef" style="grid-column:1/-1">
                        <label class="cs-ef-label"><i class="fas fa-car"></i>Véhicule</label>
                        <div class="cs-input-wrap">
                            <span class="cs-ico"><i class="fas fa-car-side"></i></span>
                            <select name="voiture_id" class="cs-select">
                                @foreach($voitures as $v)
                                @php $isCurrent=$v->id===$contrat->voiture_id; $disabled=$v->statutReel()!=='disponible'&&!$isCurrent; @endphp
                                <option value="{{ $v->id }}" {{ $isCurrent?'selected':'' }} {{ $disabled?'disabled':'' }}>
                                    {{ $v->marque }} {{ $v->modele }} — {{ number_format($v->tarif_journalier,0,',',' ') }} FCFA/j
                                    @if($isCurrent) ✓ @endif
                                </option>
                                @endforeach
                            </select>
                            <i class="fas fa-chevron-down cs-select-arr"></i>
                            <div class="cs-input-shimmer"></div>
                        </div>
                    </div>

                    {{-- Type --}}
                    <div class="cs-ef">
                        <label class="cs-ef-label"><i class="fas fa-file-signature"></i>Type de contrat</label>
                        <div class="cs-input-wrap">
                            <span class="cs-ico"><i class="fas fa-layer-group"></i></span>
                            <select name="type_contrat" required class="cs-select">
                                @foreach(['location_jour','location_mois','location_long_terme'] as $type)
                                <option value="{{ $type }}" {{ old('type_contrat',$contrat->type_contrat)===$type?'selected':'' }}>
                                    {{ ucfirst(str_replace('_',' ',$type)) }}
                                </option>
                                @endforeach
                            </select>
                            <i class="fas fa-chevron-down cs-select-arr"></i>
                            <div class="cs-input-shimmer"></div>
                        </div>
                    </div>

                    {{-- Date début --}}
                    <div class="cs-ef">
                        <label class="cs-ef-label"><i class="fas fa-calendar-check" style="color:var(--grn)"></i>Date début</label>
                        <div class="cs-input-wrap">
                            <span class="cs-ico" style="color:var(--grn)"><i class="fas fa-play"></i></span>
                            <input type="date" name="date_debut" x-model="date_debut" @change="update()" required class="cs-input">
                            <div class="cs-input-shimmer"></div>
                        </div>
                    </div>

                    {{-- Date fin --}}
                    <div class="cs-ef">
                        <label class="cs-ef-label"><i class="fas fa-calendar-xmark" style="color:var(--red)"></i>Date fin</label>
                        <div class="cs-input-wrap">
                            <span class="cs-ico" style="color:var(--red)"><i class="fas fa-stop"></i></span>
                            <input type="date" name="date_fin" x-model="date_fin" @change="update()" required class="cs-input">
                            <div class="cs-input-shimmer"></div>
                        </div>
                    </div>
                </div>

                {{-- Computed --}}
                <div class="cs-computed">
                    <div class="cs-comp-item">
                        <div class="cs-comp-lbl">Durée calculée</div>
                        <div class="cs-comp-val" x-text="jours + ' j'"></div>
                    </div>
                    <div class="cs-comp-div"></div>
                    <div class="cs-comp-item">
                        <div class="cs-comp-lbl">Montant total</div>
                        <div class="cs-comp-val" x-text="fmt(montant)"></div>
                    </div>
                </div>

                <button type="submit" class="cs-submit">
                    <i class="fas fa-check"></i>
                    <span>Mettre à jour le contrat</span>
                </button>
            </form>
        </div>
    </div>
    @endif
    @endauth

    {{-- ══ CONTENU IA ══ --}}
    @if($contrat->contenu_ia)
    <div class="cs-ia-panel rv d4" style="margin-bottom:1.5rem">
        <div class="cs-ph" style="border-color:rgba(139,92,246,.18)">
            <span class="cs-ph-num" style="color:var(--purple)">IA</span>
            <div class="cs-ph-icon" style="color:var(--purple);border-color:rgba(139,92,246,.25);background:var(--px)">
                <i class="fas fa-robot"></i>
            </div>
            <div>
                <div class="cs-ph-title">Contrat généré par IA</div>
                <div class="cs-ph-sub">Contenu · Clauses · Conditions</div>
            </div>
            @if($contrat->pdf_path)
            <a href="{{ asset('storage/'.$contrat->pdf_path) }}" target="_blank" class="cs-btn" style="margin-left:auto;padding:.7rem 1.4rem;font-size:.6rem">
                <i class="fas fa-file-pdf"></i><span>PDF</span>
            </a>
            @else
            <div style="margin-left:auto;display:flex;align-items:center;gap:7px;font-family:var(--fM);font-size:.58rem;letter-spacing:.12em;color:var(--amb);opacity:.7">
                <i class="fas fa-hourglass-half" style="animation:csSpin 2s linear infinite;font-size:.55rem"></i>
                Génération PDF…
            </div>
            @endif
        </div>
        <div class="cs-ia-body">{{ $contrat->contenu_ia }}</div>
    </div>
    @endif

    {{-- ══ SIGNATURE ══ --}}
    <div class="cs-footer rv d5">
        <p class="cs-footer-line">AE-Fagaru · Contrats de Location · Dakar, Sénégal · {{ date('Y') }}</p>
        <span class="cs-footer-date">Réf. {{ $contrat->reference }} — Enregistré le {{ $contrat->created_at->format('d/m/Y à H:i') }}</span>
    </div>

</div>{{-- /cs-wrap --}}
</div>{{-- /cs --}}

<script>
/* ── Progress ── */
const csProg = document.getElementById('cs-prog');
window.addEventListener('scroll', () => {
    const h = document.documentElement;
    csProg.style.transform = `scaleX(${h.scrollTop / (h.scrollHeight - h.clientHeight) || 0})`;
}, { passive: true });

/* ── Reveal ── */
document.querySelectorAll('.rv').forEach(el => {
    new IntersectionObserver(([e]) => { if (e.isIntersecting) el.classList.add('on'); }, { threshold: .07 }).observe(el);
});

/* ── Noise sync ── */
new MutationObserver(() => {
    const n = document.querySelector('.cs-noise');
    if (n) { n.style.display = 'none'; requestAnimationFrame(() => n.style.display = ''); }
}).observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
</script>
@endsection