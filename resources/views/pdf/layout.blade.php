<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1a2332; }
        .header { text-align: center; border-bottom: 2px solid #1e3a5f; padding-bottom: 15px; margin-bottom: 25px; }
        .header h1 { color: #1e3a5f; font-size: 18px; margin: 0; }
        .header p { margin: 5px 0 0; color: #666; }
        .content { line-height: 1.6; }
        .footer { margin-top: 40px; text-align: right; font-size: 11px; color: #666; }
        .signature { margin-top: 50px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Université Privée de Fès</h1>
        <p>Génie Informatique — Année universitaire 2025/2026</p>
    </div>
    <div class="content">@yield('content')</div>
    <div class="footer">
        <p>Fès, le @yield('date', date('d/m/Y'))</p>
        <div class="signature">Le Service de la Scolarité<br><strong>Cachet et signature</strong></div>
    </div>
</body>
</html>
