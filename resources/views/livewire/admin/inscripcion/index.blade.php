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
        @foreach($materias as $semestre => $grupoMaterias)
            <div class="mb-8">
                <h3 class="text-lg font-bold text-gray-700 mb-4 border-b border-gray-200 pb-2">
                    <i class="fa-solid fa-calendar-days text-gray-400 mr-2"></i> {{ $semestre }}
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($grupoMaterias as $materia)
                        <div wire:click="openInscripcionModal({{ $materia->id }})"
                            class="bg-white overflow-hidden shadow-sm sm:rounded-lg cursor-pointer hover:shadow-md transition-shadow border-l-4 border-c-pri">
                            <div class="p-6">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h4 class="text-lg font-bold text-gray-800">{{ $materia->nombre }}</h4>
                                        <div class="text-sm text-gray-500 mt-1">
                                            <span class="bg-gray-100 text-gray-600 py-1 px-2 rounded text-xs font-semibold">
                                                {{ $materia->sigla ?? 'S/S' }}
                                            </span>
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
                                    <div class="bg-c-pri/10 p-2 rounded-full">
                                        <i class="fa-solid fa-user-plus text-c-pri"></i>
                                    </div>
                                </div>
                                <div class="mt-4 text-sm text-gray-500 flex justify-between items-center">
                                    <span>Inscritos: <span
                                            class="font-bold text-gray-700">{{ $materia->inscripciones->count() }}</span></span>
                                    <span class="text-c-pri text-xs font-bold uppercase tracking-wider">Gestionar</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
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
                    class="bg-white rounded-xl shadow-xl transform transition-all w-full max-w-4xl h-[85vh] flex flex-col">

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
                                </p>
                            @endif
                        </div>
                        <button @click="open = false"
                            class="text-gray-400 hover:text-gray-500 p-2 rounded-full hover:bg-gray-200 transition-colors">
                            <i class="fa-solid fa-times text-lg"></i>
                        </button>
                    </div>

                    {{-- Search --}}
                    <div class="p-4 border-b border-gray-100 bg-white">
                        <input wire:model.live.debounce.300ms="searchStudent" type="text"
                            class="w-full border-gray-300 focus:border-c-pri focus:ring focus:ring-c-pri focus:ring-opacity-50 rounded-md shadow-sm"
                            placeholder="Buscar estudiante por nombre o CI...">
                    </div>

                    {{-- Student List --}}
                    <div class="flex-grow overflow-y-auto p-4 custom-scrollbar">
                        <div class="grid grid-cols-1 gap-4">
                            @if($selectedMateria && !empty($students))
                                @foreach($students as $student)
                                    <div
                                        class="flex items-center justify-between p-3 bg-white border border-gray-200 rounded-lg hover:border-c-pri transition-colors">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="bg-gray-100 h-10 w-10 rounded-full flex items-center justify-center text-gray-500 font-bold">
                                                {{ substr($student->name, 0, 1) }}{{ substr($student->apellido, 0, 1) }}
                                            </div>
                                            <div>
                                                <div class="font-bold text-gray-800">{{ $student->name }}
                                                    {{ $student->apellido }}
                                                </div>
                                                <div class="text-xs text-gray-500">CI: {{ $student->numeroCi }}</div>
                                            </div>
                                        </div>
                                        <div>
                                            <label class="relative inline-flex items-center cursor-pointer">
                                                <input type="checkbox" class="sr-only peer"
                                                    wire:click="toggleInscripcion({{ $student->id }})"
                                                    @if($this->isEnrolled($student->id)) checked @endif>
                                                <div
                                                    class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-c-pri/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-c-pri">
                                                </div>
                                                <span class="ml-3 text-sm font-medium text-gray-900">
                                                    @if($this->isEnrolled($student->id))
                                                        <span class="text-c-pri font-bold">Inscrito</span>
                                                    @else
                                                        <span class="text-gray-400">No inscrito</span>
                                                    @endif
                                                </span>
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            @elseif($searchStudent)
                                <div class="text-center py-8 text-gray-500">
                                    No se encontraron estudiantes con "{{ $searchStudent }}"
                                </div>
                            @else
                                <div class="text-center py-8 text-gray-500 italic">
                                    Utiliza el buscador para encontrar estudiantes...
                                </div>
                            @endif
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