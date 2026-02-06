<div class="p-6 space-y-6">
    @include('components.alert')
    @include('components.delete-modal')
    @include('livewire.admin.docente.create')

    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 border-b pb-3 mb-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <i class="fa-solid fa-chalkboard-user text-indigo-600"></i>
                Gestión de Docentes
            </h1>
            <p class="text-gray-500 text-sm">Administra los docentes registrados en el sistema.</p>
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
                <i class="fa-solid fa-user-plus"></i>
                <span class="hidden sm:inline">Nuevo Docente</span>
            </button>
        </div>
    </div>

    <!-- Tabla -->
    <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-100">
        <table class="min-w-full text-sm text-left text-gray-700">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider w-16">#</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider">Nombre</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider">C.I.</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider">Registro</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider">Materias</th>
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
                        <td class="px-6 py-4 text-gray-600">{{ $row->numeroCi }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $row->registroUniversitario ?? '-' }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $row->email }}</td>

                        <td class="px-6 py-4">
                            @if($row->materias->count() > 0)
                                <div class="flex flex-wrap gap-1">
                                    @foreach($row->materias as $materia)
                                        <span
                                            class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                            {{ $materia->codigo }}
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-gray-400 italic text-xs">Sin materias</span>
                            @endif
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">
                            @if(!$row->trashed())
                                <select wire:change="updateEstado({{ $row->id }}, $event.target.value)" class="border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 w-full
                                                                    @if ($row->estadoCuenta) bg-green-100 text-green-700
                                                                    @else
                                                                    bg-red-100 text-red-700 @endif">
                                    <option value="1" @if ($row->estadoCuenta) selected @endif>Activo</option>
                                    <option value="0" @if (!$row->estadoCuenta) selected @endif>Desactivado
                                    </option>
                                </select>
                            @else
                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">Eliminado</span>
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
                        <td colspan="8" class="text-center py-6 text-gray-500 italic">
                            No hay docentes registrados.
                            @if($mostrarEliminados) <br> (No hay docentes en la papelera) @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>