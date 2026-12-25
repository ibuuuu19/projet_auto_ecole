@extends('layouts.app')

@section('title', __('client_show.title') . ' · ' . $client->nom)

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400&family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@endpush

@section('content')
<style>
/* ═══════════════════════════════════════════════════════════════
   CLIENT SHOW — AE-FAGARU PRESTIGE
   Bebas Neue · Cormorant Garamond · DM Sans · DM Mono
   Gold Vermeil · Encre · Dark & Light
═══════════════════════════════════════════════════════════════ */

:root {
    --bg:#050508; --k1:#09090f; --k2:#0f1018; --k3:#141521; --k4:#1b1d2c;
    --t1:#eceae0; --t2:#aaacbe; --t3:#60627a; --t4:#3a3d54;
    --b1:rgba(255,255,255,.042); --b2:rgba(255,255,255,.082); --b3:rgba(255,255,255,.15);
    --gold:#c9a84c; --gh:#eacc7c; --gd:#9e7c28;
    --gx:rgba(201,168,76,.07); --gxx:rgba(201,168,76,.16); --glow:rgba(201,168,76,.30);
    --amb:#d4870e; --amb2:#f0a030;
    --red:#bf2f3e; --rx:rgba(191,47,62,.12); --rglow:rgba(191,47,62,.28);
    --grn:#2ea876; --gnx:rgba(46,168,118,.11); --grnG:rgba(46,168,118,.25);
    --blue:#2d88d0; --bx:rgba(45,136,208,.10); --bG:rgba(45,136,208,.25);
    --fD:'Bebas Neue',sans-serif; --fS:'Cormorant Garamond',serif;
    --fB:'DM Sans',sans-serif; --fM:'DM Mono',monospace;
    --eL:cubic-bezier(.19,1,.22,1); --eS:cubic-bezier(.34,1.56,.64,1); --eC:cubic-bezier(.77,0,.175,1);
}
html:not(.dark) {
    --bg:#f5f4ef; --k1:#ffffff; --k2:#f0ede6; --k3:#e8e4da; --k4:#ddd9ce;
    --t1:#0a0b15; --t2:#2e3248; --t3:#6a6e8a; --t4:#a0a4bc;
    --b1:rgba(0,0,0,.05); --b2:rgba(0,0,0,.09); --b3:rgba(0,0,0,.16);
    --gold:#9e7c28; --gh:#c8972a; --gd:#78580e;
    --gx:rgba(158,124,40,.07); --gxx:rgba(158,124,40,.15); --glow:rgba(158,124,40,.22);
    --amb:#b05c08; --amb2:#d47010;
    --red:#c02030; --rx:rgba(192,32,48,.08); --rglow:rgba(192,32,48,.22);
    --grn:#20906a; --gnx:rgba(32,144,106,.09); --grnG:rgba(32,144,106,.2);
    --blue:#1a6aaa; --bx:rgba(26,106,170,.09); --bG:rgba(26,106,170,.2);
}

.cs*,.cs *::before,.cs *::after{box-sizing:border-box;margin:0;padding:0}
.cs{background:var(--bg);color:var(--t1);font-family:var(--fB);min-height:100vh;overflow-x:hidden;transition:background .38s,color .38s}

/* ════════════
   KEYFRAMES
════════════ */
@keyframes csGold  {0%{background-position:-300% center}100%{background-position:300% center}}
@keyframes csPulse {0%,100%{transform:scale(1);opacity:1}50%{transform:scale(2.2);opacity:.25}}
@keyframes csAur1  {0%,100%{transform:translate(0,0) scale(1)}50%{transform:translate(2%,4%) scale(1.06)}}
@keyframes csAur2  {0%,100%{transform:translate(0,0) scale(1)}50%{transform:translate(-4%,-3%) scale(1.09)}}
@keyframes csGrain {0%,100%{transform:translate(0,0)}20%{transform:translate(-2%,-3%)}40%{transform:translate(3%,-1%)}60%{transform:translate(-1%,4%)}80%{transform:translate(2%,-2%)}}
@keyframes csReveal{from{opacity:0;transform:translateY(36px);filter:blur(5px)}to{opacity:1;transform:none;filter:none}}
@keyframes csScan  {0%{top:-80%}100%{top:180%}}
@keyframes csShim  {0%{left:-60%}40%{left:130%}100%{left:130%}}
@keyframes csCount {from{transform:scale(1.5);filter:blur(8px);opacity:0}to{transform:none;filter:none;opacity:1}}
@keyframes csRing  {0%,100%{box-shadow:0 0 0 0 var(--glow)}50%{box-shadow:0 0 0 8px transparent}}
@keyframes csFloat {0%,100%{transform:translateY(0)}50%{transform:translateY(-8px)}}

/* ════════════
   BACKGROUND
════════════ */
.cs-noise{position:fixed;inset:0;z-index:9997;pointer-events:none;background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");background-size:200px;animation:csGrain .42s steps(1) infinite}
html.dark .cs-noise{opacity:.022}
html:not(.dark) .cs-noise{opacity:.006}

.cs-aurora{position:fixed;inset:0;z-index:0;pointer-events:none;overflow:hidden}
.cs-orb{position:absolute;border-radius:50%;filter:blur(100px)}
.cs-orb-1{width:64vw;height:64vw;top:-22%;left:-12%;background:radial-gradient(circle,rgba(201,168,76,.07) 0%,transparent 65%);animation:csAur1 28s ease-in-out infinite}
.cs-orb-2{width:52vw;height:52vw;bottom:-26%;right:-12%;background:radial-gradient(circle,rgba(212,135,14,.055) 0%,transparent 65%);animation:csAur2 22s ease-in-out infinite}
.cs-orb-3{width:28vw;height:28vw;top:44%;left:60%;background:radial-gradient(circle,rgba(45,136,208,.04) 0%,transparent 65%);animation:csAur1 34s ease-in-out infinite reverse}

.cs-grid{position:fixed;inset:0;z-index:0;pointer-events:none;background-image:linear-gradient(rgba(201,168,76,.022) 1px,transparent 1px),linear-gradient(90deg,rgba(201,168,76,.022) 1px,transparent 1px);background-size:80px 80px;mask-image:radial-gradient(ellipse 80% 60% at 50% 20%,#000 15%,transparent 100%)}

.cs-prog{position:fixed;top:0;left:0;right:0;height:2px;z-index:9999;background:linear-gradient(90deg,var(--red),var(--gh),var(--gold),var(--amb2));background-size:300% auto;animation:csGold 4s linear infinite;transform-origin:left;transform:scaleX(0);box-shadow:0 0 12px var(--glow)}

/* ════════════
   LAYOUT
════════════ */
.cs-wrap{max-width:1100px;margin:0 auto;padding:5rem 2.5rem 7rem;position:relative;z-index:10}
@media(max-width:900px){.cs-wrap{padding:4rem 1.4rem 6rem}}

/* ════════════
   REVEAL
════════════ */
.rv{opacity:0;transform:translateY(36px);filter:blur(4px);transition:opacity .9s var(--eL),transform .9s var(--eL),filter .78s}
.rv.on{opacity:1;transform:none;filter:none}
.d1{transition-delay:.06s}.d2{transition-delay:.13s}.d3{transition-delay:.20s}
.d4{transition-delay:.27s}.d5{transition-delay:.34s}

/* ════════════
   UTILS
════════════ */
.g-txt{background:linear-gradient(90deg,var(--amb) 0%,var(--gh) 40%,#f5e49a 55%,var(--gh) 70%,var(--amb) 100%);background-size:260% auto;-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;animation:csGold 5s linear infinite}
.cs-rule{height:1px;background:linear-gradient(to right,transparent,rgba(201,168,76,.45),transparent)}
.cs-rule--hv{height:1px;background:linear-gradient(to right,transparent,rgba(201,168,76,.65) 30%,rgba(201,168,76,.65) 70%,transparent)}
.cs-eyebrow{font-family:var(--fM);font-size:.58rem;letter-spacing:.32em;text-transform:uppercase;color:var(--gold);display:inline-flex;align-items:center;gap:12px}
.cs-eyebrow::before{content:'';width:28px;height:1px;background:var(--gold);flex-shrink:0;opacity:.7}

/* ════════════
   PANEL
════════════ */
.cs-panel{background:rgba(255,255,255,.028);border:1px solid var(--b2);border-radius:2px;position:relative;overflow:visible;backdrop-filter:blur(14px);transition:border-color .38s,background .32s,box-shadow .38s}
html.dark .cs-panel{box-shadow:0 4px 24px rgba(0,0,0,.45)}
html:not(.dark) .cs-panel{background:#fff;border-color:rgba(0,0,0,.09);box-shadow:0 2px 20px rgba(0,0,0,.06);backdrop-filter:none}
.cs-panel::before{content:'';position:absolute;top:0;left:0;right:0;height:1px;background:linear-gradient(90deg,transparent,var(--gold),transparent);opacity:.6;pointer-events:none;clip-path:inset(0)}

/* Panel head */
.cs-ph{display:flex;align-items:center;gap:1.4rem;padding:1.45rem 2rem;border-bottom:1px solid var(--b1);background:rgba(201,168,76,.018);transition:background .3s}
html:not(.dark) .cs-ph{background:rgba(249,248,244,.9);border-bottom-color:rgba(0,0,0,.07)}
.cs-art{font-family:var(--fM);font-size:.5rem;letter-spacing:.25em;text-transform:uppercase;color:var(--gold);white-space:nowrap;display:flex;align-items:center;gap:8px}
.cs-art::after{content:'';width:18px;height:1px;background:rgba(201,168,76,.35)}
.cs-ph-icon{width:42px;height:42px;flex-shrink:0;border-radius:2px;border:1px solid rgba(201,168,76,.22);background:var(--gx);display:flex;align-items:center;justify-content:center;color:var(--gold);font-size:.88rem;transition:all .42s var(--eS)}
html:not(.dark) .cs-ph-icon{border-color:rgba(158,124,40,.3);background:rgba(158,124,40,.07)}
.cs-ph:hover .cs-ph-icon{background:var(--gold);color:#030308;border-color:var(--gold);transform:rotate(-6deg) scale(1.14);box-shadow:0 8px 24px var(--glow)}
.cs-ph-title{font-family:var(--fS);font-size:1.08rem;font-weight:600;color:var(--t1)}
.cs-ph-sub{font-family:var(--fM);font-size:.5rem;letter-spacing:.16em;text-transform:uppercase;color:var(--t3);margin-top:.2rem}

/* ════════════
   HERO SECTION
════════════ */
.cs-hero{margin-bottom:2rem;position:relative}
.cs-hero__inner{display:flex;align-items:flex-end;justify-content:space-between;gap:2rem;flex-wrap:wrap;margin-bottom:2.6rem}
.cs-hero__vline{position:absolute;left:-1.8rem;top:.4rem;bottom:.3rem;width:1px;background:linear-gradient(to bottom,var(--gold),transparent);opacity:.4}

.cs-hero__title{font-family:var(--fD);font-size:clamp(3rem,7vw,6.5rem);letter-spacing:.04em;line-height:.88;color:var(--t1)}
.cs-hero__sub{font-size:.94rem;color:var(--t3);margin-top:.85rem;font-weight:300;font-style:italic;line-height:1.9}

/* Back link */
.cs-back{display:inline-flex;align-items:center;gap:7px;font-family:var(--fM);font-size:.6rem;letter-spacing:.16em;text-transform:uppercase;color:var(--t3);text-decoration:none;margin-bottom:2.2rem;border-bottom:1px solid var(--b1);padding-bottom:3px;transition:color .3s,border-color .3s}
.cs-back:hover{color:var(--gold);border-color:var(--gxx)}
.cs-back .arr{transition:transform .3s}
.cs-back:hover .arr{transform:translateX(-5px)}

/* ════════════════════════════
   PROFILE CARD — hero split
════════════════════════════ */
.cs-profile{display:grid;grid-template-columns:auto 1fr;gap:3rem;align-items:start;padding:2.8rem}
@media(max-width:720px){.cs-profile{grid-template-columns:1fr;gap:2rem}}

/* ── Avatar ── */
.cs-avatar-wrap{position:relative;flex-shrink:0}

.cs-avatar{
    width:160px;height:160px;border-radius:2px;
    border:2px solid rgba(201,168,76,.3);overflow:hidden;
    position:relative;
    transition:all .42s var(--eS);
    box-shadow:0 8px 36px rgba(0,0,0,.45);
}
html:not(.dark) .cs-avatar{box-shadow:0 8px 28px rgba(0,0,0,.12)}
.cs-avatar img{width:100%;height:100%;object-fit:cover;transition:transform .7s var(--eL)}
.cs-avatar:hover img{transform:scale(1.07)}
.cs-avatar:hover{border-color:var(--gold);box-shadow:0 0 0 4px var(--gxx),0 12px 44px rgba(0,0,0,.5)}

/* Shimmer scan on avatar */
.cs-avatar::before{content:'';position:absolute;left:0;right:0;height:60%;background:linear-gradient(180deg,rgba(201,168,76,.07),transparent);top:-80%;pointer-events:none;z-index:1}
.cs-avatar:hover::before{animation:csScan 1.4s ease-out 1}

/* Initials fallback */
.cs-avatar-init{
    width:160px;height:160px;border-radius:2px;
    border:2px solid rgba(201,168,76,.3);
    background:linear-gradient(135deg,rgba(201,168,76,.12),rgba(201,168,76,.04));
    display:flex;align-items:center;justify-content:center;
    font-family:var(--fD);font-size:4rem;letter-spacing:.06em;color:var(--gold);
    transition:all .42s var(--eS);
}
.cs-avatar-init:hover{border-color:var(--gold);box-shadow:0 0 0 4px var(--gxx),0 12px 44px rgba(0,0,0,.5)}

/* Ring animé sur l'avatar */
.cs-avatar-ring{
    position:absolute;inset:-6px;border-radius:4px;
    border:1px solid rgba(201,168,76,.28);
    animation:csRing 3s ease-in-out infinite;
    pointer-events:none;
}

/* Badge statut en bas de l'avatar */
.cs-avatar-badge{
    position:absolute;bottom:-12px;right:-12px;z-index:2;
    width:36px;height:36px;border-radius:50%;
    background:linear-gradient(135deg,var(--grn),#1a6a4c);
    border:3px solid var(--bg);
    display:flex;align-items:center;justify-content:center;
    color:#fff;font-size:.75rem;
    box-shadow:0 4px 16px var(--grnG);
}
html:not(.dark) .cs-avatar-badge{border-color:#fff}

/* ── Nom + infos rapides ── */
.cs-name-block{margin-bottom:1.8rem}
.cs-client-label{font-family:var(--fM);font-size:.55rem;letter-spacing:.28em;text-transform:uppercase;color:var(--gold);display:inline-flex;align-items:center;gap:8px;margin-bottom:.8rem;opacity:.8}
.cs-client-label::before{content:'';width:20px;height:1px;background:var(--gold)}

.cs-client-name{font-family:var(--fD);font-size:clamp(2.4rem,5vw,4rem);letter-spacing:.04em;line-height:.9;color:var(--t1);margin-bottom:.8rem}

/* ── Data cells grid ── */
.cs-cells{display:grid;grid-template-columns:1fr 1fr;gap:.85rem}
@media(max-width:520px){.cs-cells{grid-template-columns:1fr}}

.cs-cell{
    padding:1.1rem 1.4rem;background:var(--k2);
    border:1px solid var(--b1);border-radius:2px;
    position:relative;overflow:hidden;cursor:default;
    transition:background .22s,border-color .28s,transform .32s var(--eL);
}
html:not(.dark) .cs-cell{background:rgba(248,246,240,.8);border-color:rgba(0,0,0,.07)}

/* Barre gauche + scan */
.cs-cell::before{content:'';position:absolute;left:0;top:0;bottom:0;width:2px;background:linear-gradient(to bottom,var(--sc,var(--gold)),var(--amb));transform:scaleY(0);transform-origin:bottom;transition:transform .38s var(--eL)}
.cs-cell::after{content:'';position:absolute;left:0;right:0;height:45%;background:linear-gradient(180deg,rgba(201,168,76,.04),transparent);top:-80%;pointer-events:none}
.cs-cell:hover{background:var(--k3);border-color:rgba(201,168,76,.22);transform:translateY(-3px)}
html:not(.dark) .cs-cell:hover{background:rgba(243,240,234,.95)}
.cs-cell:hover::before{transform:scaleY(1)}
.cs-cell:hover::after{animation:csScan 1.1s ease-out 1}

.cs-cell[data-sc="gold"] {--sc:var(--gold)}
.cs-cell[data-sc="grn"]  {--sc:var(--grn)}
.cs-cell[data-sc="blue"] {--sc:var(--blue)}
.cs-cell[data-sc="amb"]  {--sc:var(--amb)}
.cs-cell[data-sc="red"]  {--sc:var(--red)}

.cs-cell-l{font-family:var(--fM);font-size:.5rem;letter-spacing:.2em;text-transform:uppercase;color:var(--t3);margin-bottom:.4rem;display:flex;align-items:center;gap:5px}
.cs-cell-l i{font-size:.48rem;color:var(--sc,var(--gold));opacity:.8}
.cs-cell-v{font-family:var(--fS);font-size:1.1rem;font-weight:600;color:var(--t1);line-height:1.3;transition:color .25s}
.cs-cell:hover .cs-cell-v{color:var(--sc,var(--gold))}
html:not(.dark) .cs-cell:hover .cs-cell-v{color:var(--gd)}
.cs-cell-v.mono{font-family:var(--fM);font-size:.86rem;letter-spacing:.1em}
.cs-cell--wide{grid-column:1/-1}

/* ════════════════════
   METADATA CARDS
════════════════════ */
.cs-meta{display:grid;grid-template-columns:repeat(3,1fr);gap:1.1rem}
@media(max-width:640px){.cs-meta{grid-template-columns:1fr 1fr}}
@media(max-width:400px){.cs-meta{grid-template-columns:1fr}}

.cs-meta-card{
    padding:1.5rem 1.6rem;background:var(--k1);
    border:1px solid var(--b2);border-radius:2px;
    position:relative;overflow:hidden;cursor:default;
    transition:transform .42s var(--eL),box-shadow .42s,border-color .3s;
    backdrop-filter:blur(12px);
}
html.dark .cs-meta-card{box-shadow:0 2px 18px rgba(0,0,0,.4)}
html:not(.dark) .cs-meta-card{background:#fff;border-color:rgba(0,0,0,.09);box-shadow:0 2px 12px rgba(0,0,0,.06)}

.cs-meta-card::before{content:'';position:absolute;left:0;right:0;height:2px;background:linear-gradient(90deg,transparent,var(--mc,var(--gold)),transparent);opacity:.28;animation:csScan 4s linear infinite;pointer-events:none}
.cs-meta-card::after{content:'';position:absolute;bottom:0;left:0;right:0;height:2px;background:linear-gradient(90deg,transparent,var(--mc,var(--gold)),transparent);transform:scaleX(0);transform-origin:left;transition:transform .45s var(--eL)}
.cs-meta-card:hover{transform:translateY(-5px);border-color:rgba(201,168,76,.18)}
html.dark .cs-meta-card:hover{box-shadow:0 18px 52px rgba(0,0,0,.55)}
html:not(.dark) .cs-meta-card:hover{box-shadow:0 16px 44px rgba(0,0,0,.10)}
.cs-meta-card:hover::after{transform:scaleX(1)}
.cs-meta-card:hover::before{opacity:.44}

.cs-meta-card[data-mc="gold"] {--mc:var(--gold)}
.cs-meta-card[data-mc="amb"]  {--mc:var(--amb)}
.cs-meta-card[data-mc="grn"]  {--mc:var(--grn)}

.cs-meta-corner{position:absolute;top:0;right:0;width:0;height:0;border-style:solid;border-width:0 20px 20px 0;border-color:transparent var(--mc,var(--gold)) transparent transparent;opacity:.18;transition:opacity .35s}
.cs-meta-card:hover .cs-meta-corner{opacity:.32}

.cs-meta-icon{width:36px;height:36px;flex-shrink:0;border-radius:2px;border:1px solid rgba(201,168,76,.2);background:var(--gx);display:flex;align-items:center;justify-content:center;color:var(--mc,var(--gold));font-size:.82rem;margin-bottom:.9rem;transition:all .38s var(--eS)}
html:not(.dark) .cs-meta-icon{border-color:rgba(158,124,40,.22);background:rgba(158,124,40,.06)}
.cs-meta-card:hover .cs-meta-icon{background:var(--mc,var(--gold));color:#030308;border-color:var(--mc,var(--gold));transform:rotate(-6deg) scale(1.12)}

.cs-meta-label{font-family:var(--fM);font-size:.5rem;letter-spacing:.2em;text-transform:uppercase;color:var(--t3);margin-bottom:.55rem;display:flex;align-items:center;gap:7px}
.cs-meta-label::before{content:'';width:12px;height:1px;background:var(--mc,var(--gold));opacity:.5}
.cs-meta-val{font-family:var(--fD);font-size:1.6rem;letter-spacing:.04em;line-height:1;color:var(--mc,var(--t1));animation:csCount .65s var(--eL) both}
.cs-meta-sub{font-family:var(--fM);font-size:.6rem;letter-spacing:.08em;color:var(--t3);margin-top:.35rem}

/* ════════════
   ACTIONS
════════════ */
.cs-actions{display:flex;flex-wrap:wrap;gap:.75rem;align-items:center}

.cs-btn{
    display:inline-flex;align-items:center;gap:9px;padding:.95rem 2rem;
    background:linear-gradient(135deg,var(--gold) 0%,#8b6914 60%,var(--gold) 100%);
    background-size:200% auto;
    color:#030308;border:none;border-radius:2px;cursor:pointer;
    font-family:var(--fM);font-size:.68rem;font-weight:600;letter-spacing:.18em;text-transform:uppercase;
    position:relative;overflow:hidden;text-decoration:none;
    transition:background-position .5s,transform .35s var(--eL),box-shadow .35s;
    box-shadow:0 8px 28px var(--glow);white-space:nowrap;
}
.cs-btn::before{content:'';position:absolute;top:0;left:-60%;width:40%;height:100%;background:linear-gradient(90deg,transparent,rgba(255,255,255,.26),transparent);transform:skewX(-20deg);animation:csShim 3.5s ease-in-out infinite}
.cs-btn>*{position:relative;z-index:1}
.cs-btn:hover{background-position:right center;transform:translateY(-2px);box-shadow:0 14px 44px var(--glow)}
.cs-btn .arr{transition:transform .3s}
.cs-btn:hover .arr{transform:translateX(4px)}

.cs-btn-o{
    display:inline-flex;align-items:center;gap:8px;padding:.9rem 1.8rem;
    font-family:var(--fM);font-size:.68rem;letter-spacing:.16em;text-transform:uppercase;
    color:var(--t2);border:1px solid var(--b2);border-radius:2px;
    background:transparent;cursor:pointer;text-decoration:none;
    transition:color .28s,border-color .28s,background .28s,transform .28s;white-space:nowrap;
}
.cs-btn-o:hover{color:var(--gold);border-color:var(--gxx);background:var(--gx);transform:translateY(-1px)}
html:not(.dark) .cs-btn-o{border-color:rgba(0,0,0,.12)}

.cs-btn-del{
    display:inline-flex;align-items:center;gap:8px;padding:.9rem 1.8rem;
    font-family:var(--fM);font-size:.68rem;letter-spacing:.16em;text-transform:uppercase;
    color:var(--red);border:1px solid rgba(191,47,62,.3);border-radius:2px;
    background:var(--rx);cursor:pointer;text-decoration:none;
    transition:all .3s var(--eS);white-space:nowrap;
}
.cs-btn-del:hover{background:var(--red);color:#fff;border-color:var(--red);transform:translateY(-2px);box-shadow:0 10px 28px var(--rglow)}

@media(max-width:640px){.cs-wrap{padding:3.5rem 1.2rem 5rem}.cs-prog{display:none}.cs-profile{padding:1.8rem}}
</style>

<!-- Overlays -->
<div class="cs-noise" aria-hidden="true"></div>
<div class="cs-prog" id="cs-prog"></div>

<div class="cs">
    <div class="cs-aurora" aria-hidden="true">
        <div class="cs-orb cs-orb-1"></div>
        <div class="cs-orb cs-orb-2"></div>
        <div class="cs-orb cs-orb-3"></div>
    </div>
    <div class="cs-grid" aria-hidden="true"></div>

<div class="cs-wrap">

    {{-- ══ BACK ══ --}}
    <a href="{{ route('admin.clients.index') }}" class="cs-back rv">
        <i class="fas fa-arrow-left arr" style="font-size:.62rem"></i>
        {{ __('client_show.back_clients') }}
    </a>

    {{-- ══ HERO ══ --}}
    <header class="cs-hero rv">
        <div class="cs-hero__inner">
            <div style="position:relative">
                <div class="cs-hero__vline"></div>
                <div style="margin-bottom:1.2rem">
                    <span class="cs-eyebrow">
                        <span style="width:7px;height:7px;border-radius:50%;background:var(--gold);animation:csPulse 2.4s ease infinite;display:inline-block;flex-shrink:0;margin-right:-4px"></span>
                        AE-Fagaru &nbsp;·&nbsp; Répertoire clients
                    </span>
                </div>
                <h1 class="cs-hero__title">
                    Profil<br><span class="g-txt">Client</span>
                </h1>
                <p class="cs-hero__sub">Informations complètes du locataire</p>
            </div>
        </div>
        <div class="cs-rule--hv"></div>
    </header>

    {{-- ══ PROFIL CARD ══ --}}
    <div class="cs-panel rv d1" style="margin-bottom:1.4rem">
        <div class="cs-ph">
            <span class="cs-art">Art. I</span>
            <div class="cs-ph-icon"><i class="fas fa-user"></i></div>
            <div>
                <div class="cs-ph-title">Informations personnelles</div>
                <div class="cs-ph-sub">Locataire · Données personnelles</div>
            </div>
        </div>

        <div class="cs-profile">

            {{-- Avatar --}}
            <div class="cs-avatar-wrap">
                @if($client->photo)
                <div class="cs-avatar">
                    <img src="{{ asset('storage/'.$client->photo) }}" alt="{{ $client->nom }}">
                </div>
                @else
                <div class="cs-avatar-init">{{ strtoupper(substr($client->nom, 0, 1)) }}</div>
                @endif
                <div class="cs-avatar-ring"></div>
                <div class="cs-avatar-badge"><i class="fas fa-check" style="font-size:.72rem"></i></div>
            </div>

            {{-- Infos --}}
            <div>
                <div class="cs-name-block">
                    <div class="cs-client-label">Locataire enregistré</div>
                    <div class="cs-client-name">{{ $client->nom }}</div>
                </div>

                <div class="cs-cells">
                    <div class="cs-cell" data-sc="gold">
                        <div class="cs-cell-l"><i class="fas fa-envelope"></i>Email</div>
                        <div class="cs-cell-v mono">{{ $client->email }}</div>
                    </div>

                    <div class="cs-cell" data-sc="grn">
                        <div class="cs-cell-l"><i class="fas fa-phone"></i>Téléphone</div>
                        <div class="cs-cell-v">{{ $client->telephone ?? '—' }}</div>
                    </div>

                    <div class="cs-cell" data-sc="amb">
                        <div class="cs-cell-l"><i class="fas fa-cake-candles"></i>Date de naissance</div>
                        <div class="cs-cell-v">
                            @if($client->date_naissance)
                                {{ \Carbon\Carbon::parse($client->date_naissance)->format('d/m/Y') }}
                                <span style="font-family:var(--fM);font-size:.62rem;letter-spacing:.06em;color:var(--t3);margin-left:6px">
                                    ({{ \Carbon\Carbon::parse($client->date_naissance)->age }} ans)
                                </span>
                            @else —
                            @endif
                        </div>
                    </div>

                    <div class="cs-cell" data-sc="blue">
                        <div class="cs-cell-l"><i class="fas fa-location-dot"></i>Lieu de naissance</div>
                        <div class="cs-cell-v">{{ $client->lieu_naissance ?? '—' }}</div>
                    </div>

                    <div class="cs-cell cs-cell--wide" data-sc="gold">
                        <div class="cs-cell-l"><i class="fas fa-id-card"></i>Pièce d'identité</div>
                        <div class="cs-cell-v mono">{{ $client->piece_identite ?? '—' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
{{--
════════════════════════════════════════════════════════════
ML PREDICTION PANEL — AE-FAGARU
À insérer dans client-show.blade.php, après le panel profil
════════════════════════════════════════════════════════════
--}}

<style>
/* ── ML PREDICTION PANEL ── */
.ml-panel{
    background:rgba(255,255,255,.028);border:1px solid var(--b2);border-radius:2px;
    position:relative;overflow:hidden;backdrop-filter:blur(14px);
    transition:border-color .38s,background .32s,box-shadow .38s;
    margin-bottom:1.4rem;
}
html.dark .ml-panel{box-shadow:0 4px 24px rgba(0,0,0,.45)}
html:not(.dark) .ml-panel{background:#fff;border-color:rgba(0,0,0,.09);box-shadow:0 2px 20px rgba(0,0,0,.06)}
.ml-panel::before{content:'';position:absolute;top:0;left:0;right:0;height:1px;background:linear-gradient(90deg,transparent,var(--purple),transparent);opacity:.6;pointer-events:none}

/* Panel head */
.ml-ph{display:flex;align-items:center;gap:1.4rem;padding:1.45rem 2rem;border-bottom:1px solid var(--b1);background:rgba(139,92,246,.018);transition:background .3s}
html:not(.dark) .ml-ph{background:rgba(248,246,255,.9);border-bottom-color:rgba(0,0,0,.07)}
.ml-phicon{width:42px;height:42px;flex-shrink:0;border-radius:2px;border:1px solid rgba(139,92,246,.3);background:rgba(139,92,246,.08);display:flex;align-items:center;justify-content:center;color:var(--purple);font-size:.92rem;transition:all .42s var(--eS)}
.ml-ph:hover .ml-phicon{background:var(--purple);color:#fff;border-color:var(--purple);transform:rotate(-6deg) scale(1.14);box-shadow:0 8px 24px rgba(139,92,246,.4)}
.ml-phtitle{font-family:var(--fS);font-size:1.08rem;font-weight:600;color:var(--t1)}
.ml-phsub{font-family:var(--fM);font-size:.5rem;letter-spacing:.16em;text-transform:uppercase;color:var(--t3);margin-top:.2rem}

/* ── Prediction body ── */
.ml-body{padding:2rem}

/* Score ring */
.ml-score-wrap{display:flex;align-items:center;gap:2.5rem;margin-bottom:2rem;flex-wrap:wrap}

.ml-ring-wrap{position:relative;width:110px;height:110px;flex-shrink:0}
.ml-ring-svg{width:110px;height:110px;transform:rotate(-90deg)}
.ml-ring-track{fill:none;stroke:var(--b2);stroke-width:8}
.ml-ring-fill{fill:none;stroke-width:8;stroke-linecap:round;transition:stroke-dashoffset 1.2s cubic-bezier(.19,1,.22,1)}
.ml-ring-center{
    position:absolute;inset:0;display:flex;flex-direction:column;
    align-items:center;justify-content:center;
}
.ml-ring-pct{font-family:var(--fD);font-size:1.6rem;letter-spacing:.04em;line-height:1}
.ml-ring-label{font-family:var(--fM);font-size:.46rem;letter-spacing:.18em;text-transform:uppercase;color:var(--t3);margin-top:2px}

/* Prediction amount */
.ml-amount-block{}
.ml-amount-label{font-family:var(--fM);font-size:.54rem;letter-spacing:.2em;text-transform:uppercase;color:var(--t3);margin-bottom:.5rem;display:flex;align-items:center;gap:6px}
.ml-amount-label::before{content:'';width:14px;height:1px;background:var(--purple);opacity:.5}
.ml-amount-val{font-family:var(--fD);font-size:2.8rem;letter-spacing:.04em;line-height:1;color:var(--t1);transition:color .38s}
.ml-amount-cur{font-family:var(--fM);font-size:.62rem;letter-spacing:.1em;color:var(--t3);margin-left:6px}
.ml-interval{font-family:var(--fM);font-size:.62rem;letter-spacing:.06em;color:var(--t3);margin-top:.4rem}
.ml-interval span{color:var(--purple);opacity:.8}

/* Reco banner */
.ml-reco{
    padding:1rem 1.4rem;border-radius:2px;
    border-left:3px solid var(--purple);
    background:rgba(139,92,246,.06);
    font-family:var(--fM);font-size:.7rem;letter-spacing:.06em;
    color:var(--t2);line-height:1.6;margin-bottom:1.4rem;
    transition:color .38s;
}
html:not(.dark) .ml-reco{background:rgba(139,92,246,.05);color:#3a3f52}

/* Stats row */
.ml-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:.75rem;margin-bottom:1.4rem}
@media(max-width:580px){.ml-stats{grid-template-columns:1fr}}
.ml-stat{
    padding:1rem 1.2rem;background:var(--k2);
    border:1px solid var(--b1);border-radius:2px;
    position:relative;overflow:hidden;cursor:default;
    transition:transform .32s var(--eL),border-color .28s;
}
html:not(.dark) .ml-stat{background:rgba(248,246,252,.8);border-color:rgba(0,0,0,.07)}
.ml-stat::after{content:'';position:absolute;bottom:0;left:0;right:0;height:2px;background:linear-gradient(90deg,transparent,var(--sc,var(--purple)),transparent);transform:scaleX(0);transform-origin:left;transition:transform .42s var(--eL)}
.ml-stat:hover{transform:translateY(-3px);border-color:rgba(139,92,246,.25)}
.ml-stat:hover::after{transform:scaleX(1)}
.ml-stat[data-sc="gold"]{--sc:var(--gold)}.ml-stat[data-sc="grn"]{--sc:var(--grn)}.ml-stat[data-sc="blue"]{--sc:var(--blue)}
.ml-stat-l{font-family:var(--fM);font-size:.5rem;letter-spacing:.2em;text-transform:uppercase;color:var(--t3);margin-bottom:.4rem;display:flex;align-items:center;gap:5px}
.ml-stat-l::before{content:'';width:10px;height:1px;background:var(--sc,var(--purple));opacity:.5}
.ml-stat-v{font-family:var(--fD);font-size:1.5rem;letter-spacing:.04em;line-height:1;color:var(--sc,var(--t1))}

/* Features mini */
.ml-features{display:flex;flex-wrap:wrap;gap:.5rem}
.ml-feat-tag{
    display:inline-flex;align-items:center;gap:5px;
    padding:4px 10px;border:1px solid var(--b1);border-radius:999px;
    font-family:var(--fM);font-size:.54rem;letter-spacing:.08em;
    color:var(--t3);background:var(--k2);transition:all .25s;
}
html:not(.dark) .ml-feat-tag{background:rgba(248,246,252,.8);border-color:rgba(0,0,0,.07)}
.ml-feat-tag:hover{border-color:rgba(139,92,246,.3);color:var(--purple);background:rgba(139,92,246,.06)}

/* Predict button */
.ml-btn{
    display:inline-flex;align-items:center;gap:9px;padding:.85rem 1.8rem;
    background:rgba(139,92,246,.12);border:1px solid rgba(139,92,246,.35);border-radius:2px;
    cursor:pointer;font-family:var(--fM);font-size:.66rem;font-weight:600;
    letter-spacing:.16em;text-transform:uppercase;color:var(--purple);
    white-space:nowrap;transition:all .38s var(--eS);
}
.ml-btn:hover{background:var(--purple);color:#fff;border-color:var(--purple);transform:translateY(-2px);box-shadow:0 8px 28px rgba(139,92,246,.35)}

/* Loading state */
.ml-loading{
    display:flex;flex-direction:column;align-items:center;justify-content:center;
    padding:3rem 2rem;gap:1rem;text-align:center;
}
.ml-spinner{
    width:36px;height:36px;border-radius:50%;
    border:2px solid var(--b2);border-top-color:var(--purple);
    animation:mlSpin .7s linear infinite;
}
@keyframes mlSpin{to{transform:rotate(360deg)}}
.ml-loading-txt{font-family:var(--fM);font-size:.62rem;letter-spacing:.1em;color:var(--t3)}

/* Error state */
.ml-error{
    padding:1.2rem 1.6rem;border-left:2px solid var(--red);
    background:var(--rx);border-radius:0 2px 2px 0;
    font-family:var(--fM);font-size:.66rem;letter-spacing:.06em;color:var(--red);
    display:flex;align-items:center;gap:.8rem;
}

/* Model offline */
.ml-offline{
    padding:2rem;text-align:center;
    font-family:var(--fM);font-size:.66rem;letter-spacing:.1em;color:var(--t3);
}

@keyframes mlCountUp{from{opacity:0;transform:scale(1.4);filter:blur(8px)}to{opacity:1;transform:none;filter:none}}
.ml-count{animation:mlCountUp .8s cubic-bezier(.19,1,.22,1) both}
</style>

{{-- ══ ML PREDICTION PANEL ══ --}}
<div class="ml-panel rv d2">
    <div class="ml-ph">
        <span style="font-family:var(--fM);font-size:.5rem;letter-spacing:.25em;text-transform:uppercase;color:var(--purple);white-space:nowrap;display:flex;align-items:center;gap:8px">
            Art. II
            <span style="width:18px;height:1px;background:rgba(139,92,246,.35)"></span>
        </span>
        <div class="ml-phicon"><i class="fas fa-brain"></i></div>
        <div style="flex:1">
            <div class="ml-phtitle">Prédiction IA · Prochain Contrat</div>
            <div class="ml-phsub">RandomForest + XGBoost · R²=0.965</div>
        </div>
        <button class="ml-btn" id="ml-refresh-btn" onclick="mlPredict()" type="button">
            <i class="fas fa-rotate" id="ml-refresh-icon"></i>
            <span id="ml-refresh-label">Actualiser</span>
        </button>
    </div>

    <div id="ml-content">
        {{-- Contenu injecté par JS --}}
        <div class="ml-loading" id="ml-loading">
            <div class="ml-spinner"></div>
            <div class="ml-loading-txt">Calcul de la prédiction…</div>
        </div>
    </div>
</div>

<script>
    
// ── Données client depuis Laravel ──────────────────────────────
const ML_CLIENT = {
    id:          {{ $client->id }},
    nbContrats:  {{ $client->contrats->count() ?? 0 }},
    montantMoyen:{{ round($client->contrats->avg('montant_total') ?? 0, 2) }},
    dureeMoy:    {{ round($client->contrats->avg('jours') ?? 7, 2) }},
    dernierIlYA: {{ optional(optional($client->contrats->sortByDesc('date_fin')->first())->date_fin)?->diffInDays(now()) ?? 999 }},
    mois:        {{ now()->month }},
};

const ML_API = '{{ route("ml.predict") }}';
const CSRF   = '{{ csrf_token() }}';

// ── Couleur selon probabilité ──────────────────────────────────
function mlColor(prob) {
    if (prob >= 0.75) return { color:'var(--grn)',  label:'Très fidèle',   icon:'fa-star' };
    if (prob >= 0.50) return { color:'var(--gold)', label:'Régulier',      icon:'fa-circle-half-stroke' };
    return               { color:'var(--red)',  label:'Occasionnel',   icon:'fa-circle-dot' };
}

// ── Render résultat ────────────────────────────────────────────
function mlRender(data) {
    const prob    = data.probabilite_renouveler;
    const pct     = Math.round(prob * 100);
    const c       = mlColor(prob);
    const montant = Math.round(data.montant_predit).toLocaleString('fr-FR');
    const bas     = Math.round(data.intervalle_bas).toLocaleString('fr-FR');
    const haut    = Math.round(data.intervalle_haut).toLocaleString('fr-FR');

    // Arc SVG
    const r = 46, circ = 2 * Math.PI * r;
    const dash = (pct / 100) * circ;

    // Features utilisées (top 6)
    const feats = data.features_used ?? {};
    const topFeats = Object.entries(feats)
        .sort((a,b) => Math.abs(b[1]) - Math.abs(a[1]))
        .slice(0, 6);

    document.getElementById('ml-content').innerHTML = `
        <div class="ml-body">

            {{-- Score + Montant --}}
            <div class="ml-score-wrap">
                <div class="ml-ring-wrap">
                    <svg class="ml-ring-svg" viewBox="0 0 110 110">
                        <circle class="ml-ring-track" cx="55" cy="55" r="${r}"/>
                        <circle class="ml-ring-fill" cx="55" cy="55" r="${r}"
                            stroke="${c.color}"
                            stroke-dasharray="${circ}"
                            stroke-dashoffset="${circ - dash}"
                            style="stroke-dashoffset:${circ};transition:stroke-dashoffset 1.3s cubic-bezier(.19,1,.22,1) .3s"
                            id="ml-ring-arc"
                        />
                    </svg>
                    <div class="ml-ring-center">
                        <span class="ml-ring-pct ml-count" style="color:${c.color}">${pct}%</span>
                        <span class="ml-ring-label">Renouvel.</span>
                    </div>
                </div>

                <div class="ml-amount-block">
                    <div class="ml-amount-label">Montant prédit</div>
                    <div class="ml-amount-val ml-count">
                        ${montant}<span class="ml-amount-cur">FCFA</span>
                    </div>
                    <div class="ml-interval">
                        Intervalle 90% : <span>${bas}</span> – <span>${haut}</span> FCFA
                    </div>
                    <div style="margin-top:.6rem;display:inline-flex;align-items:center;gap:6px;font-family:var(--fM);font-size:.6rem;letter-spacing:.1em;padding:4px 12px;border-radius:999px;border:1px solid;color:${c.color};background:${c.color}22;border-color:${c.color}55">
                        <i class="fas ${c.icon}" style="font-size:.55rem"></i>
                        ${c.label}
                    </div>
                </div>
            </div>

            {{-- Recommandation --}}
            <div class="ml-reco">
                <i class="fas fa-lightbulb" style="color:var(--purple);margin-right:.5rem"></i>
                ${data.recommandation}
            </div>

            {{-- Stats ──  --}}
            <div class="ml-stats">
                <div class="ml-stat" data-sc="gold">
                    <div class="ml-stat-l">Contrats passés</div>
                    <div class="ml-stat-v ml-count">${ML_CLIENT.nbContrats}</div>
                </div>
                <div class="ml-stat" data-sc="grn">
                    <div class="ml-stat-l">Montant moyen</div>
                    <div class="ml-stat-v ml-count">${Math.round(ML_CLIENT.montantMoyen).toLocaleString('fr-FR')}</div>
                </div>
                <div class="ml-stat" data-sc="blue">
                    <div class="ml-stat-l">Dernier contrat</div>
                    <div class="ml-stat-v ml-count">${ML_CLIENT.dernierIlYA === 999 ? '—' : ML_CLIENT.dernierIlYA + 'j'}</div>
                </div>
            </div>

            {{-- Features ── --}}
            <div style="margin-bottom:.6rem">
                <span style="font-family:var(--fM);font-size:.52rem;letter-spacing:.2em;text-transform:uppercase;color:var(--t3);display:inline-flex;align-items:center;gap:6px">
                    <span style="width:12px;height:1px;background:rgba(139,92,246,.4)"></span>
                    Variables utilisées
                </span>
            </div>
            <div class="ml-features">
                ${topFeats.map(([k,v]) => `
                    <span class="ml-feat-tag">
                        <i class="fas fa-code-branch" style="font-size:.46rem"></i>
                        ${k.replace(/_/g,' ')} · ${v}
                    </span>
                `).join('')}
            </div>
        </div>
    `;

    // Anime l'arc après rendu
    requestAnimationFrame(() => {
        const arc = document.getElementById('ml-ring-arc');
        if (arc) arc.style.strokeDashoffset = circ - dash;
    });
}

// ── Appel API ──────────────────────────────────────────────────
async function mlPredict() {
    const btn   = document.getElementById('ml-refresh-btn');
    const icon  = document.getElementById('ml-refresh-icon');
    const label = document.getElementById('ml-refresh-label');

    btn.disabled = true;
    icon.className = 'fas fa-spinner';
    icon.style.animation = 'mlSpin .7s linear infinite';
    label.textContent = 'Calcul…';

    document.getElementById('ml-content').innerHTML = `
        <div class="ml-loading">
            <div class="ml-spinner"></div>
            <div class="ml-loading-txt">Modèle en cours de calcul…</div>
        </div>
    `;

    try {
        const res = await fetch(ML_API, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': CSRF,
                'Accept': 'application/json',
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                client_id:                    ML_CLIENT.id,
                nombre_contrats:              ML_CLIENT.nbContrats,
                montant_moyen:                ML_CLIENT.montantMoyen,
                duree_moyenne_jours:          ML_CLIENT.dureeMoy,
                dernier_contrat_il_y_a_jours: ML_CLIENT.dernierIlYA,
                mois_cible:                   ML_CLIENT.mois,
                nb_jours_prevu:               7,
                type_contrat_enc:             0,
                voiture_age:                  3,
                voiture_tarif_journalier:     0,
                voiture_km:                   0,
                voiture_carburant_enc:        0,
                voiture_transmission_enc:     0,
            }),
        });

        const data = await res.json();

        if (!res.ok || data.error) {
            throw new Error(data.error ?? 'Erreur API ML');
        }

        mlRender(data);

    } catch(e) {
        document.getElementById('ml-content').innerHTML = `
            <div style="padding:1.5rem 2rem">
                <div class="ml-error">
                    <i class="fas fa-triangle-exclamation"></i>
                    <span>Prédiction indisponible : ${e.message}</span>
                </div>
                <div style="margin-top:.8rem;font-family:var(--fM);font-size:.6rem;letter-spacing:.08em;color:var(--t3)">
                    Vérifiez que l'API Python tourne sur <code style="color:var(--purple)">localhost:8001</code>
                    et que le modèle est entraîné.
                </div>
            </div>
        `;
    } finally {
        btn.disabled = false;
        icon.className = 'fas fa-rotate';
        icon.style.animation = '';
        label.textContent = 'Actualiser';
    }
}

// Lance au chargement
mlPredict();
</script>

    {{-- ══ METADATA ══ --}}
    <div class="cs-meta rv d2" style="margin-bottom:1.4rem">
        <div class="cs-meta-card" data-mc="gold">
            <div class="cs-meta-corner"></div>
            <div class="cs-meta-icon"><i class="fas fa-calendar-plus"></i></div>
            <div class="cs-meta-label">Créé le</div>
            <div class="cs-meta-val">{{ $client->created_at?->format('d/m') }}</div>
            <div class="cs-meta-sub">{{ $client->created_at?->format('Y') }} · {{ $client->created_at?->format('H:i') }}</div>
        </div>

        <div class="cs-meta-card" data-mc="amb">
            <div class="cs-meta-corner"></div>
            <div class="cs-meta-icon"><i class="fas fa-pen-to-square"></i></div>
            <div class="cs-meta-label">Modifié le</div>
            <div class="cs-meta-val">{{ $client->updated_at?->format('d/m') }}</div>
            <div class="cs-meta-sub">{{ $client->updated_at?->format('Y') }} · {{ $client->updated_at?->format('H:i') }}</div>
        </div>

        <div class="cs-meta-card" data-mc="grn">
            <div class="cs-meta-corner"></div>
            <div class="cs-meta-icon"><i class="fas fa-user-tie"></i></div>
            <div class="cs-meta-label">Ajouté par</div>
            <div class="cs-meta-val" style="font-family:var(--fS);font-size:1.4rem;font-weight:700;letter-spacing:-.01em">{{ $user?->name ?? '—' }}</div>
            <div class="cs-meta-sub">{{ $user?->email ?? '' }}</div>
        </div>
    </div>

    {{-- ══ ACTIONS ══ --}}
    <div class="rv d3" style="padding-top:1rem">
        <div class="cs-actions">
            <a href="{{ route('admin.clients.edit', $client) }}" class="cs-btn">
                <i class="fas fa-pen"></i>
                <span>{{ __('client_show.actions.edit') }}</span>
                <i class="fas fa-arrow-right arr"></i>
            </a>
            <a href="{{ route('admin.clients.index') }}" class="cs-btn-o">
                <i class="fas fa-arrow-left" style="font-size:.62rem"></i>
                Retour à la liste
            </a>
            <form action="{{ route('admin.clients.destroy', $client) }}" method="POST"
                  onsubmit="return confirm('{{ __('client_show.actions.confirm_delete') }}')" style="margin:0">
                @csrf @method('DELETE')
                <button type="submit" class="cs-btn-del">
                    <i class="fas fa-trash-alt" style="font-size:.62rem"></i>
                    {{ __('client_show.actions.delete') }}
                </button>
            </form>
        </div>
    </div>

    {{-- Signature --}}
    <div style="text-align:center;margin-top:4.5rem" class="rv d4">
        <div class="cs-rule" style="margin-bottom:1.4rem"></div>
        <p style="font-family:var(--fM);font-size:.52rem;letter-spacing:.25em;text-transform:uppercase;color:var(--t3)">
            AE-Fagaru &nbsp;·&nbsp; Répertoire Clients &nbsp;·&nbsp; Dakar, Sénégal &nbsp;·&nbsp; {{ date('Y') }}
        </p>
    </div>

</div>
</div>

<script>
const csProg = document.getElementById('cs-prog');
window.addEventListener('scroll', () => {
    const h = document.documentElement;
    csProg.style.transform = `scaleX(${h.scrollTop / (h.scrollHeight - h.clientHeight) || 0})`;
}, { passive: true });

document.querySelectorAll('.rv').forEach(el => {
    new IntersectionObserver(([e]) => { if (e.isIntersecting) el.classList.add('on'); }, { threshold: .07 }).observe(el);
});

new MutationObserver(() => {
    const n = document.querySelector('.cs-noise');
    if (n) { n.style.display = 'none'; requestAnimationFrame(() => n.style.display = ''); }
}).observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
</script>
@endsection