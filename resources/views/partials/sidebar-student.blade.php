<div class="nav-section-label">{{ __('app.main') }}</div>
<a href="{{ route('student.dashboard') }}" class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}"><i class="bi bi-grid-1x2-fill"></i> {{ __('app.dashboard') }}</a>

<div class="nav-section-label">{{ __('app.academic') }}</div>
<a href="{{ route('student.grades.index') }}" class="nav-link {{ request()->routeIs('student.grades.*') ? 'active' : '' }}"><i class="bi bi-bar-chart-line-fill"></i> {{ __('app.my_grades') }}</a>
<a href="{{ route('student.academic-ai.index') }}" class="nav-link {{ request()->routeIs('student.academic-ai.*') ? 'active' : '' }}"><i class="bi bi-stars"></i> {{ __('app.academic_ai') }}</a>
<a href="{{ route('student.classroom.index') }}" class="nav-link {{ request()->routeIs('student.classroom.*') ? 'active' : '' }}"><i class="bi bi-collection-play-fill"></i> {{ __('app.classroom') }}</a>
<a href="{{ route('student.schedule') }}" class="nav-link {{ request()->routeIs('student.schedule') ? 'active' : '' }}"><i class="bi bi-calendar3"></i> {{ __('app.schedule') }}</a>
<a href="{{ route('student.absences.index') }}" class="nav-link {{ request()->routeIs('student.absences.*') ? 'active' : '' }}"><i class="bi bi-calendar-x"></i> {{ __('app.absences') }}</a>

<div class="nav-section-label">{{ __('app.administrative') }}</div>
<a href="{{ route('student.requests.index') }}" class="nav-link {{ request()->routeIs('student.requests.*') ? 'active' : '' }}"><i class="bi bi-file-earmark-text-fill"></i> {{ __('app.my_requests') }}</a>
