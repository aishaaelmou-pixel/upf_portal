<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        @page { margin: 2cm 2.2cm; }

        body {
            font-family: "DejaVu Sans", sans-serif;
            color: #1e293b;
            font-size: 11pt;
            line-height: 1.55;
        }

        .header {
            border-bottom: 3px solid #2B4C8C;
            padding-bottom: 14px;
            margin-bottom: 22px;
        }

        .university {
            font-size: 16pt;
            font-weight: bold;
            color: #2B4C8C;
            text-transform: uppercase;
            letter-spacing: .7px;
        }

        .subtitle {
            color: #64748b;
            font-size: 9.5pt;
            margin-top: 3px;
        }

        .meta-box {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 12px 16px;
            margin-bottom: 20px;
        }

        table { width: 100%; border-collapse: collapse; }
        td { padding: 4px 6px; vertical-align: top; }
        .label { color: #2B4C8C; font-weight: bold; width: 115px; }

        .title-box {
            background: #2B4C8C;
            color: #fff;
            border-radius: 6px;
            padding: 15px 18px;
            margin-bottom: 22px;
            text-align: center;
        }

        h1 {
            margin: 0;
            font-size: 16pt;
        }

        .badge {
            display: inline-block;
            margin-top: 7px;
            padding: 4px 12px;
            border-radius: 999px;
            background: rgba(255,255,255,.18);
            font-size: 8.5pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: .6px;
        }

        .intro {
            background: #f1f5f9;
            border-left: 4px solid #2B4C8C;
            padding: 12px 15px;
            margin-bottom: 22px;
            color: #334155;
        }

        .section {
            page-break-inside: avoid;
            margin-bottom: 20px;
        }

        .section h2 {
            color: #2B4C8C;
            font-size: 13pt;
            margin: 0 0 8px;
            padding-bottom: 5px;
            border-bottom: 1px solid #cbd5e1;
        }

        .section-content {
            white-space: pre-line;
            color: #334155;
        }

        .summary {
            margin-top: 26px;
            padding: 12px 15px;
            background: #ecfdf5;
            border: 1px solid #bbf7d0;
            border-radius: 6px;
            color: #14532d;
        }

        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 8pt;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 7px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="university">Université Privée de Fès</div>
        <div class="subtitle">Année universitaire {{ $year }} · Semestre {{ $semester }}</div>
    </div>

    <div class="meta-box">
        <table>
            <tr>
                <td class="label">Filière :</td>
                <td>{{ $filiereName }}</td>
                <td class="label">Type :</td>
                <td>{{ $typeLabel }}</td>
            </tr>
            <tr>
                <td class="label">Module :</td>
                <td>{{ $moduleName }}</td>
                <td class="label">Code :</td>
                <td>{{ $moduleCode }}</td>
            </tr>
            <tr>
                <td class="label">Enseignant :</td>
                <td>{{ $professor }}</td>
                <td class="label">Date :</td>
                <td>{{ $createdAt?->format('d/m/Y') ?? date('d/m/Y') }}</td>
            </tr>
        </table>
    </div>

    <div class="title-box">
        <h1>{{ $title }}</h1>
        <span class="badge">{{ $typeLabel }}</span>
    </div>

    @if(!empty($content['introduction']))
        <div class="intro">{{ $content['introduction'] }}</div>
    @endif

    @foreach(($content['sections'] ?? []) as $section)
        <div class="section">
            <h2>{{ $section['title'] }}</h2>
            <div class="section-content">{{ $section['content'] }}</div>
        </div>
    @endforeach

    @if(!empty($content['summary']))
        <div class="summary">
            <strong>Synthèse :</strong> {{ $content['summary'] }}
        </div>
    @endif

    <div class="footer">
        Document généré par UPF Portal · {{ $moduleName }} · {{ $typeLabel }} · © {{ date('Y') }}
    </div>
</body>
</html>
