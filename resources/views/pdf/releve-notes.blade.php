@extends('pdf.layout')
@section('content')
@php
    $user->loadMissing('student.grades.module');
    $grades = $user->student?->grades ?? collect();
@endphp
<p style="text-align:center;font-size:16px;font-weight:bold;margin-bottom:20px;">RELEVÉ DE NOTES</p>
<p><strong>{{ $user->name }}</strong> — CNE : {{ $user->student?->cne ?? '—' }}</p>
<p>Groupe : {{ $user->student?->group?->name ?? '—' }} — Année 2025/2026</p>
<table width="100%" cellpadding="6" cellspacing="0" style="border-collapse:collapse;margin-top:20px;">
    <thead>
        <tr style="background:#1e3a5f;color:#fff;">
            <th align="left">Module</th>
            <th>CC1</th>
            <th>CC2</th>
            <th>Examen</th>
            <th>Finale</th>
        </tr>
    </thead>
    <tbody>
        @forelse($grades as $grade)
        <tr style="border-bottom:1px solid #ddd;">
            <td>{{ $grade->module->name }} ({{ $grade->module->code }})</td>
            <td align="center">{{ $grade->cc1 ?? '—' }}</td>
            <td align="center">{{ $grade->cc2 ?? '—' }}</td>
            <td align="center">{{ $grade->exam ?? '—' }}</td>
            <td align="center"><strong>{{ $grade->final_grade ?? '—' }}</strong></td>
        </tr>
        @empty
        <tr><td colspan="5" align="center">Aucune note enregistrée.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
