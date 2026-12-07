@php
    try {
        $bg = \App\Models\Promotion::whereNotNull('image')->inRandomOrder()->value('image');
    } catch (\Throwable $e) {
        $bg = null;
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Cafe con Epilogo') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700|playfair-display:600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-crema text-cafe-900">
    <div class="min-h-screen lg:grid lg:grid-cols-[1.15fr_1fr]">

        {{-- Panel izquierdo con imagen --}}
        <aside class="relative hidden lg:flex flex-col justify-between overflow-hidden bg-cafe-900 text-crema p-12">
            @if ($bg)
                <img src="{{ asset('storage/'.$bg) }}" alt="" class="absolute inset-0 h-full w-full object-cover scale-105">
            @endif
            <div class="absolute inset-0 bg-gradient-to-br from-cafe-900/95 via-cafe-900/80 to-cafe-900/40"></div>
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_15%_85%,rgba(242,179,61,0.28),transparent_50%)]"></div>

            <a href="{{ route('catalog') }}" class="relative flex items-center gap-3">
                <span class="h-12 w-12 rounded-2xl bg-terracota flex items-center justify-center shadow-lift"><x-icon name="coffee" class="h-6 w-6" /></span>
                <span class="leading-tight">
                    <span class="block font-display text-2xl font-bold">Café con Epílogo</span>
                    <span class="block text-[10px] uppercase tracking-[0.3em] text-crema/60">Libros &amp; café</span>
                </span>
            </a>

            <div class="relative max-w-lg">
                <p class="text-sm uppercase tracking-[0.4em] text-crema/80">Bienvenido a tu rincón favorito</p>
                <h2 class="mt-4 font-display text-6xl font-bold uppercase leading-[0.95] text-oro drop-shadow-lg">
                    Cada historia merece su café
                </h2>
                <p class="mt-6 text-lg text-crema/85">Compra en línea, paga como prefieras y dale un nuevo epílogo a los libros que ya leíste.</p>

                <ul class="mt-10 grid grid-cols-2 gap-4">
                    @foreach ([
                        ['shopping-cart', 'Pide en línea', 'y recoge en tienda'],
                        ['credit-card', 'Paga fácil', 'con tarjeta o en caja'],
                        ['repeat', 'Intercambia', 'los libros que ya leíste'],
                        ['calendar', 'Eventos', 'clubes de lectura y catas'],
                    ] as [$icon, $title, $text])
                        <li class="flex items-start gap-3 rounded-2xl bg-white/5 backdrop-blur-sm border border-white/10 p-4">
                            <span class="h-10 w-10 shrink-0 rounded-xl bg-oro/20 text-oro flex items-center justify-center"><x-icon :name="$icon" class="h-5 w-5" /></span>
                            <span>
                                <span class="block font-semibold text-sm">{{ $title }}</span>
                                <span class="block text-xs text-crema/70">{{ $text }}</span>
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="relative flex items-center justify-between text-sm text-crema/60">
                <span>&copy; {{ date('Y') }} Café con Epílogo</span>
                <a href="{{ route('promotions.index') }}" class="inline-flex items-center gap-1 hover:text-oro">Ver promociones <x-icon name="arrow-right" class="h-4 w-4" /></a>
            </div>
        </aside>

        {{-- Panel derecho con formulario --}}
        <main class="relative flex min-h-screen flex-col items-center justify-center overflow-hidden px-5 py-12">
            <div class="absolute -top-32 -right-32 h-80 w-80 rounded-full bg-terracota/15 blur-3xl"></div>
            <div class="absolute -bottom-32 -left-24 h-80 w-80 rounded-full bg-salvia-500/15 blur-3xl"></div>

            <a href="{{ route('catalog') }}" class="relative lg:hidden mb-8 flex items-center gap-3">
                <span class="h-11 w-11 rounded-2xl bg-terracota text-white flex items-center justify-center shadow-soft"><x-icon name="coffee" class="h-6 w-6" /></span>
                <span class="font-display text-2xl font-bold text-cafe-900">Café con Epílogo</span>
            </a>

            <div class="relative w-full max-w-md animate-fade-up">
                <div class="rounded-[2rem] border border-crema-200 bg-white/90 backdrop-blur p-8 sm:p-10 shadow-lift">
                    {{ $slot }}
                </div>
                <p class="mt-6 text-center text-xs text-cafe-500">
                    <a href="{{ route('legal', 'aviso-de-privacidad') }}" class="hover:underline">Aviso de privacidad</a> &middot;
                    <a href="{{ route('legal', 'terminos-y-condiciones') }}" class="hover:underline">Términos y condiciones</a>
                </p>
                <a href="{{ route('catalog') }}" class="mt-3 flex items-center justify-center gap-2 text-sm text-cafe-500 hover:text-terracota-600">
                    <x-icon name="arrow-left" class="h-4 w-4" /> Volver al catálogo
                </a>
            </div>
        </main>
    </div>
</body>
</html>