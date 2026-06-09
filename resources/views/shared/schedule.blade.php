@extends('layouts.app')
@section('page-title', $title ?? 'Emploi du temps')
@section('breadcrumb')
    <a href="{{ auth()->user()->dashboardRoute() }}">Accueil</a>
    <i class="bi bi-chevron-right"></i>
    <span class="current">Emploi du temps</span>
@endsection
@section('sidebar')
    @if(auth()->user()->isStudent())@include('partials.sidebar-student')
    @elseif(auth()->user()->isProfessor())@include('partials.sidebar-professor')
    @else @include('partials.sidebar-admin') @endif
@endsection

@section('content')
<style>
    .schedule-wrapper {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        padding: 24px;
        overflow-x: auto;
    }
    .schedule-table {
        width: 100%;
        min-width: 900px;
        border-collapse: separate;
        border-spacing: 12px;
    }
    .schedule-th {
        text-align: center;
        font-weight: 700;
        color: #495057;
        padding: 10px;
        font-size: 1.1em;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .schedule-time-col {
        width: 100px;
        text-align: right;
        padding-right: 15px;
        font-weight: 600;
        color: #adb5bd;
        font-size: 0.9em;
        position: relative;
    }
    .schedule-time-col::after {
        content: '';
        position: absolute;
        right: 0;
        top: 50%;
        width: 8px;
        height: 2px;
        background: #dee2e6;
    }
    .schedule-cell {
        background: #f8f9fa;
        border-radius: 12px;
        vertical-align: top;
        height: 120px;
        padding: 10px;
        border: 1px dashed #e9ecef;
        transition: all 0.2s ease;
    }
    .schedule-cell:hover {
        background: #f1f3f5;
    }
    .schedule-card {
        border-radius: 10px;
        padding: 12px;
        color: white;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        transition: transform 0.2s, box-shadow 0.2s;
        text-decoration: none !important;
    }
    .schedule-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(0,0,0,0.15);
        color: white;
    }
    .schedule-title {
        font-weight: 700;
        font-size: 0.95em;
        margin-bottom: 8px;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .schedule-meta {
        font-size: 0.8em;
        display: flex;
        align-items: center;
        gap: 5px;
        opacity: 0.95;
        margin-bottom: 3px;
    }
    
    /* Vibrant Gradients */
    .grad-1 { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .grad-2 { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
    .grad-3 { background: linear-gradient(135deg, #ff0844 0%, #ffb199 100%); }
    .grad-4 { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
    .grad-5 { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
    .grad-6 { background: linear-gradient(135deg, #30cfd0 0%, #330867 100%); }
    .grad-7 { background: linear-gradient(135deg, #f77062 0%, #fe5196 100%); }
    .grad-8 { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-1 text-primary fw-bold"><i class="bi bi-calendar-week me-2"></i> {{ $title }}</h3>
        <p class="text-muted mb-0">Visualisation détaillée et structurée de vos cours de la semaine.</p>
    </div>
    <a href="{{ route('schedules.export', auth()->id()) }}" class="btn btn-dark rounded-pill px-4 shadow-sm" title="S'abonner via Google Calendar, Apple, Outlook">
        <i class="bi bi-calendar-plus me-2"></i> Synchro iCal
    </a>
</div>

@php
    $days = [
        1 => 'Lundi',
        2 => 'Mardi',
        3 => 'Mercredi',
        4 => 'Jeudi',
        5 => 'Vendredi',
        6 => 'Samedi',
    ];

    // Extraction et tri des créneaux horaires
    $slotsArray = [];
    foreach($schedules as $s) {
        $start = substr($s->start_time, 0, 5);
        $end = substr($s->end_time, 0, 5);
        $key = $start . ' - ' . $end;
        if (!isset($slotsArray[$key])) {
            $slotsArray[$key] = ['start' => $start, 'end' => $end];
        }
    }
    
    usort($slotsArray, function($a, $b) { 
        return strcmp($a['start'], $b['start']); 
    });

    if (empty($slotsArray)) {
        // Fallback slots
        $slotsArray = [
            ['start' => '08:30', 'end' => '10:30'],
            ['start' => '10:45', 'end' => '12:45'],
            ['start' => '14:00', 'end' => '16:00'],
            ['start' => '16:15', 'end' => '18:15']
        ];
    }

    // Organisation des données
    $grid = [];
    foreach($schedules as $s) {
        $start = substr($s->start_time, 0, 5);
        $grid[$s->day_of_week][$start][] = $s;
    }

    $isStudent = auth()->user()->isStudent();
    $isProfessor = auth()->user()->isProfessor();
@endphp

<div class="schedule-wrapper">
    <table class="schedule-table">
        <thead>
            <tr>
                <th class="schedule-time-col"></th>
                @foreach($days as $d => $dayName)
                    <th class="schedule-th">{{ $dayName }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($slotsArray as $slot)
                <tr>
                    <td class="schedule-time-col">
                        <div class="fw-bold text-dark">{{ $slot['start'] }}</div>
                        <div class="small">{{ $slot['end'] }}</div>
                    </td>
                    
                    @foreach($days as $d => $dayName)
                        <td class="schedule-cell">
                            @if(isset($grid[$d][$slot['start']]))
                                @foreach($grid[$d][$slot['start']] as $event)
                                    @php
                                        // Assign a consistent gradient based on module ID
                                        $gradClass = 'grad-' . (($event->module_id % 8) + 1);
                                        
                                        // Déterminer le lien vers le classroom
                                        $classroomUrl = '#';
                                        if ($isStudent) {
                                            $classroomUrl = route('student.classroom.show', $event->module_id);
                                        } elseif ($isProfessor) {
                                            $classroomUrl = route('professor.classroom.show', $event->module_id);
                                        }
                                    @endphp
                                    <a href="{{ $classroomUrl }}" class="schedule-card {{ $gradClass }} mb-2">
                                        <div class="schedule-title">{{ $event->module->name }}</div>
                                        <div class="schedule-meta">
                                            <i class="bi bi-geo-alt-fill"></i> {{ $event->room->name }}
                                        </div>
                                        @if($isStudent)
                                            <div class="schedule-meta">
                                                <i class="bi bi-person-fill"></i> {{ $event->professor->user->name }}
                                            </div>
                                        @elseif($isProfessor)
                                            <div class="schedule-meta">
                                                <i class="bi bi-people-fill"></i> {{ $event->group->name }}
                                            </div>
                                        @endif
                                    </a>
                                @endforeach
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
