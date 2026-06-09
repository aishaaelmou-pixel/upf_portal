@extends('pdf.layout')
@section('content')
@php $student = $user->student?->load('group.filiere'); @endphp
<p style="text-align:center;font-size:16px;font-weight:bold;margin-bottom:30px;">CERTIFICAT D'INSCRIPTION</p>
<p>L'administration de l'<strong>Université Privée de Fès</strong> certifie que l'étudiant(e) :</p>
<p style="margin:20px 0;padding:15px;border:1px solid #ccc;text-align:center;">
    <strong style="font-size:14px;">{{ $user->name }}</strong><br><br>
    N° CNE : <strong>{{ $student?->cne ?? '—' }}</strong><br>
    Est inscrit(e) en <strong>{{ $student?->group?->filiere?->name ?? 'Génie Informatique' }}</strong><br>
    Groupe : <strong>{{ $student?->group?->name ?? '—' }}</strong>
</p>
<p>pour l'année universitaire <strong>2025/2026</strong>.</p>
<p>Ce certificat est établi à la demande de l'intéressé(e) pour les besoins administratifs.</p>
@endsection
