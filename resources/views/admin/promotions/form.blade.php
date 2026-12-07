@php
    $input = 'mt-1 w-full rounded-xl border-crema-200 focus:border-terracota focus:ring-terracota';
@endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display text-3xl font-bold">{{ $promotion->exists ? 'Editar publicación' : 'Nueva publicación' }}</h2>
    </x-slot>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if ($errors->any())
            <div class="mb-6 rounded-2xl bg-red-50 text-red-700 px-4 py-3">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" enctype="multipart/form-data"
              action="{{ $promotion->exists ? route('admin.promotions.update', $promotion) : route('admin.promotions.store') }}"
              x-data="{ type: '{{ old('type', $promotion->type) }}' }" class="space-y-6">
            @csrf
            @if ($promotion->exists) @method('PUT') @endif

            <div class="card p-6">
                <p class="font-semibold mb-3">Tipo de publicación</p>
                <div class="grid sm:grid-cols-2 gap-4">
                    @foreach (['promocion' => ['tag', 'Promoción', 'Ofertas y descuentos. Aparece en el carrusel principal.'], 'evento' => ['calendar', 'Evento', 'Club de lectura, talleres, ferias. Lleva fecha y lugar.']] as $val => [$icon, $label, $text])
                        <label class="cursor-pointer rounded-2xl border-2 p-4 transition" :class="type === '{{ $val }}' ? 'border-terracota bg-terracota-100/40' : 'border-crema-200'">
                            <input type="radio" name="type" value="{{ $val }}" x-model="type" class="sr-only">
                            <x-icon :name="$icon" class="h-6 w-6 text-terracota-600" />
                            <p class="font-semibold mt-2">{{ $label }}</p>
                            <p class="text-xs text-cafe-500">{{ $text }}</p>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="card p-6 space-y-5">
                <div class="grid sm:grid-cols-2 gap-5">
                    <label class="block sm:col-span-2">
                        <span class="text-sm font-medium">Título *</span>
                        <input name="title" value="{{ old('title', $promotion->title) }}" required placeholder="Ej. Café de olla 2x1" class="{{ $input }}">
                    </label>
                    <label class="block">
                        <span class="text-sm font-medium">Texto superior</span>
                        <input name="kicker" value="{{ old('kicker', $promotion->kicker) }}" placeholder="Ej. Oferta de fin de semana" class="{{ $input }}">
                    </label>
                    <label class="block">
                        <span class="text-sm font-medium">Texto destacado</span>
                        <input name="highlight" value="{{ old('highlight', $promotion->highlight) }}" placeholder="Ej. 2x1, Desde $40, Entrada libre" class="{{ $input }}">
                    </label>
                </div>
                <label class="block">
                    <span class="text-sm font-medium">Descripción</span>
                    <textarea name="description" rows="3" class="{{ $input }}">{{ old('description', $promotion->description) }}</textarea>
                </label>
                <div>
                    <span class="text-sm font-medium">Imagen (horizontal, se ve mejor de 1600 &times; 800)</span>
                    @if ($promotion->image)
                        <img src="{{ asset('storage/'.$promotion->image) }}" class="mt-2 h-32 w-full max-w-sm rounded-2xl object-cover">
                    @endif
                    <input type="file" name="image" accept="image/*"
                           class="mt-2 block w-full text-sm file:mr-4 file:rounded-full file:border-0 file:bg-crema-100 file:px-4 file:py-2 file:text-cafe-700">
                </div>
            </div>

            <div class="card p-6 space-y-5">
                <p class="font-semibold">Fechas y botón</p>
                <div class="grid sm:grid-cols-2 gap-5">
                    <label class="block">
                        <span class="text-sm font-medium">Mostrar desde</span>
                        <input type="date" name="starts_at" value="{{ old('starts_at', $promotion->starts_at?->format('Y-m-d')) }}" class="{{ $input }}">
                    </label>
                    <label class="block">
                        <span class="text-sm font-medium">Mostrar hasta</span>
                        <input type="date" name="ends_at" value="{{ old('ends_at', $promotion->ends_at?->format('Y-m-d')) }}" class="{{ $input }}">
                    </label>
                    <label class="block" x-show="type === 'evento'" x-cloak>
                        <span class="text-sm font-medium">Fecha y hora del evento</span>
                        <input type="datetime-local" name="event_at" value="{{ old('event_at', $promotion->event_at?->format('Y-m-d\TH:i')) }}" class="{{ $input }}">
                    </label>
                    <label class="block" x-show="type === 'evento'" x-cloak>
                        <span class="text-sm font-medium">Lugar</span>
                        <input name="location" value="{{ old('location', $promotion->location) }}" placeholder="Ej. Sala de lectura" class="{{ $input }}">
                    </label>
                    <label class="block">
                        <span class="text-sm font-medium">Texto del botón</span>
                        <input name="button_text" value="{{ old('button_text', $promotion->button_text) }}" placeholder="Ej. Ver cafés" class="{{ $input }}">
                    </label>
                    <label class="block">
                        <span class="text-sm font-medium">Enlace del botón</span>
                        <input name="button_url" value="{{ old('button_url', $promotion->button_url) }}" placeholder="Ej. /?tipo=cafes" class="{{ $input }}">
                    </label>
                    <label class="block">
                        <span class="text-sm font-medium">Orden (menor aparece primero)</span>
                        <input type="number" min="0" name="sort_order" value="{{ old('sort_order', $promotion->sort_order ?? 0) }}" class="{{ $input }}">
                    </label>
                    <label class="flex items-center gap-2 self-end pb-2">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $promotion->is_active)) class="rounded">
                        <span class="text-sm">Publicada (visible para los clientes)</span>
                    </label>
                </div>
            </div>

            <div class="flex gap-3">
                <button class="btn-primary">Guardar</button>
                <a href="{{ route('admin.promotions.index') }}" class="btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</x-app-layout>