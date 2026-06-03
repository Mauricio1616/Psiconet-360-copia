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
            '11' => 'Electivas',
            '12' => 'Talleres',
        ];

        // Group materias by semestre manually to ensure order
        $materiasPorSemestre = $materias->groupBy('semestre')->sortKeys();
    @endphp

    <div class="space-y-12">
        @foreach($materiasPorSemestre as $semestre => $grupoMaterias)
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
                {{-- Validar si la clave existe en el array --}}
                <div class="bg-c-pri px-6 py-4">
                    <h3 class="text-xl font-bold text-white flex items-center">
                        <span class="text-white px-2 py-1 rounded-lg mr-3 text-sm">
                            {{ $semestre }}°
                        </span>
                        {{ $semestres[$semestre] ?? 'Semestre ' . $semestre }}
                    </h3>
                </div>

                <div class="p-2">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($grupoMaterias as $materia)
                            <div wire:click="handleCardClick({{ $materia->id }})"
                                class="cursor-pointer group relative bg-white rounded-xl border border-gray-200 hover:border-c-pri hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col h-full">
                                
                                {{-- Top Header Banner (Google Classroom Style) --}}
                                @php
                                    $bgColors = [
                                        'A' => 'bg-gradient-to-r from-blue-600 to-blue-400',
                                        'B' => 'bg-gradient-to-r from-purple-600 to-purple-400',
                                        'C' => 'bg-gradient-to-r from-emerald-600 to-emerald-400',
                                        'D' => 'bg-gradient-to-r from-orange-600 to-orange-400',
                                    ];
                                    $headerBg = $bgColors[$materia->grupo] ?? 'bg-gradient-to-r from-slate-700 to-slate-500';
                                @endphp

                                <div class="{{ $headerBg }} p-5 text-white h-32 flex flex-col justify-between relative transition-all group-hover:opacity-95">
                                    <div class="flex justify-between items-start">
                                        <h4 class="text-xl font-bold leading-tight line-clamp-2 w-4/5 drop-shadow-sm">
                                            {{ $materia->nombre }}
                                        </h4>
                                        <span class="text-xs font-bold bg-black/20 px-2 py-1 rounded backdrop-blur-sm ml-2">
                                            {{ $materia->codigo ?? 'S/C' }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-end">
                                        <p class="text-sm font-medium text-white/90">
                                            Grupo {{ $materia->grupo ?? 'Único' }} • {{ $materia->plan ?? 'Sin Plan' }}
                                        </p>
                                    </div>
                                </div>

                                {{-- Avatar Docente Overlapping --}}
                                @php
                                    $asignacion = $materia->asignaciones->first();
                                @endphp
                                <div class="relative px-5 h-10">
                                    @if($asignacion && $asignacion->user)
                                        <div class="absolute -top-10 right-4 h-16 w-16 bg-white rounded-full p-1 shadow-md">
                                            @if($asignacion->user->profile_photo_path)
                                                <img src="{{ Storage::url($asignacion->user->profile_photo_path) }}" alt="{{ $asignacion->user->name }}" class="h-full w-full rounded-full object-cover border border-gray-100">
                                            @else
                                                <div class="h-full w-full rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600 font-bold text-xl border border-indigo-100">
                                                    {{ substr($asignacion->user->name, 0, 1) }}{{ substr($asignacion->user->apellido, 0, 1) }}
                                                </div>
                                            @endif
                                        </div>
                                        <p class="pt-3 text-sm text-gray-700 font-semibold truncate w-3/4">
                                            {{ $asignacion->user->name }} {{ $asignacion->user->apellido }}
                                        </p>
                                    @else
                                        <div class="absolute -top-10 right-4 h-16 w-16 bg-white rounded-full p-1 shadow-md">
                                            <div class="h-full w-full rounded-full bg-red-50 flex items-center justify-center text-red-400 font-bold border border-red-100">
                                                <i class="fa-solid fa-user-slash text-xl"></i>
                                            </div>
                                        </div>
                                        <p class="pt-3 text-sm text-red-500 font-medium italic truncate w-3/4">
                                            Sin docente asignado
                                        </p>
                                    @endif
                                </div>

                                {{-- Body & Footer --}}
                                <div class="px-5 pb-5 flex-grow flex flex-col">
                                    <div class="flex items-center justify-between text-xs text-gray-500 mb-3 mt-1">
                                        <span class="flex items-center">
                                            <i class="fa-solid fa-graduation-cap mr-1.5"></i> {{ $semestres[$materia->semestre] ?? $materia->semestre . '° Sem' }}
                                        </span>
                                        @if($materia->programas->first()?->archivo_pdf)
                                            <span class="text-green-600 bg-green-50 px-2 py-0.5 rounded border border-green-100 flex items-center" title="Programa analítico disponible">
                                                <i class="fa-solid fa-file-pdf mr-1"></i> PDF
                                            </span>
                                        @endif
                                    </div>

                                    <hr class="border-gray-100 mb-3 mt-auto">

                                    {{-- Lógica Rol Estudiante --}}
                                    @if(auth()->user()->hasRole('estudiante') && !auth()->user()->hasRole('administrador') && !auth()->user()->hasRole('docente'))
                                        @php
                                            $inscripcion = $materia->inscripciones->first();
                                        @endphp
                                        <div class="mt-auto">
                                            @if(!$inscripcion || $inscripcion->estado_solicitud == 'rechazado')
                                                <button wire:click.stop="solicitarInscripcion({{ $materia->id }})"
                                                    class="w-full bg-indigo-600 text-white py-2 rounded-lg font-medium hover:bg-indigo-700 transition text-sm flex justify-center items-center gap-2">
                                                    <i class="fa-solid fa-user-plus"></i> Solicitar Inscripción
                                                </button>
                                            @elseif($inscripcion->estado_solicitud == 'pendiente')
                                                <div class="w-full bg-yellow-50 text-yellow-700 py-2 rounded-lg font-medium text-center border border-yellow-200 cursor-default text-sm flex justify-center items-center gap-2" @click.stop>
                                                    <i class="fa-solid fa-hourglass-half"></i> Pendiente de Aprobación
                                                </div>
                                            @elseif($inscripcion->estado_solicitud == 'aceptado')
                                                <div class="w-full bg-emerald-50 text-emerald-700 py-2 rounded-lg font-medium text-center border border-emerald-200 text-sm flex justify-center items-center gap-2 hover:bg-emerald-100 transition">
                                                    <i class="fa-solid fa-circle-check"></i> Inscrito - Clic para ver
                                                </div>
                                            @endif
                                        </div>
                                    @endif

                                    {{-- Lógica Rol Docente --}}
                                    @if(auth()->user()->hasRole('docente') && !auth()->user()->hasRole('administrador'))
                                        @php
                                            $pendingCount = $materia->inscripciones->where('estado_solicitud', 'pendiente')->count();
                                            $enrolledCount = $materia->inscripciones->where('estado_solicitud', 'aceptado')->count();
                                        @endphp
                                        <div class="mt-auto pt-1 flex gap-2">
                                            <button wire:click.stop="abrirModalSolicitudes({{ $materia->id }})"
                                                class="flex-1 bg-gray-50 text-gray-700 hover:bg-gray-100 border border-gray-200 py-2 rounded-lg font-medium transition flex justify-center items-center gap-2 text-sm relative">
                                                <i class="fa-solid fa-users"></i> Estudiantes ({{ $enrolledCount }})
                                                @if($pendingCount > 0)
                                                    <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full shadow-sm animate-pulse">
                                                        {{ $pendingCount }}
                                                    </span>
                                                @endif
                                            </button>
                                        </div>
                                    @endif

                                    {{-- Lógica Rol Administrador --}}
                                    @role('administrador')
                                    <div class="mt-auto flex justify-between items-center text-xs text-gray-400">
                                        <span>Gestión {{ $activeGestion->nombre ?? '' }}</span>
                                        <span>Gestor de Programa</span>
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
    @include('livewire.estudiante.programa.solicitudesModal')
</div>