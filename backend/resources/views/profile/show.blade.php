@extends('layouts.app')

@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;0,9..144,600;0,9..144,700;1,9..144,400&family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

{{-- Anti-flash : applique le thème AVANT le rendu --}}
<script>
(function(){
    var s = localStorage.getItem('theme')
         || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    document.documentElement.classList.toggle('dark', s === 'dark');
})();
</script>

<style>
/* ================================================================
   PROFILE v8 — AE-FAGARU · Premium Identity
   Fraunces · Inter · JetBrains Mono · Gold × Navy
================================================================ */

:root {
    --bg: #0a0a0f;
    --s1: #12121a;
    --s2: #1a1a24;
    --s3: #232330;
    --s4: #2d2d3d;

    --t1: #f5f5f7;
    --t2: #a8a8b3;
    --t3: #6b6b78;
    --t4: #4a4a57;

    --gold: #d4af37;
    --gold-l: #f4d03f;
    --gold-d: #b8941f;
    --gold-glow: rgba(212, 175, 55, 0.18);
    --gold-dim: rgba(212, 175, 55, 0.08);

    --red: #ef4444;
    --red-dim: rgba(239, 68, 68, 0.12);
    --green: #10b981;
    --green-dim: rgba(16, 185, 129, 0.12);
    --blue: #3b82f6;

    --border: rgba(255, 255, 255, 0.06);
    --border-h: rgba(212, 175, 55, 0.35);

    --shadow-sm: 0 2px 8px rgba(0,0,0,.3);
    --shadow-md: 0 8px 24px rgba(0,0,0,.4);
    --shadow-lg: 0 16px 48px rgba(0,0,0,.5);
    --shadow-gold: 0 12px 40px rgba(212,175,55,.25);

    --r-sm: 8px; --r-md: 12px; --r-lg: 16px; --r-xl: 24px;

    --f-display: 'Fraunces', Georgia, serif;
    --f-body: 'Inter', -apple-system, sans-serif;
    --f-mono: 'JetBrains Mono', monospace;

    --ease-out: cubic-bezier(.16,1,.3,1);
    --ease-spring: cubic-bezier(.34,1.56,.64,1);
    --ease-smooth: cubic-bezier(.4,0,.2,1);
}

html:not(.dark) {
    --bg: #fafaf9;
    --s1: #ffffff;
    --s2: #f5f5f7;
    --s3: #ececed;
    --s4: #e4e4e7;
    --t1: #0a0a0f;
    --t2: #3d3d4a;
    --t3: #6b6b78;
    --t4: #9d9da8;
    --gold: #b8941f;
    --gold-l: #d4af37;
    --gold-d: #8b6f0f;
    --gold-glow: rgba(184,148,31,.15);
    --gold-dim: rgba(184,148,31,.06);
    --border: rgba(0,0,0,.08);
    --border-h: rgba(184,148,31,.4);
    --shadow-sm: 0 2px 8px rgba(0,0,0,.06);
    --shadow-md: 0 8px 24px rgba(0,0,0,.08);
    --shadow-lg: 0 16px 48px rgba(0,0,0,.12);
    --shadow-gold: 0 12px 40px rgba(184,148,31,.2);
}

* { box-sizing: border-box; margin: 0; padding: 0; }

body {
    background: var(--bg) !important;
    color: var(--t1);
    font-family: var(--f-body);
    -webkit-font-smoothing: antialiased;
    transition: background .35s, color .35s;
}

a { text-decoration: none; }

.pf-page { min-height: 100vh; position: relative; overflow-x: hidden; }

/* ── Ambient background ── */
.ambient { position: fixed; inset: 0; pointer-events: none; z-index: 0; overflow: hidden; }
.orb { position: absolute; border-radius: 50%; filter: blur(120px); opacity: .35; animation: orbFloat 30s ease-in-out infinite; }
.orb-1 { width: 700px; height: 700px; top: -250px; right: -200px; background: radial-gradient(circle, var(--gold-glow) 0%, transparent 70%); }
.orb-2 { width: 500px; height: 500px; bottom: -150px; left: -150px; background: radial-gradient(circle, rgba(59,130,246,.08) 0%, transparent 70%); animation-delay: -12s; }
.grid-dots {
    position: absolute; inset: 0;
    background-image: radial-gradient(rgba(212,175,55,.05) 1px, transparent 1px);
    background-size: 36px 36px;
    mask-image: radial-gradient(ellipse 70% 50% at 50% 20%, #000 10%, transparent 100%);
}
html:not(.dark) .grid-dots { background-image: radial-gradient(rgba(0,0,0,.06) 1px, transparent 1px); }
html:not(.dark) .orb { opacity: .25; }
@keyframes orbFloat {
    0%,100% { transform: translate(0,0) scale(1); }
    33% { transform: translate(40px,-40px) scale(1.1); }
    66% { transform: translate(-30px,30px) scale(.92); }
}

.wp { position: relative; z-index: 1; max-width: 1220px; margin: 0 auto; padding: 0 32px 110px; }
@media(max-width:768px){ .wp { padding: 0 16px 70px; } }

@keyframes fadeUp { from { opacity:0; transform: translateY(24px); } to { opacity:1; transform: translateY(0); } }
@keyframes pulse { 0%,100% { opacity:1; transform:scale(1);} 50% { opacity:.4; transform:scale(1.4);} }
@keyframes spin { to { transform: rotate(360deg); } }
.a  { animation: fadeUp .55s var(--ease-out) both; }
.a1{animation-delay:.05s}.a2{animation-delay:.12s}.a3{animation-delay:.19s}.a4{animation-delay:.26s}.a5{animation-delay:.33s}

/* ═══════════════════════════════════════
   HERO
═══════════════════════════════════════ */
.hero {
    display: grid;
    grid-template-columns: auto 1fr;
    gap: 48px;
    align-items: center;
    padding: 64px 0 8px;
}
@media(max-width:760px){ .hero { grid-template-columns: 1fr; gap: 32px; padding-top: 40px; text-align: center; } }

.av-wrap { position: relative; width: 156px; height: 156px; }
@media(max-width:760px){ .av-wrap { margin: 0 auto; } }

.av-ring {
    position: absolute; inset: -5px; border-radius: 32px;
    background: conic-gradient(from 0deg, var(--gold), transparent 25%, var(--gold-l) 50%, transparent 75%, var(--gold));
    animation: spin 7s linear infinite;
}
.av-ring::after {
    content:''; position: absolute; inset: 3px; border-radius: 29px; background: var(--bg);
}
.av-img {
    position: relative; z-index: 2;
    width: 156px; height: 156px; border-radius: 28px;
    object-fit: cover; display: block;
    border: 2px solid var(--border);
    box-shadow: var(--shadow-md);
}
.av-cam {
    position: absolute; bottom: -10px; right: -10px; z-index: 3;
    width: 42px; height: 42px; border-radius: 14px;
    background: linear-gradient(135deg, var(--gold), var(--gold-d));
    border: 3px solid var(--bg);
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; color: #0a0a0f;
    transition: transform .25s var(--ease-spring), box-shadow .25s;
    box-shadow: var(--shadow-gold);
}
.av-cam:hover { transform: scale(1.12) rotate(-8deg); }
.av-cam svg { width: 16px; height: 16px; }

.eyebrow {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 6px 14px; border-radius: 999px;
    background: var(--gold-dim); border: 1px solid var(--border-h);
    font-family: var(--f-mono); font-size: 11px; font-weight: 600;
    letter-spacing: .12em; text-transform: uppercase; color: var(--gold);
    margin-bottom: 16px;
}
.eyebrow-dot { width: 6px; height: 6px; border-radius: 50%; background: var(--gold); box-shadow: 0 0 8px var(--gold); animation: pulse 2s infinite; }

.hname {
    font-family: var(--f-display);
    font-size: clamp(2.4rem, 5vw, 4rem);
    font-weight: 700; letter-spacing: -.03em; line-height: 1.05;
    color: var(--t1); margin-bottom: 14px;
}
.hname em { font-style: italic; font-weight: 400; color: var(--gold); }

.hmeta { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 26px; }
@media(max-width:760px){ .hmeta { justify-content: center; } }
.hemail { font-family: var(--f-mono); font-size: 14px; color: var(--t2); }

.chip {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 4px 12px; border-radius: 999px;
    font-size: 11.5px; font-weight: 600;
    background: var(--s2); border: 1px solid var(--border);
    color: var(--t2); transition: all .25s;
}
.chip:hover { border-color: var(--border-h); color: var(--t1); }
.chip-gold { background: var(--gold-dim); border-color: var(--border-h); color: var(--gold); }
.chip-green { background: var(--green-dim); border-color: rgba(16,185,129,.3); color: var(--green); }
.chip-dot { width: 6px; height: 6px; border-radius: 50%; background: currentColor; animation: pulse 2s infinite; }

.cpb {
    padding: 3px 11px; border-radius: 6px;
    background: var(--s2); border: 1px solid var(--border);
    font-size: 10.5px; font-weight: 600; color: var(--t2);
    cursor: pointer; font-family: var(--f-body);
    transition: all .15s;
}
.cpb:hover { background: var(--s3); color: var(--t1); border-color: var(--border-h); }

.actions { display: flex; gap: 10px; flex-wrap: wrap; }
@media(max-width:760px){ .actions { justify-content: center; } }

/* ── Buttons ── */
.btn {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 11px 22px; border-radius: var(--r-md);
    font-size: 13px; font-weight: 600; cursor: pointer; border: none;
    font-family: var(--f-body); white-space: nowrap;
    transition: all .25s var(--ease-spring);
    position: relative; overflow: hidden;
}
.btn svg { width: 13px; height: 13px; flex-shrink: 0; }
.btn-gold { background: linear-gradient(135deg, var(--gold), var(--gold-d)); color: #0a0a0f; box-shadow: var(--shadow-sm); }
.btn-gold::before {
    content:''; position: absolute; inset: 0;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,.35), transparent);
    transform: translateX(-100%); transition: transform .6s;
}
.btn-gold:hover { transform: translateY(-2px); box-shadow: var(--shadow-gold); }
.btn-gold:hover::before { transform: translateX(100%); }
.btn-ghost { background: var(--s2); color: var(--t2); border: 1px solid var(--border); }
.btn-ghost:hover { background: var(--s3); color: var(--t1); border-color: var(--border-h); transform: translateY(-1px); }
.btn-danger { background: var(--red-dim); color: var(--red); border: 1px solid rgba(239,68,68,.25); }
.btn-danger:hover { background: var(--red); color: #fff; transform: translateY(-1px); box-shadow: 0 8px 24px rgba(239,68,68,.3); }

/* ═══════════════════════════════════════
   TABS
═══════════════════════════════════════ */
.tabs {
    display: flex; gap: 4px;
    border-bottom: 1px solid var(--border);
    margin: 40px 0 32px;
    overflow-x: auto; scrollbar-width: none;
}
.tabs::-webkit-scrollbar { display: none; }
.tabn {
    display: flex; align-items: center; gap: 8px;
    padding: 14px 22px; background: none; border: none;
    border-bottom: 2px solid transparent;
    font-family: var(--f-body); font-size: 13px; font-weight: 600;
    color: var(--t3); cursor: pointer; white-space: nowrap;
    transition: all .2s;
    position: relative;
}
.tabn:hover { color: var(--t1); }
.tabn.on { color: var(--gold); border-bottom-color: var(--gold); }
.tabn svg { width: 14px; height: 14px; }

.tab-panel { display: none; }
.tab-panel.on { display: block; animation: fadeUp .4s var(--ease-out); }

/* ═══════════════════════════════════════
   LAYOUT
═══════════════════════════════════════ */
.body { display: grid; grid-template-columns: 320px 1fr; gap: 24px; align-items: start; }
@media(max-width:960px){ .body { grid-template-columns: 1fr; } }
.side { display: flex; flex-direction: column; gap: 16px; }
@media(min-width:961px){ .side { position: sticky; top: 24px; } }

/* ── Cards ─ */
.card, .sc {
    background: var(--s1); border: 1px solid var(--border);
    border-radius: var(--r-xl); overflow: hidden; position: relative;
    transition: border-color .3s, box-shadow .3s, background .35s;
}
.card::before, .sc::before {
    content:''; position: absolute; top: 0; left: 0; right: 0; height: 1px;
    background: linear-gradient(90deg, transparent, var(--gold-glow), transparent);
}
.card:hover, .sc:hover { border-color: var(--border-h); box-shadow: var(--shadow-md); }

.card-hd, .sc-hd {
    display: flex; align-items: center; justify-content: space-between; gap: 12px;
    padding: 18px 24px; border-bottom: 1px solid var(--border);
}
.card-lb { font-family: var(--f-mono); font-size: 10.5px; font-weight: 600; letter-spacing: .16em; text-transform: uppercase; color: var(--t3); }

.sc-ttl { display: flex; align-items: center; gap: 12px; font-family: var(--f-display); font-size: 17px; font-weight: 600; color: var(--t1); }
.sc-ic { width: 36px; height: 36px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.sc-ic svg { width: 15px; height: 15px; color: #fff; }
.sc-bd { padding: 24px; }

/* Rows */
.sr { display: flex; align-items: center; justify-content: space-between; padding: 13px 24px; border-bottom: 1px solid var(--border); transition: background .15s; }
.sr:last-child { border-bottom: none; }
.sr:hover { background: var(--s2); }
.sr-k { font-size: 12.5px; color: var(--t3); }
.sr-v { font-size: 13px; font-weight: 600; color: var(--t1); font-family: var(--f-mono); }

.badge { display: inline-flex; align-items: center; gap: 5px; padding: 3px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; }
.bg-g { background: var(--green-dim); color: var(--green); }
.bg-o { background: var(--gold-dim); color: var(--gold); }

/* Quick links */
.ql {
    display: flex; align-items: center; gap: 14px; width: 100%;
    padding: 14px 24px; border: none; background: none; text-align: left;
    border-bottom: 1px solid var(--border);
    font-family: var(--f-body); cursor: pointer;
    transition: background .15s, padding-left .2s;
}
.ql:last-child { border-bottom: none; }
.ql:hover { background: var(--s2); padding-left: 28px; }
.ql:hover .ql-ar { transform: translateX(4px); color: var(--gold); opacity: 1; }
.ql:hover .ql-lb { color: var(--t1); }
.ql-ic { width: 36px; height: 36px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; transition: transform .25s var(--ease-spring); }
.ql:hover .ql-ic { transform: scale(1.1) rotate(-6deg); }
.ql-ic svg { width: 14px; height: 14px; color: #fff; }
.ql-lb { font-size: 13px; font-weight: 600; color: var(--t2); flex: 1; transition: color .15s; }
.ql-ar { font-size: 12px; color: var(--t3); opacity: .4; transition: all .2s; }

/* Info rows (profil) */
.ir { display: flex; align-items: flex-start; gap: 15px; padding: 15px 0; border-bottom: 1px solid var(--border); }
.ir:last-child { border-bottom: none; padding-bottom: 0; }
.ir-ic { width: 38px; height: 38px; border-radius: 10px; background: var(--s2); border: 1px solid var(--border); display: flex; align-items: center; justify-content: center; flex-shrink: 0; transition: all .25s; }
.ir:hover .ir-ic { border-color: var(--border-h); background: var(--gold-dim); }
.ir-ic svg { width: 15px; height: 15px; color: var(--gold); }
.ir-k { font-family: var(--f-mono); font-size: 10px; font-weight: 600; letter-spacing: .14em; text-transform: uppercase; color: var(--t3); display: block; margin-bottom: 5px; }
.ir-v { font-size: 15px; font-weight: 500; color: var(--t1); display: flex; align-items: center; gap: 9px; flex-wrap: wrap; }
.ir-vn { font-size: 14px; color: var(--t3); font-style: italic; opacity: .6; }

/* Forms */
.fg { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
@media(max-width:620px){ .fg { grid-template-columns: 1fr; } }
.fgf { grid-column: 1 / -1; }
.fl { display: block; font-family: var(--f-mono); font-size: 10.5px; font-weight: 600; letter-spacing: .14em; text-transform: uppercase; color: var(--t3); margin-bottom: 8px; }
.fi {
    width: 100%; padding: 12px 16px; border-radius: var(--r-md);
    border: 1.5px solid var(--border); background: var(--s2);
    font-size: 14px; color: var(--t1); font-family: var(--f-body); outline: none;
    transition: border-color .2s, box-shadow .2s, background .2s;
}
.fi:focus { border-color: var(--gold); box-shadow: 0 0 0 3px var(--gold-glow); background: var(--s1); }
.fi::placeholder { color: var(--t4); }

.uz {
    border: 1.5px dashed var(--border); border-radius: var(--r-lg);
    padding: 28px 24px; text-align: center; cursor: pointer;
    transition: all .25s; position: relative; overflow: hidden;
}
.uz:hover { border-color: var(--gold); background: var(--gold-dim); }
.uz input { position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%; }
.uz-ic { font-size: 30px; margin-bottom: 10px; display: block; }
.uz-t { font-size: 14px; font-weight: 600; color: var(--t1); display: block; margin-bottom: 4px; }
.uz-s { font-size: 12px; color: var(--t3); }

.psb { display: flex; gap: 5px; margin-top: 8px; }
.psb-b { flex: 1; height: 4px; border-radius: 4px; background: var(--s3); transition: background .3s; }
.psb-b.s1 { background: var(--red); }
.psb-b.s2 { background: #f59e0b; }
.psb-b.s3 { background: var(--green); }
.fh { font-size: 11.5px; color: var(--t3); margin-top: 6px; display: block; }

.br { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; padding-top: 12px; }

.dv { display: flex; align-items: center; gap: 14px; padding: 4px 0; margin: 6px 0 18px; }
.dv::before, .dv::after { content:''; flex: 1; height: 1px; background: var(--border); }
.dv span { font-family: var(--f-mono); font-size: 10px; font-weight: 600; letter-spacing: .16em; text-transform: uppercase; color: var(--t3); white-space: nowrap; }

/* Stats */
.sg { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; }
@media(max-width:700px){ .sg { grid-template-columns: 1fr 1fr; } }
.st {
    background: var(--s2); border: 1px solid var(--border);
    border-radius: var(--r-lg); padding: 22px 18px;
    position: relative; overflow: hidden;
    transition: all .3s var(--ease-smooth);
}
.st::before {
    content:''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
    background: var(--accent, var(--gold));
    transform: scaleX(0); transform-origin: left; transition: transform .5s var(--ease-out);
}
.st:hover { transform: translateY(-4px); border-color: var(--border-h); box-shadow: var(--shadow-md); }
.st:hover::before { transform: scaleX(1); }
.st-k { font-family: var(--f-mono); font-size: 10px; font-weight: 600; letter-spacing: .14em; text-transform: uppercase; color: var(--t3); display: block; margin-bottom: 12px; }
.st-v { font-size: 32px; font-weight: 700; color: var(--t1); line-height: 1; font-family: var(--f-display); }
.st-s { font-size: 11.5px; color: var(--t3); margin-top: 7px; display: block; font-family: var(--f-mono); }

/* Timeline */
.tl { display: flex; flex-direction: column; }
.tl-i { display: flex; gap: 15px; padding: 15px 0; border-bottom: 1px solid var(--border); }
.tl-i:last-child { border-bottom: none; padding-bottom: 0; }
.tl-d { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; margin-top: 5px; }
.tl-b { flex: 1; }
.tl-t { font-size: 13.5px; font-weight: 600; color: var(--t1); display: block; }
.tl-s { font-size: 12px; color: var(--t3); display: block; margin-top: 3px; font-family: var(--f-mono); }
.tl-r { font-size: 11.5px; color: var(--t3); white-space: nowrap; font-family: var(--f-mono); }

/* Client info chips */
.cg { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
@media(max-width:700px){ .cg { grid-template-columns: 1fr 1fr; } }
@media(max-width:480px){ .cg { grid-template-columns: 1fr; } }
.cc { background: var(--s2); border: 1px solid var(--border); border-radius: var(--r-lg); padding: 18px; transition: all .25s; }
.cc:hover { border-color: var(--border-h); background: var(--s3); }
.cc-k { font-family: var(--f-mono); font-size: 10px; font-weight: 600; letter-spacing: .14em; text-transform: uppercase; color: var(--t3); display: block; margin-bottom: 8px; }
.cc-v { font-size: 14px; font-weight: 500; color: var(--t1); }
.cc-vn { font-size: 13.5px; color: var(--t3); font-style: italic; opacity: .6; }

/* Admin links */
.ag { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; }
@media(max-width:640px){ .ag { grid-template-columns: 1fr; } }
.al {
    display: flex; align-items: center; gap: 13px; padding: 18px;
    background: var(--s2); border: 1px solid var(--border); border-radius: var(--r-lg);
    font-size: 13px; font-weight: 600; color: var(--t2);
    transition: all .25s var(--ease-spring);
}
.al:hover { background: var(--s3); border-color: var(--border-h); color: var(--t1); transform: translateY(-3px); box-shadow: var(--shadow-md); }
.al-ic { width: 34px; height: 34px; border-radius: 9px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; transition: transform .25s var(--ease-spring); }
.al:hover .al-ic { transform: scale(1.12) rotate(-6deg); }
.al-ic svg { width: 14px; height: 14px; color: #fff; }

/* Preferences */
.pg { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
@media(max-width:700px){ .pg { grid-template-columns: 1fr; } }
.pc { background: var(--s2); border: 1px solid var(--border); border-radius: var(--r-lg); padding: 24px 22px; transition: all .25s; }
.pc:hover { border-color: var(--border-h); transform: translateY(-3px); box-shadow: var(--shadow-md); }
.pc-ico { font-size: 28px; margin-bottom: 14px; display: block; }
.pc-t { font-size: 15px; font-weight: 700; color: var(--t1); margin-bottom: 6px; font-family: var(--f-display); }
.pc-s { font-size: 12.5px; color: var(--t3); margin-bottom: 18px; line-height: 1.6; }
.lang-bs { display: flex; gap: 8px; }
.lang-b { flex: 1; text-align: center; padding: 9px 0; border-radius: 9px; font-size: 12px; font-weight: 700; font-family: var(--f-mono); letter-spacing: .05em; transition: all .2s; border: 1px solid var(--border); color: var(--t3); background: var(--s1); }
.lang-b:hover { border-color: var(--border-h); color: var(--t1); }
.lang-b.on { background: linear-gradient(135deg, var(--gold), var(--gold-d)); color: #0a0a0f; border-color: var(--gold); }

/* Danger zone */
.dz { border: 1px solid rgba(239,68,68,.25); border-radius: var(--r-xl); overflow: hidden; margin-top: 18px; background: var(--s1); }
.dz-hd { background: var(--red-dim); padding: 16px 26px; border-bottom: 1px solid rgba(239,68,68,.2); display: flex; align-items: center; gap: 10px; }
.dz-ttl { font-size: 12.5px; font-weight: 700; color: var(--red); letter-spacing: .08em; text-transform: uppercase; }
.dz-bd { padding: 24px 26px; }
.dz-ds { font-size: 13.5px; color: var(--t3); line-height: 1.7; margin-bottom: 18px; }

/* Modal photo */
.av-m { position: fixed; inset: 0; background: rgba(4,7,14,.9); backdrop-filter: blur(14px); display: none; align-items: center; justify-content: center; z-index: 9999; padding: 20px; }
.av-m.open { display: flex; animation: fadeUp .3s var(--ease-out); }
.av-mi { position: relative; max-width: 580px; width: 100%; }
.av-mc { position: absolute; top: -14px; right: -14px; width: 40px; height: 40px; border-radius: 50%; background: var(--red); border: 3px solid var(--bg); color: #fff; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: transform .2s var(--ease-spring); z-index: 1; }
.av-mc:hover { transform: scale(1.1) rotate(90deg); }
.av-m img { width: 100%; border-radius: 20px; box-shadow: var(--shadow-lg); }

::-webkit-scrollbar { width: 5px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: var(--s3); border-radius: 4px; }
::-webkit-scrollbar-thumb:hover { background: var(--gold); }

@media (prefers-reduced-motion: reduce) {
    *, *::before, *::after { animation-duration: .01ms !important; transition-duration: .01ms !important; }
}
:focus-visible { outline: 2px solid var(--gold); outline-offset: 2px; }
</style>

@php $locale = app()->getLocale(); @endphp

<div class="pf-page">
    <div class="ambient" aria-hidden="true">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="grid-dots"></div>
    </div>

    <div class="wp">

        {{-- ══════════ HERO ══════════ --}}
        <div class="hero a a1">
            <div class="av-wrap">
                <div class="av-ring"></div>
                <img id="photoPreview"
                     src="{{ $user->profile_photo ? asset('storage/'.$user->profile_photo) : asset('images/default-avatar.png') }}"
                     class="av-img" alt="{{ $user->name }}">
                <label class="av-cam" id="av-lbl" title="Changer la photo">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M23 19a2 2 0 01-2 2H3a2 2 0 01-2-2V8a2 2 0 012-2h4l2-3h6l2 3h4a2 2 0 012 2z"/>
                        <circle cx="12" cy="13" r="4"/>
                    </svg>
                </label>
                <form id="av-form" method="POST" action="{{ route('profile.updatePhoto') }}" enctype="multipart/form-data" style="display:none">
                    @csrf
                    <input type="file" id="av-input" name="profile_photo" accept="image/*"
                           onchange="document.getElementById('photoPreview').src=URL.createObjectURL(this.files[0]);document.getElementById('av-mi-img').src=URL.createObjectURL(this.files[0]);this.form.submit()">
                </form>
            </div>

            <div>
                <div class="eyebrow">
                    <span class="eyebrow-dot"></span>
                    @if($user->is_super_admin || $user->is_admin_principal) Super Administrateur
                    @elseif($user->is_admin) Administrateur
                    @else Élève @endif
                </div>

                <h1 class="hname">
                    {{ explode(' ', $user->name)[0] }}
                    @if(count(explode(' ', $user->name)) > 1)
                        <em>{{ implode(' ', array_slice(explode(' ', $user->name), 1)) }}</em>
                    @endif
                </h1>

                <div class="hmeta">
                    <span class="hemail">{{ $user->email }}</span>
                    <button class="cpb" onclick="cp('{{ $user->email }}', this)">copier</button>
                    <span class="chip chip-green"><span class="chip-dot"></span> Compte vérifié</span>
                    <span class="chip"><i class="fas fa-calendar-alt" style="font-size:10px"></i> Membre depuis {{ $user->created_at?->format('M Y') }}</span>
                </div>

                <div class="actions">
                    <a href="{{ route('profile.edit') }}" class="btn btn-gold">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        {{ __('profile_show.edit_profile') }}
                    </a>
                    @if($user->client && !$user->is_admin)
                    <a href="{{ route('favoris.index') }}" class="btn btn-ghost">
                        <svg viewBox="0 0 20 20" fill="currentColor" style="color:var(--red)"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/></svg>
                        {{ __('profile_show.favorites') }}
                        <span class="chip" style="padding:1px 8px">{{ $user->client->favoris->count() }}</span>
                    </a>
                    @endif
                    <button onclick="document.getElementById('av-m').classList.add('open')" class="btn btn-ghost">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        {{ __('profile_show.view_photo') }}
                    </button>
                    <button onclick="toggleTheme()" class="btn btn-ghost" title="Basculer le thème">
                        <span id="theme-icon">🌗</span>
                    </button>
                    <form method="POST" action="{{ route('logout') }}" style="margin:0">
                        @csrf
                        <button type="submit" class="btn btn-danger">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                            {{ __('ui.logout') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- ══════════ TABS ══════════ --}}
        <div class="tabs a a2">
            <button class="tabn on" onclick="tab(this,'info')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                Profil
            </button>
            <button class="tabn" onclick="tab(this,'stats')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Statistiques
            </button>
            @if($user->client)
            <button class="tabn" onclick="tab(this,'client')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>
                Informations
            </button>
            @endif
            <button class="tabn" onclick="tab(this,'prefs')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/></svg>
                Préférences
            </button>
            @if($user->is_admin || $user->is_admin_principal)
            <button class="tabn" onclick="tab(this,'admin')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                Admin
            </button>
            @endif
        </div>

        {{-- ══════════ BODY ══════════ --}}
        <div class="body">

            <aside class="side">
                <div class="card a a3">
                    <div class="card-hd">
                        <span class="card-lb">Votre compte</span>
                        <span class="badge bg-g"><span class="chip-dot"></span> Actif</span>
                    </div>
                    <div class="sr"><span class="sr-k">Statut</span><span class="badge bg-g">✓ Vérifié</span></div>
                    <div class="sr"><span class="sr-k">Membre depuis</span><span class="sr-v">{{ $user->created_at?->format('M Y') }}</span></div>
                    <div class="sr"><span class="sr-k">Activité</span><span class="sr-v" style="font-size:11px">{{ $user->updated_at?->diffForHumans() }}</span></div>
                    <div class="sr">
                        <span class="sr-k">Rôle</span>
                        <span class="badge bg-o">
                            @if($user->is_super_admin||$user->is_admin_principal) Super Admin
                            @elseif($user->is_admin) Admin
                            @else Client(e) @endif
                        </span>
                    </div>
                </div>

                <div class="card a a4">
                    <div class="card-hd"><span class="card-lb">Accès rapide</span></div>
                    <a href="{{ route('devis.create') }}" class="ql">
                        <div class="ql-ic" style="background:linear-gradient(135deg,#9333ea,#db2777)">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                        </div>
                        <span class="ql-lb">Nouveau devis</span>
                        <span class="ql-ar">›</span>
                    </a>
                    <a href="{{ route('contrats.index') }}" class="ql">
                        <div class="ql-ic" style="background:linear-gradient(135deg,#16a34a,#059669)">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/></svg>
                        </div>
                        <span class="ql-lb">Mes contrats</span>
                        <span class="ql-ar">›</span>
                    </a>
                    @if($user->client && !$user->is_admin)
                    <a href="{{ route('favoris.index') }}" class="ql">
                        <div class="ql-ic" style="background:linear-gradient(135deg,#c0253b,#9f1239)">
                            <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/></svg>
                        </div>
                        <span class="ql-lb">
                            {{ __('profile_show.favorites') }}
                            <span class="chip" style="padding:1px 7px;margin-left:6px">{{ $user->client->favoris->count() }}</span>
                        </span>
                        <span class="ql-ar">›</span>
                    </a>
                    @endif
                    <a href="{{ route('contact.index') }}" class="ql">
                        <div class="ql-ic" style="background:linear-gradient(135deg,#0891b2,#0d9488)">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
                        </div>
                        <span class="ql-lb">Assistance</span>
                        <span class="ql-ar">›</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" style="margin:0">
                        @csrf
                        <button type="submit" class="ql">
                            <div class="ql-ic" style="background:var(--red-dim);border:1px solid rgba(239,68,68,.25)">
                                <svg viewBox="0 0 24 24" fill="none" stroke="var(--red)" stroke-width="2"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                            </div>
                            <span class="ql-lb" style="color:var(--red)">{{ __('ui.logout') }}</span>
                            <span class="ql-ar">›</span>
                        </button>
                    </form>
                </div>

                <a href="{{ route('profile.edit') }}" class="btn btn-ghost a a5" style="justify-content:center">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width:13px;height:13px"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    {{ __('profile_show.edit_profile') }}
                </a>
            </aside>

            <div class="main">

                {{-- ═══ TAB PROFIL ═══ --}}
                <div id="t-info" class="tab-panel on">
                    <div class="sc a a3">
                        <div class="sc-hd">
                            <div class="sc-ttl">
                                <div class="sc-ic" style="background:linear-gradient(135deg,#3b82f6,#6366f1)">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                                </div>
                                Informations personnelles
                            </div>
                            <button class="btn btn-ghost" style="font-size:12px;padding:8px 16px" onclick="toggleEdit()">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width:11px;height:11px"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                Modifier
                            </button>
                        </div>
                        <div class="sc-bd">
                            <div id="pf-read">
                                <div class="ir">
                                    <div class="ir-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg></div>
                                    <div><span class="ir-k">Nom complet</span><span class="ir-v">{{ $user->name }}</span></div>
                                </div>
                                <div class="ir">
                                    <div class="ir-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></div>
                                    <div>
                                        <span class="ir-k">Email</span>
                                        <span class="ir-v" style="font-family:var(--f-mono);font-size:14px">
                                            <a href="mailto:{{ $user->email }}" style="color:var(--t1)">{{ $user->email }}</a>
                                            <button class="cpb" onclick="cp('{{ $user->email }}',this)">copier</button>
                                        </span>
                                    </div>
                                </div>
                                <div class="ir">
                                    <div class="ir-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.81a19.79 19.79 0 01-3.07-8.67A2 2 0 012 0h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 14.93" transform="translate(1,1)"/></svg></div>
                                    <div>
                                        <span class="ir-k">Téléphone</span>
                                        @if($user->client && $user->client->telephone)
                                            <span class="ir-v" style="font-family:var(--f-mono);font-size:14px">
                                                {{ $user->client->telephone }}
                                                <button class="cpb" onclick="cp('{{ $user->client->telephone }}',this)">copier</button>
                                            </span>
                                        @else
                                            <span class="ir-vn">Non renseigné</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div id="pf-docs" style="margin-top:18px">
                                <div class="dv"><span>Documents d'identité</span></div>
                                @if($user->client && ($user->client->piece_identite || $user->client->autre_document))
                                    <div class="ir">
                                        <div class="ir-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M16 4v16M8 4v16M2 10h20"/></svg></div>
                                        <div>
                                            @if($user->client->piece_identite)
                                                <span class="ir-k">CIN</span>
                                                <span class="ir-v" style="font-family:var(--f-mono);font-size:14px">
                                                    {{ $user->client->piece_identite }}
                                                    <button class="cpb" onclick="cp('{{ $user->client->piece_identite }}',this)">copier</button>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    <span class="ir-vn">Aucun document renseigné</span>
                                @endif
                            </div>

                            <div id="pf-edit" style="display:none;margin-top:18px">
                                <div class="dv"><span>Modifier le profil</span></div>
                                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                                    @csrf @method('PATCH')
                                    <div class="fg">
                                        <div>
                                            <label class="fl">Nom complet</label>
                                            <input type="text" name="name" class="fi" value="{{ old('name',$user->name) }}">
                                        </div>
                                        <div>
                                            <label class="fl">Email</label>
                                            <input type="email" name="email" class="fi" value="{{ old('email',$user->email) }}">
                                        </div>
                                        <div class="fgf">
                                            <label class="fl">Photo de profil</label>
                                            <div class="uz">
                                                <input type="file" name="profile_photo" accept="image/*">
                                                <span class="uz-ic">📷</span>
                                                <span class="uz-t">Glissez ou cliquez pour choisir</span>
                                                <span class="uz-s">JPG, PNG, WebP — 2 Mo max</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="br">
                                        <button type="submit" class="btn btn-gold">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width:12px;height:12px"><polyline points="20 6 9 17 4 12"/></svg>
                                            Sauvegarder
                                        </button>
                                        <button type="button" class="btn btn-ghost" onclick="toggleEdit()">Annuler</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="sc a a4" style="margin-top:18px">
                        <div class="sc-hd">
                            <div class="sc-ttl">
                                <div class="sc-ic" style="background:linear-gradient(135deg,#f59e0b,#b45309)">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                                </div>
                                Sécurité
                            </div>
                        </div>
                        <div class="sc-bd">
                            <form method="POST" action="{{ route('profile.password') }}">
                                @csrf @method('PATCH')
                                <div class="fg">
                                    <div class="fgf">
                                        <label class="fl">Mot de passe actuel</label>
                                        <input type="password" name="current_password" class="fi" placeholder="••••••••">
                                    </div>
                                    <div>
                                        <label class="fl">Nouveau mot de passe</label>
                                        <input type="password" name="password" class="fi" placeholder="••••••••" oninput="pwdStr(this.value)">
                                        <div class="psb"><div class="psb-b" id="b1"></div><div class="psb-b" id="b2"></div><div class="psb-b" id="b3"></div><div class="psb-b" id="b4"></div></div>
                                        <span class="fh" id="psh">Minimum 8 caractères</span>
                                    </div>
                                    <div>
                                        <label class="fl">Confirmation</label>
                                        <input type="password" name="password_confirmation" class="fi" placeholder="••••••••">
                                    </div>
                                </div>
                                <div class="br">
                                    <button type="submit" class="btn btn-gold">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width:12px;height:12px"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                                        Mettre à jour
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="dz a a5">
                        <div class="dz-hd">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--red)" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                            <span class="dz-ttl">Zone de danger</span>
                        </div>
                        <div class="dz-bd">
                            <p class="dz-ds">La suppression de votre compte est définitive et irréversible. Toutes vos données seront effacées immédiatement.</p>
                            <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Supprimer votre compte ? Cette action est irréversible.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:13px;height:13px"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2"/></svg>
                                    Supprimer mon compte
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- ═══ TAB STATS ═══ --}}
                <div id="t-stats" class="tab-panel">
                    <div class="sc a a3">
                        <div class="sc-hd">
                            <div class="sc-ttl">
                                <div class="sc-ic" style="background:linear-gradient(135deg,#f97316,#ef4444)">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                                </div>
                                Tableau de bord
                            </div>
                        </div>
                        <div class="sc-bd">
                            <div class="sg">
                                <div class="st" style="cursor:pointer;--accent:linear-gradient(90deg,var(--red),#f97316)" onclick="location='{{ route('favoris.index') }}'">
                                    <span class="st-k">Favoris</span>
                                    <span class="st-v">{{ $user->client ? $user->client->favoris->count() : 0 }}</span>
                                    <span class="st-s">voitures sauvegardées</span>
                                </div>
                                <div class="st" style="--accent:linear-gradient(90deg,#3b82f6,#6366f1)">
                                    <span class="st-k">Jours actif</span>
                                    <span class="st-v">{{ (int) $user->created_at?->diffInDays() }}</span>
                                    <span class="st-s">depuis inscription</span>
                                </div>
                                <div class="st" style="--accent:linear-gradient(90deg,#06b6d4,#0891b2)">
                                    <span class="st-k">Inscription</span>
                                    <span class="st-v" style="font-size:19px;font-family:var(--f-mono)">{{ $user->created_at?->format('d/m/Y') }}</span>
                                    <span class="st-s">{{ $user->created_at?->diffForHumans() }}</span>
                                </div>
                                <div class="st" style="--accent:linear-gradient(90deg,#22c55e,#16a34a)">
                                    <span class="st-k">Statut</span>
                                    <span class="st-v" style="font-size:20px;color:var(--green);display:flex;align-items:center;gap:9px">
                                        <span class="chip-dot" style="background:var(--green)"></span>Actif
                                    </span>
                                    <span class="st-s">compte vérifié</span>
                                </div>
                            </div>

                            <div style="margin-top:32px">
                                <div class="fl" style="margin-bottom:16px">Activité récente</div>
                                <div class="tl">
                                    <div class="tl-i">
                                        <div class="tl-d" style="background:var(--green);box-shadow:0 0 8px var(--green)"></div>
                                        <div class="tl-b"><span class="tl-t">Connexion réussie</span><span class="tl-s">{{ request()->ip() }}</span></div>
                                        <span class="tl-r">{{ $user->updated_at?->diffForHumans() }}</span>
                                    </div>
                                    <div class="tl-i">
                                        <div class="tl-d" style="background:var(--gold);box-shadow:0 0 8px var(--gold)"></div>
                                        <div class="tl-b"><span class="tl-t">Profil mis à jour</span><span class="tl-s">Informations personnelles modifiées</span></div>
                                        <span class="tl-r">{{ $user->updated_at?->format('d M') }}</span>
                                    </div>
                                    <div class="tl-i">
                                        <div class="tl-d" style="background:var(--blue);box-shadow:0 0 8px var(--blue)"></div>
                                        <div class="tl-b"><span class="tl-t">Compte créé</span><span class="tl-s">Bienvenue sur AE-FAGARU</span></div>
                                        <span class="tl-r">{{ $user->created_at?->format('d M Y') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ═══ TAB CLIENT ═══ --}}
                @if($user->client)
                <div id="t-client" class="tab-panel">
                    <div class="sc a a3">
                        <div class="sc-hd">
                            <div class="sc-ttl">
                                <div class="sc-ic" style="background:linear-gradient(135deg,#8b5cf6,#6d28d9)">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>
                                </div>
                                {{ __('profile_show.full_user_information') }}
                            </div>
                        </div>
                        <div class="sc-bd">
                            <div class="cg">
                                <div class="cc">
                                    <span class="cc-k">{{ __('profile_show.phone') }}</span>
                                    @if($user->client->telephone)
                                        <div style="display:flex;align-items:center;gap:9px;flex-wrap:wrap">
                                            <span class="cc-v" style="font-family:var(--f-mono);font-size:13px">{{ $user->client->telephone }}</span>
                                            <button class="cpb" onclick="cp('{{ $user->client->telephone }}',this)">copier</button>
                                        </div>
                                    @else <span class="cc-vn">{{ __('profile_show.not_provided') }}</span> @endif
                                </div>
                                <div class="cc" x-data="{full:@js($user->client->piece_identite??''),show:false,get m(){if(!this.full)return '{{ __('profile_show.not_provided') }}';return this.full.length<=4?'****':'*'.repeat(this.full.length-4)+this.full.slice(-4)}}">
                                    <span class="cc-k">{{ __('profile_show.identity') }}</span>
                                    @if($user->client->piece_identite)
                                        <div style="display:flex;align-items:center;gap:9px;flex-wrap:wrap">
                                            <span class="cc-v" style="font-family:var(--f-mono);font-size:13px;letter-spacing:.04em" x-text="show?full:m"></span>
                                            <button class="cpb" @click="show=!show" x-text="show?'masquer':'voir'"></button>
                                            <button class="cpb" onclick="cp('{{ $user->client->piece_identite }}',this)">copier</button>
                                        </div>
                                    @else <span class="cc-vn">{{ __('profile_show.not_provided') }}</span> @endif
                                </div>
                                <div class="cc">
                                    <span class="cc-k">{{ __('profile_show.birth_date') }}</span>
                                    @if($user->client->date_naissance)
                                        <span class="cc-v" style="font-family:var(--f-mono);font-size:13px">{{ \Carbon\Carbon::parse($user->client->date_naissance)->format('d/m/Y') }}</span>
                                    @else <span class="cc-vn">{{ __('profile_show.not_provided') }}</span> @endif
                                </div>
                                <div class="cc">
                                    <span class="cc-k">{{ __('profile_show.birth_place') }}</span>
                                    <span class="{{ $user->client->lieu_naissance ? 'cc-v' : 'cc-vn' }}">{{ $user->client->lieu_naissance ?? __('profile_show.not_provided') }}</span>
                                </div>
                                <div class="cc">
                                    <span class="cc-k">{{ __('profile_show.created_at') }}</span>
                                    <span class="cc-v" style="font-family:var(--f-mono);font-size:13px">{{ $user->created_at?->format('d/m/Y') }}</span>
                                </div>
                                <div class="cc">
                                    <span class="cc-k">{{ __('profile_show.updated_at') }}</span>
                                    <span class="cc-v" style="font-family:var(--f-mono);font-size:12.5px">{{ $user->updated_at?->format('d/m/Y H:i') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                {{-- ═══ TAB PREFERENCES ═══ --}}
                <div id="t-prefs" class="tab-panel">
                    <div class="sc a a3">
                        <div class="sc-hd">
                            <div class="sc-ttl">
                                <div class="sc-ic" style="background:linear-gradient(135deg,#06b6d4,#0891b2)">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/></svg>
                                </div>
                                {{ __('profile_show.preferences_section') }}
                            </div>
                        </div>
                        <div class="sc-bd">
                            <div class="pg">
                                <div class="pc">
                                    <span class="pc-ico">🌗</span>
                                    <div class="pc-t">{{ __('profile_show.dark_mode') }}</div>
                                    <div class="pc-s">{{ __('profile_show.dark_mode_desc') }}</div>
                                    <button onclick="toggleTheme()" class="btn btn-gold" style="width:100%;justify-content:center">Basculer le thème</button>
                                </div>
                                <div class="pc">
                                    <span class="pc-ico">🌍</span>
                                    <div class="pc-t">{{ __('profile_show.language') }}</div>
                                    <div class="pc-s">{{ __('profile_show.language_desc') }}</div>
                                    <div class="lang-bs">
                                        <a href="{{ route('lang.switch','fr') }}" class="lang-b {{ $locale==='fr'?'on':'' }}">FR</a>
                                        <a href="{{ route('lang.switch','wo') }}" class="lang-b {{ $locale==='wo'?'on':'' }}">WO</a>
                                        <a href="{{ route('lang.switch','en') }}" class="lang-b {{ $locale==='en'?'on':'' }}">EN</a>
                                    </div>
                                </div>
                                <div class="pc">
                                    <span class="pc-ico">⚙️</span>
                                    <div class="pc-t">{{ __('profile_show.other_options') }}</div>
                                    <ul style="list-style:none;display:flex;flex-direction:column;gap:10px;margin-top:12px">
                                        <li style="display:flex;align-items:center;gap:9px;font-size:13px;color:var(--t2)"><span style="color:var(--green);font-weight:700">✓</span>{{ __('profile_show.notifications') }}</li>
                                        <li style="display:flex;align-items:center;gap:9px;font-size:13px;color:var(--t2)"><span style="color:var(--green);font-weight:700">✓</span>{{ __('profile_show.security_settings') }}</li>
                                        <li style="display:flex;align-items:center;gap:9px;font-size:13px;color:var(--t3);font-style:italic"><span>⏳</span>{{ __('profile_show.more_soon') }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ═══ TAB ADMIN ═══ --}}
                @if($user->is_admin || $user->is_admin_principal)
                <div id="t-admin" class="tab-panel">
                    <div class="sc a a3">
                        <div class="sc-hd">
                            <div class="sc-ttl">
                                <div class="sc-ic" style="background:linear-gradient(135deg,#475569,#1e293b)">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                                </div>
                                {{ __('profile_show.admin_section') }}
                            </div>
                        </div>
                        <div class="sc-bd">
                            <div class="ag">
                                <a href="{{ route('admin.clients.index') }}" class="al">
                                    <div class="al-ic" style="background:linear-gradient(135deg,#3b82f6,#6366f1)">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
                                    </div>
                                    {{ __('profile_show.manage_clients') }}
                                </a>
                                <a href="{{ route('admin.users.index') }}" class="al">
                                    <div class="al-ic" style="background:linear-gradient(135deg,#8b5cf6,#6d28d9)">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                                    </div>
                                    {{ __('profile_show.manage_users') }}
                                </a>
                                @if($user->is_admin_principal || $user->is_super_admin)
                                <a href="{{ route('super.admin.index') }}" class="al">
                                    <div class="al-ic" style="background:linear-gradient(135deg,#c0253b,#9f1239)">
                                        <svg viewBox="0 0 20 20" fill="#fff"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"/></svg>
                                    </div>
                                    {{ __('profile_show.actions.manage_admins') }}
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endif

            </div>
        </div>

        <div style="text-align:center;margin-top:48px" class="a a5">
            <a href="{{ route('dashboard') }}" class="btn btn-ghost" style="padding:13px 32px;font-size:13.5px">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px;height:14px"><polyline points="15 18 9 12 15 6"/></svg>
                {{ __('profile_show.back_dashboard') }}
            </a>
        </div>

    </div>
</div>

{{-- ══════════ MODAL PHOTO ══════════ --}}
<div id="av-m" class="av-m" onclick="this.classList.remove('open')">
    <div class="av-mi" onclick="event.stopPropagation()">
        <button class="av-mc" onclick="document.getElementById('av-m').classList.remove('open')">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="15" height="15"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <img id="av-mi-img"
             src="{{ $user->profile_photo ? asset('storage/'.$user->profile_photo) : asset('images/default-avatar.png') }}"
             alt="{{ $user->name }}">
    </div>
</div>

<script>
function tab(el, id) {
    document.querySelectorAll('.tabn').forEach(t => t.classList.remove('on'));
    el.classList.add('on');
    ['info','stats','client','prefs','admin'].forEach(k => {
        var t = document.getElementById('t-' + k);
        if (t) t.classList.toggle('on', k === id);
    });
}

function toggleEdit() {
    var e = document.getElementById('pf-edit'), r = document.getElementById('pf-read');
    var h = e.style.display === 'none';
    e.style.display = h ? 'block' : 'none';
    r.style.display = h ? 'none' : 'block';
}

function cp(txt, btn) {
    navigator.clipboard.writeText(txt).then(() => {
        var o = btn.textContent; btn.textContent = '✓ copié';
        setTimeout(() => { btn.textContent = o; }, 2000);
    });
}

function pwdStr(v) {
    var s = 0;
    if (v.length >= 8) s++;
    if (/[A-Z]/.test(v)) s++;
    if (/[0-9]/.test(v)) s++;
    if (/[^a-zA-Z0-9]/.test(v)) s++;
    [1,2,3,4].forEach(i => {
        var b = document.getElementById('b' + i); b.className = 'psb-b';
        if (i <= s) b.classList.add(s <= 1 ? 's1' : s <= 2 ? 's2' : 's3');
    });
    var h = document.getElementById('psh');
    if (h) h.textContent = v.length === 0 ? 'Minimum 8 caractères' : (['','Trop court','Faible','Moyen','Fort'][s] || '');
}

document.getElementById('av-lbl').addEventListener('click', () => {
    document.getElementById('av-input').click();
});

function toggleTheme() {
    var isDark = document.documentElement.classList.toggle('dark');
    localStorage.setItem('theme', isDark ? 'dark' : 'light');
    updateThemeIcon(isDark);
}

function updateThemeIcon(isDark) {
    var icon = document.getElementById('theme-icon');
    if (icon) icon.textContent = isDark ? '🌙' : '☀️';
}

(function() {
    updateThemeIcon(document.documentElement.classList.contains('dark'));
})();
</script>
@endsection