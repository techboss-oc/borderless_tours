<?php

namespace Database\Factories;

use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<BlogPost> */
class BlogPostFactory extends Factory
{
    protected $model = BlogPost::class;

    public function definition(): array
    {
        return [
            'blog_category_id' => BlogCategoryFactory::new(),
            'user_id' => User::factory(),
            'title' => ucfirst(fake()->unique()->sentence(6)),
            'excerpt' => fake()->sentence(18),
            'content' => fake()->paragraphs(4, true),
            'status' => 'published',
            'published_at' => now()->subDay(),
            'is_featured' => false,
            'views' => 0,
        ];
    }
}
