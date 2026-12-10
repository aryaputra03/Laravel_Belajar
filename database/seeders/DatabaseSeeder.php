<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $demo = User::factory()->create([
            'name' => 'Demo User',
            'email' => 'demo@example.com',
            'password' => 'password',
        ]);

        $users = User::factory()->count(2)->create()->prepend($demo);

        foreach ($users as $user) {
            $user->tasks()->saveMany(Task::factory()->count(15)->make());
        }
    }
}
