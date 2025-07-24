<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Models\Course;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ModuleController extends Controller
{
    public function index($courseId)
    {
        $course = $this->getCourse($courseId);

        $modules = Module::where('course_id', $courseId)
            ->latest()
            ->paginate(10);

        return Inertia::render('Admin/Course/Show', [
            'course' => $course,
            'modules' => $modules,
        ]);
    }

    public function create($courseId)
    {
        $course = $this->getCourse($courseId);

        return Inertia::render('Admin/Module/Create', [
            'course' => $course,
        ]);
    }

    public function store($courseId, Request $request)
    {
        $course = $this->getCourse($courseId);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $course->modules()->create($validated);

        return redirect()->route('admin.courses.modules.index', $courseId);
    }

    public function edit($courseId, $id)
    {
        $course = $this->getCourse($courseId);
        $module = Module::findOrFail($id);

        return Inertia::render('Admin/Module/Edit', [
            'course' => $course,
            'module' => $module,
        ]);
    }

    public function update($courseId, $id, Request $request)
    {
        $this->getCourse($courseId); // validasi keberadaan course
        $module = Module::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $module->update($validated);

        return redirect()->route('admin.courses.modules.index', $courseId);
    }

    public function destroy($courseId, $id)
    {
        $this->getCourse($courseId); // validasi keberadaan course
        $module = Module::findOrFail($id);
        $module->delete();

        return redirect()->route('admin.courses.modules.index', $courseId);
    }

    private function getCourse($courseId)
    {
        return Course::findOrFail($courseId);
    }
}
