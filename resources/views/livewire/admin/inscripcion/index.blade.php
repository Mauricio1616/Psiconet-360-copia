<div>
    <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
        {{-- Header & Search --}}
        <div class="mb-6 flex flex-col md:flex-row justify-between items-center gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <i class="fa-solid fa-user-plus text-c-pri mr-2"></i> Inscripciones
            </h2>
            <div class="w-full md:w-1/3">
                <input wire:model.live.debounce.300ms="search" type="text"
                    class="w-full border-gray-300 focus:border-c-pri focus:ring focus:ring-c-pri focus:ring-opacity-50 rounded-md shadow-sm"
                    placeholder="Buscar materia...">
            </div>
        </div>

        {{-- Materias Grid --}}
        @foreach($materias as $semestre => $grupos)
            <div class="mb-8 border-b-2 border-gray-100 pb-6 last:border-0">
                <h3 class="text-lg font-bold text-gray-700 mb-4 border-b border-gray-200 pb-2">
                    <i class="fa-solid fa-calendar-days mb-2 fa-2x text-c-pri block"></i> {{ $semestre }}
                </h3>

                @foreach($grupos as $grupo => $grupoMaterias)
                    <div class="mb-6 ml-4">
                        <h4 class="font-semibold text-gray-600 mb-2 border-l-4 border-c-pri pl-3">
                            <i class="fa-solid fa-layer-group text-c-pri text-sm mr-1"></i> Grupo: {{ $grupo ?: 'Sin Grupo' }}
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($grupoMaterias as $materia)
                                <div
                                    class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-md transition-shadow border-l-4 border-c-pri">
                                    <div class="p-6">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <h4 class="text-lg font-bold text-gray-800">{{ $materia->nombre }}</h4>
                                                <div class="text-sm text-gray-500 mt-1">
                                                    <span class="bg-gray-100 text-gray-600 py-1 px-2 rounded text-xs font-semibold">
                                                        {{ $materia->codigo ?? 'S/S' }}
                                                    </span>
                                                    @if($materia->plan)
                                                        <span class="bg-indigo-50 text-indigo-600 border border-indigo-100 py-1 px-2 rounded text-xs font-semibold ml-1">
                                                            {{ $materia->plan }}
                                                        </span>
                                                    @endif
                                                </div>
                                                <div class="mt-2 space-y-1">
                                                    @forelse($materia->asignaciones as $asignacion)
                                                        @if($asignacion->user)
                                                            <div class="text-xs text-gray-600 flex items-center gap-1">
                                                                <i class="fa-solid fa-chalkboard-user text-c-pri"></i>
                                                                <span class="truncate">{{ $asignacion->user->name }}
                                                                    {{ $asignacion->user->apellido }}</span>
                                                            </div>
                                                        @endif
                                                    @empty
                                                        <div class="text-xs text-gray-400 italic">Sin docente</div>
                                                    @endforelse
                                                </div>
                                            </div>
                                            <button wire:click="openInscripcionModal({{ $materia->id }})"
                                                class="bg-c-pri/10 p-2 rounded-full hover:bg-c-pri/20 transition-colors">
                                                <i class="fa-solid fa-user-plus text-c-pri"></i>
                                            </button>
                                        </div>
                                        <div class="mt-4 text-sm text-gray-500 flex justify-between items-center">
                                            <span>Inscritos: <span
                                                    class="font-bold text-gray-700">{{ $materia->inscripciones->count() }}</span></span>
                                            <button wire:click="openInscripcionModal({{ $materia->id }})"
                                                class="text-c-pri text-xs font-bold uppercase tracking-wider hover:underline">
                                                Gestionar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach


        {{-- Enrollment Modal --}}
        <div x-data="{ open: @entangle('openModal').live }" x-show="open" style="display: none;"
            x-on:keydown.escape.window="open = false" class="fixed inset-0 z-50 overflow-y-auto"
            aria-labelledby="modal-title" role="dialog" aria-modal="true">

            <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>

            <div class="fixed inset-0 z-50 overflow-hidden flex items-center justify-center p-4 sm:p-6">
                <div x-show="open" x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    class="bg-white rounded-xl shadow-xl transform transition-all w-full max-w-7xl h-[90vh] flex flex-col">

                    {{-- Header --}}
                    <div
                        class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50 rounded-t-xl">
                        <div>
                            <h3 class="text-lg font-bold text-gray-800">
                                Inscribir Estudiantes
                            </h3>
                            @if($selectedMateria)
                                <p class="text-sm text-gray-500">
                                    Materia: <span class="font-bold text-c-pri">{{ $selectedMateria->nombre }}</span>
                                    <span class="text-xs ml-2 bg-gray-200 px-2 py-0.5 rounded text-gray-700">Grupo:
                                        {{ $selectedMateria->grupo }}</span>
                                </p>
                            @endif
                        </div>
                        <button @click="open = false"
                            class="text-gray-400 hover:text-gray-500 p-2 rounded-full hover:bg-gray-200 transition-colors">
                            <i class="fa-solid fa-times text-lg"></i>
                        </button>
                    </div>

                    <div class="flex-grow overflow-hidden flex flex-col md:flex-row">
                        {{-- Left Column: Enrolled Students --}}
                        <div class="w-full md:w-1/2 border-r border-gray-200 flex flex-col bg-gray-50/50">
                            <div class="p-4 border-b border-gray-200 bg-white">
                                <h4 class="font-bold text-gray-700 flex items-center">
                                    <i class="fa-solid fa-users text-c-pri mr-2"></i> Estudiantes Inscritos
                                    @if($selectedMateria)
                                        <span
                                            class="ml-2 bg-c-pri text-white text-xs px-2 py-0.5 rounded-full">{{ $selectedMateria->inscripciones->count() }}</span>
                                    @endif
                                </h4>
                            </div>
                            <div class="flex-grow overflow-y-auto p-4 custom-scrollbar">
                                @if($this->enrolledStudents->count() > 0)
                                    <div class="space-y-2">
                                        @foreach($this->enrolledStudents as $student)
                                            <div
                                                class="flex items-center justify-between p-2 bg-white border border-gray-200 rounded shadow-sm">
                                                <div class="flex items-center gap-2">
                                                    <div
                                                        class="bg-gray-100 h-8 w-8 rounded-full flex items-center justify-center text-xs text-gray-500 font-bold">
                                                        {{ substr($student->name, 0, 1) }}{{ substr($student->apellido, 0, 1) }}
                                                    </div>
                                                    <div>
                                                        <div class="text-sm font-bold text-gray-800 leading-tight">
                                                            {{ $student->name }} {{ $student->apellido }}</div>
                                                        <div class="text-[10px] text-gray-500">
                                                            {{ $student->registroUniversitario ?? 'S/R' }}</div>
                                                    </div>
                                                </div>
                                                <button wire:click="toggleInscripcion({{ $student->id }})"
                                                    wire:loading.attr="disabled"
                                                    class="text-red-400 hover:text-red-600 p-1 rounded hover:bg-red-50 transition-colors"
                                                    title="Retirar inscripción">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center py-8 text-gray-400 text-sm">
                                        No hay estudiantes inscritos en esta materia.
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Right Column: Search & Add --}}
                        <div class="w-full md:w-1/2 flex flex-col bg-white">
                            <div class="p-4 border-b border-gray-200">
                                <h4 class="font-bold text-gray-700 mb-2 flex items-center">
                                    <i class="fa-solid fa-user-plus text-c-pri mr-2"></i> Inscribir Nuevo
                                </h4>
                                <div class="relative">
                                    <input wire:model.live.debounce.300ms="searchStudent" type="text"
                                        class="w-full border-gray-300 focus:border-c-pri focus:ring focus:ring-c-pri focus:ring-opacity-50 rounded-md shadow-sm pl-9 text-sm"
                                        placeholder="Buscar por nombre, CI o registro...">
                                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                        <i class="fa-solid fa-search text-gray-400"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="flex-grow overflow-y-auto p-4 custom-scrollbar">
                                <div class="space-y-2">
                                    @if(strlen($searchStudent) > 1)
                                        @forelse($students as $student)
                                            <div
                                                class="flex items-center justify-between p-2 bg-white border border-gray-200 rounded hover:border-c-pri transition-colors">
                                                <div class="flex items-center gap-2">
                                                    <div
                                                        class="bg-gray-100 h-8 w-8 rounded-full flex items-center justify-center text-xs text-gray-500 font-bold">
                                                        {{ substr($student->name, 0, 1) }}{{ substr($student->apellido, 0, 1) }}
                                                    </div>
                                                    <div>
                                                        <div class="text-sm font-bold text-gray-800 leading-tight">
                                                            {{ $student->name }} {{ $student->apellido }}</div>
                                                        <div class="text-[10px] text-gray-500">
                                                            {{ $student->registroUniversitario ?? 'S/R' }} | CI:
                                                            {{ $student->numeroCi }}</div>
                                                    </div>
                                                </div>
                                                <button wire:click="toggleInscripcion({{ $student->id }})"
                                                    class="{{ $this->isEnrolled($student->id) ? 'bg-green-500 hover:bg-green-600' : 'bg-c-pri hover:bg-c-pri/90' }} text-white text-xs px-3 py-1 rounded transition-colors flex items-center gap-1">
                                                    @if($this->isEnrolled($student->id))
                                                        <i class="fa-solid fa-check"></i> Inscrito
                                                    @else
                                                        <i class="fa-solid fa-plus"></i> Inscribir
                                                    @endif
                                                </button>
                                            </div>
                                        @empty
                                            <div class="text-center py-4 text-gray-500 text-sm">
                                                No se encontraron estudiantes.
                                            </div>
                                        @endforelse
                                    @else
                                        <div class="text-center py-8 text-gray-400 text-sm">
                                            The <i class="fa-solid fa-magnifying-glass mx-1"></i> para buscar estudiantes.
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Footer --}}
                    <div class="bg-gray-50 px-6 py-4 rounded-b-xl border-t border-gray-100 text-right">
                        <button @click="open = false"
                            class="inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-c-pri sm:text-sm">
                            Cerrar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>