@extends('layouts.app')

@section('title', __('super_dashboard.title'))

@section('content')

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<style>
:root {
    --teal:    #63fcf1; --teal-dim:rgba(99,252,241,.12);
    --gold:    #f5c842; --gold-dim:rgba(245,200,66,.1);
    --violet:  #9b8cff; --rose: #ff6b8a; --emerald: #4ade80;
    --ink: #0a0c12; --surf1: #111420; --surf2: #171b2a; --surf3: #1e2336;
    --border: rgba(255,255,255,.07); --border-hi: rgba(99,252,241,.25);
    --text1: #f0f2fa; --text2: #8892b0; --text3: #4a5470;
    --scan: rgba(0,0,0,.03); --hover-row: rgba(255,255,255,.025);
    --font-ui: 'DM Sans','Space Grotesk',sans-serif;
    --font-mono: 'DM Mono',monospace;
    --font-disp: 'Fraunces','Playfair Display',serif;
    --r: 14px; --r-lg: 20px;
}
html:not(.dark) {
    --teal: #0891b2; --teal-dim: rgba(8,145,178,.1);
    --gold: #b45309; --gold-dim: rgba(180,83,9,.08);
    --violet: #7c3aed; --rose: #e11d48; --emerald: #16a34a;
    --ink: #f0f4fa; --surf1: #ffffff; --surf2: #f8faff; --surf3: #eef2fb;
    --border: rgba(0,0,0,.08); --border-hi: rgba(8,145,178,.28);
    --text1: #0f172a; --text2: #475569; --text3: #94a3b8;
    --scan: rgba(0,0,0,.012); --hover-row: rgba(0,0,0,.025);
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}

.dash-root{min-height:100vh;background:var(--ink);font-family:var(--font-ui);color:var(--text1);padding:0 0 4rem;transition:background .35s,color .35s}
.dash-root::before{content:'';position:fixed;inset:0;z-index:0;pointer-events:none;background:repeating-linear-gradient(0deg,transparent,transparent 2px,var(--scan) 2px,var(--scan) 4px);transition:opacity .4s}
html:not(.dark) .dash-root::before{opacity:.4}

.blob{position:fixed;border-radius:50%;filter:blur(120px);pointer-events:none;z-index:0;opacity:.35;animation:blobDrift 18s ease-in-out infinite alternate;transition:opacity .5s}
html:not(.dark) .blob{opacity:.05}
.blob-a{width:600px;height:600px;top:-200px;right:-100px;background:radial-gradient(circle,rgba(99,252,241,.15),transparent 70%)}
.blob-b{width:500px;height:500px;bottom:-100px;left:-100px;background:radial-gradient(circle,rgba(155,140,255,.12),transparent 70%);animation-delay:6s}
.blob-c{width:400px;height:400px;top:40%;left:35%;background:radial-gradient(circle,rgba(245,200,66,.06),transparent 70%);animation-delay:12s}
@keyframes blobDrift{from{transform:translate(0,0) scale(1)}to{transform:translate(30px,20px) scale(1.08)}}

.dash-body{position:relative;z-index:5;max-width:1560px;margin:0 auto;padding:2.5rem 2.5rem 0}

.section-eyebrow{display:flex;align-items:center;gap:.875rem;margin-bottom:1.5rem}
.eyebrow-line{flex:1;height:1px;background:linear-gradient(90deg,var(--border-hi),transparent);transition:background .3s}
.eyebrow-label{font-family:var(--font-mono);font-size:.65rem;letter-spacing:.15em;text-transform:uppercase;color:var(--teal);transition:color .3s}

/* HERO */
.hero{display:flex;align-items:flex-end;justify-content:space-between;gap:2rem;flex-wrap:wrap;padding:0 0 2.5rem;border-bottom:1px solid var(--border);margin-bottom:2.5rem;transition:border-color .3s}
.hero-left{flex:1;min-width:0}
.hero-sup{font-family:var(--font-mono);font-size:.68rem;letter-spacing:.2em;text-transform:uppercase;color:var(--teal);margin-bottom:.5rem;display:flex;align-items:center;gap:.5rem;transition:color .3s}
.hero-sup::before{content:'';display:inline-block;width:20px;height:1px;background:var(--teal)}
.hero-h1{font-size:clamp(2.2rem,4vw,3.5rem);font-weight:700;line-height:1.1;color:var(--text1);letter-spacing:-.02em;transition:color .3s}
.hero-h1 em{font-family:var(--font-disp);font-style:italic;color:var(--teal);transition:color .3s}
.hero-sub{margin-top:.75rem;font-size:.9rem;color:var(--text2);font-weight:400;max-width:46ch;line-height:1.6;transition:color .3s}
.hero-realtime{display:flex;flex-direction:column;align-items:flex-end;gap:.75rem;flex-shrink:0}
.live-badge{display:flex;align-items:center;gap:.5rem;font-family:var(--font-mono);font-size:.7rem;letter-spacing:.1em;text-transform:uppercase;color:var(--emerald);padding:.35rem .85rem;border-radius:999px;background:color-mix(in srgb,var(--emerald) 10%,transparent);border:1px solid color-mix(in srgb,var(--emerald) 28%,transparent);transition:all .3s}
.live-dot{width:7px;height:7px;border-radius:50%;background:var(--emerald);animation:livePulse 2s ease-in-out infinite;transition:box-shadow .3s}
html.dark .live-dot{box-shadow:0 0 7px var(--emerald)}
@keyframes livePulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.5;transform:scale(.7)}}
.hero-clock{text-align:right}
.hero-clock-time{font-family:var(--font-mono);font-size:1.6rem;font-weight:500;color:var(--text1);letter-spacing:.06em;line-height:1;transition:color .3s}
.hero-clock-date{font-size:.7rem;color:var(--text3);font-family:var(--font-mono);letter-spacing:.06em;margin-top:.3rem;transition:color .3s}
.hero-strip{display:flex;gap:1.5rem;flex-wrap:wrap;align-items:center;margin-top:1.5rem}
.strip-stat{display:flex;flex-direction:column;align-items:flex-start}
.strip-val{font-size:1.75rem;font-weight:700;line-height:1;color:var(--text1);font-variant-numeric:tabular-nums;transition:color .3s}
.strip-lbl{font-family:var(--font-mono);font-size:.62rem;letter-spacing:.1em;text-transform:uppercase;color:var(--text3);margin-top:.2rem;transition:color .3s}
.strip-div{width:1px;height:36px;background:var(--border);transition:background .3s}

/* KPI GRID */
.kpi-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:1.25rem;margin-bottom:2rem}
@media(max-width:1100px){.kpi-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:600px){.kpi-grid{grid-template-columns:1fr}}
.kpi-card{background:var(--surf2);border:1px solid var(--border);border-radius:var(--r-lg);padding:1.5rem;position:relative;overflow:hidden;transition:border-color .3s,transform .3s,background .35s,box-shadow .35s;text-decoration:none;display:block;color:inherit;animation:cardIn .55s cubic-bezier(.22,1,.36,1) both}
html:not(.dark) .kpi-card{box-shadow:0 1px 4px rgba(0,0,0,.06),0 4px 16px rgba(0,0,0,.04)}
html:not(.dark) .kpi-card:hover{box-shadow:0 8px 32px rgba(0,0,0,.1)}
.kpi-card::after{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,transparent,var(--kpi-accent,var(--teal)),transparent);opacity:0;transition:opacity .3s}
.kpi-card:hover{transform:translateY(-4px);border-color:var(--border-hi)}
.kpi-card:hover::after{opacity:1}
.kpi-card:nth-child(1){--kpi-accent:var(--teal);animation-delay:.05s}
.kpi-card:nth-child(2){--kpi-accent:var(--emerald);animation-delay:.10s}
.kpi-card:nth-child(3){--kpi-accent:var(--gold);animation-delay:.15s}
.kpi-card:nth-child(4){--kpi-accent:var(--violet);animation-delay:.20s}
@keyframes cardIn{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
.kpi-head{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:1rem}
.kpi-tag{font-family:var(--font-mono);font-size:.6rem;letter-spacing:.12em;text-transform:uppercase;color:var(--kpi-accent,var(--teal));padding:.2rem .55rem;border-radius:999px;background:color-mix(in srgb,var(--kpi-accent,var(--teal)) 12%,transparent);border:1px solid color-mix(in srgb,var(--kpi-accent,var(--teal)) 25%,transparent)}
.kpi-icon{width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;background:color-mix(in srgb,var(--kpi-accent,var(--teal)) 14%,transparent);border:1px solid color-mix(in srgb,var(--kpi-accent,var(--teal)) 22%,transparent);color:var(--kpi-accent,var(--teal));flex-shrink:0}
.kpi-icon svg{width:20px;height:20px}
.kpi-val{font-size:2.6rem;font-weight:700;line-height:1;color:var(--text1);font-variant-numeric:tabular-nums;letter-spacing:-.03em;margin-bottom:.25rem;transition:color .3s}
.kpi-label{font-size:.78rem;color:var(--text2);font-weight:400;margin-bottom:1.25rem;transition:color .3s}
.kpi-spark{height:40px;width:100%;display:block;margin-bottom:1rem;opacity:.8}
.kpi-stats{display:flex;gap:.75rem;padding-top:.875rem;border-top:1px solid var(--border);transition:border-color .3s}
.kpi-stat{flex:1;text-align:center}
.kpi-stat-val{font-family:var(--font-mono);font-size:.85rem;font-weight:500;color:var(--text1);display:block;transition:color .3s}
.kpi-stat-lbl{font-size:.65rem;color:var(--text3);text-transform:uppercase;letter-spacing:.08em;margin-top:.15rem;display:block;transition:color .3s}

/* MID STRIP */
.mid-strip{display:grid;grid-template-columns:1fr 1fr 1fr;gap:1.25rem;margin-bottom:2rem}
@media(max-width:900px){.mid-strip{grid-template-columns:1fr}}
.metric-tile{background:var(--surf2);border:1px solid var(--border);border-radius:var(--r);padding:1.25rem 1.5rem;display:flex;align-items:center;gap:1.25rem;animation:cardIn .55s cubic-bezier(.22,1,.36,1) both;transition:background .35s,border-color .35s,box-shadow .35s}
html:not(.dark) .metric-tile{box-shadow:0 1px 4px rgba(0,0,0,.06)}
.metric-tile:nth-child(1){animation-delay:.25s}
.metric-tile:nth-child(2){animation-delay:.30s}
.metric-tile:nth-child(3){animation-delay:.35s}
.metric-ring-wrap{flex-shrink:0;position:relative;width:64px;height:64px}
.metric-ring-wrap svg{width:64px;height:64px;transform:rotate(-90deg)}
.ring-bg{fill:none;stroke:var(--border);stroke-width:5;transition:stroke .3s}
.ring-val{fill:none;stroke-width:5;stroke-linecap:round;transition:stroke-dashoffset .8s cubic-bezier(.22,1,.36,1),stroke .3s}
.ring-center{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-family:var(--font-mono);font-size:.7rem;font-weight:500;color:var(--text1);transition:color .3s}
.metric-title{font-size:.75rem;color:var(--text2);text-transform:uppercase;letter-spacing:.08em;margin-bottom:.25rem;transition:color .3s}
.metric-big{font-size:1.35rem;font-weight:700;color:var(--text1);font-variant-numeric:tabular-nums;transition:color .3s}
.metric-note{font-size:.7rem;color:var(--text3);margin-top:.25rem;font-family:var(--font-mono);transition:color .3s}

/* CHART — pleine largeur */
.chart-section{margin-bottom:2rem}
.chart-card{background:var(--surf2);border:1px solid var(--border);border-radius:var(--r-lg);padding:1.75rem;animation:cardIn .55s .3s cubic-bezier(.22,1,.36,1) both;transition:background .35s,border-color .35s,box-shadow .35s}
html:not(.dark) .chart-card{box-shadow:0 1px 4px rgba(0,0,0,.06)}
.chart-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem}
.chart-title{font-size:1.05rem;font-weight:700;color:var(--text1);transition:color .3s}
.chart-sub{font-size:.73rem;color:var(--text2);margin-top:.2rem;transition:color .3s}
.chart-legend{display:flex;gap:1rem}
.legend-item{display:flex;align-items:center;gap:.375rem;font-family:var(--font-mono);font-size:.65rem;color:var(--text2);letter-spacing:.05em;transition:color .3s}
.legend-dot{width:8px;height:8px;border-radius:50%;flex-shrink:0}
.chart-canvas-wrap{height:300px;position:relative}

/* BOTTOM — table pleine largeur + marques side */
.bottom-section{display:grid;grid-template-columns:1fr 340px;gap:1.25rem;margin-bottom:2rem}
@media(max-width:1100px){.bottom-section{grid-template-columns:1fr}}
.table-card{background:var(--surf2);border:1px solid var(--border);border-radius:var(--r-lg);overflow:hidden;animation:cardIn .55s .45s cubic-bezier(.22,1,.36,1) both;transition:background .35s,border-color .35s,box-shadow .35s}
html:not(.dark) .table-card{box-shadow:0 1px 4px rgba(0,0,0,.06)}
.table-head-bar{display:flex;align-items:center;justify-content:space-between;padding:1.25rem 1.5rem;border-bottom:1px solid var(--border);transition:border-color .3s}
.table-title{font-size:.95rem;font-weight:700;color:var(--text1);transition:color .3s}
.table-badge{font-family:var(--font-mono);font-size:.62rem;letter-spacing:.1em;text-transform:uppercase;color:var(--teal);background:var(--teal-dim);border:1px solid var(--border-hi);padding:.2rem .55rem;border-radius:4px;transition:all .3s}
.data-table{width:100%;border-collapse:collapse}
.data-table th{padding:.6rem 1.5rem;font-family:var(--font-mono);font-size:.6rem;letter-spacing:.12em;text-transform:uppercase;color:var(--text3);text-align:left;background:var(--surf1);border-bottom:1px solid var(--border);font-weight:400;transition:background .35s,color .3s,border-color .3s}
.data-table td{padding:.875rem 1.5rem;font-size:.82rem;color:var(--text1);border-bottom:1px solid var(--border);vertical-align:middle;transition:color .3s,border-color .3s}
.data-table tr:last-child td{border-bottom:none}
.data-table tr{transition:background .15s}
.data-table tbody tr:hover{background:var(--hover-row)}
.td-mono{font-family:var(--font-mono);font-size:.75rem;color:var(--text2);transition:color .3s}
.td-amount{font-family:var(--font-mono);font-size:.78rem;color:var(--gold);font-weight:500;transition:color .3s}
.status-dot{display:inline-flex;align-items:center;gap:.375rem;font-family:var(--font-mono);font-size:.65rem;letter-spacing:.08em;text-transform:uppercase;padding:.2rem .55rem;border-radius:4px;font-weight:500;transition:background .3s,color .3s}
.status-dot::before{content:'';width:5px;height:5px;border-radius:50%;background:currentColor;display:inline-block}
.status-dot.active{color:var(--emerald);background:color-mix(in srgb,var(--emerald) 12%,transparent)}
.status-dot.done{color:var(--text3);background:color-mix(in srgb,var(--text3) 10%,transparent)}
.status-dot.pending{color:var(--gold);background:color-mix(in srgb,var(--gold) 12%,transparent)}

/* SIDE — marques */
.side-card{background:var(--surf2);border:1px solid var(--border);border-radius:var(--r-lg);padding:1.5rem;animation:cardIn .55s .5s cubic-bezier(.22,1,.36,1) both;transition:background .35s,border-color .35s,box-shadow .35s}
html:not(.dark) .side-card{box-shadow:0 1px 4px rgba(0,0,0,.06)}
.side-card-title{font-size:.95rem;font-weight:700;color:var(--text1);margin-bottom:.25rem;transition:color .3s}
.side-card-sub{font-size:.72rem;color:var(--text2);margin-bottom:1.5rem;transition:color .3s}
.brand-row{padding:.65rem 0;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:.875rem;transition:border-color .3s}
.brand-row:last-child{border-bottom:none}
.brand-icon{width:34px;height:34px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:.72rem;font-weight:700;flex-shrink:0;font-family:var(--font-mono);background:var(--surf3);color:var(--teal);border:1px solid var(--border-hi);transition:background .35s,color .3s,border-color .3s}
.brand-body{flex:1;min-width:0}
.brand-name{font-size:.82rem;font-weight:600;color:var(--text1);transition:color .3s}
.brand-track{height:4px;background:var(--border);border-radius:999px;margin-top:.4rem;overflow:hidden;transition:background .3s}
.brand-fill{height:100%;background:linear-gradient(90deg,var(--teal),var(--violet));border-radius:999px;transition:width .9s cubic-bezier(.22,1,.36,1)}
.brand-count{font-family:var(--font-mono);font-size:.85rem;font-weight:600;color:var(--text1);flex-shrink:0;transition:color .3s}

.tag-count{display:inline-block;font-family:var(--font-mono);font-size:.62rem;padding:.15rem .45rem;border-radius:4px;background:var(--surf3);color:var(--text2);margin-left:.4rem;transition:background .35s,color .3s}
.btn-outline{font-family:var(--font-mono);font-size:.65rem;letter-spacing:.1em;text-transform:uppercase;color:var(--teal);border:1px solid var(--border-hi);padding:.35rem .75rem;border-radius:6px;background:var(--teal-dim);text-decoration:none;transition:background .2s,color .3s,border-color .3s}
.btn-outline:hover{background:color-mix(in srgb,var(--teal) 18%,transparent)}
a{color:inherit}
</style>

<div class="dash-root">
    <div class="blob blob-a"></div>
    <div class="blob blob-b"></div>
    <div class="blob blob-c"></div>

    <div class="dash-body">

        @php
            /* ── Normalisation des variables du contrôleur ── */
            $contratsTotaux    = $contratsTotaux    ?? 0;
            $contratsActifs    = $contratsActifs    ?? 0;
            $contratsTermines  = $contratsTermines  ?? 0;
            $contratsEnAttente = max(0, $contratsTotaux - $contratsActifs - $contratsTermines);
            $totalVoitures     = $totalVoitures     ?? 0;
            $totalUsers        = $totalUsers        ?? 0;
            $revenuTotal       = (float) ($revenuTotal       ?? 0);
            $revenuEncaisse    = (float) ($revenuEncaisse    ?? 0);
            $revenuPrevisionnel= (float) ($revenuPrevisionnel?? 0);
            $tauxOcc = $totalVoitures > 0 ? round($contratsActifs / $totalVoitures * 100) : 0;
            $revMoyenContrat = $contratsTotaux > 0 ? intval($revenuTotal / $contratsTotaux) : 0;
            $tauxEnc = $revenuTotal > 0 ? round($revenuEncaisse / $revenuTotal * 100) : 0;
            $circum  = round(2 * 3.14159 * 28);
        @endphp

        {{-- HERO --}}
        <div class="hero">
            <div class="hero-left">
                <div class="hero-sup">{{ __('super_dashboard.hero_eyebrow') }}</div>
                <h1 class="hero-h1">{!! __('super_dashboard.hero_title') !!}</h1>
                <p class="hero-sub">{{ __('super_dashboard.hero_subtitle') }}</p>
                <div class="hero-strip">
                    <div class="strip-stat">
                        <span class="strip-val">{{ $contratsTotaux }}</span>
                        <span class="strip-lbl">{{ __('super_dashboard.strip_contracts') }}</span>
                    </div>
                    <div class="strip-div"></div>
                    <div class="strip-stat">
                        <span class="strip-val">{{ $totalVoitures }}</span>
                        <span class="strip-lbl">{{ __('super_dashboard.strip_vehicles') }}</span>
                    </div>
                    <div class="strip-div"></div>
                    <div class="strip-stat">
                        <span class="strip-val">{{ $totalUsers }}</span>
                        <span class="strip-lbl">{{ __('super_dashboard.strip_users') }}</span>
                    </div>
                    <div class="strip-div"></div>
                    <div class="strip-stat">
                        <span class="strip-val">{{ $tauxOcc }}%</span>
                        <span class="strip-lbl">{{ __('super_dashboard.strip_occupancy') }}</span>
                    </div>
                </div>
            </div>
            <div class="hero-realtime">
                <div class="live-badge"><div class="live-dot"></div>{{ __('super_dashboard.live') }}</div>
                <div class="hero-clock">
                    <div class="hero-clock-time" id="js-clock">{{ now()->format('H:i:s') }}</div>
                    <div class="hero-clock-date">{{ now()->isoFormat('dddd D MMMM YYYY') }}</div>
                </div>
            </div>
        </div>

        {{-- KPI GRID --}}
        <div class="section-eyebrow">
            <span class="eyebrow-label">{{ __('super_dashboard.section_kpi') }}</span>
            <div class="eyebrow-line"></div>
        </div>

        <div class="kpi-grid">

            {{-- Contrats --}}
            <a href="{{ route('contrats.index') }}" class="kpi-card">
                <div class="kpi-head">
                    <span class="kpi-tag">{{ __('super_dashboard.kpi_contracts_tag') }}</span>
                    <div class="kpi-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                </div>
                <div class="kpi-val">{{ $contratsTotaux }}</div>
                <div class="kpi-label">{{ __('super_dashboard.kpi_contracts_label') }}</div>
                <canvas class="kpi-spark" id="spark-contrats"></canvas>
                <div class="kpi-stats">
                    <div class="kpi-stat">
                        <span class="kpi-stat-val" style="color:var(--emerald)">{{ $contratsActifs }}</span>
                        <span class="kpi-stat-lbl">{{ __('super_dashboard.kpi_contracts_active') }}</span>
                    </div>
                    <div class="kpi-stat">
                        <span class="kpi-stat-val" style="color:var(--text2)">{{ $contratsTermines }}</span>
                        <span class="kpi-stat-lbl">{{ __('super_dashboard.kpi_contracts_done') }}</span>
                    </div>
                    <div class="kpi-stat">
                        <span class="kpi-stat-val" style="color:var(--gold)">{{ $contratsEnAttente }}</span>
                        <span class="kpi-stat-lbl">{{ __('super_dashboard.kpi_contracts_pending') }}</span>
                    </div>
                </div>
            </a>

            {{-- Flotte --}}
            <a href="{{ route('voitures.index') }}" class="kpi-card">
                <div class="kpi-head">
                    <span class="kpi-tag">{{ __('super_dashboard.kpi_fleet_tag') }}</span>
                    <div class="kpi-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10h10zm0 0h6l3-6H13v6z"/></svg>
                    </div>
                </div>
                <div class="kpi-val">{{ $totalVoitures }}</div>
                <div class="kpi-label">{{ __('super_dashboard.kpi_fleet_label') }}</div>
                <canvas class="kpi-spark" id="spark-voitures"></canvas>
                <div class="kpi-stats">
                    <div class="kpi-stat">
                        <span class="kpi-stat-val" style="color:var(--emerald)">{{ $voitureStatut['disponible'] ?? 0 }}</span>
                        <span class="kpi-stat-lbl">{{ __('super_dashboard.kpi_fleet_free') }}</span>
                    </div>
                    <div class="kpi-stat">
                        <span class="kpi-stat-val" style="color:var(--rose)">{{ $voitureStatut['louée'] ?? 0 }}</span>
                        <span class="kpi-stat-lbl">{{ __('super_dashboard.kpi_fleet_rented') }}</span>
                    </div>
                    <div class="kpi-stat">
                        <span class="kpi-stat-val">{{ $tauxOcc }}%</span>
                        <span class="kpi-stat-lbl">{{ __('super_dashboard.kpi_fleet_rate') }}</span>
                    </div>
                </div>
            </a>

            {{-- Revenus --}}
            <a href="{{ route('finances.index') }}" class="kpi-card">
                <div class="kpi-head">
                    <span class="kpi-tag">{{ __('super_dashboard.kpi_revenue_tag') }}</span>
                    <div class="kpi-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <div class="kpi-val" style="font-size:1.7rem">
                    {{ number_format($revenuTotal, 0, ',', ' ') }}<span style="font-size:.95rem;color:var(--text2);font-weight:400;margin-left:.35rem">F</span>
                </div>
                <div class="kpi-label">{{ __('super_dashboard.kpi_revenue_label') }}</div>
                <canvas class="kpi-spark" id="spark-revenus"></canvas>
                <div class="kpi-stats">
                    <div class="kpi-stat">
                        <span class="kpi-stat-val" style="color:var(--emerald);font-size:.72rem">{{ number_format($revenuEncaisse, 0, ',', ' ') }}</span>
                        <span class="kpi-stat-lbl">{{ __('super_dashboard.kpi_revenue_collected') }}</span>
                    </div>
                    <div class="kpi-stat">
                        <span class="kpi-stat-val" style="color:var(--violet);font-size:.72rem">{{ number_format($revenuPrevisionnel, 0, ',', ' ') }}</span>
                        <span class="kpi-stat-lbl">{{ __('super_dashboard.kpi_revenue_forecast') }}</span>
                    </div>
                </div>
            </a>

            {{-- Taux d'encaissement --}}
            <div class="kpi-card" style="cursor:default">
                <div class="kpi-head">
                    <span class="kpi-tag">ENCAISSEMENT</span>
                    <div class="kpi-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                </div>
                <div class="kpi-val" style="color:var(--emerald)">{{ $tauxEnc }}%</div>
                <div class="kpi-label">Taux d'encaissement global</div>
                <canvas class="kpi-spark" id="spark-enc"></canvas>
                <div class="kpi-stats">
                    <div class="kpi-stat">
                        <span class="kpi-stat-val" style="color:var(--emerald);font-size:.72rem">{{ number_format($revenuEncaisse, 0, ',', ' ') }}</span>
                        <span class="kpi-stat-lbl">Encaissé</span>
                    </div>
                    <div class="kpi-stat">
                        <span class="kpi-stat-val" style="color:var(--text3);font-size:.72rem">{{ number_format(max(0, $revenuTotal - $revenuEncaisse), 0, ',', ' ') }}</span>
                        <span class="kpi-stat-lbl">Restant</span>
                    </div>
                </div>
            </div>

        </div>

        {{-- MID STRIP --}}
        <div class="mid-strip">
            <div class="metric-tile">
                <div class="metric-ring-wrap">
                    <svg viewBox="0 0 64 64">
                        <circle class="ring-bg" cx="32" cy="32" r="28"/>
                        <circle class="ring-val" id="ring-occ" cx="32" cy="32" r="28" stroke="var(--teal)" stroke-dasharray="{{ $circum }}" stroke-dashoffset="{{ $circum }}"/>
                    </svg>
                    <div class="ring-center">{{ $tauxOcc }}%</div>
                </div>
                <div>
                    <div class="metric-title">{{ __('super_dashboard.metric_occupancy_title') }}</div>
                    <div class="metric-big">{{ $contratsActifs }} / {{ $totalVoitures }}</div>
                    <div class="metric-note">{{ __('super_dashboard.metric_occupancy_note') }}</div>
                </div>
            </div>

            <div class="metric-tile">
                <div class="metric-ring-wrap">
                    <svg viewBox="0 0 64 64">
                        <circle class="ring-bg" cx="32" cy="32" r="28"/>
                        <circle class="ring-val" id="ring-rev" cx="32" cy="32" r="28" stroke="var(--gold)" stroke-dasharray="{{ $circum }}" stroke-dashoffset="{{ $circum }}"/>
                    </svg>
                    <div class="ring-center" style="font-size:.6rem">{{ __('super_dashboard.metric_avg_abbr') }}</div>
                </div>
                <div>
                    <div class="metric-title">{{ __('super_dashboard.metric_avg_title') }}</div>
                    <div class="metric-big" style="color:var(--gold)">{{ number_format($revMoyenContrat, 0, ',', ' ') }} F</div>
                    <div class="metric-note">{{ __('super_dashboard.metric_avg_note', ['count' => $contratsTotaux]) }}</div>
                </div>
            </div>

            <div class="metric-tile">
                <div class="metric-ring-wrap">
                    <svg viewBox="0 0 64 64">
                        <circle class="ring-bg" cx="32" cy="32" r="28"/>
                        <circle class="ring-val" id="ring-enc" cx="32" cy="32" r="28" stroke="var(--emerald)" stroke-dasharray="{{ $circum }}" stroke-dashoffset="{{ $circum }}"/>
                    </svg>
                    <div class="ring-center">{{ $tauxEnc }}%</div>
                </div>
                <div>
                    <div class="metric-title">{{ __('super_dashboard.metric_collection_title') }}</div>
                    <div class="metric-big" style="color:var(--emerald)">{{ number_format($revenuEncaisse, 0, ',', ' ') }} F</div>
                    <div class="metric-note">{{ __('super_dashboard.metric_collection_note', ['total' => number_format($revenuTotal, 0, ',', ' ')]) }}</div>
                </div>
            </div>
        </div>

        {{-- CHART --}}
        <div class="section-eyebrow">
            <span class="eyebrow-label">{{ __('super_dashboard.section_finance') }}</span>
            <div class="eyebrow-line"></div>
        </div>

        <div class="chart-section">
            <div class="chart-card">
                <div class="chart-header">
                    <div>
                        <div class="chart-title">{{ __('super_dashboard.chart_title') }}</div>
                        <div class="chart-sub">{{ __('super_dashboard.chart_subtitle') }}</div>
                    </div>
                    <div class="chart-legend">
                        <div class="legend-item"><div class="legend-dot" style="background:var(--emerald)"></div>{{ __('super_dashboard.chart_legend_collected') }}</div>
                        <div class="legend-item"><div class="legend-dot" style="background:var(--violet)"></div>{{ __('super_dashboard.chart_legend_forecast') }}</div>
                    </div>
                </div>
                <div class="chart-canvas-wrap"><canvas id="financeChart"></canvas></div>
            </div>
        </div>

        {{-- TABLE + MARQUES --}}
        <div class="section-eyebrow">
            <span class="eyebrow-label">{{ __('super_dashboard.section_activity') }}</span>
            <div class="eyebrow-line"></div>
            <a href="{{ route('contrats.index') }}" class="btn-outline">{{ __('super_dashboard.see_all') }}</a>
        </div>

        <div class="bottom-section">
            <div class="table-card">
                <div class="table-head-bar">
                    <div class="table-title">{{ __('super_dashboard.table_title') }}<span class="tag-count">{{ $contratsTotaux }}</span></div>
                    <span class="table-badge">Live</span>
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>{{ __('super_dashboard.col_client') }}</th>
                            <th>{{ __('super_dashboard.col_vehicle') }}</th>
                            <th>{{ __('super_dashboard.col_start') }}</th>
                            <th>{{ __('super_dashboard.col_end') }}</th>
                            <th>{{ __('super_dashboard.col_amount') }}</th>
                            <th>{{ __('super_dashboard.col_status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($contratsRecents ?? [] as $c)
                        <tr>
                            <td class="font-bold">
                                {{ $c->client?->nom ?? '—' }}
                                <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    {{ $c->client?->email }}
                                </div>
                            </td>
                            <td class="td-mono">{{ isset($c->voiture) ? $c->voiture->marque.' '.$c->voiture->modele : '—' }}</td>
                            <td class="td-mono">{{ optional($c->date_debut)->format('d/m/y') ?? '—' }}</td>
                            <td class="td-mono">{{ optional($c->date_fin)->format('d/m/y') ?? '—' }}</td>
                            <td class="td-amount">{{ number_format($c->montant_total ?? 0, 0, ',', ' ') }} F</td>
                            <td>
                                @php
                                    $now2   = now();
                                    $debut2 = $c->date_debut ? \Carbon\Carbon::parse($c->date_debut) : null;
                                    $fin2   = $c->date_fin   ? \Carbon\Carbon::parse($c->date_fin)   : null;
                                    $st = 'pending';
                                    if ($debut2 && $fin2) {
                                        if ($now2->between($debut2, $fin2)) $st = 'active';
                                        elseif ($now2->gt($fin2))           $st = 'done';
                                    }
                                @endphp
                                <span class="status-dot {{ $st }}">
                                    {{ $st==='active' ? __('super_dashboard.status_active') : ($st==='done' ? __('super_dashboard.status_done') : __('super_dashboard.status_pending')) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" style="text-align:center;color:var(--text3);padding:2.5rem;font-size:.8rem">{{ __('super_dashboard.no_contracts') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Locations par marque --}}
            <div class="side-card">
                <div class="side-card-title">Parc par marque</div>
                <div class="side-card-sub">Répartition des locations par marque de véhicule</div>
                @php $maxBrand = collect($locationsParMarque ?? [])->max() ?: 1; @endphp
                @forelse($locationsParMarque ?? [] as $marque => $cnt)
                <div class="brand-row">
                    <div class="brand-icon">{{ strtoupper(substr($marque, 0, 2)) }}</div>
                    <div class="brand-body">
                        <div class="brand-name">{{ $marque }}</div>
                        <div class="brand-track">
                            <div class="brand-fill" style="width:{{ round($cnt / $maxBrand * 100) }}%"></div>
                        </div>
                    </div>
                    <div class="brand-count">{{ $cnt }}</div>
                </div>
                @empty
                <p style="font-size:.75rem;color:var(--text3);padding:1rem 0;text-align:center">Aucune donnée</p>
                @endforelse
            </div>
        </div>

    </div>
</div>

<script>
const isDark = () => document.documentElement.classList.contains('dark');

function C() {
    const d = isDark();
    return {
        emerald:  d ? '#4ade80'               : '#16a34a',
        violet:   d ? '#9b8cff'               : '#7c3aed',
        teal:     d ? '#63fcf1'               : '#0891b2',
        gold:     d ? '#f5c842'               : '#b45309',
        tick:     d ? '#4a5470'               : '#94a3b8',
        grid:     d ? 'rgba(255,255,255,.04)' : 'rgba(0,0,0,.05)',
        border:   d ? 'rgba(255,255,255,.07)' : 'rgba(0,0,0,.08)',
        ttBg:     d ? '#1e2336'               : '#ffffff',
        ttTitle:  d ? '#8892b0'               : '#64748b',
        ttBody:   d ? '#f0f2fa'               : '#0f172a',
        ttBorder: d ? 'rgba(99,252,241,.2)'   : 'rgba(8,145,178,.2)',
        ptBorder: d ? '#171b2a'               : '#f8faff',
    };
}

/* Horloge */
(function () {
    const el = document.getElementById('js-clock');
    if (!el) return;
    setInterval(() => { el.textContent = new Date().toLocaleTimeString('fr-FR'); }, 1000);
})();

/* Rings */
function animateRing(id, pct) {
    const el = document.getElementById(id);
    if (!el) return;
    const c = 2 * Math.PI * 28;
    el.style.strokeDashoffset = c - (c * Math.min(pct, 100) / 100);
}

/* Sparklines */
function drawSparkline(id, data, colorKey) {
    const canvas = document.getElementById(id);
    if (!canvas) return;
    if (canvas.offsetWidth === 0) { requestAnimationFrame(() => drawSparkline(id, data, colorKey)); return; }
    const color = C()[colorKey];
    const dpr = window.devicePixelRatio || 1;
    const W = canvas.offsetWidth, H = canvas.offsetHeight;
    canvas.width = W * dpr; canvas.height = H * dpr;
    const ctx = canvas.getContext('2d');
    ctx.scale(dpr, dpr);
    if (!data || data.length < 2) data = [2,3,2,4,3,5,4,6,5,7];
    const min = Math.min(...data), max = Math.max(...data), range = max - min || 1;
    const pts = data.map((v, i) => ({
        x: (i / (data.length - 1)) * W,
        y: H - ((v - min) / range) * (H * .75) - H * .1
    }));
    const grad = ctx.createLinearGradient(0, 0, 0, H);
    grad.addColorStop(0, color + (isDark() ? '33' : '22'));
    grad.addColorStop(1, color + '00');
    ctx.beginPath(); ctx.moveTo(pts[0].x, pts[0].y);
    for (let i = 1; i < pts.length; i++) {
        const cx = (pts[i-1].x + pts[i].x) / 2;
        ctx.bezierCurveTo(cx, pts[i-1].y, cx, pts[i].y, pts[i].x, pts[i].y);
    }
    ctx.lineTo(W, H); ctx.lineTo(0, H); ctx.closePath();
    ctx.fillStyle = grad; ctx.fill();
    ctx.beginPath(); ctx.moveTo(pts[0].x, pts[0].y);
    for (let i = 1; i < pts.length; i++) {
        const cx = (pts[i-1].x + pts[i].x) / 2;
        ctx.bezierCurveTo(cx, pts[i-1].y, cx, pts[i].y, pts[i].x, pts[i].y);
    }
    ctx.strokeStyle = color; ctx.lineWidth = 1.5; ctx.stroke();
    const last = pts[pts.length - 1];
    ctx.beginPath(); ctx.arc(last.x, last.y, 3, 0, Math.PI * 2);
    ctx.fillStyle = color; ctx.fill();
}

@php
    $defaultLabels  = ['Jan','Fév','Mar','Avr','Mai','Jun','Jul','Aoû','Sep','Oct','Nov','Déc'];
    $chartLabels    = $labelsMois ?? $defaultLabels;
    $se             = array_values($serieEncaisse ?? []);
    $sparkContrats  = count($se) >= 2 ? $se : [1,1,2,2,3,3,4,4];
    $sparkVoitures  = [$totalVoitures,$contratsActifs,max(0,$totalVoitures-$contratsActifs),$totalVoitures,3,4,3,5];
    $sparkUsers     = count($se) >= 2 ? $se : [2,3,3,4,4,5,5,6];
    $sparkEnc       = count($se) >= 2 ? $se : [1,2,3,4,5,6,5,7];
@endphp

/* ── Données PHP → JS (noms sans accent) ── */
const encData       = @json(array_values($serieEncaisse ?? []));
const prevData      = @json(array_values($seriePrevisionnel ?? []));
const chartLabels   = @json($chartLabels);
const sparkContrats = @json($sparkContrats);
const sparkVoitures = @json($sparkVoitures);
const sparkUsers    = @json($sparkUsers);
const sparkEnc      = @json($sparkEnc);

/* Chart finance */
let chartInstance = null;

function buildChart() {
    const canvas = document.getElementById('financeChart');
    if (!canvas) return;
    if (chartInstance) { chartInstance.destroy(); chartInstance = null; }
    const ctx = canvas.getContext('2d');
    const cc  = C();
    const gradEnc  = ctx.createLinearGradient(0, 0, 0, 300);
    gradEnc.addColorStop(0, cc.emerald + (isDark() ? '40' : '28'));
    gradEnc.addColorStop(1, cc.emerald + '04');
    const gradPrev = ctx.createLinearGradient(0, 0, 0, 300);
    gradPrev.addColorStop(0, cc.violet + (isDark() ? '33' : '20'));
    gradPrev.addColorStop(1, cc.violet + '04');
    chartInstance = new Chart(canvas, {
        type: 'line',
        data: {
            labels: chartLabels,
            datasets: [
                {
                    label: '{{ __("super_dashboard.chart_legend_collected") }}',
                    data: encData.length ? encData : Array(chartLabels.length).fill(0),
                    borderColor: cc.emerald, backgroundColor: gradEnc,
                    borderWidth: 2, tension: .4, fill: true,
                    pointRadius: 4, pointBackgroundColor: cc.emerald,
                    pointBorderColor: cc.ptBorder, pointBorderWidth: 2, pointHoverRadius: 6
                },
                {
                    label: '{{ __("super_dashboard.chart_legend_forecast") }}',
                    data: prevData.length ? prevData : Array(chartLabels.length).fill(0),
                    borderColor: cc.violet, backgroundColor: gradPrev,
                    borderWidth: 2, borderDash: [6,3], tension: .4, fill: true,
                    pointRadius: 4, pointBackgroundColor: cc.violet,
                    pointBorderColor: cc.ptBorder, pointBorderWidth: 2, pointHoverRadius: 6
                }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: cc.ttBg, padding: 14, cornerRadius: 10,
                    titleColor: cc.ttTitle, bodyColor: cc.ttBody,
                    borderColor: cc.ttBorder, borderWidth: 1,
                    titleFont: { family: "'DM Mono'", size: 11 },
                    bodyFont:  { family: "'DM Sans'", size: 13, weight: '600' },
                    callbacks: { label: c => `${c.dataset.label}: ${new Intl.NumberFormat('fr-FR').format(c.parsed.y)} FCFA` }
                }
            },
            scales: {
                x: { grid: { display: false }, ticks: { color: cc.tick, font: { family: "'DM Mono'", size: 11 } }, border: { color: cc.border } },
                y: {
                    grid: { color: cc.grid, drawBorder: false },
                    ticks: { color: cc.tick, font: { family: "'DM Mono'", size: 11 }, callback: v => new Intl.NumberFormat('fr-FR', { notation: 'compact' }).format(v) },
                    border: { display: false }
                }
            },
            interaction: { intersect: false, mode: 'index' }
        }
    });
}

function redrawAll() {
    drawSparkline('spark-contrats', sparkContrats, 'teal');
    drawSparkline('spark-voitures', sparkVoitures, 'emerald');
    drawSparkline('spark-users',    sparkUsers,    'gold');
    drawSparkline('spark-revenus',  sparkEnc,      'violet');
    drawSparkline('spark-enc',      sparkEnc,      'emerald');
    buildChart();
}

document.addEventListener('DOMContentLoaded', () => {
    setTimeout(() => {
        animateRing('ring-occ', {{ $tauxOcc }});
        animateRing('ring-rev', {{ $revMoyenContrat > 0 ? min(100, 75) : 0 }});
        animateRing('ring-enc', {{ $tauxEnc }});
        redrawAll();
    }, 150);
    new MutationObserver(m => m.forEach(x => { if (x.attributeName === 'class') redrawAll(); }))
        .observe(document.documentElement, { attributes: true });
});
</script>

@endsection