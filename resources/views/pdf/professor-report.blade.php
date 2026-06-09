<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<style>
* { margin:0; padding:0; box-sizing:border-box; }
body { font-family:DejaVu Sans, sans-serif; font-size:11px; color:#0f172a; }
.page { padding:28px 32px; }
.header { display:flex; justify-content:space-between; align-items:flex-start; border-bottom:3px solid #1d4ed8; padding-bottom:12px; margin-bottom:16px; }
.logo { font-size:16px; font-weight:bold; color:#1d4ed8; }
.logo small { display:block; font-size:9px; font-weight:normal; color:#64748b; }
.report-meta { text-align:right; font-size:9px; color:#64748b; }
.report-meta strong { display:block; font-size:13px; color:#0f172a; }
.title-block { text-align:center; margin:12px 0 16px; padding:10px; background:#f0f7ff; border:1px solid #bfdbfe; border-radius:6px; }
.title-block h1 { font-size:14px; color:#1e3a8a; font-weight:bold; }
.title-block p { font-size:9px; color:#3b82f6; margin-top:3px; }
.section-title { font-size:10px; font-weight:bold; color:#1e3a8a; border-bottom:1px solid #bfdbfe; padding-bottom:3px; margin:12px 0 6px; text-transform:uppercase; }
.info-table, .data-table { width:100%; border-collapse:collapse; margin-bottom:10px; }
.info-table td { padding:4px 7px; border-bottom:1px solid #e2e8f0; font-size:10px; }
.info-table td:first-child { color:#64748b; font-weight:bold; width:35%; }
.data-table th { background:#f0f7ff; padding:5px 7px; text-align:left; font-size:9.5px; color:#1e3a8a; border:1px solid #bfdbfe; }
.data-table td { padding:4px 7px; border:1px solid #e2e8f0; font-size:9.5px; }
.data-table tr:nth-child(even) td { background:#f8fafc; }
.badge-pass { background:#dcfce7; color:#166534; padding:1px 5px; border-radius:3px; font-size:8.5px; font-weight:bold; }
.badge-fail { background:#fee2e2; color:#991b1b; padding:1px 5px; border-radius:3px; font-size:8.5px; font-weight:bold; }
.footer { margin-top:20px; border-top:1px solid #e2e8f0; padding-top:10px; font-size:9px; color:#64748b; text-align:center; }
.stat-row { display:flex; gap:10px; margin-bottom:10px; flex-wrap:wrap; }
.stat-box { background:#f0f7ff; border:1px solid #bfdbfe; border-radius:5px; padding:6px 10px; text-align:center; min-width:80px; }
.stat-box .val { font-size:14px; font-weight:bold; color:#1e3a8a; }
.stat-box .lbl { font-size:8px; color:#64748b; }
</style>
</head>
<body>
<div class="page">

    <div class="header">
        <div class="logo">🎓 UPF Portal<small>Université Privée de Fès</small></div>
        <div class="report-meta">
            Rapport : <strong>{{ $typeLabels[$type] ?? $type }}</strong>
            Généré le {{ $date }} par {{ $user->name }}
        </div>
    </div>

    <div class="title-block">
        <h1>{{ $typeLabels[$type] ?? 'Rapport' }}</h1>
        <p>{{ $professor->user->name }} · {{ $professor->speciality ?? 'Enseignant' }} · UPF Portal</p>
    </div>

    {{-- Infos générales --}}
    <div class="section-title">Informations générales</div>
    <table class="info-table">
        <tr><td>Professeur</td><td>{{ $professor->user->name }}</td></tr>
        <tr><td>Email</td><td>{{ $professor->user->email }}</td></tr>
        <tr><td>Spécialité</td><td>{{ $professor->speciality ?? '—' }}</td></tr>
        @if($module)<tr><td>Module</td><td>{{ $module->name }} ({{ $module->code }})</td></tr>@endif
        <tr><td>Date de génération</td><td>{{ $date }}</td></tr>
    </table>

    {{-- NOTES --}}
    @if($type === 'notes' && $grades->count())
    @php
        $finals = $grades->filter(fn($g)=>$g->final_grade!==null)->map(fn($g)=>(float)$g->final_grade);
        $avg = $finals->count() ? round($finals->avg(),2) : 0;
        $pass = $finals->filter(fn($v)=>$v>=10)->count();
        $fail = $finals->count() - $pass;
    @endphp
    <div class="section-title">Statistiques</div>
    <div class="stat-row">
        <div class="stat-box"><div class="val">{{ $grades->count() }}</div><div class="lbl">Étudiants</div></div>
        <div class="stat-box"><div class="val">{{ $avg }}/20</div><div class="lbl">Moyenne</div></div>
        <div class="stat-box"><div class="val">{{ $pass }}</div><div class="lbl">Reçus</div></div>
        <div class="stat-box"><div class="val">{{ $fail }}</div><div class="lbl">Échecs</div></div>
        <div class="stat-box"><div class="val">{{ $finals->count() ? round($pass/$finals->count()*100,1) : 0 }}%</div><div class="lbl">Réussite</div></div>
    </div>
    <div class="section-title">Détail des notes</div>
    <table class="data-table">
        <thead><tr><th>Étudiant</th><th>Groupe</th><th>Module</th><th>CC1</th><th>CC2</th><th>Exam</th><th>Finale</th><th>Statut</th></tr></thead>
        <tbody>
            @foreach($grades->sortBy('student.user.name') as $g)
            <tr>
                <td>{{ $g->student->user->name }}</td>
                <td>{{ $g->student->group->name ?? '—' }}</td>
                <td>{{ $g->module->name }}</td>
                <td>{{ $g->cc1 ?? '—' }}</td>
                <td>{{ $g->cc2 ?? '—' }}</td>
                <td>{{ $g->exam ?? '—' }}</td>
                <td><strong>{{ $g->final_grade ?? '—' }}</strong></td>
                <td>@if($g->final_grade !== null)<span class="{{ $g->final_grade >= 10 ? 'badge-pass' : 'badge-fail' }}">{{ $g->final_grade >= 10 ? 'Reçu' : 'Échec' }}</span>@endif</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    {{-- PRÉSENCES --}}
    @if($type === 'presence' && $sessions->count())
    <div class="section-title">Sessions de présence</div>
    <table class="data-table">
        <thead><tr><th>Date</th><th>Module</th><th>Présents</th><th>Absents</th><th>Total</th><th>Taux</th></tr></thead>
        <tbody>
            @foreach($sessions as $s)
            @php $total=$s->records->count(); $present=$s->records->where('is_present',true)->count(); @endphp
            <tr>
                <td>{{ $s->date->format('d/m/Y') }}</td>
                <td>{{ $s->module->name }}</td>
                <td>{{ $present }}</td>
                <td>{{ $total-$present }}</td>
                <td>{{ $total }}</td>
                <td>{{ $total>0 ? round($present/$total*100,1).'%' : '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    {{-- ACTIVITÉ --}}
    @if($type === 'activity' && $logs->count())
    <div class="section-title">Activités pédagogiques</div>
    <table class="data-table">
        <thead><tr><th>Date</th><th>Module</th><th>Type</th><th>Début</th><th>Fin</th><th>Objectif</th></tr></thead>
        <tbody>
            @foreach($logs as $l)
            <tr>
                <td>{{ $l->date->format('d/m/Y') }}</td>
                <td>{{ $l->module->name }}</td>
                <td>{{ ucfirst($l->session_type) }}</td>
                <td>{{ $l->start_time }}</td>
                <td>{{ $l->end_time }}</td>
                <td>{{ \Illuminate\Support\Str::limit($l->objective, 60) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <div class="footer">UPF Portal · Université Privée de Fès · Rapport généré automatiquement le {{ $date }}</div>
</div>
</body>
</html>
