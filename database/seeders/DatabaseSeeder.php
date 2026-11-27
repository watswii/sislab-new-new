<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin PTIPD',
            'email'    => 'admin@ptipd',
            'password' => Hash::make('ptipd'),
            'role'     => 'super_admin',
            'no_hp'    => '081234567890',
        ]);
    }
}