<x-layout title="Blog | Ideas, tecnología y programación" active="blog"
    metaDescription="Ensayos técnicos, arquitectura de software y guías prácticas sobre desarrollo moderno, inteligencia artificial y sistemas construidos con rigor.">
    <div class="tech-grid">
        <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-12 space-y-16 md:space-y-24">

            {{-- Bienvenida --}}
            <header class="max-w-3xl space-y-4">
                <x-badge text="Archivo técnico y notas de ingeniería" />
                <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-primary">
                    Ideas, tecnología y programación
                </h1>
                <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl">
                    Ensayos técnicos, arquitectura de software y guías prácticas sobre desarrollo moderno, inteligencia artificial y sistemas construidos con rigor.
                </p>
            </header>

            {{-- Artículo destacado --}}
            <section aria-label="Artículo destacado">
                <article class="relative bg-surface-container-low border border-outline-variant/20 hover:border-secondary/40 rounded-lg overflow-hidden transition-all duration-300 hover:shadow-[0_18px_40px_-18px_rgba(99,216,239,0.28)]">
                    <span class="node node-tl bg-secondary/70"></span>
                    <span class="node node-br bg-secondary/70"></span>
                    <div class="grid grid-cols-1 lg:grid-cols-12">
                        {{-- Imagen destacada del blog (relación 6/12, alto mínimo 260px / 380px en escritorio) --}}
                        <div class="lg:col-span-6 min-h-[260px] lg:min-h-[380px] bg-surface-container-lowest border-b lg:border-b-0 lg:border-r border-outline-variant/20 flex items-center justify-center">
                            <span class="font-label-caps text-label-caps text-on-surface-variant/60">IMAGEN PENDIENTE</span>
                        </div>
                        <div class="lg:col-span-6 p-6 md:p-8 flex flex-col justify-between gap-6">
                            <div class="space-y-4">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="px-3 py-1 bg-surface-container border border-secondary/30 rounded font-label-caps text-label-caps text-secondary">{{ $featured['category'] }}</span>
                                    <span class="font-label-caps text-label-caps text-on-surface-variant">
                                        <time datetime="{{ $featured['date_iso'] }}">{{ $featured['date_label'] }}</time> · {{ $featured['read_time'] }} min de lectura
                                    </span>
                                </div>
                                <h2 class="font-headline-md text-headline-md text-primary">{{ $featured['title'] }}</h2>
                                <p class="font-body-md text-body-md text-on-surface-variant">{{ $featured['excerpt'] }}</p>
                            </div>
                            <div class="flex items-center justify-between">
                                <x-button :href="route('blog.show', $featured['slug'])" variant="secondary">Leer artículo</x-button>
                                <span class="font-code-sm text-code-sm text-on-surface-variant hidden sm:inline">DESTACADO // 01</span>
                            </div>
                        </div>
                    </div>
                </article>
            </section>

            {{-- Filtros y buscador (se filtran en el cliente con data-category / data-title) --}}
            <section aria-label="Filtros y búsqueda">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 pb-4 border-b border-outline-variant/20">
                    <div class="flex flex-wrap items-center gap-2" id="category-filters">
                        @foreach (['Todos', ...$categories] as $category)
                            <button type="button" data-category="{{ $category }}"
                                class="filter-pill px-3.5 py-2 rounded font-code-sm text-code-sm border transition-colors duration-200 {{ $loop->first ? 'bg-secondary text-on-secondary border-secondary' : 'bg-surface-container-low border-outline-variant/20 text-on-surface hover:border-secondary/40' }}">
                                {{ $category }}
                            </button>
                        @endforeach
                    </div>
                    <div class="relative w-full md:w-80">
                        <label for="article-search" class="sr-only">Buscar artículos por título</label>
                        <span class="material-symbols-outlined text-[18px] text-on-surface-variant absolute left-0 top-1/2 -translate-y-1/2 pointer-events-none">search</span>
                        <input id="article-search" type="search" placeholder="Buscar artículos por título..."
                            class="w-full bg-transparent border-0 border-b border-outline-variant/30 focus:border-secondary focus:ring-0 pl-7 pr-2 py-2 font-code-sm text-code-sm text-on-surface placeholder:text-on-surface-variant/60 transition-colors duration-200">
                    </div>
                </div>
            </section>

            {{-- Listado de artículos --}}
            <section aria-label="Listado de artículos">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter" id="articles-grid">
                    @foreach ($articles as $article)
                        <article class="article-card group relative bg-surface-container-low border border-outline-variant/20 hover:border-secondary/40 rounded-lg overflow-hidden flex flex-col justify-between transition-all duration-300 hover:shadow-[0_18px_40px_-18px_rgba(99,216,239,0.28)]"
                            data-category="{{ $article['category'] }}" data-title="{{ $article['title'] }}">
                            <div>
                                {{-- Imagen de tarjeta de artículo (16/9) --}}
                                <div class="aspect-video w-full bg-surface-container-lowest border-b border-outline-variant/10 flex items-center justify-center">
                                    <span class="font-label-caps text-label-caps text-on-surface-variant/60">IMAGEN PENDIENTE</span>
                                </div>
                                <div class="p-8 space-y-4">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-label-caps text-label-caps text-secondary">{{ $article['category'] }}</span>
                                        <span class="font-label-caps text-label-caps text-on-surface-variant">{{ $article['read_time'] }} min de lectura</span>
                                    </div>
                                    <h2 class="font-headline-sm text-headline-sm text-primary group-hover:text-secondary transition-colors duration-200">{{ $article['title'] }}</h2>
                                    <p class="font-body-md text-body-md text-on-surface-variant line-clamp-3">{{ $article['excerpt'] }}</p>
                                </div>
                            </div>
                            <div class="px-8 pb-8 pt-2 flex items-center justify-between border-t border-outline-variant/10">
                                <time class="font-code-sm text-code-sm text-on-surface-variant" datetime="{{ $article['date_iso'] }}">{{ $article['date_label'] }}</time>
                                <a href="{{ route('blog.show', $article['slug']) }}" class="inline-flex items-center gap-1.5 font-label-caps text-label-caps text-secondary after:absolute after:inset-0">
                                    Leer artículo <span aria-hidden="true">→</span>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="hidden py-16 text-center space-y-2 border border-outline-variant/20 rounded-lg bg-surface-container-low" id="empty-state">
                    <p class="font-headline-sm text-headline-sm text-primary">No se encontraron artículos</p>
                    <p class="font-body-md text-body-md text-on-surface-variant">Prueba con otra categoría o término de búsqueda.</p>
                </div>
            </section>
        </div>
    </div>

    <script>
        (function () {
            const pills = document.querySelectorAll('.filter-pill');
            const cards = document.querySelectorAll('.article-card');
            const search = document.getElementById('article-search');
            const emptyState = document.getElementById('empty-state');
            const activeClasses = ['bg-secondary', 'text-on-secondary', 'border-secondary'];
            const inactiveClasses = ['bg-surface-container-low', 'border-outline-variant/20', 'text-on-surface'];
            let activeCategory = 'Todos';

            function filterArticles() {
                const query = search.value.trim().toLowerCase();
                let visible = 0;
                cards.forEach((card) => {
                    const show = (activeCategory === 'Todos' || card.dataset.category === activeCategory)
                        && card.dataset.title.toLowerCase().includes(query);
                    card.classList.toggle('hidden', !show);
                    if (show) visible++;
                });
                emptyState.classList.toggle('hidden', visible > 0);
            }

            pills.forEach((pill) => {
                pill.addEventListener('click', () => {
                    activeCategory = pill.dataset.category;
                    pills.forEach((p) => {
                        p.classList.remove(...activeClasses);
                        p.classList.add(...inactiveClasses);
                    });
                    pill.classList.remove(...inactiveClasses);
                    pill.classList.add(...activeClasses);
                    filterArticles();
                });
            });

            search.addEventListener('input', filterArticles);
        })();
    </script>
</x-layout>
