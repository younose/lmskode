<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): string|null
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'TinyMCEApiKey' => config('tinymce.api_key'),
            'auth' => [
                'user' => $request->user() ? [
                    'id' => $request->user()->id,
                    'name' => $request->user()->name,
                    'email' => $request->user()->email,
                    'avatar' => $request->user()->avatar,
                    'roles' => $request->user()->getRoleNames(),
                ] : null,
            ],
            'flash' => [
                'success' => $request->session()->get('success'),
                'error' => $request->session()->get('error'),
            ],
            // Tambahkan cart data untuk semua halaman
            'cart' => $request->user() ? [
                'count' => \App\Models\Cart::where('user_id', $request->user()->id)->count(),
                'items' => \App\Models\Cart::where('user_id', $request->user()->id)
                    ->with('course')
                    ->get()
                    ->map(function ($item) {
                        return [
                            'id' => $item->id,
                            'course_id' => $item->course_id,
                            'price' => $item->price,
                            'course' => [
                                'id' => $item->course->id,
                                'title' => $item->course->title,
                                'price' => $item->course->price,
                            ]
                        ];
                    }),
            ] : ['count' => 0, 'items' => []],
        ];
    }
}
