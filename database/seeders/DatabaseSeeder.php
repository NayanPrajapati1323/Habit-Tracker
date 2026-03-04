<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Routine;
use App\Models\Task;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Regular User
        $user = User::create([
            'name' => 'John Doe',
            'email' => 'user@user.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // Create a default routine and tasks for the user
        $routine = Routine::create([
            'user_id' => $user->id,
            'name' => 'Morning Routine',
            'is_active' => true,
            'is_locked' => true,
        ]);

        Task::create([
            'routine_id' => $routine->id,
            'title' => 'Wake up at 6 AM',
            'type' => 'daily',
        ]);

        Task::create([
            'routine_id' => $routine->id,
            'title' => 'Read 10 pages',
            'type' => 'daily',
        ]);

        Task::create([
            'routine_id' => $routine->id,
            'title' => 'Go to gym',
            'type' => 'daily',
        ]);

        Task::create([
            'routine_id' => $routine->id,
            'title' => 'Weekly Groceries',
            'type' => 'weekly',
        ]);
    }
}
