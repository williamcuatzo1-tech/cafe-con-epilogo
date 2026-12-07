@php
    $input = 'mt-1 w-full rounded-xl border-crema-200 focus:border-terracota focus:ring-terracota';
@endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display text-2xl font-bold">{{ $coffee->exists ? 'Editar café' : 'Nuevo café' }}</h2>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if ($errors->any())
            <div class="mb-6 rounded-xl bg-red-50 text-red-700 px-4 py-3">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" enctype="multipart/form-data"
              action="{{ $coffee->exists ? route('admin.coffees.update', $coffee) : route('admin.coffees.store') }}"
              class="bg-white rounded-2xl shadow-sm border border-crema-200 p-6 space-y-5">
            @csrf
            @if ($coffee->exists) @method('PUT') @endif

            <div class="grid sm:grid-cols-2 gap-5">
                <label class="block">
                    <span class="text-sm font-medium">Nombre *</span>
                    <input name="name" value="{{ old('name', $coffee->name) }}" required class="{{ $input }}">
                </label>
                <label class="block">
                    <span class="text-sm font-medium">Origen</span>
                    <input name="origin" value="{{ old('origin', $coffee->origin) }}" class="{{ $input }}">
                </label>
                <label class="block">
                    <span class="text-sm font-medium">Tueste</span>
                    <select name="roast_level" class="{{ $input }}">
                        <option value="">Sin especificar</option>
                        @foreach (['claro', 'medio', 'oscuro'] as $r)
                            <option value="{{ $r }}" @selected(old('roast_level', $coffee->roast_level) === $r)>{{ ucfirst($r) }}</option>
                        @endforeach
                    </select>
                </label>
                <div class="grid grid-cols-2 gap-4">
                    <label class="block">
                        <span class="text-sm font-medium">Precio *</span>
                        <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $coffee->price) }}" required class="{{ $input }}">
                    </label>
                    <label class="block">
                        <span class="text-sm font-medium">Stock *</span>
                        <input type="number" min="0" name="stock" value="{{ old('stock', $coffee->stock ?? 0) }}" required class="{{ $input }}">
                    </label>
                </div>
            </div>

            <label class="block">
                <span class="text-sm font-medium">Descripción</span>
                <textarea name="description" rows="4" class="{{ $input }}">{{ old('description', $coffee->description) }}</textarea>
            </label>

            <div>
                <span class="text-sm font-medium">Imagen</span>
                @if ($coffee->image)
                    <img src="{{ asset('storage/'.$coffee->image) }}" class="mt-2 h-32 rounded-xl object-cover">
                @endif
                <input type="file" name="image" accept="image/*"
                       class="mt-2 block w-full text-sm file:mr-4 file:rounded-full file:border-0 file:bg-crema-100 file:px-4 file:py-2 file:text-cafe-700">
            </div>

            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="is_active" value="1" class="rounded text-terracota focus:ring-terracota"
                       @checked(old('is_active', $coffee->is_active))>
                <span class="text-sm">Visible en el catálogo</span>
            </label>

            <div class="flex gap-3 pt-2">
                <button class="rounded-full bg-terracota hover:bg-terracota-600 text-white px-6 py-2 font-semibold">Guardar</button>
                <a href="{{ route('admin.coffees.index') }}" class="rounded-full border border-crema-200 px-6 py-2 hover:bg-crema-100">Cancelar</a>
            </div>
        </form>
    </div>
</x-app-layout>