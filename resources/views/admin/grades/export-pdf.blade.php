<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Export Notes PDF</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 10px;
            border-bottom: 2px solid #0056b3;
        }
        .title {
            font-size: 24px;
            font-weight: bold;
            color: #0056b3;
            margin-bottom: 5px;
        }
        .subtitle {
            font-size: 16px;
            color: #666;
        }
        .meta {
            margin-bottom: 20px;
            font-size: 14px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px 12px;
            text-align: left;
            font-size: 14px;
        }
        th {
            background-color: #f8f9fa;
            font-weight: bold;
            color: #333;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .success { color: #198754; font-weight: bold; }
        .danger { color: #dc3545; font-weight: bold; }
        .footer {
            margin-top: 50px;
            font-size: 12px;
            color: #999;
            text-align: center;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print" style="margin-bottom: 20px; text-align: right;">
        <button onclick="window.print()" style="padding: 8px 16px; background: #0d6efd; color: white; border: none; border-radius: 4px; cursor: pointer;">Imprimer / Enregistrer PDF</button>
    </div>

    <div class="header">
        <div class="title">Rapport Officiel des Notes</div>
        <div class="subtitle">Année Universitaire {{ date('Y') }} - {{ date('Y')+1 }}</div>
    </div>

    <div class="meta">
        <strong>Filtre Module :</strong> {{ $module ? $module->name : 'Tous les modules' }}<br>
        <strong>Date d'export :</strong> {{ date('d/m/Y H:i') }}<br>
        <strong>Total Étudiants :</strong> {{ $grades->count() }}
    </div>

    <table>
        <thead>
            <tr>
                <th>N°</th>
                <th>Étudiant</th>
                <th>CNE</th>
                <th>Module</th>
                <th class="text-center">CC1 (20%)</th>
                <th class="text-center">CC2 (20%)</th>
                <th class="text-center">Examen (60%)</th>
                <th class="text-center">Note Finale</th>
            </tr>
        </thead>
        <tbody>
            @forelse($grades as $index => $grade)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td><strong>{{ $grade->student->user->name }}</strong></td>
                <td>{{ $grade->student->cne }}</td>
                <td>{{ $grade->module->name }}</td>
                <td class="text-center">{{ $grade->cc1 ?? '-' }}</td>
                <td class="text-center">{{ $grade->cc2 ?? '-' }}</td>
                <td class="text-center">{{ $grade->exam ?? '-' }}</td>
                <td class="text-center {{ $grade->final_grade >= 10 ? 'success' : 'danger' }}">
                    {{ $grade->final_grade ?? '-' }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">Aucune note enregistrée.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Document généré informatiquement.
    </div>

</body>
</html>
