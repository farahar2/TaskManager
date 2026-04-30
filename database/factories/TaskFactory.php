<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(4),

            'description' => $this->faker->paragraph(2),
  
            'status' => $this->faker->randomElement([
                'à faire',
                'en cours',
                'terminé',
            ]),

            'due_date' => $this->faker->dateTimeBetween(
                'now',
                '+30 days'
            ),

            'user_id' => User::inRandomOrder()->first()->id,

            'category_id' => Category::inRandomOrder()->first()->id,
        ];
    }
}