<div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h2 class="text-3xl font-bold text-gray-800">
                <i class="fa-solid fa-layer-group text-c-pri mr-2"></i> Gestión Académica
            </h2>
            <p class="text-gray-600 mt-1">Programa académico y docentes asignados</p>
        </div>

        @if($activeGestion)
            <div class="bg-indigo-100 border-l-4 border-indigo-500 text-indigo-700 p-4 rounded shadow-sm">
                <p class="font-bold">Gestión Activa</p>
                <p>{{ $activeGestion->nombre }} ({{ $activeGestion->anio }})</p>
            </div>
        @else
            <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded shadow-sm">
                <p class="font-bold">Aviso</p>
                <p>No hay gestión académica activa.</p>
            </div>
        @endif
    </div>

    @role('administrador')
    <div class="mb-8 bg-white p-6 rounded-xl shadow-md border border-gray-100">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Filtrar por Docente</h3>

        <div class="relative max-w-xl">
            @if($selectedDocenteId)
                <div class="flex items-center justify-between p-3 bg-indigo-50 border border-indigo-200 rounded-lg">
                    <div class="flex items-center">
                        <div
                            class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold mr-3">
                            <i class="fa-solid fa-user-tie"></i>
                        </div>
                        <div>
                            <span class="text-xs text-indigo-500 font-bold uppercase tracking-wider">Docente
                                Seleccionado</span>
                            <p class="font-medium text-gray-900">{{ $selectedDocenteName }}</p>
                        </div>
                    </div>
                    <button wire:click="clearDocenteSelection"
                        class="text-gray-400 hover:text-red-500 transition-colors p-2">
                        <i class="fa-solid fa-times"></i>
                    </button>
                </div>
            @else
                <div x-data="{ 
                        open: false, 
                        toggle() { 
                            if (this.open) {
                                return this.close()
                            }
                            this.$refs.button.focus()
                            this.open = true
                        },
                        close(focusAfter) {
                            if (! this.open) return
                            this.open = false
                            focusAfter && focusAfter.focus()
                        }
                    }" 
                    x-on:keydown.escape.prevent.stop="close($refs.button)" 
                    x-on:focusin.window="! $refs.panel.contains($event.target) && close()"
                    class="relative">

                    <!-- Trigger Button -->
                    <button x-ref="button" x-on:click="toggle()" type="button" 
                        class="relative w-full bg-white border border-gray-300 rounded-md shadow-sm pl-3 pr-10 py-2 text-left cursor-default focus:outline-none focus:ring-1 focus:ring-c-pri focus:border-c-pri sm:text-sm" 
                        aria-haspopup="listbox" :aria-expanded="open" aria-labelledby="listbox-label">
                        <span class="block truncate text-gray-500">
                            Seleccionar docente...
                        </span>
                        <span class="absolute inset-y-0 right-0 flex items-center pr-2 pointer-events-none">
                            <i class="fa-solid fa-chevron-down text-gray-400"></i>
                        </span>
                    </button>

                    <!-- Dropdown Panel -->
                    <div x-show="open" x-ref="panel" x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                        class="absolute z-10 mt-1 w-full bg-white shadow-lg max-h-60 rounded-md py-1 text-base ring-1 ring-black ring-opacity-5 overflow-auto focus:outline-none sm:text-sm" 
                        style="display: none;">
                        
                        <!-- Search Input inside Dropdown -->
                        <div class="px-2 py-2 sticky top-0 bg-white border-b border-gray-100">
                            <input type="text" wire:model.live.debounce.300ms="searchDocente" 
                                x-trap="open" x-ref="search" placeholder="Buscar..." 
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-c-pri focus:ring focus:ring-c-pri focus:ring-opacity-50 text-sm">
                        </div>

                        <!-- Options List -->
                        <ul tabindex="-1" role="listbox" aria-labelledby="listbox-label" aria-activedescendant="listbox-option-3" class="max-h-56 overflow-auto">
                            @if(!empty($docentes) && count($docentes) > 0)
                                @foreach($docentes as $docente)
                                    <li wire:click="selectDocente({{ $docente->id }}, '{{ $docente->name }} {{ $docente->apellido }}'); open = false" 
                                        class="text-gray-900 cursor-default select-none relative py-2 pl-3 pr-9 hover:bg-indigo-50" 
                                        role="option">
                                        <div class="flex items-center">
                                            <span class="font-normal block truncate">
                                                {{ $docente->name }} {{ $docente->apellido }}
                                            </span>
                                        </div>
                                    </li>
                                @endforeach
                            @elseif(strlen($searchDocente) < 1)
                                <li class="text-gray-500 cursor-default select-none relative py-2 pl-3 pr-9">
                                    <span class="block truncate font-light italic">Escribe para buscar...</span>
                                </li>
                            @else
                                <li class="text-gray-500 cursor-default select-none relative py-2 pl-3 pr-9">
                                    <span class="block truncate">No se encontraron resultados</span>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
            @endif
        </div>
    </div>
    @endrole

    @php
        $semestres = [
            '1' => 'Primer Semestre',
            '2' => 'Segundo Semestre',
            '3' => 'Tercer Semestre',
            '4' => 'Cuarto Semestre',
            '5' => 'Quinto Semestre',
            '6' => 'Sexto Semestre',
            '7' => 'Séptimo Semestre',
            '8' => 'Octavo Semestre',
            '9' => 'Noveno Semestre',
            '10' => 'Décimo Semestre',
        ];

        // Group materias by semestre manually to ensure order
        $materiasPorSemestre = $materias->groupBy('semestre')->sortKeys();
    @endphp

    <div class="space-y-12">
        @foreach($materiasPorSemestre as $semestre => $grupoMaterias)
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
                {{-- Validar si la clave existe en el array --}}
                <div class="bg-gradient-to-r from-c-pri to-indigo-600 px-6 py-4">
                    <h3 class="text-xl font-bold text-black flex items-center">
                        <span class="text-black px-3 py-1 rounded-lg mr-3 text-sm">
                            {{ $semestre }}°
                        </span>
                        {{ $semestres[$semestre] ?? 'Semestre ' . $semestre }}
                    </h3>
                </div>

                <div class="p-2">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($grupoMaterias as $materia)
                            <div wire:click="handleCardClick({{ $materia->id }})"
                                class="cursor-pointer group relative bg-white rounded-xl border-2 border-gray-100 hover:border-c-pri/50 transition-all duration-300 hover:shadow-lg overflow-hidden flex flex-col h-full">
                                {{-- Top Accent Line based on Group --}}
                                <div
                                    class="h-1 w-full {{ $materia->grupo == 'A' ? 'bg-blue-400' : ($materia->grupo == 'B' ? 'bg-purple-400' : 'bg-gray-400') }}">
                                </div>

                                <div class="p-5 flex-grow">
                                    <div class="flex justify-between items-start mb-3">
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $materia->grupo == 'A' ? 'bg-blue-100 text-blue-800' : ($materia->grupo == 'B' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800') }}">
                                            Grupo {{ $materia->grupo ?? 'Único' }}
                                        </span>
                                        <div class="flex gap-2 items-center">
                                            @if($materia->programas->first()?->archivo_pdf)
                                                <span class="text-xs font-medium text-green-600 bg-green-50 border border-green-200 px-2 py-1 rounded flex items-center gap-1" title="Programa subido">
                                                    <i class="fa-solid fa-circle-check"></i> SUBIDO
                                                </span>
                                            @else
                                                <span class="text-xs font-medium text-red-600 bg-red-50 border border-red-200 px-2 py-1 rounded flex items-center gap-1" title="Programa no subido">
                                                    <i class="fa-solid fa-circle-xmark"></i> NO SUBIDO
                                                </span>
                                            @endif
                                            <span class="text-xs font-mono text-gray-400 bg-gray-50 px-2 py-1 rounded">
                                                {{ $materia->codigo ?? 'S/C' }}
                                            </span>
                                        </div>
                                    </div>

                                    <h4 class="text-lg font-bold text-gray-800 mb-2 group-hover:text-c-pri transition-colors">
                                        {{ $materia->nombre }}
                                    </h4>

                                    <div class="flex items-center text-sm text-gray-500 mb-4">
                                        <i class="fa-solid fa-graduation-cap mr-2"></i>
                                        {{ $semestres[$materia->semestre] ?? $materia->semestre . '° Semestre' }}
                                    </div>

                                    <hr class="border-gray-100 my-3">

                                    @role('administrador')
                                    <div class="mt-auto">
                                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">
                                            Docente Asignado
                                        </p>

                                        @php
                                            // Get the first assignment that matches the logic
                                            $asignacion = $materia->asignaciones->first();
                                        @endphp

                                        @if($asignacion && $asignacion->user)
                                            <div
                                                class="flex items-center p-2 bg-gray-50 rounded-lg group-hover:bg-indigo-50 transition-colors">
                                                <div
                                                    class="flex-shrink-0 h-8 w-8 rounded-full bg-c-pri/10 flex items-center justify-center text-c-pri font-bold text-xs mr-3">
                                                    {{ substr($asignacion->user->name, 0, 1) }}{{ substr($asignacion->user->apellido, 0, 1) }}
                                                </div>
                                                <div class="min-w-0">
                                                    <p class="text-sm font-medium text-gray-900 truncate">
                                                        {{ $asignacion->user->name }} {{ $asignacion->user->apellido }}
                                                    </p>
                                                    <p class="text-xs text-gray-500 truncate">
                                                        Gestión {{ $activeGestion->nombre ?? '' }}
                                                    </p>
                                                </div>
                                            </div>
                                        @else
                                            <div class="flex items-center p-2 bg-red-50 rounded-lg border border-red-100">
                                                <i class="fa-solid fa-user-slash text-red-400 mr-3 ml-1"></i>
                                                <span class="text-sm text-red-600 font-medium">
                                                    Sin asignación
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                    @endrole
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @include('livewire.estudiante.programa.createDetalle')
    @include('livewire.estudiante.programa.seguimientoModal')
</div>