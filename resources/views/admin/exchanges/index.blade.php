<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <h2 class="font-display text-2xl font-bold">Intercambios</h2>
            <form method="GET" action="{{ route('admin.exchanges.search') }}" class="flex gap-2">
                <input name="numero" placeholder="Número IX-..." autofocus
                       class="rounded-full border-crema-200 font-mono uppercase focus:border-terracota focus:ring-terracota">
                <button class="rounded-full bg-terracota hover:bg-terracota-600 text-white px-5 font-semibold">Ir</button>
            </form>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-wrap gap-2 mb-4">
            @php $tabs = ['' => 'Todos'] + \App\Models\BookExchange::STATUSES; @endphp
            @foreach ($tabs as $key => $label)
                <a href="{{ route('admin.exchanges.index', array_filter(['estado' => $key, 'q' => $q])) }}"
                   class="px-4 py-2 rounded-full text-sm font-semibold {{ (string) $status === (string) $key ? 'bg-cafe-700 text-crema' : 'bg-white text-cafe-700 border border-crema-200 hover:bg-crema-100' }}">
                    {{ $label }}
                    <span class="ml-1 opacity-70">{{ $key === '' ? $counts->sum() : ($counts[$key] ?? 0) }}</span>
                </a>
            @endforeach
        </div>

        <form method="GET" class="mb-6 flex gap-3">
            @if ($status) <input type="hidden" name="estado" value="{{ $status }}"> @endif
            <input name="q" value="{{ $q }}" placeholder="Buscar por número, cliente o título del libro"
                   class="flex-1 rounded-full border-crema-200 focus:border-terracota focus:ring-terracota">
            <button class="rounded-full bg-cafe-700 hover:bg-cafe-900 text-crema px-6">Filtrar</button>
        </form>

        <div class="bg-white rounded-2xl shadow-sm border border-crema-200 overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-crema-100 text-cafe-700 text-left">
                    <tr>
                        <th class="px-4 py-3">Número</th>
                        <th class="px-4 py-3">Cliente</th>
                        <th class="px-4 py-3">Deja</th>
                        <th class="px-4 py-3">Se lleva</th>
                        <th class="px-4 py-3">Fecha</th>
                        <th class="px-4 py-3">Estado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-crema-200">
                    @forelse ($exchanges as $exchange)
                        <tr class="hover:bg-crema cursor-pointer" onclick="window.location='{{ route('admin.exchanges.show', $exchange) }}'">
                            <td class="px-4 py-3 font-mono font-bold">{{ $exchange->exchange_number }}</td>
                            <td class="px-4 py-3">{{ $exchange->user->name ?? 'Cliente eliminado' }}</td>
                            <td class="px-4 py-3">{{ $exchange->offered_title }}</td>
                            <td class="px-4 py-3">{{ $exchange->requestedBook->title ?? '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $exchange->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3">@include('partials.exchange-status', ['exchange' => $exchange])</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-10 text-center text-cafe-500">No hay intercambios con esos filtros.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $exchanges->links() }}</div>
    </div>
</x-app-layout>