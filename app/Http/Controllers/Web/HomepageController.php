<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\Post;

class HomepageController extends Controller
{
    public function index()
    {
        $categories = Category::all();

        $courses = Course::with(['category', 'modules.lessons', 'reviews'])
            ->where('status', 'published')
            ->get()
            ->map(function ($course) {
                $course->total_lessons = $course->modules->sum(fn($module) => $module->lessons->count());
                $course->average_rating = $course->reviews->avg('rating') ?? 0;
                return $course;
            })
            ->groupBy('category_id');

        // Ambil artikel terbaru
        $articles = Post::latest()
            ->take(6)
            ->with('author')  // Mengambil data relasi 'author'
            ->get();

        return inertia('Web/Homepage', [
            'categories' => $categories,
            'courses' => $courses,
            'articles' => $articles,
        ]);
    }
}
