<?php

namespace Database\Seeders;
use App\Models\User;
use App\Models\Category;
use App\Models\Task;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
    $this->call([
        CategorySeeder::class,
        UserSeeder::class,
    ]);    

    Task::factory(20)->create();
}
}