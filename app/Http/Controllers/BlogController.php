<?php

namespace App\Http\Controllers;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        $articles = $this->articles();

        return view('blog.index', [
            'articles' => $articles,
            'featured' => $articles->firstWhere('featured', true) ?? $articles->first(),
            'categories' => config('blog.categories'),
        ]);
    }

    public function show(string $slug): View
    {
        $articles = $this->articles();
        $article = $articles->get($slug);

        abort_if($article === null, 404);

        return view('blog.show', [
            'article' => $article,
            'related' => $articles->except($slug)->take(2),
        ]);
    }

    /**
     * @return Collection<string, array<string, mixed>>
     */
    private function articles(): Collection
    {
        return collect(config('blog.articles'))->map(function (array $article, string $slug): array {
            $date = Carbon::parse($article['date'])->locale('es');

            return $article + [
                'slug' => $slug,
                'date_iso' => $date->toDateString(),
                'date_label' => $date->translatedFormat('d M Y'),
            ];
        });
    }
}
