<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Module;
use Illuminate\Http\Request;

class ModuleApiController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isStudent()) {
            $modules = $user->student->group->modules()->with(['professors.user', 'filiere'])->get();
        } elseif ($user->isProfessor()) {
            $modules = $user->professor->teachingModules()->with(['groups', 'filiere'])->get();
        } else {
            $modules = Module::with(['filiere', 'groups', 'professors.user'])->get();
        }

        return response()->json(['data' => $modules]);
    }

    public function show(Module $module)
    {
        $module->load(['filiere', 'groups', 'professors.user', 'materials', 'announcements']);

        return response()->json(['data' => $module]);
    }
}
