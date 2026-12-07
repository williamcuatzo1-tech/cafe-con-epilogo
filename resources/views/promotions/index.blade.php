<x-app-layout>
    <section class="relative overflow-hidden bg-gradient-to-br from-cafe-700 to-cafe-900 text-crema">
        <div class="absolute -right-20 -top-20 h-72 w-72 rounded-full bg-oro/20 blur-3xl"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <p class="text-xs uppercase tracking-[0.35em] text-crema/70">Café con Epílogo</p>
            <h1 class="mt-3 font-display text-5xl font-bold uppercase text-oro">Promociones y eventos</h1>
            <p class="mt-3 text-crema/80 max-w-xl">Ofertas de temporada, clubes de lectura, catas y ferias de intercambio. ¡Te esperamos!</p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-16">
        <section>
            <div class="flex items-center gap-3 mb-6">
                <span class="h-11 w-11 rounded-2xl bg-oro-100 text-oro-600 flex items-center justify-center"><x-icon name="tag" class="h-5 w-5" /></span>
                <h2 class="font-display text-3xl font-bold">Promociones vigentes</h2>
            </div>
            @if ($promotions->isEmpty())
                <div class="card p-10 text-center text-cafe-500">Por ahora no hay promociones activas. ¡Vuelve pronto!</div>
            @else
                <div class="grid gap-6 lg:grid-cols-2">
                    @foreach ($promotions as $promo)
                        @include('partials.promo-card', ['promo' => $promo])
                    @endforeach
                </div>
            @endif
        </section>

        <section>
            <div class="flex items-center gap-3 mb-6">
                <span class="h-11 w-11 rounded-2xl bg-salvia-100 text-salvia-800 flex items-center justify-center"><x-icon name="calendar" class="h-5 w-5" /></span>
                <h2 class="font-display text-3xl font-bold">Próximos eventos</h2>
            </div>
            @if ($events->isEmpty())
                <div class="card p-10 text-center text-cafe-500">No hay eventos programados por el momento.</div>
            @else
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($events as $event)
                        @include('partials.event-card', ['event' => $event])
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-app-layout>