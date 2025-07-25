<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Progres;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $perPage = 9;

        $courses = Course::query()
            ->where('status', 'published')
            ->when(
                !$user, // Jika tidak ada user yang login, tampilkan semua kursus gratis saja
                fn($query) => $query->whereHas('modules.lessons', fn($query) => $query->where('is_free', true))
            )
            ->when(
                $user, // Jika ada user yang login, tampilkan semua kursus yang telah dibeli oleh user
                fn($query) =>
                $query->whereHas(
                    'details.transaction',
                    fn($q) => $q->where('user_id', $user->id)->where('status', 'success')
                )
            )
            ->with([
                'modules.lessons:id,module_id,order'
            ])
            ->select(['id', 'title', 'slug', 'image'])
            ->orderBy('title')
            ->paginate($perPage)
            ->withQueryString()
            ->through(fn($course) => $this->formatCourseWithProgress($course, $user->id));

        return Inertia::render('Member/Courses/Index', [
            'courses' => $courses,
        ]);
    }


    public function show(Course $course, $lessonId, Request $request)
    {
        $user = Auth::user();
        $userId = $user ? $user->id : null; // Handle jika user guest

        // Load course dengan module dan lessons (lakukan ini dulu agar bisa cek per lesson)
        $course->load([
            'modules.lessons' => fn($q) =>
            $q->orderBy('order')
                ->select([
                    'id',
                    'module_id',
                    'title',
                    'type',
                    'content',
                    'video_url',
                    'is_free',
                    'order'
                ])
        ]);

        // Urutkan modul berdasarkan created_at
        $course->modules = $course->modules->sortBy('created_at')->values();
        $allLessons = $course->modules->flatMap->lessons;

        // Ambil pelajaran yang dipilih
        $selectedLesson = $allLessons->firstWhere('id', $lessonId);

        if (!$selectedLesson && $allLessons->isNotEmpty()) {
            return redirect()->route('member.courses.show', [$course->slug, $allLessons->first()->id]);
        }

        // Cek akses untuk lesson ini
        $hasAccessToCourse = $userId ? $this->userHasAccess($userId, $course) : false;
        $isLessonFree = $selectedLesson ? $selectedLesson->is_free : false;
        $lessonUnavailable = !$isLessonFree && !$hasAccessToCourse; // Flag baru untuk frontend

        // Jika unavailable, jangan pass konten sensitif (content/video_url)
        if ($lessonUnavailable) {
            $selectedLessonData = $selectedLesson ? $selectedLesson->only([
                'id',
                'title',
                'type',
                'is_free',
                'order'
            ]) : null; // Hanya info dasar, tanpa content/video
        } else {
            $selectedLessonData = $selectedLesson ? $selectedLesson->only([
                'id',
                'title',
                'type',
                'content',
                'video_url',
                'is_free',
                'order'
            ]) : null;
        }

        // Ambil progress user (hanya jika user login)
        $progress = $userId ? Progres::where('user_id', $userId)
            ->whereIn('lesson_id', $allLessons->pluck('id'))
            ->pluck('is_completed', 'lesson_id') : [];

        return Inertia::render('Member/Courses/Show', [
            'course' => $course->only(['id', 'title', 'slug', 'modules']),
            'selectedLesson' => $selectedLessonData,
            'progress' => $progress,
            'lessonId' => $lessonId,
            'lessonUnavailable' => $lessonUnavailable, // Pass flag ini ke props
            'hasAccessToCourse' => $hasAccessToCourse,
        ]);
    }
    // Fungsi untuk cek apakah lesson gratis
    private function isLessonFree(Course $course, $lessonId)
    {
        $lesson = $course->modules->flatMap->lessons->firstWhere('id', $lessonId);
        return $lesson ? $lesson->is_free : false;
    }



    public function markLessonComplete(Request $request, Course $course, $lessonId)
    {
        $user = Auth::user();

        if (!$this->userHasAccess($user->id, $course)) {
            return response()->json(['message' => 'Anda belum membeli kursus ini.'], 403);
        }

        $allLessons = $course->modules->flatMap->lessons;
        $lesson = $allLessons->firstWhere('id', $lessonId);

        if (!$lesson) {
            return response()->json(['message' => 'Pelajaran tidak ditemukan.'], 404);
        }

        Progres::updateOrCreate(
            ['user_id' => $user->id, 'lesson_id' => $lessonId],
            ['is_completed' => true]
        );

        $currentIndex = $allLessons->search(fn($l) => $l->id == $lessonId);
        $nextLesson = $allLessons->slice($currentIndex + 1)->first();

        return response()->json([
            'message' => 'Pelajaran ditandai sebagai selesai.',
            'next_lesson_id' => $nextLesson?->id,
        ]);
    }

    /**
     * Cek apakah user punya akses ke kursus
     */
    private function userHasAccess(int $userId, Course $course): bool
    {
        return $course->details()
            ->whereHas(
                'transaction',
                fn($q) =>
                $q->where('user_id', $userId)->where('status', 'success')
            )->exists();
    }

    /**
     * Format data course dengan progress user
     */
    private function formatCourseWithProgress(Course $course, int $userId): array
    {
        $lessons = $course->modules->flatMap->lessons;
        $total = $lessons->count();

        $completed = Progres::where('user_id', $userId)
            ->whereIn('lesson_id', $lessons->pluck('id'))
            ->where('is_completed', true)
            ->count();

        $percentage = $total > 0 ? round(($completed / $total) * 100) : 0;
        $firstLesson = $lessons->sortBy('order')->first();

        return [
            'id' => $course->id,
            'title' => $course->title,
            'slug' => $course->slug,
            'image' => $course->image,
            'first_lesson_id' => $firstLesson?->id,
            'total_lessons' => $total,
            'completed_lessons' => $completed,
            'progress_percentage' => $percentage,
        ];
    }
}
