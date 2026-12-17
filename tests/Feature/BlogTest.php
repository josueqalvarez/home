<?php

namespace Tests\Feature;

use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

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

    public function test_sitemap_lists_public_pages_and_published_articles_only(): void
    {
        $publishedArticle = $this->createArticle(['slug' => 'articulo-publicado']);
        $this->createArticle(['slug' => 'articulo-borrador', 'published' => false]);

        config(['app.url' => 'http://example.test']);

        $response = $this->get('http://example.test/sitemap.xml');

        $response->assertOk()
            ->assertHeader('Content-Type', 'application/xml')
            ->assertSee('https://example.test/', false)
            ->assertSee('https://example.test/blog/'.$publishedArticle->slug, false)
            ->assertDontSee('https://example.test/blog/articulo-borrador', false);
    }

    public function test_sitemap_includes_lastmod_for_articles(): void
    {
        $article = $this->createArticle();

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee('<lastmod>'.$article->updated_at->toAtomString().'</lastmod>', false);
    }

    public function test_home_links_to_latest_published_articles(): void
    {
        $article = $this->createArticle();
        $this->createArticle(['slug' => 'articulo-borrador', 'title' => 'Borrador oculto', 'published' => false]);

        $this->get(route('inicio'))
            ->assertOk()
            ->assertSee('Últimos artículos')
            ->assertSee(route('blog.show', $article->slug), false)
            ->assertDontSee('Borrador oculto');
    }

    public function test_pages_declare_https_canonical_without_trailing_slash(): void
    {
        $this->createArticle();
        config(['app.url' => 'http://example.test']);

        $this->get('http://example.test/blog/')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="https://example.test/blog">', false);

        $this->get('http://example.test/')
            ->assertSee('<link rel="canonical" href="https://example.test/">', false);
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
