<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="font-display text-2xl font-bold">{!! \App\Support\Icon::svg('users') !!} Usuarios</h2>
            <a href="{{ route('admin.users.create') }}" class="inline-flex w-fit rounded-full bg-terracota hover:bg-terracota-600 text-white px-5 py-2 font-semibold">+ Nuevo usuario</a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-wrap gap-2 mb-4">
            @foreach (['' => 'Todos', 'cliente' => 'Clientes', 'admin' => 'Administradores'] as $key => $label)
                <a href="{{ route('admin.users.index', array_filter(['rol' => $key, 'q' => $q])) }}"
                   class="px-4 py-2 rounded-full text-sm font-semibold {{ (string) $role === (string) $key ? 'bg-cafe-700 text-crema' : 'bg-white text-cafe-700 border border-crema-200 hover:bg-crema-100' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <form method="GET" class="mb-6 flex gap-3">
            @if ($role) <input type="hidden" name="rol" value="{{ $role }}"> @endif
            <input name="q" value="{{ $q }}" placeholder="Buscar por nombre o correo"
                   class="flex-1 rounded-full border-crema-200 focus:border-terracota focus:ring-terracota">
            <button class="rounded-full bg-cafe-700 hover:bg-cafe-900 text-crema px-6">Buscar</button>
        </form>

        <div class="bg-white rounded-2xl shadow-sm border border-crema-200 overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-crema-100 text-cafe-700 text-left">
                    <tr>
                        <th class="px-4 py-3">Nombre</th>
                        <th class="px-4 py-3">Teléfono</th>
                        <th class="px-4 py-3">Rol</th>
                        <th class="px-4 py-3 text-center">Pedidos</th>
                        <th class="px-4 py-3 text-center">Intercambios</th>
                        <th class="px-4 py-3">Registrado</th>
                        <th class="px-4 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-crema-200">
                    @forelse ($users as $user)
                        <tr class="hover:bg-crema">
                            <td class="px-4 py-3">
                                <div class="font-semibold">{{ $user->name }}</div>
                                <div class="text-xs text-cafe-500">{{ $user->email }}</div>
                            </td>
                            <td class="px-4 py-3">{{ $user->phone ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $user->role === 'admin' ? 'bg-cafe-100 text-cafe-700' : 'bg-salvia-100 text-salvia-800' }}">
                                    {{ $user->role === 'admin' ? 'Administrador' : 'Cliente' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">{{ $user->orders_count }}</td>
                            <td class="px-4 py-3 text-center">{{ $user->exchanges_count }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $user->created_at?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('admin.users.edit', $user) }}" class="font-semibold text-terracota-600 hover:underline">Editar</a>
                                @if ((int) $user->id !== (int) auth()->id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline"
                                          onsubmit="return confirm('¿Eliminar a {{ $user->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="ml-3 text-red-600 hover:underline">Eliminar</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-10 text-center text-cafe-500">No hay usuarios con esos filtros.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $users->links() }}</div>
    </div>
</x-app-layout>