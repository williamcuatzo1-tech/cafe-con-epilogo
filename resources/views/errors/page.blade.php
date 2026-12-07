<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} - Café con Epílogo</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700|playfair-display:600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css'])
</head>
<body class="font-sans antialiased bg-crema text-cafe-900 min-h-screen flex items-center justify-center p-6">
    <div class="text-center max-w-md">
        <div class="text-7xl">{!! $icon !!}</div>
        <p class="mt-4 font-mono text-terracota-600 font-bold">Error {{ $code }}</p>
        <h1 class="font-display text-3xl font-bold mt-2">{{ $title }}</h1>
        <p class="mt-3 text-cafe-500">{{ $message }}</p>
        <a href="{{ url('/') }}" class="mt-8 inline-block rounded-full bg-terracota hover:bg-terracota-600 text-white px-6 py-3 font-semibold">
            Volver al catálogo
        </a>
    </div>
</body>
</html>