@extends('layouts.app')
@section('title', 'Classement du groupe')
@section('page-title', 'Classement du groupe')
@section('breadcrumb')
    <a href="{{ route('student.dashboard') }}">Accueil</a>
    <span class="current">Classement</span>
@endsection
@section('sidebar')@include('partials.sidebar-student')@endsection
@section('content')

<div class="mb-4" style="background: linear-gradient(135deg, #1d4ed8 0%, #1e3a8a 100%); border-radius: 16px; padding: 28px 32px; color: white; box-shadow: 0 10px 25px -5px rgba(29,78,216,0.4);">
    <h2 style="font-weight:700; font-size:1.6rem; margin-bottom:4px;">🏆 Classement du groupe</h2>
    <p style="opacity:0.85; margin:0;">Groupe : <strong>{{ $groupName }}</strong></p>
</div>

<div class="card shadow-sm border-0" style="border-radius: 16px; overflow: hidden;">
    <div class="card-body p-0">
        <table class="table mb-0 align-middle" style="border-collapse: collapse;">
            <thead>
                <tr style="background: #f1f5f9; border-bottom: 2px solid #e2e8f0;">
                    <th class="px-4 py-3" style="width:80px; font-size:0.85rem; color:#64748b; text-transform:uppercase; letter-spacing:.05em;">Rang</th>
                    <th class="px-4 py-3" style="font-size:0.85rem; color:#64748b; text-transform:uppercase; letter-spacing:.05em;">Étudiant</th>
                    <th class="px-4 py-3 text-center" style="font-size:0.85rem; color:#64748b; text-transform:uppercase; letter-spacing:.05em;">Moyenne /20</th>
                    <th class="px-4 py-3 text-center" style="font-size:0.85rem; color:#64748b; text-transform:uppercase; letter-spacing:.05em;">Mention</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ranking as $item)
                    @php
                        $isMe = $item['is_current_student'] ?? false;
                        $avg  = $item['average'];
                        $mention = '';
                        $mentionColor = '';
                        if ($avg !== null) {
                            if ($avg >= 16)      { $mention = 'Très bien'; $mentionColor = '#16a34a'; }
                            elseif ($avg >= 14)  { $mention = 'Bien';      $mentionColor = '#2563eb'; }
                            elseif ($avg >= 12)  { $mention = 'Assez bien';$mentionColor = '#7c3aed'; }
                            elseif ($avg >= 10)  { $mention = 'Passable';  $mentionColor = '#d97706'; }
                            else                 { $mention = 'Insuffisant';$mentionColor = '#dc2626'; }
                        }
                        $medalIcon = match($item['rank']) {
                            1 => '🥇',
                            2 => '🥈',
                            3 => '🥉',
                            default => '#' . $item['rank'],
                        };
                    @endphp
                    <tr style="{{ $isMe ? 'background: #eff6ff; border-left: 4px solid #1d4ed8;' : 'background:#fff; border-left: 4px solid transparent;' }} border-bottom: 1px solid #f1f5f9; transition: background .2s;">
                        <td class="px-4 py-3 text-center">
                            <span style="font-weight: 700; font-size: {{ $item['rank'] <= 3 ? '1.4rem' : '1rem' }}; color: {{ $item['rank'] <= 3 ? '#1d4ed8' : '#374151' }};">
                                {{ $medalIcon }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div style="width:40px; height:40px; border-radius:50%; background: {{ $isMe ? '#1d4ed8' : '#e2e8f0' }}; display:flex; align-items:center; justify-content:center; color: {{ $isMe ? '#fff' : '#64748b' }}; font-weight:700; font-size:1rem; flex-shrink:0;">
                                    {{ strtoupper(substr($item['name'], 0, 1)) }}
                                </div>
                                <div>
                                    <div style="font-weight: 600; color: #1e293b;">
                                        {{ $item['name'] }}
                                        @if($isMe)
                                            <span style="font-size:0.75rem; background:#1d4ed8; color:#fff; padding:2px 8px; border-radius:999px; margin-left:6px; font-weight:500;">Vous</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($avg !== null)
                                <span style="font-size:1.15rem; font-weight:700; color: {{ $mentionColor }};">{{ number_format($avg, 2) }}</span>
                                <span style="color:#94a3b8; font-size:0.85rem;">/20</span>
                            @else
                                <span style="color:#94a3b8;">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($mention)
                                <span style="font-size:0.78rem; font-weight:600; padding:3px 10px; border-radius:999px; color:{{ $mentionColor }}; background:{{ $mentionColor }}18;">
                                    {{ $mention }}
                                </span>
                            @else
                                <span style="color:#94a3b8; font-size:0.85rem;">N/A</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">Aucun étudiant trouvé dans ce groupe.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3 text-muted" style="font-size:0.85rem;">
    <i class="bi bi-info-circle me-1"></i> La moyenne est calculée sur toutes les notes finales enregistrées.
</div>

@endsection

@push('styles')
<style>
    table tbody tr:hover { background: #f8fafc !important; }
</style>
@endpush
