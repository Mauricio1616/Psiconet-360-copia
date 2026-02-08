<div class="p-6 space-y-6">
    @include('components.alert')
    @include('components.delete-modal')
    @include('livewire.admin.asignacionAcademica.create')

    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 border-b pb-3 mb-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <i class="fa-solid fa-user-graduate text-indigo-600"></i>
                Gestión de Asignaciones Académicas
            </h1>
            <p class="text-gray-500 text-sm">Administra las asignaciones de docentes a materias.</p>
        </div>

        <div class="flex gap-2">
            @if($mostrarEliminados)
                <button wire:click="verActivos"
                    class="flex items-center gap-2 bg-gray-600 text-white px-4 py-2 rounded-lg shadow hover:bg-gray-700 transition">
                    <i class="fa-solid fa-list"></i>
                    <span class="hidden sm:inline">Ver Activos</span>
                </button>
            @else
                <button wire:click="registrosEliminados"
                    class="flex items-center gap-2 bg-red-600 text-white px-4 py-2 rounded-lg shadow hover:bg-red-700 transition">
                    <i class="fa-solid fa-trash-arrow-up"></i>
                    <span class="hidden sm:inline">Papelera</span>
                </button>
            @endif

            <button wire:click="abrirModal"
                class="flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded-lg shadow hover:bg-indigo-700 transition">
                <i class="fa-solid fa-plus"></i>
                <span class="hidden sm:inline">Nueva Asignación</span>
            </button>
        </div>
    </div>

    <!-- Tabla -->
    <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-100">
        <table class="min-w-full text-sm text-left text-gray-700">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider w-16">#</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider">Gestión</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider">Docente</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider">Materia</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider text-center w-32">Acciones
                    </th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">
                @forelse($asignaciones as $index => $row)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-medium text-gray-800">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 text-gray-600 font-semibold">
                            @if($row->gestion)
                                {{ $row->gestion->nombre }} <span
                                    class="text-xs text-gray-400">({{ $row->gestion->anio }})</span>
                            @else
                                <span class="text-gray-400 italic">--</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-900">
                            @if($row->user)
                                {{ $row->user->name }} {{ $row->user->apellido }}
                            @else
                                <span class="text-gray-400 italic">Docente eliminado</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            @if($row->materia)
                                {{ $row->materia->nombre }} <span class="text-gray-400">({{ $row->materia->codigo }})</span>
                            @else
                                <span class="text-gray-400 italic">Materia eliminada</span>
                            @endif
                        </td>

                        <td class="px-6 py-4 text-center space-x-3">
                            @if($row->trashed())
                                <button wire:click="restaurar({{ $row->id }})"
                                    class="text-green-600 hover:text-green-800 transition transform hover:scale-110"
                                    title="Restaurar">
                                    <i class="fa-solid fa-trash-arrow-up text-lg"></i>
                                </button>
                                <button
                                    @click="$dispatch('confirm-delete', { id: {{ $row->id }}, method: 'eliminarPermanentemente' })"
                                    class="text-red-600 hover:text-red-800 transition transform hover:scale-110"
                                    title="Eliminar Permanentemente">
                                    <i class="fa-solid fa-minus-circle text-lg"></i>
                                </button>
                            @else
                                <button wire:click="editar({{ $row->id }})"
                                    class="text-blue-600 hover:text-blue-800 transition transform hover:scale-110"
                                    title="Editar">
                                    <i class="fa-solid fa-pen-to-square text-lg"></i>
                                </button>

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
                        <td colspan="4" class="text-center py-6 text-gray-500 italic">
                            No hay asignaciones registradas.
                            @if($mostrarEliminados) <br> (No hay asignaciones en la papelera) @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>