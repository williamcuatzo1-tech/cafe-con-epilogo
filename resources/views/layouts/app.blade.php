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
    <div class="min-h-screen flex flex-col">
        @include('layouts.navigation')

        @isset($header)
            <header class="border-b border-crema-200 bg-gradient-to-r from-white via-crema-100 to-terracota-100/70">
                <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        @foreach (['success' => ['bg-salvia-100 text-salvia-800 border-salvia-500/30', '&#10003;'], 'error' => ['bg-red-50 text-red-700 border-red-200', '!']] as $type => [$classes, $icon])
            @if (session($type))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)"
                     x-transition.opacity.duration.400ms class="max-w-7xl w-full mx-auto mt-6 px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center gap-3 rounded-2xl border px-4 py-3 shadow-soft {{ $classes }}">
                        <span class="h-7 w-7 shrink-0 rounded-full bg-white/70 flex items-center justify-center font-bold">{!! $icon !!}</span>
                        <p class="flex-1 font-medium">{{ session($type) }}</p>
                        <button @click="show = false" class="text-xl leading-none opacity-60 hover:opacity-100">&times;</button>
                    </div>
                </div>
            @endif
        @endforeach

        <main class="flex-1">{{ $slot }}</main>

        <footer class="mt-20 bg-cafe-900 text-crema/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid gap-10 sm:grid-cols-3">
                <div>
                    <div class="flex items-center gap-3">
                        <span class="h-10 w-10 rounded-2xl bg-terracota flex items-center justify-center text-xl">{!! \App\Support\Icon::svg('coffee') !!}</span>
                        <span class="font-display text-xl font-bold text-white">Café con Epílogo</span>
                    </div>
                    <p class="mt-4 text-sm leading-relaxed">
                        Una cafetería-librería donde cada historia encuentra su taza ideal, y donde los libros que ya leíste buscan nuevo lector.
                    </p>
                </div>
                <div>
                    <h4 class="font-semibold text-white mb-3">Explora</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('catalog', ['tipo' => 'libros']) }}" class="hover:text-white">Libros</a></li>
                        <li><a href="{{ route('catalog', ['tipo' => 'cafes']) }}" class="hover:text-white">Cafés</a></li>
                        <li><a href="{{ route('promotions.index') }}" class="hover:text-white">Promociones y eventos</a></li>
                        <li><a href="{{ route('exchanges.index') }}" class="hover:text-white">Intercambio de libros</a></li>
                        @auth
                            <li><a href="{{ route('orders.index') }}" class="hover:text-white">Mis pedidos</a></li>
                        @endauth
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold text-white mb-3">Visítanos</h4>
                    <ul class="space-y-2 text-sm">
                        <li>{!! \App\Support\Icon::svg('clock') !!} Lunes a sábado, 8:00 a 21:00</li>
                        <li>{!! \App\Support\Icon::svg('store') !!} Recoge tus pedidos e intercambios en tienda</li>
                        <li>{!! \App\Support\Icon::svg('credit-card') !!} Paga en línea o en caja</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-white/10 py-5 text-center text-xs text-crema/50">
                &copy; {{ date('Y') }} Café con Epílogo &middot; Pasarela de pago simulada
            </div>
        </footer>
    </div>
</body>
</html>