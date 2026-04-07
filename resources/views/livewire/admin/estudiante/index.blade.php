<div class="p-6 space-y-6">
    @include('components.alert')
    @include('components.delete-modal')
    @include('livewire.admin.estudiante.create')
    @include('livewire.admin.estudiante.createMasivo')

    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 border-b pb-3 mb-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <i class="fa-solid fa-user-graduate text-indigo-600"></i>
                Gestión de Estudiantes
                <span class="bg-indigo-100 text-indigo-800 text-sm font-medium mr-2 px-2.5 py-0.5 rounded ml-2">{{ $totalEstudiantes }} registrados</span>
            </h1>
            <p class="text-gray-500 text-sm">Administra los estudiantes inscritos en el sistema.</p>
        </div>
        <div class="flex items-center gap-3">

            <button wire:click="abrirModalMasivo"
                class="flex items-center gap-2 bg-green-600 text-white px-4 py-2 rounded-lg shadow hover:bg-green-700 transition">
                <i class="fa-solid fa-users"></i>
                <span class="hidden sm:inline">Registro Masivo</span>
            </button>

            <button wire:click="abrirModal"
                class="flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded-lg shadow hover:bg-indigo-700 transition">
                <i class="fa-solid fa-user-plus"></i>
                <span class="hidden sm:inline">Nuevo Estudiante</span>
            </button>
            <button wire:click="registrosEliminados"
                class="flex items-center gap-2 bg-red-600 text-white px-4 py-2 rounded-lg shadow hover:bg-green-700 transition">
                <i class="fa-solid fa-trash-can-arrow-up"></i>
                <span class="hidden sm:inline">Eliminados</span>
            </button>

        </div>
    </div>

    <!-- Search -->
    <div class="mb-4">
        <div class="relative w-full max-w-md flex items-center">
            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                <i class="fa-solid fa-search text-gray-400"></i>
            </div>
            <input type="text" wire:model.live="search" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-10 p-2.5 shadow-sm" placeholder="Buscar por nombre, CI, RU o email...">
        </div>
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
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider">Fecha Registro</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider">Rol Actual</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider">Cambiar Rol</th>

                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider">Estado</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider text-center w-32">Acciones
                    </th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">
                @forelse($usuarios as $index => $row)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-medium text-gray-800">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 text-gray-900">{{ $row->name }} {{ $row->apellido }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $row->registroUniversitario ?? '-' }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $row->email }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $row->created_at->format('d/m/Y H:i') }}</td>

                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                           {{ implode(', ', $row->getRoleNames()->toArray()) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <select wire:change="updateEstado({{ $row->id }}, $event.target.value)"
                                class="border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 w-full
                                @if ($row->estadoCuenta) bg-green-100 text-green-700 @else bg-red-100 text-red-700 @endif">
                                <option value="1" @if ($row->estadoCuenta) selected @endif>Activo</option>
                                <option value="0" @if (!$row->estadoCuenta) selected @endif>Desactivado
                                </option>
                            </select>
                        </td>




                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <select wire:model="rolesSeleccionados.{{ $row->id }}"
                                wire:change="cambiarRol({{ $row->id }})"
                                class="w-full border rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Cambiar Rol</option>
                                @foreach ($roles as $id => $rol)

                                    <option value="{{ $rol }}"
                                        {{ $rol == $row->getRoleNames()->first() ? 'selected' : '' }}>
                                        {{ ucfirst($rol) }}
                                    </option>
                                @endforeach
                            </select>

                        </td>


                        <td class="px-6 py-4 text-center space-x-3">
                            <button wire:click="editar({{ $row->id }})"
                                class="text-blue-600 hover:text-blue-800 transition transform hover:scale-110"
                                title="Editar">
                                <i class="fa-solid fa-pen-to-square text-lg"></i>
                            </button>


                            @if ($mostrarEliminados)
                                <button wire:click="restaurar({{ $row->id }})"
                                    class="text-green-600 hover:text-green-800" title="Restaurar">
                                    <i class="fa-solid fa-arrow-rotate-left text-lg"></i>
                                </button>
                                <button wire:click="eliminarPermanentemente({{ $row->id }})"
                                    class="text-red-600 hover:text-green-800" title="Eliminar Permanentemente">
                                    <i class="fa-solid fa-trash-can text-lg"></i>
                                </button>
                            @else
                                <button @click="$dispatch('confirm-delete', { id: {{ $row->id }} })"
                                    class="text-red-600 hover:text-red-800 transition transform hover:scale-110"
                                    title="Eliminar">
                                    <i class="fa-solid fa-trash-can text-lg"></i>
                                </button>
                            @endif

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-6 text-gray-500 italic">
                            No hay estudiantes registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if ($usuarios->hasPages())
        <div class="mt-4">
            {{ $usuarios->links() }}
        </div>
    @endif
</div>
