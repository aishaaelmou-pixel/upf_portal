@extends('layouts.app')
@section('page-title', 'Calendrier des Réservations')
@section('breadcrumb')
    <a href="{{ auth()->user()->dashboardRoute() }}">Accueil</a>
    <i class="bi bi-chevron-right"></i>
    <span class="current">Réservations</span>
@endsection
@section('sidebar')
    @if(auth()->user()->isProfessor())@include('partials.sidebar-professor')
    @else @include('partials.sidebar-admin') @endif
@endsection
@section('content')

<!-- FullCalendar CSS -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/main.min.css" rel="stylesheet" />
<style>
    .fc-event { cursor: pointer; }
    .fc-timegrid-slot { height: 3em !important; }
</style>

<div class="mb-4 d-flex justify-content-between align-items-center">
    <div class="btn-group">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.reservations.index') : route('professor.reservations.index') }}" class="btn btn-outline-secondary btn-sm">Mes Réservations</a>
        <a href="{{ route('reservations.calendar') }}" class="btn btn-primary btn-sm active">Calendrier</a>
        <a href="{{ route('reservations.campus') }}" class="btn btn-outline-secondary btn-sm">Carte Campus</a>
        <a href="{{ route('reservations.smart') }}" class="btn btn-outline-secondary btn-sm">Smart Booking</a>
    </div>
    
    <select id="roomFilter" class="form-select form-select-sm w-auto">
        <option value="">-- Toutes les salles --</option>
        @foreach(\App\Models\Room::all() as $room)
        <option value="{{ $room->id }}">{{ $room->name }}</option>
        @endforeach
    </select>
</div>

<div class="card card-premium mb-4">
    <div class="card-body p-2">
        <div id="calendar"></div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.10/locales/fr.global.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var roomFilter = document.getElementById('roomFilter');

    var calendar = new FullCalendar.Calendar(calendarEl, {
        locale: 'fr',
        initialView: 'timeGridWeek',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'timeGridWeek,timeGridDay'
        },
        slotMinTime: '08:00:00',
        slotMaxTime: '20:00:00',
        hiddenDays: [0],
        editable: false,
        events: function(fetchInfo, successCallback, failureCallback) {
            let url = '{{ route('api.reservations.events') }}';
            let roomId = roomFilter.value;
            if (roomId) url += '?room_id=' + roomId;

            fetch(url)
                .then(res => res.json())
                .then(data => successCallback(data))
                .catch(err => failureCallback(err));
        },
        eventContent: function(arg) {
            let div = document.createElement('div');
            let content = `<b>${arg.event.title}</b><br/><i>${arg.event.extendedProps.room}</i>`;
            if (arg.event.extendedProps.type === 'schedule') {
                content += `<br/><small>${arg.event.extendedProps.professor} - ${arg.event.extendedProps.group}</small>`;
            } else {
                content += `<br/><small>Motif: ${arg.event.extendedProps.purpose}</small>`;
            }
            div.innerHTML = content;
            return { domNodes: [div] };
        }
    });

    calendar.render();

    roomFilter.addEventListener('change', function() {
        calendar.refetchEvents();
    });
});
</script>
@endpush
