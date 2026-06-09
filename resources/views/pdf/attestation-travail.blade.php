@extends('pdf.layout')
@section('content')
@php $professor = $user->professor; @endphp
<p style="text-align:center;font-size:16px;font-weight:bold;margin-bottom:30px;">ATTESTATION DE TRAVAIL</p>
<p>Je soussigné(e), Directeur de l'<strong>Université Privée de Fès</strong>, certifie que :</p>
<p style="margin:20px 0;padding:15px;border:1px solid #ccc;">
    <strong>{{ $payload['professor_name'] ?? $user->name }}</strong><br>
    Spécialité : <strong>{{ $professor?->speciality ?? '—' }}</strong><br>
    Email : {{ $user->email }}
</p>
<p>Exerce ses fonctions d'enseignant au sein de notre établissement pour l'année universitaire <strong>2025/2026</strong>.</p>
<p>La présente attestation est délivrée à l'intéressé(e) pour servir et valoir ce que de droit.</p>
@endsection
