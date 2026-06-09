<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LessonLog;

class LessonLogController extends Controller
{
    public function index()
    {
        $logs = LessonLog::with(['professor.user', 'module'])->latest('date')->paginate(20);

        return view('admin.lesson-logs.index', compact('logs'));
    }
}
