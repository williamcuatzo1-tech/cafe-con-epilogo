@php
    $input = 'mt-1 w-full rounded-xl border-crema-200 focus:border-terracota focus:ring-terracota';
@endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display text-2xl font-bold">Nuevo intercambio</h2>
    </x-slot>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if ($errors->any())
            <div class="mb-6 rounded-xl bg-red-50 text-red-700 px-4 py-3">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($books->isEmpty())
            <div class="bg-white rounded-2xl border border-crema-200 p-10 text-center text-cafe-500">
                Por ahora no hay libros disponibles para intercambio. ¡Vuelve pronto!
            </div>
        @else
            <form method="POST" action="{{ route('exchanges.store') }}" class="grid lg:grid-cols-2 gap-6">
                @csrf

                <div class="bg-white rounded-2xl border border-crema-200 p-6 space-y-4 h-fit">
                    <h3 class="font-display text-lg font-bold">{!! \App\Support\Icon::svg('download') !!} El libro que traes</h3>
                    <label class="block">
                        <span class="text-sm font-medium">Título *</span>
                        <input name="offered_title" value="{{ old('offered_title') }}" required class="{{ $input }}">
                    </label>
                    <label class="block">
                        <span class="text-sm font-medium">Autor *</span>
                        <input name="offered_author" value="{{ old('offered_author') }}" required class="{{ $input }}">
                    </label>
                    <label class="block">
                        <span class="text-sm font-medium">Estado del libro *</span>
                        <select name="offered_condition" required class="{{ $input }}">
                            <option value="">Selecciona...</option>
                            @foreach (['nuevo' => 'Nuevo o como nuevo', 'bueno' => 'Bueno (señales leves de uso)', 'regular' => 'Regular (desgaste visible)'] as $val => $label)
                                <option value="{{ $val }}" @selected(old('offered_condition') === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <p class="text-xs text-cafe-500">Revisaremos el libro en tienda antes de completar el intercambio.</p>
                </div>

                <div class="bg-white rounded-2xl border border-crema-200 p-6">
                    <h3 class="font-display text-lg font-bold mb-4">{!! \App\Support\Icon::svg('upload') !!} El libro que te llevas</h3>
                    <div class="space-y-3 max-h-[28rem] overflow-y-auto pr-1">
                        @foreach ($books as $book)
                            <label class="flex items-center gap-4 rounded-2xl border-2 p-3 cursor-pointer transition has-[:checked]:border-terracota has-[:checked]:bg-terracota-100/40 border-crema-200">
                                <input type="radio" name="requested_book_id" value="{{ $book->id }}" class="text-terracota focus:ring-terracota"
                                       @checked($selected === (int) $book->id) required>
                                <div class="h-14 w-11 rounded-lg bg-crema-100 flex items-center justify-center overflow-hidden shrink-0">
                                    @if ($book->image)
                                        <img src="{{ asset('storage/'.$book->image) }}" class="h-full w-full object-cover">
                                    @else
                                        <span class="text-2xl">{!! \App\Support\Icon::svg('book-open') !!}</span>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <div class="font-semibold">{{ $book->title }}</div>
                                    <div class="text-xs text-cafe-500">{{ $book->author }} &middot; {{ $book->stock }} disponible(s)</div>
                                </div>
                            </label>
                        @endforeach
                    </div>

                    <button class="mt-6 w-full rounded-full bg-terracota hover:bg-terracota-600 text-white py-3 font-semibold">
                        Solicitar intercambio
                    </button>
                </div>
            </form>
        @endif
    </div>
</x-app-layout>