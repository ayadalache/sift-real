<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Demo User',
            'email' => 'demo@sift.test',
            'password' => bcrypt('password'),
        ]);

        $work = $user->categories()->create(['name' => 'Work', 'color' => '#4F7A5C']);
        $personal = $user->categories()->create(['name' => 'Personal', 'color' => '#B5674A']);

        $user->tasks()->create(['title' => 'Finish portfolio README', 'category_id' => $work->id, 'priority' => 'high', 'due_date' => now()]);
        $user->tasks()->create(['title' => 'Review pull requests', 'category_id' => $work->id, 'priority' => 'medium', 'due_date' => now()->addDay()]);
        $user->tasks()->create(['title' => 'Water the plants', 'category_id' => $personal->id, 'priority' => 'low', 'due_date' => now()->subDay()]);
        $user->tasks()->create(['title' => 'Plan weekend trip', 'category_id' => $personal->id, 'priority' => 'medium', 'due_date' => now()->addWeek()]);
    }
}
