<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Filiere;
use App\Models\Group;
use App\Models\Module;
use App\Models\Professor;
use App\Models\Room;
use App\Models\Student;
use Illuminate\Http\Request;

class ResourceController extends Controller
{
    public function filieres()
    {
        return view('admin.resources.filieres', ['items' => Filiere::withCount('groups')->get()]);
    }

    public function storeFiliere(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string'],
            'code' => ['required', 'string', 'unique:filieres'],
            'description' => ['nullable', 'string'],
        ]);
        Filiere::create($data);

        return back()->with('success', 'Filière ajoutée.');
    }

    public function editFiliere(Filiere $filiere)
    {
        return view('admin.resources.filieres-edit', compact('filiere'));
    }

    public function updateFiliere(Request $request, Filiere $filiere)
    {
        $data = $request->validate([
            'name' => ['required', 'string'],
            'code' => ['required', 'string', 'unique:filieres,code,' . $filiere->id],
            'description' => ['nullable', 'string'],
        ]);
        $filiere->update($data);

        return redirect()->route('admin.filieres')->with('success', 'Filière mise à jour.');
    }

    public function destroyFiliere(Filiere $filiere)
    {
        $filiere->delete();
        return back()->with('success', 'Filière supprimée.');
    }

    public function affectStudentsForm(Filiere $filiere)
    {
        $groups = $filiere->groups;
        // Find students who belong to this filiere's groups
        $groupIds = $groups->pluck('id')->toArray();
        $affectedStudents = Student::whereIn('group_id', $groupIds)->with('user')->get();
        
        // Find other students who could be assigned (whose group is not in this filiere or who don't have a filiere)
        $unaffectedStudents = Student::whereNotIn('group_id', $groupIds)->with(['user', 'group.filiere'])->get();

        return view('admin.resources.filieres-affect', compact('filiere', 'groups', 'affectedStudents', 'unaffectedStudents'));
    }

    public function affectStudents(Request $request, Filiere $filiere)
    {
        $data = $request->validate([
            'student_ids' => ['required', 'array'],
            'student_ids.*' => ['exists:students,id'],
            'group_id' => ['required', 'exists:groups,id'],
        ]);

        Student::whereIn('id', $data['student_ids'])->update([
            'group_id' => $data['group_id']
        ]);

        return back()->with('success', 'Étudiants affectés avec succès.');
    }

    public function groups()
    {
        return view('admin.resources.groups', [
            'items' => Group::with('filiere')->withCount('students')->get(),
            'filieres' => Filiere::all(),
        ]);
    }

    public function storeGroup(Request $request)
    {
        $data = $request->validate([
            'filiere_id' => ['required', 'exists:filieres,id'],
            'name' => ['required', 'string'],
            'level' => ['nullable', 'string'],
        ]);
        Group::create($data);

        return back()->with('success', 'Groupe ajouté.');
    }

    public function editGroup(Group $group)
    {
        $filieres = Filiere::all();
        return view('admin.resources.groups-edit', compact('group', 'filieres'));
    }

    public function updateGroup(Request $request, Group $group)
    {
        $data = $request->validate([
            'filiere_id' => ['required', 'exists:filieres,id'],
            'name' => ['required', 'string'],
            'level' => ['nullable', 'string'],
        ]);
        $group->update($data);

        return redirect()->route('admin.groups')->with('success', 'Groupe mis à jour.');
    }

    public function destroyGroup(Group $group)
    {
        $group->delete();
        return back()->with('success', 'Groupe supprimé.');
    }

    public function affectGroupStudentsForm(Group $group)
    {
        $affectedStudents = Student::where('group_id', $group->id)->with('user')->get();
        // Find other students who could be moved to this group (unassigned or from other groups)
        $unaffectedStudents = Student::where('group_id', '!=', $group->id)->orWhereNull('group_id')->with(['user', 'group.filiere'])->get();

        return view('admin.resources.groups-affect', compact('group', 'affectedStudents', 'unaffectedStudents'));
    }

    public function affectGroupStudents(Request $request, Group $group)
    {
        $data = $request->validate([
            'student_ids' => ['required', 'array'],
            'student_ids.*' => ['exists:students,id'],
        ]);

        Student::whereIn('id', $data['student_ids'])->update([
            'group_id' => $group->id
        ]);

        return back()->with('success', 'Étudiants affectés au groupe avec succès.');
    }

    public function modules()
    {
        return view('admin.resources.modules', [
            'items' => Module::with(['filiere', 'groups', 'professors.user'])->get(),
            'filieres' => Filiere::all(),
            'groups' => Group::all(),
            'professors' => Professor::with('user')->get(),
        ]);
    }

    public function storeModule(Request $request)
    {
        $data = $request->validate([
            'filiere_id' => ['required', 'exists:filieres,id'],
            'name' => ['required', 'string'],
            'code' => ['required', 'string', 'unique:modules'],
            'semester' => ['required', 'integer', 'min:1', 'max:6'],
            'credits' => ['required', 'integer', 'min:1'],
            'group_ids' => ['array'],
            'professor_ids' => ['array'],
        ]);

        $module = Module::create($data);
        $module->groups()->sync($data['group_ids'] ?? []);
        $module->professors()->sync($data['professor_ids'] ?? []);

        return back()->with('success', 'Module créé.');
    }

    public function editModule(Module $module)
    {
        $filieres = Filiere::all();
        $groups = Group::all();
        $professors = Professor::with('user')->get();
        return view('admin.resources.modules-edit', compact('module', 'filieres', 'groups', 'professors'));
    }

    public function updateModule(Request $request, Module $module)
    {
        $data = $request->validate([
            'filiere_id' => ['required', 'exists:filieres,id'],
            'name' => ['required', 'string'],
            'code' => ['required', 'string', 'unique:modules,code,' . $module->id],
            'semester' => ['required', 'integer', 'min:1', 'max:6'],
            'credits' => ['required', 'integer', 'min:1'],
            'group_ids' => ['array'],
            'professor_ids' => ['array'],
        ]);

        $module->update($data);
        $module->groups()->sync($data['group_ids'] ?? []);
        $module->professors()->sync($data['professor_ids'] ?? []);

        return redirect()->route('admin.modules')->with('success', 'Module mis à jour.');
    }

    public function destroyModule(Module $module)
    {
        $module->delete();
        return back()->with('success', 'Module supprimé.');
    }

    public function affectProfessorsForm(Module $module)
    {
        $module->load('professors.user');
        $allProfessors = Professor::with('user')->get();

        return view('admin.resources.modules-affect', compact('module', 'allProfessors'));
    }

    public function affectProfessors(Request $request, Module $module)
    {
        $data = $request->validate([
            'professor_ids' => ['required', 'array'],
            'professor_ids.*' => ['exists:professors,id'],
        ]);

        $module->professors()->sync($data['professor_ids']);

        return redirect()->route('admin.modules')->with('success', 'Professeurs affectés au module.');
    }

    public function rooms()
    {
        return view('admin.resources.rooms', ['items' => Room::withCount('reservations')->get()]);
    }

    public function storeRoom(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string'],
            'capacity' => ['required', 'integer', 'min:1'],
            'building' => ['nullable', 'string'],
            'equipment' => ['nullable', 'string'],
        ]);
        Room::create($data);

        return back()->with('success', 'Salle ajoutée.');
    }
}
