<?php

namespace Database\Seeders;

use App\Models\User;
// ADD THIS LINE BELOW
use Illuminate\Support\Facades\Hash; 
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\User::create([
        'username' => 'admin01', // Add this
        'name' => 'Admin User',
        'password' => Hash::make('password'),
        'role' => 'admin',
        ]);
    }
}