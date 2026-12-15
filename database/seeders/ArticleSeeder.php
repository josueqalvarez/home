<?php

namespace Database\Seeders;
use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = config('blog.articles', []);

        foreach ($articles as $slug => $data) {
            Article::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $data['title'],
                    'slug' => $slug,
                    'category' => $data['category'],
                    'excerpt' => $data['excerpt'],
                    'description' => $data['description'],
                    'date' => $data['date'],
                    'read_time' => $data['read_time'],
                    'featured' => $data['featured'],
                    'sections' => $data['sections'],
                    'published' => true,
                    'published_at' => $data['date'],
                ]
            );
        }
    }
}
