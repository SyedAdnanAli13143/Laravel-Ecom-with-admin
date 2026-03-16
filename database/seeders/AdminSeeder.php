<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@anabiya.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
            ]
        );
        // Set role directly to bypass $fillable protection
        $admin->role = 'superadmin';
        $admin->save();
    }
}
