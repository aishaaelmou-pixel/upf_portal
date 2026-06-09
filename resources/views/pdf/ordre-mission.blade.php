@extends('pdf.layout')
@section('content')
<p style="text-align:center;font-size:16px;font-weight:bold;margin-bottom:30px;">ORDRE DE MISSION</p>
<p>L'Université Privée de Fès autorise :</p>
<p style="margin:20px 0;padding:15px;border:1px solid #ccc;">
    <strong>{{ $user->name }}</strong><br>
    Spécialité : {{ $user->professor?->speciality ?? '—' }}
</p>
<p>À se rendre à <strong>{{ $payload['destination'] ?? '—' }}</strong></p>
<p>Du <strong>{{ isset($payload['date_debut']) ? \Carbon\Carbon::parse($payload['date_debut'])->format('d/m/Y') : '—' }}</strong>
   au <strong>{{ isset($payload['date_fin']) ? \Carbon\Carbon::parse($payload['date_fin'])->format('d/m/Y') : '—' }}</strong></p>
<p><strong>Motif :</strong> {{ $payload['motif'] ?? '—' }}</p>
<p>Les frais de mission seront à la charge de l'établissement selon la réglementation en vigueur.</p>
@endsection
