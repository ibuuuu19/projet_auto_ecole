@extends('layouts.app')

@section('title', __('client_dashboard.title'))

@section('content')

@php
use App\Http\Controllers\AlerteContratController;
$pendingAlertsCount = AlerteContratController::getPendingAlertsCount();
@endphp

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;0,9..144,500;0,9..144,600;0,9..144,700;0,9..144,800;1,9..144,400&family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

<style>
/* ═══════════════════════════════════════════════════════════════
   CLIENT DASHBOARD v2 — AE·FAGARU LUXURY AUTOMOTIVE
   Fraunces · Inter · JetBrains Mono
   Editorial Luxury × Automotive Configurator × Glassmorphism
═══════════════════════════════════════════════════════════════ */

:root {
  --void: #0a0a0f;
  --abyss: #12121a;
  --carbon: #1a1a24;
  --surface: #232330;
  --surface2: #2d2d3d;
  --veil: rgba(255,255,255,.04);
  --veil2: rgba(255,255,255,.08);
  --seam: rgba(255,255,255,.08);

  --carmine: #c0253b;
  --scarlet: #e63950;
  --ember: #f59e0b;
  --gold: #d4af37;
  --gold-l: #f4d03f;
  --gold-d: #b8941f;
  --gold-glow: rgba(212,175,55,.2);
  --gold-dim: rgba(212,175,55,.08);

  --ivory: #f5f5f7;
  --smoke: rgba(245,245,247,.7);
  --ash: rgba(245,245,247,.4);
  --cinder: rgba(245,245,247,.15);

  --green: #10b981;
  --green-dim: rgba(16,185,129,.12);
  --blue: #3b82f6;
  --blue-dim: rgba(59,130,246,.12);

  --f-display: 'Fraunces', Georgia, serif;
  --f-body: 'Inter', -apple-system, sans-serif;
  --f-mono: 'JetBrains Mono', monospace;

  --ease-out: cubic-bezier(.16,1,.3,1);
  --ease-spring: cubic-bezier(.34,1.56,.64,1);
  --ease-smooth: cubic-bezier(.4,0,.2,1);
  --ease-cin: cubic-bezier(.77,0,.175,1);

  --r-sm: 8px;
  --r-md: 12px;
  --r-lg: 16px;
  --r-xl: 24px;

  --shadow-sm: 0 2px 8px rgba(0,0,0,.3);
  --shadow-md: 0 8px 24px rgba(0,0,0,.4);
  --shadow-lg: 0 16px 48px rgba(0,0,0,.5);
  --shadow-xl: 0 24px 64px rgba(0,0,0,.6);
  --shadow-gold: 0 12px 40px rgba(212,175,55,.25);
}

html:not(.dark) {
  --void: #fafaf9;
  --abyss: #ffffff;
  --carbon: #f5f5f7;
  --surface: rgba(255,255,255,.95);
  --surface2: rgba(255,255,255,.98);
  --veil: rgba(0,0,0,.04);
  --veil2: rgba(0,0,0,.07);
  --seam: rgba(0,0,0,.08);
  --ivory: #0a0a0f;
  --smoke: rgba(10,10,15,.7);
  --ash: rgba(10,10,15,.4);
  --cinder: rgba(10,10,15,.15);
  --gold: #b8941f;
  --gold-l: #d4af37;
  --gold-d: #8b6f0f;
  --shadow-sm: 0 2px 8px rgba(0,0,0,.06);
  --shadow-md: 0 8px 24px rgba(0,0,0,.08);
  --shadow-lg: 0 16px 48px rgba(0,0,0,.12);
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

.cd {
  font-family: var(--f-body);
  color: var(--ivory);
  background: var(--void);
  min-height: 100vh;
  position: relative;
  overflow-x: hidden;
  transition: background .4s var(--ease-smooth);
  -webkit-font-smoothing: antialiased;
}

/* ═══════════════════════════════════
   AMBIENT BACKGROUND
═══════════════════════════════════ */
.cd-aurora { position: fixed; inset: 0; z-index: 0; pointer-events: none; overflow: hidden; }
.cd-orb { position: absolute; border-radius: 50%; filter: blur(120px); opacity: .3; }
.cd-orb-1 {
  width: 800px; height: 800px; top: -300px; right: -200px;
  background: radial-gradient(circle, rgba(212,175,55,.12) 0%, transparent 70%);
  animation: auroraDrift 30s ease-in-out infinite;
}
.cd-orb-2 {
  width: 600px; height: 600px; bottom: -200px; left: -150px;
  background: radial-gradient(circle, rgba(192,37,59,.08) 0%, transparent 70%);
  animation: auroraDrift 24s ease-in-out infinite alternate-reverse;
  animation-delay: -8s;
}
.cd-orb-3 {
  width: 500px; height: 500px; top: 40%; left: 50%;
  background: radial-gradient(circle, rgba(59,130,246,.06) 0%, transparent 70%);
  animation: auroraDrift 28s ease-in-out infinite;
  animation-delay: -12s;
}
@keyframes auroraDrift {
  0%, 100% { transform: translate(0, 0) scale(1); }
  33% { transform: translate(40px, -40px) scale(1.1); }
  66% { transform: translate(-30px, 30px) scale(.92); }
}

.cd-grid {
  position: fixed; inset: 0; z-index: 0; pointer-events: none;
  background-image: radial-gradient(circle, rgba(212,175,55,.04) 1px, transparent 1px);
  background-size: 40px 40px;
  mask-image: radial-gradient(ellipse 70% 60% at 50% 30%, #000 20%, transparent 100%);
}
html:not(.dark) .cd-grid { background-image: radial-gradient(circle, rgba(0,0,0,.04) 1px, transparent 1px); }
html:not(.dark) .cd-orb { opacity: .2; }

.cd-noise {
  position: fixed; inset: 0; z-index: 0; pointer-events: none;
  opacity: .015;
  background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
}

/* ═══════════════════════════════════
   LAYOUT
═══════════════════════════════════ */
.cd-wrap {
  position: relative; z-index: 3;
  max-width: 1400px; margin: 0 auto;
  padding: clamp(2rem, 5vw, 4rem) clamp(1rem, 3vw, 3rem) 6rem;
}

/* ═══════════════════════════════════
   ANIMATIONS
═══════════════════════════════════ */
@keyframes riseIn {
  from { opacity: 0; transform: translateY(24px); filter: blur(4px); }
  to { opacity: 1; transform: translateY(0); filter: blur(0); }
}
@keyframes shimmer {
  0% { background-position: -200% center; }
  100% { background-position: 200% center; }
}
@keyframes pulseDot {
  0%, 100% { transform: scale(1); opacity: 1; box-shadow: 0 0 0 0 currentColor; }
  50% { transform: scale(1.3); opacity: .7; box-shadow: 0 0 0 4px transparent; }
}
@keyframes spinRing { to { transform: rotate(360deg); } }
@keyframes floatY {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-8px); }
}
@keyframes progressRing {
  from { stroke-dashoffset: 283; }
}
@keyframes shineSweep {
  0% { transform: translateX(-100%) skewX(-20deg); }
  100% { transform: translateX(200%) skewX(-20deg); }
}
@keyframes borderGlow {
  0%, 100% { border-color: var(--border); }
  50% { border-color: var(--border-h); }
}

.rv {
  opacity: 0; transform: translateY(24px); filter: blur(4px);
  transition: opacity .7s var(--ease-out), transform .7s var(--ease-out), filter .6s;
}
.rv.on { opacity: 1; transform: none; filter: blur(0); }
.d1 { transition-delay: .06s; }
.d2 { transition-delay: .12s; }
.d3 { transition-delay: .18s; }
.d4 { transition-delay: .24s; }
.d5 { transition-delay: .30s; }

/* ═══════════════════════════════════
   HERO HEADER
═══════════════════════════════════ */
.cd-hero {
  padding: 4rem 0 3.5rem;
  border-bottom: 1px solid var(--seam);
  display: grid;
  grid-template-columns: 1fr auto;
  gap: 2.5rem; align-items: end;
  animation: riseIn .8s var(--ease-out) both;
}
@media (max-width: 820px) {
  .cd-hero { grid-template-columns: 1fr; padding: 2.5rem 0 2rem; }
}

.cd-tag {
  display: inline-flex; align-items: center; gap: .75rem;
  font-family: var(--f-mono); font-size: .72rem; font-weight: 600;
  letter-spacing: .2em; text-transform: uppercase;
  color: var(--gold); margin-bottom: 1.25rem;
  padding: .5rem 1rem;
  background: var(--gold-dim);
  border: 1px solid var(--border-h);
  border-radius: 999px;
}
.cd-tag-pip {
  width: 7px; height: 7px; border-radius: 50%;
  background: var(--gold);
  box-shadow: 0 0 8px var(--gold);
  animation: pulseDot 2s ease-in-out infinite;
}

.cd-title {
  font-family: var(--f-display);
  font-size: clamp(3rem, 7vw, 5.5rem);
  font-weight: 700; line-height: .95;
  letter-spacing: -.03em; color: var(--ivory);
  margin-bottom: 1rem;
}
.cd-title-accent {
  font-style: italic; font-weight: 400;
  background: linear-gradient(90deg, var(--gold-d) 0%, var(--gold) 30%, var(--gold-l) 50%, var(--gold) 70%, var(--gold-d) 100%);
  background-size: 200% auto;
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  animation: shimmer 4s linear infinite;
  display: block; padding-left: 1.5rem;
  position: relative;
}
.cd-title-accent::before {
  content: '';
  position: absolute; left: 0; top: 50%;
  width: 2px; height: 70%;
  transform: translateY(-50%);
  background: linear-gradient(180deg, transparent, var(--gold), transparent);
}

.cd-sub {
  font-family: var(--f-mono); font-size: .72rem; font-weight: 500;
  letter-spacing: .14em; text-transform: uppercase;
  color: var(--ash); margin-bottom: 2.25rem;
  display: flex; align-items: center; gap: .875rem;
}
.cd-sub-sep { width: 18px; height: 1px; background: var(--cinder); }

.cd-hero-btns { display: flex; gap: .75rem; flex-wrap: wrap; }

.cd-btn {
  display: inline-flex; align-items: center; gap: .6rem;
  padding: .9rem 1.8rem; border-radius: var(--r-md);
  font-family: var(--f-body); font-size: .9rem; font-weight: 700;
  letter-spacing: .02em; text-decoration: none;
  border: none; cursor: pointer;
  transition: all .35s var(--ease-spring);
  white-space: nowrap; position: relative; overflow: hidden;
}
.cd-btn svg { width: 15px; height: 15px; flex-shrink: 0; }

.cd-btn-primary {
  background: linear-gradient(135deg, var(--gold), var(--gold-d));
  color: var(--void);
  box-shadow: var(--shadow-sm);
}
.cd-btn-primary::before {
  content: ''; position: absolute; top: 0; left: 0;
  width: 100px; height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,.4), transparent);
  transform: translateX(-100%) skewX(-20deg);
}
.cd-btn-primary:hover::before { animation: shineSweep .8s ease-out; }
.cd-btn-primary:hover {
  transform: translateY(-3px);
  box-shadow: var(--shadow-gold);
}

.cd-btn-ghost {
  background: var(--veil);
  border: 1px solid var(--border);
  color: var(--smoke);
}
.cd-btn-ghost:hover {
  background: var(--veil2);
  border-color: var(--border-h);
  color: var(--ivory);
  transform: translateY(-2px);
}

/* Profile Card */
.cd-profile-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--r-xl);
  padding: 1.5rem 1.75rem;
  display: flex; align-items: center; gap: 1.25rem;
  min-width: 280px; flex-shrink: 0;
  transition: all .35s var(--ease-spring);
  position: relative; overflow: hidden;
}
.cd-profile-card::before {
  content: ''; position: absolute;
  top: 0; left: 0; right: 0; height: 1px;
  background: linear-gradient(90deg, transparent, var(--gold-glow), transparent);
}
.cd-profile-card:hover {
  border-color: var(--border-h);
  transform: translateY(-4px);
  box-shadow: var(--shadow-lg);
}

.cd-av {
  position: relative; flex-shrink: 0;
  width: 60px; height: 60px;
}
.cd-av-ring {
  position: absolute; inset: -3px; border-radius: 15px;
  background: conic-gradient(from 0deg, var(--gold), var(--carmine), var(--gold-l), var(--gold));
  animation: spinRing 8s linear infinite; z-index: 0;
}
.cd-av-bg {
  position: absolute; inset: -1px; border-radius: 14px;
  background: var(--carbon); z-index: 1;
}
.cd-av-inner {
  position: relative; z-index: 2;
  width: 60px; height: 60px; border-radius: 13px;
  background: linear-gradient(135deg, var(--surface2), var(--carbon));
  border: 1px solid var(--border);
  display: flex; align-items: center; justify-content: center;
  font-family: var(--f-display); font-size: 1.6rem;
  font-weight: 700; color: var(--gold);
}

.cd-profile-name {
  font-family: var(--f-display); font-size: 1.1rem; font-weight: 600;
  color: var(--ivory); letter-spacing: -.01em;
}
.cd-profile-role {
  font-family: var(--f-mono); font-size: .62rem; font-weight: 600;
  letter-spacing: .18em; text-transform: uppercase;
  color: var(--gold); margin-top: .3rem;
}

/* ═══════════════════════════════════
   ALERT BANNER
═══════════════════════════════════ */
.cd-alert {
  margin-top: 1.5rem;
  background: linear-gradient(135deg, rgba(192,37,59,.08), rgba(192,37,59,.02));
  border: 1px solid rgba(192,37,59,.25);
  border-radius: var(--r-lg);
  padding: 1.25rem 1.5rem;
  display: flex; align-items: center; gap: 1.25rem;
  animation: riseIn .6s .08s var(--ease-out) both;
  position: relative; overflow: hidden;
}
.cd-alert::before {
  content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 3px;
  background: linear-gradient(180deg, var(--carmine), var(--scarlet));
}
.cd-alert-ico {
  width: 44px; height: 44px; border-radius: var(--r-md); flex-shrink: 0;
  background: rgba(192,37,59,.1);
  border: 1px solid rgba(192,37,59,.25);
  display: flex; align-items: center; justify-content: center;
  color: var(--scarlet);
}
.cd-alert-ico svg { width: 19px; height: 19px; }
.cd-alert-title {
  font-family: var(--f-display); font-size: 1rem; font-weight: 600;
  color: var(--scarlet); letter-spacing: -.01em;
}
.cd-alert-sub {
  font-family: var(--f-mono); font-size: .68rem; font-weight: 500;
  letter-spacing: .08em; color: var(--ash); margin-top: .25rem;
}

/* ═══════════════════════════════════
   SECTION RULE
═══════════════════════════════════ */
.cd-rule {
  display: flex; align-items: center; gap: 1.25rem;
  margin: 3.5rem 0 2rem;
  font-family: var(--f-mono); font-size: .72rem; font-weight: 600;
  letter-spacing: .2em; text-transform: uppercase; color: var(--ash);
}
.cd-rule-num {
  font-size: .72rem; color: var(--gold); opacity: .8;
}
.cd-rule::before {
  content: ''; flex: 0 0 20px; height: 2px;
  background: linear-gradient(90deg, var(--gold), transparent);
}
.cd-rule::after { content: ''; flex: 1; height: 1px; background: var(--seam); }

/* ═══════════════════════════════════
   KPI CARDS
═══════════════════════════════════ */
.cd-kpi-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 1.25rem;
}
@media (max-width: 1024px) { .cd-kpi-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 480px) { .cd-kpi-grid { grid-template-columns: 1fr; gap: .75rem; } }

.cd-kpi {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--r-xl);
  padding: 2rem 1.75rem 1.75rem;
  text-decoration: none; display: block;
  position: relative; overflow: hidden;
  transition: all .5s var(--ease-out);
  animation: riseIn .65s var(--ease-out) both;
}
.cd-kpi:nth-child(1) { animation-delay: .06s; }
.cd-kpi:nth-child(2) { animation-delay: .12s; }
.cd-kpi:nth-child(3) { animation-delay: .18s; }
.cd-kpi:nth-child(4) { animation-delay: .24s; }

.cd-kpi::before {
  content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
  background: var(--accent, var(--gold));
  transform: scaleX(0); transform-origin: left;
  transition: transform .5s var(--ease-out);
}
.cd-kpi-re { --accent: var(--scarlet); }
.cd-kpi-go { --accent: var(--gold); }
.cd-kpi-em { --accent: var(--ember); }
.cd-kpi-iv { --accent: var(--blue); }

.cd-kpi:hover {
  transform: translateY(-8px);
  border-color: var(--border-h);
  box-shadow: var(--shadow-lg), 0 0 60px var(--gold-glow);
}
.cd-kpi:hover::before { transform: scaleX(1); }

.cd-kpi-num {
  font-family: var(--f-display); font-weight: 700;
  font-size: 3.5rem; line-height: 1; letter-spacing: -.03em;
  margin-bottom: .5rem;
  color: var(--accent, var(--gold));
  transition: transform .4s var(--ease-spring);
}
.cd-kpi:hover .cd-kpi-num { transform: scale(1.08); }

.cd-kpi-name {
  font-family: var(--f-display); font-size: 1.15rem; font-weight: 600;
  color: var(--ivory); margin-bottom: .3rem;
  letter-spacing: -.01em;
  transition: color .2s;
}
.cd-kpi:hover .cd-kpi-name { color: var(--accent, var(--gold)); }

.cd-kpi-sub {
  font-family: var(--f-mono); font-size: .62rem; font-weight: 500;
  letter-spacing: .12em; text-transform: uppercase; color: var(--ash);
}

.cd-kpi-badge {
  position: absolute; top: .875rem; right: 1rem;
  min-width: 26px; height: 26px; border-radius: 999px;
  background: var(--carmine); color: #fff;
  font-family: var(--f-mono); font-size: .65rem; font-weight: 700;
  display: flex; align-items: center; justify-content: center;
  padding: 0 .5rem;
  box-shadow: 0 0 16px rgba(192,37,59,.5);
  animation: pulseDot 2s ease-in-out infinite;
}

.cd-kpi-arrow {
  position: absolute; bottom: 1.125rem; right: 1.125rem;
  color: var(--cinder); transition: all .35s var(--ease-spring);
}
.cd-kpi:hover .cd-kpi-arrow {
  color: var(--accent, var(--gold));
  transform: translate(3px, -3px);
}

/* Progress ring */
.cd-kpi-ring {
  position: absolute; top: 1rem; right: 1rem;
  width: 50px; height: 50px;
}
.cd-kpi-ring circle {
  fill: none; stroke-width: 4;
  stroke-linecap: round;
  transform: rotate(-90deg);
  transform-origin: center;
}
.cd-kpi-ring .ring-bg { stroke: var(--border); }
.cd-kpi-ring .ring-fill {
  stroke: var(--accent, var(--gold));
  stroke-dasharray: 283;
  stroke-dashoffset: 283;
  animation: progressRing 1.4s var(--ease-out) forwards;
}

/* ═══════════════════════════════════
   SECTION HEADER
═══════════════════════════════════ */
.cd-section-hd {
  display: flex; align-items: flex-end;
  justify-content: space-between; gap: 1.25rem;
  margin-bottom: 1.875rem;
}
.cd-section-title {
  font-family: var(--f-display);
  font-size: clamp(1.6rem, 3vw, 2.4rem);
  font-weight: 700; color: var(--ivory); letter-spacing: -.025em;
  line-height: 1;
}
.cd-section-title em {
  font-style: italic; font-weight: 400; color: var(--gold);
}
.cd-section-count {
  font-family: var(--f-mono); font-size: .65rem; font-weight: 600;
  letter-spacing: .16em; text-transform: uppercase;
  color: var(--gold); background: var(--gold-dim);
  border: 1px solid var(--border-h); padding: .35rem .85rem;
  border-radius: 999px; display: inline-block; margin-top: .5rem;
}
.cd-section-more {
  font-family: var(--f-mono); font-size: .68rem; font-weight: 600;
  letter-spacing: .14em; text-transform: uppercase;
  color: var(--ash); text-decoration: none;
  border: 1px solid var(--border); border-radius: var(--r-md);
  padding: .65rem 1.2rem;
  display: flex; align-items: center; gap: .5rem;
  transition: all .25s var(--ease-smooth); white-space: nowrap;
  background: var(--veil);
}
.cd-section-more:hover {
  color: var(--ivory); border-color: var(--border-h);
  background: var(--gold-dim);
  transform: translateY(-2px);
}

/* ═══════════════════════════════════
   IA RECOMMENDATIONS
═══════════════════════════════════ */
.cd-reco-panel {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--r-xl);
  padding: 1.75rem;
  position: relative; overflow: hidden;
  transition: border-color .3s;
}
.cd-reco-panel::before {
  content: ''; position: absolute;
  inset: 0 0 auto 0; height: 1px;
  background: linear-gradient(90deg, transparent, var(--gold-glow), transparent);
}
.cd-reco-panel:hover { border-color: var(--border-h); }

.cd-reco-top {
  display: flex; align-items: flex-start;
  justify-content: space-between; gap: 1.5rem;
  margin-bottom: 1.5rem;
}
@media (max-width: 860px) { .cd-reco-top { flex-direction: column; } }

.cd-reco-kicker {
  display: inline-flex; align-items: center; gap: .65rem;
  margin-bottom: .8rem;
  font-family: var(--f-mono); font-size: .62rem; font-weight: 600;
  letter-spacing: .2em; text-transform: uppercase;
  color: var(--gold);
}
.cd-reco-kicker::before {
  content: ''; width: 20px; height: 2px;
  background: var(--gold); opacity: .6;
}

.cd-reco-title {
  font-family: var(--f-display);
  font-size: clamp(1.55rem, 2.6vw, 2.2rem);
  font-weight: 700; letter-spacing: -.03em;
  color: var(--ivory); margin-bottom: .5rem;
}
.cd-reco-sub {
  max-width: 700px; color: var(--smoke);
  font-size: .95rem; line-height: 1.65;
}

.cd-reco-pills {
  display: flex; flex-wrap: wrap; gap: .5rem;
  margin-top: 1rem;
}
.cd-reco-pill {
  display: inline-flex; align-items: center; gap: .45rem;
  padding: .45rem .85rem; border-radius: 999px;
  border: 1px solid var(--border);
  background: var(--veil); color: var(--ash);
  font-family: var(--f-mono); font-size: .62rem; font-weight: 500;
  letter-spacing: .08em; text-transform: uppercase;
}

.cd-reco-meta {
  min-width: 240px; display: grid; gap: .85rem;
}
.cd-reco-meta-card {
  padding: 1.1rem 1.2rem;
  border-radius: var(--r-lg);
  border: 1px solid var(--border);
  background: var(--veil);
  transition: all .25s;
}
.cd-reco-meta-card:hover {
  border-color: var(--border-h);
  background: var(--gold-dim);
}
.cd-reco-meta-label {
  margin-bottom: .35rem;
  font-family: var(--f-mono); font-size: .58rem; font-weight: 600;
  letter-spacing: .16em; text-transform: uppercase;
  color: var(--ash);
}
.cd-reco-meta-value {
  font-family: var(--f-display); font-size: 1.6rem; font-weight: 700;
  color: var(--gold); letter-spacing: -.02em;
}

.cd-reco-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 1.25rem;
}
@media (max-width: 1080px) { .cd-reco-grid { grid-template-columns: 1fr 1fr; } }
@media (max-width: 768px) { .cd-reco-grid { grid-template-columns: 1fr; } }

.cd-reco-card {
  display: flex; flex-direction: column;
  border-radius: var(--r-xl);
  border: 1px solid var(--border);
  background: var(--surface);
  overflow: hidden;
  transition: all .4s var(--ease-out);
  animation: riseIn .65s var(--ease-out) both;
}
.cd-reco-card:hover {
  transform: translateY(-8px);
  border-color: var(--border-h);
  box-shadow: var(--shadow-lg), 0 0 60px var(--gold-glow);
}

.cd-reco-media {
  position: relative; height: 200px; overflow: hidden;
  background: linear-gradient(135deg, var(--gold-dim), rgba(192,37,59,.08));
}
.cd-reco-media img {
  width: 100%; height: 100%; object-fit: cover; display: block;
  transition: transform .6s var(--ease-out);
}
.cd-reco-card:hover .cd-reco-media img {
  transform: scale(1.08) translateY(-4px);
}
.cd-reco-media::after {
  content: ''; position: absolute; inset: 0;
  background: linear-gradient(180deg, transparent 50%, rgba(0,0,0,.7) 100%);
}
html:not(.dark) .cd-reco-media::after {
  background: linear-gradient(180deg, transparent 50%, rgba(255,255,255,.8) 100%);
}

.cd-reco-media-fallback {
  position: absolute; inset: 0;
  display: flex; align-items: center; justify-content: center;
  font-family: var(--f-display); font-size: 2.5rem; font-weight: 700;
  color: var(--gold); letter-spacing: -.04em;
}

.cd-reco-score {
  position: absolute; top: 14px; right: 14px; z-index: 2;
  display: inline-flex; align-items: center; gap: .45rem;
  padding: .55rem .85rem; border-radius: 999px;
  border: 1px solid rgba(255,255,255,.2);
  background: rgba(0,0,0,.7); backdrop-filter: blur(12px);
  font-family: var(--f-mono); font-size: .62rem; font-weight: 600;
  letter-spacing: .12em; text-transform: uppercase;
  color: #fff;
}
html:not(.dark) .cd-reco-score {
  background: rgba(255,255,255,.95); color: var(--void);
  border-color: rgba(0,0,0,.1);
}
.cd-reco-score strong {
  font-size: .9rem; font-weight: 700;
  color: var(--gold); letter-spacing: 0;
}

.cd-reco-body {
  padding: 1.25rem; display: flex;
  flex-direction: column; gap: 1rem;
}

.cd-reco-name {
  font-family: var(--f-display); font-size: 1.35rem; font-weight: 700;
  letter-spacing: -.02em; color: var(--ivory);
}
.cd-reco-name span { font-weight: 400; color: var(--ash); }

.cd-reco-specs {
  display: flex; flex-wrap: wrap; gap: .45rem;
}
.cd-reco-spec {
  display: inline-flex; align-items: center; gap: .35rem;
  padding: .4rem .7rem; border-radius: 999px;
  border: 1px solid var(--border);
  background: var(--veil); color: var(--ash);
  font-family: var(--f-mono); font-size: .62rem; font-weight: 500;
  letter-spacing: .08em; text-transform: uppercase;
}

.cd-reco-reasons { display: grid; gap: .55rem; }
.cd-reco-reason {
  display: flex; gap: .65rem; align-items: flex-start;
  color: var(--smoke); font-size: .88rem; line-height: 1.55;
}
.cd-reco-reason::before {
  content: '•'; color: var(--gold); flex-shrink: 0;
  font-weight: 700;
}

.cd-reco-actions {
  display: flex; gap: .75rem; flex-wrap: wrap;
  margin-top: .25rem;
}
.cd-reco-btn {
  display: inline-flex; align-items: center; gap: .45rem;
  padding: .75rem 1.1rem; border-radius: var(--r-md);
  text-decoration: none;
  border: 1px solid var(--border);
  background: var(--veil); color: var(--ivory);
  font-size: .85rem; font-weight: 600;
  transition: all .25s var(--ease-spring);
}
.cd-reco-btn:hover {
  transform: translateY(-2px);
  border-color: var(--border-h);
  box-shadow: var(--shadow-sm);
}
.cd-reco-btn--primary {
  background: linear-gradient(135deg, var(--gold), var(--gold-d));
  border-color: var(--gold); color: var(--void);
  box-shadow: var(--shadow-sm);
}
.cd-reco-btn--primary:hover { box-shadow: var(--shadow-gold); }

.cd-reco-empty {
  padding: 1.5rem; border-radius: var(--r-lg);
  border: 1px dashed var(--border);
  background: var(--veil); color: var(--smoke);
  text-align: center;
}

/* ═══════════════════════════════════
   CONTRAT CARDS
═══════════════════════════════════ */
.cd-contrats {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(420px, 1fr));
  gap: 1.5rem;
}
@media (max-width: 640px) { .cd-contrats { grid-template-columns: 1fr; } }

.cd-contrat {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--r-xl);
  overflow: hidden; text-decoration: none; display: block;
  position: relative;
  transition: all .5s var(--ease-out);
  animation: riseIn .65s var(--ease-out) both;
}
.cd-contrat:nth-child(1) { animation-delay: .1s; }
.cd-contrat:nth-child(2) { animation-delay: .18s; }
.cd-contrat:nth-child(3) { animation-delay: .26s; }
.cd-contrat:nth-child(4) { animation-delay: .34s; }

.cd-contrat:hover {
  transform: translateY(-10px);
  border-color: var(--border-h);
  box-shadow: var(--shadow-xl), 0 0 80px var(--gold-glow);
}

.cd-contrat-stripe {
  height: 3px;
  background: linear-gradient(90deg, var(--gold), var(--gold-l), transparent);
  transition: all .3s;
}
.cd-contrat.urgent .cd-contrat-stripe {
  background: linear-gradient(90deg, var(--carmine), var(--scarlet), transparent);
  animation: borderGlow 1.6s ease-in-out infinite;
}

.cd-contrat-body { padding: 1.75rem; }

.cd-contrat-hd {
  display: flex; justify-content: space-between;
  align-items: flex-start; gap: 1rem; margin-bottom: 1.5rem;
}

.cd-contrat-img {
  width: 80px; height: 60px; border-radius: var(--r-md);
  overflow: hidden; border: 1px solid var(--border);
  flex-shrink: 0; transition: all .35s var(--ease-spring);
}
.cd-contrat-img img {
  width: 100%; height: 100%; object-fit: cover;
  transition: transform .5s var(--ease-out);
}
.cd-contrat:hover .cd-contrat-img {
  border-color: var(--gold);
  box-shadow: var(--shadow-md);
}
.cd-contrat:hover .cd-contrat-img img { transform: scale(1.08); }

.cd-contrat-info { flex: 1; min-width: 0; }
.cd-contrat-car {
  font-family: var(--f-display); font-size: 1.4rem; font-weight: 700;
  color: var(--ivory); line-height: 1.1; letter-spacing: -.02em;
  transition: color .25s;
}
.cd-contrat:hover .cd-contrat-car { color: var(--gold); }
.cd-contrat-car span { font-weight: 400; color: var(--ash); }

.cd-contrat-plate {
  font-family: var(--f-mono); font-size: .65rem; font-weight: 500;
  letter-spacing: .16em; text-transform: uppercase; color: var(--ash);
  display: flex; align-items: center; gap: .45rem; margin-top: .4rem;
}
.cd-contrat-plate svg { width: 11px; height: 11px; }

.cd-days { flex-shrink: 0; text-align: right; }
.cd-days-num {
  font-family: var(--f-display); font-size: 2.8rem; font-weight: 700;
  line-height: 1; letter-spacing: -.03em;
}
.cd-contrat:not(.urgent) .cd-days-num { color: var(--gold); }
.cd-contrat.urgent .cd-days-num { color: var(--scarlet); }
.cd-days-lbl {
  font-family: var(--f-mono); font-size: .58rem; font-weight: 600;
  letter-spacing: .14em; text-transform: uppercase; color: var(--ash);
  margin-top: .2rem;
}
.cd-contrat.urgent .cd-days-lbl { color: var(--scarlet); opacity: .8; }

.cd-dates {
  display: grid; grid-template-columns: 1fr auto 1fr;
  align-items: center; gap: .75rem;
  padding: 1.1rem; border-radius: var(--r-lg);
  background: var(--veil); border: 1px solid var(--border);
  margin-bottom: 1.5rem;
  transition: all .25s;
}
.cd-contrat:hover .cd-dates {
  border-color: var(--border-h);
  background: var(--gold-dim);
}
.cd-date-lbl {
  font-family: var(--f-mono); font-size: .58rem; font-weight: 600;
  letter-spacing: .18em; text-transform: uppercase; color: var(--ash);
  display: block; margin-bottom: .3rem;
}
.cd-date-val {
  font-family: var(--f-mono); font-size: .88rem; font-weight: 600;
  color: var(--smoke);
}
.cd-dates-arrow {
  color: var(--gold); font-size: .75rem;
  font-family: var(--f-mono); font-weight: 700;
}

.cd-contrat-actions { display: flex; gap: .75rem; }
.cd-cbtn {
  flex: 1; display: flex; align-items: center; justify-content: center;
  gap: .5rem; padding: .85rem;
  border-radius: var(--r-md); border: none; cursor: pointer;
  font-family: var(--f-body); font-size: .88rem; font-weight: 700;
  letter-spacing: .02em; text-decoration: none;
  transition: all .35s var(--ease-spring);
  position: relative; overflow: hidden;
}
.cd-cbtn svg { width: 14px; height: 14px; }

.cd-cbtn-p {
  background: linear-gradient(135deg, var(--gold), var(--gold-d));
  color: var(--void);
  box-shadow: var(--shadow-sm);
}
.cd-cbtn-p::before {
  content: ''; position: absolute; top: 0; left: 0;
  width: 100px; height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,.3), transparent);
  transform: translateX(-100%) skewX(-20deg);
}
.cd-cbtn-p:hover::before { animation: shineSweep .7s ease-out; }
.cd-cbtn-p:hover {
  transform: translateY(-2px);
  box-shadow: var(--shadow-gold);
}

.cd-cbtn-g {
  background: var(--veil); border: 1px solid var(--border);
  color: var(--smoke);
}
.cd-cbtn-g:hover {
  background: var(--veil2); border-color: var(--border-h);
  color: var(--ivory); transform: translateY(-2px);
}

/* ═══════════════════════════════════
   EMPTY STATE
═══════════════════════════════════ */
.cd-empty {
  background: var(--surface); border: 1px solid var(--border);
  border-radius: var(--r-xl); padding: 5rem 2rem;
  text-align: center;
  animation: riseIn .65s .1s var(--ease-out) both;
  position: relative; overflow: hidden;
}
.cd-empty::before {
  content: ''; position: absolute; inset: 0;
  background: radial-gradient(ellipse at 50% 0%, var(--gold-dim) 0%, transparent 60%);
}
.cd-empty-ico {
  font-size: 3.5rem; margin-bottom: 1.5rem; display: block;
  animation: floatY 3s ease-in-out infinite;
}
.cd-empty-title {
  font-family: var(--f-display); font-size: 2rem; font-weight: 700;
  color: var(--ivory); margin-bottom: .625rem; letter-spacing: -.02em;
}
.cd-empty-sub {
  font-family: var(--f-body); font-size: .95rem;
  color: var(--smoke); max-width: 36ch; margin: 0 auto 2rem;
  line-height: 1.7;
}

/* ═══════════════════════════════════
   QUICK ACTIONS
═══════════════════════════════════ */
.cd-actions-grid {
  display: grid; grid-template-columns: repeat(4, 1fr);
  gap: 1.25rem;
}
@media (max-width: 900px) { .cd-actions-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 480px) { .cd-actions-grid { gap: .75rem; } }

.cd-action {
  background: var(--surface); border: 1px solid var(--border);
  border-radius: var(--r-xl); padding: 2rem 1.25rem;
  display: flex; flex-direction: column; align-items: center;
  text-align: center; gap: 1rem; text-decoration: none;
  position: relative; overflow: hidden;
  transition: all .45s var(--ease-out);
  animation: riseIn .65s var(--ease-out) both;
}
.cd-action:nth-child(1) { animation-delay: .1s; }
.cd-action:nth-child(2) { animation-delay: .16s; }
.cd-action:nth-child(3) { animation-delay: .22s; }
.cd-action:nth-child(4) { animation-delay: .28s; }

.cd-action::after {
  content: ''; position: absolute; inset: 0;
  background: linear-gradient(135deg, var(--gold-dim), transparent 60%);
  opacity: 0; transition: opacity .4s;
}
.cd-action:hover::after { opacity: 1; }

.cd-action:hover {
  transform: translateY(-8px);
  border-color: var(--border-h);
  box-shadow: var(--shadow-lg), 0 0 60px var(--gold-glow);
}

.cd-action-ico {
  width: 60px; height: 60px; border-radius: var(--r-lg);
  background: var(--gold-dim); border: 1px solid var(--border-h);
  display: flex; align-items: center; justify-content: center;
  color: var(--gold); position: relative; z-index: 1;
  transition: all .4s var(--ease-spring);
}
.cd-action:hover .cd-action-ico {
  background: var(--gold);
  color: var(--void);
  transform: scale(1.15) rotate(-6deg);
  box-shadow: var(--shadow-gold);
}
.cd-action-ico svg { width: 24px; height: 24px; }

.cd-action-name {
  font-family: var(--f-display); font-size: 1.05rem; font-weight: 600;
  color: var(--ivory); position: relative; z-index: 1;
  letter-spacing: -.01em; transition: color .2s;
}
.cd-action:hover .cd-action-name { color: var(--gold); }

.cd-action-hint {
  font-family: var(--f-mono); font-size: .62rem; font-weight: 500;
  letter-spacing: .12em; text-transform: uppercase;
  color: var(--ash); position: relative; z-index: 1;
}

@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after {
    animation-duration: .01ms !important;
    transition-duration: .01ms !important;
  }
}

:focus-visible {
  outline: 2px solid var(--gold);
  outline-offset: 2px;
}
</style>

<div class="cd">
  <div class="cd-aurora" aria-hidden="true">
    <div class="cd-orb cd-orb-1"></div>
    <div class="cd-orb cd-orb-2"></div>
    <div class="cd-orb cd-orb-3"></div>
  </div>
  <div class="cd-grid" aria-hidden="true"></div>
  <div class="cd-noise" aria-hidden="true"></div>

  <div class="cd-wrap">

    {{-- ═══ HERO ═══ --}}
    <header class="cd-hero rv">
      <div>
        <div class="cd-tag">
          <div class="cd-tag-pip"></div>
          Tableau de bord
          <span style="opacity:.4">·</span>
          {{ now()->isoFormat('D MMMM YYYY') }}
        </div>

        <h1 class="cd-title">
          Bienvenue,
          <span class="cd-title-accent">{{ explode(' ', $user->name)[0] }}</span>
        </h1>

        <div class="cd-sub">
          <span>AE·FAGARU</span>
          <span class="cd-sub-sep"></span>
          <span>Location Premium</span>
          <span class="cd-sub-sep"></span>
          <span>{{ $locationsActuelles->count() }} active{{ $locationsActuelles->count() > 1 ? 's' : '' }}</span>
        </div>

        <div class="cd-hero-btns">
          <a href="{{ route('voitures.index') }}" class="cd-btn cd-btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            Explorer la flotte
          </a>
          <a href="{{ route('profile.show') }}" class="cd-btn cd-btn-ghost">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
            Mon profil
          </a>
        </div>
      </div>

      <div class="cd-profile-card">
        <div class="cd-av">
          <div class="cd-av-ring"></div>
          <div class="cd-av-bg"></div>
          <div class="cd-av-inner">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
        </div>
        <div>
          <div class="cd-profile-name">{{ $user->name }}</div>
          <div class="cd-profile-role">
            @if($user->is_super_admin || $user->is_admin_principal) Super Admin
            @elseif($user->is_admin) Administrateur
            @else Client @endif
          </div>
        </div>
      </div>
    </header>

    {{-- ALERT --}}
    @if(!$client)
    <div class="cd-alert rv d1">
      <div class="cd-alert-ico">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
      </div>
      <div style="flex:1">
        <div class="cd-alert-title">Profil incomplet</div>
        <div class="cd-alert-sub">Complétez vos informations pour accéder à tous les services</div>
      </div>
      <a href="{{ route('profile.edit') }}" class="cd-btn cd-btn-primary" style="font-size:.8rem;padding:.65rem 1.25rem">
        Compléter →
      </a>
    </div>
    @endif

    {{-- ═══ KPI GRID ═══ --}}
    <div class="cd-rule rv d2">
      <span class="cd-rule-num">01</span>
      Indicateurs clés
    </div>

    @php
    $kpiDef = [
      ['cls'=>'cd-kpi-re','num'=>$locationsActuelles->count(),'name'=>'En cours','sub'=>'Locations actives','link'=>route('contrats.index')],
      ['cls'=>'cd-kpi-go','num'=>$totalFavoris,'name'=>'Favoris','sub'=>'Véhicules enregistrés','link'=>route('favoris.index',['favoris'=>'true'])],
      ['cls'=>'cd-kpi-em','num'=>$locationsTerminees->count(),'name'=>'Historique','sub'=>'Locations passées','link'=>route('contrats.index',['statut'=>'termine'])],
      ['cls'=>'cd-kpi-iv','num'=>$pendingAlertsCount,'name'=>'Alertes','sub'=>'Notifications','link'=>route('alertes.index'),'badge'=>true],
    ];
    @endphp

    <div class="cd-kpi-grid">
      @foreach($kpiDef as $k)
      <a href="{{ $k['link'] }}" class="cd-kpi {{ $k['cls'] }}">
        @if(!empty($k['badge']) && $k['num'] > 0)
          <div class="cd-kpi-badge">{{ $k['num'] > 99 ? '99+' : $k['num'] }}</div>
        @endif

        <div class="cd-kpi-num" data-counter="{{ $k['num'] }}">{{ $k['num'] }}</div>
        <div class="cd-kpi-name">{{ $k['name'] }}</div>
        <div class="cd-kpi-sub">{{ $k['sub'] }}</div>

        <div class="cd-kpi-arrow">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M7 17L17 7M17 7H7M17 7v10"/></svg>
        </div>
      </a>
      @endforeach
    </div>

    {{-- ═══ RECOMMANDATIONS IA ═══ --}}
    <div class="cd-rule rv d3">
      <span class="cd-rule-num">02</span>
      Recommandations IA
    </div>

    @php
      $recommendationItems = collect($vehicleRecommendations['items'] ?? []);
      $recommendationProfile = $vehicleRecommendations['profile'] ?? [];
      $recommendationTags = collect($recommendationProfile['insight_tags'] ?? [])->take(4);
      $recommendationSources = $recommendationProfile['source_counts'] ?? ['favorites' => 0, 'quotes' => 0, 'contracts' => 0];
    @endphp

    <section class="cd-reco-panel rv d3">
      <div class="cd-reco-top">
        <div>
          <div class="cd-reco-kicker">Moteur IA explicable</div>
          <div class="cd-reco-title">Véhicules recommandés pour vous</div>
          <div class="cd-reco-sub">Le système analyse vos favoris, vos devis, votre historique de contrats et votre profil pour proposer les véhicules les plus adaptés à votre usage.</div>
          @if($recommendationTags->isNotEmpty())
            <div class="cd-reco-pills">
              @foreach($recommendationTags as $tag)
                <span class="cd-reco-pill">{{ $tag }}</span>
              @endforeach
            </div>
          @endif
        </div>

        <div class="cd-reco-meta">
          <div class="cd-reco-meta-card">
            <div class="cd-reco-meta-label">Véhicules disponibles</div>
            <div class="cd-reco-meta-value">{{ $vehicleRecommendations['available_count'] ?? 0 }}</div>
          </div>
          <div class="cd-reco-meta-card">
            <div class="cd-reco-meta-label">Signaux analysés</div>
            <div class="cd-reco-sub" style="font-size:.78rem;line-height:1.7;max-width:none">
              Favoris: {{ $recommendationSources['favorites'] ?? 0 }}<br>
              Devis: {{ $recommendationSources['quotes'] ?? 0 }}<br>
              Contrats: {{ $recommendationSources['contracts'] ?? 0 }}
            </div>
          </div>
        </div>
      </div>

      @if($recommendationItems->isNotEmpty())
        <div class="cd-reco-grid">
          @foreach($recommendationItems as $recommendation)
            @php
              $voiture = $recommendation['voiture'];
              $imageUrl = !empty($voiture->image) ? asset('storage/' . $voiture->image) : null;
            @endphp
            <article class="cd-reco-card">
              <div class="cd-reco-media">
                @if($imageUrl)
                  <img src="{{ $imageUrl }}" alt="{{ $voiture->marque }} {{ $voiture->modele }}" loading="lazy">
                @else
                  <div class="cd-reco-media-fallback">{{ strtoupper(substr($voiture->marque, 0, 1)) }}{{ strtoupper(substr($voiture->modele, 0, 1)) }}</div>
                @endif
                <div class="cd-reco-score">Score <strong>{{ $recommendation['score'] }}</strong></div>
              </div>

              <div class="cd-reco-body">
                <div>
                  <div class="cd-reco-name">{{ $voiture->marque }} <span>{{ $voiture->modele }}</span></div>
                  <div class="cd-reco-specs">
                    <span class="cd-reco-spec">{{ ucfirst($voiture->transmission) }}</span>
                    <span class="cd-reco-spec">{{ ucfirst($voiture->carburant) }}</span>
                    <span class="cd-reco-spec">{{ $voiture->places }} places</span>
                    <span class="cd-reco-spec">{{ number_format($voiture->tarif_journalier, 0, ',', ' ') }} F/j</span>
                  </div>
                </div>

                <div class="cd-reco-reasons">
                  @foreach($recommendation['reasons'] as $reason)
                    <div class="cd-reco-reason">{{ $reason }}</div>
                  @endforeach
                </div>

                <div class="cd-reco-actions">
                  <a href="{{ route('voitures.show', $voiture->id) }}" class="cd-reco-btn cd-reco-btn--primary">Voir le véhicule</a>
                  <a href="{{ route('devis.create') }}" class="cd-reco-btn">Demander un devis</a>
                </div>
              </div>
            </article>
          @endforeach
        </div>
      @else
        <div class="cd-reco-empty">
          Aucune recommandation n'est disponible pour le moment. Dès qu'un véhicule compatible est libre, il apparaîtra ici.
        </div>
      @endif
    </section>

    {{-- ═══ RÉSERVATIONS ═══ --}}
    <div class="cd-rule rv d4">
      <span class="cd-rule-num">03</span>
      Réservations
    </div>

    <div class="cd-section-hd rv d4">
      <div>
        <div class="cd-section-title">
          En <em>cours</em>
        </div>
        <span class="cd-section-count">{{ $locationsActuelles->count() }} active{{ $locationsActuelles->count() > 1 ? 's' : '' }}</span>
      </div>
      <a href="{{ route('contrats.index') }}" class="cd-section-more">
        Voir tout
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 5l7 7-7 7"/></svg>
      </a>
    </div>

    @if($locationsActuelles->isNotEmpty())
    <div class="cd-contrats">
      @foreach($locationsActuelles as $contrat)
        @php
          $dateFin = \Carbon\Carbon::parse($contrat->date_fin)->endOfDay();
          $now = \Carbon\Carbon::now();
          $jours = $dateFin->gt($now) ? (int)ceil($dateFin->diffInHours($now)/24) : 0;
          $urgent = $jours <= 2 && $jours > 0;
          $imgPath = $contrat->voiture->image ?? null;
          $imgExists = $imgPath && file_exists(public_path('storage/'.$imgPath));
          $imgSrc = $imgExists ? asset('storage/'.$imgPath)
            : 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&q=80&w=200';
        @endphp

        <div class="cd-contrat {{ $urgent ? 'urgent' : '' }}">
          <div class="cd-contrat-stripe"></div>
          <div class="cd-contrat-body">

            <div class="cd-contrat-hd">
              <div class="cd-contrat-img">
                <img src="{{ $imgSrc }}" alt="{{ $contrat->voiture->marque ?? 'Véhicule' }}">
              </div>
              <div class="cd-contrat-info">
                <div class="cd-contrat-car">
                  {{ $contrat->voiture->marque ?? 'Véhicule' }}
                  <span>{{ $contrat->voiture->modele ?? '' }}</span>
                </div>
                <div class="cd-contrat-plate">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="7" width="18" height="10" rx="2"/><path d="M7 7V5a2 2 0 012-2h6a2 2 0 012 2v2"/></svg>
                  {{ $contrat->voiture->immatriculation ?? 'N/A' }}
                </div>
              </div>

              <div class="cd-days">
                @if($jours > 0)
                  <div class="cd-days-num">{{ $jours }}</div>
                  <div class="cd-days-lbl">{{ $urgent ? '⚠ URGENT' : 'JOURS REST.' }}</div>
                @else
                  <div style="font-family:var(--f-display);font-size:1.1rem;font-weight:600;color:var(--gold)">Terminé</div>
                @endif
              </div>
            </div>

            <div class="cd-dates">
              <div>
                <span class="cd-date-lbl">Début</span>
                <span class="cd-date-val">{{ \Carbon\Carbon::parse($contrat->date_debut)->format('d M Y') }}</span>
              </div>
              <div class="cd-dates-arrow">──→</div>
              <div>
                <span class="cd-date-lbl">Fin</span>
                <span class="cd-date-val">{{ \Carbon\Carbon::parse($contrat->date_fin)->format('d M Y') }}</span>
              </div>
            </div>

            <div class="cd-contrat-actions">
              <a href="{{ route('contrats.download', $contrat->id) }}" class="cd-cbtn cd-cbtn-p">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                Contrat PDF
              </a>
              <a href="{{ route('contrats.show', $contrat->id) }}" class="cd-cbtn cd-cbtn-g">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                Détails
              </a>
            </div>
          </div>
        </div>
      @endforeach
    </div>

    @else
    <div class="cd-empty">
      <span class="cd-empty-ico">🏎</span>
      <div class="cd-empty-title">Aucune réservation</div>
      <div class="cd-empty-sub">Explorez notre flotte et réservez votre prochain véhicule premium dès maintenant.</div>
      <a href="{{ route('devis.index') }}" class="cd-btn cd-btn-primary" style="margin:0 auto">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width:14px;height:14px"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Réserver maintenant
      </a>
    </div>
    @endif

    {{-- ═══ ACCÈS RAPIDES ═══ --}}
    <div class="cd-rule rv d5">
      <span class="cd-rule-num">04</span>
      Accès rapides
    </div>

    @php
    $acts = [
      ['ico'=>'search','name'=>'Explorer','hint'=>'Voir la flotte','r'=>route('voitures.index')],
      ['ico'=>'user',  'name'=>'Profil',  'hint'=>'Mes informations','r'=>route('profile.show')],
      ['ico'=>'file',  'name'=>'Devis',   'hint'=>'Nouvelle demande','r'=>route('devis.create')],
      ['ico'=>'chat',  'name'=>'Support', 'hint'=>'Nous contacter','r'=>route('contact.index')],
    ];
    @endphp

    <div class="cd-actions-grid">
      @foreach($acts as $a)
      <a href="{{ $a['r'] }}" class="cd-action">
        <div class="cd-action-ico">
          @switch($a['ico'])
            @case('search')
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
              @break
            @case('user')
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
              @break
            @case('file')
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
              @break
            @case('chat')
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
              @break
          @endswitch
        </div>
        <div class="cd-action-name">{{ $a['name'] }}</div>
        <div class="cd-action-hint">{{ $a['hint'] }}</div>
      </a>
      @endforeach
    </div>

  </div>
</div>

<script>
/* ── Scroll reveal ── */
document.querySelectorAll('.rv').forEach(el => {
  new IntersectionObserver(([e]) => {
    if (e.isIntersecting) el.classList.add('on');
  }, { threshold: .08 }).observe(el);
});

/* ── Animated counters (easeOut cubic) ── */
document.addEventListener('DOMContentLoaded', () => {
  const io = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      const el = entry.target;
      const target = +el.dataset.counter;
      if (!target) { io.unobserve(el); return; }
      const dur = 1100, start = performance.now();
      const ease = t => 1 - Math.pow(1-t, 3);
      const tick = now => {
        const p = Math.min((now-start)/dur, 1);
        el.textContent = Math.round(ease(p)*target);
        p < 1 ? requestAnimationFrame(tick) : (el.textContent = target, io.unobserve(el));
      };
      requestAnimationFrame(tick);
    });
  }, { threshold: .3 });

  document.querySelectorAll('[data-counter]').forEach(el => io.observe(el));
});
</script>

@endsection