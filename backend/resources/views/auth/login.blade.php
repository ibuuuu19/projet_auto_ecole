<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Connectez-vous a votre espace AE-FAGARU pour suivre vos lecons, vos documents et votre progression en toute simplicite.">
    <title>Connexion securisee | AE-FAGARU</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Plus+Jakarta+Sans:wght@500;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-1: #07111f;
            --bg-2: #0e1c31;
            --panel: rgba(7, 17, 31, 0.7);
            --panel-soft: rgba(255, 255, 255, 0.04);
            --line: rgba(255, 255, 255, 0.1);
            --text: #f8fafc;
            --muted: #94a3b8;
            --accent: #f7b731;
            --accent-strong: #ffcf5c;
            --success: #22c55e;
            --danger: #f87171;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            min-height: 100%;
            overflow-x: hidden;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at 15% 20%, rgba(247, 183, 49, 0.18), transparent 28%),
                radial-gradient(circle at 85% 18%, rgba(56, 189, 248, 0.15), transparent 24%),
                radial-gradient(circle at 50% 90%, rgba(168, 85, 247, 0.14), transparent 30%),
                linear-gradient(135deg, var(--bg-1) 0%, var(--bg-2) 48%, #16263f 100%);
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
            background-size: 72px 72px;
            mask-image: radial-gradient(circle at center, black 35%, transparent 85%);
            opacity: 0.25;
            pointer-events: none;
        }

        .orb {
            position: fixed;
            border-radius: 999px;
            filter: blur(100px);
            opacity: 0.22;
            pointer-events: none;
            z-index: 0;
            animation: float 12s ease-in-out infinite;
        }

        .orb-1 {
            width: 320px;
            height: 320px;
            top: -80px;
            left: -60px;
            background: rgba(247, 183, 49, 0.55);
        }

        .orb-2 {
            width: 360px;
            height: 360px;
            right: -140px;
            top: 24%;
            background: rgba(56, 189, 248, 0.28);
            animation-direction: reverse;
        }

        .orb-3 {
            width: 280px;
            height: 280px;
            left: 30%;
            bottom: -100px;
            background: rgba(168, 85, 247, 0.26);
        }

        @keyframes float {
            0%, 100% { transform: translate3d(0, 0, 0); }
            50% { transform: translate3d(0, -18px, 0); }
        }

        canvas {
            position: fixed !important;
            inset: 0 !important;
            z-index: 0 !important;
            opacity: 0.38 !important;
            pointer-events: none;
        }

        .auth-shell {
            position: relative;
            z-index: 2;
        }

        .auth-card {
            background: rgba(6, 14, 25, 0.72);
            backdrop-filter: blur(22px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.34);
        }

        .brand-panel {
            background:
                linear-gradient(180deg, rgba(255,255,255,0.03), rgba(255,255,255,0.01)),
                linear-gradient(140deg, rgba(247, 183, 49, 0.14), rgba(56, 189, 248, 0.08) 52%, rgba(255,255,255,0.02));
        }

        .info-card,
        .mini-card,
        .proof-card {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .brand-logo-shell {
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 1rem;
            background: linear-gradient(180deg, rgba(255,255,255,0.14), rgba(255,255,255,0.06));
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.12);
        }

        .brand-logo-shell--desktop {
            width: 4.5rem;
            height: 4.5rem;
            padding: 0.55rem;
        }

        .brand-logo-shell--mobile {
            width: 4rem;
            height: 4rem;
            padding: 0.5rem;
        }

        .brand-logo-img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center;
            display: block;
            filter: drop-shadow(0 10px 18px rgba(0, 0, 0, 0.18));
        }

        .theme-toggle {
            position: fixed;
            top: 1.1rem;
            right: 1.1rem;
            z-index: 30;
            display: inline-flex;
            align-items: center;
            gap: 0.7rem;
            padding: 0.85rem 1rem;
            border-radius: 999px;
            border: 1px solid rgba(255,255,255,0.12);
            background: rgba(7, 17, 31, 0.48);
            backdrop-filter: blur(16px);
            color: #f8fafc;
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.22);
            transition: transform 0.2s ease, background 0.2s ease, border-color 0.2s ease, color 0.2s ease;
        }

        .theme-toggle:hover {
            transform: translateY(-1px);
            border-color: rgba(247, 183, 49, 0.32);
            background: rgba(7, 17, 31, 0.7);
        }

        .theme-toggle__icon {
            width: 2rem;
            height: 2rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            background: rgba(247, 183, 49, 0.12);
            color: #fde68a;
            flex-shrink: 0;
        }

        .theme-toggle__label {
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            padding: 0.55rem 0.95rem;
            border-radius: 999px;
            background: rgba(247, 183, 49, 0.12);
            border: 1px solid rgba(247, 183, 49, 0.22);
            color: #fde68a;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .display-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            letter-spacing: -0.04em;
        }

        .text-gradient {
            background: linear-gradient(135deg, #fff1b7 0%, #f7b731 55%, #fcd34d 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .metric-number {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            color: white;
        }

        .input-group {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            transition: color 0.2s ease;
        }

        .input-action {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .input-field {
            width: 100%;
            border-radius: 1rem;
            border: 1px solid rgba(255, 255, 255, 0.08);
            background: rgba(255, 255, 255, 0.04);
            color: #f8fafc;
            padding: 1rem 3rem 1rem 2.85rem;
            font-size: 0.97rem;
            transition: all 0.25s ease;
        }

        .input-field::placeholder {
            color: #64748b;
        }

        .input-field:focus {
            outline: none;
            border-color: rgba(247, 183, 49, 0.55);
            box-shadow: 0 0 0 4px rgba(247, 183, 49, 0.12);
            background: rgba(255, 255, 255, 0.06);
        }

        .input-field:focus + .input-icon,
        .input-group:focus-within .input-icon,
        .input-group:focus-within .input-action {
            color: var(--accent-strong);
        }

        .primary-btn,
        .secondary-btn {
            width: 100%;
            border-radius: 1rem;
            padding: 1rem 1.2rem;
            font-weight: 700;
            transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease, border-color 0.25s ease;
        }

        .primary-btn {
            color: #08111e;
            background: linear-gradient(135deg, #ffe39a 0%, #f7b731 58%, #dd9620 100%);
            box-shadow: 0 16px 36px rgba(247, 183, 49, 0.28);
        }

        .primary-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 22px 44px rgba(247, 183, 49, 0.35);
        }

        .secondary-btn {
            color: white;
            border: 1px solid rgba(255,255,255,0.12);
            background: rgba(255,255,255,0.04);
        }

        .secondary-btn:hover {
            transform: translateY(-2px);
            background: rgba(255,255,255,0.08);
            border-color: rgba(247, 183, 49, 0.2);
        }

        .custom-check {
            appearance: none;
            width: 1.15rem;
            height: 1.15rem;
            border-radius: 0.35rem;
            border: 1px solid rgba(255,255,255,0.22);
            background: rgba(255,255,255,0.03);
            position: relative;
            cursor: pointer;
        }

        .custom-check:checked {
            background: linear-gradient(135deg, #ffe39a 0%, #f7b731 100%);
            border-color: rgba(247, 183, 49, 0.85);
        }

        .custom-check:checked::after {
            content: '';
            position: absolute;
            inset: 3px;
            background: #0b1421;
            clip-path: polygon(14% 52%, 28% 38%, 45% 55%, 76% 24%, 86% 34%, 45% 76%);
        }

        .alert-box {
            border-radius: 1rem;
            padding: 1rem 1.1rem;
            border: 1px solid transparent;
        }

        .alert-success {
            background: rgba(34, 197, 94, 0.1);
            border-color: rgba(34, 197, 94, 0.25);
            color: #bbf7d0;
        }

        .alert-error {
            background: rgba(248, 113, 113, 0.1);
            border-color: rgba(248, 113, 113, 0.2);
            color: #fecaca;
        }

        .fade-up {
            animation: fadeUp 0.75s ease forwards;
            opacity: 0;
        }

        .delay-1 { animation-delay: 0.05s; }
        .delay-2 { animation-delay: 0.15s; }
        .delay-3 { animation-delay: 0.25s; }
        .delay-4 { animation-delay: 0.35s; }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(22px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 1024px) {
            .auth-card {
                background: rgba(7, 17, 31, 0.84);
            }
        }

        body.light-theme {
            color: #0f172a;
            background:
                radial-gradient(circle at 15% 20%, rgba(247, 183, 49, 0.16), transparent 28%),
                radial-gradient(circle at 85% 18%, rgba(56, 189, 248, 0.12), transparent 24%),
                radial-gradient(circle at 50% 90%, rgba(168, 85, 247, 0.08), transparent 30%),
                linear-gradient(135deg, #f7f1e2 0%, #ece4d4 48%, #e2d7c5 100%);
        }

        body.light-theme::before {
            opacity: 0.1;
        }

        body.light-theme .theme-toggle {
            background: rgba(255,255,255,0.82);
            border-color: rgba(158, 124, 40, 0.18);
            color: #1e293b;
            box-shadow: 0 18px 36px rgba(51, 35, 8, 0.08);
        }

        body.light-theme .theme-toggle:hover {
            background: rgba(255,255,255,0.95);
            border-color: rgba(158, 124, 40, 0.28);
        }

        body.light-theme .theme-toggle__icon {
            background: rgba(158, 124, 40, 0.1);
            color: #9e7c28;
        }

        body.light-theme .auth-card,
        body.light-theme .auth-card .mini-card,
        body.light-theme .auth-card .proof-card,
        body.light-theme .auth-card .info-card {
            background: rgba(255, 252, 245, 0.84);
            border-color: rgba(15, 23, 42, 0.08);
            box-shadow: 0 24px 60px rgba(56, 40, 10, 0.08);
        }

        body.light-theme .brand-panel {
            background:
                linear-gradient(180deg, rgba(255,255,255,0.75), rgba(255,255,255,0.55)),
                linear-gradient(140deg, rgba(247, 183, 49, 0.12), rgba(56, 189, 248, 0.05) 52%, rgba(255,255,255,0.4));
        }

        body.light-theme .pill {
            background: rgba(158, 124, 40, 0.1);
            border-color: rgba(158, 124, 40, 0.2);
            color: #9e7c28;
        }

        body.light-theme .input-field {
            color: #0f172a;
            background: rgba(255,255,255,0.88);
            border-color: rgba(15, 23, 42, 0.08);
        }

        body.light-theme .input-field::placeholder,
        body.light-theme .input-icon,
        body.light-theme .input-action {
            color: #7c8798;
        }

        body.light-theme .input-field:focus {
            background: #ffffff;
        }

        body.light-theme .secondary-btn {
            color: #0f172a;
            border-color: rgba(15, 23, 42, 0.1);
            background: rgba(255,255,255,0.75);
        }

        body.light-theme .secondary-btn:hover {
            background: rgba(255,255,255,0.95);
        }

        body.light-theme .custom-check {
            border-color: rgba(15, 23, 42, 0.14);
            background: rgba(255,255,255,0.8);
        }

        body.light-theme .alert-success {
            color: #166534;
        }

        body.light-theme .alert-error {
            color: #991b1b;
        }

        body.light-theme .text-white,
        body.light-theme .text-slate-200 {
            color: #0f172a !important;
        }

        body.light-theme .text-slate-300 {
            color: #475569 !important;
        }

        body.light-theme .text-slate-400,
        body.light-theme .text-slate-500 {
            color: #64748b !important;
        }

        body.light-theme [class*='bg-white/5'],
        body.light-theme [class*='bg-white/[0.03]'],
        body.light-theme [class*='bg-[rgba(255,255,255,0.02)]'] {
            background: rgba(255,255,255,0.72) !important;
        }

        body.light-theme [class*='border-white/10'] {
            border-color: rgba(15, 23, 42, 0.08) !important;
        }
    </style>
</head>
<body>
    @php
        $benefits = [
            ['icon' => 'fa-calendar-check', 'title' => 'Planning toujours accessible', 'text' => 'Retrouvez vos lecons, vos rendez-vous et vos prochaines etapes au meme endroit.'],
            ['icon' => 'fa-file-shield', 'title' => 'Documents centralises', 'text' => 'Consultez vos informations et suivez votre dossier sans deplacement inutile.'],
            ['icon' => 'fa-headset', 'title' => 'Accompagnement reactif', 'text' => 'Notre equipe reste joignable pour fluidifier votre progression jusqu a l examen.'],
        ];

        $proofs = [
            ['value' => '96%', 'label' => 'satisfaction eleves'],
            ['value' => '7j/7', 'label' => 'reponse et suivi'],
            ['value' => '1 espace', 'label' => 'pour tout piloter'],
        ];
    @endphp

    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
    <button type="button" class="theme-toggle" id="themeToggle" aria-label="Basculer le thème">
        <span class="theme-toggle__icon"><i class="fa-solid fa-moon" id="themeToggleIcon"></i></span>
        <span class="theme-toggle__label" id="themeToggleLabel">Mode clair</span>
    </button>
    <canvas id="networkCanvas"></canvas>

    <main class="auth-shell min-h-screen px-4 py-6 sm:px-6 lg:px-8 lg:py-10">
        <div class="mx-auto flex min-h-[calc(100vh-3rem)] max-w-7xl items-center justify-center">
            <div class="auth-card grid w-full overflow-hidden rounded-[2rem] lg:grid-cols-[1.08fr_0.92fr]">
                <section class="brand-panel relative hidden overflow-hidden p-10 lg:flex lg:flex-col lg:justify-between xl:p-14">
                    <div class="absolute inset-0">
                        <div class="absolute -top-20 right-8 h-40 w-40 rounded-full bg-yellow-400/18 blur-3xl"></div>
                        <div class="absolute bottom-12 left-10 h-52 w-52 rounded-full bg-sky-400/14 blur-3xl"></div>
                    </div>

                    <div class="relative z-10 space-y-10">
                        <div class="fade-up delay-1 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-4">
                                <div class="brand-logo-shell brand-logo-shell--desktop ring-1 ring-white/10">
                                    <img src="{{ asset('images/logo_fagaru.png') }}" alt="AE-FAGARU" class="brand-logo-img">
                                </div>
                                <div>
                                    <p class="text-sm uppercase tracking-[0.35em] text-slate-400">Auto-Ecole premium</p>
                                    <p class="display-title text-2xl font-extrabold text-white">AE-FAGARU</p>
                                </div>
                            </div>
                            <span class="pill">
                                <i class="fa-solid fa-shield-halved"></i>
                                Espace securise
                            </span>
                        </div>

                        <div class="fade-up delay-2 max-w-2xl">
                            <p class="mb-5 text-sm font-semibold uppercase tracking-[0.35em] text-slate-400">Connexion client et eleve</p>
                            <h1 class="display-title text-5xl font-extrabold leading-[1.02] text-white xl:text-6xl">
                                Retrouvez un parcours
                                <span class="text-gradient">clair, premium et rassurant.</span>
                            </h1>
                            <p class="mt-6 max-w-xl text-lg leading-8 text-slate-300">
                                Connectez-vous pour suivre votre progression, garder la main sur votre dossier et avancer avec une auto-ecole qui valorise la confiance, la rigueur et la reactivite.
                            </p>
                        </div>

                        <div class="fade-up delay-3 grid gap-4 sm:grid-cols-3">
                            @foreach($proofs as $proof)
                                <div class="proof-card rounded-2xl p-5">
                                    <div class="metric-number text-3xl">{{ $proof['value'] }}</div>
                                    <p class="mt-2 text-sm leading-6 text-slate-300">{{ $proof['label'] }}</p>
                                </div>
                            @endforeach
                        </div>

                        <div class="fade-up delay-4 grid gap-4">
                            @foreach($benefits as $benefit)
                                <div class="info-card rounded-2xl p-5">
                                    <div class="flex items-start gap-4">
                                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-yellow-400/10 text-yellow-300 ring-1 ring-yellow-300/20">
                                            <i class="fa-solid {{ $benefit['icon'] }}"></i>
                                        </div>
                                        <div>
                                            <h2 class="text-lg font-bold text-white">{{ $benefit['title'] }}</h2>
                                            <p class="mt-1 text-sm leading-6 text-slate-300">{{ $benefit['text'] }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="mini-card relative z-10 mt-10 rounded-3xl p-6">
                        <div class="flex items-center gap-3 text-yellow-300">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <p class="mt-4 text-lg leading-8 text-slate-100">
                            "Une experience fluide, serieuse et moderne. On sent tout de suite l encadrement et la qualite du suivi."
                        </p>
                        <div class="mt-5 flex items-center gap-3">
                            <div class="flex h-11 w-11 items-center justify-center rounded-full bg-yellow-400/20 font-bold text-yellow-200">A</div>
                            <div>
                                <p class="font-semibold text-white">Avis eleves</p>
                                <p class="text-sm text-slate-400">AE-FAGARU, accompagnement et confiance</p>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="relative flex flex-col justify-center bg-[rgba(255,255,255,0.02)] px-5 py-8 sm:px-8 lg:px-10 xl:px-14">
                    <div class="mx-auto w-full max-w-xl">
                        <div class="mb-8 rounded-[1.75rem] border border-white/10 bg-white/5 p-5 lg:hidden">
                            <div class="flex items-center gap-3">
                                <div class="brand-logo-shell brand-logo-shell--mobile">
                                    <img src="{{ asset('images/logo_fagaru.png') }}" alt="AE-FAGARU" class="brand-logo-img">
                                </div>
                                <div>
                                    <p class="display-title text-xl font-extrabold text-white">AE-FAGARU</p>
                                    <p class="text-sm text-slate-400">Un espace simple pour tout suivre</p>
                                </div>
                            </div>
                            <p class="mt-4 text-sm leading-6 text-slate-300">
                                Planning, suivi, dossier et accompagnement dans une interface claire et professionnelle.
                            </p>
                        </div>

                        <span class="pill fade-up delay-1">
                            <i class="fa-solid fa-lock"></i>
                            Connexion securisee
                        </span>

                        <div class="mt-6 fade-up delay-2">
                            <h2 class="display-title text-4xl font-extrabold text-white sm:text-5xl">Ravi de vous revoir</h2>
                            <p class="mt-4 max-w-lg text-base leading-7 text-slate-300 sm:text-lg">
                                Accedez a votre espace personnel pour continuer votre parcours, retrouver vos informations et rester en lien avec l equipe AE-FAGARU.
                            </p>
                        </div>

                        <div class="mt-6 grid gap-3 sm:grid-cols-3 fade-up delay-2">
                            <div class="mini-card rounded-2xl px-4 py-3 text-sm text-slate-200">
                                <div class="font-semibold text-white">Acces 24/7</div>
                                <div class="mt-1 text-slate-400">Depuis mobile ou ordinateur</div>
                            </div>
                            <div class="mini-card rounded-2xl px-4 py-3 text-sm text-slate-200">
                                <div class="font-semibold text-white">Suivi centralise</div>
                                <div class="mt-1 text-slate-400">Lecons, dossier et etapes</div>
                            </div>
                            <div class="mini-card rounded-2xl px-4 py-3 text-sm text-slate-200">
                                <div class="font-semibold text-white">Equipe disponible</div>
                                <div class="mt-1 text-slate-400">Aide et accompagnement</div>
                            </div>
                        </div>

                        <div class="mt-8 space-y-4 fade-up delay-3">
                            @if (session('status'))
                                <div class="alert-box alert-success">
                                    {{ session('status') }}
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="alert-box alert-error">
                                    <div class="flex items-start gap-3">
                                        <i class="fa-solid fa-circle-exclamation mt-1"></i>
                                        <div class="space-y-1 text-sm">
                                            @foreach ($errors->all() as $error)
                                                <p>{{ $error }}</p>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5 fade-up delay-4">
                            @csrf

                            <div>
                                <label for="email" class="mb-2 block text-sm font-semibold text-slate-200">Adresse email</label>
                                <div class="input-group">
                                    <input
                                        type="email"
                                        name="email"
                                        id="email"
                                        value="{{ old('email') }}"
                                        autocomplete="email"
                                        required
                                        autofocus
                                        placeholder="exemple@client.com"
                                        class="input-field @error('email') border-red-400/60 @enderror"
                                    >
                                    <span class="input-icon"><i class="fa-regular fa-envelope"></i></span>
                                </div>
                            </div>

                            <div>
                                <div class="mb-2 flex items-center justify-between gap-3">
                                    <label for="password" class="block text-sm font-semibold text-slate-200">Mot de passe</label>
                                    @if (Route::has('password.request'))
                                        <a href="{{ route('password.request') }}" class="text-sm font-semibold text-yellow-300 transition hover:text-yellow-200">
                                            Mot de passe oublie ?
                                        </a>
                                    @endif
                                </div>
                                <div class="input-group">
                                    <input
                                        type="password"
                                        name="password"
                                        id="password"
                                        autocomplete="current-password"
                                        required
                                        placeholder="Votre mot de passe"
                                        class="input-field @error('password') border-red-400/60 @enderror"
                                    >
                                    <span class="input-icon"><i class="fa-solid fa-key"></i></span>
                                    <span class="input-action" onclick="togglePassword('password')" title="Afficher ou masquer le mot de passe">
                                        <i class="fa-regular fa-eye"></i>
                                    </span>
                                </div>
                            </div>

                            <div class="flex flex-col gap-4 rounded-2xl border border-white/10 bg-white/[0.03] p-4 sm:flex-row sm:items-center sm:justify-between">
                                <label class="flex items-center gap-3 text-sm text-slate-300">
                                    <input type="checkbox" name="remember" class="custom-check">
                                    Garder ma session ouverte
                                </label>
                                <div class="flex items-center gap-2 text-sm text-slate-400">
                                    <i class="fa-solid fa-shield-halved text-yellow-300"></i>
                                    Connexion chiffree et protegee
                                </div>
                            </div>

                            <button type="submit" class="primary-btn">
                                Se connecter a mon espace
                            </button>
                        </form>

                        <div class="my-8 flex items-center gap-4 text-sm text-slate-500">
                            <div class="h-px flex-1 bg-white/10"></div>
                            <span class="uppercase tracking-[0.3em]">ou</span>
                            <div class="h-px flex-1 bg-white/10"></div>
                        </div>

                        <a href="{{ route('auth.google') }}" class="secondary-btn flex items-center justify-center gap-3">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                            </svg>
                            Continuer avec Google
                        </a>

                        <div class="mt-8 rounded-2xl border border-white/10 bg-white/[0.03] p-5 text-sm leading-7 text-slate-300">
                            <p class="font-semibold text-white">Vous visitez AE-FAGARU pour la premiere fois ?</p>
                            <p class="mt-1">
                                Creez votre compte pour centraliser votre inscription, votre progression et vos interactions avec l equipe.
                            </p>
                            <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <a href="{{ route('register') }}" class="font-semibold text-yellow-300 transition hover:text-yellow-200">
                                    Creer mon compte
                                </a>
                                <a href="{{ route('contact.index') }}" class="text-slate-400 transition hover:text-white">
                                    Besoin d aide ? Contactez-nous
                                </a>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>

    <script>
        function applyTheme(theme) {
            const isLight = theme === 'light';
            document.body.classList.toggle('light-theme', isLight);

            const icon = document.getElementById('themeToggleIcon');
            const label = document.getElementById('themeToggleLabel');

            if (icon) {
                icon.className = isLight ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
            }

            if (label) {
                label.textContent = isLight ? 'Mode sombre' : 'Mode clair';
            }
        }

        function toggleThemeMode() {
            const nextTheme = document.body.classList.contains('light-theme') ? 'dark' : 'light';
            localStorage.setItem('ae-auth-theme', nextTheme);
            applyTheme(nextTheme);
        }

        function togglePassword(id) {
            const input = document.getElementById(id);
            const icon = input.parentElement.querySelector('.input-action i');

            if (!input || !icon) {
                return;
            }

            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            icon.classList.toggle('fa-eye', !isHidden);
            icon.classList.toggle('fa-eye-slash', isHidden);
        }

        const canvas = document.getElementById('networkCanvas');
        const ctx = canvas.getContext('2d');
        let particles = [];

        function initCanvas() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
            particles = [];

            const particleCount = Math.min(72, Math.floor(window.innerWidth / 22));
            for (let i = 0; i < particleCount; i++) {
                particles.push({
                    x: Math.random() * canvas.width,
                    y: Math.random() * canvas.height,
                    vx: (Math.random() - 0.5) * 0.26,
                    vy: (Math.random() - 0.5) * 0.26,
                    r: Math.random() * 1.8 + 0.4,
                });
            }
        }

        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            particles.forEach((particle, index) => {
                particle.x += particle.vx;
                particle.y += particle.vy;

                if (particle.x < 0 || particle.x > canvas.width) {
                    particle.vx *= -1;
                }

                if (particle.y < 0 || particle.y > canvas.height) {
                    particle.vy *= -1;
                }

                ctx.fillStyle = 'rgba(247, 183, 49, 0.72)';
                ctx.beginPath();
                ctx.arc(particle.x, particle.y, particle.r, 0, Math.PI * 2);
                ctx.fill();

                for (let j = index + 1; j < particles.length; j++) {
                    const next = particles[j];
                    const dx = particle.x - next.x;
                    const dy = particle.y - next.y;
                    const distance = Math.sqrt(dx * dx + dy * dy);

                    if (distance < 130) {
                        ctx.strokeStyle = `rgba(255, 213, 122, ${(1 - distance / 130) * 0.24})`;
                        ctx.lineWidth = 0.9;
                        ctx.beginPath();
                        ctx.moveTo(particle.x, particle.y);
                        ctx.lineTo(next.x, next.y);
                        ctx.stroke();
                    }
                }
            });

            requestAnimationFrame(animate);
        }

        window.addEventListener('resize', initCanvas);
        document.getElementById('themeToggle')?.addEventListener('click', toggleThemeMode);

        const savedTheme = localStorage.getItem('ae-auth-theme');
        applyTheme(savedTheme === 'light' ? 'light' : 'dark');
        initCanvas();
        animate();
    </script>
</body>
</html>
