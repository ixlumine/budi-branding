<?php

namespace Database\Factories;

use App\Models\Blog;
use Illuminate\Database\Eloquent\Factories\Factory;

class BlogCommentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'blog_id' => Blog::inRandomOrder()->first()?->id ?? Blog::factory(),
            'author_name' => fake()->name(),
            'content' => fake()->sentences(2, true),
        ];
    }
}