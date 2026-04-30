<div x-data="{ open: @entangle('openModal').live }" x-show="open" style="display: none;"
    x-on:keydown.escape.window="open = false" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title"
    role="dialog" aria-modal="true">

    {{-- Backdrop --}}
    <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>

    {{-- Modal Panel --}}
    <div class="fixed inset-0 z-50 overflow-hidden flex items-center justify-center">
        <div x-show="open" x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="bg-white text-left shadow-xl transform transition-all w-full h-full flex flex-col">

            {{-- Header --}}
            <div class="bg-white px-6 py-4 border-b border-gray-100">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-lg md:text-xl font-bold text-gray-800 flex items-center gap-2">
                            <i class="fa-solid fa-book-open text-c-pri"></i>
                            {{ $materiaNombre }}
                        </h3>
                        <p class="text-sm text-gray-500 ml-6 md:ml-7 mt-1">
                            Programa Analítico
                        </p>
                    </div>
                    <button @click="open = false"
                        class="text-gray-400 hover:text-gray-500 transition-colors p-1 rounded-full hover:bg-gray-100">
                        <i class="fa-solid fa-times text-lg"></i>
                    </button>
                </div>
            </div>

            {{-- Content --}}
            <div class="bg-white px-4 pt-2 pb-4 sm:p-6 text-left flex-grow overflow-hidden flex flex-col">
                <!-- Tabs Header -->
                <div class="border-b border-gray-200 mb-6 overflow-x-auto flex-shrink-0">
                    <nav class="-mb-px flex space-x-6 min-w-max" aria-label="Tabs">
                        <!-- <button wire:click="$set('activeTab', 'identificacion')"
                            class="{{ $activeTab === 'identificacion' ? 'border-c-pri text-c-pri font-bold' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-3 px-1 border-b-2 text-sm transition-colors">
                            I. IDENTIFICACIÓN
                        </button>
                        <button wire:click="$set('activeTab', 'competencias')"
                            class="{{ $activeTab === 'competencias' ? 'border-c-pri text-c-pri font-bold' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-3 px-1 border-b-2 text-sm transition-colors">
                            II-III. COMPETENCIAS
                        </button>
                        <button wire:click="$set('activeTab', 'unidades')"
                            class="{{ $activeTab === 'unidades' ? 'border-c-pri text-c-pri font-bold' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-3 px-1 border-b-2 text-sm transition-colors">
                            IV. UNIDADES
                        </button>
                        <button wire:click="$set('activeTab', 'evaluacion')"
                            class="{{ $activeTab === 'evaluacion' ? 'border-c-pri text-c-pri font-bold' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-3 px-1 border-b-2 text-sm transition-colors">
                            V-VII. EVAL/BIBLIO
                        </button> -->

                        <!-- subir documento AQUI -->
                        <div class="flex flex-col space-y-2 mt-4 ml-auto">
                            <label class="block font-medium text-sm text-gray-700 uppercase tracking-wider font-bold">Programa Analítico (PDF)</label>
                            
                            @if($archivo_pdf_actual)
                                <div class="flex items-center space-x-2 text-sm mb-2">
                                    <i class="fa-solid fa-file-pdf text-red-500"></i>
                                    <a href="{{ Storage::url($archivo_pdf_actual) }}" target="_blank" class="text-blue-600 hover:underline">
                                        Ver documento actual
                                    </a>
                                </div>
                            @endif

                            <input type="file" wire:model="archivo_pdf" accept="application/pdf"
                                class="block w-full text-sm text-gray-500
                                file:mr-4 file:py-2 file:px-4
                                file:rounded-full file:border-0
                                file:text-sm file:font-semibold
                                file:bg-c-pri file:text-white
                                hover:file:bg-c-pri/90
                                focus:outline-none focus:ring-2 focus:ring-c-pri focus:border-transparent transition" />
                            @error('archivo_pdf') <span class="text-xs text-red-500 font-medium">{{ $message }}</span> @enderror
                            
                            <div wire:loading wire:target="archivo_pdf" class="text-xs text-blue-500 font-medium mt-1">Cargando documento...</div>
                        </div>
                    </nav>
                </div>

                <!-- Tabs Content -->
                <div class="mt-4 flex-grow overflow-y-auto custom-scrollbar px-1">
                    <div x-show="$wire.activeTab === 'identificacion'">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                            <div>
                                <label
                                    class="block font-medium text-sm text-gray-700 mb-1 uppercase font-bold tracking-wider">Facultad</label>
                                <input wire:model="facultad" type="text"
                                    class="border-gray-300 focus:border-c-pri focus:ring focus:ring-c-pri focus:ring-opacity-50 rounded-md shadow-sm w-full bg-gray-50"
                                    placeholder="Humanidades" disabled rounded />
                                @error('facultad') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label
                                    class="block font-medium text-sm text-gray-700 mb-1 uppercase font-bold tracking-wider">Carrera</label>
                                <input wire:model="carrera" type="text"
                                    class="border-gray-300 focus:border-c-pri focus:ring focus:ring-c-pri focus:ring-opacity-50 rounded-md shadow-sm w-full bg-gray-50"
                                    placeholder="Psicología" disabled rounded />
                            </div>
                            <div>
                                <label
                                    class="block font-medium text-sm text-gray-700 mb-1 uppercase font-bold tracking-wider">Semestre
                                    (Año Plan)</label>
                                <input wire:model="semestre" type="text"
                                    class="border-gray-300 focus:border-c-pri focus:ring focus:ring-c-pri focus:ring-opacity-50 rounded-md shadow-sm w-full"
                                    placeholder="2024" disabled rounded />
                            </div>
                            <div>
                                <label
                                    class="block font-medium text-sm text-gray-700 mb-1 uppercase font-bold tracking-wider">Prerrequisitos</label>
                                <input wire:model="prerrequisitos" type="text"
                                    class="border-gray-300 focus:border-c-pri focus:ring focus:ring-c-pri focus:ring-opacity-50 rounded-md shadow-sm w-full"
                                    placeholder="Ninguno" disabled rounded />
                            </div>
                        </div>
                    </div>

                    {{-- II-III. COMPETENCIAS --}}
                    <div x-show="$wire.activeTab === 'competencias'">
                        <div class="space-y-6">
                            <div>
                                <label class="block font-medium text-sm text-gray-700 mb-2 font-bold">II.
                                    JUSTIFICACIÓN</label>
                                <x-rich-text wire:model="justificacion" rows="3" />
                            </div>
                            <div>
                                <label class="block font-medium text-sm text-gray-700 mb-2 font-bold">III. COMPETENCIAS
                                    (De la Asignatura)</label>
                                <x-rich-text wire:model="competenciaGeneral" rows="3" />
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block font-medium text-sm text-gray-700 mb-1 uppercase">Saber
                                        (Conceptual)</label>
                                    <x-rich-text wire:model="saber" rows="3" />
                                </div>
                                <div>
                                    <label class="block font-medium text-sm text-gray-700 mb-1 uppercase">Hacer
                                        (Procedimental)</label>
                                    <x-rich-text wire:model="hacer" rows="3" />
                                </div>
                                <div>
                                    <label class="block font-medium text-sm text-gray-700 mb-1 uppercase">Ser
                                        (Actitudinal)</label>
                                    <x-rich-text wire:model="ser" rows="3" />
                                </div>
                                <div>
                                    <label class="block font-medium text-sm text-gray-700 mb-1 uppercase">Compartir
                                        (Convivencia)</label>
                                    <x-rich-text wire:model="compartir" rows="3" />
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- IV. UNIDADES --}}
                    <div x-show="$wire.activeTab === 'unidades'">
                        <div class="flex justify-between items-center mb-4">
                            <h4 class="font-bold text-gray-700">Contenido Temático</h4>
                            <button wire:click="addUnidad"
                                class="text-sm bg-indigo-50 text-indigo-600 px-3 py-1 rounded hover:bg-indigo-100 transition">
                                <i class="fa-solid fa-plus mr-1"></i> Unidad
                            </button>
                        </div>

                        <div class="space-y-4">
                            @forelse($unidades as $index => $unidad)
                                <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                                    <div class="flex gap-4 mb-3">
                                        <div class="flex-grow">
                                            <input type="text" wire:model="unidades.{{ $index }}.nombre"
                                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-c-pri focus:ring focus:ring-c-pri focus:ring-opacity-50 font-bold text-gray-800"
                                                placeholder="Nombre de la Unidad">
                                        </div>
                                        <div class="w-32">
                                            <div class="relative">
                                                <input type="number" wire:model="unidades.{{ $index }}.horas"
                                                    class="w-full border-gray-300 rounded-md shadow-sm focus:border-c-pri focus:ring focus:ring-c-pri focus:ring-opacity-50 pl-2 pr-8"
                                                    placeholder="Horas">
                                                <span class="absolute right-2 top-2 text-gray-400 text-xs">Hrs</span>
                                            </div>
                                        </div>
                                        <div>
                                            <button wire:click="removeUnidad({{ $index }})"
                                                class="text-red-400 hover:text-red-600 p-2">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div>
                                        <x-rich-text wire:model="unidades.{{ $index }}.contenido" rows="2" />
                                    </div>
                                </div>
                            @empty
                                <p class="text-center text-gray-400 py-8 italic">No hay unidades registradas.</p>
                            @endforelse
                        </div>
                    </div>

                    {{-- V-VII. EVAL/BIBLIO --}}
                    <div x-show="$wire.activeTab === 'evaluacion'">
                        <div class="space-y-6">
                            <div>
                                <label class="block font-medium text-sm text-gray-700 mb-2 font-bold">V. ESTRATEGIAS DE
                                    ENSEÑANZA Y APRENDIZAJE / VI. EVALUACIÓN</label>
                                <x-rich-text wire:model="evaluacion" rows="5" />
                            </div>
                            <div>
                                <label class="block font-medium text-sm text-gray-700 mb-2 font-bold">VII.
                                    BIBLIOGRAFÍA</label>
                                <x-rich-text wire:model="bibliografia" rows="5" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-gray-100">
                <button wire:click="savePrograma" wire:loading.attr="disabled"
                    class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-c-pri text-base font-medium text-white hover:bg-c-pri/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-c-pri sm:ml-3 sm:w-auto sm:text-sm">
                    <i class="fa-solid fa-save mr-2 mt-1"></i> Guardar Cambios
                </button>
                <button @click="open = false" wire:loading.attr="disabled"
                    class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                    Cerrar
                </button>
            </div>
        </div>
    </div>
</div>