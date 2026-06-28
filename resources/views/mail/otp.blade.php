<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Código de verificación — Turnos F112</title>
    <!--[if mso]><noscript><xml><o:OfficeDocumentSettings><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml></noscript><![endif]-->
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; background-color: #f0f4f8; color: #1e293b; }
        .wrapper { width: 100%; background-color: #f0f4f8; padding: 40px 16px; }
        .container { max-width: 560px; margin: 0 auto; }
        .card { background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }

        /* Header */
        .header { background: linear-gradient(135deg, #005f8e 0%, #0077b6 50%, #0096c7 100%); padding: 36px 40px; text-align: center; }
        .header-logo { display: inline-flex; align-items: center; gap: 12px; margin-bottom: 4px; }
        .logo-icon { width: 48px; height: 48px; background: rgba(255,255,255,0.15); border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; }
        .logo-icon svg { width: 28px; height: 28px; }
        .app-name { font-size: 22px; font-weight: 700; color: #ffffff; letter-spacing: -0.3px; }
        .app-name span { color: #90e0ef; }
        .app-subtitle { font-size: 12px; color: rgba(255,255,255,0.6); letter-spacing: 0.5px; text-transform: uppercase; margin-top: 2px; }

        /* Body */
        .body { padding: 40px; }
        .greeting { font-size: 15px; color: #475569; margin-bottom: 20px; }
        .greeting strong { color: #0f172a; }

        .purpose-label { font-size: 13px; font-weight: 600; color: #0077b6; text-transform: uppercase; letter-spacing: 0.8px; margin-bottom: 8px; }

        .code-block { background: linear-gradient(135deg, #e0f7ff 0%, #b9eeff 100%); border: 2px solid #90e0ef; border-radius: 12px; padding: 28px; text-align: center; margin: 24px 0; }
        .code { font-size: 42px; font-weight: 800; letter-spacing: 10px; color: #005f8e; font-family: 'Courier New', Courier, monospace; }
        .code-hint { font-size: 12px; color: #64748b; margin-top: 10px; }

        .expiry-row { display: flex; align-items: center; gap: 8px; background: #fff7ed; border-left: 4px solid #f59e0b; border-radius: 0 8px 8px 0; padding: 12px 16px; margin-bottom: 24px; }
        .expiry-icon { font-size: 18px; }
        .expiry-text { font-size: 13px; color: #92400e; }
        .expiry-text strong { color: #78350f; }

        .info-text { font-size: 14px; color: #64748b; line-height: 1.6; margin-bottom: 12px; }

        .warning-box { background: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; padding: 14px 16px; margin: 24px 0; }
        .warning-box p { font-size: 13px; color: #991b1b; }
        .warning-box p strong { color: #7f1d1d; }

        /* Reset specific */
        .reset-notice { background: #fff1f2; border-left: 4px solid #f43f5e; border-radius: 0 8px 8px 0; padding: 14px 16px; margin: 24px 0; }
        .reset-notice p { font-size: 13px; color: #9f1239; line-height: 1.5; }

        /* Footer */
        .footer { background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 24px 40px; text-align: center; }
        .footer p { font-size: 12px; color: #94a3b8; line-height: 1.6; }
        .footer a { color: #0077b6; text-decoration: none; }
        .divider { height: 1px; background: #e2e8f0; margin: 16px 0; }
        .org-name { font-size: 13px; font-weight: 600; color: #475569; margin-bottom: 4px; }
    </style>
</head>
<body>
<div class="wrapper">
<div class="container">

    <!-- Card -->
    <div class="card">

        <!-- Header -->
        <div class="header">
            <div class="header-logo">
                <div class="logo-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="1" y="9" width="22" height="11" rx="2"/>
                        <path d="M1 14h4M19 14h4"/>
                        <circle cx="6" cy="20" r="2"/><circle cx="18" cy="20" r="2"/>
                        <path d="M5 9V6a1 1 0 011-1h4l3 4"/>
                        <path d="M9 12v-2h2v2M9 10h2"/>
                    </svg>
                </div>
                <div>
                    <div class="app-name">Turnos <span>F112</span></div>
                </div>
            </div>
            <div class="app-subtitle">Sistema de gestión de servicios</div>
        </div>

        <!-- Body -->
        <div class="body">

            <p class="greeting">Hola, <strong>{{ $recipientName }}</strong>.</p>

            @if($purpose === 'reset')
                <p class="purpose-label">⚠️ Restablecimiento del sistema</p>
                <p class="info-text">
                    Has solicitado un <strong>restablecimiento completo del sistema</strong>. Esta operación eliminará
                    todos los servicios, recursos y usuarios registrados excepto tu cuenta de administrador.
                </p>
            @else
                <p class="purpose-label">🔐 Código de verificación</p>
                <p class="info-text">
                    Has iniciado una acción que requiere verificación de identidad. Introduce el siguiente código en la aplicación para continuar.
                </p>
            @endif

            <!-- Code block -->
            <div class="code-block">
                <div class="code">{{ implode(' ', str_split($code, 2)) }}</div>
                <div class="code-hint">Código de 6 dígitos</div>
            </div>

            <!-- Expiry warning -->
            <div class="expiry-row">
                <span class="expiry-icon">⏱</span>
                <p class="expiry-text">Este código <strong>expira en 10 minutos</strong> a partir de la recepción de este correo.</p>
            </div>

            @if($purpose === 'reset')
            <div class="reset-notice">
                <p>
                    <strong>Advertencia:</strong> esta acción es <strong>irreversible</strong>. Una vez confirmada,
                    no será posible recuperar los datos eliminados. Si no has solicitado este restablecimiento,
                    ignora este mensaje y cambia tu contraseña de inmediato.
                </p>
            </div>
            @endif

            <div class="warning-box">
                <p><strong>¿No solicitaste esto?</strong> Si no reconoces esta acción, ignora este correo. Nadie podrá acceder a tu cuenta sin el código.</p>
            </div>

            <p class="info-text" style="font-size:13px;">
                Por seguridad, nunca compartas este código con nadie. El equipo de Turnos F112 jamás te pedirá tu código de verificación.
            </p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p class="org-name">Turnos F112</p>
            <p>Sistema de control de servicios · <a href="https://turnosf112.app">turnosf112.app</a></p>
            <div class="divider"></div>
            <p>Este es un mensaje automático. Por favor no respondas a este correo.<br>
            Si tienes algún problema, contacta al administrador del sistema.</p>
        </div>

    </div>
    <!-- /Card -->

    <p style="text-align:center; font-size:11px; color:#94a3b8; margin-top:20px;">
        © {{ date('Y') }} Turnos F112. Todos los derechos reservados.
    </p>

</div>
</div>
</body>
</html>