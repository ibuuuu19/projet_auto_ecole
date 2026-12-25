<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Creez votre compte AE-FAGARU pour rejoindre une auto-ecole professionnelle, moderne et rassurante.">
    <title>Inscription premium | AE-FAGARU</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Plus+Jakarta+Sans:wght@500;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-1: #07111f;
            --bg-2: #0e1c31;
            --panel: rgba(7, 17, 31, 0.74);
            --line: rgba(255, 255, 255, 0.1);
            --text: #f8fafc;
            --muted: #94a3b8;
            --accent: #f7b731;
            --accent-strong: #ffe39a;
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
                radial-gradient(circle at 10% 14%, rgba(247, 183, 49, 0.18), transparent 28%),
                radial-gradient(circle at 85% 20%, rgba(14, 165, 233, 0.12), transparent 24%),
                radial-gradient(circle at 70% 90%, rgba(14, 116, 144, 0.14), transparent 26%),
                linear-gradient(145deg, var(--bg-1) 0%, #0d1d33 46%, #182a44 100%);
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
            background-size: 74px 74px;
            mask-image: radial-gradient(circle at center, black 30%, transparent 88%);
            opacity: 0.22;
            pointer-events: none;
        }

        .orb {
            position: fixed;
            border-radius: 999px;
            filter: blur(105px);
            pointer-events: none;
            opacity: 0.2;
            z-index: 0;
            animation: drift 13s ease-in-out infinite;
        }

        .orb-1 {
            width: 330px;
            height: 330px;
            top: -80px;
            left: -100px;
            background: rgba(247, 183, 49, 0.58);
        }

        .orb-2 {
            width: 360px;
            height: 360px;
            right: -120px;
            top: 18%;
            background: rgba(56, 189, 248, 0.22);
            animation-direction: reverse;
        }

        .orb-3 {
            width: 300px;
            height: 300px;
            bottom: -120px;
            left: 32%;
            background: rgba(168, 85, 247, 0.18);
        }

        @keyframes drift {
            0%, 100% { transform: translate3d(0, 0, 0); }
            50% { transform: translate3d(0, -20px, 0); }
        }

        canvas {
            position: fixed !important;
            inset: 0 !important;
            z-index: 0 !important;
            opacity: 0.34 !important;
            pointer-events: none;
        }

        .shell {
            position: relative;
            z-index: 2;
        }

        .auth-card {
            background: rgba(6, 14, 25, 0.74);
            backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.34);
        }

        .brand-panel {
            background:
                linear-gradient(180deg, rgba(255,255,255,0.03), rgba(255,255,255,0.01)),
                linear-gradient(145deg, rgba(247, 183, 49, 0.12), rgba(56, 189, 248, 0.08) 54%, rgba(255,255,255,0.02));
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

        .glass-box,
        .step-card,
        .proof-card {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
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
            border: 1px solid rgba(255,255,255,0.08);
            background: rgba(255,255,255,0.04);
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
            background: rgba(255,255,255,0.06);
        }

        .input-group:focus-within .input-icon,
        .input-group:focus-within .input-action {
            color: #ffe39a;
        }

        .password-meter {
            height: 6px;
            overflow: hidden;
            border-radius: 999px;
            background: rgba(255,255,255,0.08);
        }

        .password-bar {
            height: 100%;
            width: 0;
            border-radius: 999px;
            transition: width 0.25s ease, background 0.25s ease;
        }

        .password-bar.weak {
            width: 30%;
            background: linear-gradient(90deg, #ef4444, #fb7185);
        }

        .password-bar.fair {
            width: 55%;
            background: linear-gradient(90deg, #f59e0b, #fbbf24);
        }

        .password-bar.good {
            width: 78%;
            background: linear-gradient(90deg, #38bdf8, #60a5fa);
        }

        .password-bar.strong {
            width: 100%;
            background: linear-gradient(90deg, #22c55e, #4ade80);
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
            flex-shrink: 0;
            margin-top: 0.2rem;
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
        }

        .alert-error {
            background: rgba(248, 113, 113, 0.1);
            border: 1px solid rgba(248, 113, 113, 0.2);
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

        body.light-theme {
            color: #0f172a;
            background:
                radial-gradient(circle at 10% 14%, rgba(247, 183, 49, 0.16), transparent 28%),
                radial-gradient(circle at 85% 20%, rgba(14, 165, 233, 0.1), transparent 24%),
                radial-gradient(circle at 70% 90%, rgba(14, 116, 144, 0.08), transparent 26%),
                linear-gradient(145deg, #f7f1e2 0%, #ece4d4 46%, #e2d7c5 100%);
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
        body.light-theme .auth-card .glass-box,
        body.light-theme .auth-card .step-card,
        body.light-theme .auth-card .proof-card {
            background: rgba(255, 252, 245, 0.84);
            border-color: rgba(15, 23, 42, 0.08);
            box-shadow: 0 24px 60px rgba(56, 40, 10, 0.08);
        }

        body.light-theme .brand-panel {
            background:
                linear-gradient(180deg, rgba(255,255,255,0.75), rgba(255,255,255,0.55)),
                linear-gradient(145deg, rgba(247, 183, 49, 0.12), rgba(56, 189, 248, 0.05) 54%, rgba(255,255,255,0.4));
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
        $highlights = [
            ['icon' => 'fa-user-graduate', 'title' => 'Encadrement professionnel', 'text' => 'Un accompagnement structure pour vous aider a progresser avec confiance.'],
            ['icon' => 'fa-road', 'title' => 'Parcours clair et motive', 'text' => 'Vos etapes sont plus lisibles, mieux organisees et plus rassurantes.'],
            ['icon' => 'fa-credit-card', 'title' => 'Experience moderne', 'text' => 'Inscription simple, suivi pratique et relation plus fluide avec l equipe.'],
        ];

        $steps = [
            ['step' => '01', 'title' => 'Creer votre compte', 'text' => 'Commencez en moins de deux minutes avec vos informations essentielles.'],
            ['step' => '02', 'title' => 'Structurer votre dossier', 'text' => 'Centralisez vos coordonnees et avancez dans de meilleures conditions.'],
            ['step' => '03', 'title' => 'Entrer dans le parcours', 'text' => 'Accedez a une experience plus serieuse, plus lisible et plus engageante.'],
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

    <main class="shell min-h-screen px-4 py-6 sm:px-6 lg:px-8 lg:py-10">
        <div class="mx-auto flex min-h-[calc(100vh-3rem)] max-w-7xl items-center justify-center">
            <div class="auth-card grid w-full overflow-hidden rounded-[2rem] lg:grid-cols-[1.04fr_0.96fr]">
                <section class="brand-panel relative hidden overflow-hidden p-10 lg:flex lg:flex-col lg:justify-between xl:p-14">
                    <div class="absolute inset-0">
                        <div class="absolute -top-14 right-10 h-40 w-40 rounded-full bg-yellow-400/16 blur-3xl"></div>
                        <div class="absolute bottom-10 left-6 h-52 w-52 rounded-full bg-sky-400/12 blur-3xl"></div>
                    </div>

                    <div class="relative z-10 space-y-10">
                        <div class="fade-up delay-1 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-4">
                                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-white/10 p-2 ring-1 ring-white/10">
                                    <img src="{{ asset('images/logo_fagaru.png') }}" alt="AE-FAGARU" class="h-full w-full rounded-xl object-cover">
                                </div>
                                <div>
                                    <p class="text-sm uppercase tracking-[0.35em] text-slate-400">Inscription client</p>
                                    <p class="display-title text-2xl font-extrabold text-white">AE-FAGARU</p>
                                </div>
                            </div>
                            <span class="pill">
                                <i class="fa-solid fa-circle-check"></i>
                                Demarrage premium
                            </span>
                        </div>

                        <div class="fade-up delay-2 max-w-2xl">
                            <p class="mb-5 text-sm font-semibold uppercase tracking-[0.35em] text-slate-400">Rejoindre l auto-ecole</p>
                            <h1 class="display-title text-5xl font-extrabold leading-[1.02] text-white xl:text-6xl">
                                Offrez-vous une inscription
                                <span class="text-gradient">plus pro, plus rassurante et plus engageante.</span>
                            </h1>
                            <p class="mt-6 max-w-xl text-lg leading-8 text-slate-300">
                                Creez votre compte et entrez dans une experience qui valorise le serieux, la pedagogie et la qualite de relation des le premier contact.
                            </p>
                        </div>

                        <div class="fade-up delay-3 grid gap-4">
                            @foreach($highlights as $highlight)
                                <div class="glass-box rounded-2xl p-5">
                                    <div class="flex items-start gap-4">
                                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-yellow-400/10 text-yellow-300 ring-1 ring-yellow-300/20">
                                            <i class="fa-solid {{ $highlight['icon'] }}"></i>
                                        </div>
                                        <div>
                                            <h2 class="text-lg font-bold text-white">{{ $highlight['title'] }}</h2>
                                            <p class="mt-1 text-sm leading-6 text-slate-300">{{ $highlight['text'] }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="fade-up delay-4 grid gap-4 md:grid-cols-3">
                            @foreach($steps as $step)
                                <div class="step-card rounded-2xl p-5">
                                    <div class="display-title text-2xl font-extrabold text-yellow-300">{{ $step['step'] }}</div>
                                    <h3 class="mt-4 text-base font-bold text-white">{{ $step['title'] }}</h3>
                                    <p class="mt-2 text-sm leading-6 text-slate-300">{{ $step['text'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="proof-card relative z-10 mt-10 rounded-3xl p-6">
                        <div class="grid gap-5 sm:grid-cols-3">
                            <div>
                                <div class="display-title text-3xl font-extrabold text-white">1200+</div>
                                <div class="mt-1 text-sm text-slate-400">visiteurs et eleves engages</div>
                            </div>
                            <div>
                                <div class="display-title text-3xl font-extrabold text-white">2 min</div>
                                <div class="mt-1 text-sm text-slate-400">pour ouvrir votre espace</div>
                            </div>
                            <div>
                                <div class="display-title text-3xl font-extrabold text-white">1 espace</div>
                                <div class="mt-1 text-sm text-slate-400">pour mieux demarrer</div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="relative flex flex-col justify-center bg-[rgba(255,255,255,0.02)] px-5 py-8 sm:px-8 lg:px-10 xl:px-14">
                    <div class="mx-auto w-full max-w-xl">
                        <div class="mb-8 rounded-[1.75rem] border border-white/10 bg-white/5 p-5 lg:hidden">
                            <div class="flex items-center gap-3">
                                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white/10 p-2">
                                    <img src="{{ asset('images/logo_fagaru.png') }}" alt="AE-FAGARU" class="h-full w-full rounded-xl object-cover">
                                </div>
                                <div>
                                    <p class="display-title text-xl font-extrabold text-white">AE-FAGARU</p>
                                    <p class="text-sm text-slate-400">Une inscription moderne et rassurante</p>
                                </div>
                            </div>
                            <p class="mt-4 text-sm leading-6 text-slate-300">
                                Rejoignez une experience plus claire, plus professionnelle et plus attractive des les premiers instants.
                            </p>
                        </div>

                        <span class="pill fade-up delay-1">
                            <i class="fa-solid fa-user-plus"></i>
                            Ouverture de compte
                        </span>

                        <div class="mt-6 fade-up delay-2">
                            <h2 class="display-title text-4xl font-extrabold text-white sm:text-5xl">Creez votre espace AE-FAGARU</h2>
                            <p class="mt-4 max-w-lg text-base leading-7 text-slate-300 sm:text-lg">
                                Rejoignez une auto-ecole qui soigne son image, son accompagnement et l experience de ses visiteurs pour inspirer confiance des le premier clic.
                            </p>
                        </div>

                        <div class="mt-6 grid gap-3 sm:grid-cols-3 fade-up delay-2">
                            <div class="glass-box rounded-2xl px-4 py-3 text-sm">
                                <div class="font-semibold text-white">Rapide</div>
                                <div class="mt-1 text-slate-400">Inscription en quelques etapes</div>
                            </div>
                            <div class="glass-box rounded-2xl px-4 py-3 text-sm">
                                <div class="font-semibold text-white">Serieuse</div>
                                <div class="mt-1 text-slate-400">Image de confiance et suivi cadre</div>
                            </div>
                            <div class="glass-box rounded-2xl px-4 py-3 text-sm">
                                <div class="font-semibold text-white">Attractive</div>
                                <div class="mt-1 text-slate-400">Message plus clair pour vos visiteurs</div>
                            </div>
                        </div>

                        @if ($errors->any())
                            <div class="alert-box alert-error mt-8 fade-up delay-3">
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

                        <form method="POST" action="{{ route('register.store') }}" class="mt-8 space-y-5 fade-up delay-4">
                            @csrf

                            <div>
                                <label for="name" class="mb-2 block text-sm font-semibold text-slate-200">Nom complet</label>
                                <div class="input-group">
                                    <input
                                        type="text"
                                        name="name"
                                        id="name"
                                        value="{{ old('name') }}"
                                        required
                                        autocomplete="name"
                                        placeholder="Votre nom complet"
                                        class="input-field @error('name') border-red-400/60 @enderror"
                                    >
                                    <span class="input-icon"><i class="fa-regular fa-user"></i></span>
                                </div>
                            </div>

                            <div>
                                <label for="email" class="mb-2 block text-sm font-semibold text-slate-200">Adresse email</label>
                                <div class="input-group">
                                    <input
                                        type="email"
                                        name="email"
                                        id="email"
                                        value="{{ old('email') }}"
                                        required
                                        autocomplete="email"
                                        placeholder="exemple@client.com"
                                        class="input-field @error('email') border-red-400/60 @enderror"
                                    >
                                    <span class="input-icon"><i class="fa-regular fa-envelope"></i></span>
                                </div>
                            </div>

                            <div>
                                <label for="password" class="mb-2 block text-sm font-semibold text-slate-200">Mot de passe</label>
                                <div class="input-group">
                                    <input
                                        type="password"
                                        name="password"
                                        id="password"
                                        required
                                        autocomplete="new-password"
                                        placeholder="Choisissez un mot de passe fort"
                                        oninput="checkPasswordStrength()"
                                        class="input-field @error('password') border-red-400/60 @enderror"
                                    >
                                    <span class="input-icon"><i class="fa-solid fa-key"></i></span>
                                    <span class="input-action" onclick="togglePassword('password')" title="Afficher ou masquer le mot de passe">
                                        <i class="fa-regular fa-eye"></i>
                                    </span>
                                </div>

                                <div class="mt-3 rounded-2xl border border-white/10 bg-white/[0.03] p-4">
                                    <div class="password-meter">
                                        <div id="password-strength-bar" class="password-bar"></div>
                                    </div>
                                    <p id="password-strength-text" class="mt-3 text-sm text-slate-400">
                                        Utilisez au moins 8 caracteres avec majuscule, chiffre et symbole.
                                    </p>
                                </div>
                            </div>

                            <div>
                                <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-200">Confirmation du mot de passe</label>
                                <div class="input-group">
                                    <input
                                        type="password"
                                        name="password_confirmation"
                                        id="password_confirmation"
                                        required
                                        autocomplete="new-password"
                                        placeholder="Confirmez votre mot de passe"
                                        class="input-field"
                                    >
                                    <span class="input-icon"><i class="fa-solid fa-shield-halved"></i></span>
                                    <span class="input-action" onclick="togglePassword('password_confirmation')" title="Afficher ou masquer le mot de passe">
                                        <i class="fa-regular fa-eye"></i>
                                    </span>
                                </div>
                            </div>

                            <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-4">
                                <label class="flex items-start gap-3 text-sm leading-6 text-slate-300">
                                    <input type="checkbox" name="agree" required class="custom-check">
                                    <span>
                                        J accepte les
                                        <a href="{{ route('termes') }}" class="font-semibold text-yellow-300 transition hover:text-yellow-200">conditions d utilisation</a>
                                        et la
                                        <a href="{{ route('politique-confidentialite') }}" class="font-semibold text-yellow-300 transition hover:text-yellow-200">politique de confidentialite</a>.
                                        Vos informations sont traitees avec professionnalisme et discretion.
                                    </span>
                                </label>
                            </div>

                            <button type="submit" class="primary-btn">
                                Creer mon compte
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
                            <p class="font-semibold text-white">Vous avez deja un compte ?</p>
                            <p class="mt-1">
                                Reprenez votre parcours, consultez vos informations et retrouvez votre suivi en quelques secondes.
                            </p>
                            <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <a href="{{ route('login') }}" class="font-semibold text-yellow-300 transition hover:text-yellow-200">
                                    Me connecter
                                </a>
                                <a href="{{ route('contact.index') }}" class="text-slate-400 transition hover:text-white">
                                    Une question avant de rejoindre l auto-ecole ?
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

        function checkPasswordStrength() {
            const password = document.getElementById('password').value;
            const bar = document.getElementById('password-strength-bar');
            const text = document.getElementById('password-strength-text');
            let score = 0;

            if (password.length >= 8) score++;
            if (password.length >= 12) score++;
            if (/[a-z]/.test(password)) score++;
            if (/[A-Z]/.test(password)) score++;
            if (/[0-9]/.test(password)) score++;
            if (/[^A-Za-z0-9]/.test(password)) score++;

            bar.className = 'password-bar';

            if (!password.length) {
                text.textContent = 'Utilisez au moins 8 caracteres avec majuscule, chiffre et symbole.';
                text.className = 'mt-3 text-sm text-slate-400';
                return;
            }

            if (score <= 2) {
                bar.classList.add('weak');
                text.textContent = 'Faible: renforcez-le avec une majuscule, un chiffre et un symbole.';
                text.className = 'mt-3 text-sm text-rose-300';
            } else if (score <= 4) {
                bar.classList.add('fair');
                text.textContent = 'Correct: encore un effort pour mieux proteger votre compte.';
                text.className = 'mt-3 text-sm text-amber-300';
            } else if (score <= 5) {
                bar.classList.add('good');
                text.textContent = 'Bon niveau: votre mot de passe est deja rassurant.';
                text.className = 'mt-3 text-sm text-sky-300';
            } else {
                bar.classList.add('strong');
                text.textContent = 'Excellent: mot de passe fort et recommande.';
                text.className = 'mt-3 text-sm text-emerald-300';
            }
        }

        const canvas = document.getElementById('networkCanvas');
        const ctx = canvas.getContext('2d');
        let particles = [];

        function initCanvas() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
            particles = [];

            const particleCount = Math.min(76, Math.floor(window.innerWidth / 22));
            for (let i = 0; i < particleCount; i++) {
                particles.push({
                    x: Math.random() * canvas.width,
                    y: Math.random() * canvas.height,
                    vx: (Math.random() - 0.5) * 0.24,
                    vy: (Math.random() - 0.5) * 0.24,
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

                ctx.fillStyle = 'rgba(247, 183, 49, 0.68)';
                ctx.beginPath();
                ctx.arc(particle.x, particle.y, particle.r, 0, Math.PI * 2);
                ctx.fill();

                for (let j = index + 1; j < particles.length; j++) {
                    const next = particles[j];
                    const dx = particle.x - next.x;
                    const dy = particle.y - next.y;
                    const distance = Math.sqrt(dx * dx + dy * dy);

                    if (distance < 132) {
                        ctx.strokeStyle = `rgba(255, 213, 122, ${(1 - distance / 132) * 0.22})`;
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
