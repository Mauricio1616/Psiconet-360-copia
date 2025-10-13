<div class="p-6 space-y-6">
    @include('components.alert')
    @include('livewire.admin.estudiante.create')
    @include('livewire.admin.estudiante.createMasivo')

    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 border-b pb-3 mb-4">
        <!-- Título y descripción -->
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <i class="fa-solid fa-graduation-cap text-indigo-600"></i>
                Gestión de Estudiantes
            </h1>
            <p class="text-gray-500 text-sm">Administra los estudiantes del sistema.</p>
        </div>

        <!-- Botones de acción -->
        <div class="flex gap-2">
            <button wire:click="$set('openModal', true)"
                class="flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded-lg shadow hover:bg-indigo-700 transition">
                <i class="fa-solid fa-user-plus"></i>
                <span class="hidden sm:inline">Registrar Estudiante</span>
            </button>

            <button wire:click="abrirModalMasivo"
                class="flex items-center gap-2 bg-green-600 text-white px-4 py-2 rounded-lg shadow hover:bg-green-700 transition">
                <i class="fa-solid fa-users"></i>
                <span class="hidden sm:inline">Registro Masivo</span>
            </button>
        </div>
    </div>

    <!-- Tabla Estudiantes -->
    <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-100">
        <table class="min-w-full text-sm text-left text-gray-700">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider w-16">#</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider">Nombre</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider">Registro</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider text-center w-32">Acciones</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">
                @forelse($usuarios as $index => $estudiante)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-medium text-gray-800">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 text-gray-900">{{ $estudiante->name }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $estudiante->registroUniversitario }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $estudiante->email }}</td>
                        <td class="px-6 py-4 text-center space-x-3">
                            <button class="text-blue-600 hover:text-blue-800 transition transform hover:scale-110"
                                title="Editar">
                                <i class="fa-solid fa-pen-to-square text-lg"></i>
                            </button>
                            <button onclick="confirmDelete({{ $estudiante->id }})"
                                class="text-red-600 hover:text-red-800 transition transform hover:scale-110"
                                title="Eliminar">
                                <i class="fa-solid fa-trash-can text-lg"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-6 text-gray-500 italic">
                            No hay estudiantes registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
