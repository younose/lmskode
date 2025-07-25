<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profil pengguna.
     */
    public function index()
    {
        $user = Auth::user();

        return Inertia::render('Member/Profile/Index', [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => $user->avatar,
                'bio' => $user->bio,
                'email_verified_at' => $user->email_verified_at ? $user->email_verified_at->format('d M Y H:i') : null,
            ],
        ]);
    }

    /**
     * Memperbarui data profil pengguna.
     */
    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'bio' => 'nullable|string|max:1000',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);


        if ($request->hasFile('avatar')) {

            if ($user->getRawOriginal('avatar') && Storage::disk('public')->exists('avatars/' . $user->getRawOriginal('avatar'))) {
                Storage::disk('public')->delete('avatars/' . $user->getRawOriginal('avatar'));
            }


            $filename = $request->file('avatar')->hashName();
            $request->file('avatar')->storeAs('avatars', $filename, 'public');
            $validated['avatar'] = $filename;
        } else {

            unset($validated['avatar']);
        }

        $user->update($validated);

        return redirect()->back()->with('success', 'Profil berhasil diperbarui.');
    }
}
