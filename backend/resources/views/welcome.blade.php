@extends('layouts.app')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600&family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,300;1,9..144,400;1,9..144,500&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600;9..40,700&family=DM+Mono:wght@400;500&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@endpush

@section('content')
<style>
/* ═══════════════════════════════════════════════════════════════════
   AE-FAGARU — LUXURY AUTOMOTIVE EDITORIAL v4 ULTIMATE
   MAX PRESTIGE · Gold Vermeil · Encre · Editorial Cinema
   Bebas Neue · Cormorant Garamond · Fraunces · Instrument Serif · DM Sans
═══════════════════════════════════════════════════════════════════ */

:root {
    --bg:    #030305;
    --bg-1:  #07070c;
    --bg-2:  #0c0d14;
    --bg-3:  #12141f;
    --bg-4:  #191c2a;

    --t1:    #f2f0e8;
    --t2:    #b8bac8;
    --t3:    #6a6d82;
    --t4:    #35384e;

    --b0:    rgba(255,255,255,.028);
    --b1:    rgba(255,255,255,.055);
    --b2:    rgba(255,255,255,.095);
    --b3:    rgba(255,255,255,.16);

    --gold:  #c8a44a;
    --gh:    #e8ca7c;
    --gp:    #f6e8b8;
    --gd:    #9c7a22;
    --gx:    rgba(200,164,74,.07);
    --gxx:   rgba(200,164,74,.16);
    --glow:  rgba(200,164,74,.32);
    --amb:   #d4820a;
    --amb2:  #f0a030;
    --elec:  #4a7ef5;
    --emer:  #2ea876;
    --crim:  #c41e2e;

    --fD:'Bebas Neue',sans-serif;
    --fS:'Cormorant Garamond',serif;
    --fF:'Fraunces','Cormorant Garamond',serif;
    --fI:'Instrument Serif','Cormorant Garamond',serif;
    --fB:'DM Sans',sans-serif;
    --fM:'DM Mono',monospace;
    --eL:cubic-bezier(.19,1,.22,1);
    --eS:cubic-bezier(.34,1.56,.64,1);
    --eC:cubic-bezier(.77,0,.175,1);
    --eM:cubic-bezier(.65,.05,.36,1);
}

html:not(.dark) {
    --bg:#eeecf0; --bg-1:#e8e6ee; --bg-2:#e0dde8; --bg-3:#d8d5e2; --bg-4:#cec9dc;
    --t1:#0a0b14; --t2:#2a2d42; --t3:#6a6e88; --t4:#a8acc4;
    --b0:rgba(0,0,0,.032); --b1:rgba(0,0,0,.06); --b2:rgba(0,0,0,.1); --b3:rgba(0,0,0,.16);
    --gold:#9e7820; --gh:#c2962e; --gd:#76540e;
    --gx:rgba(158,120,32,.07); --gxx:rgba(158,120,32,.15); --glow:rgba(158,120,32,.22);
}

/* ── RESET ── */
.ae4*,.ae4 *::before,.ae4 *::after{box-sizing:border-box;margin:0;padding:0}
.ae4{background:var(--bg);color:var(--t1);font-family:var(--fB);overflow-x:hidden;transition:background .38s,color .38s;position:relative}
.ae4 a{text-decoration:none;color:inherit}

/* ── Paper texture (subtle) ── */
.ae4::before{
  content:'';position:fixed;inset:0;z-index:0;pointer-events:none;opacity:.04;
  background-image:url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='200' height='200'><filter id='n'><feTurbulence type='fractalNoise' baseFrequency='.7' numOctaves='2'/><feColorMatrix values='0 0 0 0 .5 0 0 0 0 .45 0 0 0 0 .35 0 0 0 1 0'/></filter><rect width='200' height='200' filter='url(%23n)'/></svg>");
}

/* ── Custom cursor ── */
@media(hover:hover){
  .ae4{cursor:none}
  .ae4-cursor{position:fixed;width:14px;height:14px;border:1.5px solid var(--gold);border-radius:50%;pointer-events:none;z-index:99999;transform:translate(-50%,-50%);transition:width .35s var(--eL),height .35s var(--eL),border-color .3s,background .3s;mix-blend-mode:difference}
  .ae4-cursor-trail{position:fixed;width:5px;height:5px;background:var(--gold);border-radius:50%;pointer-events:none;z-index:99998;transform:translate(-50%,-50%);transition:opacity .4s;mix-blend-mode:difference}
  .ae4-cursor.hover{width:56px;height:56px;border-color:var(--crim);mix-blend-mode:normal;background:rgba(196,30,46,.12)}
  .ae4-cursor.click{width:36px;height:36px;border-color:var(--gh)}
}

/* ════════════════════════════════════
   KEYFRAMES
════════════════════════════════════ */
@keyframes g4Gold   {0%{background-position:-400% center}100%{background-position:400% center}}
@keyframes g4Grain  {0%,100%{transform:translate(0,0)}20%{transform:translate(-2%,-3%)}40%{transform:translate(3%,-1%)}60%{transform:translate(-1%,4%)}80%{transform:translate(2%,-2%)}}
@keyframes g4Aur1   {0%,100%{transform:translate(0,0) scale(1)}50%{transform:translate(2%,4%) scale(1.06)}}
@keyframes g4Aur2   {0%,100%{transform:translate(0,0) scale(1)}50%{transform:translate(-4%,-3%) scale(1.09)}}
@keyframes g4Float  {0%,100%{transform:translateY(0)}50%{transform:translateY(-18px)}}
@keyframes g4FloatR {0%,100%{transform:translateY(0) rotate(0deg)}33%{transform:translateY(-20px) rotate(1.2deg)}66%{transform:translateY(-9px) rotate(-1.2deg)}}
@keyframes g4Pulse  {0%,100%{opacity:1;transform:scale(1)}50%{opacity:.45;transform:scale(.82)}}
@keyframes g4Up     {from{opacity:0;transform:translateY(70px);filter:blur(6px)}to{opacity:1;transform:none;filter:none}}
@keyframes g4Count  {from{opacity:0;transform:scale(1.6);filter:blur(12px)}to{opacity:1;transform:none;filter:blur(0)}}
@keyframes g4Border {0%{background-position:0% 50%}100%{background-position:300% 50%}}
@keyframes g4Marquee{from{transform:translateX(0)}to{transform:translateX(-50%)}}
@keyframes g4LineGrow{from{transform:scaleX(0);transform-origin:left}to{transform:scaleX(1);transform-origin:left}}
@keyframes g4Scan   {0%{top:-80%}100%{top:180%}}
@keyframes g4Shim   {0%{left:-60%}40%{left:130%}100%{left:130%}}
@keyframes g4VertText{from{transform:translateY(0)}to{transform:translateY(-50%)}}
@keyframes g4SpinSlow{from{transform:rotate(0)}to{transform:rotate(360deg)}}
@keyframes g4LetterUp {from{opacity:0;transform:translateY(100%) rotate(5deg)}to{opacity:1;transform:translateY(0) rotate(0)}}
@keyframes g4DropCap {from{opacity:0;transform:translateY(30px) scale(.7) rotate(-12deg)}to{opacity:1;transform:none}}
@keyframes g4FadeIn  {from{opacity:0}to{opacity:1}}
@keyframes g4Flicker {0%,100%{opacity:1}50%{opacity:.7}}
@keyframes g4Breathe {0%,100%{transform:scale(1);filter:drop-shadow(0 0 8px var(--glow))}50%{transform:scale(1.03);filter:drop-shadow(0 0 22px var(--glow))}}

/* ── Noise + Progress ── */
.ae4-noise{
    position:fixed;inset:0;z-index:9998;pointer-events:none;
    background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
    background-size:200px;animation:g4Grain .42s steps(1) infinite;
}
html.dark .ae4-noise{opacity:.022}
html:not(.dark) .ae4-noise{opacity:.009}

.ae4-prog{
    position:fixed;top:0;left:0;right:0;height:2px;z-index:9999;
    background:linear-gradient(90deg,var(--crim),var(--gold),var(--gh),var(--gold),var(--crim));
    background-size:300% auto;animation:g4Gold 5s linear infinite;
    transform-origin:left;transform:scaleX(0);
    box-shadow:0 0 18px var(--glow);
}
.ae4-prog::after{
    content:'';position:absolute;top:0;right:0;width:12px;height:100%;
    background:var(--gp);border-radius:50%;
    box-shadow:0 0 12px var(--gh),0 0 24px var(--glow);
    animation:g4Pulse 1.4s ease-in-out infinite;
}

.gold{
    background:linear-gradient(90deg,var(--amb) 0%,var(--gh) 30%,var(--gp) 50%,var(--gh) 70%,var(--amb) 100%);
    background-size:400% auto;
    -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
    animation:g4Gold 5s linear infinite;
}
.gold-red{
    background:linear-gradient(90deg,var(--crim) 0%,var(--gold) 45%,var(--gh) 60%,var(--gold) 80%,var(--crim) 100%);
    background-size:400% auto;
    -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
    animation:g4Gold 5s linear infinite;
}

.ae4-rule{height:1px;background:linear-gradient(to right,transparent,rgba(200,164,74,.42),transparent)}
.ae4-rule--h{height:1px;background:linear-gradient(to right,transparent,rgba(200,164,74,.7) 25%,rgba(200,164,74,.7) 75%,transparent)}

.ae4-label{
    font-family:var(--fM);font-size:.62rem;font-weight:700;letter-spacing:.28em;text-transform:uppercase;
    color:var(--gold);display:inline-flex;align-items:center;gap:12px;
}
.ae4-label::before{content:'';width:28px;height:1px;background:var(--gold);flex-shrink:0;opacity:.7}

/* Reveal */
.rv{opacity:0;transform:translateY(60px);filter:blur(6px);
    transition:opacity .95s var(--eL),transform .95s var(--eL),filter .85s}
.rv.on{opacity:1;transform:none;filter:none}
.d1{transition-delay:.08s}.d2{transition-delay:.16s}.d3{transition-delay:.24s}
.d4{transition-delay:.32s}.d5{transition-delay:.40s}.d6{transition-delay:.48s}

/* ── CTA Button — ultra refined ── */
.ae4-btn{
    display:inline-flex;align-items:center;gap:14px;
    padding:1.15rem 3rem;
    background:linear-gradient(135deg,var(--gold) 0%,var(--amb) 50%,var(--gold) 100%);
    background-size:200% auto;
    color:#030308;border:none;cursor:pointer;
    font-family:var(--fM);font-size:.75rem;font-weight:700;letter-spacing:.2em;text-transform:uppercase;
    border-radius:1px;
    position:relative;overflow:hidden;
    transition:background-position .6s,transform .45s var(--eL),box-shadow .45s;
    box-shadow:0 20px 60px var(--glow);
}
.ae4-btn::before{
    content:'';position:absolute;top:0;left:-60%;width:40%;height:100%;
    background:linear-gradient(90deg,transparent,rgba(255,255,255,.28),transparent);
    transform:skewX(-22deg);animation:g4Shim 3.8s ease-in-out infinite;
}
.ae4-btn>*{position:relative;z-index:1}
.ae4-btn:hover{background-position:right center;transform:translateY(-4px);box-shadow:0 28px 70px var(--glow)}
.ae4-btn .arr{transition:transform .35s}
.ae4-btn:hover .arr{transform:translateX(7px)}

.ae4-btn-ghost{
    display:inline-flex;align-items:center;gap:9px;
    font-family:var(--fM);font-size:.72rem;letter-spacing:.18em;text-transform:uppercase;
    color:var(--t2);
    border-bottom:1px solid var(--b2);padding-bottom:3px;
    transition:color .3s,border-color .3s;
}
.ae4-btn-ghost:hover{color:var(--gold);border-color:var(--gold)}

.ae4-btn-crim{
    background:linear-gradient(135deg,var(--crim) 0%,#8a1220 50%,var(--crim) 100%);
    background-size:200% auto;color:#fff;
    box-shadow:0 20px 60px rgba(196,30,46,.4);
}
.ae4-btn-crim::before{
    content:'';position:absolute;inset:0;
    background:linear-gradient(90deg,var(--crim),var(--gold));
    transform:translateX(-101%);transition:transform .55s var(--eC);
}
.ae4-btn-crim:hover::before{transform:translateX(0)}
.ae4-btn-crim:hover{box-shadow:0 28px 70px rgba(196,30,46,.55)}

/* ════════════════════════════════════
   ① HERO — CINEMATIC FULL SCREEN
════════════════════════════════════ */
.hero4{
    position:relative;min-height:100svh;
    display:grid;grid-template-rows:1fr auto;
    overflow:hidden;background:var(--bg);
    transition:background .38s;
}

.h4-aurora{position:absolute;inset:0;z-index:0;pointer-events:none;overflow:hidden}
.h4-orb{position:absolute;border-radius:50%;filter:blur(100px)}
.h4-orb-1{width:75vw;height:75vw;top:-25%;left:-18%;
    background:radial-gradient(circle,rgba(200,164,74,.1) 0%,transparent 65%);
    animation:g4Aur1 24s ease-in-out infinite}
.h4-orb-2{width:60vw;height:60vw;bottom:-28%;right:-12%;
    background:radial-gradient(circle,rgba(196,30,46,.06) 0%,transparent 65%);
    animation:g4Aur2 19s ease-in-out infinite}
.h4-orb-3{width:40vw;height:40vw;top:30%;right:25%;
    background:radial-gradient(circle,rgba(200,164,74,.04) 0%,transparent 65%);
    animation:g4Float 22s ease-in-out infinite}

.h4-grid{
    position:absolute;inset:0;z-index:1;pointer-events:none;
    background-image:radial-gradient(circle,rgba(200,164,74,.18) 1px,transparent 1px);
    background-size:48px 48px;
    mask-image:radial-gradient(ellipse 70% 70% at 50% 50%,#000 20%,transparent 100%);
}

.h4-bg{position:absolute;inset:0;z-index:2;pointer-events:none}
.h4-bg img{width:100%;height:100%;object-fit:cover;transition:transform 10s var(--eC)}
html.dark .h4-bg img{opacity:.09;filter:saturate(.4) contrast(1.2)}
html:not(.dark) .h4-bg img{opacity:.05;filter:saturate(.3) contrast(1.1)}
.h4-bg-grad{
    position:absolute;inset:0;
    background:
        linear-gradient(to right, var(--bg) 0%, rgba(3,3,5,.72) 48%, transparent 100%),
        linear-gradient(to top, var(--bg) 0%, transparent 32%);
    transition:background .38s;
}
html:not(.dark) .h4-bg-grad{
    background:
        linear-gradient(to right, var(--bg) 0%, rgba(238,236,240,.78) 48%, transparent 100%),
        linear-gradient(to top, var(--bg) 0%, transparent 32%);
}

/* Issue line top */
.h4-issue{
    position:absolute;top:0;left:7.5rem;right:7.5rem;z-index:12;
    display:flex;align-items:center;justify-content:space-between;gap:16px;
    padding:1.2rem 0;border-bottom:1px solid var(--b1);
    animation:g4Up 1s var(--eL) .1s both;
}
@media(max-width:1024px){.h4-issue{left:2.5rem;right:2.5rem}}
.h4-issue-meta{
    font-family:var(--fM);font-size:.56rem;letter-spacing:.26em;text-transform:uppercase;
    color:var(--t3);display:flex;align-items:center;gap:14px;
}
.h4-issue-meta .dot{
    width:7px;height:7px;border-radius:50%;background:var(--crim);
    animation:g4Flicker 2s ease-in-out infinite;
    box-shadow:0 0 10px var(--crim);
}
.h4-issue-meta .live{color:var(--gold);animation:g4Flicker 3s ease-in-out infinite}

.h4-vert{
    position:absolute;right:0;top:0;bottom:0;z-index:9;
    width:44px;overflow:hidden;
    display:flex;align-items:center;justify-content:center;
    border-left:1px solid var(--b1);
}
@media(max-width:1024px){.h4-vert{display:none}}
.h4-vert-track{
    white-space:nowrap;
    font-family:var(--fM);font-size:.5rem;letter-spacing:.24em;text-transform:uppercase;
    color:rgba(200,164,74,.25);
    writing-mode:vertical-rl;
    animation:g4VertText 12s linear infinite;
}

.h4-content{
    position:relative;z-index:10;
    display:grid;grid-template-columns:1.05fr .95fr;
    align-items:center;gap:5rem;
    padding:11rem 7.5rem 5rem;
}
@media(max-width:1200px){.h4-content{padding:9rem 4rem 5rem;gap:3rem}}
@media(max-width:1024px){.h4-content{grid-template-columns:1fr;padding:8rem 2.5rem 4rem}}

.h4-eyebrow{
    display:flex;align-items:center;gap:16px;margin-bottom:3rem;
    animation:g4Up 1s var(--eL) .2s both;
}
.h4-dot{width:7px;height:7px;border-radius:50%;background:var(--gold);animation:g4Pulse 2.4s ease infinite;flex-shrink:0}

/* Mega title with letter-by-letter reveal */
.h4-title{
    font-family:var(--fD);
    font-size:clamp(5rem,11.5vw,11rem);
    line-height:.86;letter-spacing:.025em;color:var(--t1);
    animation:g4Up 1.2s var(--eL) .38s both;transition:color .38s;
    display:flex;flex-wrap:wrap;
}
.h4-title .word{display:inline-block;overflow:hidden;margin-right:.18em}
.h4-title .letter{display:inline-block;animation:g4LetterUp .9s var(--eL) both}
.h4-title em{
    font-family:var(--fF);font-style:italic;font-weight:300;font-size:.58em;
    display:block;letter-spacing:.06em;margin-top:.25em;line-height:1.05;
    animation:g4Up 1.2s var(--eL) .8s both;
}

.h4-num{
    position:absolute;left:-3.5rem;top:50%;transform:translateY(-50%);
    font-family:var(--fD);font-size:18rem;letter-spacing:.04em;
    color:rgba(200,164,74,.03);pointer-events:none;user-select:none;line-height:1;
}
@media(max-width:1024px){.h4-num{display:none}}

.h4-desc{
    margin-top:2.4rem;font-size:1rem;line-height:1.88;color:var(--t3);
    max-width:440px;font-weight:300;
    animation:g4Up 1s var(--eL) .56s both;transition:color .38s;
}
.h4-desc .drop{
    font-family:var(--fI);float:left;font-size:4.5rem;font-weight:400;
    line-height:.85;padding:.08em .1em 0 0;color:var(--gold);
    animation:g4DropCap 1.1s var(--eL) .9s both;font-style:italic;
}
.h4-actions{
    display:flex;align-items:center;gap:2.2rem;margin-top:3.8rem;flex-wrap:wrap;
    animation:g4Up 1s var(--eL) .74s both;
}

.h4-right{
    display:flex;align-items:center;justify-content:center;
    animation:g4Up 1.2s var(--eL) .9s both;
}
@media(max-width:1024px){.h4-right{display:none}}

.h4-frame{
    position:relative;width:100%;max-width:400px;
    animation:g4FloatR 18s ease-in-out infinite;
}

.h4-frame::before{
    content:'';position:absolute;inset:-3px;border-radius:2px;
    background:linear-gradient(135deg,var(--gold),var(--amb),var(--gh),var(--amb),var(--gold));
    background-size:300% 300%;animation:g4Border 4s linear infinite;z-index:0;
}

.h4-frame img{
    display:block;width:100%;aspect-ratio:3/4;object-fit:cover;
    border-radius:1px;position:relative;z-index:1;
    filter:saturate(.6) contrast(1.05);
    transition:filter .8s var(--eC);
}
.h4-frame:hover img{filter:saturate(.9) contrast(1.08)}

.h4-frame-scan{
    position:absolute;left:2px;right:2px;height:2px;z-index:5;
    background:linear-gradient(90deg,transparent,rgba(200,164,74,.5),transparent);
    animation:g4Scan 5s linear infinite;pointer-events:none;
}

.h4-badge{
    position:absolute;top:-22px;right:-22px;z-index:6;
    width:96px;height:96px;border-radius:50%;
    background:var(--gold);color:#030308;
    display:flex;flex-direction:column;align-items:center;justify-content:center;
    font-family:var(--fD);font-size:1.9rem;line-height:1;
    box-shadow:0 20px 60px rgba(200,164,74,.6);
    border:4px solid var(--bg);
    animation:g4Float 9s ease-in-out infinite,g4Breathe 4s ease-in-out infinite;
    transition:border-color .38s;
}
.h4-badge small{font-family:var(--fM);font-size:.38rem;letter-spacing:.22em;text-transform:uppercase;font-weight:700;margin-top:3px}

.h4-stats{
    position:absolute;bottom:22px;inset-x:18px;z-index:5;
    display:flex;align-items:center;justify-content:space-around;
    padding:1.2rem 1.6rem;
    backdrop-filter:blur(24px);-webkit-backdrop-filter:blur(24px);
    border:1px solid rgba(200,164,74,.22);border-radius:1px;
    transition:background .38s;
}
html.dark .h4-stats{background:rgba(3,3,5,.88)}
html:not(.dark) .h4-stats{background:rgba(238,236,240,.92);border-color:rgba(0,0,0,.1)}
.h4-stat{display:flex;flex-direction:column;align-items:center;gap:5px}
.h4-stat strong{font-family:var(--fD);font-size:2rem;letter-spacing:.04em;line-height:1;color:var(--t1);transition:color .38s}
.h4-stat span{font-family:var(--fM);font-size:.52rem;letter-spacing:.2em;text-transform:uppercase;color:var(--t3);transition:color .38s}
.h4-stat-sep{width:1px;height:36px;background:rgba(200,164,74,.2)}

.h4-bar{
    position:relative;z-index:10;
    display:flex;align-items:center;gap:3.5rem;
    padding:1.65rem 7.5rem;flex-wrap:wrap;
    border-top:1px solid var(--b1);background:var(--bg);
    animation:g4Up 1s var(--eL) 1.4s both;
    transition:background .38s,border-color .38s;
}
@media(max-width:1024px){.h4-bar{padding:1.5rem 2.5rem;gap:2rem}}
.h4-badge-item{
    display:inline-flex;align-items:center;gap:11px;
    font-family:var(--fM);font-size:.66rem;letter-spacing:.14em;text-transform:uppercase;
    color:var(--t3);white-space:nowrap;transition:color .38s;
}
.h4-badge-item i{color:var(--gold);font-size:.9rem}

.h4-scroll{
    position:absolute;right:7.5rem;bottom:5.5rem;z-index:10;
    display:flex;flex-direction:column;align-items:center;gap:14px;
    animation:g4Up 1s var(--eL) 1.8s both;
}
@media(max-width:768px){.h4-scroll{display:none}}
.h4-scroll-line{
    width:1px;height:72px;
    background:linear-gradient(to bottom,transparent,var(--gold),transparent);
    animation:g4Float 2.8s ease-in-out infinite;
}
.h4-scroll span{font-family:var(--fM);font-size:.52rem;letter-spacing:.28em;text-transform:uppercase;color:var(--t3);writing-mode:vertical-rl}

/* ════════════════════════════════════
   ② TICKER — ULTRA LUXURY
════════════════════════════════════ */
.ticker4{
    position:relative;overflow:hidden;
    background:var(--gold);padding:1rem 0;
}
.ticker4::before,.ticker4::after{
    content:'';position:absolute;top:0;bottom:0;width:10rem;z-index:5;pointer-events:none;
}
.ticker4::before{left:0;background:linear-gradient(to right,var(--gold),transparent)}
.ticker4::after{right:0;background:linear-gradient(to left,var(--gold),transparent)}
.ticker4__track{
    display:inline-block;white-space:nowrap;
    animation:g4Marquee 20s linear infinite;
    font-family:var(--fD);font-size:.95rem;letter-spacing:.16em;color:#030308;
}
.ticker4__sep{display:inline-block;margin:0 3rem;opacity:.3;font-size:.7rem}

.ticker4-red{background:var(--crim)}
.ticker4-red .ticker4__track{color:#fff;font-family:var(--fF);font-style:italic;font-weight:400;letter-spacing:.1em;font-size:1.05rem}
.ticker4-red::before{background:linear-gradient(to right,var(--crim),transparent)}
.ticker4-red::after{background:linear-gradient(to left,var(--crim),transparent)}

/* ════════════════════════════════════
   STATS BAND — Cinematic counters
════════════════════════════════════ */
.stats4{
    padding:8rem 7.5rem;background:var(--bg);
    position:relative;overflow:hidden;
    border-top:1px solid var(--b1);border-bottom:1px solid var(--b1);
    transition:background .38s;
}
@media(max-width:1024px){.stats4{padding:6rem 2.5rem}}
.stats4::before{
    content:'';position:absolute;inset:0;pointer-events:none;
    background:radial-gradient(ellipse 700px 400px at 50% 50%,rgba(200,164,74,.04),transparent);
}
.stats4-grid{
    display:grid;grid-template-columns:repeat(4,1fr);gap:2rem;position:relative;z-index:1;
}
@media(max-width:900px){.stats4-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:500px){.stats4-grid{grid-template-columns:1fr}}
.stat4-item{
    text-align:center;padding:2rem 1rem;position:relative;
    transition:transform .45s var(--eS);
}
.stat4-item:not(:last-child)::after{
    content:'';position:absolute;right:0;top:20%;height:60%;width:1px;
    background:linear-gradient(to bottom,transparent,rgba(200,164,74,.2),transparent);
}
@media(max-width:900px){.stat4-item:not(:last-child)::after{display:none}}
.stat4-item:hover{transform:translateY(-8px)}
.stat4-num{
    font-family:var(--fD);font-size:clamp(3rem,7vw,5.5rem);
    font-weight:400;line-height:1;letter-spacing:-.02em;
    margin-bottom:.8rem;transition:transform .4s var(--eS);
}
.stat4-item:hover .stat4-num{transform:scale(1.08)}
.stat4-suffix{font-family:var(--fD);font-size:.6em;font-weight:400;color:var(--gold);margin-left:.1em}
.stat4-label{
    font-family:var(--fM);font-size:.62rem;letter-spacing:.24em;
    text-transform:uppercase;color:var(--t3);transition:color .3s;
}
.stat4-item:hover .stat4-label{color:var(--gold)}

/* ════════════════════════════════════
   ③ PACKAGES — ASYMMETRIC EDITORIAL
════════════════════════════════════ */
.packages4{
    padding:13rem 7.5rem;background:var(--bg-1);
    position:relative;overflow:hidden;transition:background .38s;
}
@media(max-width:1024px){.packages4{padding:8rem 2.5rem}}

.p4-bgtext{
    position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);
    font-family:var(--fD);font-size:clamp(14rem,30vw,26rem);
    letter-spacing:.1em;white-space:nowrap;pointer-events:none;user-select:none;
    color:transparent;-webkit-text-stroke:1px rgba(200,164,74,.04);
}

.p4-head{
    display:flex;align-items:flex-end;justify-content:space-between;
    margin-bottom:8rem;gap:3rem;position:relative;z-index:1;
}
@media(max-width:768px){.p4-head{flex-direction:column;align-items:flex-start;margin-bottom:5rem}}
.p4-title{font-family:var(--fD);font-size:clamp(3.5rem,8vw,8rem);letter-spacing:.04em;line-height:.88;color:var(--t1)}
.p4-title em{font-family:var(--fF);font-style:italic;font-weight:300;font-size:.6em;letter-spacing:.04em;display:block;margin-top:.1em;color:var(--gold)}
.p4-note{max-width:320px;font-size:.9rem;color:var(--t3);line-height:1.9;font-weight:300;flex-shrink:0;transition:color .38s}

.p4-grid{
    display:grid;grid-template-columns:1.2fr 1fr 1fr;
    position:relative;z-index:1;
    border:1px solid rgba(200,164,74,.1);
    outline:1px solid rgba(200,164,74,.04);outline-offset:10px;
}
@media(max-width:900px){.p4-grid{grid-template-columns:1fr}}

.p4-card{
    padding:4.5rem 3.5rem;
    border-right:1px solid rgba(200,164,74,.08);
    position:relative;overflow:hidden;cursor:pointer;
    transition:background .6s var(--eL),transform .4s var(--eS);
    background:var(--bg-1);
}
.p4-card:last-child{border-right:none}
html:not(.dark) .p4-card{background:#fff}

.p4-card::after{
    content:'';position:absolute;top:0;left:0;
    width:56px;height:56px;
    background:linear-gradient(135deg,rgba(200,164,74,.22) 0%,transparent 55%);
    transition:width .55s var(--eL),height .55s var(--eL),opacity .55s;
}
.p4-card:hover::after{width:100%;height:100%}
.p4-card:hover{background:var(--bg-2);transform:translateY(-10px);box-shadow:0 48px 110px rgba(0,0,0,.5)}
html.dark .p4-card:hover{box-shadow:0 48px 110px rgba(0,0,0,.7)}
html:not(.dark) .p4-card:hover{background:#f7f5ff;box-shadow:0 36px 80px rgba(0,0,0,.15)}

.p4-card::before{
    content:'';position:absolute;left:0;right:0;height:60%;
    background:linear-gradient(180deg,rgba(200,164,74,.05),transparent);
    top:-80%;pointer-events:none;
}
.p4-card:hover::before{animation:g4Scan 1.2s ease-out 1}

.p4-num{
    font-family:var(--fM);font-size:.55rem;letter-spacing:.28em;
    color:rgba(200,164,74,.28);margin-bottom:3.5rem;
    display:flex;align-items:center;gap:14px;
}
.p4-num::after{content:'';flex:1;height:1px;background:rgba(200,164,74,.1)}

.p4-icon{
    width:56px;height:56px;border:1px solid rgba(200,164,74,.25);border-radius:1px;
    display:flex;align-items:center;justify-content:center;
    font-size:1.3rem;color:var(--gold);margin-bottom:2.2rem;
    position:relative;z-index:1;
    transition:all .5s var(--eS);
}
.p4-card:hover .p4-icon{background:var(--gold);color:#030308;border-color:var(--gold);transform:scale(1.12) rotate(7deg);box-shadow:0 18px 50px rgba(200,164,74,.35)}

.p4-title-card{
    font-family:var(--fS);font-size:2rem;font-weight:600;
    color:var(--t1);margin-bottom:1.3rem;
    position:relative;z-index:1;transition:color .38s;
}
.p4-card:hover .p4-title-card{color:var(--gold)}

.p4-price{
    font-family:var(--fD);font-size:4rem;letter-spacing:.03em;line-height:1;
    position:relative;z-index:1;
    transition:transform .4s var(--eS),filter .4s;
}
.p4-card:hover .p4-price{transform:scale(1.08) translateX(5px);filter:drop-shadow(0 0 18px rgba(200,164,74,.5))}

.p4-desc{
    font-size:.84rem;color:var(--t3);line-height:1.8;margin-top:1.8rem;
    position:relative;z-index:1;font-weight:300;transition:color .38s;
}
.p4-card:hover .p4-desc{color:var(--t2)}

.p4-cta{
    display:inline-flex;align-items:center;gap:8px;margin-top:3rem;
    font-family:var(--fM);font-size:.66rem;letter-spacing:.22em;text-transform:uppercase;
    color:var(--gold);
    position:relative;z-index:1;
    opacity:0;transform:translateX(-14px) translateY(8px);
    transition:all .42s var(--eL);
}
.p4-card:hover .p4-cta{opacity:1;transform:none}

.p4-popular{
    position:absolute;top:2.5rem;right:2.5rem;z-index:6;
    background:var(--crim);color:#fff;
    font-family:var(--fM);font-size:.56rem;font-weight:800;letter-spacing:.22em;text-transform:uppercase;
    padding:5px 14px;border-radius:1px;
    box-shadow:0 8px 24px rgba(196,30,46,.35);
}

.p4-card:first-child .p4-price{font-size:5.5rem}
.p4-card:first-child .p4-title-card{font-size:2.4rem}

/* ════════════════════════════════════
   ④ DOSSIER — SPLIT WITH PARALLAX IMAGE
════════════════════════════════════ */
.dossier4{
    padding:13rem 7.5rem;background:var(--bg);
    display:grid;grid-template-columns:.9fr 1.1fr;
    gap:10rem;align-items:start;position:relative;
    transition:background .38s;
}
@media(max-width:1100px){.dossier4{grid-template-columns:1fr;gap:5rem;padding:8rem 2.5rem}}

.d4-sticky{position:sticky;top:6rem}

.d4-img{
    position:relative;aspect-ratio:3/4;max-height:560px;overflow:hidden;
    border-radius:1px;background:var(--bg-2);margin-top:3.5rem;
    transition:background .38s;
}
.d4-img::before{
    content:'';position:absolute;inset:-3px;
    background:linear-gradient(135deg,var(--gold),var(--amb),var(--gh),var(--amb),var(--gold));
    background-size:300% 300%;animation:g4Border 5s linear infinite;z-index:0;border-radius:2px;
}
.d4-img-inner{position:absolute;inset:2px;z-index:1;overflow:hidden;border-radius:1px;background:var(--bg-2)}
.d4-img-inner img{width:100%;height:100%;object-fit:cover;transition:all 1s var(--eC)}
html.dark .d4-img-inner img{opacity:.6;filter:saturate(.45)}
html:not(.dark) .d4-img-inner img{opacity:.85;filter:saturate(.75)}
.d4-img:hover .d4-img-inner img{transform:scale(1.05);filter:saturate(.85);opacity:.8}
.d4-img-overlay{position:absolute;inset:2px;z-index:2;background:linear-gradient(to top,var(--bg) 0%,transparent 55%);border-radius:1px;pointer-events:none;transition:background .38s}
.d4-img-scan{position:absolute;left:2px;right:2px;height:2px;z-index:3;background:linear-gradient(90deg,transparent,rgba(200,164,74,.4),transparent);animation:g4Scan 4s linear infinite;pointer-events:none}
.d4-img-label{position:absolute;bottom:2.2rem;left:2.2rem;z-index:4;font-family:var(--fD);font-size:2.5rem;letter-spacing:.07em;color:var(--gold);line-height:1.1}

.d4-list{}
.d4-item{
    display:flex;align-items:center;gap:2rem;
    padding:2rem 0;border-bottom:1px solid var(--b1);
    position:relative;cursor:default;
    transition:border-color .4s,padding-left .42s var(--eL),background .3s;
    overflow:hidden;
}
.d4-item::before{
    content:'';position:absolute;left:-8rem;right:-8rem;top:0;bottom:0;
    background:linear-gradient(to right,transparent,rgba(200,164,74,.04) 45%,rgba(200,164,74,.06) 55%,transparent);
    opacity:0;transition:opacity .4s;
}
.d4-item:hover{border-bottom-color:rgba(200,164,74,.25);padding-left:1.2rem}
.d4-item:hover::before{opacity:1}
html:not(.dark) .d4-item{border-bottom-color:rgba(0,0,0,.08)}

.d4-num{font-family:var(--fD);font-size:.9rem;letter-spacing:.12em;color:rgba(200,164,74,.22);min-width:40px;line-height:1;transition:color .3s}
.d4-item:hover .d4-num{color:var(--gold)}

.d4-icon{
    width:48px;height:48px;flex-shrink:0;border-radius:1px;
    border:1px solid rgba(200,164,74,.18);
    display:flex;align-items:center;justify-content:center;
    color:var(--gold);font-size:.95rem;
    transition:all .42s var(--eS);
}
.d4-item:hover .d4-icon{background:var(--gold);color:#030308;border-color:var(--gold);transform:rotate(-7deg) scale(1.12);box-shadow:0 12px 36px rgba(200,164,74,.3)}

.d4-text{flex:1;font-size:.96rem;color:var(--t2);font-weight:300;line-height:1.5;transition:color .38s}
.d4-item:hover .d4-text{color:var(--t1)}

.d4-arrow{color:transparent;font-size:.75rem;transition:all .38s;transform:translateX(-10px)}
.d4-item:hover .d4-arrow{color:var(--gold);transform:translateX(0)}

/* ════════════════════════════════════
   ⑤ PERFECTIONNEMENT
════════════════════════════════════ */
.perf4{
    padding:13rem 7.5rem;background:var(--bg-2);
    position:relative;overflow:hidden;transition:background .38s;
}
@media(max-width:1024px){.perf4{padding:8rem 2.5rem}}

.perf4__orb-1{position:absolute;width:500px;height:500px;top:-200px;left:-150px;border-radius:50%;filter:blur(100px);background:radial-gradient(circle,rgba(200,164,74,.07) 0%,transparent 65%);animation:g4Float 12s ease-in-out infinite;pointer-events:none}
.perf4__orb-2{position:absolute;width:600px;height:600px;bottom:-250px;right:-200px;border-radius:50%;filter:blur(100px);background:radial-gradient(circle,rgba(196,30,46,.05) 0%,transparent 65%);animation:g4Float 15s ease-in-out infinite;animation-delay:5s;pointer-events:none}

.perf4-head{position:relative;z-index:1;margin-bottom:8rem}
.perf4-title{font-family:var(--fD);font-size:clamp(3rem,7vw,7.5rem);letter-spacing:.04em;line-height:.88;color:var(--t1)}
.perf4-title em{font-family:var(--fF);font-style:italic;font-weight:300;font-size:.6em;letter-spacing:.04em;display:block;margin-top:.1em;color:var(--gold)}

.perf4-grid{
    display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:2px;position:relative;z-index:1;
    background:rgba(200,164,74,.07);
    border:1px solid rgba(200,164,74,.1);
}

.pf4-card{
    background:var(--bg-2);padding:4.5rem 3.5rem;
    position:relative;overflow:hidden;
    transition:all .6s var(--eL);
}
html:not(.dark) .pf4-card{background:rgba(255,255,255,.7)}

.pf4-card::before{
    content:'';position:absolute;bottom:0;left:0;right:0;height:3px;
    background:linear-gradient(90deg,var(--gold),var(--elec),var(--emer));
    transform:scaleX(0);transform-origin:left;transition:transform .6s var(--eC);
}
.pf4-card::after{
    content:attr(data-n);
    position:absolute;top:1.5rem;right:2rem;
    font-family:var(--fD);font-size:6rem;line-height:1;
    letter-spacing:.05em;color:rgba(200,164,74,.04);
    pointer-events:none;transition:color .4s;
}
.pf4-card:hover{background:var(--bg-3);transform:translateY(-12px);box-shadow:0 52px 110px rgba(0,0,0,.45)}
html.dark .pf4-card:hover{box-shadow:0 52px 110px rgba(0,0,0,.7)}
html:not(.dark) .pf4-card:hover{background:#fff;box-shadow:0 36px 80px rgba(0,0,0,.12)}
.pf4-card:hover::before{transform:scaleX(1)}
.pf4-card:hover::after{color:rgba(200,164,74,.1)}

.pf4-dur{font-family:var(--fD);font-size:.88rem;letter-spacing:.24em;color:var(--t3);margin-bottom:2.8rem;transition:color .38s}
.pf4-price{
    font-family:var(--fD);font-size:5.8rem;letter-spacing:.02em;line-height:1;
    transition:transform .45s var(--eS),filter .4s;
}
.pf4-card:hover .pf4-price{transform:scale(1.1);filter:drop-shadow(0 0 22px rgba(200,164,74,.5))}

.pf4-badge{
    display:inline-flex;align-items:center;gap:10px;
    margin-top:2.8rem;padding:8px 18px;
    border:1px solid rgba(200,164,74,.28);border-radius:1px;
    font-family:var(--fM);font-size:.6rem;letter-spacing:.22em;text-transform:uppercase;color:var(--gold);
    transition:all .38s var(--eL);
}
.pf4-badge-dot{width:6px;height:6px;border-radius:50%;background:var(--gold);animation:g4Pulse 2.2s ease infinite}
.pf4-card:hover .pf4-badge{background:var(--gold);color:#030308;border-color:var(--gold)}
.pf4-card:hover .pf4-badge-dot{background:#030308;animation:none}

/* ════════════════════════════════════
   ⑥ CONCESSION — 5-COL FEATURE GRID
════════════════════════════════════ */
.conc4{
    padding:13rem 7.5rem;background:var(--bg);
    position:relative;overflow:hidden;transition:background .38s;
}
@media(max-width:1024px){.conc4{padding:8rem 2.5rem}}

.conc4__accent{
    position:absolute;bottom:-20%;right:-10%;width:60vw;height:60vw;border-radius:50%;
    background:radial-gradient(circle,rgba(200,164,74,.04) 0%,transparent 65%);
    filter:blur(60px);pointer-events:none;
}

.conc4-head{text-align:center;max-width:800px;margin:0 auto 10rem;position:relative;z-index:1}
.conc4-title{font-family:var(--fD);font-size:clamp(3rem,7vw,7.5rem);letter-spacing:.04em;line-height:.88;color:var(--t1)}
.conc4-title em{font-family:var(--fF);font-style:italic;font-weight:300;font-size:.6em;letter-spacing:.04em;display:block;margin-top:.1em;color:var(--gold)}
.conc4-sub{font-size:.98rem;color:var(--t3);line-height:1.9;margin-top:2.4rem;font-weight:300;transition:color .38s}

.conc4-grid{
    display:grid;grid-template-columns:repeat(5,1fr);
    gap:2px;position:relative;z-index:1;
    background:rgba(200,164,74,.06);border:1px solid rgba(200,164,74,.1);
}
@media(max-width:1100px){.conc4-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:580px){.conc4-grid{grid-template-columns:1fr}}

.cc4-card{
    background:var(--bg);padding:3.8rem 3rem;
    position:relative;overflow:hidden;cursor:pointer;
    transition:all .55s var(--eL);
}
html:not(.dark) .cc4-card{background:rgba(255,255,255,.6)}

.cc4-card::before{
    content:'';position:absolute;top:0;left:0;right:0;height:2px;
    background:linear-gradient(90deg,transparent,var(--gold),transparent);
    transform:scaleX(0);transform-origin:left;transition:transform .55s var(--eC);
}
.cc4-card::after{
    content:'';position:absolute;inset:0;
    background:linear-gradient(135deg,rgba(200,164,74,.06) 0%,transparent 55%);
    opacity:0;transition:opacity .5s;
}
.cc4-card:hover{background:var(--bg-2);transform:translateY(-8px);box-shadow:0 36px 80px rgba(0,0,0,.35)}
html.dark .cc4-card:hover{box-shadow:0 36px 80px rgba(0,0,0,.6)}
html:not(.dark) .cc4-card:hover{background:#fff;box-shadow:0 24px 60px rgba(0,0,0,.12)}
.cc4-card:hover::before{transform:scaleX(1)}
.cc4-card:hover::after{opacity:1}

.cc4-icon{
    width:54px;height:54px;border-radius:1px;
    border:1px solid rgba(200,164,74,.2);
    display:flex;align-items:center;justify-content:center;
    font-size:1.35rem;color:var(--gold);margin-bottom:2.4rem;
    position:relative;z-index:1;
    transition:all .5s var(--eS);
}
.cc4-card:hover .cc4-icon{background:var(--gold);color:#030308;border-color:var(--gold);transform:scale(1.2) rotate(9deg);box-shadow:0 14px 40px rgba(200,164,74,.35)}

.cc4-title{font-family:var(--fS);font-size:1.3rem;font-weight:600;color:var(--t1);margin-bottom:1rem;position:relative;z-index:1;transition:color .38s}
.cc4-card:hover .cc4-title{color:var(--gold)}
.cc4-desc{font-size:.8rem;color:var(--t3);line-height:1.8;font-weight:300;position:relative;z-index:1;transition:color .38s}
.cc4-card:hover .cc4-desc{color:var(--t2)}

.conc4-cta{text-align:center;margin-top:8rem;position:relative;z-index:1}

/* ════════════════════════════════════
   ⑦ TESTIMONIALS — Carousel editorial
════════════════════════════════════ */
.testi4{
    padding:13rem 7.5rem;background:var(--bg-1);
    position:relative;overflow:hidden;transition:background .38s;
}
@media(max-width:1024px){.testi4{padding:8rem 2.5rem}}
.t4-bgquote{
    position:absolute;top:8rem;right:6rem;font-family:var(--fF);
    font-size:28rem;line-height:.7;font-weight:700;font-style:italic;
    color:rgba(200,164,74,.03);pointer-events:none;user-select:none;z-index:0;
}
@media(max-width:768px){.t4-bgquote{display:none}}
.t4-title{
    font-family:var(--fD);font-size:clamp(3rem,6vw,7rem);
    font-weight:400;letter-spacing:.04em;line-height:.88;
    color:var(--t1);margin-top:1.5rem;position:relative;z-index:1;
}
.t4-title em{
    font-family:var(--fF);font-style:italic;font-weight:300;
    color:var(--gold);display:block;font-size:.62em;
    margin-top:.2em;letter-spacing:.04em;
}
.t4-carousel{margin-top:7rem;position:relative;z-index:1}
.t4-track{
    display:flex;gap:2rem;overflow-x:auto;scroll-snap-type:x mandatory;
    scroll-behavior:smooth;padding-bottom:1.5rem;
    scrollbar-width:thin;scrollbar-color:var(--gold) var(--b0);
}
.t4-track::-webkit-scrollbar{height:6px}
.t4-track::-webkit-scrollbar-track{background:var(--b0)}
.t4-track::-webkit-scrollbar-thumb{background:var(--gold);border-radius:3px}
.t4-card{
    flex:0 0 460px;background:var(--bg-2);border:1px solid var(--b1);
    padding:3rem;position:relative;scroll-snap-align:start;
    transition:all .5s var(--eL);overflow:hidden;
}
html:not(.dark) .t4-card{background:rgba(255,255,255,.65)}
@media(max-width:600px){.t4-card{flex:0 0 88%}}
.t4-card::before{
    content:'"';position:absolute;top:-1rem;left:1.5rem;
    font-family:var(--fF);font-size:8rem;line-height:1;font-weight:700;font-style:italic;
    color:var(--gold);opacity:.18;pointer-events:none;
}
.t4-card::after{
    content:'';position:absolute;top:0;left:0;width:3px;height:100%;
    background:linear-gradient(to bottom,var(--crim),var(--gold));
}
.t4-card:hover{transform:translateY(-8px);border-color:rgba(200,164,74,.28);box-shadow:0 36px 80px rgba(0,0,0,.4)}
html:not(.dark) .t4-card:hover{background:#fff;box-shadow:0 28px 60px rgba(0,0,0,.12)}
.t4-stars{display:flex;gap:3px;margin-bottom:1.4rem;color:var(--gold);font-size:.7rem}
.t4-quote{
    font-family:var(--fF);font-size:1.25rem;font-weight:400;
    line-height:1.6;color:var(--t1);margin-bottom:2rem;font-style:italic;
    transition:color .4s;
}
.t4-author{display:flex;align-items:center;gap:14px;padding-top:1.6rem;border-top:1px solid var(--b1)}
.t4-avatar{
    width:50px;height:50px;border-radius:50%;
    background:linear-gradient(135deg,var(--gold),var(--crim));
    display:flex;align-items:center;justify-content:center;color:#fff;
    font-family:var(--fD);font-weight:400;font-size:1.2rem;flex-shrink:0;
}
.t4-author-info{flex:1}
.t4-author-name{font-family:var(--fB);font-weight:600;color:var(--t0);font-size:.88rem;letter-spacing:.02em;transition:color .4s}
.t4-author-meta{font-family:var(--fM);font-size:.58rem;letter-spacing:.14em;text-transform:uppercase;color:var(--t3);margin-top:2px;transition:color .4s}
.t4-nav{display:flex;justify-content:center;gap:1rem;margin-top:2.5rem}
.t4-nav button{
    width:46px;height:46px;border-radius:50%;
    background:var(--b0);border:1px solid var(--b2);color:var(--gold);
    cursor:pointer;transition:all .38s var(--eS);font-size:.7rem;
}
.t4-nav button:hover{background:var(--gold);color:#030308;border-color:var(--gold);transform:scale(1.1)}

/* ════════════════════════════════════
   ⑧ CONTACT — MONUMENTAL
════════════════════════════════════ */
.cont4{
    padding:13rem 7.5rem;background:var(--bg);
    position:relative;overflow:hidden;transition:background .38s;
}
@media(max-width:1024px){.cont4{padding:8rem 2.5rem}}

.cont4::before{
    content:'';position:absolute;top:0;left:50%;transform:translateX(-50%);
    width:60%;height:2px;
    background:linear-gradient(to right,transparent,var(--gold),transparent);
}

.cont4-inner{max-width:1000px;margin:0 auto;text-align:center;position:relative;z-index:1}
.cont4-title{font-family:var(--fD);font-size:clamp(3rem,7vw,7.5rem);letter-spacing:.04em;line-height:.88;color:var(--t1)}
.cont4-title em{font-family:var(--fF);font-style:italic;font-weight:300;font-size:.6em;letter-spacing:.04em;display:block;margin-top:.1em;color:var(--gold)}

.cont4-phone{
    display:inline-block;
    font-family:var(--fD);font-size:clamp(3.5rem,10vw,8.5rem);
    letter-spacing:.04em;color:var(--t1);line-height:1;
    margin:4rem 0;position:relative;
    transition:color .5s;
}
.cont4-phone::after{
    content:'';position:absolute;bottom:-6px;left:0;right:0;height:2px;
    background:linear-gradient(to right,transparent,var(--gold),transparent);
    animation:g4LineGrow 1s var(--eL) .5s both;
}
.cont4-phone:hover{color:var(--gold)}

.cont4-grid{
    display:grid;grid-template-columns:repeat(3,1fr);
    gap:2px;margin-top:8rem;
    background:rgba(200,164,74,.07);border:1px solid rgba(200,164,74,.1);
}
@media(max-width:640px){.cont4-grid{grid-template-columns:1fr}}

.ci4-item{
    background:var(--bg-1);padding:3.8rem 2.8rem;
    position:relative;overflow:hidden;cursor:default;
    transition:background .45s var(--eL);
}
html:not(.dark) .ci4-item{background:rgba(255,255,255,.5)}
.ci4-item::before{
    content:'';position:absolute;bottom:0;left:0;right:0;height:2px;
    background:linear-gradient(to right,transparent,var(--gold),transparent);
    transform:scaleX(0);transform-origin:center;transition:transform .5s var(--eC);
}
.ci4-item:hover{background:var(--bg-2)}
html:not(.dark) .ci4-item:hover{background:#fff}
.ci4-item:hover::before{transform:scaleX(1)}

.ci4-icon{
    width:54px;height:54px;border-radius:1px;
    border:1px solid rgba(200,164,74,.2);
    display:flex;align-items:center;justify-content:center;
    font-size:1.15rem;color:var(--gold);margin:0 auto 2.2rem;
    transition:all .45s var(--eS);
}
.ci4-item:hover .ci4-icon{background:var(--gold);color:#030308;border-color:var(--gold);transform:scale(1.18);box-shadow:0 16px 44px rgba(200,164,74,.32)}

.ci4-item h4{font-family:var(--fM);font-size:.6rem;letter-spacing:.22em;text-transform:uppercase;color:var(--t3);margin-bottom:.9rem;transition:color .38s}
.ci4-item p{font-size:.95rem;color:var(--t2);font-weight:300;transition:color .38s}
.ci4-item:hover h4{color:var(--gold)}
.ci4-item:hover p{color:var(--t1)}

/* ════════════════════════════════════
   FOOTER
════════════════════════════════════ */
.ae4-footer{
    background:var(--bg);border-top:1px solid var(--b1);
    padding:2.2rem 7.5rem;
    display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;
    transition:background .38s,border-color .38s;
}
@media(max-width:768px){.ae4-footer{padding:2rem 2.5rem;flex-direction:column;text-align:center}}
.ae4-footer__brand{font-family:var(--fD);font-size:1.3rem;letter-spacing:.18em;color:var(--gold)}
.ae4-footer__copy{font-family:var(--fM);font-size:.68rem;letter-spacing:.1em;color:var(--t3);transition:color .38s}
</style>

<!-- Cursor -->
<div class="ae4-cursor" id="ae4c" aria-hidden="true"></div>
<div class="ae4-cursor-trail" id="ae4ct" aria-hidden="true"></div>
<!-- Noise + Progress -->
<div class="ae4-noise" aria-hidden="true"></div>
<div class="ae4-prog" id="ae4p"></div>

<div class="ae4">

<!-- ══════════════════════════════
     ① HERO
══════════════════════════════ -->
<section class="hero4">
    <div class="h4-aurora">
        <div class="h4-orb h4-orb-1"></div>
        <div class="h4-orb h4-orb-2"></div>
        <div class="h4-orb h4-orb-3"></div>
    </div>
    <div class="h4-grid" aria-hidden="true"></div>
    <div class="h4-bg">
        <img src="{{ asset('images/autoecole.jpeg') }}" alt="" aria-hidden="true">
        <div class="h4-bg-grad"></div>
    </div>

    <!-- Issue line top -->
    <div class="h4-issue">
        <div class="h4-issue-meta">
            <span>Vol. {{ date('Y') - 2010 }}</span>
            <span style="width:1px;height:14px;background:var(--b2)"></span>
            <span class="live">● Live</span>
            <span style="width:1px;height:14px;background:var(--b2)"></span>
            <span>Dakar · Sénégal</span>
        </div>
        <div class="h4-issue-meta">
            <span>P.01</span>
            <span style="width:1px;height:14px;background:var(--b2)"></span>
            <span>Auto-École Premium</span>
        </div>
    </div>

    <!-- Vertical deco text -->
    <div class="h4-vert" aria-hidden="true">
        <div class="h4-vert-track">
            AE-FAGARU · EXCELLENCE & FORMATION · DAKAR SÉNÉGAL · AE-FAGARU · EXCELLENCE & FORMATION · DAKAR SÉNÉGAL ·
            AE-FAGARU · EXCELLENCE & FORMATION · DAKAR SÉNÉGAL · AE-FAGARU · EXCELLENCE & FORMATION · DAKAR SÉNÉGAL ·
        </div>
    </div>

    <div class="h4-content">
        <!-- Left -->
        <div style="position:relative">
            <div class="h4-num" aria-hidden="true">01</div>

            <div class="h4-eyebrow">
                <div class="h4-dot"></div>
                <span class="ae4-label">{{ __('autoecole.hero_badge') }}</span>
            </div>

            <h1 class="h4-title" data-reveal-text="{{ __('autoecole.hero_title') }}">
                <em class="gold-red">{{ __('autoecole.hero_subtitle') }}</em>
            </h1>

            <p class="h4-desc">
                <span class="drop">F</span>{{ ltrim(__('autoecole.hero_description', [], 'fr'), 'Ff') }}
            </p>

            <div class="h4-actions">
                <a href="#contact" class="ae4-btn">
                    <i class="fas fa-phone-alt"></i>
                    <span>{{ __('autoecole.hero_cta') }}</span>
                    <i class="fas fa-arrow-right arr"></i>
                </a>
                <a href="#forfaits" class="ae4-btn-ghost">
                    Découvrir <i class="fas fa-chevron-right" style="font-size:.62rem"></i>
                </a>
            </div>
        </div>

        <!-- Right -->
        <div class="h4-right">
            <div class="h4-frame">
                <img src="{{ asset('images/ae.jpeg') }}" alt="Auto-école AE-FAGARU">
                <div class="h4-frame-scan"></div>
                <div class="h4-badge">98%<small>Réussite</small></div>
                <div class="h4-stats">
                    <div class="h4-stat">
                        <strong class="gold" data-count="5000">0</strong>
                        <span>Élèves</span>
                    </div>
                    <div class="h4-stat-sep"></div>
                    <div class="h4-stat">
                        <strong data-count="{{ date('Y') - 2010 }}">0</strong>
                        <span>Années</span>
                    </div>
                    <div class="h4-stat-sep"></div>
                    <div class="h4-stat">
                        <strong data-count="50">0</strong>
                        <span>Véhicules</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom bar -->
    <div class="h4-bar">
        <div class="h4-badge-item"><i class="fas fa-award"></i>Auto-école certifiée</div>
        <div class="h4-badge-item"><i class="fas fa-star"></i>Excellence reconnue</div>
        <div class="h4-badge-item"><i class="fas fa-shield-alt"></i>Moniteurs agréés</div>
        <div class="h4-badge-item"><i class="fas fa-map-marker-alt"></i>Dakar, Sénégal</div>
    </div>

    <!-- Scroll indicator -->
    <div class="h4-scroll">
        <span>Scroll</span>
        <div class="h4-scroll-line"></div>
    </div>
</section>

<!-- ══════════════════════════════
     ② TICKER
══════════════════════════════ -->
<div class="ticker4" aria-hidden="true">
    <div class="ticker4__track">
        Permis B <span class="ticker4__sep">✦</span>
        Formation Accélérée <span class="ticker4__sep">✦</span>
        Moniteurs Experts <span class="ticker4__sep">✦</span>
        Code de la Route <span class="ticker4__sep">✦</span>
        98% de Réussite <span class="ticker4__sep">✦</span>
        Perfectionnement <span class="ticker4__sep">✦</span>
        Concession Auto <span class="ticker4__sep">✦</span>
        Dakar Sénégal <span class="ticker4__sep">✦</span>
        Permis B <span class="ticker4__sep">✦</span>
        Formation Accélérée <span class="ticker4__sep">✦</span>
        Moniteurs Experts <span class="ticker4__sep">✦</span>
        Code de la Route <span class="ticker4__sep">✦</span>
        98% de Réussite <span class="ticker4__sep">✦</span>
        Perfectionnement <span class="ticker4__sep">✦</span>
        Concession Auto <span class="ticker4__sep">✦</span>
        Dakar Sénégal <span class="ticker4__sep">✦</span>
    </div>
</div>

<!-- ══════════════════════════════
     STATS BAND
══════════════════════════════ -->
<section class="stats4">
    <div class="stats4-grid">
        <div class="stat4-item rv d1">
            <div class="stat4-num gold"><span data-count="5000">0</span><span class="stat4-suffix">+</span></div>
            <div class="stat4-label">Élèves formés</div>
        </div>
        <div class="stat4-item rv d2">
            <div class="stat4-num gold-red"><span data-count="{{ date('Y') - 2010 }}">0</span><span class="stat4-suffix">ans</span></div>
            <div class="stat4-label">D'expérience</div>
        </div>
        <div class="stat4-item rv d3">
            <div class="stat4-num gold"><span data-count="98">0</span><span class="stat4-suffix">%</span></div>
            <div class="stat4-label">Taux de réussite</div>
        </div>
        <div class="stat4-item rv d4">
            <div class="stat4-num gold-red"><span data-count="50">0</span><span class="stat4-suffix">+</span></div>
            <div class="stat4-label">Véhicules</div>
        </div>
    </div>
</section>

<!-- ══════════════════════════════
     ③ FORFAITS
══════════════════════════════ -->
<section class="packages4" id="forfaits">
    <div class="p4-bgtext" aria-hidden="true">FORFAITS</div>

    <div class="p4-head rv">
        <div>
            <span class="ae4-label">Nos offres</span>
            <h2 class="p4-title" style="margin-top:1.6rem">
                {{ __('autoecole.packages_title') }}
                <em>adaptés à vous</em>
            </h2>
        </div>
        <p class="p4-note">Des formules adaptées à chaque profil — du débutant à celui qui souhaite accélérer sa formation.</p>
    </div>

    <div class="p4-grid">
        @foreach(__('autoecole.packages') as $index => $pack)
        <div class="p4-card rv d{{ $index + 1 }}">
            @if($index === 1)<div class="p4-popular">Populaire</div>@endif
            <div class="p4-num">0{{ $index + 1 }}</div>
            <div class="p4-icon"><i class="fas fa-car-side"></i></div>
            <h3 class="p4-title-card">{{ $pack['title'] }}</h3>
            <p class="p4-price gold">{{ $pack['price'] }}</p>
            <p class="p4-desc">{{ $pack['desc'] }}</p>
            <a href="#contact" class="p4-cta">S'inscrire <i class="fas fa-arrow-right"></i></a>
        </div>
        @endforeach
    </div>
</section>

<!-- ══════════════════════════════
     TICKER RED
══════════════════════════════ -->
<div class="ticker4 ticker4-red" aria-hidden="true">
    <div class="ticker4__track">
        Code de la Route <span class="ticker4__sep">✦</span>
        98% de Réussite <span class="ticker4__sep">✦</span>
        Formation Premium <span class="ticker4__sep">✦</span>
        Moniteurs Certifiés <span class="ticker4__sep">✦</span>
        Conduite Accompagnée <span class="ticker4__sep">✦</span>
        Permis Accéléré <span class="ticker4__sep">✦</span>
        Code de la Route <span class="ticker4__sep">✦</span>
        98% de Réussite <span class="ticker4__sep">✦</span>
        Formation Premium <span class="ticker4__sep">✦</span>
        Moniteurs Certifiés <span class="ticker4__sep">✦</span>
        Conduite Accompagnée <span class="ticker4__sep">✦</span>
        Permis Accéléré <span class="ticker4__sep">✦</span>
    </div>
</div>

<!-- ══════════════════════════════
     ④ DOSSIER
══════════════════════════════ -->
<section class="dossier4" id="dossier">
    <div class="d4-sticky rv">
        <span class="ae4-label">Documents requis</span>
        <h2 style="font-family:var(--fD);font-size:clamp(2.6rem,5.5vw,5.5rem);letter-spacing:.04em;line-height:.88;color:var(--t1);margin-top:1.6rem">
            {{ __('autoecole.dossier_title') }}
            <span style="display:block;font-family:var(--fF);font-style:italic;font-weight:300;font-size:.55em;letter-spacing:.04em;margin-top:.1em;color:var(--gold)">à préparer</span>
        </h2>
        <p style="color:var(--t3);font-size:.88rem;line-height:1.9;margin-top:2rem;font-weight:300;max-width:290px">
            Préparez ces pièces avant votre première visite. Dossier complet requis à l'inscription.
        </p>
        <div class="d4-img">
            <div class="d4-img-inner">
                <img src="{{ asset('images/ae.jpeg') }}" alt="Dossier inscription">
            </div>
            <div class="d4-img-overlay"></div>
            <div class="d4-img-scan"></div>
            <div class="d4-img-label">Dossier<br>Complet</div>
        </div>
    </div>

    <div>
        @foreach(__('autoecole.dossier_items') as $index => $item)
        <div class="d4-item rv d{{ ($index % 4) + 1 }}">
            <span class="d4-num">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
            <div class="d4-icon"><i class="fas fa-file-alt"></i></div>
            <span class="d4-text">{{ $item }}</span>
            <i class="fas fa-arrow-right d4-arrow"></i>
        </div>
        @endforeach
    </div>
</section>

<!-- ══════════════════════════════
     ⑤ PERFECTIONNEMENT
══════════════════════════════ -->
<section class="perf4" id="perfectionnement">
    <div class="perf4__orb-1"></div>
    <div class="perf4__orb-2"></div>

    <div class="perf4-head rv">
        <span class="ae4-label">Conduite accompagnée</span>
        <h2 class="perf4-title" style="margin-top:1.6rem">
            {{ __('autoecole.perfection_title') }}
            <em>sur mesure</em>
        </h2>
    </div>

    <div class="perf4-grid">
        @foreach(__('autoecole.perfection') as $index => $item)
        <div class="pf4-card rv d{{ $index + 1 }}" data-n="0{{ $index + 1 }}">
            <p class="pf4-dur">{{ $item['duration'] }}</p>
            <p class="pf4-price gold">{{ $item['price'] }}</p>
            <div class="pf4-badge">
                <span class="pf4-badge-dot"></span>
                Perfectionnement
            </div>
        </div>
        @endforeach
    </div>
</section>

<!-- ══════════════════════════════
     ⑥ CONCESSION
══════════════════════════════ -->
<section class="conc4" id="concession">
    <div class="conc4__accent"></div>

    <div class="conc4-head rv">
        <span class="ae4-label">Notre concession</span>
        <h2 class="conc4-title" style="margin-top:1.6rem">
            {{ __('autoecole.concession_title') }}
            <em>d'exception</em>
        </h2>
        <p class="conc4-sub">{{ __('autoecole.concession_subtitle') }}</p>
    </div>

    <div class="conc4-grid">
        @foreach(__('autoecole.concession_cards') as $index => $card)
        <div class="cc4-card rv d{{ ($index % 4) + 1 }}">
            <div class="cc4-icon"><i class="fas {{ $card['icon'] }}"></i></div>
            <h4 class="cc4-title">{{ $card['title'] }}</h4>
            <p class="cc4-desc">{{ $card['desc'] }}</p>
        </div>
        @endforeach
    </div>

    <div class="conc4-cta rv">
        <a href="{{ route('previsions.index') }}" class="ae4-btn">
            <i class="fas fa-search-dollar"></i>
            <span>{{ __('autoecole.concession_cta') }}</span>
            <i class="fas fa-arrow-right arr"></i>
        </a>
    </div>
</section>

<!-- ══════════════════════════════
     ⑦ TESTIMONIALS
══════════════════════════════ -->
<section class="testi4">
    <div class="t4-bgquote" aria-hidden="true">"</div>
    <div class="rv">
        <span class="ae4-label">Témoignages</span>
        <h2 class="t4-title">Ils nous ont fait<em>confiance.</em></h2>
    </div>
    <div class="t4-carousel rv d2">
        <div class="t4-track" id="t4Track">
            @php
                $testimonials = [
                    ['name' => 'Aminata D.', 'role' => 'Permis B · 2024', 'quote' => "Une formation exceptionnelle. Mon moniteur était patient, pédagogue et toujours à l'écoute. J'ai obtenu mon permis du premier coup grâce à AE-FAGARU !", 'init' => 'AD'],
                    ['name' => 'Moussa S.', 'role' => 'Formation accélérée', 'quote' => "J'avais peu de temps avant mon départ à l'étranger. L'équipe a su s'adapter à mon emploi du temps chargé avec un programme intensif parfait. Merci !", 'init' => 'MS'],
                    ['name' => 'Fatou N.', 'role' => 'Perfectionnement · 2023', 'quote' => "Après 10 ans sans conduire, j'avais perdu confiance. Les cours de perfectionnement m'ont permis de retrouver mes réflexes et mon assurance au volant.", 'init' => 'FN'],
                    ['name' => 'Ibrahima T.', 'role' => 'Permis B · 2024', 'quote' => "Le sérieux de cette auto-école n'est pas un mythe. Véhicules récents, moniteurs professionnels, et un vrai suivi personnalisé. Je recommande à 100%.", 'init' => 'IT'],
                    ['name' => 'Aïssatou B.', 'role' => 'Code + Conduite', 'quote' => "Les cours de code en ligne combinés aux heures de conduite m'ont permis d'optimiser mon temps. Réussite du code et du permis en moins de 3 mois !", 'init' => 'AB'],
                ];
            @endphp
            @foreach($testimonials as $t)
            <div class="t4-card">
                <div class="t4-stars">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>
                <p class="t4-quote">« {{ $t['quote'] }} »</p>
                <div class="t4-author">
                    <div class="t4-avatar">{{ $t['init'] }}</div>
                    <div class="t4-author-info">
                        <div class="t4-author-name">{{ $t['name'] }}</div>
                        <div class="t4-author-meta">{{ $t['role'] }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="t4-nav">
            <button onclick="document.getElementById('t4Track').scrollBy({left:-480,behavior:'smooth'})" aria-label="Précédent"><i class="fas fa-arrow-left"></i></button>
            <button onclick="document.getElementById('t4Track').scrollBy({left:480,behavior:'smooth'})" aria-label="Suivant"><i class="fas fa-arrow-right"></i></button>
        </div>
    </div>
</section>

<!-- ══════════════════════════════
     ⑧ CONTACT
══════════════════════════════ -->
<section class="cont4" id="contact">
    <div class="cont4-inner">
        <div class="rv">
            <span class="ae4-label">Nous contacter</span>
            <h2 class="cont4-title" style="margin-top:1.6rem">
                {{ __('autoecole.contact_title') }}
                <em>dès maintenant</em>
            </h2>
        </div>

        <a href="tel:{{ __('autoecole.contact_phone') }}" class="cont4-phone rv">
            {{ __('autoecole.contact_phone') }}
        </a>

        <div class="cont4-grid rv">
            <div class="ci4-item">
                <div class="ci4-icon"><i class="fas fa-clock"></i></div>
                <h4>Horaires</h4>
                <p>Lun–Sam : 8h – 18h</p>
            </div>
            <div class="ci4-item">
                <div class="ci4-icon"><i class="fas fa-map-marker-alt"></i></div>
                <h4>Adresse</h4>
                <p>Dakar, Sénégal</p>
            </div>
            <div class="ci4-item">
                <div class="ci4-icon"><i class="fas fa-envelope"></i></div>
                <h4>Email</h4>
                <p>contact@fagaru.com</p>
            </div>
        </div>
    </div>
</section>

</div>{{-- /ae4 --}}

<script>
/* ── Progress ── */
const vp = document.getElementById('ae4p');
window.addEventListener('scroll', () => {
    const h = document.documentElement;
    vp.style.transform = `scaleX(${h.scrollTop/(h.scrollHeight-h.clientHeight)||0})`;
}, { passive:true });

/* ── Reveal ── */
const rvObs = new IntersectionObserver(entries => {
    entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('on'); });
}, { threshold:.07, rootMargin:'0px 0px -60px 0px' });
document.querySelectorAll('.rv').forEach(el => rvObs.observe(el));

/* ── Hero title letter-by-letter reveal ── */
document.querySelectorAll('[data-reveal-text]').forEach(el => {
    const txt = el.dataset.revealText;
    if(!txt) return;
    const existing = el.querySelector('em');
    const words = txt.split(' ');
    const wordHTML = words.map(w => {
        const letters = w.split('').map((l, i) =>
            `<span class="letter" style="animation-delay:${.4 + i*.04}s">${l}</span>`
        ).join('');
        return `<span class="word">${letters}</span>`;
    }).join(' ');
    if(existing) {
        el.innerHTML = wordHTML + existing.outerHTML;
    } else {
        el.innerHTML = wordHTML;
    }
});

/* ── Custom cursor ── */
const cur = document.getElementById('ae4c');
const curt = document.getElementById('ae4ct');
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
    document.querySelectorAll('a,button,.ae4-btn,.p4-card,.pf4-card,.cc4-card,.d4-item,.t4-card,.ci4-item,.cont4-phone').forEach(el => {
        el.addEventListener('mouseenter', ()=>cur.classList.add('hover'));
        el.addEventListener('mouseleave', ()=>cur.classList.remove('hover'));
    });
}

/* ── Hero parallax ── */
const hBg = document.querySelector('.h4-bg img');
window.addEventListener('scroll', () => {
    if (hBg) hBg.style.transform = `scale(1.06) translateY(${scrollY * .1}px)`;
}, { passive:true });

/* ── Magnetic buttons ── */
document.querySelectorAll('.ae4-btn').forEach(btn => {
    btn.addEventListener('mousemove', e => {
        const r = btn.getBoundingClientRect();
        const x = (e.clientX - r.left - r.width/2) * .16;
        const y = (e.clientY - r.top  - r.height/2) * .16;
        btn.style.transform = `translate(${x}px,${y}px) translateY(-4px)`;
    });
    btn.addEventListener('mouseleave', () => btn.style.transform = '');
});

/* ── 3D tilt pack cards ── */
document.querySelectorAll('.p4-card').forEach(card => {
    card.addEventListener('mouseenter', () => card.style.transition = 'background .6s,transform .08s');
    card.addEventListener('mouseleave', () => {
        card.style.transition = 'background .6s,transform .8s cubic-bezier(.19,1,.22,1)';
        card.style.transform = '';
    });
    card.addEventListener('mousemove', e => {
        const r = card.getBoundingClientRect();
        const x = (e.clientX - r.left)/r.width  - .5;
        const y = (e.clientY - r.top )/r.height - .5;
        card.style.transform = `perspective(1200px) rotateY(${x*8}deg) rotateX(${-y*8}deg) translateZ(14px) translateY(-10px)`;
    });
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
new MutationObserver(() => {
    const n = document.querySelector('.ae4-noise');
    if (n) { n.style.display='none'; requestAnimationFrame(() => n.style.display=''); }
}).observe(document.documentElement, { attributes:true, attributeFilter:['class'] });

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
</script>

@endsection