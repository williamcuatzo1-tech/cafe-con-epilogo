<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-display text-2xl font-bold">Intercambio {{ $exchange->exchange_number }}</h2>
            <a href="{{ route('admin.exchanges.index') }}" class="text-sm text-cafe-500 hover:underline">&larr; Todos los intercambios</a>
        </div>
    </x-slot>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl border border-crema-200 p-6 text-center">
                <p class="text-sm text-cafe-500">Número de intercambio</p>
                <p class="font-mono text-3xl sm:text-4xl font-bold tracking-wider my-2">{{ $exchange->exchange_number }}</p>
                @include('partials.exchange-status', ['exchange' => $exchange])
            </div>

            <div class="bg-white rounded-2xl border border-crema-200 p-6">
                @include('partials.exchange-steps', ['exchange' => $exchange])
            </div>

            <div class="grid sm:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl border border-crema-200 p-6">
                    <p class="text-xs uppercase tracking-wide text-cafe-500 font-semibold">{!! \App\Support\Icon::svg('download') !!} El cliente deja</p>
                    <h3 class="font-display text-xl font-bold mt-2">{{ $exchange->offered_title }}</h3>
                    <p class="text-cafe-500">{{ $exchange->offered_author }}</p>
                    <p class="mt-2 text-sm">Estado declarado: <span class="capitalize font-semibold">{{ $exchange->offered_condition }}</span></p>
                </div>
                <div class="bg-white rounded-2xl border border-crema-200 p-6">
                    <p class="text-xs uppercase tracking-wide text-cafe-500 font-semibold">{!! \App\Support\Icon::svg('upload') !!} Se lleva (apartado)</p>
                    <h3 class="font-display text-xl font-bold mt-2">{{ $exchange->requestedBook->title ?? 'Libro eliminado' }}</h3>
                    <p class="text-cafe-500">{{ $exchange->requestedBook->author ?? '' }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.exchanges.status', $exchange) }}" class="bg-white rounded-2xl border border-crema-200 p-6">
                @csrf @method('PATCH')
                <input type="hidden" name="action" value="nota">
                <label class="block">
                    <span class="font-semibold">Nota para el cliente</span>
                    <textarea name="admin_notes" rows="3" placeholder="Ej. El libro tiene una página rayada, se aceptó de todos modos."
                              class="mt-2 w-full rounded-xl border-crema-200 focus:border-terracota focus:ring-terracota">{{ old('admin_notes', $exchange->admin_notes) }}</textarea>
                </label>
                <button class="mt-3 rounded-full bg-cafe-700 hover:bg-cafe-900 text-crema px-5 py-2 text-sm font-semibold">Guardar nota</button>
            </form>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-crema-200 p-5 space-y-3">
                <h3 class="font-display text-lg font-bold">Acciones</h3>

                @if ($exchange->status === 'solicitado')
                    <form method="POST" action="{{ route('admin.exchanges.status', $exchange) }}">
                        @csrf @method('PATCH')
                        <input type="hidden" name="action" value="recibir">
                        <button class="w-full rounded-full bg-terracota hover:bg-terracota-600 text-white py-3 font-semibold">
                            {!! \App\Support\Icon::svg('download') !!} Recibí el libro del cliente
                        </button>
                    </form>
                @endif

                @if ($exchange->status === 'libro_recibido')
                    <form method="POST" action="{{ route('admin.exchanges.status', $exchange) }}" class="space-y-3">
                        @csrf @method('PATCH')
                        <input type="hidden" name="action" value="completar">
                        <label class="flex items-start gap-2 text-sm">
                            <input type="checkbox" name="add_to_inventory" value="1" checked class="mt-1 rounded text-terracota focus:ring-terracota">
                            <span>Agregar el libro recibido al inventario</span>
                        </label>
                        <button class="w-full rounded-full bg-salvia-500 hover:bg-salvia-800 text-white py-3 font-semibold">
                            {!! \App\Support\Icon::svg('upload') !!} Entregar libro y completar
                        </button>
                    </form>
                @endif

                @if (! in_array($exchange->status, ['completado', 'cancelado']))
                    <form method="POST" action="{{ route('admin.exchanges.status', $exchange) }}"
                          onsubmit="return confirm('¿Cancelar este intercambio? El libro apartado volverá al inventario.')">
                        @csrf @method('PATCH')
                        <input type="hidden" name="action" value="cancelar">
                        <button class="w-full rounded-full border border-red-300 text-red-600 hover:bg-red-50 py-2 text-sm font-semibold">
                            Cancelar intercambio
                        </button>
                    </form>
                @else
                    <p class="text-sm text-cafe-500">Este intercambio ya está {{ strtolower($exchange->status_label) }}.</p>
                @endif
            </div>

            <div class="bg-white rounded-2xl border border-crema-200 p-5 text-sm space-y-2">
                <h3 class="font-display text-lg font-bold mb-2">Cliente</h3>
                <div>{{ $exchange->user->name ?? 'Cliente eliminado' }}</div>
                <div class="text-cafe-500">{{ $exchange->user->email ?? '' }}</div>
            </div>

            <div class="bg-white rounded-2xl border border-crema-200 p-5 text-sm space-y-2">
                <h3 class="font-display text-lg font-bold mb-2">Fechas</h3>
                <div><span class="text-cafe-500">Solicitado:</span> {{ $exchange->created_at->format('d/m/Y H:i') }}</div>
                @if ($exchange->received_at)
                    <div><span class="text-cafe-500">Libro recibido:</span> {{ $exchange->received_at->format('d/m/Y H:i') }}</div>
                @endif
                @if ($exchange->completed_at)
                    <div><span class="text-cafe-500">Completado:</span> {{ $exchange->completed_at->format('d/m/Y H:i') }}</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>