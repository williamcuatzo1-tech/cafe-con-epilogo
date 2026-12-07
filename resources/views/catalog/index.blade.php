@php
    $covers = ['from-cafe-700 to-cafe-900', 'from-terracota to-terracota-600', 'from-salvia-500 to-salvia-800', 'from-cafe-500 to-cafe-700'];
    $roast = ['claro' => 1, 'medio' => 2, 'oscuro' => 3];
    $isAdminView = auth()->check() && auth()->user()->isAdmin();
    $I = fn ($name, $class = 'h-5 w-5') => \App\Support\Icon::svg($name, $class);
@endphp
<x-app-layout>

    @if ($isAdminView)
        {{-- Barra del administrador --}}
        <section class="bg-gradient-to-r from-cafe-700 to-cafe-900 text-crema">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                    <div>
                        <p class="text-xs uppercase tracking-[0.25em] text-crema/60">Modo administrador</p>
                        <h1 class="font-display text-3xl font-bold mt-1">Vista previa del catálogo</h1>
                        <p class="text-sm text-crema/70 mt-1">Así ven tus clientes los productos. Usa "Editar producto" para hacer cambios.</p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('admin.books.create') }}" class="btn-primary">{!! $I('plus', 'h-4 w-4') !!} Libro</a>
                        <a href="{{ route('admin.coffees.create') }}" class="btn-primary">{!! $I('plus', 'h-4 w-4') !!} Café</a>
                        <a href="{{ route('admin.promotions.index') }}" class="inline-flex items-center gap-2 rounded-full bg-white/10 hover:bg-white/20 px-6 py-2.5 font-semibold transition">{!! $I('megaphone', 'h-4 w-4') !!} Promos</a>
                    </div>
                </div>
                <form method="GET" action="{{ route('catalog') }}" class="flex items-center gap-2 max-w-xl rounded-full bg-white p-1.5">
                    <input type="hidden" name="tipo" value="{{ $tipo }}">
                    <input name="q" value="{{ $q }}" placeholder="Buscar producto..."
                           class="flex-1 !border-0 !shadow-none bg-transparent px-4 py-2 text-cafe-900 placeholder:text-cafe-300 focus:!ring-0">
                    <button class="btn-primary !py-2">Buscar</button>
                </form>
            </div>
        </section>

    @elseif ($promotions->isNotEmpty() && ! $q)
        {{-- Carrusel de promociones --}}
        <section x-data="{ i: 0, n: {{ $promotions->count() }}, timer: null,
                           go(k) { this.i = (k + this.n) % this.n },
                           start() { if (this.n > 1) this.timer = setInterval(() => this.go(this.i + 1), 7000) },
                           reset() { clearInterval(this.timer); this.start() } }"
                 x-init="start()" class="relative overflow-hidden bg-cafe-900 text-crema">
            <div class="relative h-[32rem] sm:h-[36rem]">
                @foreach ($promotions as $promo)
                    <div x-show="i === {{ $loop->index }}" @if (! $loop->first) x-cloak @endif
                         x-transition:enter="transition ease-out duration-700" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                         x-transition:leave="transition ease-in duration-500" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                         class="absolute inset-0">
                        @if ($promo->image)
                            <img src="{{ asset('storage/'.$promo->image) }}" alt="{{ $promo->title }}" class="absolute inset-0 h-full w-full object-cover">
                        @else
                            <div class="absolute inset-0 bg-gradient-to-br from-cafe-700 to-cafe-900"></div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-r from-cafe-900 via-cafe-900/85 to-cafe-900/10"></div>
                        <div class="absolute inset-0 bg-[radial-gradient(circle_at_25%_50%,rgba(242,179,61,0.18),transparent_55%)]"></div>

                        <div class="relative h-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center">
                            <div class="max-w-xl">
                                @if ($promo->kicker)
                                    <p class="text-xs sm:text-sm uppercase tracking-[0.4em] text-crema/85">{{ $promo->kicker }}</p>
                                @endif
                                <h1 class="mt-3 font-display text-5xl sm:text-7xl font-bold uppercase leading-[0.95] text-oro drop-shadow-lg">{{ $promo->title }}</h1>
                                @if ($promo->highlight)
                                    <div class="mt-6 flex flex-wrap items-center gap-4">
                                        <span class="border-2 border-crema/80 px-3 py-1 text-xs sm:text-sm font-bold uppercase tracking-wider">Oferta especial</span>
                                        <span class="font-display text-3xl sm:text-4xl font-bold text-oro">{{ $promo->highlight }}</span>
                                    </div>
                                @endif
                                @if ($promo->description)
                                    <p class="mt-5 text-base sm:text-lg text-crema/85">{{ $promo->description }}</p>
                                @endif
                                <div class="mt-8 flex flex-wrap items-center gap-6">
                                    @if ($promo->button_text && $promo->button_url)
                                        <a href="{{ $promo->button_url }}"
                                           class="inline-flex items-center gap-2 rounded-[2rem_2.6rem_2rem_2.8rem] bg-oro px-7 py-3.5 font-bold uppercase tracking-wide text-cafe-900 shadow-lift transition hover:-translate-y-0.5 hover:bg-oro-600">
                                            {{ $promo->button_text }} {!! $I('arrow-right') !!}
                                        </a>
                                    @endif
                                    <span class="flex items-center gap-2 text-sm text-crema/80">
                                        {!! $I('store', 'h-5 w-5 text-oro') !!}
                                        {{ $promo->ends_at ? 'Válido hasta el '.$promo->ends_at->locale('es')->isoFormat('D [de] MMMM') : 'Válido en tienda' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($promotions->count() > 1)
                <button @click="go(i - 1); reset()" class="absolute left-4 top-1/2 -translate-y-1/2 h-11 w-11 rounded-full bg-white/10 hover:bg-white/25 backdrop-blur flex items-center justify-center">{!! $I('chevron-left') !!}</button>
                <button @click="go(i + 1); reset()" class="absolute right-4 top-1/2 -translate-y-1/2 h-11 w-11 rounded-full bg-white/10 hover:bg-white/25 backdrop-blur flex items-center justify-center">{!! $I('chevron-right') !!}</button>
                <div class="absolute bottom-16 sm:bottom-20 left-1/2 -translate-x-1/2 flex gap-2">
                    @foreach ($promotions as $promo)
                        <button @click="go({{ $loop->index }}); reset()" class="h-2.5 rounded-full transition-all"
                                :class="i === {{ $loop->index }} ? 'w-8 bg-oro' : 'w-2.5 bg-white/40 hover:bg-white/70'"></button>
                    @endforeach
                </div>
            @endif
        </section>

    @else
        {{-- Portada sin promociones --}}
        <section class="relative overflow-hidden bg-gradient-to-br from-cafe-700 via-cafe-900 to-cafe-900 text-crema">
            <div class="absolute -top-24 -left-24 h-72 w-72 rounded-full bg-terracota/20 blur-3xl"></div>
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-1.5 text-xs uppercase tracking-[0.2em]">{!! $I('sparkles', 'h-4 w-4') !!} Cafetería &amp; librería</span>
                <h1 class="mt-5 font-display text-4xl sm:text-6xl font-bold leading-tight">Un buen libro merece <span class="text-oro italic">un buen café</span></h1>
                <form method="GET" action="{{ route('catalog') }}" class="mt-8 flex items-center gap-2 max-w-xl rounded-full bg-white p-1.5 shadow-lift">
                    <input type="hidden" name="tipo" value="{{ $tipo }}">
                    <input name="q" value="{{ $q }}" placeholder="Busca por título, autor o café..."
                           class="flex-1 !border-0 !shadow-none bg-transparent px-4 py-2.5 text-cafe-900 placeholder:text-cafe-300 focus:!ring-0">
                    <button class="btn-primary">Buscar</button>
                </form>
            </div>
        </section>
    @endif

    @unless ($isAdminView)
        {{-- Beneficios y buscador --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 relative z-10">
            <div class="card p-3 sm:p-4">
                <form method="GET" action="{{ route('catalog') }}" class="flex items-center gap-2 rounded-full bg-crema-100 p-1.5">
                    <input type="hidden" name="tipo" value="{{ $tipo }}">
                    <span class="ml-3 text-cafe-300">{!! $I('search') !!}</span>
                    <input name="q" value="{{ $q }}" placeholder="Busca por título, autor o café..."
                           class="flex-1 !border-0 !shadow-none bg-transparent px-2 py-2 text-cafe-900 placeholder:text-cafe-300 focus:!ring-0">
                    <button class="btn-primary !py-2">Buscar</button>
                </form>
                <div class="grid sm:grid-cols-3 gap-2 mt-3">
                    @foreach ([
                        ['shopping-cart', 'Pide en línea', 'Libros y cafés favoritos'],
                        ['credit-card', 'Paga como quieras', 'Tarjeta o en tienda'],
                        ['repeat', 'Intercambia', 'Trae un libro y llévate otro'],
                    ] as [$icon, $title, $text])
                        <div class="flex items-center gap-3 rounded-2xl p-3">
                            <span class="h-11 w-11 shrink-0 rounded-2xl bg-terracota-100 text-terracota-600 flex items-center justify-center">{!! $I($icon) !!}</span>
                            <div>
                                <p class="font-semibold text-sm">{{ $title }}</p>
                                <p class="text-xs text-cafe-500">{{ $text }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endunless

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        {{-- Filtros --}}
        <div class="flex flex-wrap items-center justify-between gap-4 mb-10">
            <div class="inline-flex rounded-full bg-white p-1 shadow-soft border border-crema-200">
                @foreach (['todos' => ['sparkles', 'Todo'], 'libros' => ['book-open', 'Libros'], 'cafes' => ['coffee', 'Cafés']] as $key => [$icon, $label])
                    <a href="{{ route('catalog', ['tipo' => $key, 'q' => $q]) }}"
                       class="inline-flex items-center gap-2 px-5 py-2 rounded-full text-sm font-semibold transition {{ $tipo === $key ? 'bg-cafe-900 text-crema shadow-soft' : 'text-cafe-700 hover:bg-crema-100' }}">
                        {!! $I($icon, 'h-4 w-4') !!} {{ $label }}
                    </a>
                @endforeach
            </div>
            @if ($q)
                <p class="text-sm text-cafe-500">
                    Resultados para <span class="font-semibold text-cafe-900">"{{ $q }}"</span>
                    &middot; <a href="{{ route('catalog', ['tipo' => $tipo]) }}" class="text-terracota-600 hover:underline">Limpiar</a>
                </p>
            @endif
        </div>

        {{-- Libros --}}
        @if ($books->isNotEmpty())
            <div class="flex items-end justify-between mb-6">
                <div>
                    <p class="text-xs uppercase tracking-[0.25em] text-terracota-600 font-semibold">Nuestra biblioteca</p>
                    <h2 class="font-display text-3xl font-bold mt-1">Libros</h2>
                </div>
                <span class="text-sm text-cafe-500">{{ $books->count() }} título(s)</span>
            </div>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4 mb-16">
                @foreach ($books as $book)
                    <article class="group card overflow-hidden flex flex-col transition duration-300 hover:-translate-y-1 hover:shadow-lift animate-fade-up"
                             style="animation-delay: {{ $loop->index * 60 }}ms">
                        <div class="relative aspect-[4/5] overflow-hidden bg-crema-100">
                            @if ($book->image)
                                <img src="{{ asset('storage/'.$book->image) }}" alt="{{ $book->title }}"
                                     class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            @else
                                <div class="h-full w-full bg-gradient-to-br {{ $covers[$book->id % count($covers)] }} p-6 flex flex-col justify-between text-crema">
                                    <span class="text-[11px] uppercase tracking-[0.3em] opacity-70">{{ $book->genre ?? 'Libro' }}</span>
                                    <div>
                                        <p class="font-display text-2xl font-bold leading-tight">{{ $book->title }}</p>
                                        <p class="mt-2 text-sm opacity-80">{{ $book->author }}</p>
                                    </div>
                                    <span class="h-1 w-10 rounded-full bg-crema/60"></span>
                                </div>
                            @endif
                            <div class="absolute top-3 left-3 right-3 flex justify-between gap-2">
                                @if ($book->available_for_exchange)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-white/90 backdrop-blur px-2.5 py-1 text-[11px] font-semibold text-salvia-800 shadow-soft">{!! $I('repeat', 'h-3 w-3') !!} Intercambiable</span>
                                @else
                                    <span></span>
                                @endif
                                @if ($book->stock < 1)
                                    <span class="rounded-full bg-red-600 px-2.5 py-1 text-[11px] font-semibold text-white">Agotado</span>
                                @elseif ($book->stock <= 2)
                                    <span class="rounded-full bg-oro px-2.5 py-1 text-[11px] font-bold text-cafe-900">¡Últimos {{ $book->stock }}!</span>
                                @endif
                            </div>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            @if ($book->genre)
                                <p class="text-[11px] uppercase tracking-wider text-salvia-500 font-semibold">{{ $book->genre }}</p>
                            @endif
                            <h3 class="font-display text-lg font-bold leading-snug">{{ $book->title }}</h3>
                            <p class="text-sm text-cafe-500">{{ $book->author }}</p>
                            @if ($book->available_for_exchange && $book->stock > 0 && ! $isAdminView)
                                <a href="{{ route('exchanges.create', ['libro' => $book->id]) }}"
                                   class="mt-2 inline-flex w-fit items-center gap-1 text-xs font-semibold text-salvia-800 hover:underline">{!! $I('repeat', 'h-3.5 w-3.5') !!} Intercambiar por este libro</a>
                            @endif
                            <div class="mt-auto pt-4 flex items-baseline justify-between">
                                <span class="text-2xl font-bold">${{ number_format($book->price, 2) }}</span>
                                <span class="text-xs text-cafe-500">{{ $book->stock > 0 ? $book->stock.' en stock' : '' }}</span>
                            </div>
                            @include('catalog.partials.add-button', ['type' => 'book', 'product' => $book])
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        {{-- Proximos eventos --}}
        @if ($events->isNotEmpty() && $tipo === 'todos' && ! $q && ! $isAdminView)
            <section class="mb-16">
                <div class="flex items-end justify-between mb-6">
                    <div>
                        <p class="text-xs uppercase tracking-[0.25em] text-terracota-600 font-semibold">Agenda</p>
                        <h2 class="font-display text-3xl font-bold mt-1">Próximos eventos</h2>
                    </div>
                    <a href="{{ route('promotions.index') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-terracota-600 hover:underline">Ver todo {!! $I('arrow-right', 'h-4 w-4') !!}</a>
                </div>
                <div class="grid gap-6 md:grid-cols-3">
                    @foreach ($events as $event)
                        @include('partials.event-card', ['event' => $event])
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Banner de intercambio --}}
        @if ($tipo === 'todos' && ! $q && ! $isAdminView)
            <section class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-salvia-800 to-salvia-500 text-white p-8 sm:p-12 mb-16 shadow-lift">
                <div class="absolute -right-6 -bottom-10 opacity-10">{!! $I('book-open', 'h-56 w-56') !!}</div>
                <div class="relative max-w-xl">
                    <p class="text-xs uppercase tracking-[0.25em] opacity-80">Intercambio de libros</p>
                    <h2 class="font-display text-3xl font-bold mt-2">¿Ya leíste ese libro? Dale un nuevo epílogo.</h2>
                    <p class="mt-3 opacity-90">Tráelo a la tienda y llévate otro de nuestra selección de intercambio. Sin costo.</p>
                    <a href="{{ route('exchanges.create') }}" class="mt-6 inline-flex items-center gap-2 rounded-full bg-white text-salvia-800 px-6 py-3 font-semibold hover:bg-crema transition">
                        Quiero intercambiar {!! $I('arrow-right', 'h-4 w-4') !!}
                    </a>
                </div>
            </section>
        @endif

        {{-- Cafes --}}
        @if ($coffees->isNotEmpty())
            <div class="flex items-end justify-between mb-6">
                <div>
                    <p class="text-xs uppercase tracking-[0.25em] text-terracota-600 font-semibold">Recién preparado</p>
                    <h2 class="font-display text-3xl font-bold mt-1">Cafés</h2>
                </div>
                <span class="text-sm text-cafe-500">{{ $coffees->count() }} bebida(s)</span>
            </div>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($coffees as $coffee)
                    <article class="group card overflow-hidden flex flex-col transition duration-300 hover:-translate-y-1 hover:shadow-lift animate-fade-up"
                             style="animation-delay: {{ $loop->index * 60 }}ms">
                        <div class="relative h-52 overflow-hidden">
                            @if ($coffee->image)
                                <img src="{{ asset('storage/'.$coffee->image) }}" alt="{{ $coffee->name }}"
                                     class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            @else
                                <div class="h-full w-full bg-gradient-to-br from-crema-100 via-cafe-50 to-cafe-100 flex items-center justify-center text-cafe-500">
                                    {!! $I('coffee', 'h-20 w-20 transition duration-500 group-hover:scale-110 group-hover:-rotate-6') !!}
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-cafe-900/40 to-transparent"></div>
                            @if ($coffee->origin)
                                <span class="absolute top-3 left-3 inline-flex items-center gap-1 rounded-full bg-white/90 backdrop-blur px-2.5 py-1 text-[11px] font-semibold text-cafe-700 shadow-soft">
                                    {!! $I('map-pin', 'h-3 w-3') !!} {{ $coffee->origin }}
                                </span>
                            @endif
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            <h3 class="font-display text-lg font-bold">{{ $coffee->name }}</h3>
                            <p class="text-sm text-cafe-500 line-clamp-2">{{ $coffee->description }}</p>
                            @if ($coffee->roast_level)
                                <div class="mt-3 flex items-center gap-2 text-xs text-cafe-500">
                                    <span>Tueste</span>
                                    @for ($i = 1; $i <= 3; $i++)
                                        <span class="h-2.5 w-2.5 rounded-full {{ $i <= ($roast[$coffee->roast_level] ?? 0) ? 'bg-cafe-700' : 'bg-crema-200' }}"></span>
                                    @endfor
                                    <span class="capitalize">{{ $coffee->roast_level }}</span>
                                </div>
                            @endif
                            <div class="mt-auto pt-4 flex items-baseline justify-between">
                                <span class="text-2xl font-bold">${{ number_format($coffee->price, 2) }}</span>
                                @if ($coffee->stock < 1)
                                    <span class="text-xs font-semibold text-red-600">Agotado</span>
                                @endif
                            </div>
                            @include('catalog.partials.add-button', ['type' => 'coffee', 'product' => $coffee])
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        @if ($books->isEmpty() && $coffees->isEmpty())
            <div class="card text-center py-16 px-6">
                <div class="mx-auto h-20 w-20 rounded-full bg-crema-100 text-cafe-500 flex items-center justify-center">{!! $I('search', 'h-9 w-9') !!}</div>
                <h3 class="font-display text-2xl font-bold mt-5">No encontramos nada</h3>
                <p class="text-cafe-500 mt-2">Prueba con otro título, autor o tipo de café.</p>
                <a href="{{ route('catalog') }}" class="btn-primary mt-6">Ver todo el catálogo</a>
            </div>
        @endif
    </div>
</x-app-layout>