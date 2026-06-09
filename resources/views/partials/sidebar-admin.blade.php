<div class="nav-section-label">{{ __('app.main') }}</div>
<a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> {{ __('app.dashboard') }}</a>
<a href="{{ route('admin.requests.index') }}" class="nav-link {{ request()->routeIs('admin.requests.*') ? 'active' : '' }}"><i class="bi bi-inbox-fill"></i> {{ __('app.requests') }}</a>
<a href="{{ route('admin.workflow.index') }}" class="nav-link {{ request()->routeIs('admin.workflow.*') ? 'active' : '' }}">
    <i class="bi bi-diagram-2-fill"></i> Centre de workflow
    @php $wfPending = \App\Models\WorkflowDocument::where('status','pending')->count(); @endphp
    @if($wfPending > 0)<span class="badge bg-warning text-dark ms-1" style="font-size:.65rem;">{{ $wfPending }}</span>@endif
</a>

<div class="nav-section-label">⭐ Services Premium</div>
<a href="{{ route('admin.premium.index') }}" class="nav-link {{ request()->routeIs('admin.premium.*') ? 'active' : '' }}"
   style="{{ request()->routeIs('admin.premium.*') ? '' : 'background:linear-gradient(90deg,rgba(43,76,140,.12),transparent);' }}">
    <i class="bi bi-stars" style="color:#f59e0b"></i>
    <span style="font-weight:600">Portail Premium</span>
</a>
<a href="{{ route('admin.smart-center.index') }}" class="nav-link {{ request()->routeIs('admin.smart-center.*') ? 'active' : '' }}"
   style="background:linear-gradient(90deg, rgba(239, 68, 68, 0.1), transparent); border-left: 3px solid #ef4444;">
    <i class="bi bi-cpu" style="color:#ef4444; animation: pulse 2s infinite;"></i>
    <span style="font-weight:700; color:#ef4444;">Centre de Décision IA</span>
</a>


<div class="nav-section-label">{{ __('app.structure') }}</div>
<a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><i class="bi bi-people-fill"></i> {{ __('app.users') }}</a>
<a href="{{ route('admin.id-cards.index') }}" class="nav-link {{ request()->routeIs('admin.id-cards.*') ? 'active' : '' }}"><i class="bi bi-person-badge-fill"></i> Cartes d'identification</a>
<a href="{{ route('admin.approvals.index') }}" class="nav-link {{ request()->routeIs('admin.approvals.*') ? 'active' : '' }}"><i class="bi bi-shield-check"></i> {{ __('app.approvals') }}</a>
<a href="{{ route('admin.filieres') }}" class="nav-link {{ request()->routeIs('admin.filieres*') ? 'active' : '' }}"><i class="bi bi-diagram-3-fill"></i> {{ __('app.filieres') }}</a>
<a href="{{ route('admin.groups') }}" class="nav-link {{ request()->routeIs('admin.groups*') ? 'active' : '' }}"><i class="bi bi-collection-fill"></i> {{ __('app.groups') }}</a>
<a href="{{ route('admin.modules') }}" class="nav-link {{ request()->routeIs('admin.modules*') ? 'active' : '' }}"><i class="bi bi-book-fill"></i> {{ __('app.modules') }}</a>
<a href="{{ route('admin.rooms') }}" class="nav-link {{ request()->routeIs('admin.rooms*') ? 'active' : '' }}"><i class="bi bi-building"></i> {{ __('app.rooms') }}</a>

<div class="nav-section-label">{{ __('app.tracking') }}</div>
<a href="{{ route('admin.grades.index') }}" class="nav-link {{ request()->routeIs('admin.grades.*') ? 'active' : '' }}"><i class="bi bi-graph-up"></i> {{ __('app.grades') }}</a>
<a href="{{ route('admin.absences.index') }}" class="nav-link {{ request()->routeIs('admin.absences.*') ? 'active' : '' }}"><i class="bi bi-person-x-fill"></i> {{ __('app.absences') }}</a>
<a href="{{ route('admin.justifications') }}" class="nav-link {{ request()->routeIs('admin.justifications*') ? 'active' : '' }}"><i class="bi bi-file-medical-fill"></i> {{ __('app.justifications') }}</a>
<a href="{{ route('admin.lesson-logs.index') }}" class="nav-link {{ request()->routeIs('admin.lesson-logs.*') ? 'active' : '' }}"><i class="bi bi-journal-text"></i> {{ __('app.lesson_logs') }}</a>

<div class="nav-section-label">{{ __('app.planning') }}</div>
<a href="{{ route('admin.schedules.index') }}" class="nav-link {{ request()->routeIs('admin.schedules.*') ? 'active' : '' }}"><i class="bi bi-calendar-week-fill"></i> {{ __('app.schedule') }}</a>
<a href="{{ route('admin.reservations.index') }}" class="nav-link {{ request()->routeIs('admin.reservations.*') ? 'active' : '' }}"><i class="bi bi-door-closed-fill"></i> {{ __('app.reservations') }}</a>
