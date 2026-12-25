@extends('layouts.app')

@section('title', 'Devis Detail')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400&family=Bebas+Neue&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@endpush

@section('content')
<style>
:root {
    --void:#04040a; --k1:#0b0c14; --k2:#111420; --k3:#181b2a;
    --t1:#edeae0; --t2:#a8aabe; --t3:#5e6278; --t4:#383d56;
    --b1:rgba(255,255,255,.05); --b2:rgba(255,255,255,.09); --b3:rgba(255,255,255,.16);
    --gold:#c9a84c; --gh:#e8cc80; --gd:#a0802a;
    --gx:rgba(201,168,76,.08); --gxx:rgba(201,168,76,.16);
    --amb:#d4870e; --red:#c23040; --rx:rgba(194,48,64,.13);
    --grn:#2fa876; --gnx:rgba(47,168,118,.11);
    --cyn:#2f8cd4; --cnx:rgba(47,140,212,.11);
    --fD:'Bebas Neue',sans-serif; --fS:'Cormorant Garamond',serif;
    --fB:'DM Sans',sans-serif; --fM:'DM Mono',monospace;
    --eL:cubic-bezier(.19,1,.22,1); --eS:cubic-bezier(.34,1.56,.64,1); --eC:cubic-bezier(.77,0,.175,1);
}
html:not(.dark) {
    --void:#f5f6fc; --k1:#ffffff; --k2:#f0f2fa; --k3:#e5e8f4;
    --t1:#0c0d18; --t2:#2e3248; --t3:#6a6e90; --t4:#9ea3c0;
    --b1:rgba(0,0,0,.06); --b2:rgba(0,0,0,.1); --b3:rgba(0,0,0,.18);
    --gold:#a07030; --gh:#c89040; --gd:#7a5018;
    --gx:rgba(160,112,48,.07); --gxx:rgba(160,112,48,.15);
}
.ds *, .ds *::before, .ds *::after { box-sizing:border-box; margin:0; padding:0; }
.ds { background:var(--void); color:var(--t1); font-family:var(--fB); min-height:100vh; overflow-x:hidden; }

@keyframes gshin  { 0%{background-position:-200%} 100%{background-position:200%} }
@keyframes pdot   { 0%,100%{transform:scale(1);opacity:1} 50%{transform:scale(2.2);opacity:.25} }
@keyframes aur1   { 0%,100%{transform:translate(0,0)scale(1)} 50%{transform:translate(2%,4%)scale(1.05)} }
@keyframes aur2   { 0%,100%{transform:translate(0,0)scale(1)} 50%{transform:translate(-3%,-2%)scale(1.08)} }
@keyframes grain  { 0%,100%{transform:translate(0,0)} 20%{transform:translate(-2%,-3%)} 40%{transform:translate(3%,-1%)} 60%{transform:translate(-1%,4%)} 80%{transform:translate(2%,-2%)} }
@keyframes scanLn { 0%{top:-80%} 100%{top:180%} }
@keyframes countI { from{transform:scale(1.3);filter:blur(5px);opacity:0} to{transform:none;filter:none;opacity:1} }

.ds-noise {
    position:fixed; inset:0; z-index:9997; pointer-events:none;
    background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
    background-size:200px; animation:grain .4s steps(1) infinite;
}
html.dark       .ds-noise { opacity:.021; }
html:not(.dark) .ds-noise { opacity:.006; }

.ds-bg   { position:fixed; inset:0; z-index:0; pointer-events:none; overflow:hidden; }
.ds-orb  { position:absolute; border-radius:50%; filter:blur(100px); }
.ds-orb-a{ width:55vw; height:55vw; top:-20%; left:-10%; background:radial-gradient(circle,rgba(201,168,76,.07) 0%,transparent 65%); animation:aur1 28s ease-in-out infinite; }
.ds-orb-b{ width:45vw; height:45vw; bottom:-22%; right:-12%; background:radial-gradient(circle,rgba(212,135,14,.05) 0%,transparent 65%); animation:aur2 22s ease-in-out infinite; }
.ds-grid { position:fixed; inset:0; z-index:0; pointer-events:none;
    background-image:linear-gradient(rgba(201,168,76,.025) 1px,transparent 1px),linear-gradient(90deg,rgba(201,168,76,.025) 1px,transparent 1px);
    background-size:80px 80px;
    mask-image:radial-gradient(ellipse 80% 55% at 50% 15%,#000 15%,transparent 100%);
}
.ds-prog { position:fixed; top:0; left:0; right:0; height:2px; z-index:9999;
    background:linear-gradient(90deg,var(--red),var(--gh),var(--gold)); transform-origin:left; transform:scaleX(0); }

.ds-wrap { max-width:1100px; margin:0 auto; padding:5.5rem 3rem 8rem; position:relative; z-index:10; }
@media(max-width:880px){ .ds-wrap{ padding:4rem 1.4rem 6rem; } }

.rv { opacity:0; transform:translateY(38px); filter:blur(4px);
    transition:opacity .85s var(--eL),transform .85s var(--eL),filter .75s; }
.rv.on { opacity:1; transform:none; filter:none; }
.d1{transition-delay:.06s} .d2{transition-delay:.12s} .d3{transition-delay:.18s}
.d4{transition-delay:.24s} .d5{transition-delay:.30s} .d6{transition-delay:.36s}

.g-txt {
    background:linear-gradient(90deg,var(--amb) 0%,var(--gh) 40%,#f8e8a8 55%,var(--gh) 70%,var(--amb) 100%);
    background-size:250% auto;
    -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;
    animation:gshin 5s linear infinite;
}
.ds-rule { height:1px; background:linear-gradient(90deg,transparent,var(--gxx) 20%,rgba(201,168,76,.42) 50%,var(--gxx) 80%,transparent); }
.ds-eyebrow {
    font-family:var(--fM); font-size:.58rem; letter-spacing:.3em; text-transform:uppercase;
    color:var(--gold); display:inline-flex; align-items:center; gap:14px;
}
.ds-eyebrow::before { content:''; width:32px; height:1px; background:var(--gold); }
html:not(.dark) .ds-eyebrow, html:not(.dark) .ds-eyebrow::before { color:var(--gd); background:var(--gd); }

.ds-panel {
    background:rgba(255,255,255,.028); border:1px solid var(--b2); border-radius:2px;
    backdrop-filter:blur(12px); position:relative; overflow:hidden;
}
html:not(.dark) .ds-panel {
    background:#fff; border-color:rgba(0,0,0,.09);
    box-shadow:0 2px 20px rgba(0,0,0,.045),0 1px 4px rgba(0,0,0,.03); backdrop-filter:none;
}
.ds-panel::before {
    content:''; position:absolute; top:0; left:0; right:0; height:1px;
    background:linear-gradient(90deg,transparent,var(--gold),transparent); opacity:.7;
}

.ds-sh {
    display:flex; align-items:center; gap:1.3rem; padding:1.25rem 1.8rem;
    border-bottom:1px solid var(--b1); background:rgba(201,168,76,.018);
}
html:not(.dark) .ds-sh { background:rgba(248,249,252,.95); border-bottom-color:rgba(0,0,0,.07); }
.ds-sh-art {
    font-family:var(--fM); font-size:.5rem; letter-spacing:.26em; text-transform:uppercase;
    color:var(--gold); display:flex; align-items:center; gap:8px; white-space:nowrap;
}
.ds-sh-art::after { content:''; width:20px; height:1px; background:rgba(201,168,76,.3); }
html:not(.dark) .ds-sh-art { color:var(--gd); }
.ds-sh-icon {
    width:40px; height:40px; flex-shrink:0; border-radius:2px;
    border:1px solid rgba(201,168,76,.22); background:rgba(201,168,76,.05);
    display:flex; align-items:center; justify-content:center;
    color:var(--gold); font-size:.88rem; transition:all .38s var(--eS);
}
html:not(.dark) .ds-sh-icon { border-color:rgba(201,168,76,.3); background:rgba(201,168,76,.07); }
.ds-sh:hover .ds-sh-icon {
    background:var(--gold); color:#04040a; border-color:var(--gold);
    transform:rotate(-6deg)scale(1.1); box-shadow:0 8px 24px rgba(201,168,76,.28);
}
.ds-sh-title { font-family:var(--fS); font-size:1.02rem; font-weight:600; color:var(--t1); line-height:1.3; }
.ds-sh-sub   { font-family:var(--fM); font-size:.5rem; letter-spacing:.16em; text-transform:uppercase; color:var(--t3); margin-top:.18rem; }

/* Detail cells grid */
.ds-cgrid {
    display:grid; grid-template-columns:repeat(auto-fill,minmax(270px,1fr));
    gap:1px; background:var(--b1);
}
html:not(.dark) .ds-cgrid { background:rgba(0,0,0,.065); }
.ds-cell {
    padding:1.5rem 1.8rem; background:var(--k1);
    position:relative; overflow:hidden; transition:background .25s;
}
html:not(.dark) .ds-cell { background:#fff; }
.ds-cell:hover { background:var(--k2); }
html:not(.dark) .ds-cell:hover { background:var(--k2); }
.ds-cell::before {
    content:''; position:absolute; left:0; top:0; bottom:0; width:2px;
    background:var(--gold); transform:scaleY(0); transform-origin:bottom; transition:transform .28s var(--eC);
}
.ds-cell:hover::before { transform:scaleY(1); }
.ds-cell::after {
    content:''; position:absolute; left:0; right:0; height:50%;
    background:linear-gradient(180deg,transparent,rgba(201,168,76,.03),transparent);
    top:-80%; pointer-events:none;
}
.ds-cell:hover::after { animation:scanLn 1.2s var(--eL) both; }
.ds-label {
    font-family:var(--fM); font-size:.52rem; letter-spacing:.22em; text-transform:uppercase;
    color:var(--t3); margin-bottom:.55rem; display:flex; align-items:center; gap:6px;
}
.ds-label i { font-size:.55rem; color:var(--gold); }
html:not(.dark) .ds-label i { color:var(--gd); }
.ds-val {
    font-family:var(--fS); font-size:1.22rem; font-weight:600; color:var(--t1);
    line-height:1.25; word-break:break-word; transition:color .25s;
}
html:not(.dark) .ds-val { color:var(--t1); }
.ds-cell:hover .ds-val { color:var(--gold); }
html:not(.dark) .ds-cell:hover .ds-val { color:var(--gd); }
.ds-sub { font-family:var(--fM); font-size:.6rem; letter-spacing:.09em; color:var(--t3); margin-top:.35rem; }
.ds-mono { font-family:var(--fM); font-size:.82rem; letter-spacing:.1em; }
.ds-link { color:var(--gold); text-decoration:none; transition:opacity .2s; }
html:not(.dark) .ds-link { color:var(--gd); }
.ds-link:hover { opacity:.75; }

/* Status badge */
.ds-badge {
    display:inline-flex; align-items:center; gap:7px; padding:5px 14px; border-radius:2px;
    font-family:var(--fM); font-size:.58rem; letter-spacing:.12em; text-transform:uppercase;
    border:1px solid; white-space:nowrap;
}
.ds-bd { width:5px; height:5px; border-radius:50%; background:currentColor; animation:pdot 2.4s ease infinite; }
.ds-badge.pd { color:var(--amb); background:rgba(212,135,14,.08); border-color:rgba(212,135,14,.28); }
.ds-badge.ac { color:var(--grn); background:var(--gnx); border-color:rgba(47,168,118,.3); }
.ds-badge.rj { color:var(--red); background:var(--rx); border-color:rgba(194,48,64,.3); }
.ds-badge.cv { color:var(--cyn); background:var(--cnx); border-color:rgba(47,140,212,.3); }
.ds-badge.rj .ds-bd, .ds-badge.cv .ds-bd { animation:none; opacity:.5; }

/* Timeline */
.ds-tl { position:relative; }
.ds-tl::before {
    content:''; position:absolute; left:1.65rem; top:.5rem; bottom:.5rem; width:1px;
    background:linear-gradient(180deg,var(--gold),rgba(201,168,76,.12),transparent);
}
html:not(.dark) .ds-tl::before { background:linear-gradient(180deg,var(--gd),rgba(160,112,48,.12),transparent); }
.ds-ti {
    display:flex; align-items:flex-start; gap:1.2rem; padding:1.4rem 1.8rem;
    position:relative; border-bottom:1px solid var(--b1); transition:background .25s;
}
html:not(.dark) .ds-ti { border-bottom-color:rgba(0,0,0,.06); }
.ds-ti:last-child { border-bottom:none; }
.ds-ti:hover { background:var(--gx); }
.ds-tdot {
    width:12px; height:12px; border-radius:50%; flex-shrink:0;
    border:1px solid var(--gold); background:var(--k1);
    position:relative; z-index:2; margin-top:4px; transition:background .25s;
}
html:not(.dark) .ds-tdot { background:#fff; border-color:var(--gd); }
.ds-ti:hover .ds-tdot { background:var(--gold); }
html:not(.dark) .ds-ti:hover .ds-tdot { background:var(--gd); }
.ds-tl-label {
    font-family:var(--fM); font-size:.52rem; letter-spacing:.2em; text-transform:uppercase;
    color:var(--t3); margin-bottom:.3rem; display:flex; align-items:center; gap:6px;
}
.ds-tl-val  { font-family:var(--fS); font-size:1.12rem; font-weight:600; color:var(--t1); transition:color .25s; }
.ds-ti:hover .ds-tl-val { color:var(--gold); }
html:not(.dark) .ds-ti:hover .ds-tl-val { color:var(--gd); }
.ds-tl-sub  { font-family:var(--fM); font-size:.62rem; letter-spacing:.09em; color:var(--t3); margin-top:.2rem; }

/* Pricing */
.ds-prow {
    display:grid; grid-template-columns:repeat(3,1fr);
    gap:1px; background:var(--b1);
}
html:not(.dark) .ds-prow { background:rgba(0,0,0,.065); }
@media(max-width:640px){ .ds-prow{ grid-template-columns:1fr; } }
.ds-pitem {
    padding:1.6rem 2rem; background:var(--k1); text-align:center;
    position:relative; overflow:hidden; transition:background .25s;
}
html:not(.dark) .ds-pitem { background:#fff; }
.ds-pitem:hover { background:var(--k2); }
html:not(.dark) .ds-pitem:hover { background:var(--k2); }
.ds-pitem::after {
    content:''; position:absolute; bottom:0; left:0; right:0; height:2px;
    background:var(--gold); transform:scaleX(0); transform-origin:left; transition:transform .4s var(--eL);
}
.ds-pitem:hover::after { transform:scaleX(1); }
.ds-plabel { font-family:var(--fM); font-size:.52rem; letter-spacing:.22em; text-transform:uppercase; color:var(--t3); margin-bottom:.6rem; }
.ds-pval   { font-family:'Bebas Neue',sans-serif; font-size:2.1rem; letter-spacing:.04em; line-height:1; color:var(--t1); margin-bottom:.3rem; transition:color .25s; animation:countI .6s var(--eL) both; }
.ds-pitem:hover .ds-pval { color:var(--gold); }
html:not(.dark) .ds-pitem:hover .ds-pval { color:var(--gd); }
.ds-punit  { font-family:var(--fM); font-size:.58rem; letter-spacing:.12em; color:var(--t3); }

.ds-ptotal {
    padding:2.2rem 2rem; background:var(--k1); border-top:1px solid var(--b2);
    display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:1rem;
    position:relative; overflow:hidden;
}
html:not(.dark) .ds-ptotal { background:rgba(248,249,252,.95); border-top-color:rgba(0,0,0,.08); }
.ds-ptotal::before {
    content:''; position:absolute; top:0; left:0; right:0; height:1px;
    background:linear-gradient(90deg,transparent,var(--gold),transparent); opacity:.6;
}
.ds-ptotal-lbl { font-family:var(--fM); font-size:.65rem; letter-spacing:.25em; text-transform:uppercase; color:var(--t2); }
.ds-ptotal-sub { font-family:var(--fM); font-size:.55rem; letter-spacing:.18em; color:var(--t3); margin-top:.2rem; text-transform:uppercase; }
.ds-ptotal-val { font-family:'Bebas Neue',sans-serif; font-size:3.2rem; letter-spacing:.05em; line-height:.9; animation:countI .7s var(--eL) .3s both; }

/* Buttons */
.ds-btn {
    display:inline-flex; align-items:center; gap:10px; padding:.82rem 2rem;
    background:var(--gold); color:#04040a;
    font-size:.7rem; font-weight:700; letter-spacing:.18em; text-transform:uppercase;
    border:none; border-radius:2px; cursor:pointer; position:relative; overflow:hidden;
    transition:transform .38s var(--eL),box-shadow .38s; text-decoration:none; white-space:nowrap;
}
.ds-btn::before { content:''; position:absolute; inset:0; background:#fff; transform:translateX(-101%); transition:transform .48s var(--eC); }
.ds-btn:hover   { transform:translateY(-2px); box-shadow:0 16px 44px rgba(201,168,76,.4); }
.ds-btn:hover::before { transform:translateX(0); }
.ds-btn > * { position:relative; z-index:1; }
.ds-btn .arr { transition:transform .28s; }
.ds-btn:hover .arr { transform:translateX(5px); }

.ds-btn-ghost {
    display:inline-flex; align-items:center; gap:9px; padding:.82rem 1.7rem;
    font-size:.7rem; font-weight:500; letter-spacing:.16em; text-transform:uppercase;
    color:var(--t2); border:1px solid var(--b2); border-radius:2px;
    text-decoration:none; background:transparent; cursor:pointer;
    transition:color .28s,border-color .28s,background .28s;
}
.ds-btn-ghost:hover { color:var(--gold); border-color:var(--gxx); background:var(--gx); }
html:not(.dark) .ds-btn-ghost { border-color:rgba(0,0,0,.13); }

.ds-btn-cv {
    display:inline-flex; align-items:center; gap:10px; padding:.82rem 2rem;
    color:var(--cyn); border:1px solid rgba(47,140,212,.3); background:rgba(47,140,212,.07);
    font-size:.7rem; font-weight:600; letter-spacing:.16em; text-transform:uppercase;
    border-radius:2px; text-decoration:none; cursor:pointer; transition:all .28s var(--eS);
}
.ds-btn-cv:hover { background:var(--cyn); color:#fff; border-color:var(--cyn); box-shadow:0 12px 36px rgba(47,140,212,.3); transform:translateY(-2px); }

@media(max-width:640px){
    .ds-cgrid{ grid-template-columns:1fr 1fr; }
    .ds-ptotal{ flex-direction:column; align-items:flex-start; }
    .ds-ptotal-val{ font-size:2.6rem; }
}
@media(max-width:440px){ .ds-cgrid{ grid-template-columns:1fr; } }
</style>

<div class="ds-noise" aria-hidden="true"></div>
<div class="ds-prog" id="ds-prog"></div>

<div class="ds">
    <div class="ds-bg" aria-hidden="true">
        <div class="ds-orb ds-orb-a"></div>
        <div class="ds-orb ds-orb-b"></div>
    </div>
    <div class="ds-grid" aria-hidden="true"></div>

    <div class="ds-wrap">

        {{-- HEADER --}}
        @php
            if($devis->contrat)               { $bc='cv'; $bl='Converti en contrat'; }
            elseif($devis->statut==='accepte') { $bc='ac'; $bl='Accepte'; }
            elseif($devis->statut==='refuse')  { $bc='rj'; $bl='Refuse'; }
            else                               { $bc='pd'; $bl='En attente'; }
        @endphp

        <header class="rv" style="margin-bottom:3rem">
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;margin-bottom:1.4rem">
                <span class="ds-eyebrow">
                    <span style="width:7px;height:7px;border-radius:50%;background:var(--gold);animation:pdot 2.4s ease infinite;display:inline-block;flex-shrink:0"></span>
                    AE-Fagaru &nbsp;&middot;&nbsp; Proposition commerciale N&deg; {{ str_pad($devis->id,4,'0',STR_PAD_LEFT) }}
                </span>
                <span class="ds-badge {{ $bc }}"><span class="ds-bd"></span>{{ $bl }}</span>
            </div>
            <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:2rem;flex-wrap:wrap">
                <div>
                    <h1 style="font-family:'Bebas Neue',sans-serif;font-size:clamp(3.4rem,8vw,7.2rem);letter-spacing:.04em;line-height:.88;color:var(--t1)">
                        Detail du <span class="g-txt">Devis</span>
                    </h1>
                    <p style="font-size:.88rem;color:var(--t3);margin-top:.8rem;font-weight:300;line-height:1.9">
                        Emis le {{ \Carbon\Carbon::parse($devis->created_at)->isoFormat('D MMMM YYYY') }}
                        &nbsp;&middot;&nbsp; {{ \Carbon\Carbon::parse($devis->created_at)->diffForHumans() }}
                    </p>
                </div>
                <a href="{{ route('devis.index') }}" class="ds-btn-ghost rv d2">
                    <i class="fas fa-arrow-left" style="font-size:.65rem"></i> Retour
                </a>
            </div>
            <div class="ds-rule" style="margin-top:2rem"></div>
        </header>

        {{-- CLIENT --}}
        <section class="ds-panel rv d1" style="margin-bottom:1.4rem">
            <div class="ds-sh">
                <span class="ds-sh-art">Art. I</span>
                <div class="ds-sh-icon"><i class="fas fa-user-tie"></i></div>
                <div>
                    <div class="ds-sh-title">{{ __('devis.client_info') }}</div>
                    <div class="ds-sh-sub">Identite &amp; coordonnees</div>
                </div>
            </div>
            <div class="ds-cgrid">
                <div class="ds-cell">
                    <div class="ds-label"><i class="fas fa-user"></i>{{ __('devis.name') }}</div>
                    <div class="ds-val">{{ $devis->client->nom }}</div>
                </div>
                <div class="ds-cell">
                    <div class="ds-label"><i class="fas fa-envelope"></i>{{ __('devis.email') }}</div>
                    <div class="ds-val ds-mono" style="font-size:.88rem">
                        <a href="mailto:{{ $devis->client->email }}" class="ds-link">{{ $devis->client->email }}</a>
                    </div>
                </div>
                <div class="ds-cell">
                    <div class="ds-label"><i class="fas fa-phone"></i>{{ __('devis.phone') }}</div>
                    <div class="ds-val ds-mono">{{ $devis->client->telephone ?? '-' }}</div>
                </div>
                <div class="ds-cell">
                    <div class="ds-label"><i class="fas fa-id-card"></i>{{ __('devis.piece_identite') }}</div>
                    <div class="ds-val ds-mono" style="font-size:.9rem;letter-spacing:.08em">{{ $devis->client->piece_identite }}</div>
                </div>
                <div class="ds-cell">
                    <div class="ds-label"><i class="fas fa-birthday-cake"></i>{{ __('devis.date_naissance') }}</div>
                    <div class="ds-val">{{ \Carbon\Carbon::parse($devis->client->date_naissance)->format('d/m/Y') }}</div>
                    <div class="ds-sub">{{ \Carbon\Carbon::parse($devis->client->date_naissance)->age }} ans</div>
                </div>
                <div class="ds-cell">
                    <div class="ds-label"><i class="fas fa-map-marker-alt"></i>{{ __('devis.birth_place') }}</div>
                    <div class="ds-val">{{ $devis->client->lieu_naissance ?? '-' }}</div>
                </div>
            </div>
        </section>

        {{-- VEHICLE --}}
        <section class="ds-panel rv d2" style="margin-bottom:1.4rem">
            <div class="ds-sh">
                <span class="ds-sh-art">Art. II</span>
                <div class="ds-sh-icon"><i class="fas fa-car"></i></div>
                <div>
                    <div class="ds-sh-title">{{ __('devis.vehicle_leased') }}</div>
                    <div class="ds-sh-sub">{{ $devis->voiture->marque }} {{ $devis->voiture->modele }}</div>
                </div>
                @php
                    $ip  = $devis->voiture->image ? 'storage/'.$devis->voiture->image : null;
                    $has = $ip && file_exists(public_path($ip));
                    $src = $has ? asset($ip) : 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&q=80&w=200';
                @endphp
                <div style="margin-left:auto;width:80px;height:54px;border-radius:2px;overflow:hidden;border:1px solid var(--b2);flex-shrink:0">
                    <img src="{{ $src }}" alt="{{ $devis->voiture->marque }}" style="width:100%;height:100%;object-fit:cover;transition:transform .5s var(--eL)" onmouseover="this.style.transform='scale(1.12)'" onmouseout="this.style.transform='scale(1)'">
                </div>
            </div>
            <div class="ds-cgrid">
                <div class="ds-cell">
                    <div class="ds-label"><i class="fas fa-industry"></i>Marque</div>
                    <div class="ds-val">{{ $devis->voiture->marque }}</div>
                </div>
                <div class="ds-cell">
                    <div class="ds-label"><i class="fas fa-cube"></i>Modele</div>
                    <div class="ds-val">{{ $devis->voiture->modele }}</div>
                </div>
                <div class="ds-cell">
                    <div class="ds-label"><i class="fas fa-palette"></i>Couleur</div>
                    <div class="ds-val">{{ $devis->voiture->couleur }}</div>
                </div>
                <div class="ds-cell">
                    <div class="ds-label"><i class="fas fa-barcode"></i>Immatriculation</div>
                    <div class="ds-val ds-mono" style="font-size:.9rem;letter-spacing:.12em">{{ $devis->voiture->immatriculation }}</div>
                </div>
                <div class="ds-cell">
                    <div class="ds-label"><i class="fas fa-tachometer-alt"></i>Kilometrage</div>
                    <div class="ds-val">{{ number_format($devis->voiture->kilometrage,0,',',' ') }}<span style="font-size:.65rem;font-family:'DM Mono',monospace;color:var(--t3);margin-left:4px">km</span></div>
                </div>
                <div class="ds-cell">
                    <div class="ds-label"><i class="fas fa-gas-pump"></i>Carburant</div>
                    <div class="ds-val">{{ $devis->voiture->carburant ?? '-' }}</div>
                </div>
            </div>
        </section>

        {{-- PERIODE --}}
        <section class="ds-panel rv d3" style="margin-bottom:1.4rem">
            <div class="ds-sh">
                <span class="ds-sh-art">Art. III</span>
                <div class="ds-sh-icon"><i class="fas fa-calendar-alt"></i></div>
                <div>
                    <div class="ds-sh-title">Periode de location</div>
                    <div class="ds-sh-sub">{{ $devis->jours }} jour{{ $devis->jours>1?'s':'' }}</div>
                </div>
            </div>
            <div class="ds-tl">
                <div class="ds-ti">
                    <div class="ds-tdot"></div>
                    <div>
                        <div class="ds-tl-label"><i class="fas fa-plane-arrival" style="color:var(--grn)"></i>Date de debut</div>
                        <div class="ds-tl-val">{{ \Carbon\Carbon::parse($devis->date_debut)->isoFormat('dddd D MMMM YYYY') }}</div>
                        <div class="ds-tl-sub">{{ \Carbon\Carbon::parse($devis->date_debut)->diffForHumans() }}</div>
                    </div>
                </div>
                <div class="ds-ti">
                    <div class="ds-tdot"></div>
                    <div>
                        <div class="ds-tl-label"><i class="fas fa-plane-departure" style="color:var(--red)"></i>Date de fin</div>
                        <div class="ds-tl-val">{{ \Carbon\Carbon::parse($devis->date_fin)->isoFormat('dddd D MMMM YYYY') }}</div>
                        <div class="ds-tl-sub">{{ \Carbon\Carbon::parse($devis->date_fin)->diffForHumans() }}</div>
                    </div>
                </div>
                <div class="ds-ti">
                    <div class="ds-tdot" style="border-color:var(--gold);background:var(--gold)"></div>
                    <div>
                        <div class="ds-tl-label"><i class="fas fa-clock" style="color:var(--gold)"></i>Duree totale</div>
                        <div class="ds-tl-val" style="font-family:'Bebas Neue',sans-serif;font-size:1.6rem;letter-spacing:.04em">
                            {{ $devis->jours }}<span style="font-family:'DM Mono',monospace;font-size:.7rem;letter-spacing:.1em;color:var(--t3)"> JOUR{{ $devis->jours>1?'S':'' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- TARIFICATION --}}
        <section class="ds-panel rv d4" style="margin-bottom:2rem">
            <div class="ds-sh">
                <span class="ds-sh-art">Art. IV</span>
                <div class="ds-sh-icon"><i class="fas fa-coins"></i></div>
                <div>
                    <div class="ds-sh-title">Tarification</div>
                    <div class="ds-sh-sub">Decompte &amp; montant total</div>
                </div>
            </div>
            <div class="ds-prow">
                <div class="ds-pitem">
                    <div class="ds-plabel">Tarif journalier</div>
                    <div class="ds-pval">{{ number_format($devis->tarif_journalier,0,',',' ') }}</div>
                    <div class="ds-punit">FCFA / jour</div>
                </div>
                <div class="ds-pitem">
                    <div class="ds-plabel">Nombre de jours</div>
                    <div class="ds-pval">{{ $devis->jours }}</div>
                    <div class="ds-punit">JOUR{{ $devis->jours>1?'S':'' }}</div>
                </div>
                <div class="ds-pitem">
                    <div class="ds-plabel">Sous-total</div>
                    <div class="ds-pval">{{ number_format($devis->montant_total,0,',',' ') }}</div>
                    <div class="ds-punit">FCFA</div>
                </div>
            </div>
            <div class="ds-ptotal">
                <div>
                    <div class="ds-ptotal-lbl">Montant total du devis</div>
                    <div class="ds-ptotal-sub">TTC &middot; Francs CFA &middot; {{ date('Y') }}</div>
                </div>
                <div class="ds-ptotal-val g-txt">
                    {{ number_format($devis->montant_total,0,',',' ') }}<span style="-webkit-text-fill-color:var(--t3);color:var(--t3);font-size:.7rem;font-family:'DM Mono',monospace;letter-spacing:.12em"> FCFA</span>
                </div>
            </div>
        </section>

        {{-- ACTIONS --}}
        <div style="display:flex;gap:1rem;flex-wrap:wrap;align-items:center" class="rv d5">
            <a href="{{ route('devis.index') }}" class="ds-btn-ghost">
                <i class="fas fa-arrow-left" style="font-size:.65rem"></i> Retour a la liste
            </a>
            @if(!$devis->contrat && $devis->statut==='accepte')
            <form action="{{ route('devis.convert',$devis->id) }}" method="POST" style="margin:0">@csrf
                <button type="submit" class="ds-btn">
                    <i class="fas fa-file-contract"></i>
                    <span>Convertir en contrat</span>
                    <i class="fas fa-arrow-right arr"></i>
                </button>
            </form>
            @elseif($devis->contrat)
            <a href="{{ route('contrats.show',$devis->contrat->id) }}" class="ds-btn-cv">
                <i class="fas fa-file-pdf"></i> Voir le contrat final
                <i class="fas fa-external-link-alt" style="font-size:.6rem;opacity:.7"></i>
            </a>
            @endif
        </div>

        <div style="text-align:center;margin-top:4rem" class="rv d6">
            <div class="ds-rule" style="margin-bottom:1.4rem"></div>
            <p style="font-family:'DM Mono',monospace;font-size:.5rem;letter-spacing:.28em;text-transform:uppercase;color:var(--t4)">
                AE-Fagaru &middot; Proposition N&deg; {{ str_pad($devis->id,4,'0',STR_PAD_LEFT) }} &middot; Dakar, Senegal &middot; {{ date('Y') }}
            </p>
        </div>

    </div>
</div>

<script>
const _p = document.getElementById('ds-prog');
window.addEventListener('scroll', () => {
    const h = document.documentElement;
    _p.style.transform = 'scaleX(' + (h.scrollTop/(h.scrollHeight-h.clientHeight)) + ')';
}, {passive:true});
document.querySelectorAll('.rv').forEach(el => {
    new IntersectionObserver(([e]) => { if(e.isIntersecting) el.classList.add('on'); }, {threshold:.06}).observe(el);
});
new MutationObserver(() => {
    const n = document.querySelector('.ds-noise');
    if(n){ n.style.display='none'; requestAnimationFrame(()=>n.style.display=''); }
}).observe(document.documentElement, {attributes:true, attributeFilter:['class']});
</script>
@endsection