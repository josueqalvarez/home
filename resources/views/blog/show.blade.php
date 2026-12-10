@php
    $structuredData = [
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'headline' => $article['title'],
        'description' => $article['description'],
        'datePublished' => $article['date_iso'],
        'articleSection' => $article['category'],
        'inLanguage' => 'es',
        'mainEntityOfPage' => route('blog.show', $article['slug']),
        'author' => ['@type' => 'Person', 'name' => 'Josue Q. Alvarez'],
    ];
@endphp
<x-layout :title="$article['title'] . ' | Blog'" active="blog" :metaDescription="$article['description']">
    <script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>

    <div class="tech-grid">
        <article class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-12">

            <div class="max-w-3xl mx-auto mb-8">
                <a href="{{ route('blog.index') }}" class="group inline-flex items-center gap-2 font-label-caps text-label-caps text-secondary hover:text-secondary-fixed transition-colors duration-200">
                    <span class="transition-transform duration-200 group-hover:-translate-x-1" aria-hidden="true">←</span>
                    <span>Volver al blog</span>
                </a>
            </div>

            {{-- Encabezado --}}
            <header class="max-w-3xl mx-auto mb-12">
                <div class="flex flex-wrap items-center gap-4 mb-6">
                    <span class="inline-block px-3 py-1.5 bg-surface-container-low border border-outline-variant/20 rounded text-secondary font-label-caps text-label-caps">{{ $article['category'] }}</span>
                    <div class="flex items-center gap-2 text-on-surface-variant font-label-caps text-label-caps">
                        <time datetime="{{ $article['date_iso'] }}">{{ $article['date_label'] }}</time>
                        <span class="text-outline-variant" aria-hidden="true">•</span>
                        <span>{{ $article['read_time'] }} min de lectura</span>
                    </div>
                </div>
                <h1 class="font-display-lg-mobile md:font-headline-md lg:font-display-lg text-display-lg-mobile md:text-headline-md lg:text-display-lg text-primary mb-6">{{ $article['title'] }}</h1>
                <p class="font-body-lg text-body-lg text-on-surface-variant">{{ $article['description'] }}</p>
            </header>

            {{-- Imagen de portada del artículo (alto 256px / 460px en escritorio) --}}
            <figure class="max-w-5xl mx-auto mb-16">
                <div class="relative h-64 md:h-[460px] bg-surface-container-lowest border border-outline-variant/20 rounded-lg flex items-center justify-center">
                    <span class="node node-tl bg-secondary"></span>
                    <span class="node node-br bg-secondary"></span>
                    <span class="font-label-caps text-label-caps text-on-surface-variant/60">PORTADA DEL ARTÍCULO</span>
                </div>
                <figcaption class="sr-only">Portada: {{ $article['title'] }}</figcaption>
            </figure>

            <div class="max-w-3xl mx-auto">
                {{-- Tabla de contenidos --}}
                <nav aria-label="Tabla de contenidos" class="bg-surface-container-lowest border border-outline-variant/20 rounded-lg p-6 md:p-8 mb-14">
                    <p class="font-label-caps text-label-caps text-secondary mb-4">Contenido del artículo</p>
                    <ol class="space-y-3 font-body-md text-body-md">
                        @foreach ($article['sections'] as $section)
                            <li>
                                <a href="#{{ $section['id'] }}" class="flex items-center gap-3 text-on-surface-variant hover:text-secondary transition-colors duration-200">
                                    <span class="font-code-sm text-code-sm text-secondary/70">{{ sprintf('%02d', $loop->iteration) }}.</span>
                                    <span>{{ $section['title'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ol>
                </nav>

                {{-- Cuerpo: cada sección se compone de bloques tipados (ver config/blog.php) --}}
                <div class="space-y-8 text-on-surface-variant font-body-md text-body-md">
                    @foreach ($article['sections'] as $section)
                        <section class="scroll-mt-28 space-y-6" id="{{ $section['id'] }}">
                            <h2 class="font-headline-sm md:font-headline-md text-headline-sm md:text-headline-md text-primary pt-4">
                                {{ sprintf('%02d', $loop->iteration) }}. {{ $section['title'] }}
                            </h2>

                            @foreach ($section['blocks'] as $block)
                                @switch($block['type'])
                                    @case('p')
                                        <p>{{ $block['text'] }}</p>
                                        @break
                                    @case('h3')
                                        <h3 class="font-headline-sm text-headline-sm text-primary pt-2">{{ $block['text'] }}</h3>
                                        @break
                                    @case('list')
                                        <ul class="space-y-3 pl-2">
                                            @foreach ($block['items'] as $item)
                                                <li class="flex items-start gap-3">
                                                    <span class="text-secondary font-code-sm text-code-sm mt-1" aria-hidden="true">▪</span>
                                                    <span>{{ $item }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                        @break
                                    @case('quote')
                                        <blockquote class="bg-surface-container-low border-l-2 border-secondary p-6 rounded-r text-on-surface italic">{{ $block['text'] }}</blockquote>
                                        @break
                                    @case('code')
                                        <div class="bg-surface-container border border-outline-variant/20 rounded-lg overflow-hidden my-8" data-code-block>
                                            <div class="flex items-center justify-between px-4 py-2 bg-surface-container-lowest border-b border-outline-variant/20">
                                                <span class="font-code-sm text-code-sm text-on-surface-variant">{{ $block['filename'] }}</span>
                                                <button type="button" data-copy-code class="font-label-caps text-label-caps text-secondary hover:text-secondary-fixed transition-colors duration-200 flex items-center gap-1.5">
                                                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">content_copy</span>
                                                    <span data-copy-label>Copiar</span>
                                                </button>
                                            </div>
                                            <pre class="p-6 overflow-x-auto font-code-sm text-code-sm leading-relaxed text-on-surface"><code>{{ $block['code'] }}</code></pre>
                                        </div>
                                        @break
                                    @case('image')
                                        <figure class="my-10">
                                            {{-- Imagen explicativa del contenido (alto 224px / 320px en escritorio) --}}
                                            <div class="h-56 md:h-80 bg-surface-container-lowest border border-outline-variant/20 rounded-lg flex items-center justify-center">
                                                <span class="font-label-caps text-label-caps text-on-surface-variant/60">IMAGEN PENDIENTE</span>
                                            </div>
                                            <figcaption class="mt-2 font-code-sm text-code-sm text-on-surface-variant/70">{{ $block['caption'] }}</figcaption>
                                        </figure>
                                        @break
                                @endswitch
                            @endforeach
                        </section>
                    @endforeach
                </div>
            </div>

            <hr class="max-w-3xl mx-auto border-outline-variant/20 my-16">

            {{-- Artículos relacionados --}}
            <section aria-labelledby="related-heading" class="max-w-3xl mx-auto">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="font-headline-sm text-headline-sm text-primary" id="related-heading">Artículos relacionados</h2>
                    <a href="{{ route('blog.index') }}" class="font-label-caps text-label-caps text-secondary hover:text-secondary-fixed transition-colors duration-200">Ver todos →</a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
                    @foreach ($related as $item)
                        <a href="{{ route('blog.show', $item['slug']) }}" class="group block bg-surface-container-lowest border border-outline-variant/20 hover:border-secondary/40 rounded-lg p-6 transition-all duration-300 hover:shadow-[0_18px_40px_-18px_rgba(99,216,239,0.28)]">
                            <div class="flex items-center justify-between mb-4">
                                <span class="font-label-caps text-label-caps text-secondary">{{ $item['category'] }}</span>
                                <span class="font-code-sm text-code-sm text-on-surface-variant">{{ $item['read_time'] }} min</span>
                            </div>
                            <h3 class="font-headline-sm text-headline-sm text-primary group-hover:text-secondary transition-colors duration-200 mb-2">{{ $item['title'] }}</h3>
                            <p class="font-body-md text-body-md text-on-surface-variant mb-4 line-clamp-2">{{ $item['excerpt'] }}</p>
                            <span class="inline-flex items-center gap-1 font-label-caps text-label-caps text-secondary">
                                Leer artículo <span class="transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true">→</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </section>
        </article>
    </div>

    <script>
        document.querySelectorAll('[data-copy-code]').forEach((button) => {
            button.addEventListener('click', () => {
                const code = button.closest('[data-code-block]').querySelector('code').innerText;
                const label = button.querySelector('[data-copy-label]');
                navigator.clipboard.writeText(code).then(() => {
                    label.textContent = 'Copiado';
                    setTimeout(() => { label.textContent = 'Copiar'; }, 2000);
                });
            });
        });
    </script>
</x-layout>
