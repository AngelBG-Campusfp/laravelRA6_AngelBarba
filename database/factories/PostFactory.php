<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactory extends Factory
{
    protected $model = Post::class;

    public function definition(): array
    {
        return [
            'user_id' => 1, // se sobreescribe en el seeder
            'title' => $this->faker->sentence(6),
            'content' => $this->faker->paragraphs(3, true),
            'excerpt' => $this->faker->text(100),
            'views' => $this->faker->numberBetween(0, 3000),
            'category' => $this->faker->randomElement(['tech', 'news', 'life']),
            'published_at' => $this->faker->optional()->dateTime(),
            'is_published' => $this->faker->boolean(70),
        ];
    }
}
