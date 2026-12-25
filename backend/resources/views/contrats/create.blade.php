@extends('layouts.app')

@section('title', __('contrats.create_title'))

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400&family=Bebas+Neue&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@endpush

@section('content')
<style>
/* ════════════════════════════════════
   CONTRAT CREATE — AE-FAGARU PRESTIGE
   Bebas Neue · Cormorant Garamond · DM Sans · DM Mono
   Gold Vermeil · Encre Profonde · Dark & Light
════════════════════════════════════ */

/* ── TOKENS DARK ── */
:root {
    --void: #030308; --k1: #09090f; --k2: #0f1018; --k3: #141521; --k4: #1b1d2c;
    --t1: #eceae0; --t2: #aaacbe; --t3: #60627a; --t4: #3a3d54;
    --b1: rgba(255,255,255,.042); --b2: rgba(255,255,255,.082); --b3: rgba(255,255,255,.15);
    --gold:  #c9a84c; --gh: #eacc7c; --gd: #9e7c28;
    --gx:    rgba(201,168,76,.08); --gxx: rgba(201,168,76,.17);
    --glow:  rgba(201,168,76,.30);
    --amb:   #d4870e; --amb2: #f0a030;
    --red:   #bf2f3e; --rx: rgba(191,47,62,.12); --rglow: rgba(191,47,62,.3);
    --grn:   #2ea876; --gnx: rgba(46,168,118,.11); --grnG: rgba(46,168,118,.3);
    --blue:  #2d88d0; --bx: rgba(45,136,208,.11);
    --fD: 'Bebas Neue',sans-serif;
    --fS: 'Cormorant Garamond',serif;
    --fB: 'DM Sans',sans-serif;
    --fM: 'DM Mono',monospace;
    --eL: cubic-bezier(.19,1,.22,1);
    --eS: cubic-bezier(.34,1.56,.64,1);
    --eC: cubic-bezier(.77,0,.175,1);
}

html:not(.dark) {
    --void: #f5f4ef; --k1: #ffffff; --k2: #f0ede6; --k3: #e8e4da; --k4: #ddd9ce;
    --t1: #0a0b15; --t2: #2e3248; --t3: #6a6e8a; --t4: #a0a4bc;
    --b1: rgba(0,0,0,.05); --b2: rgba(0,0,0,.09); --b3: rgba(0,0,0,.16);
    --gold: #9e7c28; --gh: #c8972a; --gd: #78580e;
    --gx: rgba(158,124,40,.07); --gxx: rgba(158,124,40,.15);
    --glow: rgba(158,124,40,.22);
    --amb: #b05c08; --amb2: #d47010;
    --red: #c02030; --rx: rgba(192,32,48,.08); --rglow: rgba(192,32,48,.22);
    --grn: #20906a; --gnx: rgba(32,144,106,.09); --grnG: rgba(32,144,106,.22);
    --blue: #1a6aaa;
}

.cc *, .cc *::before, .cc *::after { box-sizing: border-box; margin: 0; padding: 0; }

.cc {
    background: var(--void); color: var(--t1);
    font-family: var(--fB); min-height: 100vh; overflow-x: hidden;
    transition: background .38s, color .38s;
}

@keyframes gshin    { 0%{background-position:-220%} 100%{background-position:220%} }
@keyframes pdot     { 0%,100%{transform:scale(1);opacity:1} 50%{transform:scale(2.3);opacity:.25} }
@keyframes aur1     { 0%,100%{transform:translate(0,0) scale(1)} 50%{transform:translate(2%,3%) scale(1.06)} }
@keyframes aur2     { 0%,100%{transform:translate(0,0) scale(1)} 50%{transform:translate(-3%,-2%) scale(1.08)} }
@keyframes grain    { 0%,100%{transform:translate(0,0)} 20%{transform:translate(-2%,-3%)} 40%{transform:translate(3%,-1%)} 60%{transform:translate(-1%,4%)} 80%{transform:translate(2%,-2%)} }
@keyframes rup      { from{opacity:0;transform:translateY(34px);filter:blur(5px)} to{opacity:1;transform:none;filter:none} }
@keyframes mIn      { from{opacity:0;transform:scale(.94) translateY(18px)} to{opacity:1;transform:none} }
@keyframes scanLn   { 0%{top:-80%} 100%{top:180%} }
@keyframes shimBtn  { 0%{left:-60%} 40%{left:130%} 100%{left:130%} }
@keyframes ringPulse{ 0%,100%{box-shadow:0 0 0 0 var(--glow)} 50%{box-shadow:0 0 0 6px transparent} }
@keyframes borderRun{ 0%  { background-position: 0% 50%; } 100%{ background-position: 300% 50%; } }

.cc-noise {
    position: fixed; inset: 0; z-index: 9997; pointer-events: none;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
    background-size: 200px; animation: grain .42s steps(1) infinite;
}
html.dark       .cc-noise { opacity: .022; }
html:not(.dark) .cc-noise { opacity: .006; }

.cc-bg { position: fixed; inset: 0; z-index: 0; pointer-events: none; overflow: hidden; }
.cc-orb { position: absolute; border-radius: 50%; filter: blur(110px); }
.cc-orb-a { width: 62vw; height: 62vw; top: -20%; left: -13%; background: radial-gradient(circle, rgba(201,168,76,.07) 0%, transparent 65%); animation: aur1 30s ease-in-out infinite; }
.cc-orb-b { width: 50vw; height: 50vw; bottom: -24%; right: -13%; background: radial-gradient(circle, rgba(212,135,14,.055) 0%, transparent 65%); animation: aur2 24s ease-in-out infinite; }
.cc-orb-c { width: 32vw; height: 32vw; top: 45%; left: 58%; background: radial-gradient(circle, rgba(45,136,208,.04) 0%, transparent 65%); animation: aur1 38s ease-in-out infinite reverse; }

.cc-grid {
    position: fixed; inset: 0; z-index: 0; pointer-events: none;
    background-image: linear-gradient(rgba(201,168,76,.02) 1px, transparent 1px), linear-gradient(90deg, rgba(201,168,76,.02) 1px, transparent 1px);
    background-size: 80px 80px;
    mask-image: radial-gradient(ellipse 80% 55% at 50% 15%, #000 10%, transparent 100%);
}

.cc-prog {
    position: fixed; top: 0; left: 0; right: 0; height: 2px; z-index: 9999;
    background: linear-gradient(90deg, var(--red), var(--gh), var(--gold), var(--amb2));
    background-size: 300% auto; animation: gshin 4s linear infinite;
    transform-origin: left; transform: scaleX(0);
}

.cc-wrap { max-width: 1080px; margin: 0 auto; padding: 6rem 2.5rem 10rem; position: relative; z-index: 10; }
@media(max-width:800px) { .cc-wrap { padding: 4.5rem 1.4rem 7rem; } }

.rv { opacity: 0; transform: translateY(32px); filter: blur(4px); transition: opacity .88s var(--eL), transform .88s var(--eL), filter .78s; }
.rv.on { opacity: 1; transform: none; filter: none; }
.d1{transition-delay:.06s} .d2{transition-delay:.13s} .d3{transition-delay:.20s} .d4{transition-delay:.28s}

.g-txt {
    background: linear-gradient(90deg, var(--amb) 0%, var(--gh) 40%, #f5e49a 55%, var(--gh) 70%, var(--amb) 100%);
    background-size: 260% auto;
    -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
    animation: gshin 5s linear infinite;
}

.cc-rule { height: 1px; background: linear-gradient(90deg, transparent, var(--gxx) 20%, rgba(201,168,76,.52) 50%, var(--gxx) 80%, transparent); }
.cc-rule--light { height: 1px; background: linear-gradient(90deg, transparent, var(--b2) 30%, var(--b2) 70%, transparent); }

.cc-eyebrow { font-family: var(--fM); font-size: .58rem; letter-spacing: .32em; text-transform: uppercase; color: var(--gold); display: inline-flex; align-items: center; gap: 14px; }
.cc-eyebrow::before { content: ''; width: 32px; height: 1px; background: var(--gold); flex-shrink: 0; }

.cc-panel {
    background: rgba(255,255,255,.028); border: 1px solid var(--b2); border-radius: 3px;
    position: relative; overflow: visible; backdrop-filter: blur(14px);
    transition: border-color .38s, background .32s, box-shadow .38s;
}
html:not(.dark) .cc-panel { background: #fff; border-color: rgba(0,0,0,.09); box-shadow: 0 2px 20px rgba(0,0,0,.04), 0 1px 4px rgba(0,0,0,.03); backdrop-filter: none; }
html.dark .cc-panel { box-shadow: 0 4px 28px rgba(0,0,0,.5); }

.cc-panel::before {
    content: ''; position: absolute; top: 0; left: 0; right: 0; height: 1px;
    background: linear-gradient(90deg, transparent, var(--gold), transparent);
    opacity: .6; pointer-events: none; clip-path: inset(0);
}
.cc-panel:focus-within { border-color: var(--gxx); box-shadow: 0 0 0 1px var(--gxx), 0 8px 40px rgba(0,0,0,.5); }
html:not(.dark) .cc-panel:focus-within { box-shadow: 0 0 0 2px var(--gxx), 0 8px 32px rgba(0,0,0,.08); }

.cc-sh { display: flex; align-items: center; gap: 1.5rem; padding: 1.55rem 2.2rem; border-bottom: 1px solid var(--b1); background: rgba(201,168,76,.018); transition: background .28s; }
html:not(.dark) .cc-sh { background: rgba(248,249,252,.95); border-bottom-color: rgba(0,0,0,.07); }

.cc-sh-num { font-family: var(--fM); font-size: .5rem; letter-spacing: .28em; text-transform: uppercase; color: var(--gold); display: flex; align-items: center; gap: 8px; white-space: nowrap; flex-shrink: 0; }
.cc-sh-num::after { content: ''; width: 18px; height: 1px; background: rgba(201,168,76,.35); }

.cc-sh-icon { width: 48px; height: 48px; flex-shrink: 0; border-radius: 3px; border: 1px solid rgba(201,168,76,.22); background: var(--gx); display: flex; align-items: center; justify-content: center; color: var(--gold); font-size: .95rem; position: relative; overflow: hidden; transition: all .4s var(--eS); }
.cc-sh-icon::before { content: ''; position: absolute; top: 0; left: -60%; width: 40%; height: 100%; background: linear-gradient(90deg, transparent, rgba(255,255,255,.18), transparent); transform: skewX(-20deg); opacity: 0; transition: opacity .3s; }
.cc-sh:hover .cc-sh-icon { background: var(--gold); color: #030308; border-color: var(--gold); transform: rotate(-6deg) scale(1.12); box-shadow: 0 8px 24px var(--glow); }
.cc-sh:hover .cc-sh-icon::before { opacity: 1; animation: shimBtn 1.5s ease 1; }
html:not(.dark) .cc-sh-icon { border-color: rgba(158,124,40,.28); background: rgba(158,124,40,.07); }

.cc-sh-title { font-family: var(--fS); font-size: 1.12rem; font-weight: 600; color: var(--t1); line-height: 1.2; transition: color .28s; }
.cc-sh-sub { font-family: var(--fM); font-size: .5rem; letter-spacing: .16em; text-transform: uppercase; color: var(--t3); margin-top: .2rem; }

.cc-body { padding: 2.4rem; overflow: visible; position: relative; z-index: 1; }
@media(max-width:600px) { .cc-body { padding: 1.6rem; } }

.cc-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.8rem; }
.cc-grid-3 { display: grid; grid-template-columns: repeat(3,1fr); gap: 1.8rem; }
.cc-grid-4 { display: grid; grid-template-columns: repeat(4,1fr); gap: 1.8rem; }
@media(max-width:720px) { .cc-grid-3,.cc-grid-4 { grid-template-columns: 1fr 1fr; } }
@media(max-width:480px) { .cc-grid-2,.cc-grid-3,.cc-grid-4 { grid-template-columns: 1fr; } }

.cc-cell { padding: 1.5rem 1.8rem; background: var(--k1); border: 1px solid var(--b1); border-radius: 2px; position: relative; overflow: hidden; cursor: default; transition: background .22s, border-color .28s, transform .32s var(--eL); }
html:not(.dark) .cc-cell { background: #fff; border-color: rgba(0,0,0,.07); }

.cc-cell::before { content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 2px; background: linear-gradient(to bottom, var(--gold), var(--amb)); transform: scaleY(0); transform-origin: bottom; transition: transform .38s var(--eL); }
.cc-cell::after { content: ''; position: absolute; left: 0; right: 0; height: 50%; background: linear-gradient(180deg, rgba(201,168,76,.04), transparent); top: -80%; pointer-events: none; }
.cc-cell:hover::before { transform: scaleY(1); }
.cc-cell:hover { background: var(--k2); border-color: var(--gxx); transform: translateY(-2px); }
.cc-cell:hover::after { animation: scanLn 1.1s ease-out 1; }
html:not(.dark) .cc-cell:hover { background: rgba(248,246,240,.9); }

.cc-cell .cc-corner { position: absolute; top: 0; right: 0; width: 0; height: 0; border-style: solid; border-width: 0 22px 22px 0; border-color: transparent var(--gxx) transparent transparent; opacity: 0; transition: opacity .3s; }
.cc-cell:hover .cc-corner { opacity: 1; }

.cc-cell-l { font-family: var(--fM); font-size: .52rem; letter-spacing: .2em; text-transform: uppercase; color: var(--t3); display: flex; align-items: center; gap: 6px; margin-bottom: .5rem; }
.cc-cell-l i { font-size: .5rem; color: var(--gold); opacity: .8; }
html:not(.dark) .cc-cell-l i { color: var(--gd); }

.cc-cell-v { font-family: var(--fS); font-size: 1.22rem; font-weight: 600; color: var(--t1); transition: color .25s; }
.cc-cell:hover .cc-cell-v { color: var(--gold); }
html:not(.dark) .cc-cell:hover .cc-cell-v { color: var(--gd); }

.cc-field { display: flex; flex-direction: column; gap: .52rem; }

.cc-label { font-family: var(--fM); font-size: .52rem; letter-spacing: .2em; text-transform: uppercase; color: var(--t3); display: flex; align-items: center; gap: 7px; }
.cc-label i { font-size: .5rem; color: var(--gold); }
html:not(.dark) .cc-label i { color: var(--gd); }
.cc-label .req { color: var(--red); }

.cc-input-wrap { position: relative; display: flex; align-items: center; background: var(--k1); border: 1px solid var(--b2); border-radius: 3px; transition: border-color .28s, box-shadow .28s, background .22s, transform .18s; overflow: hidden; }
.cc-input-wrap:focus-within { border-color: var(--gold); box-shadow: 0 0 0 3px var(--gx); background: var(--k2); transform: translateY(-1px); }
.cc-input-wrap.has-err { border-color: var(--red) !important; }
.cc-input-wrap.has-err:focus-within { box-shadow: 0 0 0 3px var(--rx) !important; }

.cc-input-wrap .cc-ico { padding: 0 .6rem 0 1rem; color: var(--t3); flex-shrink: 0; font-size: .88rem; transition: color .28s; width: 2.2rem; text-align: center; }
.cc-input-wrap:focus-within .cc-ico { color: var(--gold); }

.cc-input-shimmer { position: absolute; bottom: 0; left: 10%; right: 10%; height: 1px; background: linear-gradient(to right, transparent, var(--gold), transparent); opacity: 0; transition: opacity .32s; }
.cc-input-wrap:focus-within .cc-input-shimmer { opacity: 1; }

.cc-input { flex: 1; padding: .95rem 1rem; background: transparent; border: none; outline: none; color: var(--t1); font-family: var(--fB); font-size: .95rem; font-weight: 400; min-width: 0; width: 100%; transition: color .28s; }
.cc-input::placeholder { color: var(--t4); font-weight: 300; }

input.cc-input:not(.cc-input-wrap *) { width: 100%; padding: .95rem 1.3rem; background: var(--k1); border: 1px solid var(--b2); border-radius: 3px; color: var(--t1); font-family: var(--fB); font-size: .95rem; outline: none; transition: border-color .28s, box-shadow .28s, background .22s; }
input.cc-input:not(.cc-input-wrap *):focus { border-color: var(--gold); box-shadow: 0 0 0 3px var(--gx); background: var(--k2); }
input.cc-input:not(.cc-input-wrap *):hover:not(:focus) { border-color: var(--gxx); }

.cc-input[readonly] { background: var(--k3); color: var(--t3); cursor: not-allowed; border-color: var(--b1); }
.cc-input.gold-val { color: var(--gold); font-family: var(--fD); font-size: 1.5rem; letter-spacing: .04em; text-align: right; background: var(--gx); border-color: var(--gxx); }
html:not(.dark) .cc-input.gold-val { color: var(--gd); background: rgba(158,124,40,.07); }
.cc-input.total-val { color: var(--gold); font-family: var(--fD); font-size: 1.75rem; letter-spacing: .04em; text-align: center; background: var(--gxx); border-color: rgba(201,168,76,.42); box-shadow: 0 4px 22px rgba(201,168,76,.22); }
html:not(.dark) .cc-input.total-val { color: var(--gd); background: rgba(158,124,40,.13); }

.csel { position: relative; width: 100%; z-index: 20; }

.csel-trigger { display: flex; align-items: center; justify-content: space-between; gap: .7rem; width: 100%; padding: .95rem 1.3rem; background: var(--k1); border: 1px solid var(--b2); border-radius: 3px; color: var(--t1); font-family: var(--fB); font-size: .95rem; cursor: pointer; text-align: left; transition: border-color .28s, box-shadow .28s, background .22s; outline: none; position: relative; overflow: hidden; }
.csel-trigger::after { content: ''; position: absolute; top: 0; left: -60%; width: 40%; height: 100%; background: linear-gradient(90deg, transparent, rgba(201,168,76,.08), transparent); transform: skewX(-20deg); opacity: 0; transition: opacity .3s; }
.csel-trigger:hover { border-color: var(--gxx); }
.csel-trigger:hover::after { opacity: 1; }
.csel-trigger.open, .csel-trigger:focus { border-color: var(--gold); box-shadow: 0 0 0 3px var(--gx); background: var(--k2); }
.csel-trigger.open::after { opacity: 0; }

.csel-lbl { flex: 1; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.csel-lbl.ph { color: var(--t4); font-weight: 300; }
.csel-arr { flex-shrink: 0; width: 16px; height: 16px; color: var(--t3); transition: transform .32s var(--eS), color .22s; }
.csel-trigger.open .csel-arr { transform: rotate(180deg); color: var(--gold); }

.csel-panel { position: absolute; top: calc(100% + 6px); left: 0; right: 0; z-index: 99999; background: var(--k2); border: 1px solid var(--b3); border-radius: 3px; overflow: hidden; transform-origin: top center; animation: mIn .18s var(--eL); max-height: 280px; overflow-y: auto; scrollbar-width: thin; scrollbar-color: var(--gxx) transparent; box-shadow: 0 24px 64px rgba(0,0,0,.55), 0 4px 16px rgba(0,0,0,.3); }
.csel-panel::before { content: ''; display: block; height: 1px; background: linear-gradient(90deg, transparent, var(--gold), transparent); }
html:not(.dark) .csel-panel { background: #fff; border-color: rgba(0,0,0,.12); box-shadow: 0 16px 48px rgba(0,0,0,.14); }
.csel-panel::-webkit-scrollbar { width: 3px; }
.csel-panel::-webkit-scrollbar-thumb { background: var(--gxx); border-radius: 99px; }

.csel-opt { display: flex; align-items: center; gap: .6rem; padding: .88rem 1.3rem; font-family: var(--fB); font-size: .94rem; color: var(--t2); cursor: pointer; border-bottom: 1px solid var(--b1); transition: background .12s, color .12s, padding-left .18s; position: relative; border-left: 2px solid transparent; }
html:not(.dark) .csel-opt { color: var(--t2); border-bottom-color: rgba(0,0,0,.055); }
.csel-opt:last-child { border-bottom: none; }
.csel-opt:hover { background: var(--gx); color: var(--t1); border-left-color: var(--gold); padding-left: 1.55rem; }
html:not(.dark) .csel-opt:hover { background: rgba(158,124,40,.06); color: var(--t1); }
.csel-opt.sel { background: var(--gxx); color: var(--gold); border-left-color: var(--gold); }
html:not(.dark) .csel-opt.sel { background: rgba(158,124,40,.11); color: var(--gd); }

.csel-opt-name { flex: 1; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.csel-opt-meta { font-family: var(--fM); font-size: .54rem; letter-spacing: .1em; color: var(--t3); padding: 2px 7px; border-radius: 2px; background: var(--b1); flex-shrink: 0; white-space: nowrap; }
html:not(.dark) .csel-opt-meta { background: rgba(0,0,0,.05); }
.csel-opt.sel .csel-opt-meta { color: var(--gold); background: var(--gx); }
html:not(.dark) .csel-opt.sel .csel-opt-meta { color: var(--gd); }

.csel-tick { width: 14px; height: 14px; border-radius: 2px; background: var(--gold); flex-shrink: 0; display: flex; align-items: center; justify-content: center; opacity: 0; transition: opacity .15s, transform .22s; transform: scale(.5); }
.csel-opt.sel .csel-tick { opacity: 1; transform: scale(1); }
.csel-tick svg { width: 7px; height: 7px; color: #030308; }
.csel-empty { padding: 1.2rem; text-align: center; color: var(--t4); font-style: italic; font-size: .85rem; }
.csel-back { position: fixed; inset: 0; z-index: 9998; }

.cc-sumbar { display: grid; grid-template-columns: 1fr 1px 1fr 1px 1fr; border: 1px solid var(--gxx); border-radius: 3px; overflow: hidden; background: var(--k1); margin-top: .5rem; box-shadow: 0 2px 16px rgba(0,0,0,.25); }
html:not(.dark) .cc-sumbar { background: #fff; border-color: rgba(158,124,40,.18); box-shadow: 0 2px 12px rgba(0,0,0,.06); }
.cc-sum-div { background: rgba(201,168,76,.15); align-self: stretch; }
html:not(.dark) .cc-sum-div { background: rgba(158,124,40,.12); }

.cc-sum-item { padding: 1.5rem 1.8rem; text-align: center; position: relative; overflow: hidden; transition: background .25s; cursor: default; }
.cc-sum-item:hover { background: var(--gx); }
.cc-sum-item::after { content: ''; position: absolute; bottom: 0; left: 0; right: 0; height: 2px; background: var(--ac, var(--gold)); transform: scaleX(0); transform-origin: left; transition: transform .5s var(--eL); }
.cc-sum-item:hover::after { transform: scaleX(1); }
.cc-sum-item::before { content: ''; position: absolute; left: 0; right: 0; height: 40%; background: linear-gradient(180deg, rgba(201,168,76,.04), transparent); top: -80%; pointer-events: none; }
.cc-sum-item:hover::before { animation: scanLn 1.2s ease-out 1; }

.cc-sum-lbl { font-family: var(--fM); font-size: .5rem; letter-spacing: .2em; text-transform: uppercase; color: var(--t3); margin-bottom: .55rem; display: flex; align-items: center; justify-content: center; gap: 7px; }
.cc-sum-lbl::before { content: ''; width: 12px; height: 1px; background: var(--ac, var(--gold)); opacity: .5; }
.cc-sum-val { font-family: var(--fD); font-size: 2.1rem; letter-spacing: .04em; line-height: 1; color: var(--t1); transition: color .25s; }
.cc-sum-item:hover .cc-sum-val { color: var(--ac, var(--gold)); }
@media(max-width:520px) { .cc-sumbar{grid-template-columns:1fr} .cc-sum-div{display:none} }

.cc-qc { border: 1px solid var(--gxx); border-radius: 3px; padding: 1.5rem 1.8rem; background: var(--gx); margin-bottom: 1.8rem; position: relative; overflow: visible; z-index: 10; }
.cc-qc::before { content: ''; position: absolute; top: 0; left: -60%; width: 40%; height: 100%; background: linear-gradient(90deg, transparent, rgba(201,168,76,.06), transparent); transform: skewX(-20deg); animation: shimBtn 5s ease-in-out infinite; }
html:not(.dark) .cc-qc { border-color: rgba(158,124,40,.2); background: rgba(158,124,40,.06); }

.cc-qc-lbl { font-family: var(--fM); font-size: .52rem; letter-spacing: .2em; text-transform: uppercase; color: var(--gold); margin-bottom: 1rem; display: flex; align-items: center; gap: 8px; }
html:not(.dark) .cc-qc-lbl { color: var(--gd); }
.cc-qc-lbl::before { content: ''; width: 18px; height: 1px; background: currentColor; flex-shrink: 0; }
.cc-qc-lbl::after  { content: ''; flex: 1; height: 1px; background: rgba(201,168,76,.2); }

.cc-div { display: flex; align-items: center; gap: 1.3rem; margin: 1.25rem 0; }
.cc-div-line { flex: 1; height: 1px; background: var(--b2); }
html:not(.dark) .cc-div-line { background: rgba(0,0,0,.09); }
.cc-div-txt { font-family: var(--fM); font-size: .52rem; letter-spacing: .22em; text-transform: uppercase; color: var(--t4); white-space: nowrap; padding: 4px 12px; border: 1px solid var(--b2); border-radius: 2px; background: var(--k2); }
html:not(.dark) .cc-div-txt { background: var(--k2); border-color: rgba(0,0,0,.09); color: var(--t3); }

.cc-btn { display: inline-flex; align-items: center; gap: 10px; padding: 1rem 2.5rem; background: linear-gradient(135deg, var(--gold) 0%, var(--gd) 55%, var(--gold) 100%); background-size: 200% auto; color: #030308; font-family: var(--fM); font-size: .68rem; font-weight: 600; letter-spacing: .2em; text-transform: uppercase; border: none; border-radius: 3px; cursor: pointer; position: relative; overflow: hidden; transition: background-position .5s, transform .38s var(--eL), box-shadow .38s; text-decoration: none; white-space: nowrap; box-shadow: 0 8px 32px var(--glow); }
.cc-btn::before { content: ''; position: absolute; top: 0; left: -60%; width: 40%; height: 100%; background: linear-gradient(90deg, transparent, rgba(255,255,255,.26), transparent); transform: skewX(-20deg); animation: shimBtn 3.5s ease-in-out infinite; }
.cc-btn > * { position: relative; z-index: 1; }
.cc-btn:hover { background-position: right center; transform: translateY(-2px); box-shadow: 0 14px 44px var(--glow); }
.cc-btn .arr { transition: transform .28s; }
.cc-btn:hover .arr { transform: translateX(5px); }

.cc-btn-o { display: inline-flex; align-items: center; gap: 8px; padding: .95rem 2rem; font-family: var(--fM); font-size: .68rem; letter-spacing: .18em; text-transform: uppercase; color: var(--t2); border: 1px solid var(--b2); border-radius: 3px; background: transparent; cursor: pointer; text-decoration: none; transition: color .28s, border-color .28s, background .28s, transform .28s; }
.cc-btn-o:hover { color: var(--gold); border-color: var(--gxx); background: var(--gx); transform: translateY(-1px); }
html:not(.dark) .cc-btn-o { border-color: rgba(0,0,0,.12); color: var(--t2); }

.cc-btn-grn { display: inline-flex; align-items: center; gap: 8px; padding: .95rem 2.2rem; font-family: var(--fM); font-size: .68rem; letter-spacing: .18em; text-transform: uppercase; color: var(--grn); border: 1px solid rgba(46,168,118,.3); border-radius: 3px; background: var(--gnx); cursor: pointer; text-decoration: none; position: relative; overflow: hidden; transition: all .32s var(--eS); }
.cc-btn-grn:hover { background: var(--grn); color: #030308; border-color: var(--grn); transform: translateY(-2px); box-shadow: 0 10px 28px var(--grnG); }

.cc-error { border: 1px solid rgba(191,47,62,.38); background: var(--rx); border-radius: 3px; padding: 1.4rem 1.8rem; display: flex; align-items: center; gap: 1.3rem; animation: rup .5s var(--eL) both; }
html:not(.dark) .cc-error { background: rgba(192,32,48,.06); }
.cc-error-ic { width: 38px; height: 38px; border-radius: 3px; border: 1px solid rgba(191,47,62,.38); background: rgba(191,47,62,.15); display: flex; align-items: center; justify-content: center; color: var(--red); font-size: .95rem; flex-shrink: 0; }
.cc-error p { font-family: var(--fM); font-size: .72rem; letter-spacing: .08em; color: var(--red); }

.cc-toggle-hd { display: flex; align-items: center; gap: 1.5rem; padding: 1.55rem 2.2rem; cursor: pointer; border-bottom: 1px solid var(--b1); background: rgba(201,168,76,.018); transition: background .28s; }
.cc-toggle-hd:hover { background: var(--gx); }
html:not(.dark) .cc-toggle-hd { background: rgba(248,249,252,.95); border-bottom-color: rgba(0,0,0,.07); }
html:not(.dark) .cc-toggle-hd:hover { background: rgba(158,124,40,.05); }

.cc-lock-badge { display: inline-flex; align-items: center; gap: 6px; padding: 3px 10px; border-radius: 999px; font-family: var(--fM); font-size: .52rem; letter-spacing: .12em; text-transform: uppercase; border: 1px solid rgba(212,135,14,.35); color: var(--amb); background: rgba(212,135,14,.1); }
.cc-lock-badge i { font-size: .48rem; }

.cc-modal { position: fixed; inset: 0; z-index: 9990; background: rgba(3,3,8,.82); backdrop-filter: blur(12px); display: none; align-items: center; justify-content: center; padding: 1.5rem; transition: opacity .3s; }
.cc-modal.on { display: flex; }

.cc-modal-box { background: var(--k2); border: 1px solid var(--b3); border-radius: 3px; max-width: 820px; width: 100%; max-height: 90vh; overflow-y: auto; position: relative; animation: mIn .42s var(--eL); scrollbar-width: thin; scrollbar-color: var(--gxx) transparent; box-shadow: 0 40px 120px rgba(0,0,0,.65), 0 0 0 1px rgba(201,168,76,.08) inset; }
html:not(.dark) .cc-modal-box { background: #fff; border-color: rgba(0,0,0,.1); box-shadow: 0 40px 120px rgba(0,0,0,.2); }
.cc-modal-box::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 1px; background: linear-gradient(90deg, transparent, var(--gold), transparent); opacity: .7; }

.cc-modal-hd { display: flex; align-items: center; justify-content: space-between; padding: 1.7rem 2.2rem; border-bottom: 1px solid var(--b1); background: rgba(201,168,76,.018); }
html:not(.dark) .cc-modal-hd { background: rgba(248,249,252,.95); border-bottom-color: rgba(0,0,0,.07); }

.cc-modal-close { width: 36px; height: 36px; border-radius: 3px; border: 1px solid rgba(191,47,62,.35); background: var(--rx); display: flex; align-items: center; justify-content: center; color: var(--red); font-size: .8rem; cursor: pointer; transition: all .28s var(--eS); }
.cc-modal-close:hover { background: var(--red); color: #fff; border-color: var(--red); transform: scale(1.1) rotate(8deg); }

.cc-modal-body { padding: 2.4rem; }
.cc-modal-ft { display: flex; justify-content: flex-end; gap: .7rem; padding: 1.5rem 2.2rem; border-top: 1px solid var(--b1); background: rgba(201,168,76,.018); }
html:not(.dark) .cc-modal-ft { border-top-color: rgba(0,0,0,.07); background: rgba(248,249,252,.9); }

.cc-prev-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1px; background: var(--b1); border: 1px solid var(--b1); margin-bottom: 1rem; border-radius: 2px; overflow: hidden; }
html:not(.dark) .cc-prev-grid { background: rgba(0,0,0,.07); border-color: rgba(0,0,0,.07); }
.cc-prev-cell { padding: 1.5rem 1.8rem; background: var(--k1); transition: background .2s; }
html:not(.dark) .cc-prev-cell { background: #fff; }
.cc-prev-cell:hover { background: var(--gx); }
html:not(.dark) .cc-prev-cell:hover { background: rgba(158,124,40,.05); }
.cc-prev-l { font-family: var(--fM); font-size: .5rem; letter-spacing: .18em; text-transform: uppercase; color: var(--t3); margin-bottom: .38rem; display: flex; align-items: center; gap: 5px; }
.cc-prev-l::before { content: ''; width: 10px; height: 1px; background: rgba(201,168,76,.4); }
.cc-prev-v { font-family: var(--fS); font-size: 1.08rem; font-weight: 600; color: var(--t1); transition: color .2s; }
html:not(.dark) .cc-prev-v { color: var(--t1); }
.cc-prev-cell:hover .cc-prev-v { color: var(--gold); }

@media(max-width:520px) { .cc-prev-grid { grid-template-columns: 1fr; } }
</style>

<div class="cc-noise" aria-hidden="true"></div>
<div class="cc-prog" id="cc-prog"></div>

<div class="cc">
    <div class="cc-bg" aria-hidden="true">
        <div class="cc-orb cc-orb-a"></div>
        <div class="cc-orb cc-orb-b"></div>
        <div class="cc-orb cc-orb-c"></div>
    </div>
    <div class="cc-grid" aria-hidden="true"></div>

<div x-data="contractForm()" x-init="init()">
<div class="cc-wrap">

    <header class="rv" style="margin-bottom:4.5rem">
        <div style="margin-bottom:1.6rem">
            <span class="cc-eyebrow">
                <span style="width:7px;height:7px;border-radius:50%;background:var(--gold);animation:pdot 2.4s ease infinite;display:inline-block;flex-shrink:0"></span>
                AE-Fagaru · Contrats de location
            </span>
        </div>
        <h1 style="font-family:var(--fD);font-size:clamp(4.5rem,9vw,9rem);letter-spacing:.04em;line-height:.88;color:var(--t1)">
            Créer un<br><span class="g-txt">Contrat</span>
        </h1>
        <p style="font-size:.95rem;color:var(--t3);margin-top:1.2rem;font-weight:300;max-width:520px;line-height:1.9;font-style:italic">
            Remplissez les informations pour établir un nouveau contrat de location de véhicule.
        </p>
        <div class="cc-rule" style="margin-top:2.8rem"></div>
    </header>

    @if(session('error'))
    <div class="cc-error rv d1" style="margin-bottom:1.5rem">
        <div class="cc-error-ic"><i class="fas fa-exclamation-triangle"></i></div>
        <p>{{ session('error') }}</p>
    </div>
    @endif

    <!-- FORMULAIRE AVEC ID + SUBMIT CORRIGÉ -->
    <form id="cc-form-contrat" method="POST" action="{{ route('contrats.store') }}"
          @change="update()" @submit.prevent="submitForm()"
          style="display:flex;flex-direction:column;gap:1.4rem">
    @csrf

    <div class="cc-panel rv d1">
        <div class="cc-sh">
            <span class="cc-sh-num">Art. I</span>
            <div class="cc-sh-icon"><i class="fas fa-user"></i></div>
            <div>
                <div class="cc-sh-title">Informations Client</div>
                <div class="cc-sh-sub">Locataire · Données personnelles</div>
            </div>
        </div>
        <div class="cc-body">
            <div class="cc-qc">
                <div class="cc-qc-lbl">
                    <i class="fas fa-search" style="font-size:.5rem"></i>
                    Sélectionner un client existant
                </div>
                <div class="csel">
                    <button type="button" class="csel-trigger" :class="qs.open?'open':''" @click="qs.open=!qs.open">
                        <span class="csel-lbl" :class="!qs.sel?'ph':''" x-text="qs.sel ? qs.sel.label : '— Choisir un client —'"></span>
                        <svg class="csel-arr" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg>
                    </button>
                    <template x-if="qs.open">
                        <div>
                            <div class="csel-back" @click="qs.open=false"></div>
                            <div class="csel-panel">
                                <div class="csel-opt" :class="!qs.sel?'sel':''" @click="qsPick(null)">
                                    <span class="csel-opt-name" style="opacity:.5;font-style:italic">— Aucune sélection —</span>
                                    <div class="csel-tick"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M2 6l3 3 5-5"/></svg></div>
                                </div>
                                <div class="csel-empty" x-show="qs.opts.length===0">Aucun client enregistré</div>
                                <template x-for="opt in qs.opts" :key="opt.value">
                                    <div class="csel-opt" :class="qs.sel&&qs.sel.value===opt.value?'sel':''" @click="qsPick(opt)">
                                        <span class="csel-opt-name" x-text="opt.label"></span>
                                        <span class="csel-opt-meta" x-show="opt.meta" x-text="opt.meta"></span>
                                        <div class="csel-tick"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M2 6l3 3 5-5"/></svg></div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div class="cc-div">
                <div class="cc-div-line"></div>
                <span class="cc-div-txt">Ou saisir manuellement</span>
                <div class="cc-div-line"></div>
            </div>

            <div class="cc-grid-3" style="margin-top:.8rem">
                <div class="cc-field">
                    <label class="cc-label"><i class="fas fa-user-pen"></i>Nom complet<span class="req">*</span></label>
                    <div class="cc-input-wrap">
                        <span class="cc-ico"><i class="fas fa-user"></i></span>
                        <input type="text" name="nom" x-model="nom" placeholder="Jean Dupont" required class="cc-input">
                        <div class="cc-input-shimmer"></div>
                    </div>
                </div>
                <div class="cc-field">
                    <label class="cc-label"><i class="fas fa-envelope"></i>Email<span class="req">*</span></label>
                    <div class="cc-input-wrap">
                        <span class="cc-ico"><i class="fas fa-at"></i></span>
                        <input type="email" name="email" x-model="email" placeholder="exemple@email.com" required class="cc-input">
                        <div class="cc-input-shimmer"></div>
                    </div>
                </div>
                <div class="cc-field">
                    <label class="cc-label"><i class="fas fa-phone"></i>Téléphone</label>
                    <div class="cc-input-wrap">
                        <span class="cc-ico"><i class="fas fa-mobile-alt"></i></span>
                        <input type="text" name="telephone" x-model="telephone" placeholder="+221 77 123 45 67" class="cc-input">
                        <div class="cc-input-shimmer"></div>
                    </div>
                </div>
                <div class="cc-field">
                    <label class="cc-label"><i class="fas fa-cake-candles"></i>Date de naissance<span class="req">*</span></label>
                    <div class="cc-input-wrap">
                        <span class="cc-ico"><i class="fas fa-calendar"></i></span>
                        <input type="date" name="date_naissance" x-model="date_naissance" required class="cc-input">
                        <div class="cc-input-shimmer"></div>
                    </div>
                </div>
                <div class="cc-field">
                    <label class="cc-label"><i class="fas fa-location-dot"></i>Lieu de naissance</label>
                    <div class="cc-input-wrap">
                        <span class="cc-ico"><i class="fas fa-map-pin"></i></span>
                        <input type="text" name="lieu_naissance" x-model="lieu_naissance" placeholder="Dakar, Sénégal" class="cc-input">
                        <div class="cc-input-shimmer"></div>
                    </div>
                </div>
                <div class="cc-field">
                    <label class="cc-label"><i class="fas fa-id-card"></i>Pièce d'identité<span class="req">*</span></label>
                    <div class="cc-input-wrap">
                        <span class="cc-ico"><i class="fas fa-fingerprint"></i></span>
                        <input type="text" name="piece_identite" x-model="piece_identite" placeholder="CNI, Passeport…" required class="cc-input">
                        <div class="cc-input-shimmer"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="rv d2" style="position:relative">
        <div class="cc-panel" style="cursor:pointer" @click="rentalOpen=!rentalOpen">
            <div class="cc-toggle-hd">
                <span class="cc-sh-num">Art. II</span>
                <div class="cc-sh-icon" :style="rentalOpen?'background:var(--gold);color:#030308;border-color:var(--gold);transform:rotate(-6deg) scale(1.12)':''">
                    <i class="fas fa-car"></i>
                </div>
                <div style="flex:1">
                    <div class="cc-sh-title">Détails de la location</div>
                    <div class="cc-sh-sub">
                        <span x-show="!nom||!email">Compléter Art. I pour continuer</span>
                        <span x-show="nom&&email">Véhicule · Période · Tarification</span>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:.75rem;flex-shrink:0">
                    <span x-show="!nom||!email" class="cc-lock-badge">
                        <i class="fas fa-lock"></i> Verrouillé
                    </span>
                    <div style="width:28px;height:28px;border-radius:50%;border:1px solid var(--b2);display:flex;align-items:center;justify-content:center;color:var(--t3);transition:all .35s var(--eS)" :style="rentalOpen?'background:var(--gxx);border-color:var(--gold);color:var(--gold);transform:rotate(180deg)':''">
                        <i class="fas fa-chevron-down" style="font-size:.62rem"></i>
                    </div>
                </div>
            </div>
        </div>

        <div x-show="rentalOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-3" x-transition:enter-end="opacity-100 translate-y-0" class="cc-panel" style="margin-top:2px">
            <div class="cc-body">
                <div class="cc-grid-3" style="margin-bottom:1.75rem">
                    <div class="cc-field">
                        <label class="cc-label"><i class="fas fa-car-side"></i>Véhicule<span class="req">*</span></label>
                        <input type="hidden" name="voiture_id" :value="vs.val" required>
                        <div class="csel">
                            <button type="button" class="csel-trigger" :class="vs.open?'open':''" @click="vs.open=!vs.open">
                                <span class="csel-lbl" :class="!vs.sel?'ph':''" x-text="vs.sel?vs.sel.label:'— Choisir un véhicule —'"></span>
                                <svg class="csel-arr" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg>
                            </button>
                            <template x-if="vs.open">
                                <div>
                                    <div class="csel-back" @click="vs.open=false"></div>
                                    <div class="csel-panel">
                                        <div class="csel-empty" x-show="vs.opts.length===0">Aucun véhicule disponible</div>
                                        <template x-for="opt in vs.opts" :key="opt.value">
                                            <div class="csel-opt" :class="vs.sel&&vs.sel.value===opt.value?'sel':''" @click="vsPick(opt)">
                                                <span class="csel-opt-name" x-text="opt.label"></span>
                                                <span class="csel-opt-meta" x-text="opt.meta"></span>
                                                <div class="csel-tick"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M2 6l3 3 5-5"/></svg></div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                    <div class="cc-field">
                        <label class="cc-label"><i class="fas fa-file-signature"></i>Type de contrat<span class="req">*</span></label>
                        <input type="hidden" name="type_contrat" :value="ts.val" required>
                        <div class="csel">
                            <button type="button" class="csel-trigger" :class="ts.open?'open':''" @click="ts.open=!ts.open">
                                <span class="csel-lbl" x-text="ts.sel?ts.sel.label:'— Type —'"></span>
                                <svg class="csel-arr" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg>
                            </button>
                            <template x-if="ts.open">
                                <div>
                                    <div class="csel-back" @click="ts.open=false"></div>
                                    <div class="csel-panel">
                                        <template x-for="opt in ts.opts" :key="opt.value">
                                            <div class="csel-opt" :class="ts.sel&&ts.sel.value===opt.value?'sel':''" @click="tsPick(opt)">
                                                <span class="csel-opt-name" x-text="opt.label"></span>
                                                <span class="csel-opt-meta" x-text="opt.meta"></span>
                                                <div class="csel-tick"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M2 6l3 3 5-5"/></svg></div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                    <div class="cc-field">
                        <label class="cc-label"><i class="fas fa-gas-pump"></i>Carburant</label>
                        <div class="cc-input-wrap">
                            <span class="cc-ico"><i class="fas fa-droplet"></i></span>
                            <input readonly :value="carburant_modele" class="cc-input">
                        </div>
                    </div>
                </div>

                <div class="cc-grid-4" style="margin-bottom:1.8rem">
                    <div class="cc-field">
                        <label class="cc-label"><i class="fas fa-calendar-check" style="color:var(--grn)"></i>Date début</label>
                        <div class="cc-input-wrap">
                            <span class="cc-ico" style="color:var(--grn)"><i class="fas fa-play"></i></span>
                            <input type="date" name="date_debut" x-model="date_debut" @change="update()" class="cc-input">
                            <div class="cc-input-shimmer"></div>
                        </div>
                    </div>
                    <div class="cc-field">
                        <label class="cc-label"><i class="fas fa-calendar-xmark" style="color:var(--red)"></i>Date fin</label>
                        <div class="cc-input-wrap">
                            <span class="cc-ico" style="color:var(--red)"><i class="fas fa-stop"></i></span>
                            <input type="date" name="date_fin" x-model="date_fin" @change="update()" class="cc-input">
                            <div class="cc-input-shimmer"></div>
                        </div>
                    </div>
                    <div class="cc-field">
                        <label class="cc-label"><i class="fas fa-coins" style="color:var(--blue)"></i>Tarif / jour</label>
                        <input readonly :value="tarif ? tarif + ' FCFA' : '—'" class="cc-input gold-val">
                    </div>
                    <div class="cc-field">
                        <label class="cc-label"><i class="fas fa-money-bill-wave" style="color:var(--gold)"></i>Montant total</label>
                        <input readonly :value="format(montant)" class="cc-input total-val">
                    </div>
                </div>

                <div class="cc-sumbar">
                    <div class="cc-sum-item" style="--ac:var(--gold)">
                        <div class="cc-sum-lbl">Durée</div>
                        <div class="cc-sum-val g-txt" x-text="jours + ' j'"></div>
                    </div>
                    <div class="cc-sum-div"></div>
                    <div class="cc-sum-item" style="--ac:var(--blue)">
                        <div class="cc-sum-lbl">Tarif / jour</div>
                        <div class="cc-sum-val" style="color:var(--blue)" x-text="format(tarif)"></div>
                    </div>
                    <div class="cc-sum-div"></div>
                    <div class="cc-sum-item" style="--ac:var(--grn)">
                        <div class="cc-sum-lbl">Total estimé</div>
                        <div class="cc-sum-val" style="color:var(--grn)" x-text="format(montant)"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- HIDDEN INPUTS AVEC x-model (vraie liaison deux-voies) -->
    <input type="hidden" name="tarif_journalier" x-model="tarif">
    <input type="hidden" name="montant_total" x-model="montant">

    <div class="rv d3" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.9rem;padding-top:1.2rem">
        <a href="{{ route('contrats.index') }}" class="cc-btn-o">
            <i class="fas fa-arrow-left" style="font-size:.62rem"></i>Retour
        </a>
        <div style="display:flex;gap:.65rem;flex-wrap:wrap">
            <button type="button" @click="previewContract()" class="cc-btn-grn">
                <i class="fas fa-eye" style="font-size:.62rem"></i>Aperçu du contrat
            </button>
            <button type="submit" class="cc-btn">
                <i class="fas fa-save arr" style="font-size:.62rem"></i>
                <span>Enregistrer</span>
            </button>
        </div>
    </div>

    </form>

    <div style="text-align:center;margin-top:6rem" class="rv d4">
        <div class="cc-rule" style="margin-bottom:1.6rem"></div>
        <p style="font-family:var(--fM);font-size:.5rem;letter-spacing:.28em;text-transform:uppercase;color:var(--t4)">
            AE-Fagaru · Contrats de Location · Dakar, Sénégal · {{ date('Y') }}
        </p>
    </div>

</div>

<!-- MODAL CORRIGÉE -->
<div class="cc-modal" id="cc-modal" @click.self="closeModal()">
    <div class="cc-modal-box">
        <div class="cc-modal-hd">
            <div style="display:flex;align-items:center;gap:1.3rem">
                <div class="cc-sh-icon" style="width:38px;height:38px"><i class="fas fa-file-contract" style="font-size:.8rem"></i></div>
                <div>
                    <div class="cc-sh-title">Aperçu du contrat</div>
                    <div class="cc-sh-sub">Vérifiez avant d'enregistrer</div>
                </div>
            </div>
            <button type="button" class="cc-modal-close" @click="closeModal()"><i class="fas fa-times"></i></button>
        </div>
        <div class="cc-modal-body">
            <div style="font-family:var(--fM);font-size:.52rem;letter-spacing:.22em;text-transform:uppercase;color:var(--gold);margin-bottom:1rem;display:flex;align-items:center;gap:8px">
                <span style="width:18px;height:1px;background:currentColor;display:inline-block"></span>
                Art. I · Client
                <span style="flex:1;height:1px;background:rgba(201,168,76,.2);display:inline-block"></span>
            </div>
            <div class="cc-prev-grid" id="prev-client"></div>

            <div class="cc-rule" style="margin:1.4rem 0"></div>

            <div style="font-family:var(--fM);font-size:.52rem;letter-spacing:.22em;text-transform:uppercase;color:var(--gold);margin-bottom:1rem;display:flex;align-items:center;gap:8px">
                <span style="width:18px;height:1px;background:currentColor;display:inline-block"></span>
                Art. II · Location
                <span style="flex:1;height:1px;background:rgba(201,168,76,.2);display:inline-block"></span>
            </div>
            <div class="cc-prev-grid" id="prev-location"></div>
        </div>
        <div class="cc-modal-ft">
            <button type="button" class="cc-btn-o" @click="closeModal()">Fermer</button>
            <button type="button" class="cc-btn" @click="submitFormDirect()">
                <i class="fas fa-save arr" style="font-size:.62rem"></i>
                <span>Confirmer &amp; Enregistrer</span>
            </button>
        </div>
    </div>
</div>

</div>
</div>

<script>
const _prog = document.getElementById('cc-prog');
window.addEventListener('scroll', () => {
    const h = document.documentElement;
    _prog.style.transform = 'scaleX(' + (h.scrollTop / (h.scrollHeight - h.clientHeight) || 0) + ')';
}, { passive: true });

document.querySelectorAll('.rv').forEach(el => {
    new IntersectionObserver(([e]) => { if (e.isIntersecting) el.classList.add('on'); }, { threshold: .06 }).observe(el);
});

new MutationObserver(() => {
    const n = document.querySelector('.cc-noise');
    if (n) { n.style.display = 'none'; requestAnimationFrame(() => n.style.display = ''); }
}).observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });

function contractForm() {
    return {
        nom: '{{ old("nom") }}',
        email: '{{ old("email") }}',
        telephone: '{{ old("telephone") }}',
        date_naissance: '{{ old("date_naissance") }}',
        lieu_naissance: '{{ old("lieu_naissance") }}',
        piece_identite: '{{ old("piece_identite") }}',
        date_debut: '{{ old("date_debut") ?? \Carbon\Carbon::today()->format("Y-m-d") }}',
        date_fin: '{{ old("date_fin") ?? \Carbon\Carbon::today()->addDay()->format("Y-m-d") }}',
        tarif: 0, carburant_modele: '—', jours: 1, montant: 0, rentalOpen: false,

        qs: { open: false, sel: null, val: '', opts: [
            @foreach($clients ?? [] as $client)
            { value: '{{ $client->id }}', label: '{{ addslashes($client->nom) }}', meta: '{{ addslashes($client->telephone ?? "") }}', raw: @json($client) },
            @endforeach
        ]},
        vs: { open: false, sel: null, val: '', opts: [
            @forelse($voitures ?? [] as $v)
            { value: '{{ $v->id }}', label: '{{ addslashes($v->marque) }} {{ addslashes($v->modele) }}', meta: '{{ number_format($v->tarif_journalier,0,","," ") }} F/j', tarif: {{ $v->tarif_journalier }}, carburant: '{{ addslashes($v->carburant ?? "") }}' },
            @empty
            @endforelse
        ]},
        ts: { open: false, sel: { value: 'location_jour', label: 'Location à la journée', meta: '/ jour' }, val: 'location_jour', opts: [
            { value: 'location_jour', label: 'Location à la journée', meta: '/ jour' },
            { value: 'location_mois', label: 'Location au mois', meta: '/ mois' },
            { value: 'location_long_terme', label: 'Location long terme', meta: '> 1 mois' }
        ]},

        init() { this.update(); },

        qsPick(opt) {
            this.qs.sel = opt; this.qs.val = opt ? opt.value : ''; this.qs.open = false;
            if (!opt) return;
            const d = opt.raw;
            this.nom = d.nom || ''; this.email = d.email || ''; this.telephone = d.telephone || '';
            this.date_naissance = d.date_naissance || ''; this.lieu_naissance = d.lieu_naissance || ''; this.piece_identite = d.piece_identite || '';
        },
        vsPick(opt) {
            this.vs.sel = opt; this.vs.val = opt ? opt.value : ''; this.vs.open = false;
            this.tarif = opt ? (opt.tarif || 0) : 0;
            this.carburant_modele = opt ? (opt.carburant || '—') : '—';
            this.update();
        },
        tsPick(opt) { this.ts.sel = opt; this.ts.val = opt ? opt.value : ''; this.ts.open = false; },

        update() {
            if (!this.date_debut || !this.date_fin) return;
            const d1 = new Date(this.date_debut), d2 = new Date(this.date_fin);
            d1.setHours(0,0,0,0); d2.setHours(0,0,0,0);
            if (d2 < d1) return;
            this.jours = Math.ceil((d2 - d1) / 86400000) + 1;
            this.montant = this.tarif * this.jours;
        },

        format(v) {
            return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'XOF', minimumFractionDigits: 0 }).format(v);
        },

        mkCell(l, v) {
            return `<div class="cc-prev-cell"><div class="cc-prev-l">${l}</div><div class="cc-prev-v">${v || '—'}</div></div>`;
        },

        previewContract() {
            if (!this.nom || !this.email) {
                alert('Veuillez compléter les informations client (Art. I)'); return;
            }
            document.getElementById('prev-client').innerHTML =
                this.mkCell('Nom du locataire', this.nom) +
                this.mkCell('Email', this.email) +
                this.mkCell('Téléphone', this.telephone || '—') +
                this.mkCell("Pièce d'identité", this.piece_identite) +
                this.mkCell('Date de naissance', this.date_naissance) +
                this.mkCell('Lieu de naissance', this.lieu_naissance || '—');

            document.getElementById('prev-location').innerHTML =
                this.mkCell('Véhicule', this.vs.sel ? this.vs.sel.label : '—') +
                this.mkCell('Type de contrat', this.ts.sel ? this.ts.sel.label : '—') +
                this.mkCell('Date de début', this.date_debut) +
                this.mkCell('Date de fin', this.date_fin) +
                this.mkCell('Durée', this.jours + ' jour' + (this.jours > 1 ? 's' : '')) +
                this.mkCell('Montant total', this.format(this.montant));

            document.getElementById('cc-modal').classList.add('on');
        },
        
        closeModal() { 
            document.getElementById('cc-modal').classList.remove('on'); 
        },

        // ✅ SOUMISSION CORRECTE DU FORMULAIRE
        submitForm() {
            this.update(); // Recalculer tarif et montant
            // Avec x-model, la synchronisation est automatique!
            document.getElementById('cc-form-contrat').submit();
        },

        // ✅ SOUMISSION DIRECTE DEPUIS LE MODAL
        submitFormDirect() {
            this.closeModal();
            this.submitForm();
        }
    };
}
</script>
@endsection