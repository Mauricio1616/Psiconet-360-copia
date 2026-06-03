<div class="p-6 space-y-6">
    @include('components.alert')
    @include('components.delete-modal')
    @include('livewire.admin.materia.create')

    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 border-b pb-3 mb-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <i class="fa-solid fa-book text-indigo-600"></i>
                Gestión de Materias
            </h1>
            <p class="text-gray-500 text-sm">Administra las materias registradas en el sistema.</p>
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
                <span class="hidden sm:inline">Nueva Materia</span>
            </button>
        </div>
    </div>

    @if(!$mostrarEliminados)
        <!-- Filters -->
        <div class="bg-white shadow-lg rounded-xl p-4 border border-gray-100">
            <div class="flex items-center gap-4">
                <label class="text-sm font-medium text-gray-700">
                    <i class="fa-solid fa-filter text-indigo-600"></i> Filtrar por Semestre:
                </label>
                <select id="filterSemestre"
                    class="border-2 border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                    <option value="">Todos los semestres</option>
                    <option value="1">1° Semestre</option>
                    <option value="2">2° Semestre</option>
                    <option value="3">3° Semestre</option>
                    <option value="4">4° Semestre</option>
                    <option value="5">5° Semestre</option>
                    <option value="6">6° Semestre</option>
                    <option value="7">7° Semestre</option>
                    <option value="8">8° Semestre</option>
                    <option value="9">9° Semestre</option>
                    <option value="10">10° Semestre</option>
                    <option value="11">Electivas</option>
                    <option value="12">Talleres</option>
                </select>
            </div>
        </div>

        <!-- Materias Grid by Semestre -->
        <div class="bg-white shadow-lg rounded-xl p-6 border border-gray-100">
            @php
                $materiasBySemestre = $materias->groupBy('semestre')->sortKeys();
            @endphp

            @if($materiasBySemestre->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($materiasBySemestre as $semestre => $materiasGrupo)
                        <div class="semestre-column border-2 border-gray-200 rounded-lg p-4 bg-gray-50"
                            data-semestre="{{ $semestre }}">
                            <!-- Semestre Header -->
                            <div class="bg-indigo-600 text-white px-4 py-2 rounded-lg mb-4 font-bold text-center">
                                @if($semestre == '11')
                                    <i class="fa-solid fa-book-open"></i> ELECTIVAS
                                @elseif($semestre == '12')
                                    <i class="fa-solid fa-palette"></i> TALLERES
                                @elseif($semestre)
                                    {{ $semestre }}° SEMESTRE
                                @else
                                    SIN SEMESTRE
                                @endif
                            </div>

                            <!-- Materias List -->
                            <div class="space-y-2">
                                @foreach($materiasGrupo as $materia)
                                    <div class="materia-item bg-white border border-gray-300 rounded-lg p-3 hover:shadow-md transition-all group"
                                        data-semestre="{{ $materia->semestre }}">
                                        <div class="flex items-start justify-between gap-2">
                                            <div class="flex-1 min-w-0">
                                                <h4 class="font-semibold text-sm text-gray-900 truncate" title="{{ $materia->nombre }}">
                                                    {{ $materia->nombre }}
                                                </h4>
                                                <p class="text-xs text-gray-600 mt-1">
                                                    <span class="font-medium">{{ $materia->codigo }}</span>
                                                    @if($materia->plan)
                                                        <span class="ml-2 text-gray-500">| {{ $materia->plan }}</span>
                                                    @endif
                                                    @if($materia->grupo)
                                                        <span class="text-indigo-600 ml-2">• Grupo {{ $materia->grupo }}</span>
                                                    @endif
                                                </p>
                                                <div class="flex items-center gap-2 mt-1">
                                                    <span
                                                        class="text-xs bg-gray-100 text-gray-700 px-2 py-0.5 rounded">{{ $materia->horas }}h</span>
                                                    @if($materia->turno)
                                                        <span
                                                            class="text-xs bg-blue-100 text-blue-700 px-2 py-0.5 rounded">{{ $materia->turno }}</span>
                                                    @endif
                                                    @if($materia->estado)
                                                        <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded">Activa</span>
                                                    @else
                                                        <span class="text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded">Inactiva</span>
                                                    @endif
                                                </div>
                                            </div>

                                            <!-- Actions -->
                                            <div class="flex flex-col gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                                <button wire:click="editar({{ $materia->id }})"
                                                    class="text-blue-600 hover:text-blue-800 transition" title="Editar">
                                                    <i class="fa-solid fa-pen-to-square text-sm"></i>
                                                </button>
                                                <button @click="$dispatch('confirm-delete', { id: {{ $materia->id }} })"
                                                    class="text-red-600 hover:text-red-800 transition" title="Eliminar">
                                                    <i class="fa-solid fa-trash-can text-sm"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12 text-gray-500">
                    <i class="fa-solid fa-book text-4xl mb-4 opacity-50"></i>
                    <p class="text-lg font-medium">No hay materias registradas</p>
                </div>
            @endif
        </div>

        <!-- JavaScript for Filtering -->
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const semestreFilter = document.getElementById('filterSemestre');

                if (semestreFilter) {
                    semestreFilter.addEventListener('change', function () {
                        const selectedSemestre = this.value;

                        document.querySelectorAll('.semestre-column').forEach(column => {
                            const columnSemestre = column.dataset.semestre;

                            if (selectedSemestre === '' || columnSemestre === selectedSemestre) {
                                column.style.display = 'block';
                            } else {
                                column.style.display = 'none';
                            }
                        });
                    });
                }
            });
        </script>
    @else
        <!-- Deleted Items Table -->
        <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-100">
            <table class="min-w-full text-sm text-left text-gray-700">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider w-16">#</th>
                        <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider">Nombre</th>
                        <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider">Código</th>
                        <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider">Plan</th>
                        <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider">Semestre</th>
                        <th class="px-6 py-3 font-semibold text-gray-600 uppercase tracking-wider text-center w-32">Acciones
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($materias as $index => $row)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-medium text-gray-800">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 text-gray-900">{{ $row->nombre }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $row->codigo }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $row->plan ?? '-' }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $row->semestre ?? '-' }}</td>
                            <td class="px-6 py-4 text-center space-x-3">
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
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-6 text-gray-500 italic">
                                No hay materias en la papelera
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
</div>