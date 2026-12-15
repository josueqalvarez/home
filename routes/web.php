<?php

use App\Http\Controllers\BlogController;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::get('/media/{filename}', function (string $filename) {
    abort_unless($filename === basename($filename), 404);

    $path = storage_path('app/public/'.$filename);
    abort_unless(is_file($path), 404);

    return response()->file($path);
})->where('filename', '.*')->name('media');

Route::get('/servicios', function () {
    return view('servicios');
})->name('servicios');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/proyectos', function () {
    return view('proyectos');
})->name('proyectos');

Route::get('/sobre-mi', function () {
    return view('sobre-mi');
})->name('sobre-mi');

Route::get('/contacto', function () {
    return view('contacto');
})->name('contacto');

Route::post('/contacto', function (Request $request) {
    $validated = $request->validate([
        'nombre' => 'required|string|max:255',
        'empresa' => 'nullable|string|max:255',
        'email' => 'required|email|max:255',
        'whatsapp' => 'nullable|string|max:50',
        'necesidad' => 'nullable|string|max:100',
        'mensaje' => 'required|string|max:2000',
    ]);

    // Here you can send email, store in database, or trigger a webhook.
    return redirect()->route('contacto')->with('success', '¡Gracias por contactarme! He recibido tu mensaje y te responderé a la brevedad.');
})->name('contacto.enviar');

Route::get('/sitemap.xml', function () {
    $urls = collect([
        route('inicio'),
        route('servicios'),
        route('blog.index'),
        route('proyectos'),
        route('sobre-mi'),
        route('contacto'),
    ])->merge(
        Article::query()
            ->where('published', true)
            ->get(['slug'])
            ->map(fn (Article $article): string => route('blog.show', ['slug' => $article->slug]))
    );

    return response()
        ->view('sitemap', ['urls' => $urls])
        ->header('Content-Type', 'application/xml');
})->name('sitemap');
