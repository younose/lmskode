<?php

use App\Http\Controllers\Admin\LessonController;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Member\ProfileController;
use App\Http\Controllers\Member\TransactionController;
use App\Http\Controllers\Web\CartController;
use App\Http\Controllers\Web\CheckoutController;
use App\Http\Controllers\Web\CourseController;
use App\Http\Controllers\Web\PostController;
use Illuminate\Support\Facades\Route;

use Inertia\Inertia;

Route::get('/', [App\Http\Controllers\Web\HomepageController::class, 'index'])->name('homepage');

Route::prefix('admin')->group(function () {

    //middleware "auth"
    Route::group(['middleware' => ['auth', 'role:admin']], function () {

        //route dashboard
        Route::get('/dashboard', App\Http\Controllers\Admin\DashboardController::class)->name('admin.dashboard');
        //route category
        Route::resource('/categories', App\Http\Controllers\Admin\CategoryController::class);
        Route::resource('/courses', App\Http\Controllers\Admin\CourseController::class)->names('admin.courses');
        //tags
        Route::resource('/tags', App\Http\Controllers\Admin\TagController::class)->names('admin.tags');
        Route::resource('/posts', App\Http\Controllers\Admin\PostController::class)->names('admin.posts');

        Route::get('/profile', [AdminProfileController::class, 'index'])->name('admin.profile.index');
        Route::put('/profile', [AdminProfileController::class, 'update'])->name('admin.profile.update');

        Route::prefix('courses/{course}')->group(function () {
            Route::get('/modules', [ModuleController::class, 'index'])->name('admin.courses.modules.index');
            Route::get('/modules/create', [ModuleController::class, 'create'])->name('admin.courses.modules.create');
            Route::post('/modules', [ModuleController::class, 'store'])->name('admin.courses.modules.store');
            Route::get('/modules/{module}/edit', [ModuleController::class, 'edit'])->name('admin.courses.modules.edit');
            Route::put('/modules/{module}', [ModuleController::class, 'update'])->name('admin.courses.modules.update');
            Route::delete('/modules/{module}', [ModuleController::class, 'destroy'])->name('admin.courses.modules.destroy');

            Route::prefix('modules/{module}')->group(function () {
                Route::get('/lessons', [LessonController::class, 'index'])->name('admin.courses.modules.lessons.index');
                Route::get('/lessons/create', [LessonController::class, 'create'])->name('admin.courses.modules.lessons.create');
                Route::post('/lessons', [LessonController::class, 'store'])->name('admin.courses.modules.lessons.store');
                Route::get('/lessons/{lesson}/edit', [LessonController::class, 'edit'])->name('admin.courses.modules.lessons.edit');
                Route::put('/lessons/{lesson}', [LessonController::class, 'update'])->name('admin.courses.modules.lessons.update');
                Route::delete('/lessons/{lesson}', [LessonController::class, 'destroy'])->name('admin.courses.modules.lessons.destroy');
            });
        });
        Route::get('/transactions', [AdminTransactionController::class, 'index'])->name('admin.transactions.index');
        Route::get('/transactions/{invoice}', [AdminTransactionController::class, 'show'])->name('admin.transactions.show');
        Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
    });
});

Route::get('/courses/{slug}', [CourseController::class, 'show'])->name('course.detail');

Route::post('/courses/{slug}/review', [CourseController::class, 'storeReview'])->name('course.review.store');

Route::middleware('auth')->group(function () {
    // Route cart item
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy');  // Hilangkan \d+ sementara untuk debug

    // Route::get('/checkout', [CartController::class, 'index'])->name('checkout');
    Route::post('/checkout', [CartController::class, 'checkout'])->name('checkout.create');
});

// Rute callback tanpa CSRF karena diakses oleh Midtrans
Route::post('/midtrans/callback', [CheckoutController::class, 'callback'])->name('midtrans.callback');
Route::get('/posts', [PostController::class, 'index'])->name('post.index');

Route::get('/articles/{slug}', [PostController::class, 'show'])->name('articles.show');



Route::middleware(['auth'])->prefix('member')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Member\DashboardController::class, 'index'])->name('member.dashboard');
    Route::get('/courses', [App\Http\Controllers\Member\CourseController::class, 'index'])->name('member.courses');
    Route::get('/courses/{course:slug}/lesson/{lesson}', [App\Http\Controllers\Member\CourseController::class, 'show'])->name('member.courses.show');
    Route::post('/courses/{course:slug}/lesson/{lesson}/complete', [App\Http\Controllers\Member\CourseController::class, 'markLessonComplete'])->name('member.courses.lesson.complete');

    Route::get('/transactions', [TransactionController::class, 'index'])->name('member.transactions.index');
    Route::get('/transactions/{invoice}', [TransactionController::class, 'show'])->name('member.transactions.show');

    Route::get('/profile', [ProfileController::class, 'index'])->name('member.profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('member.profile.update');
});
