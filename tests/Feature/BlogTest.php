<?php

namespace Tests\Feature;

use Tests\TestCase;

class BlogTest extends TestCase
{
    public function test_blog_index_lists_articles_with_single_navbar_and_footer(): void
    {
        $response = $this->get(route('blog.index'));

        $response->assertOk();
        $response->assertSee('Ideas, tecnología y programación');
        $response->assertSee(route('blog.show', 'que-es-una-api-y-para-que-sirve'), false);
        $this->assertSame(1, substr_count($response->getContent(), '<nav class="bg-surface/80'));
    }

    public function test_blog_article_renders_content_and_structured_data(): void
    {
        $slug = 'como-funciona-un-chatbot-con-inteligencia-artificial';

        $response = $this->get(route('blog.show', $slug));

        $response->assertOk();
        $response->assertSee('href="#arquitectura-base"', false);
        $response->assertSee('id="arquitectura-base"', false);
        $response->assertSee('"@type":"BlogPosting"', false);
        $response->assertSee('data-copy-code', false);
    }

    public function test_unknown_article_returns_404(): void
    {
        $this->get(route('blog.show', 'no-existe'))->assertNotFound();
    }
}
