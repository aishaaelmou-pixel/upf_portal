<?php

namespace App\Http\Controllers\Professor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuestionBankController extends Controller
{
    public function index(Request $request)
    {
        $professor = Auth::user()->professor;
        $modules   = $professor->teachingModules()->with('filiere')->get();
        $questions = session('question_bank', []);
        $filterMod = $request->get('module', 'all');
        $filterCat = $request->get('category', 'all');

        if ($filterMod !== 'all') {
            $questions = array_filter($questions, fn($q) => ($q['module'] ?? '') === $filterMod);
        }
        if ($filterCat !== 'all') {
            $questions = array_filter($questions, fn($q) => ($q['category'] ?? '') === $filterCat);
        }

        return view('professor.question-bank.index', compact('modules', 'questions', 'filterMod', 'filterCat'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'question'    => ['required', 'string', 'max:1000'],
            'type'        => ['required', 'in:qcm,vrai_faux,ouverte,calcul'],
            'category'    => ['required', 'string', 'max:100'],
            'difficulty'  => ['required', 'in:facile,intermediaire,difficile'],
            'module'      => ['required', 'string', 'max:255'],
            'answer'      => ['nullable', 'string', 'max:1000'],
            'options'     => ['nullable', 'string', 'max:1000'],
            'points'      => ['required', 'numeric', 'min:0.5', 'max:20'],
        ]);

        $data['id']         = uniqid('q_');
        $data['created_at'] = now()->format('d/m/Y H:i');
        $data['author']     = Auth::user()->name;

        $bank   = session('question_bank', []);
        $bank[] = $data;
        session(['question_bank' => $bank]);

        return back()->with('success', 'Question ajoutée à la banque.');
    }

    public function destroy(Request $request)
    {
        $id   = $request->get('id');
        $bank = session('question_bank', []);
        $bank = array_values(array_filter($bank, fn($q) => $q['id'] !== $id));
        session(['question_bank' => $bank]);
        return back()->with('success', 'Question supprimée.');
    }
}
