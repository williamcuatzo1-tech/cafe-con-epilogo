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

        @foreach (['success' => 'bg-salvia-100 text-salvia-800 border-salvia-500/30', 'error' => 'bg-red-50 text-red-700 border-red-200'] as $type => $classes)
            @if (session($type))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)"
                     x-transition.opacity.duration.400ms class="max-w-7xl w-full mx-auto mt-6 px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center gap-3 rounded-2xl border px-4 py-3 shadow-soft {{ $classes }}">
                        <span class="h-7 w-7 shrink-0 rounded-full bg-white/70 flex items-center justify-center">
                            <x-icon :name="$type === 'success' ? 'check' : 'alert'" class="h-4 w-4" />
                        </span>
                        <p class="flex-1 font-medium">{{ session($type) }}</p>
                        <button @click="show = false" class="text-xl leading-none opacity-60 hover:opacity-100">&times;</button>
                    </div>
                </div>
            @endif
        @endforeach

        <main class="flex-1">{{ $slot }}</main>

        <footer class="mt-20 bg-cafe-900 text-crema/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid gap-10 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <div class="flex items-center gap-3">
                        <span class="h-10 w-10 rounded-2xl bg-terracota flex items-center justify-center text-white"><x-icon name="coffee" class="h-5 w-5" /></span>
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
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-start gap-2"><x-icon name="clock" class="h-4 w-4 mt-0.5 text-oro" /> {{ config('legal.horario') }}</li>
                        <li class="flex items-start gap-2"><x-icon name="store" class="h-4 w-4 mt-0.5 text-oro" /> Recoge tus pedidos e intercambios en tienda</li>
                        <li class="flex items-start gap-2"><x-icon name="mail" class="h-4 w-4 mt-0.5 text-oro" /> {{ config('legal.correo') }}</li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-semibold text-white mb-3">Legal</h4>
                    <ul class="space-y-2 text-sm">
                        @foreach (\App\Http\Controllers\LegalController::PAGES as $slug => [$title, $icon])
                            <li>
                                <a href="{{ route('legal', $slug) }}" class="inline-flex items-center gap-2 hover:text-white">
                                    <x-icon :name="$icon" class="h-3.5 w-3.5 text-oro" /> {{ $title }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="border-t border-white/10">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-crema/50">
                    <p>&copy; {{ date('Y') }} {{ config('legal.nombre_comercial') }} &middot; Proyecto escolar</p>
                    <p>
                        <a href="{{ route('legal', 'aviso-de-privacidad') }}" class="hover:text-white">Aviso de privacidad</a> &middot;
                        <a href="{{ route('legal', 'terminos-y-condiciones') }}" class="hover:text-white">Términos</a> &middot;
                        Pasarela de pago simulada
                    </p>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>