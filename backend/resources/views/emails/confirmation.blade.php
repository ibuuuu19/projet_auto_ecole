@php
    $logoPath = public_path('images/logo_fagaru.png');
    $logoCid = isset($message) && file_exists($logoPath) ? $message->embed($logoPath) : null;
    $dateDebut = \Carbon\Carbon::parse($contrat->date_debut)->translatedFormat('d M Y');
    $dateFin = \Carbon\Carbon::parse($contrat->date_fin)->translatedFormat('d M Y');
    $montantTotal = number_format($contrat->montant_total, 0, ',', ' ');
    $telephone = $client->telephone ?: 'Non renseigné';
    $supportEmail = config('mail.from.address');
    $appName = config('mail.from.name') ?: config('app.name', 'Fagaru');
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation de contrat</title>
</head>
<body style="margin:0; padding:0; background-color:#eef2f7; font-family:Arial, Helvetica, sans-serif; color:#10233f;">
    <div style="display:none; max-height:0; overflow:hidden; opacity:0;">
        Votre contrat {{ $contrat->reference }} est prêt. Retrouvez le document PDF joint à cet email.
    </div>

    <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="background-color:#eef2f7; margin:0; padding:24px 0;">
        <tr>
            <td align="center">
                <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="max-width:680px; margin:0 auto;">
                    <tr>
                        <td style="padding:0 16px;">
                            <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="background:linear-gradient(135deg, #0f2747 0%, #163a63 55%, #c8922e 100%); border-radius:24px 24px 0 0;">
                                <tr>
                                    <td style="padding:32px 32px 24px; text-align:center;">
                                        @if ($logoCid)
                                            <img src="{{ $logoCid }}" alt="{{ $appName }}" style="width:120px; max-width:120px; height:auto; display:block; margin:0 auto 18px; background:#ffffff; border-radius:18px; padding:10px 14px;">
                                        @endif
                                        <div style="display:inline-block; padding:6px 14px; border-radius:999px; background:rgba(255,255,255,0.14); color:#f8fafc; font-size:12px; letter-spacing:0.08em; text-transform:uppercase;">
                                            Contrat confirme
                                        </div>
                                        <h1 style="margin:18px 0 10px; font-size:30px; line-height:1.2; color:#ffffff; font-weight:700;">
                                            Votre contrat est prêt
                                        </h1>
                                        <p style="margin:0; font-size:16px; line-height:1.7; color:rgba(255,255,255,0.88);">
                                            Bonjour {{ $client->nom }}, nous vous remercions pour votre confiance. Votre contrat de location a bien été prepare et le document PDF est joint a ce message.
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="background:#ffffff; border-radius:0 0 24px 24px; box-shadow:0 18px 40px rgba(15, 39, 71, 0.12);">
                                <tr>
                                    <td style="padding:32px;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="margin-bottom:24px;">
                                            <tr>
                                                <td style="padding:0 0 18px; border-bottom:1px solid #e5eaf1;">
                                                    <p style="margin:0 0 8px; font-size:13px; color:#6b7b93; text-transform:uppercase; letter-spacing:0.08em;">
                                                        Reference contrat
                                                    </p>
                                                    <p style="margin:0; font-size:28px; line-height:1.2; font-weight:700; color:#10233f;">
                                                        {{ $contrat->reference }}
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>

                                        <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="border-collapse:separate; border-spacing:0 12px; margin-bottom:24px;">
                                            <tr>
                                                <td width="50%" style="padding:18px 20px; background:#f8fafc; border:1px solid #e5eaf1; border-radius:16px; vertical-align:top;">
                                                    <p style="margin:0 0 6px; font-size:12px; color:#6b7b93; text-transform:uppercase; letter-spacing:0.08em;">Vehicule</p>
                                                    <p style="margin:0; font-size:18px; line-height:1.5; font-weight:700; color:#10233f;">
                                                        {{ $voiture->marque }} {{ $voiture->modele }}
                                                    </p>
                                                </td>
                                                <td width="50%" style="padding:18px 20px; background:#f8fafc; border:1px solid #e5eaf1; border-radius:16px; vertical-align:top;">
                                                    <p style="margin:0 0 6px; font-size:12px; color:#6b7b93; text-transform:uppercase; letter-spacing:0.08em;">Montant total</p>
                                                    <p style="margin:0; font-size:18px; line-height:1.5; font-weight:700; color:#c8922e;">
                                                        {{ $montantTotal }} FCFA
                                                    </p>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td width="50%" style="padding:18px 20px; background:#f8fafc; border:1px solid #e5eaf1; border-radius:16px; vertical-align:top;">
                                                    <p style="margin:0 0 6px; font-size:12px; color:#6b7b93; text-transform:uppercase; letter-spacing:0.08em;">Date de debut</p>
                                                    <p style="margin:0; font-size:17px; line-height:1.5; font-weight:600; color:#10233f;">
                                                        {{ $dateDebut }}
                                                    </p>
                                                </td>
                                                <td width="50%" style="padding:18px 20px; background:#f8fafc; border:1px solid #e5eaf1; border-radius:16px; vertical-align:top;">
                                                    <p style="margin:0 0 6px; font-size:12px; color:#6b7b93; text-transform:uppercase; letter-spacing:0.08em;">Date de fin</p>
                                                    <p style="margin:0; font-size:17px; line-height:1.5; font-weight:600; color:#10233f;">
                                                        {{ $dateFin }}
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>

                                        <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="margin-bottom:24px; background:#fff9ef; border:1px solid #f3dfb0; border-radius:18px;">
                                            <tr>
                                                <td style="padding:20px 22px;">
                                                    <p style="margin:0 0 10px; font-size:18px; line-height:1.4; font-weight:700; color:#8e6616;">
                                                        Document joint
                                                    </p>
                                                    <p style="margin:0; font-size:15px; line-height:1.7; color:#5d4a22;">
                                                        Le contrat complet est joint a cet email au format PDF pour consultation, partage et archivage.
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>

                                        <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="margin-bottom:24px; background:#f8fafc; border:1px solid #e5eaf1; border-radius:18px;">
                                            <tr>
                                                <td style="padding:22px;">
                                                    <p style="margin:0 0 12px; font-size:18px; line-height:1.4; font-weight:700; color:#10233f;">
                                                        Coordonnees client
                                                    </p>
                                                    <p style="margin:0 0 8px; font-size:15px; line-height:1.6; color:#334155;">
                                                        <strong>Nom :</strong> {{ $client->nom }}
                                                    </p>
                                                    <p style="margin:0 0 8px; font-size:15px; line-height:1.6; color:#334155;">
                                                        <strong>Email :</strong> {{ $client->email }}
                                                    </p>
                                                    <p style="margin:0; font-size:15px; line-height:1.6; color:#334155;">
                                                        <strong>Telephone :</strong> {{ $telephone }}
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>

                                        <p style="margin:0 0 12px; font-size:15px; line-height:1.8; color:#334155;">
                                            Pour toute question relative a votre contrat, vous pouvez simplement repondre a ce message ou nous contacter a l'adresse
                                            <a href="mailto:{{ $supportEmail }}" style="color:#0f4c81; text-decoration:none; font-weight:700;">{{ $supportEmail }}</a>.
                                        </p>
                                        <p style="margin:0; font-size:15px; line-height:1.8; color:#334155;">
                                            Merci pour votre confiance,<br>
                                            <span style="font-weight:700; color:#10233f;">L'equipe {{ $appName }}</span>
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:18px 0 0; padding:0 8px; text-align:center; font-size:12px; line-height:1.6; color:#7c8aa5;">
                                Cet email a ete envoye automatiquement par {{ $appName }}. Merci de conserver le PDF joint pour vos archives.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
