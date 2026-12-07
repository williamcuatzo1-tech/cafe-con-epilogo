@php
    $input = 'w-full rounded-xl border-crema-200 text-sm focus:border-terracota focus:ring-terracota';
@endphp
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
            <div>
                <h2 class="font-display text-3xl font-bold">Historial de inventario</h2>
                <p class="text-sm text-cafe-500 mt-1">
                    @if ($current)
                        Movimientos de <span class="font-semibold text-cafe-900">{{ $current['label'] }}</span> &middot; stock actual: <span class="font-bold">{{ $current['stock'] }}</span>
                    @else
                        Cada entrada y salida de stock: ventas, cancelaciones, intercambios y ajustes.
                    @endif
                </p>
            </div>
            @if ($current)
                <a href="{{ route('admin.inventory.index') }}" class="btn-secondary !py-2 text-sm w-fit">Ver todos los productos</a>
            @endif
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6" x-data="{ adjust: {{ $errors->any() || session('error') ? 'true' : 'false' }} }">

        {{-- Resumen --}}
        <div class="grid gap-5 sm:grid-cols-3">
            <div class="card p-5 flex items-center gap-4">
                <span class="h-12 w-12 rounded-2xl bg-salvia-100 text-salvia-800 flex items-center justify-center"><x-icon name="download" class="h-6 w-6" /></span>
                <div>
                    <p class="text-sm text-cafe-500">Entradas</p>
                    <p class="text-2xl font-bold text-salvia-800">+{{ $entradas }}</p>
                </div>
            </div>
            <div class="card p-5 flex items-center gap-4">
                <span class="h-12 w-12 rounded-2xl bg-red-100 text-red-600 flex items-center justify-center"><x-icon name="upload" class="h-6 w-6" /></span>
                <div>
                    <p class="text-sm text-cafe-500">Salidas</p>
                    <p class="text-2xl font-bold text-red-600">{{ $salidas }}</p>
                </div>
            </div>
            <button @click="adjust = !adjust" class="card p-5 flex items-center gap-4 text-left hover:shadow-lift transition">
                <span class="h-12 w-12 rounded-2xl bg-oro-100 text-oro-600 flex items-center justify-center"><x-icon name="pencil" class="h-6 w-6" /></span>
                <div>
                    <p class="font-semibold">Ajuste manual</p>
                    <p class="text-xs text-cafe-500">Mermas, conteos o mercancía nueva</p>
                </div>
            </button>
        </div>

        {{-- Ajuste manual --}}
        <div x-show="adjust" x-cloak x-transition class="card p-6">
            <h3 class="font-display text-lg font-bold mb-4">Registrar ajuste de inventario</h3>
            @if ($errors->any())
                <div class="mb-4 rounded-xl bg-red-50 text-red-700 px-4 py-3 text-sm">
                    @foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach
                </div>
            @endif
            <form method="POST" action="{{ route('admin.inventory.adjust') }}" class="grid gap-4 md:grid-cols-[2fr_1fr_2fr_auto] items-end">
                @csrf
                <label class="block">
                    <span class="text-sm font-medium">Producto</span>
                    <select name="producto" class="mt-1 {{ $input }}" required>
                        <option value="">Selecciona...</option>
                        @foreach ($products as $p)
                            <option value="{{ $p['key'] }}" @selected(old('producto', $producto) === $p['key'])>{{ $p['label'] }} (stock: {{ $p['stock'] }})</option>
                        @endforeach
                    </select>
                </label>
                <label class="block">
                    <span class="text-sm font-medium">Cantidad (+ entra, &minus; sale)</span>
                    <input type="number" name="cantidad" value="{{ old('cantidad') }}" placeholder="Ej. 10 o -2" required class="mt-1 {{ $input }}">
                </label>
                <label class="block">
                    <span class="text-sm font-medium">Motivo</span>
                    <input name="nota" value="{{ old('nota') }}" maxlength="255" placeholder="Ej. Llegó pedido del proveedor / Se dañaron 2" required class="mt-1 {{ $input }}">
                </label>
                <button class="btn-primary !py-2.5">Guardar ajuste</button>
            </form>
        </div>

        {{-- Filtros --}}
        <form method="GET" class="card p-4 grid gap-3 md:grid-cols-6 items-end">
            @if ($producto) <input type="hidden" name="producto" value="{{ $producto }}"> @endif
            <label class="block md:col-span-2">
                <span class="text-xs font-medium text-cafe-500">Buscar</span>
                <input name="q" value="{{ $q }}" placeholder="Producto, CE-..., IX-... o nota" class="mt-1 {{ $input }}">
            </label>
            <label class="block">
                <span class="text-xs font-medium text-cafe-500">Tipo</span>
                <select name="tipo" class="mt-1 {{ $input }}">
                    <option value="">Todos</option>
                    <option value="libro" @selected($tipo === 'libro')>Libros</option>
                    <option value="cafe" @selected($tipo === 'cafe')>Cafés</option>
                </select>
            </label>
            <label class="block">
                <span class="text-xs font-medium text-cafe-500">Motivo</span>
                <select name="motivo" class="mt-1 {{ $input }}">
                    <option value="">Todos</option>
                    @foreach (\App\Models\StockMovement::REASONS as $key => [$label, $color])
                        <option value="{{ $key }}" @selected($reason === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block">
                <span class="text-xs font-medium text-cafe-500">Desde</span>
                <input type="date" name="desde" value="{{ $desde }}" class="mt-1 {{ $input }}">
            </label>
            <label class="block">
                <span class="text-xs font-medium text-cafe-500">Hasta</span>
                <input type="date" name="hasta" value="{{ $hasta }}" class="mt-1 {{ $input }}">
            </label>
            <div class="md:col-span-6 flex gap-2 justify-end">
                <a href="{{ route('admin.inventory.index', array_filter(['producto' => $producto])) }}" class="btn-secondary !py-2 text-sm">Limpiar</a>
                <button class="btn-primary !py-2 text-sm"><x-icon name="search" class="h-4 w-4" /> Filtrar</button>
            </div>
        </form>

        {{-- Tabla --}}
        <div class="bg-white rounded-2xl border border-crema-200 overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-crema-100 text-left">
                    <tr>
                        <th class="px-4 py-3">Fecha</th>
                        <th class="px-4 py-3">Producto</th>
                        <th class="px-4 py-3">Motivo</th>
                        <th class="px-4 py-3 text-center">Cambio</th>
                        <th class="px-4 py-3 text-center">Stock final</th>
                        <th class="px-4 py-3">Referencia / nota</th>
                        <th class="px-4 py-3">Registró</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-crema-200">
                    @forelse ($movements as $m)
                        <tr class="hover:bg-crema">
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div>{{ $m->created_at->format('d/m/Y') }}</div>
                                <div class="text-xs text-cafe-500">{{ $m->created_at->format('H:i') }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.inventory.index', ['producto' => ($m->isBook() ? 'book-' : 'coffee-').$m->product_id]) }}" class="flex items-center gap-2 hover:text-terracota-600">
                                    <span class="h-8 w-8 rounded-lg bg-crema-100 text-cafe-500 flex items-center justify-center shrink-0">
                                        <x-icon :name="$m->isBook() ? 'book-open' : 'coffee'" class="h-4 w-4" />
                                    </span>
                                    <span class="font-medium">{{ $m->product_name }}</span>
                                </a>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-block rounded-full px-2.5 py-1 text-xs font-semibold {{ $m->reason_color }}">{{ $m->reason_label }}</span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex min-w-[3rem] justify-center rounded-full px-2 py-1 font-bold {{ $m->change > 0 ? 'bg-salvia-100 text-salvia-800' : 'bg-red-100 text-red-700' }}">
                                    {{ $m->change > 0 ? '+' : '' }}{{ $m->change }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center font-semibold">{{ $m->stock_after }}</td>
                            <td class="px-4 py-3">
                                @if ($m->reference)
                                    <a href="{{ route('admin.orders.search', ['numero' => $m->reference]) }}" class="font-mono text-xs font-bold text-terracota-600 hover:underline">{{ $m->reference }}</a>
                                @endif
                                @if ($m->note)
                                    <p class="text-xs text-cafe-500">{{ $m->note }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs text-cafe-500">{{ $m->user->name ?? 'Sistema' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-12 text-center text-cafe-500">No hay movimientos con esos filtros.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $movements->links() }}</div>
    </div>
</x-app-layout>