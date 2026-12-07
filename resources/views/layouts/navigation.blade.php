@php
    $link = 'px-3 py-2 rounded-full text-crema/75 hover:text-white hover:bg-white/10 transition';
    $active = 'px-3 py-2 rounded-full bg-white/15 text-white';
    $isAdmin = auth()->check() && auth()->user()->isAdmin();
    $isClient = auth()->check() && ! $isAdmin;
    $cartCount = $isClient ? \App\Services\Cart::count() : 0;

    $menu = [['route' => 'catalog', 'match' => ['catalog'], 'label' => 'Catálogo']];

    if ($isAdmin) {
        $menu = array_merge($menu, [
            ['route' => 'admin.dashboard', 'match' => ['admin.dashboard'], 'label' => 'Panel'],
            ['route' => 'admin.orders.index', 'match' => ['admin.orders.*'], 'label' => 'Pedidos'],
            ['route' => 'admin.exchanges.index', 'match' => ['admin.exchanges.*'], 'label' => 'Intercambios'],
            ['label' => 'Productos', 'match' => ['admin.books.*', 'admin.coffees.*', 'admin.inventory.*'], 'children' => [
                ['route' => 'admin.books.index', 'label' => 'Libros', 'icon' => 'book-open'],
                ['route' => 'admin.coffees.index', 'label' => 'Cafés', 'icon' => 'coffee'],
                ['route' => 'admin.inventory.index', 'label' => 'Inventario', 'icon' => 'package'],
            ]],
            ['route' => 'admin.promotions.index', 'match' => ['admin.promotions.*'], 'label' => 'Promos'],
            ['route' => 'admin.users.index', 'match' => ['admin.users.*'], 'label' => 'Usuarios'],
        ]);
    } else {
        $menu[] = ['route' => 'promotions.index', 'match' => ['promotions.*'], 'label' => 'Promociones'];
        if ($isClient) {
            $menu[] = ['route' => 'orders.index', 'match' => ['orders.*'], 'label' => 'Mis pedidos'];
            $menu[] = ['route' => 'exchanges.index', 'match' => ['exchanges.*'], 'label' => 'Intercambios'];
        }
    }
@endphp
<nav x-data="{ open: false }" class="sticky top-0 z-40 bg-cafe-900/95 backdrop-blur text-crema shadow-lg shadow-cafe-900/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-4">
            <a href="{{ route('catalog') }}" class="flex items-center gap-3 shrink-0">
                <span class="h-10 w-10 rounded-2xl bg-terracota flex items-center justify-center shadow-soft"><x-icon name="coffee" class="h-5 w-5" /></span>
                <span class="leading-tight">
                    <span class="block font-display text-lg font-bold">Café con Epílogo</span>
                    <span class="block text-[10px] uppercase tracking-[0.25em] text-crema/60">Libros &amp; café</span>
                </span>
            </a>

            <div class="hidden lg:flex items-center gap-1 text-sm font-medium">
                @foreach ($menu as $item)
                    @if (isset($item['children']))
                        <div class="relative" x-data="{ sub: false }" @click.outside="sub = false">
                            <button @click="sub = !sub" class="inline-flex items-center gap-1 {{ request()->routeIs(...$item['match']) ? $active : $link }}">
                                {{ $item['label'] }}
                                <svg class="h-4 w-4 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                            </button>
                            <div x-show="sub" x-cloak x-transition.origin.top
                                 class="absolute left-0 mt-3 w-52 rounded-2xl bg-white text-cafe-900 shadow-lift ring-1 ring-crema-200 overflow-hidden z-50">
                                @foreach ($item['children'] as $child)
                                    <a href="{{ route($child['route']) }}"
                                       class="flex items-center gap-3 px-4 py-2.5 text-sm hover:bg-crema-100 {{ request()->routeIs(str_replace('.index', '.*', $child['route'])) ? 'bg-crema-100 font-semibold' : '' }}">
                                        <x-icon :name="$child['icon']" class="h-4 w-4 text-terracota-600" /> {{ $child['label'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <a href="{{ route($item['route']) }}" class="{{ request()->routeIs(...$item['match']) ? $active : $link }}">{{ $item['label'] }}</a>
                    @endif
                @endforeach
            </div>

            <div class="hidden lg:flex items-center gap-3">
                @auth
                    @if ($isClient)
                        <a href="{{ route('cart.index') }}" title="Carrito"
                           class="relative h-10 w-10 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center transition">
                            <x-icon name="shopping-cart" class="h-5 w-5" />
                            @if ($cartCount > 0)
                                <span class="absolute -top-1 -right-1 h-5 min-w-5 px-1 rounded-full bg-terracota text-[11px] font-bold flex items-center justify-center ring-2 ring-cafe-900">{{ $cartCount }}</span>
                            @endif
                        </a>
                    @endif

                    <div class="relative" x-data="{ menu: false }">
                        <button @click="menu = !menu" class="flex items-center gap-2 rounded-full bg-white/10 hover:bg-white/20 pl-1 pr-3 py-1 transition">
                            <span class="h-8 w-8 rounded-full bg-crema text-cafe-900 flex items-center justify-center font-bold">
                                {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span class="text-sm font-medium max-w-[8rem] truncate">{{ auth()->user()->name }}</span>
                            <svg class="h-4 w-4 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                        </button>
                        <div x-show="menu" x-cloak @click.outside="menu = false" x-transition.origin.top.right
                             class="absolute right-0 mt-3 w-56 rounded-2xl bg-white text-cafe-900 shadow-lift ring-1 ring-crema-200 overflow-hidden z-50">
                            <div class="px-4 py-3 bg-crema-100">
                                <p class="text-sm font-semibold truncate">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-cafe-500 truncate">{{ auth()->user()->email }}</p>
                            </div>
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm hover:bg-crema-100"><x-icon name="user" class="h-4 w-4" /> Mi perfil</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="w-full flex items-center gap-2 text-left px-4 py-2.5 text-sm text-red-600 hover:bg-red-50"><x-icon name="log-in" class="h-4 w-4 rotate-180" /> Cerrar sesión</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-crema/80 hover:text-white">Iniciar sesión</a>
                    <a href="{{ route('register') }}" class="btn-primary !py-2 text-sm">Crear cuenta</a>
                @endauth
            </div>

            <button @click="open = !open" class="lg:hidden h-10 w-10 rounded-full bg-white/10 flex items-center justify-center">
                <svg x-show="!open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                <svg x-show="open" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>
    </div>

    <div x-show="open" x-cloak x-transition class="lg:hidden border-t border-white/10 px-4 py-4 space-y-1 text-sm font-medium">
        @foreach ($menu as $item)
            @if (isset($item['children']))
                @foreach ($item['children'] as $child)
                    <a href="{{ route($child['route']) }}" class="block {{ $link }}">{{ $child['label'] }}</a>
                @endforeach
            @else
                <a href="{{ route($item['route']) }}" class="block {{ request()->routeIs(...$item['match']) ? $active : $link }}">{{ $item['label'] }}</a>
            @endif
        @endforeach
        @auth
            @if ($isClient)
                <a href="{{ route('cart.index') }}" class="block {{ $link }}">Carrito ({{ $cartCount }})</a>
            @endif
            <a href="{{ route('profile.edit') }}" class="block {{ $link }}">Mi perfil</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full text-left {{ $link }}">Cerrar sesión</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="block {{ $link }}">Iniciar sesión</a>
            <a href="{{ route('register') }}" class="block {{ $link }}">Crear cuenta</a>
        @endauth
    </div>
</nav>