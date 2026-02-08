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
                    <h3 class="text-xl font-bold text-white flex items-center">
                        <span class="bg-white/20 px-3 py-1 rounded-lg mr-3 text-sm">
                            {{ $semestre }}°
                        </span>
                        {{ $semestres[$semestre] ?? 'Semestre ' . $semestre }}
                    </h3>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($grupoMaterias as $materia)
                            <div
                                class="group relative bg-white rounded-xl border-2 border-gray-100 hover:border-c-pri/50 transition-all duration-300 hover:shadow-lg overflow-hidden flex flex-col h-full">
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
                                        <span class="text-xs font-mono text-gray-400 bg-gray-50 px-2 py-1 rounded">
                                            {{ $materia->codigo ?? 'S/C' }}
                                        </span>
                                    </div>

                                    <h4 class="text-lg font-bold text-gray-800 mb-2 group-hover:text-c-pri transition-colors">
                                        {{ $materia->nombre }}
                                    </h4>

                                    <div class="flex items-center text-sm text-gray-500 mb-4">
                                        <i class="fa-regular fa-clock mr-2"></i>
                                        {{ $materia->horas ?? 0 }} horas académicas
                                    </div>

                                    <hr class="border-gray-100 my-3">

                                    <div class="mt-auto">
                                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">
                                            Docente Asignado
                                        </p>

                                        @php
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
                                                        Gestión {{ $activeGestion->nombre }}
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
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>