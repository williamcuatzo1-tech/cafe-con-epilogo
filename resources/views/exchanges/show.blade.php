<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-display text-2xl font-bold">Detalle del intercambio</h2>
            <a href="{{ route('exchanges.index') }}" class="text-sm text-cafe-500 hover:underline">&larr; Mis intercambios</a>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="bg-white rounded-2xl border border-crema-200 p-6 text-center">
            <p class="text-sm text-cafe-500">Número de intercambio</p>
            <p class="font-mono text-3xl sm:text-4xl font-bold tracking-wider my-2">{{ $exchange->exchange_number }}</p>
            @include('partials.exchange-status', ['exchange' => $exchange])

            @if ($exchange->status === 'solicitado')
                <p class="mt-4 text-cafe-700">Lleva tu libro a la tienda y muestra este número. Tu libro nuevo ya está apartado.</p>
            @elseif ($exchange->status === 'libro_recibido')
                <p class="mt-4 text-cafe-700">Ya recibimos tu libro. Pasa a recoger el tuyo cuando quieras.</p>
            @elseif ($exchange->status === 'completado')
                <p class="mt-4 text-cafe-700">¡Intercambio completado! Disfruta tu nueva lectura.</p>
            @endif
        </div>

        <div class="bg-white rounded-2xl border border-crema-200 p-6">
            @include('partials.exchange-steps', ['exchange' => $exchange])
        </div>

        <div class="grid sm:grid-cols-2 gap-6">
            <div class="bg-white rounded-2xl border border-crema-200 p-6">
                <p class="text-xs uppercase tracking-wide text-cafe-500 font-semibold">Tú dejas</p>
                <h3 class="font-display text-xl font-bold mt-2">{{ $exchange->offered_title }}</h3>
                <p class="text-cafe-500">{{ $exchange->offered_author }}</p>
                <p class="mt-2 text-sm">Estado: <span class="capitalize">{{ $exchange->offered_condition }}</span></p>
            </div>
            <div class="bg-white rounded-2xl border border-crema-200 p-6">
                <p class="text-xs uppercase tracking-wide text-cafe-500 font-semibold">Te llevas</p>
                <h3 class="font-display text-xl font-bold mt-2">{{ $exchange->requestedBook->title ?? 'Libro no disponible' }}</h3>
                <p class="text-cafe-500">{{ $exchange->requestedBook->author ?? '' }}</p>
            </div>
        </div>

        @if ($exchange->admin_notes)
            <div class="bg-crema-100 rounded-2xl p-5 text-sm">
                <span class="font-semibold">Nota de la tienda:</span> {{ $exchange->admin_notes }}
            </div>
        @endif

        @if ($exchange->status === 'solicitado')
            <form method="POST" action="{{ route('exchanges.cancel', $exchange) }}" class="text-center"
                  onsubmit="return confirm('¿Cancelar esta solicitud de intercambio?')">
                @csrf @method('PATCH')
                <button class="text-sm text-red-600 hover:underline">Cancelar solicitud</button>
            </form>
        @endif
    </div>
</x-app-layout>