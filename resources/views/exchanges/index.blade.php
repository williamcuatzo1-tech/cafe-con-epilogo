<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="font-display text-2xl font-bold">{!! \App\Support\Icon::svg('repeat') !!} Mis intercambios</h2>
            <a href="{{ route('exchanges.create') }}" class="inline-flex w-fit rounded-full bg-terracota hover:bg-terracota-600 text-white px-5 py-2 font-semibold">+ Nuevo intercambio</a>
        </div>
    </x-slot>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        <div class="grid sm:grid-cols-3 gap-4">
            @foreach ([
                ['1', 'Solicita', 'Dinos qué libro traes y elige cuál te quieres llevar. Te lo apartamos.'],
                ['2', 'Trae tu libro', 'Llévalo a la tienda y muestra tu número de intercambio.'],
                ['3', 'Llévate el nuevo', 'Revisamos tu libro y te entregamos el que elegiste.'],
            ] as [$n, $title, $text])
                <div class="bg-white rounded-2xl border border-crema-200 p-5">
                    <span class="h-8 w-8 rounded-full bg-salvia-500 text-white flex items-center justify-center font-bold">{{ $n }}</span>
                    <h3 class="font-semibold mt-3">{{ $title }}</h3>
                    <p class="text-sm text-cafe-500 mt-1">{{ $text }}</p>
                </div>
            @endforeach
        </div>

        @if ($exchanges->isEmpty())
            <div class="bg-white rounded-2xl border border-crema-200 p-10 text-center text-cafe-500">
                Todavía no has hecho intercambios.
            </div>
        @else
            <div class="space-y-4">
                @foreach ($exchanges as $exchange)
                    <a href="{{ route('exchanges.show', $exchange) }}"
                       class="block bg-white rounded-2xl border border-crema-200 p-5 hover:shadow-md transition">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <div class="font-mono font-bold text-lg">{{ $exchange->exchange_number }}</div>
                                <div class="text-sm text-cafe-500">
                                    Dejas <span class="font-semibold">{{ $exchange->offered_title }}</span>
                                    &rarr; te llevas <span class="font-semibold">{{ $exchange->requestedBook->title ?? 'Libro no disponible' }}</span>
                                </div>
                            </div>
                            @include('partials.exchange-status', ['exchange' => $exchange])
                        </div>
                    </a>
                @endforeach
            </div>
            <div>{{ $exchanges->links() }}</div>
        @endif
    </div>
</x-app-layout>