<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau message de contact</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 40px 20px;
            line-height: 1.6;
        }

        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .email-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 40px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .email-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: pulse 15s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.5; }
            50% { transform: scale(1.2); opacity: 0.8; }
        }

        .email-icon {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            backdrop-filter: blur(10px);
            border: 3px solid rgba(255, 255, 255, 0.3);
            position: relative;
            z-index: 1;
        }

        .email-icon svg {
            width: 40px;
            height: 40px;
            fill: #ffffff;
        }

        .email-header h1 {
            color: #ffffff;
            font-size: 28px;
            font-weight: 800;
            margin: 0;
            position: relative;
            z-index: 1;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .email-header p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 14px;
            margin-top: 8px;
            position: relative;
            z-index: 1;
        }

        .email-body {
            padding: 40px 30px;
        }

        .info-section {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 30px;
            border-left: 6px solid #667eea;
        }

        .info-row {
            display: flex;
            margin-bottom: 20px;
            align-items: flex-start;
        }

        .info-row:last-child {
            margin-bottom: 0;
        }

        .info-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-right: 15px;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .info-icon svg {
            width: 20px;
            height: 20px;
            fill: #ffffff;
        }

        .info-content {
            flex: 1;
        }

        .info-label {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            color: #667eea;
            letter-spacing: 1px;
            margin-bottom: 4px;
        }

        .info-value {
            font-size: 16px;
            font-weight: 600;
            color: #2d3748;
            word-break: break-word;
        }

        .message-section {
            background: #ffffff;
            border-radius: 16px;
            padding: 30px;
            border: 2px solid #e2e8f0;
            position: relative;
        }

        .message-section::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 16px;
            z-index: -1;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .message-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e2e8f0;
        }

        .message-icon {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .message-icon svg {
            width: 18px;
            height: 18px;
            fill: #ffffff;
        }

        .message-title {
            font-size: 18px;
            font-weight: 800;
            color: #2d3748;
        }

        .message-content {
            font-size: 15px;
            line-height: 1.8;
            color: #4a5568;
            white-space: pre-wrap;
            word-wrap: break-word;
        }

        .email-footer {
            background: linear-gradient(135deg, #2d3748 0%, #1a202c 100%);
            padding: 30px;
            text-align: center;
        }

        .footer-text {
            color: rgba(255, 255, 255, 0.8);
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .footer-divider {
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            border-radius: 3px;
            margin: 20px auto;
        }

        .footer-brand {
            color: #ffffff;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .footer-tagline {
            color: rgba(255, 255, 255, 0.6);
            font-size: 12px;
        }

        .badge {
            display: inline-block;
            padding: 6px 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #ffffff;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 5px;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        @media only screen and (max-width: 600px) {
            body {
                padding: 20px 10px;
            }

            .email-header {
                padding: 30px 20px;
            }

            .email-header h1 {
                font-size: 24px;
            }

            .email-body {
                padding: 30px 20px;
            }

            .info-section {
                padding: 20px;
            }

            .message-section {
                padding: 20px;
            }

            .email-footer {
                padding: 20px;
            }

            .info-row {
                flex-direction: column;
            }

            .info-icon {
                margin-bottom: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        
        <!-- HEADER -->
        <div class="email-header">
            <div class="email-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                </svg>
            </div>
            <h1>📩 Nouveau Message de Contact</h1>
            <p>Un nouveau message a été reçu via le formulaire de contact</p>
        </div>

        <!-- BODY -->
        <div class="email-body">
            
            <!-- INFO SECTION -->
            <div class="info-section">
                
                <!-- Name -->
                <div class="info-row">
                    <div class="info-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                        </svg>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Nom complet</div>
                        <div class="info-value">{{ $data['name'] }}</div>
                    </div>
                </div>

                <!-- Email -->
                <div class="info-row">
                    <div class="info-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                        </svg>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Adresse email</div>
                        <div class="info-value">
                            <a href="mailto:{{ $data['email'] }}" style="color: #667eea; text-decoration: none; font-weight: 700;">
                                {{ $data['email'] }}
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Subject -->
                <div class="info-row">
                    <div class="info-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M20 2H4c-1.1 0-1.99.9-1.99 2L2 22l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-2 12H6v-2h12v2zm0-3H6V9h12v2zm0-3H6V6h12v2z"/>
                        </svg>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Sujet du message</div>
                        <div class="info-value">{{ ucfirst($data['subject']) }}</div>
                        @php
                            $subjectLabels = [
                                'registration' => '📝 Inscription',
                                'pricing' => '💰 Tarifs',
                                'schedule' => '🕐 Horaires',
                                'license' => '🚗 Permis de conduire',
                                'other' => '💬 Autre demande'
                            ];
                            $label = $subjectLabels[$data['subject']] ?? '💬 ' . ucfirst($data['subject']);
                        @endphp
                        <div class="badge">{{ $label }}</div>
                    </div>
                </div>

            </div>

            <!-- MESSAGE SECTION -->
            <div class="message-section">
                <div class="message-header">
                    <div class="message-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/>
                        </svg>
                    </div>
                    <div class="message-title">Message complet</div>
                </div>
                <div class="message-content">{{ $data['message'] }}</div>
            </div>

        </div>

        <!-- FOOTER -->
        <div class="email-footer">
            <div class="footer-text">
                Ce message a été envoyé automatiquement depuis votre site web.<br>
                Veuillez répondre directement à l'adresse email de l'expéditeur.
            </div>
            <div class="footer-divider"></div>
            <div class="footer-brand">Auto-École Fagaru</div>
            <div class="footer-tagline">Votre succès est notre priorité</div>
        </div>

    </div>
</body>
</html>