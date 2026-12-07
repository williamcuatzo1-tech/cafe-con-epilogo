@php
    $statusColors = [
        'Visible' => 'bg-salvia-100 text-salvia-800', 'Programada' => 'bg-amber-100 text-amber-800',
        'Vencida' => 'bg-red-100 text-red-700', 'Finalizado' => 'bg-gray-100 text-gray-600', 'Oculta' => 'bg-gray-100 text-gray-500',
    ];
@endphp
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-display text-3xl font-bold">Promociones y eventos</h2>
                <p class="text-sm text-cafe-500 mt-1">Lo que publiques aquí aparece en el carrusel del catálogo y en la página de promociones.</p>
            </div>
            <a href="{{ route('admin.promotions.create') }}" class="btn-primary w-fit"><x-icon name="plus" class="h-4 w-4" /> Nueva publicación</a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="inline-flex rounded-full bg-white p-1 shadow-soft border border-crema-200 mb-8">
            @foreach (['' => 'Todas', 'promocion' => 'Promociones', 'evento' => 'Eventos'] as $key => $label)
                <a href="{{ route('admin.promotions.index', array_filter(['tipo' => $key])) }}"
                   class="px-5 py-2 rounded-full text-sm font-semibold transition {{ (string) $tipo === (string) $key ? 'bg-cafe-900 text-crema' : 'text-cafe-700 hover:bg-crema-100' }}">{{ $label }}</a>
            @endforeach
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($promotions as $promo)
                <article class="card overflow-hidden flex flex-col">
                    <div class="relative h-40 bg-gradient-to-br from-cafe-700 to-cafe-900">
                        @if ($promo->image)
                            <img src="{{ asset('storage/'.$promo->image) }}" class="h-full w-full object-cover">
                        @else
                            <div class="h-full w-full flex items-center justify-center text-crema/40"><x-icon name="image" class="h-12 w-12" /></div>
                        @endif
                        <div class="absolute top-3 left-3 flex gap-2">
                            <span class="rounded-full px-2.5 py-1 text-[11px] font-bold {{ $promo->isEvent() ? 'bg-salvia-500 text-white' : 'bg-oro text-cafe-900' }}">
                                {{ $promo->isEvent() ? 'Evento' : 'Promoción' }}
                            </span>
                            <span class="rounded-full px-2.5 py-1 text-[11px] font-bold {{ $statusColors[$promo->status] ?? '' }}">{{ $promo->status }}</span>
                        </div>
                    </div>
                    <div class="p-5 flex-1 flex flex-col">
                        @if ($promo->kicker)
                            <p class="text-[11px] uppercase tracking-wider text-cafe-500 font-semibold">{{ $promo->kicker }}</p>
                        @endif
                        <h3 class="font-display text-lg font-bold">{{ $promo->title }}</h3>
                        @if ($promo->highlight)
                            <p class="text-sm font-bold text-oro-600">{{ $promo->highlight }}</p>
                        @endif
                        <div class="mt-3 space-y-1 text-xs text-cafe-500">
                            @if ($promo->event_at)
                                <p class="flex items-center gap-1.5"><x-icon name="clock" class="h-3.5 w-3.5" /> {{ $promo->event_at->format('d/m/Y H:i') }}</p>
                            @endif
                            @if ($promo->starts_at || $promo->ends_at)
                                <p class="flex items-center gap-1.5"><x-icon name="calendar" class="h-3.5 w-3.5" />
                                    {{ $promo->starts_at?->format('d/m/Y') ?? 'Ya' }} &rarr; {{ $promo->ends_at?->format('d/m/Y') ?? 'Sin fecha de fin' }}
                                </p>
                            @endif
                        </div>
                        <div class="mt-auto pt-4 flex items-center gap-3 text-sm">
                            <a href="{{ route('admin.promotions.edit', $promo) }}" class="inline-flex items-center gap-1 font-semibold text-terracota-600 hover:underline">
                                <x-icon name="pencil" class="h-4 w-4" /> Editar
                            </a>
                            <form method="POST" action="{{ route('admin.promotions.destroy', $promo) }}" onsubmit="return confirm('¿Eliminar esta publicación?')">
                                @csrf @method('DELETE')
                                <button class="inline-flex items-center gap-1 text-red-600 hover:underline"><x-icon name="trash" class="h-4 w-4" /> Eliminar</button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <div class="card p-10 text-center text-cafe-500 sm:col-span-2 lg:col-span-3">Aún no hay publicaciones.</div>
            @endforelse
        </div>

        <div class="mt-8">{{ $promotions->links() }}</div>
    </div>
</x-app-layout>