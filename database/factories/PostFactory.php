<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title'       => $this->faker->sentence(),
            'content'     => $this->faker->paragraph(),
            'is_archived' => $this->faker->boolean(20), 
            'user_id'     => User::factory(),
        ];
    }
}
