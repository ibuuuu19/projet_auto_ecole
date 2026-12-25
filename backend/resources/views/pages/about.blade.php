@extends('layouts.app')

@section('meta_description', __('about.meta_description'))

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Display:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,600;1,700&family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;0,9..144,500;0,9..144,600;1,9..144,300;1,9..144,400&family=Syne:wght@400;500;600;700;800&family=DM+Mono:wght@300;400;500&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@endpush

@section('content')
<style>
/* ══════════════════════════════════════════════════════════════════
   AE-FAGARU — PRESTIGE AUTOMOBILE EDITORIAL v6 ULTIMATE
   Cormorant Display · Fraunces · Syne · DM Mono · Lato
   Noir Absolu · Or Champagne · Carmin Profond · Parchemin
══════════════════════════════════════════════════════════════════ */

:root {
  --void:   #020202; --deep:   #060608; --surface:#0b0c10;
  --raised: #101218; --high:   #171922; --panel:  #1e2028;
  --t0:#f8f4ec; --t1:#e8e2d4; --t2:#a8a296; --t3:#5c5a56; --t4:#2e2d2c;
  --b0:rgba(248,244,236,.028); --b1:rgba(248,244,236,.06);
  --b2:rgba(248,244,236,.11);  --b3:rgba(248,244,236,.2);
  --gold:#c8a84c; --gold2:#e2c878; --gold3:#f5eab8; --gd:#9a7c28;
  --gx:rgba(200,168,76,.08); --gxx:rgba(200,168,76,.18); --glow:rgba(200,168,76,.35);
  --red:#b8202e; --red2:#d42838; --red3:#e84858;
  --rx:rgba(184,32,46,.1); --rglow:rgba(184,32,46,.38);
  --fD:'Cormorant Display','Georgia',serif;
  --fF:'Fraunces','Cormorant Display',serif;
  --fH:'Syne',sans-serif; --fB:'Lato',sans-serif; --fM:'DM Mono',monospace;
  --eL:cubic-bezier(.19,1,.22,1); --eS:cubic-bezier(.34,1.56,.64,1); --eC:cubic-bezier(.77,0,.175,1);
}
html:not(.dark) {
  --void:#f0ece4; --deep:#e8e4dc; --surface:#dedad0;
  --raised:#d4d0c4; --high:#c8c4b6; --panel:#bcb8aa;
  --t0:#0a0906; --t1:#1c1a14; --t2:#6a6458; --t3:#a0988a; --t4:#c8c0b4;
  --b0:rgba(10,9,6,.03); --b1:rgba(10,9,6,.06); --b2:rgba(10,9,6,.11); --b3:rgba(10,9,6,.2);
  --gold:#8c6e1c; --gold2:#b08830; --gd:#6a5010;
  --gx:rgba(140,110,28,.07); --gxx:rgba(140,110,28,.16); --glow:rgba(140,110,28,.25);
  --red:#a01828; --red2:#c02030; --rx:rgba(160,24,40,.08); --rglow:rgba(160,24,40,.28);
}

.v6*,.v6 *::before,.v6 *::after{box-sizing:border-box;margin:0;padding:0}
.v6{background:var(--void);color:var(--t0);font-family:var(--fB);overflow-x:hidden;transition:background .4s,color .4s;position:relative}
.v6 a{text-decoration:none;color:inherit}

/* ── Paper texture (subtle) ── */
.v6::before{
  content:'';position:fixed;inset:0;z-index:0;pointer-events:none;opacity:.04;
  background-image:url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='200' height='200'><filter id='n'><feTurbulence type='fractalNoise' baseFrequency='.7' numOctaves='2'/><feColorMatrix values='0 0 0 0 .5 0 0 0 0 .45 0 0 0 0 .35 0 0 0 1 0'/></filter><rect width='200' height='200' filter='url(%23n)'/></svg>");
}

/* ── Custom cursor ── */
@media(hover:hover){
  .v6{cursor:none}
  .v6-cursor{position:fixed;width:14px;height:14px;border:1.5px solid var(--gold);border-radius:50%;pointer-events:none;z-index:99999;transform:translate(-50%,-50%);transition:width .35s var(--eL),height .35s var(--eL),border-color .3s,background .3s;mix-blend-mode:difference}
  .v6-cursor-trail{position:fixed;width:5px;height:5px;background:var(--gold);border-radius:50%;pointer-events:none;z-index:99998;transform:translate(-50%,-50%);transition:opacity .4s;mix-blend-mode:difference}
  .v6-cursor.hover{width:56px;height:56px;border-color:var(--red);mix-blend-mode:normal;background:rgba(184,32,46,.12)}
  .v6-cursor.click{width:36px;height:36px;border-color:var(--gold2)}
}

/* ── Noise + Progress ── */
.v6-noise{position:fixed;inset:0;z-index:9990;pointer-events:none;background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");background-size:200px;animation:v6grain .42s steps(1) infinite}
html.dark .v6-noise{opacity:.024} html:not(.dark) .v6-noise{opacity:.011}
.v6-prog{position:fixed;top:0;left:0;right:0;height:2px;z-index:9991;background:linear-gradient(90deg,var(--red),var(--gold2),var(--gold3),var(--gold2),var(--red));background-size:300% auto;animation:v6gold 5s linear infinite;transform-origin:left;transform:scaleX(0);box-shadow:0 0 18px var(--rglow)}
.v6-prog::after{content:'';position:absolute;top:0;right:0;width:12px;height:100%;background:var(--gold3);border-radius:50%;box-shadow:0 0 12px var(--gold2),0 0 24px var(--glow);animation:v6pulse 1.4s ease-in-out infinite}

/* ── Keyframes ── */
@keyframes v6grain  {0%,100%{transform:translate(0,0)}20%{transform:translate(-2%,-3%)}40%{transform:translate(3%,-1%)}60%{transform:translate(-1%,4%)}80%{transform:translate(2%,-2%)}}
@keyframes v6gold   {0%{background-position:-300% center}100%{background-position:300% center}}
@keyframes v6aur1   {0%,100%{transform:translate(0,0) scale(1)}50%{transform:translate(3%,4%) scale(1.06)}}
@keyframes v6aur2   {0%,100%{transform:translate(0,0) scale(1)}50%{transform:translate(-4%,-3%) scale(1.08)}}
@keyframes v6float  {0%,100%{transform:translateY(0) rotate(0deg)}33%{transform:translateY(-22px) rotate(1.8deg)}66%{transform:translateY(-10px) rotate(-1.8deg)}}
@keyframes v6floatY {0%,100%{transform:translateY(0)}50%{transform:translateY(-14px)}}
@keyframes v6pulse  {0%,100%{opacity:1;transform:scale(1)}50%{opacity:.4;transform:scale(.75)}}
@keyframes v6up     {from{opacity:0;transform:translateY(80px);filter:blur(8px)}to{opacity:1;transform:none;filter:none}}
@keyframes v6border {0%{background-position:0% 50%}100%{background-position:300% 50%}}
@keyframes v6scan   {0%{top:-80%}100%{top:180%}}
@keyframes v6shim   {0%{left:-60%}40%{left:130%}100%{left:130%}}
@keyframes v6ticker {from{transform:translateX(0)}to{transform:translateX(-50%)}}
@keyframes v6gallery{from{transform:translateX(0)}to{transform:translateX(-50%)}}
@keyframes v6count  {from{opacity:0;transform:scale(1.5);filter:blur(10px)}to{opacity:1;transform:none;filter:none}}
@keyframes v6grow   {from{transform:scaleX(0);transform-origin:left}to{transform:scaleX(1)}}
@keyframes v6vert   {from{transform:translateY(0)}to{transform:translateY(-50%)}}
@keyframes v6flicker{0%,100%{opacity:1}50%{opacity:.88}}
@keyframes v6letterUp {from{opacity:0;transform:translateY(120%) rotate(8deg)}to{opacity:1;transform:translateY(0) rotate(0)}}
@keyframes v6wordIn  {from{opacity:0;transform:translateY(30px);filter:blur(12px)}to{opacity:1;transform:none;filter:none}}
@keyframes v6dropCap {from{opacity:0;transform:translateY(40px) scale(.7) rotate(-15deg)}to{opacity:1;transform:none}}
@keyframes v6spinSlow{from{transform:rotate(0)}to{transform:rotate(360deg)}}
@keyframes v6shimmer{0%{background-position:-200% 0}100%{background-position:200% 0}}
@keyframes v6tilt    {0%,100%{transform:rotate(-1.2deg)}50%{transform:rotate(1.2deg)}}

/* ── Utils ── */
.g-gold{background:linear-gradient(90deg,var(--gd) 0%,var(--gold2) 30%,var(--gold3) 50%,var(--gold2) 70%,var(--gd) 100%);background-size:300% auto;-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;animation:v6gold 5s linear infinite}
.g-red{background:linear-gradient(90deg,var(--red) 0%,var(--gold2) 40%,var(--gold3) 55%,var(--gold2) 70%,var(--red) 100%);background-size:350% auto;-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;animation:v6gold 5s linear infinite}
.v6-rule{height:1px;background:linear-gradient(to right,transparent,rgba(200,168,76,.35),transparent)}
.v6-mono{font-family:var(--fM);font-size:.6rem;letter-spacing:.26em;text-transform:uppercase;color:var(--gold);display:inline-flex;align-items:center;gap:10px}
.v6-mono::before{content:'';width:24px;height:1px;background:var(--gold);flex-shrink:0;opacity:.65}
.rv{opacity:0;transform:translateY(65px);filter:blur(6px);transition:opacity .95s var(--eL),transform .95s var(--eL),filter .85s}
.rv.on{opacity:1;transform:none;filter:none}
.d1{transition-delay:.08s}.d2{transition-delay:.17s}.d3{transition-delay:.26s}.d4{transition-delay:.35s}.d5{transition-delay:.44s}.d6{transition-delay:.53s}

/* ── Buttons ── */
.v6-btn{display:inline-flex;align-items:center;gap:13px;padding:1.1rem 2.8rem;border:none;cursor:pointer;font-family:var(--fH);font-size:.75rem;font-weight:600;letter-spacing:.18em;text-transform:uppercase;border-radius:0;position:relative;overflow:hidden;transition:transform .45s var(--eL),box-shadow .45s}
.v6-btn>*{position:relative;z-index:1}
.v6-btn-crim{background:var(--red);color:#fff;box-shadow:0 16px 50px var(--rglow)}
.v6-btn-crim::before{content:'';position:absolute;inset:0;background:linear-gradient(90deg,var(--red2),var(--gold));transform:translateX(-101%);transition:transform .55s var(--eC)}
.v6-btn-crim:hover{transform:translateY(-4px);box-shadow:0 26px 70px var(--rglow)}
.v6-btn-crim:hover::before{transform:translateX(0)}
.v6-btn-gold{background:var(--gold);color:var(--void);box-shadow:0 16px 50px var(--glow)}
.v6-btn-gold::before{content:'';position:absolute;top:0;left:-60%;width:40%;height:100%;background:linear-gradient(90deg,transparent,rgba(255,255,255,.28),transparent);transform:skewX(-22deg);animation:v6shim 3.8s ease-in-out infinite}
.v6-btn-gold:hover{transform:translateY(-4px);box-shadow:0 26px 70px var(--glow)}
.v6-btn-outline{background:transparent;color:var(--t1);border:1px solid var(--b2)}
.v6-btn-outline:hover{background:var(--gold);color:var(--void);border-color:var(--gold);transform:translateY(-4px);box-shadow:0 16px 50px var(--glow)}

/* ════════════════════════════════════════
   ① HERO — MAGAZINE COVER v6
════════════════════════════════════════ */
.hero{position:relative;min-height:100svh;display:grid;grid-template-rows:1fr auto;overflow:hidden;background:var(--void);transition:background .4s}
.h-aur{position:absolute;inset:0;z-index:0;pointer-events:none;overflow:hidden}
.h-orb{position:absolute;border-radius:50%;filter:blur(110px)}
.h-orb-1{width:80vw;height:80vw;top:-30%;left:-20%;background:radial-gradient(circle,rgba(200,168,76,.08) 0%,transparent 65%);animation:v6aur1 26s ease-in-out infinite}
.h-orb-2{width:60vw;height:60vw;bottom:-30%;right:-15%;background:radial-gradient(circle,rgba(184,32,46,.06) 0%,transparent 65%);animation:v6aur2 20s ease-in-out infinite}
.h-orb-3{width:40vw;height:40vw;top:35%;right:28%;background:radial-gradient(circle,rgba(200,168,76,.04) 0%,transparent 65%);animation:v6floatY 28s ease-in-out infinite}
.h-grid{position:absolute;inset:0;z-index:1;pointer-events:none;background-image:radial-gradient(circle,rgba(200,168,76,.14) 1px,transparent 1px);background-size:44px 44px;mask-image:radial-gradient(ellipse 80% 80% at 50% 50%,#000 15%,transparent 100%)}
.h-bg{position:absolute;inset:0;z-index:2;pointer-events:none}
.h-bg img,.h-bg video{width:100%;height:100%;object-fit:cover;transition:transform 12s var(--eC)}
html.dark .h-bg img,html.dark .h-bg video{opacity:.11;filter:saturate(.4) contrast(1.25)}
html:not(.dark) .h-bg img,html:not(.dark) .h-bg video{opacity:.06;filter:saturate(.3)}
.h-bg-grad{position:absolute;inset:0;background:linear-gradient(to right,var(--void) 0%,rgba(2,2,2,.6) 55%,transparent 100%),linear-gradient(to top,var(--void) 0%,transparent 38%);transition:background .4s}
html:not(.dark) .h-bg-grad{background:linear-gradient(to right,var(--void) 0%,rgba(240,236,228,.72) 55%,transparent 100%),linear-gradient(to top,var(--void) 0%,transparent 38%)}

.h-strip{position:absolute;right:0;top:0;bottom:0;z-index:9;width:52px;border-left:1px solid var(--b1);display:flex;flex-direction:column;align-items:center;justify-content:space-between;padding:2rem 0;pointer-events:none}
@media(max-width:1024px){.h-strip{display:none}}
.h-strip__pg{font-family:var(--fM);font-size:.48rem;letter-spacing:.28em;color:rgba(200,168,76,.2);writing-mode:vertical-rl;white-space:nowrap}
.h-strip__vert{flex:1;display:flex;align-items:center;justify-content:center;overflow:hidden;width:52px}
.h-strip__track{white-space:nowrap;font-family:var(--fM);font-size:.44rem;letter-spacing:.22em;text-transform:uppercase;color:rgba(200,168,76,.18);writing-mode:vertical-rl;animation:v6vert 14s linear infinite}

.h-inner{position:relative;z-index:10;display:grid;grid-template-columns:1.1fr .9fr;gap:4rem;align-items:center;padding:11rem 8rem 6rem}
@media(max-width:1200px){.h-inner{padding:9rem 4rem 5rem;gap:3rem}}
@media(max-width:1024px){.h-inner{grid-template-columns:1fr;padding:8rem 2.5rem 5rem}}

.h-issue{position:absolute;top:0;left:8rem;z-index:12;display:flex;align-items:center;gap:14px;padding:1.1rem 0;border-bottom:1px solid var(--b2);animation:v6up 1s var(--eL) .1s both}
@media(max-width:1024px){.h-issue{left:2.5rem}}

.h-eyebrow{display:flex;align-items:center;gap:14px;margin-bottom:2.8rem;animation:v6up 1s var(--eL) .22s both}
.h-dot{width:8px;height:8px;border-radius:50%;background:var(--red);animation:v6pulse 2.5s ease infinite;box-shadow:0 0 14px var(--rglow);flex-shrink:0}

.h-title{font-family:var(--fD);font-size:clamp(4.8rem,11vw,10.5rem);line-height:.85;font-weight:600;letter-spacing:-.01em;color:var(--t0);transition:color .4s;animation:v6up 1.3s var(--eL) .38s both;display:flex;flex-wrap:wrap}
.h-title .word{display:inline-block;overflow:hidden;margin-right:.2em}
.h-title .letter{display:inline-block;animation:v6letterUp .9s var(--eL) both}
.h-title em{font-style:italic;font-weight:300;color:var(--gold2);font-size:.6em;display:block;letter-spacing:.04em;margin-top:.28em;line-height:1.05;font-family:var(--fF)}
.h-bgnum{position:absolute;left:-1.5rem;top:42%;transform:translateY(-50%);font-family:var(--fD);font-size:22rem;font-weight:700;line-height:1;color:var(--t0);opacity:.013;letter-spacing:-.04em;pointer-events:none;user-select:none;transition:color .4s}
@media(max-width:1024px){.h-bgnum{display:none}}
.h-sub{margin-top:2.4rem;font-size:1.02rem;line-height:1.9;color:var(--t3);max-width:450px;font-weight:300;font-family:var(--fB);animation:v6up 1s var(--eL) .56s both;transition:color .4s}
.h-sub .drop{font-family:var(--fD);float:left;font-size:4.5rem;font-weight:700;line-height:.85;padding:.1em .12em 0 0;color:var(--gold2);animation:v6dropCap 1.1s var(--eL) .8s both}
.h-actions{display:flex;align-items:center;gap:1.8rem;margin-top:3.8rem;flex-wrap:wrap;animation:v6up 1s var(--eL) .74s both}

.h-right{display:flex;align-items:center;justify-content:flex-end;animation:v6up 1.3s var(--eL) .9s both}
@media(max-width:1024px){.h-right{display:none}}
.h-frame{position:relative;width:100%;max-width:380px;animation:v6float 18s ease-in-out infinite}
.h-frame::before{content:'';position:absolute;inset:-3px;background:linear-gradient(135deg,var(--red),var(--gold2),var(--red2),var(--gold3),var(--red));background-size:300% 300%;animation:v6border 4s linear infinite;z-index:0;border-radius:1px}
.h-frame img{display:block;width:100%;aspect-ratio:3/4;object-fit:cover;position:relative;z-index:1;filter:saturate(.62) contrast(1.1);transition:filter .8s var(--eC)}
.h-frame:hover img{filter:saturate(.9) contrast(1.06)}
.h-frame-scan{position:absolute;left:2px;right:2px;z-index:5;height:3px;background:linear-gradient(90deg,transparent,rgba(200,168,76,.5),transparent);animation:v6scan 5s linear infinite;pointer-events:none}
.h-badge{position:absolute;top:-24px;right:-24px;z-index:6;width:98px;height:98px;border-radius:50%;background:var(--gold);color:var(--void);display:flex;flex-direction:column;align-items:center;justify-content:center;font-family:var(--fD);font-size:1.85rem;font-weight:700;line-height:1;box-shadow:0 20px 60px var(--glow);border:4px solid var(--void);animation:v6floatY 9s ease-in-out infinite;transition:border-color .4s}
.h-badge small{font-family:var(--fM);font-size:.38rem;letter-spacing:.2em;text-transform:uppercase;font-weight:500;margin-top:3px;opacity:.75}
.h-imgstats{position:absolute;bottom:20px;inset-x:16px;z-index:6;display:flex;align-items:center;justify-content:space-around;padding:1.15rem 1.5rem;backdrop-filter:blur(28px);-webkit-backdrop-filter:blur(28px);border:1px solid rgba(200,168,76,.22);transition:background .4s}
html.dark .h-imgstats{background:rgba(2,2,2,.9)}
html:not(.dark) .h-imgstats{background:rgba(240,236,228,.93);border-color:rgba(0,0,0,.1)}
.h-imgstat{display:flex;flex-direction:column;align-items:center;gap:5px}
.h-imgstat strong{font-family:var(--fD);font-size:1.95rem;font-weight:600;line-height:1;color:var(--t0);transition:color .4s}
.h-imgstat span{font-family:var(--fM);font-size:.5rem;letter-spacing:.22em;text-transform:uppercase;color:var(--t3);transition:color .4s}
.h-stat-sep{width:1px;height:34px;background:rgba(200,168,76,.2)}
.h-bar{position:relative;z-index:10;display:flex;align-items:center;gap:4rem;padding:1.6rem 8rem;flex-wrap:wrap;border-top:1px solid var(--b1);background:var(--void);animation:v6up 1s var(--eL) 1.4s both;transition:background .4s,border-color .4s}
@media(max-width:1024px){.h-bar{padding:1.5rem 2.5rem;gap:2.2rem}}
.h-cert{display:inline-flex;align-items:center;gap:10px;font-family:var(--fM);font-size:.62rem;letter-spacing:.16em;text-transform:uppercase;color:var(--t3);white-space:nowrap;transition:color .4s}
.h-cert i{color:var(--gold);font-size:.88rem}
.h-scroll{position:absolute;right:9rem;bottom:6rem;z-index:10;display:flex;flex-direction:column;align-items:center;gap:13px;animation:v6up 1s var(--eL) 1.8s both}
@media(max-width:1100px){.h-scroll{display:none}}
.h-scroll-line{width:1px;height:72px;background:linear-gradient(to bottom,transparent,var(--gold),transparent);animation:v6floatY 2.8s ease-in-out infinite}
.h-scroll span{font-family:var(--fM);font-size:.48rem;letter-spacing:.28em;text-transform:uppercase;color:var(--t3);writing-mode:vertical-rl}

/* ════════════════════════
   ② TICKER CARMIN ITALIC
════════════════════════ */
.ticker{position:relative;overflow:hidden;background:var(--red);padding:.85rem 0}
.ticker::before,.ticker::after{content:'';position:absolute;top:0;bottom:0;width:12rem;z-index:5;pointer-events:none}
.ticker::before{left:0;background:linear-gradient(to right,var(--red),transparent)}
.ticker::after{right:0;background:linear-gradient(to left,var(--red),transparent)}
.ticker__track{display:inline-block;white-space:nowrap;animation:v6ticker 22s linear infinite;font-family:var(--fF);font-size:1rem;font-style:italic;font-weight:400;letter-spacing:.08em;color:rgba(255,255,255,.9)}
.ticker__sep{display:inline-block;margin:0 3rem;opacity:.35;font-style:normal;font-size:.7rem}

/* ════════════════════════
   ③ MISSION — FULL BLEED SPLIT
════════════════════════ */
.mission{display:grid;grid-template-columns:.95fr 1.05fr;min-height:90vh;position:relative;overflow:hidden;background:var(--deep);transition:background .4s}
@media(max-width:1024px){.mission{grid-template-columns:1fr;min-height:auto}}
.m-imgcol{position:relative;overflow:hidden;min-height:70vh}
@media(max-width:1024px){.m-imgcol{min-height:50vh}}
.m-imgcol img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform .9s var(--eC),filter .6s}
html.dark .m-imgcol img{filter:saturate(.55) contrast(1.12);opacity:.88}
html:not(.dark) .m-imgcol img{filter:saturate(.75);opacity:.92}
.m-imgcol:hover img{transform:scale(1.05)}
.m-img-grad{position:absolute;inset:0;z-index:1;background:linear-gradient(to right,transparent 60%,var(--deep) 100%),linear-gradient(to bottom,transparent 70%,var(--deep) 100%);transition:background .4s}
.m-img-scan{position:absolute;left:0;right:0;height:3px;z-index:2;background:linear-gradient(90deg,transparent,rgba(184,32,46,.5),transparent);animation:v6scan 6s linear infinite;pointer-events:none}
.m-bignum{position:absolute;bottom:-2rem;left:-1rem;z-index:2;font-family:var(--fD);font-size:18rem;font-weight:700;line-height:1;letter-spacing:-.06em;color:var(--t0);opacity:.04;pointer-events:none;user-select:none;transition:color .4s}
@media(max-width:768px){.m-bignum{font-size:10rem}}
.m-textcol{padding:9rem 8rem 8rem 6rem;display:flex;flex-direction:column;justify-content:center;position:relative}
@media(max-width:1200px){.m-textcol{padding:7rem 4rem 6rem 4rem}}
@media(max-width:1024px){.m-textcol{padding:6rem 2.5rem 6rem}}
.m-title{font-family:var(--fD);font-size:clamp(2.8rem,5.5vw,5.8rem);font-weight:600;line-height:.9;letter-spacing:-.01em;color:var(--t0);margin-top:1.5rem;transition:color .4s}
.m-title em{font-style:italic;font-weight:300;color:var(--gold2);display:block;font-size:.78em;margin-top:.2em;letter-spacing:.03em;font-family:var(--fF)}
.m-body{font-family:var(--fB);font-size:.98rem;color:var(--t3);line-height:1.92;margin-top:2.2rem;font-weight:300;max-width:500px;transition:color .4s}
.m-pills{display:flex;flex-wrap:wrap;gap:.65rem;margin-top:2.5rem}
.m-pill{display:flex;align-items:center;gap:9px;padding:.65rem 1.2rem;border:1px solid var(--b1);font-family:var(--fM);font-size:.62rem;letter-spacing:.12em;text-transform:uppercase;color:var(--t2);transition:all .38s var(--eL)}
html:not(.dark) .m-pill{border-color:rgba(0,0,0,.09)}
.m-pill:hover{border-color:var(--gxx);background:var(--gx);color:var(--gold);transform:translateY(-3px)}
.m-pill i{font-size:.7rem;color:var(--gold);flex-shrink:0}
.m-badge{position:absolute;top:8rem;right:-22px;z-index:5;width:90px;height:90px;border-radius:50%;background:linear-gradient(135deg,var(--red),var(--red2));color:#fff;display:flex;flex-direction:column;align-items:center;justify-content:center;font-family:var(--fD);font-size:1.7rem;font-weight:700;line-height:1;box-shadow:0 18px 55px var(--rglow);border:4px solid var(--deep);animation:v6floatY 9s ease-in-out infinite;transition:border-color .4s}
.m-badge small{font-family:var(--fM);font-size:.38rem;letter-spacing:.18em;text-transform:uppercase;margin-top:3px;opacity:.8;font-weight:400}
@media(max-width:768px){.m-badge{display:none}}

/* ════════════════════════
   ④ TICKER GOLD CAPS
════════════════════════ */
.ticker2{position:relative;overflow:hidden;background:var(--gold);padding:.9rem 0}
.ticker2::before,.ticker2::after{content:'';position:absolute;top:0;bottom:0;width:12rem;z-index:5;pointer-events:none}
.ticker2::before{left:0;background:linear-gradient(to right,var(--gold),transparent)}
.ticker2::after{right:0;background:linear-gradient(to left,var(--gold),transparent)}
.ticker2__track{display:inline-block;white-space:nowrap;animation:v6ticker 28s linear infinite;font-family:var(--fH);font-size:.78rem;font-weight:700;letter-spacing:.24em;text-transform:uppercase;color:var(--void)}
.ticker2__sep{display:inline-block;margin:0 2.5rem;opacity:.3}

/* ════════════════════════
   ⑤ GALLERY — DOUBLE ROW ENRICHED
════════════════════════ */
.gallery{padding:12rem 0;background:var(--surface);overflow:hidden;position:relative;transition:background .4s}
.gallery__head{padding:0 8rem 6rem;text-align:center}
@media(max-width:900px){.gallery__head{padding:0 2.5rem 5rem}}
.gallery__title{font-family:var(--fD);font-size:clamp(3rem,7vw,7.5rem);font-weight:600;letter-spacing:-.01em;line-height:.88;color:var(--t0)}
.gallery__title em{font-style:italic;font-weight:300;font-size:.6em;letter-spacing:.04em;font-family:var(--fF)}
.gallery__sub{font-family:var(--fB);font-size:.95rem;color:var(--t3);line-height:1.9;margin-top:1.8rem;max-width:480px;margin-left:auto;margin-right:auto;font-weight:300;transition:color .4s}
.gallery__row{display:flex;gap:1.4rem;width:max-content;padding:0 .8rem;margin-bottom:1.4rem}
.gallery__row--fwd{animation:v6gallery 60s linear infinite}
.gallery__row--rev{animation:v6gallery 55s linear infinite reverse}
.gallery__row:hover{animation-play-state:paused}
.gallery__item{position:relative;width:380px;height:280px;flex-shrink:0;overflow:hidden;cursor:pointer;transition:all .6s var(--eL);border:1px solid var(--b1)}
.gallery__item img{width:100%;height:100%;object-fit:cover;filter:saturate(.58);transition:transform .9s var(--eC),filter .6s}
html:not(.dark) .gallery__item img{filter:saturate(.7)}
.gallery__item:hover{border-color:rgba(200,168,76,.4);transform:translateY(-14px) scale(1.02);box-shadow:0 40px 90px rgba(0,0,0,.6)}
html:not(.dark) .gallery__item:hover{box-shadow:0 28px 65px rgba(0,0,0,.18)}
.gallery__item:hover img{transform:scale(1.16);filter:saturate(1) contrast(1.04)}
.gallery__cap{position:absolute;inset:0;background:linear-gradient(to top,rgba(2,2,2,.95) 0%,rgba(2,2,2,.4) 40%,transparent 65%);opacity:0;transition:opacity .42s;display:flex;align-items:flex-end;padding:1.6rem}
html:not(.dark) .gallery__cap{background:linear-gradient(to top,rgba(240,236,228,.95) 0%,transparent 65%)}
.gallery__item:hover .gallery__cap{opacity:1}
.gallery__cap p{font-family:var(--fM);font-size:.58rem;letter-spacing:.2em;text-transform:uppercase;color:var(--gold);line-height:1.7}
.gallery__item::after{content:'';position:absolute;inset:0;background:radial-gradient(circle at 50% 50%,transparent 40%,rgba(0,0,0,.3) 100%);opacity:0;transition:opacity .4s;pointer-events:none}
.gallery__item:hover::after{opacity:1}
.gallery__zoom{position:absolute;top:14px;right:14px;width:36px;height:36px;background:var(--gold);color:var(--void);display:flex;align-items:center;justify-content:center;border-radius:50%;opacity:0;transform:scale(.7) rotate(-45deg);transition:all .45s var(--eS);z-index:3;font-size:.72rem}
.gallery__item:hover .gallery__zoom{opacity:1;transform:scale(1) rotate(0)}
.gallery::before,.gallery::after{content:'';position:absolute;top:150px;bottom:0;width:220px;z-index:5;pointer-events:none}
.gallery::before{left:0;background:linear-gradient(to right,var(--surface),transparent);transition:background .4s}
.gallery::after{right:0;background:linear-gradient(to left,var(--surface),transparent);transition:background .4s}

/* ════════════════════════
   ⑥ STATS BAND v6 — Cinématique
════════════════════════ */
.stats-band{padding:8rem 8rem;background:var(--void);position:relative;overflow:hidden;border-top:1px solid var(--b1);border-bottom:1px solid var(--b1);transition:background .4s}
@media(max-width:1024px){.stats-band{padding:6rem 2.5rem}}
.stats-band::before{content:'';position:absolute;inset:0;pointer-events:none;background:radial-gradient(ellipse 700px 400px at 50% 50%,rgba(200,168,76,.04),transparent)}
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:2rem;position:relative;z-index:1}
@media(max-width:900px){.stats-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:500px){.stats-grid{grid-template-columns:1fr}}
.stat-item{text-align:center;padding:2rem 1rem;position:relative;transition:transform .45s var(--eS)}
.stat-item:not(:last-child)::after{content:'';position:absolute;right:0;top:20%;height:60%;width:1px;background:linear-gradient(to bottom,transparent,rgba(200,168,76,.2),transparent)}
@media(max-width:900px){.stat-item:not(:last-child)::after{display:none}}
.stat-item:hover{transform:translateY(-8px)}
.stat-num{font-family:var(--fD);font-size:clamp(3rem,7vw,5.5rem);font-weight:600;line-height:1;letter-spacing:-.02em;margin-bottom:.8rem;transition:transform .4s var(--eS)}
.stat-item:hover .stat-num{transform:scale(1.08)}
.stat-suffix{font-family:var(--fD);font-size:.6em;font-weight:400;color:var(--gold);margin-left:.1em}
.stat-label{font-family:var(--fM);font-size:.62rem;letter-spacing:.24em;text-transform:uppercase;color:var(--t3);transition:color .3s}
.stat-item:hover .stat-label{color:var(--gold)}

/* ════════════════════════
   ⑦ VALUES — SEAMLESS GRID
════════════════════════ */
.values{padding:13rem 8rem;background:var(--raised);position:relative;overflow:hidden;transition:background .4s}
@media(max-width:1024px){.values{padding:8rem 2.5rem}}
.v-bgtext{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);font-family:var(--fD);font-size:clamp(14rem,26vw,28rem);font-weight:700;color:transparent;-webkit-text-stroke:1px rgba(200,168,76,.04);pointer-events:none;user-select:none;white-space:nowrap;letter-spacing:.08em}
.v-title{font-family:var(--fD);font-size:clamp(3rem,6vw,7rem);font-weight:600;letter-spacing:-.01em;line-height:.88;color:var(--t0);margin-top:1.5rem}
.v-grid{display:grid;grid-template-columns:repeat(3,1fr);background:rgba(200,168,76,.07);border:1px solid rgba(200,168,76,.1);margin-top:7rem;position:relative;z-index:1}
@media(max-width:900px){.v-grid{grid-template-columns:1fr}}
.v-card{background:var(--raised);padding:5rem 4rem;position:relative;overflow:hidden;cursor:default;transition:background .6s var(--eL),transform .5s var(--eS);border-right:1px solid rgba(200,168,76,.07)}
.v-card:last-child{border-right:none}
html:not(.dark) .v-card{background:rgba(255,255,255,.65)}
.v-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--red),var(--gold2));transform:scaleX(0);transform-origin:left;transition:transform .65s var(--eC)}
.v-card::after{content:attr(data-n);position:absolute;top:.5rem;right:1.5rem;font-family:var(--fD);font-size:7rem;font-weight:700;line-height:1;color:rgba(200,168,76,.035);pointer-events:none;transition:color .4s}
.v-card:hover{background:var(--high);transform:translateY(-12px);box-shadow:0 52px 110px rgba(0,0,0,.55)}
html.dark .v-card:hover{box-shadow:0 52px 110px rgba(0,0,0,.75)}
html:not(.dark) .v-card:hover{background:#fff;box-shadow:0 36px 80px rgba(0,0,0,.12)}
.v-card:hover::before{transform:scaleX(1)}
.v-card:hover::after{color:rgba(200,168,76,.1)}
.v-num{font-family:var(--fM);font-size:.52rem;letter-spacing:.28em;color:rgba(200,168,76,.25);margin-bottom:3.5rem;display:flex;align-items:center;gap:12px}
.v-num::after{content:'';flex:1;height:1px;background:rgba(200,168,76,.09)}
.v-icon{width:60px;height:60px;border:1px solid rgba(200,168,76,.2);display:flex;align-items:center;justify-content:center;font-size:1.45rem;color:var(--gold);margin-bottom:2.5rem;transition:all .5s var(--eS)}
.v-card:hover .v-icon{background:var(--gold);color:var(--void);border-color:var(--gold);transform:scale(1.14) rotate(8deg);box-shadow:0 16px 50px var(--glow)}
.v-card-title{font-family:var(--fD);font-size:2.2rem;font-weight:600;color:var(--t0);margin-bottom:1.4rem;line-height:1.1;transition:color .4s}
.v-card:hover .v-card-title{color:var(--gold2)}
.v-card-text{font-family:var(--fB);font-size:.88rem;color:var(--t3);line-height:1.88;font-weight:300;transition:color .4s}
.v-card:hover .v-card-text{color:var(--t2)}

/* ════════════════════════
   ⑧ TESTIMONIALS v6 — Carousel editorial
════════════════════════ */
.testimonials{padding:13rem 8rem;background:var(--void);position:relative;overflow:hidden;transition:background .4s}
@media(max-width:1024px){.testimonials{padding:8rem 2.5rem}}
.t-bgquote{position:absolute;top:8rem;right:6rem;font-family:var(--fD);font-size:28rem;line-height:.7;font-weight:700;color:rgba(200,168,76,.03);pointer-events:none;user-select:none;z-index:0}
@media(max-width:768px){.t-bgquote{display:none}}
.t-title{font-family:var(--fD);font-size:clamp(3rem,6vw,7rem);font-weight:600;letter-spacing:-.01em;line-height:.88;color:var(--t0);margin-top:1.5rem;position:relative;z-index:1}
.t-title em{font-style:italic;font-weight:300;color:var(--gold2);display:block;font-size:.62em;margin-top:.2em;letter-spacing:.04em;font-family:var(--fF)}
.t-carousel{margin-top:7rem;position:relative;z-index:1}
.t-track{display:flex;gap:2rem;overflow-x:auto;scroll-snap-type:x mandatory;scroll-behavior:smooth;padding-bottom:1.5rem;scrollbar-width:thin;scrollbar-color:var(--gold) var(--b0)}
.t-track::-webkit-scrollbar{height:6px}
.t-track::-webkit-scrollbar-track{background:var(--b0)}
.t-track::-webkit-scrollbar-thumb{background:var(--gold);border-radius:3px}
.t-card{flex:0 0 460px;background:var(--raised);border:1px solid var(--b1);padding:3rem;position:relative;scroll-snap-align:start;transition:all .5s var(--eL);overflow:hidden}
html:not(.dark) .t-card{background:rgba(255,255,255,.65)}
@media(max-width:600px){.t-card{flex:0 0 88%}}
.t-card::before{content:'"';position:absolute;top:-1rem;left:1.5rem;font-family:var(--fD);font-size:8rem;line-height:1;font-weight:700;color:var(--gold);opacity:.18;pointer-events:none}
.t-card::after{content:'';position:absolute;top:0;left:0;width:3px;height:100%;background:linear-gradient(to bottom,var(--red),var(--gold))}
.t-card:hover{transform:translateY(-8px);border-color:rgba(200,168,76,.28);box-shadow:0 36px 80px rgba(0,0,0,.4)}
html:not(.dark) .t-card:hover{background:#fff;box-shadow:0 28px 60px rgba(0,0,0,.12)}
.t-stars{display:flex;gap:3px;margin-bottom:1.4rem;color:var(--gold);font-size:.7rem}
.t-quote{font-family:var(--fD);font-size:1.25rem;font-weight:400;line-height:1.6;color:var(--t1);margin-bottom:2rem;font-style:italic;transition:color .4s}
.t-author{display:flex;align-items:center;gap:14px;padding-top:1.6rem;border-top:1px solid var(--b1)}
.t-avatar{width:50px;height:50px;border-radius:50%;background:linear-gradient(135deg,var(--gold),var(--red));display:flex;align-items:center;justify-content:center;color:var(--void);font-family:var(--fD);font-weight:700;font-size:1.2rem;flex-shrink:0}
.t-author-info{flex:1}
.t-author-name{font-family:var(--fH);font-weight:600;color:var(--t0);font-size:.88rem;letter-spacing:.02em;transition:color .4s}
.t-author-meta{font-family:var(--fM);font-size:.58rem;letter-spacing:.14em;text-transform:uppercase;color:var(--t3);margin-top:2px;transition:color .4s}
.t-nav{display:flex;justify-content:center;gap:1rem;margin-top:2.5rem}
.t-nav button{width:46px;height:46px;border-radius:50%;background:var(--b0);border:1px solid var(--b2);color:var(--gold);cursor:pointer;transition:all .38s var(--eS);font-size:.7rem}
.t-nav button:hover{background:var(--gold);color:var(--void);border-color:var(--gold);transform:scale(1.1)}

/* ════════════════════════
   ⑨ TIMELINE v6 — Histoire
════════════════════════ */
.timeline{padding:13rem 8rem;background:var(--deep);position:relative;overflow:hidden;transition:background .4s}
@media(max-width:1024px){.timeline{padding:8rem 2.5rem}}
.tl-title{font-family:var(--fD);font-size:clamp(3rem,6vw,7rem);font-weight:600;letter-spacing:-.01em;line-height:.88;color:var(--t0);margin-top:1.5rem}
.tl-title em{font-style:italic;font-weight:300;color:var(--gold2);display:block;font-size:.62em;margin-top:.2em;letter-spacing:.04em;font-family:var(--fF)}
.tl-list{position:relative;margin-top:7rem;padding-left:4rem}
.tl-list::before{content:'';position:absolute;left:1.5rem;top:0;bottom:0;width:1px;background:linear-gradient(to bottom,transparent,rgba(200,168,76,.4),rgba(200,168,76,.4),transparent)}
@media(max-width:768px){.tl-list{padding-left:2.5rem}.tl-list::before{left:.75rem}}
.tl-item{position:relative;padding:2.5rem 0;border-bottom:1px solid var(--b1);transition:all .45s var(--eL);cursor:default}
.tl-item:last-child{border-bottom:none}
.tl-item:hover{padding-left:1rem}
.tl-item::before{content:'';position:absolute;left:-3rem;top:2.8rem;width:13px;height:13px;border-radius:50%;background:var(--void);border:2px solid var(--gold);transition:all .4s var(--eS);box-shadow:0 0 0 0 rgba(200,168,76,0)}
@media(max-width:768px){.tl-item::before{left:-2rem}}
.tl-item:hover::before{background:var(--gold);transform:scale(1.5);box-shadow:0 0 0 8px rgba(200,168,76,.12),0 0 24px var(--glow)}
.tl-item.active::before{background:var(--red);border-color:var(--red);box-shadow:0 0 0 8px rgba(184,32,46,.15),0 0 24px var(--rglow)}
.tl-year{font-family:var(--fD);font-size:2.8rem;font-weight:700;color:var(--gold2);line-height:1;letter-spacing:-.02em;transition:color .3s}
.tl-item:hover .tl-year{color:var(--gold3)}
.tl-headline{font-family:var(--fH);font-size:1.1rem;font-weight:600;color:var(--t0);margin-top:.4rem;transition:color .4s}
.tl-item:hover .tl-headline{color:var(--gold2)}
.tl-desc{font-family:var(--fB);font-size:.88rem;color:var(--t3);line-height:1.75;margin-top:.6rem;font-weight:300;max-width:600px;transition:color .4s}

/* ════════════════════════
   ⑩ DNA
════════════════════════ */
.dna{padding:13rem 8rem;background:var(--surface);position:relative;overflow:hidden;transition:background .4s}
@media(max-width:1024px){.dna{padding:8rem 2.5rem}}
.dna__grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1.5rem;margin-top:7rem}
@media(max-width:900px){.dna__grid{grid-template-columns:1fr}}
.dna-card{background:var(--raised);border:1px solid var(--b1);padding:6rem 4rem 5rem;text-align:center;position:relative;overflow:hidden;transition:all .6s var(--eL)}
html:not(.dark) .dna-card{background:rgba(255,255,255,.65)}
.dna-card::after{content:'';position:absolute;bottom:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--red),var(--gold2),var(--red));background-size:200% auto;animation:v6border 3s linear infinite;opacity:0;transition:opacity .4s}
.dna-card::before{content:'';position:absolute;left:0;right:0;height:50%;background:linear-gradient(180deg,rgba(184,32,46,.04),transparent);top:-80%;pointer-events:none}
.dna-card:hover{border-color:rgba(200,168,76,.28);transform:translateY(-14px);box-shadow:0 54px 110px rgba(0,0,0,.55)}
html.dark .dna-card:hover{box-shadow:0 54px 110px rgba(0,0,0,.75)}
html:not(.dark) .dna-card:hover{background:#fff;box-shadow:0 36px 80px rgba(0,0,0,.12)}
.dna-card:hover::after{opacity:1}
.dna-card:hover::before{animation:v6scan 1.3s ease-out 1}
.dna-icon{font-size:4rem;color:var(--gold);display:block;margin-bottom:2.5rem;transition:transform .55s var(--eS),color .38s}
.dna-card:hover .dna-icon{transform:scale(1.35) rotate(12deg);color:var(--gold2)}
.dna-title{font-family:var(--fD);font-size:2.5rem;font-weight:600;color:var(--t0);transition:color .4s;line-height:1.05}
.dna-card:hover .dna-title{color:var(--gold2)}

/* ════════════════════════
   ⑪ GUIDE
════════════════════════ */
.guide{padding:13rem 8rem;background:var(--deep);position:relative;overflow:hidden;transition:background .4s}
@media(max-width:1024px){.guide{padding:8rem 2.5rem}}
.guide__title{font-family:var(--fD);font-size:clamp(3rem,6vw,7rem);font-weight:600;letter-spacing:-.01em;line-height:.88;color:var(--t0);margin-top:1.5rem}
.guide__title em{font-style:italic;font-weight:300;color:var(--gold2);display:block;font-size:.65em;margin-top:.2em;letter-spacing:.04em;font-family:var(--fF)}
.guide__inner{display:grid;grid-template-columns:1.1fr .9fr;gap:7rem;margin-top:8rem;align-items:start}
@media(max-width:1024px){.guide__inner{grid-template-columns:1fr}}
.g-step{display:flex;gap:2.5rem;padding:2.5rem 0;border-bottom:1px solid var(--b1);position:relative;overflow:hidden;cursor:default;transition:all .42s var(--eL)}
.g-step::before{content:'';position:absolute;left:-8rem;right:-8rem;top:0;bottom:0;background:linear-gradient(to right,transparent,rgba(184,32,46,.03) 40%,rgba(184,32,46,.05) 60%,transparent);opacity:0;transition:opacity .4s;pointer-events:none}
.g-step:hover{border-bottom-color:rgba(184,32,46,.3);padding-left:1.2rem}
.g-step:hover::before{opacity:1}
html:not(.dark) .g-step{border-bottom-color:rgba(0,0,0,.08)}
.g-num{font-family:var(--fD);font-size:3.5rem;font-weight:700;letter-spacing:-.02em;color:rgba(184,32,46,.18);line-height:1;flex-shrink:0;min-width:56px;text-align:right;transition:color .38s}
.g-step:hover .g-num{color:var(--red)}
.g-step-title{font-family:var(--fD);font-size:1.55rem;font-weight:600;color:var(--t0);margin-bottom:.6rem;transition:color .4s;line-height:1.15}
.g-step:hover .g-step-title{color:var(--gold2)}
.g-step-text{font-family:var(--fB);font-size:.88rem;color:var(--t3);line-height:1.85;font-weight:300;transition:color .4s}
.g-right{position:sticky;top:7rem}
.g-benefits{background:var(--b0);border:1px solid var(--b1);padding:4rem;position:relative;overflow:hidden;backdrop-filter:blur(14px);transition:border-color .4s}
html:not(.dark) .g-benefits{background:rgba(255,255,255,.72)}
.g-benefits::before{content:'';position:absolute;top:0;left:0;right:0;height:1px;background:linear-gradient(90deg,var(--red),var(--gold2),var(--red));background-size:200% auto;animation:v6border 4s linear infinite}
.g-benefit{display:flex;align-items:flex-start;gap:14px;padding:.9rem 0;border-bottom:1px solid var(--b0);transition:all .35s}
.g-benefit:last-child{border-bottom:none}
.g-benefit:hover{padding-left:.5rem}
.g-bdot{width:20px;height:20px;border-radius:50%;flex-shrink:0;margin-top:2px;background:linear-gradient(135deg,var(--red),var(--gold));display:flex;align-items:center;justify-content:center;font-size:.5rem;color:#fff;transition:transform .38s var(--eS)}
.g-benefit:hover .g-bdot{transform:scale(1.3)}
.g-btext{font-family:var(--fB);font-size:.88rem;color:var(--t2);line-height:1.65;transition:color .4s}
.g-benefit:hover .g-btext{color:var(--t0)}
.g-btns{display:flex;flex-direction:column;gap:.9rem;margin-top:2.8rem}
.g-helpcard{display:flex;align-items:center;gap:1.5rem;background:var(--b0);border:1px solid var(--b1);padding:2.2rem 2.8rem;margin-top:1.4rem;text-decoration:none;color:inherit;transition:all .42s var(--eL)}
html:not(.dark) .g-helpcard{background:rgba(255,255,255,.6)}
.g-helpcard:hover{border-color:rgba(200,168,76,.28);transform:translateY(-4px);box-shadow:0 22px 58px rgba(0,0,0,.35)}
.g-helpicon{width:54px;height:54px;flex-shrink:0;background:linear-gradient(135deg,var(--red),#780e16);display:flex;align-items:center;justify-content:center;font-size:1.3rem;color:#fff;box-shadow:0 8px 28px var(--rglow)}
.g-helptitle{font-family:var(--fD);font-size:1.2rem;font-weight:600;color:var(--t0);margin-bottom:.22rem;transition:color .4s}
.g-helpsub{font-family:var(--fM);font-size:.62rem;letter-spacing:.12em;color:var(--t3);transition:color .4s}

/* ════════════════════════
   ⑫ CTA MONUMENTAL v6
════════════════════════ */
.cta{padding:14rem 8rem;background:var(--void);position:relative;overflow:hidden;transition:background .4s}
@media(max-width:1024px){.cta{padding:9rem 2.5rem}}
.cta::before{content:'';position:absolute;inset:0;pointer-events:none;background:radial-gradient(ellipse 800px 500px at 12% 50%,rgba(184,32,46,.12),transparent),radial-gradient(ellipse 600px 400px at 88% 50%,rgba(200,168,76,.08),transparent)}
.cta__inner{max-width:1040px;margin:0 auto;text-align:center;position:relative;z-index:1}
.cta__ornament{display:flex;align-items:center;justify-content:center;gap:1.8rem;margin-bottom:6rem}
.cta__ornament::before,.cta__ornament::after{content:'';flex:1;height:1px;background:linear-gradient(90deg,transparent,rgba(200,168,76,.28))}
.cta__ornament::after{background:linear-gradient(270deg,transparent,rgba(200,168,76,.28))}
.cta__ornament span{font-family:var(--fM);font-size:.54rem;letter-spacing:.32em;text-transform:uppercase;color:rgba(200,168,76,.35);white-space:nowrap;padding:0 .8rem}
.cta__seal{width:70px;height:70px;border-radius:50%;border:1px solid var(--gold);display:flex;align-items:center;justify-content:center;font-family:var(--fD);font-size:1.8rem;color:var(--gold);animation:v6spinSlow 28s linear infinite;position:relative}
.cta__seal::before{content:'';position:absolute;inset:-8px;border:1px dashed rgba(200,168,76,.3);border-radius:50%;animation:v6spinSlow 40s linear infinite reverse}
.cta__title{font-family:var(--fD);font-size:clamp(3.5rem,8vw,8rem);font-weight:600;letter-spacing:-.01em;line-height:.88;color:var(--t0);transition:color .4s}
.cta__title em{font-style:italic;font-weight:300;display:block;font-size:.62em;margin-top:.3em;letter-spacing:.04em;font-family:var(--fF)}
.cta__sub{font-family:var(--fB);font-size:1.05rem;color:var(--t3);line-height:1.92;margin-top:2.4rem;max-width:580px;margin-left:auto;margin-right:auto;font-weight:300;transition:color .4s}
.cta__actions{display:flex;align-items:center;justify-content:center;gap:1.5rem;flex-wrap:wrap;margin-top:5rem}
.cta__colophon{display:flex;align-items:center;justify-content:center;gap:2rem;margin-top:7rem;padding-top:2.5rem;border-top:1px solid var(--b1);flex-wrap:wrap}
.cta__col-item{font-family:var(--fM);font-size:.54rem;letter-spacing:.2em;text-transform:uppercase;color:var(--t4);display:flex;align-items:center;gap:8px;transition:color .4s}
.cta__col-item i{color:var(--gold);font-size:.72rem}
</style>

<!-- Cursor -->
<div class="v6-cursor" id="v6c" aria-hidden="true"></div>
<div class="v6-cursor-trail" id="v6ct" aria-hidden="true"></div>
<!-- Noise + Progress -->
<div class="v6-noise" aria-hidden="true"></div>
<div class="v6-prog" id="v6p"></div>

<div class="v6">

<!-- ════ ① HERO ════ -->
<section class="hero">
  <div class="h-aur"><div class="h-orb h-orb-1"></div><div class="h-orb h-orb-2"></div><div class="h-orb h-orb-3"></div></div>
  <div class="h-grid" aria-hidden="true"></div>
  <div class="h-bg">
    <video autoplay muted loop playsinline style="position:absolute;inset:0">
      <source src="{{ asset('videos/hero-driving.mp4') }}" type="video/mp4">
    </video>
    <img src="{{ asset('images/autoecole.jpeg') }}" alt="" style="position:absolute;inset:0">
    <div class="h-bg-grad"></div>
  </div>
  <div class="h-strip" aria-hidden="true">
    <div class="h-strip__pg">VOL. {{ date('Y') }}</div>
    <div class="h-strip__vert"><div class="h-strip__track">AE-FAGARU · EXCELLENCE &amp; FORMATION · DAKAR SÉNÉGAL · AE-FAGARU · EXCELLENCE &amp; FORMATION · DAKAR SÉNÉGAL ·</div></div>
    <div class="h-strip__pg">P.01</div>
  </div>
  <div class="h-issue">
    <span style="font-family:var(--fM);font-size:.48rem;letter-spacing:.3em;text-transform:uppercase;color:var(--t3)">Vol. {{ date('Y') }}</span>
    <span style="width:1px;height:20px;background:var(--b2)"></span>
    <span style="font-family:var(--fM);font-size:.5rem;letter-spacing:.2em;text-transform:uppercase;color:var(--gold);animation:v6flicker 3s ease-in-out infinite">● Live</span>
    <span style="width:1px;height:20px;background:var(--b2)"></span>
    <span style="font-family:var(--fM);font-size:.48rem;letter-spacing:.24em;text-transform:uppercase;color:var(--t3)">Dakar · Sénégal</span>
  </div>
  <div class="h-inner">
    <div style="position:relative">
      <div class="h-bgnum" aria-hidden="true">{{ date('Y') - 2010 }}</div>
      <div class="h-eyebrow"><div class="h-dot"></div><span class="v6-mono">{{ __('about.discover_history') }}</span></div>
      <h1 class="h-title" data-reveal-text="{{ __('about.hero_title_line1') }}"></h1>
      <em class="g-red" style="font-family:var(--fF);font-style:italic;font-weight:300;font-size:clamp(2.8rem,6.6vw,6.3rem);display:block;letter-spacing:.04em;margin-top:.28em;line-height:1.05;animation:v6wordIn 1.2s var(--eL) .9s both">{{ __('about.hero_title_line2') }}</em>
      <p class="h-sub"><span class="drop">{{ mb_substr(__('about.hero_subtitle'), 0, 1) }}</span>{{ mb_substr(__('about.hero_subtitle'), 1) }}</p>
      <div class="h-actions">
        <a href="{{ route('contact.index') }}" class="v6-btn v6-btn-crim"><span>{{ __('about.hero_cta') }}</span><i class="fas fa-arrow-right"></i></a>
        <a href="#mission" class="v6-btn v6-btn-outline"><i class="fas fa-play" style="font-size:.6rem"></i><span>Notre histoire</span></a>
      </div>
    </div>
    <div class="h-right">
      <div class="h-frame">
        <img src="{{ asset('images/ae.jpeg') }}" alt="AE-FAGARU">
        <div class="h-frame-scan"></div>
        <div class="h-badge">{{ date('Y') - 2010 }}+<small>Années</small></div>
        <div class="h-imgstats">
          <div class="h-imgstat"><strong class="g-gold" data-count="5000">0</strong><span>Élèves</span></div>
          <div class="h-stat-sep"></div>
          <div class="h-imgstat"><strong data-count="{{ date('Y') - 2010 }}">0</strong><span>Années</span></div>
          <div class="h-stat-sep"></div>
          <div class="h-imgstat"><strong data-count="50">0</strong><span>Véhicules</span></div>
        </div>
      </div>
    </div>
  </div>
  <div class="h-bar">
    <div class="h-cert"><i class="fas fa-award"></i>Auto-école certifiée</div>
    <div class="h-cert"><i class="fas fa-shield-alt"></i>Sécurité garantie</div>
    <div class="h-cert"><i class="fas fa-graduation-cap"></i>Moniteurs agréés</div>
    <div class="h-cert"><i class="fas fa-map-marker-alt"></i>Dakar, Sénégal</div>
  </div>
  <div class="h-scroll"><span>Scroll</span><div class="h-scroll-line"></div></div>
</section>

<!-- ════ ② TICKER CARMIN ════ -->
<div class="ticker" aria-hidden="true">
  <div class="ticker__track">
    AE-FAGARU <span class="ticker__sep">✦</span> Excellence &amp; Formation <span class="ticker__sep">✦</span> Permis de Conduire <span class="ticker__sep">✦</span> Moniteurs Experts <span class="ticker__sep">✦</span> Depuis {{ date('Y') - 2010 }} Ans <span class="ticker__sep">✦</span> 5000+ Élèves Formés <span class="ticker__sep">✦</span> Concession Automobile <span class="ticker__sep">✦</span> Dakar · Sénégal <span class="ticker__sep">✦</span>
    AE-FAGARU <span class="ticker__sep">✦</span> Excellence &amp; Formation <span class="ticker__sep">✦</span> Permis de Conduire <span class="ticker__sep">✦</span> Moniteurs Experts <span class="ticker__sep">✦</span> Depuis {{ date('Y') - 2010 }} Ans <span class="ticker__sep">✦</span> 5000+ Élèves Formés <span class="ticker__sep">✦</span> Concession Automobile <span class="ticker__sep">✦</span> Dakar · Sénégal <span class="ticker__sep">✦</span>
  </div>
</div>

<!-- ════ ③ MISSION ════ -->
<section class="mission" id="mission">
  <div class="m-imgcol rv d1">
    <img src="{{ asset('images/autoecole.jpeg') }}" alt="{{ __('about.mission_title') }}">
    <div class="m-img-grad"></div><div class="m-img-scan"></div>
    <div class="m-bignum" aria-hidden="true">{{ date('Y') - 2010 }}</div>
  </div>
  <div class="m-textcol rv d2">
    <div class="m-badge">{{ date('Y') - 2010 }}+<small>Années</small></div>
    <span class="v6-mono">Notre Mission</span>
    <h2 class="m-title">{{ __('about.mission_title') }}<em>{{ __('about.mission_highlight') }}</em></h2>
    <p class="m-body">{{ __('about.mission_text_1') }}</p>
    <p class="m-body" style="margin-top:1rem">{{ __('about.mission_text_2', ['years' => date('Y') - 2010]) }}</p>
    <div class="m-pills">
      <div class="m-pill"><i class="fas fa-shield-alt"></i><span>Sécurité garantie</span></div>
      <div class="m-pill"><i class="fas fa-star"></i><span>Excellence service</span></div>
      <div class="m-pill"><i class="fas fa-users"></i><span>5000+ élèves</span></div>
      <div class="m-pill"><i class="fas fa-car"></i><span>Flotte premium</span></div>
    </div>
  </div>
</section>

<!-- ════ ④ TICKER GOLD ════ -->
<div class="ticker2" aria-hidden="true">
  <div class="ticker2__track">
    PERMIS B <span class="ticker2__sep">·</span> CODE DE LA ROUTE <span class="ticker2__sep">·</span> FORMATION ACCÉLÉRÉE <span class="ticker2__sep">·</span> PERFECTIONNEMENT <span class="ticker2__sep">·</span> MONITEURS CERTIFIÉS <span class="ticker2__sep">·</span> 98% DE RÉUSSITE <span class="ticker2__sep">·</span>
    PERMIS B <span class="ticker2__sep">·</span> CODE DE LA ROUTE <span class="ticker2__sep">·</span> FORMATION ACCÉLÉRÉE <span class="ticker2__sep">·</span> PERFECTIONNEMENT <span class="ticker2__sep">·</span> MONITEURS CERTIFIÉS <span class="ticker2__sep">·</span> 98% DE RÉUSSITE <span class="ticker2__sep">·</span>
  </div>
</div>

<!-- ════ ⑤ GALLERY DOUBLE ROW ════ -->
<section class="gallery">
  <div class="gallery__head rv">
    <span class="v6-mono">Galerie</span>
    <h2 class="gallery__title" style="margin-top:1.5rem">{{ __('gallery.title_highlight') }}<br><em>{{ __('gallery.title') }}</em></h2>
    <p class="gallery__sub">{{ __('gallery.description') }}</p>
  </div>
  <div style="overflow:hidden;margin-bottom:1.4rem">
    <div class="gallery__row gallery__row--fwd">
      @foreach(range(1,8) as $i)<div class="gallery__item"><img src="{{ asset('images/flotte/voiture'.(($i%5)+1).'.jpeg') }}" alt=""><div class="gallery__zoom"><i class="fas fa-expand"></i></div><div class="gallery__cap"><p>Véhicule Premium {{ $i }}<br>Disponible en formation</p></div></div>@endforeach
      @foreach(range(1,8) as $i)<div class="gallery__item"><img src="{{ asset('images/flotte/voiture'.(($i%5)+1).'.jpeg') }}" alt=""><div class="gallery__zoom"><i class="fas fa-expand"></i></div><div class="gallery__cap"><p>Véhicule Premium {{ $i }}<br>Disponible en formation</p></div></div>@endforeach
    </div>
  </div>
  <div style="overflow:hidden">
    <div class="gallery__row gallery__row--rev">
      @foreach(range(1,8) as $i)<div class="gallery__item"><img src="{{ asset('images/flotte/voiture'.(((9-$i)%5)+1).'.jpeg') }}" alt=""><div class="gallery__zoom"><i class="fas fa-expand"></i></div><div class="gallery__cap"><p>Moniteur Expert<br>Formation personnalisée</p></div></div>@endforeach
      @foreach(range(1,8) as $i)<div class="gallery__item"><img src="{{ asset('images/flotte/voiture'.(((9-$i)%5)+1).'.jpeg') }}" alt=""><div class="gallery__zoom"><i class="fas fa-expand"></i></div><div class="gallery__cap"><p>Moniteur Expert<br>Formation personnalisée</p></div></div>@endforeach
    </div>
  </div>
</section>

<!-- ════ ⑥ STATS BAND v6 ════ -->
<section class="stats-band">
  <div class="stats-grid">
    <div class="stat-item rv d1">
      <div class="stat-num g-gold"><span data-count="5000">0</span><span class="stat-suffix">+</span></div>
      <div class="stat-label">Élèves formés</div>
    </div>
    <div class="stat-item rv d2">
      <div class="stat-num g-red"><span data-count="{{ date('Y') - 2010 }}">0</span><span class="stat-suffix">ans</span></div>
      <div class="stat-label">D'expérience</div>
    </div>
    <div class="stat-item rv d3">
      <div class="stat-num g-gold"><span data-count="98">0</span><span class="stat-suffix">%</span></div>
      <div class="stat-label">Taux de réussite</div>
    </div>
    <div class="stat-item rv d4">
      <div class="stat-num g-red"><span data-count="50">0</span><span class="stat-suffix">+</span></div>
      <div class="stat-label">Véhicules</div>
    </div>
  </div>
</section>

<!-- ════ ⑦ VALUES ════ -->
<section class="values">
  <div class="v-bgtext" aria-hidden="true">VALEURS</div>
  <div class="rv"><span class="v6-mono">Nos Valeurs</span><h2 class="v-title">{{ __('about.values_title') }}</h2></div>
  <div class="v-grid">
    @foreach([['fa-shield-alt','security'],['fa-star','excellence'],['fa-handshake','trust']] as $i=>[$icon,$key])
    <div class="v-card rv d{{ $i+1 }}" data-n="0{{ $i+1 }}">
      <div class="v-num">0{{ $i+1 }}</div>
      <div class="v-icon"><i class="fas {{ $icon }}"></i></div>
      <h3 class="v-card-title">{{ __('about.value_'.$key.'_title') }}</h3>
      <p class="v-card-text">{{ __('about.value_'.$key.'_text') }}</p>
    </div>
    @endforeach
  </div>
</section>

<!-- ════ ⑧ TESTIMONIALS v6 ════ -->
<section class="testimonials">
  <div class="t-bgquote" aria-hidden="true">"</div>
  <div class="rv">
    <span class="v6-mono">Témoignages</span>
    <h2 class="t-title">{{ __('about.testimonials_title') }}<em>{{ __('about.testimonials_highlight') }}</em></h2>
  </div>
  <div class="t-carousel rv d2">
    <div class="t-track" id="tTrack">
      @foreach(range(1, 5) as $i)
      @php
        $fullName = __('about.testimonial_'.$i.'_name');
        $nameParts = explode(' ', $fullName);
        $firstInitial = mb_substr($nameParts[0] ?? '', 0, 1);
        $lastInitial = mb_substr($nameParts[1] ?? '', 0, 1);
        $initials = mb_strtoupper($firstInitial . $lastInitial);
      @endphp
      <div class="t-card">
        <div class="t-stars">
          <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
        </div>
        <p class="t-quote">« {{ __('about.testimonial_'.$i.'_quote') }} »</p>
        <div class="t-author">
          <div class="t-avatar">{{ $initials }}</div>
          <div class="t-author-info">
            <div class="t-author-name">{{ $fullName }}</div>
            <div class="t-author-meta">{{ __('about.testimonial_'.$i.'_role') }}</div>
          </div>
        </div>
      </div>
      @endforeach
    </div>
    <div class="t-nav">
      <button onclick="document.getElementById('tTrack').scrollBy({left:-480,behavior:'smooth'})" aria-label="Précédent"><i class="fas fa-arrow-left"></i></button>
      <button onclick="document.getElementById('tTrack').scrollBy({left:480,behavior:'smooth'})" aria-label="Suivant"><i class="fas fa-arrow-right"></i></button>
    </div>
  </div>
</section>

<!-- ════ ⑨ TIMELINE v6 ════ -->
<section class="timeline">
  <div class="rv">
    <span class="v6-mono">Notre Histoire</span>
    <h2 class="tl-title">{{ __('about.timeline_title') }}<em>{{ __('about.timeline_highlight') }}</em></h2>
  </div>
  <div class="tl-list">
    @php
      $years = [
        ['y' => 2010, 'active' => false],
        ['y' => 2013, 'active' => false],
        ['y' => 2016, 'active' => false],
        ['y' => 2019, 'active' => false],
        ['y' => 2022, 'active' => false],
        ['y' => date('Y'), 'active' => true],
      ];
    @endphp
    @foreach($years as $i => $item)
      @php $y = $item['y']; $yearKey = $item['active'] ? 'current' : $y; @endphp
      <div class="tl-item rv d{{ min($i+1, 6) }} {{ $item['active'] ? 'active' : '' }}">
        <div class="tl-year">{{ $y }}</div>
        <div class="tl-headline">{{ __('about.timeline_'.$yearKey.'_title') }}</div>
        <div class="tl-desc">{{ __('about.timeline_'.$yearKey.'_desc') }}</div>
      </div>
    @endforeach
  </div>
</section>

<!-- ════ ⑩ DNA ════ -->
<section class="dna">
  <div class="rv"><span class="v6-mono">Notre ADN</span><h2 style="font-family:var(--fD);font-size:clamp(3rem,6vw,7rem);font-weight:600;letter-spacing:-.01em;line-height:.88;color:var(--t0);margin-top:1.5rem">{{ __('about.dna_title') }}</h2></div>
  <div class="dna__grid">
    @foreach([['fa-shield-alt','security'],['fa-graduation-cap','excellence'],['fa-handshake','trust']] as $i=>[$icon,$key])
    <div class="dna-card rv d{{ $i+1 }}"><i class="fas {{ $icon }} dna-icon"></i><div class="dna-title">{{ __('about.dna_'.$key.'_title') }}</div></div>
    @endforeach
  </div>
</section>

@guest
<!-- ════ ⑪ GUIDE ════ -->
<section class="guide">
  <div class="rv">
    <span class="v6-mono">Guide Client</span>
    <h2 class="guide__title">{{ __('guest_guide.title_highlight') }}<em>{{ __('guest_guide.title') }}</em></h2>
    <p style="font-family:var(--fB);font-size:.96rem;color:var(--t3);line-height:1.92;margin-top:1.8rem;max-width:540px;font-weight:300">{{ __('guest_guide.subtitle') }}</p>
  </div>
  <div class="guide__inner">
    <div>
      @foreach(['step1','step2','step3','step4'] as $i=>$s)
      <div class="g-step rv d{{ $i+1 }}">
        <div class="g-num">0{{ $i+1 }}</div>
        <div><h3 class="g-step-title">{{ __('guest_guide.'.$s.'_title') }}</h3><p class="g-step-text">{{ __('guest_guide.'.$s.'_text') }}</p></div>
      </div>
      @endforeach
    </div>
    <div class="g-right rv d2">
      <div class="g-benefits">
        <span class="v6-mono" style="margin-bottom:2rem;display:block">{{ __('guest_guide.benefits_title') }}</span>
        @foreach(range(1,5) as $i)<div class="g-benefit"><div class="g-bdot"><i class="fas fa-check" style="font-size:.48rem"></i></div><p class="g-btext">{{ __('guest_guide.benefit_'.$i) }}</p></div>@endforeach
        <div class="g-btns">
          <a href="{{ route('register') }}" class="v6-btn v6-btn-gold" style="justify-content:center"><i class="fas fa-user-plus"></i><span>{{ __('guest_guide.btn_register') }}</span></a>
          <a href="{{ route('login') }}" class="v6-btn v6-btn-outline" style="justify-content:center"><i class="fas fa-sign-in-alt"></i><span>{{ __('guest_guide.btn_login') }}</span></a>
        </div>
      </div>
      <a href="{{ route('contact.index') }}" class="g-helpcard">
        <div class="g-helpicon"><i class="fas fa-headset"></i></div>
        <div><div class="g-helptitle">{{ __('guest_guide.help_title') }}</div><div class="g-helpsub">{{ __('guest_guide.btn_support') }} →</div></div>
      </a>
    </div>
  </div>
</section>
@endguest

<!-- ════ ⑫ CTA ════ -->
<section class="cta">
  <div class="cta__inner rv">
    <div class="cta__ornament">
      <div class="cta__seal"><i class="fas fa-crown"></i></div>
    </div>
    <h2 class="cta__title">{{ __('about.cta_title') }}<em class="g-red">{{ __('about.cta_text') }}</em></h2>
    <p class="cta__sub">{{ __('about.cta_sub') }}</p>
    <div class="cta__actions">
      <a href="{{ route('contact.index') }}" class="v6-btn v6-btn-crim"><span>{{ __('about.cta_contact') }}</span><i class="fas fa-arrow-right"></i></a>
      <a href="{{ route('home') }}" class="v6-btn v6-btn-outline"><i class="fas fa-home" style="font-size:.72rem"></i><span>Accueil</span></a>
    </div>
    <div class="cta__colophon">
      <div class="cta__col-item"><i class="fas fa-award"></i>Certifié</div>
      <div class="cta__col-item"><i class="fas fa-shield-alt"></i>Sécurisé</div>
      <div class="cta__col-item"><i class="fas fa-star"></i>Excellence</div>
      <div class="cta__col-item"><i class="fas fa-map-marker-alt"></i>Dakar, Sénégal</div>
    </div>
  </div>
</section>

</div>

<script>
/* ── Progress ── */
const vp = document.getElementById('v6p');
window.addEventListener('scroll', () => {
  const h = document.documentElement;
  vp.style.transform = `scaleX(${h.scrollTop/(h.scrollHeight-h.clientHeight)||0})`;
}, { passive:true });

/* ── Reveal ── */
const obs = new IntersectionObserver(
  entries => entries.forEach(e => { if(e.isIntersecting) e.target.classList.add('on'); }),
  { threshold:.07, rootMargin:'0px 0px -60px 0px' }
);
document.querySelectorAll('.rv').forEach(el => obs.observe(el));

/* ── Hero title letter-by-letter reveal ── */
document.querySelectorAll('[data-reveal-text]').forEach(el => {
  const txt = el.dataset.revealText;
  if(!txt) return;
  const words = txt.split(' ');
  el.innerHTML = words.map(w => {
    const letters = w.split('').map((l, i) =>
      `<span class="letter" style="animation-delay:${.4 + i*.04}s">${l}</span>`
    ).join('');
    return `<span class="word">${letters}</span>`;
  }).join(' ');
});

/* ── Custom cursor with click effect ── */
const cur = document.getElementById('v6c');
const curt = document.getElementById('v6ct');
if(cur && curt && window.matchMedia('(hover:hover)').matches) {
  let cx=0,cy=0,tx=0,ty=0;
  document.addEventListener('mousemove', e => { cx=e.clientX; cy=e.clientY; });
  document.addEventListener('mousedown', ()=>cur.classList.add('click'));
  document.addEventListener('mouseup', ()=>cur.classList.remove('click'));
  (function anim(){
    cur.style.left=cx+'px'; cur.style.top=cy+'px';
    tx+=(cx-tx)*.12; ty+=(cy-ty)*.12;
    curt.style.left=tx+'px'; curt.style.top=ty+'px';
    requestAnimationFrame(anim);
  })();
  document.querySelectorAll('a,button,.v6-btn,.v-card,.dna-card,.g-step,.m-pill,.gallery__item,.t-card,.tl-item').forEach(el => {
    el.addEventListener('mouseenter', ()=>cur.classList.add('hover'));
    el.addEventListener('mouseleave', ()=>cur.classList.remove('hover'));
  });
}

/* ── Hero BG parallax ── */
const hbg = document.querySelector('.h-bg video, .h-bg img');
window.addEventListener('scroll', () => {
  if(hbg) hbg.style.transform=`scale(1.06) translateY(${scrollY*.09}px)`;
}, { passive:true });

/* ── Magnetic buttons ── */
document.querySelectorAll('.v6-btn-crim,.v6-btn-gold').forEach(btn => {
  btn.addEventListener('mousemove', e => {
    const r=btn.getBoundingClientRect();
    btn.style.transform=`translate(${(e.clientX-r.left-r.width/2)*.16}px,${(e.clientY-r.top-r.height/2)*.16}px) translateY(-4px)`;
  });
  btn.addEventListener('mouseleave', ()=>btn.style.transform='');
});

/* ── Gallery touch ── */
document.querySelectorAll('.gallery__row').forEach(t => {
  t.addEventListener('touchstart', ()=>t.style.animationPlayState='paused', {passive:true});
  t.addEventListener('touchend', ()=>t.style.animationPlayState='running');
});

/* ── Count-up with easing ── */
const countEls = document.querySelectorAll('[data-count]');
const countObs = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if(!e.isIntersecting) return;
    const el = e.target;
    const target = parseInt(el.dataset.count, 10);
    const duration = 2200;
    const start = performance.now();
    const ease = t => 1 - Math.pow(1 - t, 3);
    (function tick(now){
      const p = Math.min((now - start) / duration, 1);
      el.textContent = Math.round(target * ease(p)).toLocaleString('fr-FR');
      if(p < 1) requestAnimationFrame(tick);
    })(start);
    countObs.unobserve(el);
  });
}, {threshold:.5});
countEls.forEach(el => countObs.observe(el));

/* ── Noise sync ── */
new MutationObserver(()=>{
  const n=document.querySelector('.v6-noise');
  if(n){n.style.display='none';requestAnimationFrame(()=>n.style.display='');}
}).observe(document.documentElement, {attributes:true, attributeFilter:['class']});

/* ── Smooth scroll for anchors ── */
document.querySelectorAll('a[href^="#"]').forEach(a => {
  a.addEventListener('click', e => {
    const id = a.getAttribute('href');
    if(id.length > 1) {
      const target = document.querySelector(id);
      if(target) { e.preventDefault(); target.scrollIntoView({behavior:'smooth',block:'start'}); }
    }
  });
});

/* ── Gallery items click pause ── */
document.querySelectorAll('.gallery__item').forEach(item => {
  item.addEventListener('click', () => {
    const row = item.closest('.gallery__row');
    if(row) {
      row.style.animationPlayState = row.style.animationPlayState === 'paused' ? 'running' : 'paused';
    }
  });
});
</script>
@endsection