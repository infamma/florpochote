<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = $this->faker->unique()->sentence(4);

        return [
            'user_id' => \App\Models\User::factory(), // Crea un usuario para este post
            'title' => $title,
            'slug' => Str::slug($title),
            'excerpt' => $this->faker->paragraph(2),
            'body' => $this->faker->paragraphs(6, true),
            'image_path' => 'https://picsum.photos/seed/' . Str::random(8) . '/1200/800', // Imagen de ejemplo
            'published_at' => $this->faker->optional()->dateTimeThisYear(),
            'status' => $this->faker->randomElement(['PUBLISHED', 'DRAFT']),
        ];
    }
}
