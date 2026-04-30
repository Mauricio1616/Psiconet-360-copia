<div x-data="{ open: @entangle('openSeguimientoModal').live }" x-show="open" style="display: none;"
     x-on:keydown.escape.window="open = false"
     class="fixed inset-0 z-50 flex items-center justify-center p-4">

    <!-- BACKDROP -->
    <div x-show="open" x-transition
         class="fixed inset-0 bg-black/50 backdrop-blur-sm"></div>

    <!-- MODAL -->
    <div x-show="open"
         x-transition
         class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl flex flex-col relative z-50 max-h-[90vh]">

        <!-- HEADER -->
        <div class="px-6 py-4 border-b flex justify-between items-center bg-gray-50 rounded-t-2xl">
            <div>
                <h3 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                    <i class="fa-solid fa-graduation-cap text-c-pri"></i> {{ $seguimientoMateriaNombre }}
                </h3>
                <p class="text-sm text-gray-500 mt-1">
                    Seguimiento y Programa Analítico
                </p>
            </div>

            <button @click="open = false"
                class="text-gray-400 hover:text-gray-600 p-2 rounded-lg hover:bg-gray-200 transition">
                <i class="fa-solid fa-times text-xl"></i>
            </button>
        </div>

        <!-- CONTENIDO -->
        <div class="p-6 overflow-y-auto custom-scrollbar flex-grow space-y-6">

            <!-- SECCIÓN PDF -->
            <div class="bg-indigo-50 rounded-xl p-5 border border-indigo-100">
                <h4 class="font-bold text-indigo-900 mb-2 flex items-center gap-2">
                    <i class="fa-solid fa-file-pdf"></i> Programa Analítico
                </h4>
                @if($seguimientoPdf)
                    <p class="text-sm text-indigo-700 mb-4">
                        El docente ha subido el programa analítico de la materia. Puedes visualizarlo o descargarlo a continuación.
                    </p>
                    <a href="{{ Storage::url($seguimientoPdf) }}" target="_blank"
                       class="inline-flex items-center gap-2 px-4 py-2 bg-white text-c-pri font-semibold rounded-lg shadow-sm hover:shadow transition border border-gray-200">
                        <i class="fa-solid fa-eye"></i> Ver Documento PDF
                    </a>
                @else
                    <div class="flex items-center gap-3 text-red-600 bg-red-100 p-3 rounded-lg">
                        <i class="fa-solid fa-circle-exclamation text-lg"></i>
                        <span class="text-sm font-medium">El docente aún no ha subido el programa analítico.</span>
                    </div>
                @endif
            </div>

            <!-- FORMULARIO FAKE DE SEGUIMIENTO -->
            <div>
                <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2 border-b pb-2">
                    <i class="fa-solid fa-chart-line text-c-pri"></i> Seguimiento de Avance (Simulación)
                </h4>
                
                <div class="space-y-5">
                    <!-- Avance -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            ¿Qué porcentaje de avance estimas en la materia?
                        </label>
                        <div class="flex items-center gap-4">
                            <input type="range" wire:model="seguimientoAvance" min="0" max="100" class="w-full accent-c-pri">
                            <span class="font-bold text-c-pri w-12 text-right">{{ $seguimientoAvance }}%</span>
                        </div>
                    </div>

                    <!-- Calificación al Docente -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Calificación del desempeño docente (1 al 10)
                        </label>
                        <select wire:model="seguimientoCalificacion" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-c-pri focus:border-c-pri">
                            @for($i = 1; $i <= 10; $i++)
                                <option value="{{ $i }}">{{ $i }} {{ $i >= 8 ? '⭐' : '' }}</option>
                            @endfor
                        </select>
                    </div>

                    <!-- Comentario -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Comentarios o sugerencias sobre el avance
                        </label>
                        <textarea wire:model="seguimientoComentario" rows="3" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-c-pri focus:border-c-pri" placeholder="Escribe tus observaciones aquí..."></textarea>
                    </div>
                </div>
            </div>

        </div>

        <!-- FOOTER -->
        <div class="px-6 py-4 border-t bg-gray-50 flex justify-end gap-3 rounded-b-2xl">
            <button @click="open = false"
                class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 bg-white hover:bg-gray-50 font-medium transition">
                Cerrar
            </button>

            <button wire:click="saveSeguimiento" wire:loading.attr="disabled"
                class="px-5 py-2 rounded-lg bg-c-pri text-white font-semibold shadow hover:bg-c-pri/90 transition flex items-center gap-2">
                <i class="fa-solid fa-paper-plane"></i> Enviar Evaluación
            </button>
        </div>

    </div>
</div>
