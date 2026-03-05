<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run()
    {

    \App\Models\Role::factory(3)->create();

    \App\Models\User::factory(10)->create();

    \App\Models\Project::factory(10)
        ->hasTasks(3)
        ->create();

    \App\Models\Message::factory(5)->create();

    \App\Models\Reply::factory(5)->create();

    }
}
