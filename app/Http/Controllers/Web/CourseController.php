<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class CourseController extends Controller
{
    public function show($slug)
    {
        $course = Course::with([
            'user',
            'modules.lessons' => function ($query) {
                $query->select(['id', 'module_id', 'order', 'title', 'is_free'])
                    ->orderBy('order', 'asc');
            },
            'reviews.user'
        ])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $user = Auth::user();
        $canReview = false;
        $hasReviewed = false;
        $hasPurchased = false;

        if ($user) {

            $hasPurchased = $course->details()
                ->whereHas('transaction', function ($query) use ($user) {
                    $query->where('user_id', $user->id)
                        ->where('status', 'success');
                })
                ->exists();

            $canReview = $hasPurchased;


            $hasReviewed = Review::where('user_id', $user->id)
                ->where('course_id', $course->id)
                ->exists();
        }

        $averageRating = $course->reviews->count() > 0
            ? round($course->reviews->avg('rating'), 1)
            : 0;


        $lessons = $course->modules->pluck('lessons')->flatten();
        $firstLesson = $lessons->sortBy('order')->first();
        $firstLessonId = $firstLesson ? $firstLesson->id : null;

        $enrolledCount = User::whereHas('transactions', function ($query) use ($course) {
            $query->where('status', 'success')
                ->whereHas('details', function ($q) use ($course) {
                    $q->where('course_id', $course->id);
                });
        })->count();


        $enrolledUsers = User::whereHas('transactions', function ($query) use ($course) {
            $query->where('status', 'success')
                ->whereHas('details', function ($q) use ($course) {
                    $q->where('course_id', $course->id);
                });
        })->select(['id', 'name', 'avatar'])->get();

        return Inertia::render('Web/CourseDetail', [
            'course' => array_merge($course->toArray(), [
                'first_lesson_id' => $firstLessonId
            ]),
            'canReview' => $canReview && !$hasReviewed,
            'averageRating' => $averageRating,
            'hasPurchased' => $hasPurchased,
            'enrolledCount' => $enrolledCount,
            'enrolledUsers' => $enrolledUsers,
        ]);
    }

    public function storeReview(Request $request, $slug)
    {
        try {
            $course = Course::where('slug', $slug)->firstOrFail();
            $user = Auth::user();

            if (!$user) {
                return response()->json(['message' => 'Anda harus login untuk memberikan review.'], 401);
            }


            $hasAccess = $course->details()
                ->whereHas('transaction', function ($query) use ($user) {
                    $query->where('user_id', $user->id)
                        ->where('status', 'success');
                })
                ->exists();

            if (!$hasAccess) {
                return response()->json(['message' => 'Anda belum membeli kursus ini.'], 403);
            }


            $hasReviewed = Review::where('user_id', $user->id)
                ->where('course_id', $course->id)
                ->exists();

            if ($hasReviewed) {
                return response()->json(['message' => 'Anda sudah memberikan review untuk kursus ini.'], 403);
            }


            $validated = $request->validate([
                'rating' => 'required|integer|min:1|max:5',
                'review' => 'required|string|max:1000',
            ]);


            Review::create([
                'user_id' => $user->id,
                'course_id' => $course->id,
                'rating' => $validated['rating'],
                'review' => $validated['review'],
            ]);


            return response()->json([
                'success' => true,
                'message' => 'Review berhasil disimpan!'
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak valid.',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan review.'
            ], 500);
        }
    }
}
