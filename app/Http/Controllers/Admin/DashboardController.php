<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Course;
use App\Models\Review;
use App\Models\Post;
use App\Models\Transaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $totalUsersWithSuccessTransaction = User::whereHas('transactions', function ($query) {
            $query->where('status', 'success');
        })->count();
        $totalCourses = Course::count();

        $totalReviews = Review::count();
        $totalPosts = Post::count();

        return inertia('Admin/Dashboard/Index', [
            'stats' => [
                'users_with_success_transaction' => $totalUsersWithSuccessTransaction,
                'total_courses' => $totalCourses,
                'total_reviews' => $totalReviews,
                'total_posts' => $totalPosts,
            ]
        ]);
    }
}
