@extends('layouts.app')

@section('title', 'Import Historique · ML')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400&family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@endpush

@section('content')
<style>
:root {
    --bg:#050508;--k1:#09090f;--k2:#0f1018;--k3:#141521;
    --t1:#eceae0;--t2:#aaacbe;--t3:#60627a;--t4:#3a3d54;
    --b1:rgba(255,255,255,.042);--b2:rgba(255,255,255,.082);
    --gold:#c9a84c;--gh:#eacc7c;--gd:#9e7c28;
    --gx:rgba(201,168,76,.07);--gxx:rgba(201,168,76,.16);--glow:rgba(201,168,76,.30);
    --amb:#d4870e;--amb2:#f0a030;
    --red:#bf2f3e;--rx:rgba(191,47,62,.12);
    --grn:#2ea876;--gnx:rgba(46,168,118,.11);--grnG:rgba(46,168,118,.28);
    --blue:#2d88d0;--bx:rgba(45,136,208,.10);
    --purple:#8b5cf6;--px:rgba(139,92,246,.10);
    --fD:'Bebas Neue',sans-serif;--fS:'Cormorant Garamond',serif;
    --fB:'DM Sans',sans-serif;--fM:'DM Mono',monospace;
    --eL:cubic-bezier(.19,1,.22,1);--eS:cubic-bezier(.34,1.56,.64,1);
}
html:not(.dark){
    --bg:#f5f4ef;--k1:#fff;--k2:#f0ede6;--k3:#e8e4da;
    --t1:#0a0b15;--t2:#2e3248;--t3:#6a6e8a;--t4:#a0a4bc;
    --b1:rgba(0,0,0,.05);--b2:rgba(0,0,0,.09);
    --gold:#9e7c28;--gh:#c8972a;--gd:#78580e;
    --gx:rgba(158,124,40,.07);--gxx:rgba(158,124,40,.15);--glow:rgba(158,124,40,.22);
    --grn:#20906a;--gnx:rgba(32,144,106,.09);
}
.ih*,.ih *::before,.ih *::after{box-sizing:border-box;margin:0;padding:0}
.ih{background:var(--bg);color:var(--t1);font-family:var(--fB);min-height:100vh;overflow-x:hidden}
@keyframes ihGold{0%{background-position:-300% center}100%{background-position:300% center}}
@keyframes ihPulse{0%,100%{transform:scale(1);opacity:1}50%{transform:scale(2.1);opacity:.26}}
@keyframes ihAur1{0%,100%{transform:translate(0,0) scale(1)}50%{transform:translate(2%,4%) scale(1.06)}}
@keyframes ihAur2{0%,100%{transform:translate(0,0) scale(1)}50%{transform:translate(-4%,-3%) scale(1.09)}}
@keyframes ihGrain{0%,100%{transform:translate(0,0)}20%{transform:translate(-2%,-3%)}40%{transform:translate(3%,-1%)}60%{transform:translate(-1%,4%)}80%{transform:translate(2%,-2%)}}
@keyframes ihShim{0%{left:-60%}40%{left:130%}100%{left:130%}}
@keyframes ihScan{0%{top:-80%}100%{top:180%}}
@keyframes ihSpin{to{transform:rotate(360deg)}}
@keyframes ihCount{from{transform:scale(1.5);filter:blur(8px);opacity:0}to{transform:none;filter:none;opacity:1}}
@keyframes ihBarFill{from{width:0}to{width:var(--w,50%)}}

.ih-noise{position:fixed;inset:0;z-index:9997;pointer-events:none;background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");background-size:200px;animation:ihGrain .42s steps(1) infinite}
html.dark .ih-noise{opacity:.022}html:not(.dark) .ih-noise{opacity:.006}
.ih-aurora{position:fixed;inset:0;z-index:0;pointer-events:none;overflow:hidden}
.ih-orb{position:absolute;border-radius:50%;filter:blur(100px)}
.ih-orb-1{width:64vw;height:64vw;top:-22%;left:-12%;background:radial-gradient(circle,rgba(201,168,76,.07) 0%,transparent 65%);animation:ihAur1 28s ease-in-out infinite}
.ih-orb-2{width:52vw;height:52vw;bottom:-26%;right:-12%;background:radial-gradient(circle,rgba(212,135,14,.055) 0%,transparent 65%);animation:ihAur2 22s ease-in-out infinite}
.ih-orb-3{width:28vw;height:28vw;top:44%;left:60%;background:radial-gradient(circle,rgba(139,92,246,.04) 0%,transparent 65%);animation:ihAur1 34s ease-in-out infinite reverse}
.ih-grid{position:fixed;inset:0;z-index:0;pointer-events:none;background-image:linear-gradient(rgba(201,168,76,.022) 1px,transparent 1px),linear-gradient(90deg,rgba(201,168,76,.022) 1px,transparent 1px);background-size:80px 80px;mask-image:radial-gradient(ellipse 80% 60% at 50% 20%,#000 12%,transparent 100%)}
.ih-prog{position:fixed;top:0;left:0;right:0;height:2px;z-index:9999;background:linear-gradient(90deg,var(--red),var(--gh),var(--gold),var(--amb2));background-size:300% auto;animation:ihGold 4s linear infinite;transform-origin:left;transform:scaleX(0);box-shadow:0 0 12px var(--glow)}
.ih-wrap{max-width:1100px;margin:0 auto;padding:4.5rem 2.5rem 7rem;position:relative;z-index:10}
@media(max-width:900px){.ih-wrap{padding:3.5rem 1.4rem 5rem}}
.rv{opacity:0;transform:translateY(36px);filter:blur(4px);transition:opacity .9s var(--eL),transform .9s var(--eL),filter .78s}
.rv.on{opacity:1;transform:none;filter:none}
.d1{transition-delay:.06s}.d2{transition-delay:.13s}.d3{transition-delay:.20s}.d4{transition-delay:.27s}
.g-txt{background:linear-gradient(90deg,var(--amb) 0%,var(--gh) 40%,#f5e49a 55%,var(--gh) 70%,var(--amb) 100%);background-size:260% auto;-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;animation:ihGold 5s linear infinite}
.ih-rule{height:1px;background:linear-gradient(to right,transparent,rgba(201,168,76,.45),transparent)}
.ih-rule--hv{height:1px;background:linear-gradient(to right,transparent,rgba(201,168,76,.65) 30%,rgba(201,168,76,.65) 70%,transparent)}
.ih-panel{background:rgba(255,255,255,.028);border:1px solid var(--b2);border-radius:2px;position:relative;overflow:visible;backdrop-filter:blur(14px);transition:border-color .38s,background .32s,box-shadow .38s}
html.dark .ih-panel{box-shadow:0 4px 24px rgba(0,0,0,.45)}
html:not(.dark) .ih-panel{background:#fff;border-color:rgba(0,0,0,.09);box-shadow:0 2px 20px rgba(0,0,0,.06);backdrop-filter:none}
.ih-panel::before{content:'';position:absolute;top:0;left:0;right:0;height:1px;background:linear-gradient(90deg,transparent,var(--gold),transparent);opacity:.6;pointer-events:none;clip-path:inset(0)}
.ih-ph{display:flex;align-items:center;gap:1.4rem;padding:1.45rem 2rem;border-bottom:1px solid var(--b1);background:rgba(201,168,76,.018);transition:background .3s;flex-wrap:wrap}
html:not(.dark) .ih-ph{background:rgba(249,248,244,.9);border-bottom-color:rgba(0,0,0,.07)}
.ih-art{font-family:var(--fM);font-size:.5rem;letter-spacing:.25em;text-transform:uppercase;color:var(--gold);white-space:nowrap;display:flex;align-items:center;gap:8px}
.ih-art::after{content:'';width:18px;height:1px;background:rgba(201,168,76,.35)}
.ih-phicon{width:42px;height:42px;flex-shrink:0;border-radius:2px;border:1px solid rgba(201,168,76,.22);background:var(--gx);display:flex;align-items:center;justify-content:center;color:var(--gold);font-size:.88rem;transition:all .42s var(--eS)}
html:not(.dark) .ih-phicon{border-color:rgba(158,124,40,.3);background:rgba(158,124,40,.07)}
.ih-ph:hover .ih-phicon{background:var(--gold);color:#030308;border-color:var(--gold);transform:rotate(-6deg) scale(1.14);box-shadow:0 8px 24px var(--glow)}
.ih-phtitle{font-family:var(--fS);font-size:1.08rem;font-weight:600;color:var(--t1)}
.ih-phsub{font-family:var(--fM);font-size:.5rem;letter-spacing:.16em;text-transform:uppercase;color:var(--t3);margin-top:.2rem}
/* Stats */
.ih-stats-4{display:grid;grid-template-columns:repeat(4,1fr);gap:.9rem;padding:1.5rem 2rem}
@media(max-width:640px){.ih-stats-4{grid-template-columns:1fr 1fr}}
.ih-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:.9rem;padding:1.5rem 2rem}
@media(max-width:480px){.ih-stats{grid-template-columns:1fr}}
.ih-stat{padding:1.4rem 1.5rem;background:var(--k1);border:1px solid var(--b2);border-radius:2px;position:relative;overflow:hidden;cursor:default;transition:transform .35s var(--eL),border-color .3s}
html:not(.dark) .ih-stat{background:#fff;border-color:rgba(0,0,0,.09)}
.ih-stat::after{content:'';position:absolute;bottom:0;left:0;right:0;height:2px;background:linear-gradient(90deg,transparent,var(--sc,var(--gold)),transparent);transform:scaleX(0);transform-origin:left;transition:transform .45s var(--eL)}
.ih-stat:hover{transform:translateY(-4px)} .ih-stat:hover::after{transform:scaleX(1)}
.ih-stat[data-sc="grn"]{--sc:var(--grn)}.ih-stat[data-sc="amb"]{--sc:var(--amb)}.ih-stat[data-sc="red"]{--sc:var(--red)}.ih-stat[data-sc="blue"]{--sc:var(--blue)}.ih-stat[data-sc="purple"]{--sc:var(--purple)}
.ih-stat-label{font-family:var(--fM);font-size:.5rem;letter-spacing:.2em;text-transform:uppercase;color:var(--t3);margin-bottom:.5rem;display:flex;align-items:center;gap:6px}
.ih-stat-label::before{content:'';width:12px;height:1px;background:var(--sc,var(--gold));opacity:.5}
.ih-stat-val{font-family:var(--fD);font-size:2.2rem;letter-spacing:.04em;line-height:1;color:var(--sc,var(--t1));animation:ihCount .65s var(--eL) both}
.ih-stat-sub{font-family:var(--fM);font-size:.52rem;letter-spacing:.08em;color:var(--t3);margin-top:.2rem}
/* Metric bars */
.ih-metric{margin:.65rem 0}
.ih-metric-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:.3rem}
.ih-metric-name{font-family:var(--fM);font-size:.54rem;letter-spacing:.14em;text-transform:uppercase;color:var(--t3)}
.ih-metric-val{font-family:var(--fD);font-size:1rem;letter-spacing:.04em;color:var(--t1)}
.ih-bar-track{height:3px;background:var(--b1);border-radius:2px;overflow:hidden}
.ih-bar-fill{height:100%;border-radius:2px;animation:ihBarFill .9s var(--eL) .4s both}
.ih-bar-fill.grn{background:linear-gradient(90deg,var(--grn),#4ade80)}
.ih-bar-fill.gold{background:linear-gradient(90deg,var(--gold),var(--gh))}
/* Pills */
.ih-pill{display:inline-flex;align-items:center;gap:6px;padding:4px 12px;border-radius:999px;font-family:var(--fM);font-size:.58rem;letter-spacing:.1em;text-transform:uppercase;border:1px solid;white-space:nowrap}
.ih-pill.online{color:var(--grn);background:var(--gnx);border-color:rgba(46,168,118,.32)}
.ih-pill.offline{color:var(--red);background:var(--rx);border-color:rgba(191,47,62,.3)}
.ih-pill.pending{color:var(--blue);background:var(--bx);border-color:rgba(45,136,208,.3)}
.ih-pill-dot{width:5px;height:5px;border-radius:50%;background:currentColor;animation:ihPulse 2.2s ease infinite}
/* Dropzone */
.ih-dropzone{padding:3rem 2rem;border:2px dashed rgba(201,168,76,.3);border-radius:2px;text-align:center;cursor:pointer;position:relative;overflow:hidden;background:var(--gx);transition:border-color .35s,background .3s,transform .28s var(--eL);margin:2rem}
html:not(.dark) .ih-dropzone{background:rgba(158,124,40,.05);border-color:rgba(158,124,40,.25)}
.ih-dropzone:hover,.ih-dropzone.drag-over{border-color:var(--gold);background:rgba(201,168,76,.1);transform:translateY(-3px)}
.ih-dropzone::before{content:'';position:absolute;top:0;left:-60%;width:40%;height:100%;background:linear-gradient(90deg,transparent,rgba(201,168,76,.06),transparent);transform:skewX(-20deg);animation:ihShim 5s ease-in-out infinite}
.ih-dropzone input[type="file"]{position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%}
.ih-drop-icon{width:64px;height:64px;margin:0 auto 1.2rem;border-radius:2px;border:1px solid var(--gxx);background:rgba(201,168,76,.08);display:flex;align-items:center;justify-content:center;color:var(--gold);font-size:1.6rem;transition:all .38s var(--eS)}
.ih-dropzone:hover .ih-drop-icon{background:var(--gold);color:#030308;transform:rotate(-5deg) scale(1.1);box-shadow:0 8px 24px var(--glow)}
.ih-drop-label{font-family:var(--fS);font-size:1.2rem;font-weight:600;color:var(--t1);margin-bottom:.4rem}
.ih-drop-hint{font-family:var(--fM);font-size:.62rem;letter-spacing:.1em;color:var(--t3)}
/* Schema */
.ih-schema{display:grid;grid-template-columns:repeat(3,1fr);gap:.7rem;padding:1.5rem 2rem}
@media(max-width:720px){.ih-schema{grid-template-columns:1fr 1fr}}
.ih-col-tag{display:flex;align-items:center;gap:.65rem;padding:.65rem 1rem;background:var(--k2);border:1px solid var(--b1);border-radius:2px;font-family:var(--fM);font-size:.6rem;letter-spacing:.08em;color:var(--t2);transition:border-color .25s,background .25s}
html:not(.dark) .ih-col-tag{background:rgba(248,246,240,.8);border-color:rgba(0,0,0,.07);color:#3a3f52}
.ih-col-tag:hover{border-color:var(--gxx);background:var(--gx)}
.ih-col-tag i{font-size:.58rem;color:var(--gold);flex-shrink:0}
.ih-col-tag.req .ih-req-dot{width:5px;height:5px;border-radius:50%;background:var(--red);flex-shrink:0;animation:ihPulse 2.2s ease infinite}
/* Pipeline */
.ih-pipeline{display:grid;grid-template-columns:repeat(4,1fr);gap:0;padding:2rem;position:relative}
@media(max-width:640px){.ih-pipeline{grid-template-columns:1fr 1fr}}
.ih-pipeline::before{content:'';position:absolute;top:50%;left:12%;right:12%;height:1px;background:linear-gradient(90deg,var(--gold),var(--purple));opacity:.25;pointer-events:none}
@media(max-width:640px){.ih-pipeline::before{display:none}}
.ih-step{display:flex;flex-direction:column;align-items:center;text-align:center;gap:.7rem;padding:1rem .5rem;position:relative;z-index:1}
.ih-step-num{width:44px;height:44px;border-radius:50%;border:1px solid var(--b2);background:var(--k1);display:flex;align-items:center;justify-content:center;font-family:var(--fM);font-size:.62rem;letter-spacing:.08em;color:var(--gold);transition:all .38s var(--eS);position:relative}
html:not(.dark) .ih-step-num{background:#fff;border-color:rgba(0,0,0,.1)}
.ih-step:hover .ih-step-num{background:var(--gold);color:#030308;border-color:var(--gold);transform:scale(1.15);box-shadow:0 6px 20px var(--glow)}
.ih-step-icon{position:absolute;font-size:.8rem}
.ih-step-label{font-family:var(--fM);font-size:.56rem;letter-spacing:.12em;text-transform:uppercase;color:var(--t3)}
.ih-step-val{font-family:var(--fS);font-size:.88rem;font-weight:600;color:var(--t1)}
/* Buttons */
.ih-btn{display:inline-flex;align-items:center;gap:10px;padding:1rem 2.4rem;background:linear-gradient(135deg,var(--gold) 0%,#8b6914 60%,var(--gold) 100%);background-size:200% auto;color:#030308;border:none;border-radius:2px;cursor:pointer;font-family:var(--fM);font-size:.7rem;font-weight:600;letter-spacing:.18em;text-transform:uppercase;position:relative;overflow:hidden;text-decoration:none;transition:background-position .5s,transform .35s var(--eL),box-shadow .35s;box-shadow:0 8px 28px var(--glow);white-space:nowrap}
.ih-btn::before{content:'';position:absolute;top:0;left:-60%;width:40%;height:100%;background:linear-gradient(90deg,transparent,rgba(255,255,255,.26),transparent);transform:skewX(-20deg);animation:ihShim 3.5s ease-in-out infinite}
.ih-btn>*{position:relative;z-index:1}
.ih-btn:hover{background-position:right center;transform:translateY(-2px);box-shadow:0 14px 44px var(--glow)}
.ih-btn-o{display:inline-flex;align-items:center;gap:8px;padding:.9rem 1.8rem;font-family:var(--fM);font-size:.68rem;letter-spacing:.16em;text-transform:uppercase;color:var(--t2);border:1px solid var(--b2);border-radius:2px;background:transparent;cursor:pointer;text-decoration:none;transition:color .28s,border-color .28s,background .28s}
.ih-btn-o:hover{color:var(--gold);border-color:var(--gxx);background:var(--gx)}
/* Alerts */
.ih-alert{padding:1rem 1.4rem;border-radius:2px;display:flex;align-items:flex-start;gap:.9rem;margin-bottom:1rem;font-family:var(--fM);font-size:.68rem;letter-spacing:.07em}
.ih-alert.ok{border:1px solid rgba(46,168,118,.3);background:var(--gnx);color:var(--grn)}
.ih-alert.err{border:1px solid rgba(191,47,62,.3);background:var(--rx);color:var(--red)}
/* Console log */
.ih-console{background:var(--k1);border:1px solid var(--b2);border-radius:2px;padding:1rem 1.4rem;font-family:var(--fM);font-size:.64rem;letter-spacing:.04em;color:var(--t3);line-height:1.85;max-height:180px;overflow-y:auto;margin-top:.6rem}
.ih-console::-webkit-scrollbar{width:3px}
.ih-console::-webkit-scrollbar-thumb{background:var(--gold);border-radius:2px}
.ih-log-ok{color:var(--grn)} .ih-log-err{color:var(--red)} .ih-log-info{color:var(--gold)}
</style>

<div class="ih-noise" aria-hidden="true"></div>
<div class="ih-prog" id="ih-prog"></div>
<div class="ih">
<div class="ih-aurora" aria-hidden="true">
    <div class="ih-orb ih-orb-1"></div><div class="ih-orb ih-orb-2"></div><div class="ih-orb ih-orb-3"></div>
</div>
<div class="ih-grid" aria-hidden="true"></div>
<div class="ih-wrap">


{{-- ══ HERO ══ --}}
<header style="margin-bottom:3.5rem" class="rv">
    <div style="margin-bottom:1.3rem">
        <span style="font-family:var(--fM);font-size:.58rem;letter-spacing:.32em;text-transform:uppercase;color:var(--gold);display:inline-flex;align-items:center;gap:12px">
            <span style="width:28px;height:1px;background:var(--gold);display:inline-block;opacity:.7"></span>
            <span style="width:7px;height:7px;border-radius:50%;background:var(--gold);animation:ihPulse 2.4s ease infinite;display:inline-block"></span>
            AE-Fagaru &nbsp;·&nbsp; Intelligence Artificielle
        </span>
    </div>
    <h1 style="font-family:var(--fD);font-size:clamp(3rem,7vw,7rem);letter-spacing:.04em;line-height:.88;color:var(--t1)">
        Import &amp;<br><span class="g-txt">Prédiction ML</span>
    </h1>
    <p style="font-size:.94rem;color:var(--t3);margin-top:.85rem;font-weight:300;font-style:italic;line-height:1.9;max-width:500px">
        Importez l'historique Excel + contrats existants, entraînez le modèle, lancez les prédictions.
    </p>
    <div style="margin-top:2.5rem" class="ih-rule--hv"></div>
</header>

@if(session('success'))
<div class="ih-alert ok rv d1"><i class="fas fa-circle-check"></i><span>{{ session('success') }}</span></div>
@endif
@if(session('error'))
<div class="ih-alert err rv d1"><i class="fas fa-triangle-exclamation"></i><span>{{ session('error') }}</span></div>
@endif

{{-- ══ STATUT API ML ══ --}}
<div class="ih-panel rv d1" style="margin-bottom:1.4rem">
    <div class="ih-ph">
        <span class="ih-art">API ML</span>
        <div class="ih-phicon"><i class="fas fa-server"></i></div>
        <div style="flex:1">
            <div class="ih-phtitle">Statut API Python · Modèle</div>
            <div class="ih-phsub">{{ env('ML_API_URL','http://localhost:8001') }} · RandomForest + XGBoost</div>
        </div>
        <span id="ih-api-pill" class="ih-pill pending">
            <span class="ih-pill-dot"></span>
            <span id="ih-api-label">Vérification…</span>
        </span>
    </div>
    <div class="ih-stats-4">
        <div class="ih-stat" data-sc="gold">
            <div class="ih-stat-label">MAE</div>
            <div class="ih-stat-val" id="s-mae">—</div>
            <div class="ih-stat-sub">FCFA d'erreur</div>
        </div>
        <div class="ih-stat" data-sc="grn">
            <div class="ih-stat-label">R²</div>
            <div class="ih-stat-val" id="s-r2">—</div>
            <div class="ih-stat-sub">Score précision</div>
        </div>
        <div class="ih-stat" data-sc="blue">
            <div class="ih-stat-label">Échantillons</div>
            <div class="ih-stat-val" id="s-samples">—</div>
            <div class="ih-stat-sub">Contrats entraînés</div>
        </div>
        <div class="ih-stat" data-sc="purple">
            <div class="ih-stat-label">Entraîné le</div>
            <div class="ih-stat-val" id="s-date" style="font-size:1.1rem;font-family:var(--fM);letter-spacing:.04em">—</div>
            <div class="ih-stat-sub">Dernière MAJ</div>
        </div>
    </div>
    <div id="s-bars-wrap" style="display:none;padding:0 2rem 1.5rem">
        <div class="ih-metric">
            <div class="ih-metric-head"><span class="ih-metric-name">Précision R²</span><span class="ih-metric-val" id="bar-r2-txt">—</span></div>
            <div class="ih-bar-track"><div class="ih-bar-fill grn" id="bar-r2" style="--w:0%;width:0%"></div></div>
        </div>
        <div class="ih-metric">
            <div class="ih-metric-head"><span class="ih-metric-name">Confiance estimée</span><span class="ih-metric-val" id="bar-conf-txt">—</span></div>
            <div class="ih-bar-track"><div class="ih-bar-fill gold" id="bar-conf" style="--w:0%;width:0%"></div></div>
        </div>
    </div>
</div>

{{-- ══ PIPELINE + BOUTON PRINCIPAL ══ --}}
<div class="ih-panel rv d1" style="margin-bottom:1.4rem">
    <div class="ih-ph">
        <span class="ih-art">Pipeline</span>
        <div class="ih-phicon"><i class="fas fa-route"></i></div>
        <div>
            <div class="ih-phtitle">Flux ML complet</div>
            <div class="ih-phsub">Tous contrats (historiques + normaux) → Features → Train → Predict</div>
        </div>
    </div>
    <div class="ih-pipeline">
        <div class="ih-step">
            <div class="ih-step-num"><i class="fas fa-file-excel ih-step-icon" style="color:var(--grn)"></i></div>
            <div class="ih-step-label">1. Import Excel</div>
            <div class="ih-step-val">Historique</div>
        </div>
        <div class="ih-step">
            <div class="ih-step-num"><i class="fas fa-database ih-step-icon" style="color:var(--gold)"></i></div>
            <div class="ih-step-label">2. BDD complète</div>
            <div class="ih-step-val">Hist. + normaux</div>
        </div>
        <div class="ih-step">
            <div class="ih-step-num"><i class="fas fa-gear ih-step-icon" style="color:var(--blue)"></i></div>
            <div class="ih-step-label">3. Features CSV</div>
            <div class="ih-step-val">17 variables ML</div>
        </div>
        <div class="ih-step">
            <div class="ih-step-num"><i class="fas fa-brain ih-step-icon" style="color:var(--purple)"></i></div>
            <div class="ih-step-label">4. Entraînement</div>
            <div class="ih-step-val">RF + XGBoost</div>
        </div>
    </div>

    {{-- BOUTON PRINCIPAL ── --}}
    <div style="padding:1.2rem 2rem;border-top:1px solid var(--b1);display:flex;align-items:center;gap:1.2rem;flex-wrap:wrap">
        <button id="btn-et" class="ih-btn" type="button" onclick="exportAndTrain()">
            <i class="fas fa-brain" id="btn-et-icon"></i>
            <span id="btn-et-label">Exporter tous les contrats + Entraîner ML</span>
        </button>
        <span id="btn-et-status" style="font-family:var(--fM);font-size:.62rem;letter-spacing:.08em;color:var(--t3)">
            Exporte historiques + contrats normaux → copie vers Python → entraîne le modèle
        </span>
    </div>

    {{-- Console ── --}}
    <div id="console-wrap" style="display:none;padding:0 2rem 1.5rem">
        <div class="ih-console" id="ih-console"></div>
    </div>
</div>

@if(auth()->user()?->isSuperAdmin() && !empty($analysisStats))
<div class="ih-panel rv d2" style="margin-bottom:1.4rem">
    <div class="ih-ph">
        <span class="ih-art">Lab Data</span>
        <div class="ih-phicon"><i class="fas fa-file-export"></i></div>
        <div style="flex:1">
            <div class="ih-phtitle">Exports analytiques Super Admin</div>
            <div class="ih-phsub">Workbook Excel + CSV propres pour R, Excel, Power BI et analyses de prévision</div>
        </div>
        <span class="ih-pill online">
            <span class="ih-pill-dot"></span>
            <span>Dataset prêt</span>
        </span>
    </div>

    <div class="ih-stats-4">
        <div class="ih-stat" data-sc="gold">
            <div class="ih-stat-label">Contrats</div>
            <div class="ih-stat-val">{{ number_format($analysisStats['contrats_total'] ?? 0, 0, ',', ' ') }}</div>
            <div class="ih-stat-sub">Historique global exportable</div>
        </div>
        <div class="ih-stat" data-sc="blue">
            <div class="ih-stat-label">Historiques</div>
            <div class="ih-stat-val">{{ number_format($analysisStats['contrats_historiques'] ?? 0, 0, ',', ' ') }}</div>
            <div class="ih-stat-sub">Imports Excel consolidés</div>
        </div>
        <div class="ih-stat" data-sc="purple">
            <div class="ih-stat-label">Devis</div>
            <div class="ih-stat-val">{{ number_format($analysisStats['devis_total'] ?? 0, 0, ',', ' ') }}</div>
            <div class="ih-stat-sub">Pipeline commercial inclus</div>
        </div>
        <div class="ih-stat" data-sc="grn">
            <div class="ih-stat-label">Volume contrats</div>
            <div class="ih-stat-val" style="font-size:1.4rem">{{ number_format($analysisStats['volume_contrats'] ?? 0, 0, ',', ' ') }}</div>
            <div class="ih-stat-sub">FCFA cumulés</div>
        </div>
    </div>

    <div style="padding:0 2rem 1.5rem">
        <p style="font-family:var(--fM);font-size:.54rem;letter-spacing:.18em;text-transform:uppercase;color:var(--t3);margin-bottom:.9rem;display:flex;align-items:center;gap:6px">
            <span style="width:14px;height:1px;background:rgba(201,168,76,.4);display:inline-block"></span>
            Variables prêtes pour l'analyse
        </p>
        <div class="ih-schema" style="padding:0 0 1.5rem">
            @php
                $analysisCols = [
                    ['data_source', 'database', false, 'Source'],
                    ['start_month', 'calendar-days', false, 'Mois'],
                    ['start_quarter', 'chart-pie', false, 'Trimestre'],
                    ['taux_encaissement_pct', 'percent', false, 'Encaissement'],
                    ['converted_to_contract', 'shuffle', false, 'Conversion'],
                    ['vehicle_is_historique', 'car-side', false, 'Parc'],
                ];
            @endphp
            @foreach($analysisCols as [$name, $icon, $req, $desc])
            <div class="ih-col-tag" title="{{ $desc }}">
                <i class="fas fa-{{ $icon }}"></i><span>{{ $name }}</span>
            </div>
            @endforeach
        </div>

        <div style="display:flex;flex-wrap:wrap;gap:.85rem;align-items:center">
            <a href="{{ route('import.historique.dataset.workbook') }}" class="ih-btn">
                <i class="fas fa-file-excel"></i><span>Workbook Excel</span>
            </a>
            <a href="{{ route('import.historique.dataset.contrats') }}" class="ih-btn-o">
                <i class="fas fa-file-csv"></i><span>CSV contrats</span>
            </a>
            <a href="{{ route('import.historique.dataset.devis') }}" class="ih-btn-o">
                <i class="fas fa-file-csv"></i><span>CSV devis</span>
            </a>
        </div>

        <p style="margin-top:1rem;font-size:.76rem;color:var(--t3);line-height:1.8;max-width:820px">
            Le workbook <strong>.xlsx</strong> regroupe les feuilles <strong>Contrats</strong> et <strong>Devis</strong> pour Excel. Les fichiers <strong>.csv</strong> sont adaptés aux workflows R, Python et BI avec des colonnes stables en <em>snake_case</em>, des dates ISO et des variables temporelles déjà préparées.
        </p>
    </div>
</div>
@endif

{{-- ══ IMPORT EXCEL ══ --}}
<div class="ih-panel rv d2" style="margin-bottom:1.4rem">
    <div class="ih-ph">
        <span class="ih-art">Art. I</span>
        <div class="ih-phicon"><i class="fas fa-file-import"></i></div>
        <div style="flex:1">
            <div class="ih-phtitle">Importer l'historique Excel</div>
            <div class="ih-phsub">Contrats · Clients · Véhicules — après import, re-lancer "Entraîner ML"</div>
        </div>
        <a href="{{ route('import.historique.template') }}" class="ih-btn-o" style="flex-shrink:0;font-size:.6rem;padding:.7rem 1.2rem">
            <i class="fas fa-download" style="font-size:.58rem"></i> Template
        </a>
    </div>

    <form method="POST" action="{{ route('import.historique.store') }}" enctype="multipart/form-data" id="ih-form" style="padding:0 0 2rem">
        @csrf
        <div class="ih-dropzone" id="ih-dropzone">
            <input type="file" name="fichier" accept=".xlsx,.xls,.csv" id="ih-file-input">
            <div class="ih-drop-icon"><i class="fas fa-file-excel"></i></div>
            <div class="ih-drop-label" id="ih-drop-label">Glissez votre fichier Excel ici</div>
            <div class="ih-drop-hint">ou cliquez pour parcourir · .xlsx · .xls · .csv · max 10 Mo</div>
        </div>

        @error('fichier')
        <div class="ih-alert err" style="margin:0 2rem"><i class="fas fa-triangle-exclamation"></i><span>{{ $message }}</span></div>
        @enderror

        <div style="padding:0 2rem;margin-bottom:1.5rem">
            <p style="font-family:var(--fM);font-size:.54rem;letter-spacing:.18em;text-transform:uppercase;color:var(--t3);margin-bottom:.9rem;display:flex;align-items:center;gap:6px">
                <span style="width:14px;height:1px;background:rgba(201,168,76,.4);display:inline-block"></span>
                Colonnes attendues
                <span style="width:5px;height:5px;border-radius:50%;background:var(--red);animation:ihPulse 2.2s ease infinite;display:inline-block;margin-left:4px"></span> = requis
            </p>
            <div class="ih-schema" style="padding:0">
                @php $cols=[['client_nom','user-pen',true,'Nom'],['client_email','envelope',true,'Email'],['client_telephone','phone',false,'Tél'],['client_piece_id','id-card',false,'Identité'],['voiture_marque','car-side',true,'Marque'],['voiture_modele','car',false,'Modèle'],['voiture_immat','hashtag',false,'Immat'],['date_debut','calendar-plus',true,'Début'],['date_fin','calendar-minus',true,'Fin'],['tarif_journalier','coins',false,'Tarif'],['montant_total','money-bill',false,'Montant'],['type_contrat','file-contract',false,'Type'],['statut','circle-dot',false,'Statut'],['reference','barcode',false,'Référence'],['voiture_annee','calendar',false,'Année']]; @endphp
                @foreach($cols as [$name,$icon,$req,$desc])
                <div class="ih-col-tag {{ $req?'req':'' }}" title="{{ $desc }}">
                    <i class="fas fa-{{ $icon }}"></i><span>{{ $name }}</span>
                    @if($req)<span class="ih-req-dot"></span>@endif
                </div>
                @endforeach
            </div>
        </div>
        <div style="display:flex;align-items:center;gap:.75rem;padding:0 2rem">
            <button type="submit" class="ih-btn" id="ih-submit">
                <i class="fas fa-file-import"></i><span>Lancer l'import</span>
            </button>
            <span style="font-family:var(--fM);font-size:.6rem;letter-spacing:.1em;color:var(--t3)">
                Upsert — données existantes mises à jour
            </span>
        </div>
    </form>
</div>

{{-- ══ RÉSULTAT IMPORT ══ --}}
@if(isset($stats) && $stats)
<div class="ih-panel rv d3" style="margin-bottom:1.4rem">
    <div class="ih-ph">
        <span class="ih-art">Résultat</span>
        <div class="ih-phicon" style="color:var(--grn);border-color:rgba(46,168,118,.3);background:var(--gnx)"><i class="fas fa-check"></i></div>
        <div><div class="ih-phtitle">Import terminé</div><div class="ih-phsub">Relancez "Exporter + Entraîner ML" pour inclure ces données</div></div>
    </div>
    <div class="ih-stats">
        <div class="ih-stat" data-sc="grn"><div class="ih-stat-label">Créés</div><div class="ih-stat-val">{{ $stats['created'] }}</div></div>
        <div class="ih-stat" data-sc="amb"><div class="ih-stat-label">Mis à jour</div><div class="ih-stat-val">{{ $stats['updated'] }}</div></div>
        <div class="ih-stat" data-sc="red"><div class="ih-stat-label">Ignorés</div><div class="ih-stat-val">{{ $stats['skipped'] }}</div></div>
    </div>
    @if(!empty($stats['errors']))
    <div style="padding:0 2rem 1.5rem">
        <p style="font-family:var(--fM);font-size:.54rem;letter-spacing:.16em;text-transform:uppercase;color:var(--red);margin-bottom:.7rem">Lignes en erreur</p>
        @foreach(array_slice($stats['errors'],0,5) as $err)
        <div style="font-family:var(--fM);font-size:.64rem;color:var(--red);padding:.4rem .8rem;border-left:2px solid var(--red);margin-bottom:.4rem;background:var(--rx)">
            Ligne {{ $err['line'] }} : {{ $err['message'] }}
        </div>
        @endforeach
        @if(count($stats['errors'])>5)<p style="font-family:var(--fM);font-size:.6rem;color:var(--t3);margin-top:.4rem">… et {{ count($stats['errors'])-5 }} autres.</p>@endif
    </div>
    @endif
</div>
@endif

{{-- Signature --}}
<div style="text-align:center;margin-top:4rem" class="rv d4">
    <div class="ih-rule" style="margin-bottom:1.4rem"></div>
    <p style="font-family:var(--fM);font-size:.52rem;letter-spacing:.25em;text-transform:uppercase;color:var(--t3)">
        AE-Fagaru &nbsp;·&nbsp; Intelligence Artificielle &nbsp;·&nbsp; Dakar, Sénégal &nbsp;·&nbsp; {{ date('Y') }}
    </p>
</div>

</div></div>

<script>
const ihProg = document.getElementById('ih-prog');
window.addEventListener('scroll',()=>{const h=document.documentElement;ihProg.style.transform=`scaleX(${h.scrollTop/(h.scrollHeight-h.clientHeight)||0})`;},{passive:true});
document.querySelectorAll('.rv').forEach(el=>new IntersectionObserver(([e])=>{if(e.isIntersecting)el.classList.add('on');},{threshold:.07}).observe(el));

// Dropzone
const fi=document.getElementById('ih-file-input'),dl=document.getElementById('ih-drop-label'),dz=document.getElementById('ih-dropzone');
fi?.addEventListener('change',e=>{if(e.target.files[0])dl.textContent='📄 '+e.target.files[0].name;});
dz?.addEventListener('dragover',e=>{e.preventDefault();dz.classList.add('drag-over');});
dz?.addEventListener('dragleave',()=>dz.classList.remove('drag-over'));
dz?.addEventListener('drop',()=>dz.classList.remove('drag-over'));
document.getElementById('ih-form')?.addEventListener('submit',()=>{const b=document.getElementById('ih-submit');b.innerHTML='<i class="fas fa-spinner" style="animation:ihSpin .7s linear infinite"></i><span>Import en cours…</span>';b.disabled=true;});

// Console
function ihLog(msg, type='info') {
    const wrap=document.getElementById('console-wrap'),con=document.getElementById('ih-console');
    wrap.style.display='block';
    const line=document.createElement('span');
    line.className='ih-log-'+type;
    line.textContent=`[${new Date().toLocaleTimeString('fr-FR')}] ${msg}`;
    con.appendChild(line);con.appendChild(document.createElement('br'));
    con.scrollTop=con.scrollHeight;
}

// Statut API
async function checkApiStatus() {
    const pill=document.getElementById('ih-api-pill'),lbl=document.getElementById('ih-api-label');
    try {
        const r=await fetch('{{ env("ML_API_URL","http://localhost:8001") }}/',{signal:AbortSignal.timeout(4000)});
        const d=await r.json();
        if(d.model_ready) {
            pill.className='ih-pill online';lbl.textContent='Modèle prêt';
            // Infos détaillées
            const ir=await fetch('{{ env("ML_API_URL","http://localhost:8001") }}/model/info');
            const id=await ir.json();
            if(id.status==='ready') {
                document.getElementById('s-mae').textContent=id.mae?Math.round(id.mae).toLocaleString('fr-FR'):'—';
                document.getElementById('s-r2').textContent=(id.r2??0).toFixed(3);
                document.getElementById('s-samples').textContent=(id.nb_samples??0).toLocaleString('fr-FR');
                document.getElementById('s-date').textContent=id.trained_at?new Date(id.trained_at).toLocaleDateString('fr-FR'):'—';
                const r2p=Math.min(100,Math.max(0,(id.r2??0)*100));
                document.getElementById('s-bars-wrap').style.display='block';
                document.getElementById('bar-r2').style.cssText=`--w:${r2p}%;width:${r2p}%`;
                document.getElementById('bar-r2-txt').textContent=(id.r2??0).toFixed(3);
                const cp=r2p*.9;
                document.getElementById('bar-conf').style.cssText=`--w:${cp}%;width:${cp}%`;
                document.getElementById('bar-conf-txt').textContent=Math.round(cp)+'%';
            }
        } else {
            pill.className='ih-pill pending';lbl.textContent='En ligne — modèle non entraîné';
        }
    } catch(e) {
        pill.className='ih-pill offline';lbl.textContent='API hors ligne';
    }
}

// Export + Train principal
async function exportAndTrain() {
    const btn=document.getElementById('btn-et'),icon=document.getElementById('btn-et-icon');
    const label=document.getElementById('btn-et-label'),status=document.getElementById('btn-et-status');
    btn.disabled=true;icon.className='fas fa-spinner';icon.style.animation='ihSpin .7s linear infinite';
    label.textContent='Export en cours…';status.style.color='var(--t3)';

    ihLog('Démarrage du pipeline ML complet…','info');

    try {
        // ── 1. Export + sync synchrone ──
        ihLog('Étape 1 : export de tous les contrats vers CSV…','info');
        const er=await fetch('{{ route("contrats.export-ml") }}',{
            method:'POST',
            headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json','Content-Type':'application/json'}
        });
        const ed=await er.json();
        if(!er.ok) throw new Error(ed.error??'Erreur export');

        ihLog(`✓ CSV exporté : ${ed.nb_contrats??'?'} contrats (${ed.nb_normaux??0} normaux + ${ed.nb_historiques??0} historiques)`,'ok');
        ihLog(`  Synchronisation Python : ${ed.csv_synced?'✓ OK':'✗ ÉCHEC — vérifiez ML_DATA_PATH dans .env'}`, ed.csv_synced?'ok':'err');

        if(!ed.csv_synced) {
            ihLog(`  Chemin attendu : ${ed.csv_path??'ML_DATA_PATH/.../contrats_features.csv'}`,'err');
            throw new Error('CSV non copié vers Python. Vérifiez ML_DATA_PATH dans .env');
        }

        // ── 2. Entraînement ──
        label.textContent='Entraînement ML…';
        status.textContent='Entraînement en cours (30–120s)…';
        ihLog('Étape 2 : entraînement RandomForest + XGBoost…','info');

        const tr=await fetch('{{ route("import.historique.train") }}',{
            method:'POST',
            headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json'}
        });
        const td=await tr.json();
        if(!tr.ok || td.error) throw new Error(td.error??'Erreur entraînement');

        ihLog(`✓ Modèle entraîné avec succès !`,'ok');
        ihLog(`  MAE    : ${Math.round(td.mae??0).toLocaleString('fr-FR')} FCFA`,'ok');
        ihLog(`  R²     : ${(td.r2??0).toFixed(3)}`,'ok');
        ihLog(`  CV-MAE : ${Math.round(td.cv_mae??0).toLocaleString('fr-FR')} FCFA`,'ok');
        ihLog(`  Éch.   : ${(td.nb_samples??0).toLocaleString('fr-FR')} contrats`,'ok');

        // Succès visuel
        icon.className='fas fa-check-circle';icon.style.animation='';icon.style.color='var(--grn)';
        label.textContent='Exporter tous les contrats + Entraîner ML';
        status.style.color='var(--grn)';
        status.textContent=`✓ Modèle prêt — MAE: ${Math.round(td.mae??0).toLocaleString('fr-FR')} FCFA · R²: ${(td.r2??0).toFixed(3)}`;

        // Mise à jour stats panel
        document.getElementById('s-mae').textContent=Math.round(td.mae??0).toLocaleString('fr-FR');
        document.getElementById('s-r2').textContent=(td.r2??0).toFixed(3);
        document.getElementById('s-samples').textContent=(td.nb_samples??0).toLocaleString('fr-FR');
        document.getElementById('s-date').textContent=new Date().toLocaleDateString('fr-FR');
        const r2p=Math.min(100,Math.max(0,(td.r2??0)*100));
        document.getElementById('s-bars-wrap').style.display='block';
        document.getElementById('bar-r2').style.cssText=`--w:${r2p}%;width:${r2p}%`;
        document.getElementById('bar-r2-txt').textContent=(td.r2??0).toFixed(3);
        document.getElementById('bar-conf').style.cssText=`--w:${r2p*.9}%;width:${r2p*.9}%`;
        document.getElementById('bar-conf-txt').textContent=Math.round(r2p*.9)+'%';
        document.getElementById('ih-api-pill').className='ih-pill online';
        document.getElementById('ih-api-label').textContent='Modèle prêt';

        setTimeout(()=>{icon.style.color='';icon.className='fas fa-brain';},6000);

    } catch(e) {
        icon.className='fas fa-exclamation-circle';icon.style.animation='';icon.style.color='var(--red)';
        label.textContent='Exporter tous les contrats + Entraîner ML';
        status.style.color='var(--red)';status.textContent='✗ '+e.message;
        ihLog('✗ '+e.message,'err');
        setTimeout(()=>{icon.style.color='';icon.className='fas fa-brain';},6000);
    } finally { btn.disabled=false; }
}

new MutationObserver(()=>{const n=document.querySelector('.ih-noise');if(n){n.style.display='none';requestAnimationFrame(()=>n.style.display='');}}).observe(document.documentElement,{attributes:true,attributeFilter:['class']});

checkApiStatus();
</script>
@endsection
