<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cek apakah pengguna sudah ada untuk mencegah duplikasi
        $user = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Ega',
                'email' => 'admin@gmail.com',
                'password' => bcrypt('admin123'), // Password lebih aman
                'avatar' => null,
                'bio' => null,
            ]
        );

        // Cari peran 'admin' berdasarkan nama, bukan ID
        $role = Role::where('name', 'admin')->first();

        // Jika peran ada, tetapkan ke pengguna
        if ($role) {
            $user->assignRole($role);
        }
    }
}
