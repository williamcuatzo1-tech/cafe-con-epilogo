@php
    $hour = now()->hour;
    $greet = $hour < 12 ? 'Buenos días' : ($hour < 19 ? 'Buenas tardes' : 'Buenas noches');
    $max = max(1, $salesChart->max('total'));
    $weekTotal = $salesChart->sum('total');
@endphp
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
            <div>
                <p class="text-sm text-cafe-500 capitalize">{{ now()->locale('es')->isoFormat('dddd D [de] MMMM') }}</p>
                <h2 class="font-display text-3xl font-bold mt-1">{{ $greet }}, {{ strtok(auth()->user()->name, ' ') }} {!! \App\Support\Icon::svg('coffee') !!}</h2>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.books.create') }}" class="btn-secondary !py-2 text-sm">+ Libro</a>
                <a href="{{ route('admin.coffees.create') }}" class="btn-secondary !py-2 text-sm">+ Café</a>
                <a href="{{ route('catalog') }}" class="btn-primary !py-2 text-sm">Ver tienda</a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

        {{-- Buscador rapido --}}
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-cafe-700 to-cafe-900 text-crema p-6 sm:p-8 shadow-lift">
            <div class="absolute -right-16 -top-16 h-56 w-56 rounded-full bg-terracota/20 blur-3xl"></div>
            <div class="relative grid md:grid-cols-2 gap-6 items-center">
                <div>
                    <h3 class="font-display text-2xl font-bold">{!! \App\Support\Icon::svg('search') !!} Buscar pedido o intercambio</h3>
                    <p class="text-sm text-crema/70 mt-1">Escribe el número que te muestra el cliente: completo o solo una parte.</p>
                </div>
                <form method="GET" action="{{ route('admin.orders.search') }}" class="flex items-center gap-2 rounded-full bg-white p-1.5">
                    <input name="numero" autofocus placeholder="CE-... o IX-..."
                           class="flex-1 !border-0 !shadow-none bg-transparent px-4 py-2 text-cafe-900 font-mono uppercase placeholder:normal-case placeholder:font-sans placeholder:text-cafe-300 focus:!ring-0">
                    <button class="btn-primary">Buscar</button>
                </form>
            </div>
        </div>

        {{-- Indicadores --}}
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['Ventas de hoy', '$'.number_format($salesToday, 2), $ordersToday.' pedido(s) hoy', \App\Support\Icon::svg('banknote'), 'bg-salvia-100 text-salvia-800', null],
                ['Ventas del mes', '$'.number_format($salesMonth, 2), 'Pagados y entregados', \App\Support\Icon::svg('trending-up'), 'bg-cafe-100 text-cafe-700', null],
                ['Por cobrar', $pendingOrders, 'Pendientes o pago en tienda', \App\Support\Icon::svg('hourglass'), 'bg-amber-100 text-amber-800', route('admin.orders.index', ['estado' => 'pagar_en_tienda'])],
                ['Por entregar', $toDeliver, 'Pagados, listos para recoger', \App\Support\Icon::svg('package'), 'bg-terracota-100 text-terracota-600', route('admin.orders.index', ['estado' => 'pagado'])],
            ] as [$label, $value, $hint, $icon, $chip, $url])
                <div class="card p-5 transition hover:-translate-y-0.5 hover:shadow-lift">
                    <div class="flex items-start justify-between">
                        <p class="text-sm text-cafe-500">{{ $label }}</p>
                        <span class="h-10 w-10 rounded-2xl flex items-center justify-center text-xl {{ $chip }}">{!! $icon !!}</span>
                    </div>
                    <p class="mt-3 text-3xl font-bold">{{ $value }}</p>
                    <div class="mt-1 flex items-center justify-between">
                        <p class="text-xs text-cafe-500">{{ $hint }}</p>
                        @if ($url)
                            <a href="{{ $url }}" class="text-xs font-semibold text-terracota-600 hover:underline">Ver &rarr;</a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="grid lg:grid-cols-3 gap-6">
            {{-- Grafica de ventas --}}
            <div class="card p-6 lg:col-span-2">
                <div class="flex items-start justify-between">
                    <div>
                        <h3 class="font-display text-xl font-bold">Ventas de los últimos 7 días</h3>
                        <p class="text-sm text-cafe-500">Total de la semana: <span class="font-semibold text-cafe-900">${{ number_format($weekTotal, 2) }}</span></p>
                    </div>
                    <span class="text-xs text-cafe-500">Pasa el cursor sobre las barras</span>
                </div>
                <div class="mt-8 flex items-end gap-3 h-56">
                    @foreach ($salesChart as $day)
                        <div class="group flex-1 h-full flex flex-col items-center gap-2">
                            <span class="text-[11px] font-semibold text-cafe-700 opacity-0 group-hover:opacity-100 transition">${{ number_format($day['total'], 0) }}</span>
                            <div class="w-full flex-1 flex items-end">
                                <div class="w-full rounded-t-xl transition-all duration-500 {{ $loop->last ? 'bg-gradient-to-t from-terracota-600 to-terracota' : 'bg-gradient-to-t from-cafe-300 to-cafe-100 group-hover:from-cafe-500 group-hover:to-cafe-300' }}"
                                     style="height: {{ max(3, round($day['total'] / $max * 100)) }}%"></div>
                            </div>
                            <span class="text-xs capitalize {{ $loop->last ? 'font-bold text-terracota-600' : 'text-cafe-500' }}">{{ $loop->last ? 'Hoy' : $day['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Accesos y stock bajo --}}
            <div class="space-y-6">
                <div class="card p-6">
                    <h3 class="font-display text-xl font-bold mb-4">Accesos rápidos</h3>
                    <div class="grid grid-cols-2 gap-3">
                        @foreach ([
                            [\App\Support\Icon::svg('repeat'), 'Intercambios', $activeExchanges.' activos', route('admin.exchanges.index')],
                            [\App\Support\Icon::svg('users'), 'Clientes', $clientsCount.' registrados', route('admin.users.index', ['rol' => 'cliente'])],
                            [\App\Support\Icon::svg('book-open'), 'Libros', $booksCount.' en catálogo', route('admin.books.index')],
                            [\App\Support\Icon::svg('coffee'), 'Cafés', $coffeesCount.' en menú', route('admin.coffees.index')],
                        ] as [$icon, $label, $hint, $url])
                            <a href="{{ $url }}" class="rounded-2xl bg-crema-100 hover:bg-crema-200 p-4 transition">
                                <span class="text-2xl">{!! $icon !!}</span>
                                <p class="mt-2 font-semibold text-sm">{{ $label }}</p>
                                <p class="text-xs text-cafe-500">{{ $hint }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="card p-6">
                    <h3 class="font-display text-xl font-bold mb-4">{!! \App\Support\Icon::svg('alert') !!} Stock bajo</h3>
                    @forelse ($lowStock as $item)
                        <a href="{{ $item->url }}" class="flex items-center gap-3 py-2 group">
                            <span class="text-xl">{!! $item->icon !!}</span>
                            <span class="flex-1 text-sm truncate group-hover:text-terracota-600">{{ $item->name }}</span>
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ $item->stock === 0 ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800' }}">
                                {{ $item->stock === 0 ? 'Agotado' : $item->stock }}
                            </span>
                        </a>
                    @empty
                        <p class="text-sm text-cafe-500">&#10003; Todo el inventario está bien surtido.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Ultimos pedidos --}}
        <div class="card overflow-hidden">
            <div class="flex items-center justify-between p-6 border-b border-crema-200">
                <h3 class="font-display text-xl font-bold">Últimos pedidos</h3>
                <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-terracota-600 hover:underline">Ver todos &rarr;</a>
            </div>
            <div class="divide-y divide-crema-200">
                @forelse ($latestOrders as $order)
                    <a href="{{ route('admin.orders.show', $order) }}" class="flex flex-wrap items-center gap-4 px-6 py-4 hover:bg-crema transition">
                        <span class="h-10 w-10 rounded-full bg-cafe-900 text-crema flex items-center justify-center font-bold text-sm">
                            {{ mb_strtoupper(mb_substr($order->user->name ?? '?', 0, 1)) }}
                        </span>
                        <div class="flex-1 min-w-0">
                            <p class="font-mono font-bold">{{ $order->order_number }}</p>
                            <p class="text-xs text-cafe-500 truncate">{{ $order->user->name ?? 'Cliente eliminado' }} &middot; {{ $order->created_at->locale('es')->diffForHumans() }}</p>
                        </div>
                        @include('partials.order-status', ['order' => $order])
                        <span class="w-24 text-right font-bold">${{ number_format($order->total, 2) }}</span>
                    </a>
                @empty
                    <p class="px-6 py-10 text-center text-cafe-500">Aún no hay pedidos.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>