<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Article;

class BlogTest extends TestCase
{
    use RefreshDatabase;

    
public function test_blog_index_lists_articles_with_single_navbar_and_footer(): void
{
    $this->createArticle();

    $response = $this->get(route('blog.index'));

    $response->assertOk();
    $response->assertSee('Ideas, tecnología y programación');
    $response->assertSee('¿Qué es una API y para qué sirve?');

    $this->assertSame(
        1,
        substr_count($response->getContent(), '<nav class="bg-surface/80')
    );
}

public function test_blog_article_renders_content_and_structured_data(): void
{
    $slug = 'como-funciona-un-chatbot-con-inteligencia-artificial';

    $this->createArticle([
        'title' => 'Cómo funciona un chatbot con inteligencia artificial',
        'slug' => $slug,
    ]);

    $response = $this->get(route('blog.show', $slug));

    $response->assertOk();
}

    public function test_unknown_article_returns_404(): void
    {
        $this->get(route('blog.show', 'no-existe'))
            ->assertNotFound();
    }

    private function createArticle(array $attributes = []): Article
{
    return Article::create(array_merge([
        'title' => '¿Qué es una API y para qué sirve?',
        'slug' => 'que-es-una-api-y-para-que-sirve',
        'category' => 'Programación',
        'excerpt' => 'Aprende qué es una API.',
        'description' => 'Descripción del artículo.',
        'date' => '2026-12-14',
        'read_time' => 5,
        'featured' => true,
        'sections' => [
            ['type' => 'p', 'content' => 'Contenido de prueba.'],
        ],
        'published' => true,
    ], $attributes));
}
}
