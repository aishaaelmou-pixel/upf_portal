@extends('layouts.app')
@section('page-title', 'Emploi du temps (Admin)')
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')

<!-- FullCalendar CSS -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/main.min.css" rel="stylesheet" />
<style>
    .fc-event {
        cursor: pointer;
        transition: transform 0.2s;
    }
    .fc-event:hover {
        transform: scale(1.02);
    }
    .fc-timegrid-slot {
        height: 3em !important; /* Increase slot height */
    }
</style>

<div class="row g-4">
    <div class="col-lg-3">
        <div class="card card-premium mb-4">
            <div class="card-header bg-dark text-white"><i class="bi bi-plus-circle"></i> Ajouter Créneau</div>
            <div class="card-body">
                <form action="{{ route('admin.schedules.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small">Groupe</label>
                        <select name="group_id" class="form-select form-select-sm" required>
                            @foreach($groups as $g)
                            <option value="{{ $g->id }}">{{ $g->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Module</label>
                        <select name="module_id" class="form-select form-select-sm" required>
                            @foreach($modules as $m)
                            <option value="{{ $m->id }}">{{ $m->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Professeur</label>
                        <select name="professor_id" class="form-select form-select-sm" required>
                            @foreach($professors as $p)
                            <option value="{{ $p->id }}">{{ $p->user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Salle</label>
                        <select name="room_id" class="form-select form-select-sm" required>
                            @foreach($rooms as $r)
                            <option value="{{ $r->id }}">{{ $r->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Jour</label>
                        <select name="day_of_week" class="form-select form-select-sm" required>
                            @foreach(\App\Models\Schedule::$days as $k => $label)
                            <option value="{{ $k }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small">Début</label>
                            <input type="time" name="start_time" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small">Fin</label>
                            <input type="time" name="end_time" class="form-control form-control-sm" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-sm btn-upf w-100">Ajouter</button>
                </form>
            </div>
        </div>
        
        <div class="card card-premium">
            <div class="card-header bg-danger text-white"><i class="bi bi-trash"></i> Suppression</div>
            <div class="card-body">
                <p class="small text-muted mb-0">
                    Pour supprimer un créneau existant, cliquez dessus dans le calendrier.
                </p>
            </div>
        </div>
        
        <!-- Formulaire caché pour la suppression -->
        <form id="deleteForm" method="POST" style="display: none;">
            @csrf
            @method('DELETE')
        </form>
    </div>

    <div class="col-lg-9">
        <div class="card card-premium h-100">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span><i class="bi bi-calendar-range"></i> Emploi du Temps Général</span>
                <div class="d-flex align-items-center gap-2">
                    <select id="groupFilter" class="form-select form-select-sm" style="width: auto;">
                        <option value="">Tous les groupes (Vue Liste)</option>
                        @foreach($groups as $g)
                        <option value="{{ $g->id }}">{{ $g->name }}</option>
                        @endforeach
                    </select>
                    <span class="badge bg-warning text-dark"><i class="bi bi-info-circle"></i> Glissez-déposez pour modifier</span>
                </div>
            </div>
            <div class="card-body p-2">
                <div id="calendar"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.10/locales/fr.global.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var deleteForm = document.getElementById('deleteForm');

    var calendar = new FullCalendar.Calendar(calendarEl, {
        locale: 'fr',
        initialView: 'listWeek',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'timeGridWeek,listWeek'
        },
        allDaySlot: false,
        slotMinTime: '08:00:00',
        slotMaxTime: '20:00:00',
        hiddenDays: [0], // Cacher Dimanche
        editable: true,
        droppable: true,
        slotEventOverlap: false,
        events: function(fetchInfo, successCallback, failureCallback) {
            let groupId = document.getElementById('groupFilter').value;
            let url = '{{ route('api.schedules.events') }}';
            if (groupId) {
                url += '?group_id=' + groupId;
            }
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    successCallback(data);
                })
                .catch(err => {
                    failureCallback(err);
                });
        },
        
        // Custom rendering for event
        eventContent: function(arg) {
            let italicEl = document.createElement('div');
            italicEl.innerHTML = `<b>${arg.event.title}</b><br/><i>${arg.event.extendedProps.room}</i><br/>${arg.event.extendedProps.professor}`;
            
            let arrayOfDomNodes = [ italicEl ];
            return { domNodes: arrayOfDomNodes }
        },

        // Triggered when an event is drag & dropped
        eventDrop: function(info) {
            updateSchedule(info.event);
        },
        
        // Triggered when an event is resized (duration changed)
        eventResize: function(info) {
            updateSchedule(info.event);
        },

        // Triggered when an event is clicked (for deletion)
        eventClick: function(info) {
            if (confirm("Voulez-vous vraiment supprimer le créneau : '" + info.event.title + "' ?")) {
                let id = info.event.id;
                deleteForm.action = `/admin/schedules/${id}`;
                deleteForm.submit();
            }
        }
    });

    calendar.render();

    document.getElementById('groupFilter').addEventListener('change', function() {
        if (!this.value) {
            calendar.changeView('listWeek');
        } else {
            calendar.changeView('timeGridWeek');
        }
        calendar.refetchEvents();
    });

    function updateSchedule(event) {
        let id = event.id;
        
        // Calcul du jour de la semaine (0 = Dimanche, 1 = Lundi, etc.)
        let dayOfWeek = event.start.getDay();
        
        // Extraction de l'heure
        let start_time = event.start.toTimeString().split(' ')[0];
        let end_time = event.end ? event.end.toTimeString().split(' ')[0] : start_time;
        
        fetch(`/api/schedules/${id}/move`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                day_of_week: dayOfWeek,
                start_time: start_time,
                end_time: end_time
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Créer un Toast ou alert pour confirmer
                console.log(data.message);
                // Optionally show a toast notification here
            } else {
                alert("Erreur lors de la mise à jour");
                event.revert();
            }
        })
        .catch(err => {
            alert("Erreur réseau");
            event.revert();
        });
    }
});
</script>
@endpush
