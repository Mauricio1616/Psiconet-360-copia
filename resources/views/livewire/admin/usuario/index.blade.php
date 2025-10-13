<div class="p-6 space-y-6">
    @include('components.alert')
    @include('livewire.admin.usuario.create')

    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 border-b pb-3 mb-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <i class="fa-solid fa-users text-indigo-600"></i>
                Gestión de Usuarios
            </h1>
            <p class="text-gray-500 text-sm">Administra los usuarios y sus roles dentro del sistema.</p>
        </div>

        <button wire:click="abrirModal"
            class="flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded-lg shadow hover:bg-indigo-700 transition">
            <i class="fa-solid fa-user-plus"></i>
            <span class="hidden sm:inline">Nuevo Usuario</span>
        </button>
    </div>

    <!-- Tabla -->
    <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-100">
        <table class="min-w-full text-sm text-left text-gray-700">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider w-16">#</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider">Nombre</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider">Registro</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider">Rol</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider text-center w-32">Acciones</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">
                @forelse($usuarios as $index => $row)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-medium text-gray-800">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 text-gray-900">{{ $row->name }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $row->registroUniversitario ?? '-' }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $row->email }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ implode(', ', $row->getRoleNames()->toArray()) }}</td>
                        <td class="px-6 py-4 text-center space-x-3">
                            <button wire:click="editar({{ $row->id }})"
                                class="text-blue-600 hover:text-blue-800 transition transform hover:scale-110"
                                title="Editar">
                                <i class="fa-solid fa-pen-to-square text-lg"></i>
                            </button>

                            <button wire:click="eliminar({{ $row->id }})"
                                class="text-red-600 hover:text-red-800 transition transform hover:scale-110"
                                title="Eliminar"
                                onclick="return confirm('¿Seguro de eliminar este usuario?')">
                                <i class="fa-solid fa-trash-can text-lg"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-6 text-gray-500 italic">
                            No hay usuarios registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
