@extends('pdf.layout')
@section('content')
@php $student = $user->student?->load('group.filiere'); @endphp
<p style="text-align:center;font-size:16px;font-weight:bold;margin-bottom:30px;">ATTESTATION DE SCOLARITÉ</p>
<p>Je soussigné(e), Directeur de la Scolarité de l'<strong>Université Privée de Fès</strong>, certifie que :</p>
<p style="margin:20px 0;padding:15px;border:1px solid #ccc;">
    <strong>{{ $user->name }}</strong><br>
    CNE : <strong>{{ $student?->cne ?? '—' }}</strong><br>
    Groupe : <strong>{{ $student?->group?->name ?? '—' }}</strong><br>
    Filière : <strong>{{ $student?->group?->filiere?->name ?? 'Génie Informatique' }}</strong>
</p>
<p>Est régulièrement inscrit(e) pour l'année universitaire <strong>2025/2026</strong> et suit les cours au sein de notre établissement.</p>
<p>La présente attestation est délivrée à l'intéressé(e) pour servir et valoir ce que de droit.</p>
@endsection
