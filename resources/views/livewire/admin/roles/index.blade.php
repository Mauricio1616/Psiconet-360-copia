<div class="p-6 space-y-6">
    @include('livewire.admin.roles.create')
    @include('livewire.admin.roles.createPermiso')
    @include('components.alert')

    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 border-b pb-3 mb-4">
        <!-- Título y descripción -->
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <i class="fa-solid fa-users-gear text-blue-600"></i>
                Gestión de Roles
            </h1>
            <p class="text-gray-500 text-sm">
                Administra los roles y permisos dentro del sistema.
            </p>
        </div>

        <!-- Botones de acción -->
        <div class="flex gap-2">
            <a href="{{ route('admin.permisos') }}"
                class="flex items-center gap-2 bg-green-600 text-white px-4 py-2 rounded-lg shadow hover:bg-green-700 transition">
                <i class="fa-solid fa-key"></i>
                <span class="hidden sm:inline">Ver Permisos</span>
            </a>

            <button wire:click="createPermiso"
                class="flex items-center gap-2 bg-green-600 text-white px-4 py-2 rounded-lg shadow hover:bg-green-700 transition">
                <i class="fa-solid fa-key"></i>
                <span class="hidden sm:inline">Crear Permiso</span>
            </button>

            <button wire:click="create"
                class="flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition">
                <i class="fa-solid fa-user-shield"></i>
                <span class="hidden sm:inline">Crear Rol</span>
            </button>
        </div>
    </div>

    <!-- Tabla Roles -->
    <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-100">
        <table class="min-w-full text-sm text-left text-gray-700">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider w-1/4">Nombre</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider">Permisos</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider text-center w-32">Acciones
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($roles as $role)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-medium text-gray-800">{{ ucfirst($role->name) }}</td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-2">
                                @forelse($role->permissions as $perm)
                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium">
                                        {{ $perm->name }}
                                    </span>
                                @empty
                                    <span class="text-gray-400 text-sm italic">Sin permisos</span>
                                @endforelse
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center space-x-3">
                            <!-- Botón Editar -->
                            <button wire:click="edit({{ $role->id }})"
                                class="text-blue-600 hover:text-blue-800 transition transform hover:scale-110"
                                title="Editar rol">
                                <i class="fa-solid fa-pen-to-square text-lg"></i>
                            </button>

                            <!-- Botón Eliminar -->
                            <button wire:click="delete({{ $role->id }})"
                                class="text-red-600 hover:text-red-800 transition transform hover:scale-110"
                                title="Eliminar rol">
                                <i class="fa-solid fa-trash-can text-lg"></i>
                            </button>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center py-6 text-gray-500 italic">
                            No hay roles registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
