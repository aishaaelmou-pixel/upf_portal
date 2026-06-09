<?php

namespace App\Http\Controllers\Professor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResearchController extends Controller
{
    public function storePublication(Request $request)
    {
        $data = $request->validate([
            'title'    => ['required', 'string', 'max:500'],
            'journal'  => ['required', 'string', 'max:255'],
            'year'     => ['required', 'integer', 'min:1990', 'max:' . (date('Y') + 2)],
            'authors'  => ['required', 'string', 'max:500'],
            'status'   => ['required', 'in:Publié,Soumis,En rédaction,Accepté,Rejeté'],
            'doi'      => ['nullable', 'string', 'max:255'],
            'url'      => ['nullable', 'url', 'max:500'],
            'abstract' => ['nullable', 'string', 'max:2000'],
        ]);

        // Store in session (no DB model yet — persists for the session)
        $publications = session('publications', []);
        $publications[] = $data;
        session(['publications' => $publications]);

        return redirect()->route('professor.research.index')
            ->with('success', 'Publication "' . $data['title'] . '" ajoutée avec succès.');
    }

    public function storeProject(Request $request)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:500'],
            'funding'     => ['required', 'string', 'max:255'],
            'members'     => ['required', 'integer', 'min:1', 'max:50'],
            'start'       => ['required', 'date'],
            'end'         => ['required', 'date', 'after:start'],
            'status'      => ['required', 'in:Démarrage,En cours,Suspendu,Terminé'],
            'domain'      => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $projects = session('projects', []);
        $projects[] = $data;
        session(['projects' => $projects]);

        return redirect()->route('professor.research.index')
            ->with('success', 'Projet "' . $data['title'] . '" ajouté avec succès.');
    }

    public function index()
    {
        $professor = Auth::user()->professor;

        // Static research data — can be replaced by a Research model later
        $publications = $this->samplePublications($professor);
        $projects     = $this->sampleProjects($professor);
        $calls        = $this->sampleCalls();

        return view('professor.research.index', compact('publications', 'projects', 'calls', 'professor'));
    }

    private function samplePublications($professor): array
    {
        return [
            [
                'title'   => "Méthodes d'apprentissage automatique appliquées à l'enseignement supérieur",
                'journal' => "Revue Marocaine d'Informatique",
                'year'    => 2024,
                'status'  => 'Publié',
                'authors' => $professor->user->name . ', Co-auteur A.',
                'doi'     => '10.0000/rmi.2024.001',
            ],
            [
                'title'   => 'Analyse des données pédagogiques dans les systèmes universitaires',
                'journal' => 'IEEE Access',
                'year'    => 2023,
                'status'  => 'Soumis',
                'authors' => $professor->user->name,
                'doi'     => null,
            ],
            [
                'title'   => "Intégration de l'IA dans les plateformes LMS",
                'journal' => 'International Journal of E-Learning',
                'year'    => 2025,
                'status'  => 'En rédaction',
                'authors' => $professor->user->name . ', Co-auteur B.',
                'doi'     => null,
            ],
        ];
    }

    private function sampleProjects($professor): array
    {
        return [
            [
                'title'    => 'Système de détection précoce du décrochage étudiant',
                'funding'  => 'CNRST - 120 000 MAD',
                'start'    => '2024-09-01',
                'end'      => '2026-08-31',
                'status'   => 'En cours',
                'members'  => 4,
            ],
            [
                'title'    => "Plateforme collaborative d'apprentissage adaptatif",
                'funding'  => 'UPF - 50 000 MAD',
                'start'    => '2025-01-15',
                'end'      => '2025-12-31',
                'status'   => 'Démarrage',
                'members'  => 3,
            ],
        ];
    }

    private function sampleCalls(): array
    {
        return [
            [
                'title'    => 'Appel à projets CAMPUS France 2026',
                'deadline' => '2026-07-15',
                'budget'   => '200 000 €',
                'domain'   => 'Éducation numérique',
            ],
            [
                'title'    => 'Programme PHC Toubkal — Maroc/France',
                'deadline' => '2026-09-30',
                'budget'   => '15 000 €',
                'domain'   => 'Recherche collaborative',
            ],
            [
                'title'    => 'Fonds National de la Recherche Scientifique',
                'deadline' => '2026-11-01',
                'budget'   => '300 000 MAD',
                'domain'   => 'Sciences & Technologies',
            ],
        ];
    }
}
