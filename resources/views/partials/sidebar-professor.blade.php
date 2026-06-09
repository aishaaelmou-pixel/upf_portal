<div class="nav-section-label">Principal</div>
<a href="{{ route('professor.dashboard') }}" class="nav-link {{ request()->routeIs('professor.dashboard') ? 'active' : '' }}"><i class="bi bi-grid-1x2-fill"></i> Tableau de bord</a>

<div class="nav-section-label">Enseignement</div>
<a href="{{ route('professor.grades.index') }}" class="nav-link {{ request()->routeIs('professor.grades.*') ? 'active' : '' }}"><i class="bi bi-pencil-square"></i> Saisie des notes</a>
<a href="{{ route('professor.attendance.index') }}" class="nav-link {{ request()->routeIs('professor.attendance.*') ? 'active' : '' }}"><i class="bi bi-clipboard2-check-fill"></i> Présences</a>
<a href="{{ route('professor.lesson-logs.index') }}" class="nav-link {{ request()->routeIs('professor.lesson-logs.*') ? 'active' : '' }}"><i class="bi bi-journal-bookmark-fill"></i> Cahier de textes</a>
<a href="{{ route('professor.classroom.index') }}" class="nav-link {{ request()->routeIs('professor.classroom.*') ? 'active' : '' }}"><i class="bi bi-megaphone-fill"></i> Espace cours</a>
<a href="{{ route('professor.exams.index') }}" class="nav-link {{ request()->routeIs('professor.exams.*') ? 'active' : '' }}"><i class="bi bi-file-earmark-ruled"></i> Examens</a>
<a href="{{ route('professor.question-bank.index') }}" class="nav-link {{ request()->routeIs('professor.question-bank.*') ? 'active' : '' }}"><i class="bi bi-collection-fill"></i> Banque de questions</a>

<div class="nav-section-label">Communication</div>
<a href="{{ route('professor.messaging.index') }}" class="nav-link {{ request()->routeIs('professor.messaging.*') ? 'active' : '' }}"><i class="bi bi-chat-dots-fill"></i> Messagerie</a>

<div class="nav-section-label">Suivi & Stats</div>
<a href="{{ route('professor.statistics.index') }}" class="nav-link {{ request()->routeIs('professor.statistics.*') ? 'active' : '' }}"><i class="bi bi-bar-chart-fill"></i> Statistiques</a>
<a href="{{ route('professor.reports.index') }}" class="nav-link {{ request()->routeIs('professor.reports.*') ? 'active' : '' }}"><i class="bi bi-file-earmark-bar-graph-fill"></i> Rapports</a>

<div class="nav-section-label">Planning</div>
<a href="{{ route('professor.schedule') }}" class="nav-link {{ request()->routeIs('professor.schedule') ? 'active' : '' }}"><i class="bi bi-calendar3"></i> Emploi du temps</a>
<a href="{{ route('professor.reservations.index') }}" class="nav-link {{ request()->routeIs('professor.reservations.*') ? 'active' : '' }}"><i class="bi bi-door-open-fill"></i> Réservation salles</a>

<div class="nav-section-label">Académique</div>
<a href="{{ route('professor.ai-copilot.index') }}" class="nav-link {{ request()->routeIs('professor.ai-copilot.*') ? 'active' : '' }}" style="{{ request()->routeIs('professor.ai-copilot.*') ? '' : 'background:linear-gradient(90deg,rgba(124,58,237,.1),transparent);border-left:3px solid #7c3aed;' }}">
    <i class="bi bi-stars" style="color:#7c3aed;"></i> <span>Copilote IA</span>
    <span class="badge ms-1" style="background:#7c3aed;font-size:.6rem;">IA</span>
</a>
<a href="{{ route('professor.supervision.index') }}" class="nav-link {{ request()->routeIs('professor.supervision.*') ? 'active' : '' }}"><i class="bi bi-mortarboard-fill"></i> Encadrement PFE</a>
<a href="{{ route('professor.soutenances.index') }}" class="nav-link {{ request()->routeIs('professor.soutenances.*') ? 'active' : '' }}"><i class="bi bi-award-fill"></i> Soutenances</a>
<a href="{{ route('professor.research.index') }}" class="nav-link {{ request()->routeIs('professor.research.*') ? 'active' : '' }}"><i class="bi bi-journal-richtext"></i> Recherche</a>
<a href="{{ route('professor.library.index') }}" class="nav-link {{ request()->routeIs('professor.library.*') ? 'active' : '' }}"><i class="bi bi-book-fill"></i> Bibliothèque</a>
<a href="{{ route('professor.portfolio.index') }}" class="nav-link {{ request()->routeIs('professor.portfolio.*') ? 'active' : '' }}"><i class="bi bi-person-badge-fill"></i> Mon portfolio</a>

<div class="nav-section-label">Administratif</div>
<a href="{{ route('professor.workflow.index') }}" class="nav-link {{ request()->routeIs('professor.workflow.*') ? 'active' : '' }}"><i class="bi bi-diagram-2-fill"></i> Centre de workflow</a>
<a href="{{ route('professor.requests.index') }}" class="nav-link {{ request()->routeIs('professor.requests.*') ? 'active' : '' }}"><i class="bi bi-file-earmark-fill"></i> Mes demandes</a>
<a href="{{ route('profile.show') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}"><i class="bi bi-gear-fill"></i> Paramètres</a>
