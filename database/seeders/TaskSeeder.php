<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Task::create([
            'title' => 'Complete Laravel assignment',
            'description' => 'Finish all tasks before deadline',
            'is_completed' => false,
        ]);

        Task::create([
            'title' => 'Study Laravel Controllers',
            'description' => 'Understand controllers',
            'is_completed' => true,
        ]);

        Task::create([
            'title' => 'Practice Blade Templates',
            'description' => 'Learn Blade syntax',
            'is_completed' => false,
        ]);
    }
}