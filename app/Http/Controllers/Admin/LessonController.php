<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Inertia\Inertia;

class LessonController extends Controller
{
    public function index($courseId, $moduleId)
    {
        $module = $this->getValidatedModule($courseId, $moduleId);

        $lessons = Lesson::where('module_id', $moduleId)
            ->orderBy('order')
            ->paginate(10);

        return Inertia::render('Admin/Lesson/Index', [
            'module' => $module,
            'course' => $module->course,
            'lessons' => $lessons,
        ]);
    }

    public function create($courseId, $moduleId)
    {
        $module = $this->getValidatedModule($courseId, $moduleId);

        return Inertia::render('Admin/Lesson/Create', [
            'module' => $module,
            'course' => $module->course,
        ]);
    }

    public function store(Request $request, $courseId, $moduleId)
    {
        $module = $this->getValidatedModule($courseId, $moduleId);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:video,text',
            'content' => 'nullable|string',
            'video_url' => 'nullable|url',
            'is_free' => 'boolean',
            'order' => 'required|integer|min:0',
        ]);

        $module->lessons()->create($validated);

        return redirect()
            ->route('admin.courses.show', $courseId)
            ->with('success', 'Pelajaran berhasil ditambahkan.');
    }

    public function edit($courseId, $moduleId, $lessonId)
    {
        $module = $this->getValidatedModule($courseId, $moduleId);

        $lesson = Lesson::where('module_id', $moduleId)->findOrFail($lessonId);

        return Inertia::render('Admin/Lesson/Edit', [
            'module' => $module,
            'course' => $module->course,
            'lesson' => $lesson,
        ]);
    }

    public function update(Request $request, $courseId, $moduleId, $lessonId)
    {
        $module = $this->getValidatedModule($courseId, $moduleId);

        $lesson = Lesson::where('module_id', $moduleId)->findOrFail($lessonId);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:video,text',
            'content' => 'nullable|string',
            'video_url' => 'nullable|url',
            'is_free' => 'boolean',
            'order' => 'required|integer|min:0',
        ]);

        $lesson->update($validated);

        return redirect()
            ->route('admin.courses.show', $courseId)
            ->with('success', 'Pelajaran berhasil diperbarui.');
    }

    public function destroy($courseId, $moduleId, $lessonId)
    {
        $module = $this->getValidatedModule($courseId, $moduleId);

        $lesson = Lesson::where('module_id', $moduleId)->findOrFail($lessonId);
        $lesson->delete();

        return redirect()
            ->back()
            ->with('success', 'Pelajaran berhasil dihapus.');
    }

    /**
     * Pastikan module milik course terkait.
     */
    private function getValidatedModule($courseId, $moduleId)
    {
        $module = Module::with('course')->findOrFail($moduleId);

        if ($module->course_id != $courseId) {
            abort(404, 'Modul tidak ditemukan untuk kursus ini.');
        }

        return $module;
    }
}
