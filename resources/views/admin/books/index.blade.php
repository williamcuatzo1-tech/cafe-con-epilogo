<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="font-display text-2xl font-bold">Libros</h2>
            <a href="{{ route('admin.books.create') }}" class="inline-flex w-fit rounded-full bg-terracota hover:bg-terracota-600 text-white px-5 py-2 font-semibold">+ Nuevo libro</a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <form method="GET" class="mb-6 flex gap-3">
            <input name="q" value="{{ $q }}" placeholder="Buscar por título o autor"
                   class="flex-1 rounded-full border-crema-200 focus:border-terracota focus:ring-terracota">
            <button class="rounded-full bg-cafe-700 hover:bg-cafe-900 text-crema px-6">Buscar</button>
        </form>

        <div class="bg-white rounded-2xl shadow-sm border border-crema-200 overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-crema-100 text-cafe-700 text-left">
                    <tr>
                        <th class="px-4 py-3">Libro</th>
                        <th class="px-4 py-3">Precio</th>
                        <th class="px-4 py-3">Stock</th>
                        <th class="px-4 py-3">Intercambio</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-crema-200">
                    @forelse ($books as $book)
                        <tr class="hover:bg-crema">
                            <td class="px-4 py-3">
                                <div class="font-semibold">{{ $book->title }}</div>
                                <div class="text-xs text-cafe-500">{{ $book->author }}</div>
                            </td>
                            <td class="px-4 py-3">${{ number_format($book->price, 2) }}</td>
                            <td class="px-4 py-3 {{ $book->stock <= 2 ? 'text-red-600 font-semibold' : '' }}">{{ $book->stock }}</td>
                            <td class="px-4 py-3">{{ $book->available_for_exchange ? 'Sí' : 'No' }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded-full text-xs {{ $book->is_active ? 'bg-salvia-100 text-salvia-800' : 'bg-gray-100 text-gray-500' }}">
                                    {{ $book->is_active ? 'Visible' : 'Oculto' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('admin.inventory.index', ['producto' => 'book-'.$book->id]) }}" class="mr-3 text-cafe-500 hover:underline">Historial</a>
                                <a href="{{ route('admin.books.edit', $book) }}" class="font-semibold text-terracota-600 hover:underline">Editar</a>
                                <form method="POST" action="{{ route('admin.books.destroy', $book) }}" class="inline"
                                      onsubmit="return confirm('¿Eliminar este libro?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="ml-3 text-red-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-10 text-center text-cafe-500">No hay libros registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $books->links() }}</div>
    </div>
</x-app-layout>