@extends('pdf.layout')
@section('content')
<p style="text-align:center;font-size:16px;font-weight:bold;margin-bottom:30px;">DOCUMENT ADMINISTRATIF</p>
<p>Demande n° <strong>{{ $request->id }}</strong> — Type : <strong>{{ \App\Models\AdminRequest::$types[$request->type] ?? $request->type }}</strong></p>
<p style="margin:20px 0;padding:15px;border:1px solid #ccc;">
    <strong>Bénéficiaire :</strong> {{ $user->name }}<br>
    <strong>Email :</strong> {{ $user->email }}<br>
    <strong>Rôle :</strong> {{ ucfirst($user->role) }}
</p>
@if(!empty($payload))
<p><strong>Informations complémentaires :</strong></p>
<ul>
    @foreach($payload as $key => $value)
    <li>{{ ucfirst(str_replace('_', ' ', $key)) }} : {{ $value }}</li>
    @endforeach
</ul>
@endif
<p>Document généré automatiquement par le portail UPF.</p>
@endsection
