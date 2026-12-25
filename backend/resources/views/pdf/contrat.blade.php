<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <title>{{ __('pdf.contrat_title') }} - #{{ $contrat->reference }}</title>

    @php
        $dateEmission = now()->format('d/m/Y');
        $dateNaissance = $contrat->client->date_naissance
            ? \Carbon\Carbon::parse($contrat->client->date_naissance)->format('d/m/Y')
            : '—';
        $dateDebut = \Carbon\Carbon::parse($contrat->date_debut)->format('d/m/Y');
        $dateFin = \Carbon\Carbon::parse($contrat->date_fin)->format('d/m/Y');
        $montantJournalier = number_format($contrat->tarif_journalier, 0, ',', ' ') . ' FCFA';
        $montantTotal = number_format($contrat->montant_total, 0, ',', ' ') . ' FCFA';
    @endphp

    <style>
        @page {
            margin: 24px;
        }

        :root {
            --navy: #11284f;
            --blue: #1f5fbf;
            --sky: #eaf2ff;
            --gold: #d4a642;
            --ink: #1f2937;
            --muted: #667085;
            --line: #d9e2f1;
            --panel: #f8fbff;
            --white: #ffffff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: DejaVu Sans, Arial, sans-serif;
            color: var(--ink);
            font-size: 10.5pt;
            line-height: 1.55;
            background: #f3f6fb;
        }

        .page {
            padding: 28px;
            border: 1px solid var(--line);
            border-top: 10px solid var(--navy);
            background: var(--white);
        }

        .topbar {
            margin-bottom: 22px;
            padding-bottom: 18px;
            border-bottom: 1px solid var(--line);
        }

        .brand,
        .meta-box {
            display: inline-block;
            vertical-align: top;
        }

        .brand {
            width: 63%;
        }

        .meta-box {
            width: 35%;
            margin-left: 2%;
            padding: 14px 16px;
            border: 1px solid var(--line);
            border-radius: 12px;
            background: var(--panel);
        }

        .eyebrow {
            margin-bottom: 8px;
            color: var(--blue);
            font-size: 9pt;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .brand-name {
            margin: 0 0 6px;
            color: var(--navy);
            font-size: 24pt;
            font-weight: 800;
            line-height: 1.1;
        }

        .subtitle {
            margin: 0 0 10px;
            color: var(--gold);
            font-size: 10.5pt;
            font-weight: 700;
        }

        .contact {
            color: var(--muted);
            font-size: 9.5pt;
            line-height: 1.5;
        }

        .doc-label {
            color: var(--muted);
            font-size: 8.5pt;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .doc-title {
            margin: 6px 0 12px;
            color: var(--navy);
            font-size: 15pt;
            font-weight: 800;
            line-height: 1.3;
        }

        .meta-item {
            margin-bottom: 8px;
            color: var(--muted);
            font-size: 9.3pt;
        }

        .meta-item strong {
            color: var(--ink);
        }

        .hero {
            margin-bottom: 22px;
            padding: 18px 20px;
            border: 1px solid #dbe7fb;
            border-radius: 14px;
            background: #f3f8ff;
        }

        .hero-title {
            margin: 0 0 8px;
            color: var(--navy);
            font-size: 13.5pt;
            font-weight: 800;
        }

        .hero-copy {
            margin: 0;
            color: var(--muted);
            font-size: 9.7pt;
        }

        .hero-divider {
            margin: 14px 0;
            border-top: 1px solid var(--line);
        }

        .hero-stats {
            width: 100%;
            border-collapse: collapse;
        }

        .hero-stats td {
            width: 33.33%;
            vertical-align: top;
            padding-right: 14px;
        }

        .stat-label {
            color: var(--muted);
            font-size: 8.4pt;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .stat-value {
            margin-top: 4px;
            color: var(--navy);
            font-size: 11.2pt;
            font-weight: 700;
        }

        .section {
            margin-bottom: 18px;
            border: 1px solid var(--line);
            border-radius: 14px;
            overflow: hidden;
            background: var(--white);
        }

        .section-head {
            padding: 11px 16px;
            background: #f4f8ff;
            border-bottom: 1px solid var(--line);
        }

        .section-kicker {
            color: var(--blue);
            font-size: 8.3pt;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
        }

        .section-title {
            margin-top: 4px;
            color: var(--navy);
            font-size: 11.6pt;
            font-weight: 800;
        }

        .details {
            width: 100%;
            border-collapse: collapse;
        }

        .details tr:last-child td {
            border-bottom: none;
        }

        .details td {
            padding: 11px 16px;
            border-bottom: 1px solid #edf2fa;
            vertical-align: top;
        }

        .details .label {
            width: 38%;
            color: var(--muted);
            font-size: 9.4pt;
            font-weight: 700;
        }

        .details .value {
            color: var(--ink);
            font-size: 9.8pt;
            font-weight: 600;
        }

        .summary {
            margin: 22px 0 16px;
            padding: 16px 18px;
            border: 1px solid #d9e7ff;
            border-radius: 14px;
            background: #fbfdff;
        }

        .summary-left,
        .summary-right {
            display: inline-block;
            vertical-align: middle;
        }

        .summary-left {
            width: 60%;
        }

        .summary-right {
            width: 38%;
            margin-left: 2%;
            text-align: right;
        }

        .summary-label {
            color: var(--muted);
            font-size: 8.5pt;
            text-transform: uppercase;
            letter-spacing: 1.2px;
        }

        .summary-range {
            margin-top: 5px;
            color: var(--navy);
            font-size: 12pt;
            font-weight: 800;
        }

        .summary-note {
            margin-top: 6px;
            color: var(--muted);
            font-size: 9.2pt;
        }

        .amount-box {
            display: inline-block;
            min-width: 210px;
            padding: 14px 18px;
            border-radius: 14px;
            background: var(--navy);
            color: var(--white);
            text-align: left;
        }

        .amount-box .amount-label {
            font-size: 8.6pt;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            opacity: 0.9;
        }

        .amount-box .amount-value {
            margin-top: 6px;
            font-size: 18pt;
            font-weight: 800;
            line-height: 1.2;
        }

        .notice {
            margin-bottom: 20px;
            padding: 14px 16px;
            border-left: 4px solid var(--gold);
            border-radius: 10px;
            background: #fffaf0;
            color: #6b5a2a;
            font-size: 9.2pt;
        }

        .signatures {
            width: 100%;
            border-collapse: separate;
            border-spacing: 14px 0;
            margin: 8px -14px 0;
        }

        .signatures td {
            width: 50%;
            padding: 18px 18px 16px;
            border: 1px solid var(--line);
            border-radius: 14px;
            background: #fcfdff;
            vertical-align: top;
        }

        .signature-role {
            color: var(--muted);
            font-size: 8.7pt;
            text-transform: uppercase;
            letter-spacing: 1.2px;
        }

        .signature-name {
            margin-top: 8px;
            color: var(--navy);
            font-size: 11pt;
            font-weight: 800;
        }

        .signature-line {
            margin-top: 52px;
            border-top: 1px solid #b8c6df;
            padding-top: 8px;
            color: var(--muted);
            font-size: 8.8pt;
        }

        .footer {
            margin-top: 20px;
            padding-top: 14px;
            border-top: 1px solid var(--line);
            color: var(--muted);
            font-size: 8.7pt;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="topbar">
            <div class="brand">
                <div class="eyebrow">Document officiel</div>
                <h1 class="brand-name">AUTO ECOLE FAGARU</h1>
                <p class="subtitle">{!! __('pdf.subtitle') !!}</p>
                <div class="contact">{!! __('pdf.contact_info') !!}</div>
            </div>

            <div class="meta-box">
                <div class="doc-label">{{ __('pdf.contrat') }}</div>
                <div class="doc-title">{{ __('pdf.contrat_title') }}</div>
                <div class="meta-item">{{ __('pdf.reference') }} : <strong>{{ $contrat->reference }}</strong></div>
                <div class="meta-item">{{ __('pdf.emis_le') }} : <strong>{{ $dateEmission }}</strong></div>
                <div class="meta-item">{{ __('pdf.type_contrat') }} : <strong>{{ ucfirst($contrat->type_contrat) }}</strong></div>
            </div>
        </div>

        <div class="hero">
            <p class="hero-title">{{ __('pdf.contrat_title') }}</p>
            <p class="hero-copy">{{ __('pdf.footer') }}</p>

            <div class="hero-divider"></div>

            <table class="hero-stats">
                <tr>
                    <td>
                        <div class="stat-label">{{ __('pdf.client') }}</div>
                        <div class="stat-value">{{ $contrat->client->nom }}</div>
                    </td>
                    <td>
                        <div class="stat-label">{{ __('pdf.vehicule') }}</div>
                        <div class="stat-value">{{ $contrat->voiture->marque }} {{ $contrat->voiture->modele }}</div>
                    </td>
                    <td>
                        <div class="stat-label">{{ __('pdf.duree') }}</div>
                        <div class="stat-value">{{ $contrat->jours }} {{ __('pdf.jour_s') }}</div>
                    </td>
                </tr>
            </table>
        </div>

        <div class="section">
            <div class="section-head">
                <div class="section-kicker">Identite</div>
                <div class="section-title">{{ __('pdf.client') }}</div>
            </div>

            <table class="details">
                <tr>
                    <td class="label">{{ __('pdf.nom') }}</td>
                    <td class="value">{{ $contrat->client->nom }}</td>
                </tr>
                <tr>
                    <td class="label">{{ __('pdf.date_lieu_naissance') }}</td>
                    <td class="value">{{ $dateNaissance }} à {{ $contrat->client->lieu_naissance ?? '—' }}</td>
                </tr>
                <tr>
                    <td class="label">{{ __('pdf.piece_identite') }}</td>
                    <td class="value">{{ $contrat->client->piece_identite }}</td>
                </tr>
                <tr>
                    <td class="label">{{ __('pdf.email') }}</td>
                    <td class="value">{{ $contrat->client->email }}</td>
                </tr>
                @if($contrat->client->telephone)
                    <tr>
                        <td class="label">{{ __('pdf.telephone') }}</td>
                        <td class="value">{{ $contrat->client->telephone }}</td>
                    </tr>
                @endif
            </table>
        </div>

        <div class="section">
            <div class="section-head">
                <div class="section-kicker">Vehicule</div>
                <div class="section-title">{{ __('pdf.vehicule') }}</div>
            </div>

            <table class="details">
                <tr>
                    <td class="label">{{ __('pdf.marque_modele') }}</td>
                    <td class="value">{{ $contrat->voiture->marque }} {{ $contrat->voiture->modele }}</td>
                </tr>
                <tr>
                    <td class="label">{{ __('pdf.immatriculation') }}</td>
                    <td class="value">{{ $contrat->voiture->immatriculation }}</td>
                </tr>
                <tr>
                    <td class="label">{{ __('pdf.couleur') }}</td>
                    <td class="value">{{ $contrat->voiture->couleur ?? '—' }}</td>
                </tr>
                <tr>
                    <td class="label">{{ __('pdf.carburant') }}</td>
                    <td class="value">{{ ucfirst($contrat->voiture->carburant ?? '—') }}</td>
                </tr>
                <tr>
                    <td class="label">{{ __('pdf.transmission') }}</td>
                    <td class="value">{{ ucfirst($contrat->voiture->transmission ?? '—') }}</td>
                </tr>
                <tr>
                    <td class="label">{{ __('pdf.statut_depart') }}</td>
                    <td class="value">Louée</td>
                </tr>
            </table>
        </div>

        <div class="section">
            <div class="section-head">
                <div class="section-kicker">Conditions</div>
                <div class="section-title">{{ __('pdf.contrat') }}</div>
            </div>

            <table class="details">
                <tr>
                    <td class="label">{{ __('pdf.date_debut') }}</td>
                    <td class="value">{{ $dateDebut }}</td>
                </tr>
                <tr>
                    <td class="label">{{ __('pdf.date_fin') }}</td>
                    <td class="value">{{ $dateFin }}</td>
                </tr>
                <tr>
                    <td class="label">{{ __('pdf.duree') }}</td>
                    <td class="value">{{ $contrat->jours }} {{ __('pdf.jour_s') }}</td>
                </tr>
                <tr>
                    <td class="label">{{ __('pdf.tarif_journalier') }}</td>
                    <td class="value">{{ $montantJournalier }}</td>
                </tr>
                <tr>
                    <td class="label">{{ __('pdf.type_contrat') }}</td>
                    <td class="value">{{ ucfirst($contrat->type_contrat) }}</td>
                </tr>
            </table>
        </div>

        <div class="summary">
            <div class="summary-left">
                <div class="summary-label">{{ __('pdf.periode_conditions') }}</div>
                <div class="summary-range">{{ $dateDebut }} au {{ $dateFin }}</div>
                <div class="summary-note">{{ __('pdf.tarif_journalier') }} : {{ $montantJournalier }}</div>
            </div>

            <div class="summary-right">
                <div class="amount-box">
                    <div class="amount-label">{{ __('pdf.total_a_payer') }}</div>
                    <div class="amount-value">{{ $montantTotal }}</div>
                </div>
            </div>
        </div>

        <div class="notice">
            {{ __('pdf.footer') }}
        </div>

        <table class="signatures">
            <tr>
                <td>
                    <div class="signature-role">{{ __('pdf.cachet_signature') }}</div>
                    <div class="signature-name">AE-FAGARU</div>
                    <div class="signature-line">Nom, cachet et validation</div>
                </td>
                <td>
                    <div class="signature-role">{{ __('pdf.signature_client') }}</div>
                    <div class="signature-name">{{ $contrat->client->nom }}</div>
                    <div class="signature-line">Nom, date et signature</div>
                </td>
            </tr>
        </table>

        <div class="footer">
            {{ __('pdf.reference') }} : {{ $contrat->reference }} |
            {{ __('pdf.emis_le') }} : {{ $dateEmission }}<br>
            © {{ now()->year }} AE-FAGARU
        </div>
    </div>
</body>
</html>
