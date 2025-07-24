<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()
            ->whereDoesntHave('roles', fn($q) => $q->where('name', 'admin'))
            ->select(['id', 'name', 'email', 'avatar', 'bio', 'email_verified_at', 'created_at'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%$search%")
                        ->orWhere('email', 'like', "%$search%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString()
            ->through(fn($user) => $this->formatUser($user));

        return Inertia::render('Admin/Users/Index', [
            'users' => $users,
        ]);
    }

    private function formatUser(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'avatar' => $user->avatar,
            'bio' => $user->bio,
            'email_verified_at' => optional($user->email_verified_at)->format('d M Y H:i'),
            'created_at' => $user->created_at->format('d M Y H:i'),
        ];
    }
}
