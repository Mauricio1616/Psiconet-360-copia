<div class="p-6 space-y-6">
    @include('components.alert')
    @include('components.delete-modal')

    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 border-b pb-3 mb-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <i class="fa-solid fa-key text-green-600"></i>
                Gestión de Permisos
            </h1>
            <p class="text-gray-500 text-sm">
                Administra los permisos dentro del sistema.
            </p>
        </div>
    </div>

    <!-- Tabla Permisos Atractiva -->
    <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-100">
        <table class="min-w-full text-sm text-left text-gray-700">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider w-1/3">Permiso</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider">Detalles</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider text-center w-32">Acciones
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($permisos as $perm)
                    <tr class="hover:bg-gray-50 transition transform hover:scale-[1.01] duration-150">
                        <!-- Permiso -->
                        <td class="px-6 py-4 font-medium text-gray-800 flex items-center gap-2">
                            <i class="fa-solid fa-key text-green-600"></i>
                            {{ ucfirst($perm->name) }}
                        </td>

                        <!-- Detalles / Edición -->
                        <td class="px-6 py-4">
                            @if ($editingId === $perm->id)
                                <div class="flex items-center gap-2">
                                    <input type="text" wire:model.defer="editingDescription"
                                        class="border border-gray-300 rounded px-2 py-1 w-full" />
                                    <button wire:click="update"
                                        class="bg-green-600 text-white px-2 py-1 rounded hover:bg-green-700">
                                        Guardar
                                    </button>
                                    <button wire:click="cancel"
                                        class="bg-gray-400 text-white px-2 py-1 rounded hover:bg-gray-500">
                                        Cancelar
                                    </button>
                                </div>
                            @else
                                @if ($perm->description)
                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium">
                                        {{ ucfirst($perm->description) }}
                                    </span>
                                @else
                                    <span class="text-gray-400 text-sm italic">Sin detalles</span>
                                @endif
                            @endif
                        </td>

                        <!-- Acciones -->
                        <td class="px-6 py-4 text-center space-x-2">
                            @if ($editingId !== $perm->id)
                                <button wire:click="edit({{ $perm->id }})"
                                    class="text-blue-600 hover:text-blue-800 transition transform hover:scale-110"
                                    title="Editar descripción">
                                    <i class="fa-solid fa-pen-to-square text-lg"></i>
                                </button>
                                <button @click="$dispatch('confirm-delete', { id: {{ $perm->id }} })"
                                    class="text-red-600 hover:text-red-800 transition transform hover:scale-110"
                                    title="Eliminar">
                                    <i class="fa-solid fa-trash-can text-lg"></i>
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center py-6 text-gray-500 italic">
                            No hay permisos registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>
