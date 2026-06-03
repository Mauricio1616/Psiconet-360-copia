<div x-data="{ open: @entangle('openSolicitudesModal').live }" x-show="open" style="display: none;"
     x-on:keydown.escape.window="open = false"
     class="fixed inset-0 z-50 flex items-center justify-center">

    <!-- BACKDROP -->
    <div x-show="open" x-transition
         class="fixed inset-0 bg-black/50 backdrop-blur-sm"></div>

    <!-- MODAL -->
    <div x-show="open"
         x-transition
         class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl p-6 relative z-50 max-h-[90vh] flex flex-col">

        <!-- HEADER -->
        <div class="flex justify-between items-center mb-4 border-b border-gray-100 pb-4">
            <div>
                <h3 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                    <i class="fa-solid fa-users text-indigo-500"></i> Personas de la Clase
                </h3>
                <p class="text-sm text-gray-500 mt-1">
                    Gestiona los estudiantes inscritos y solicitudes pendientes.
                </p>
            </div>

            <button @click="open = false"
                class="text-gray-400 hover:text-gray-600 text-xl w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 transition">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- CONTENIDO -->
        <div class="overflow-y-auto flex-1 custom-scrollbar pr-2 space-y-6">
            @php
                $todas = $this->inscripcionesMateria ?? collect();
                $pendientes = $todas->where('estado_solicitud', 'pendiente');
                $inscritos = $todas->where('estado_solicitud', 'aceptado');
            @endphp
            
            {{-- PENDIENTES --}}
            @if($pendientes->count() > 0)
                <div>
                    <h4 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-3 flex items-center gap-2">
                        <i class="fa-solid fa-hourglass-half text-yellow-500"></i> Solicitudes Pendientes ({{ $pendientes->count() }})
                    </h4>
                    <div class="space-y-3">
                        @foreach($pendientes as $solicitud)
                            <div class="flex items-center justify-between p-4 border border-yellow-200 bg-yellow-50/50 rounded-xl hover:shadow-sm transition-all">
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 rounded-full bg-yellow-100 flex items-center justify-center text-yellow-700 font-bold text-sm">
                                        {{ substr($solicitud->user->name, 0, 1) }}{{ substr($solicitud->user->apellido, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-800 text-sm md:text-base">{{ $solicitud->user->name }} {{ $solicitud->user->apellido }}</p>
                                        <p class="text-xs text-gray-500">
                                            <i class="fa-regular fa-id-card mr-1"></i> {{ $solicitud->user->registroUniversitario ?? 'S/R' }} | CI: {{ $solicitud->user->numeroCi }}
                                        </p>
                                    </div>
                                </div>
                                
                                <div class="flex gap-2">
                                    <button wire:click="aceptarSolicitud({{ $solicitud->id }})" title="Aceptar"
                                        class="h-9 w-9 md:w-auto md:px-3 flex items-center justify-center gap-1 bg-green-500 hover:bg-green-600 text-white rounded-lg transition shadow-sm">
                                        <i class="fa-solid fa-check"></i>
                                        <span class="hidden md:inline text-sm font-semibold">Aceptar</span>
                                    </button>
                                    <button wire:click="rechazarSolicitud({{ $solicitud->id }})" title="Rechazar"
                                        class="h-9 w-9 md:w-auto md:px-3 flex items-center justify-center gap-1 bg-gray-100 hover:bg-red-100 hover:text-red-600 text-gray-600 rounded-lg transition">
                                        <i class="fa-solid fa-xmark"></i>
                                        <span class="hidden md:inline text-sm font-semibold">Rechazar</span>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- INSCRITOS --}}
            <div>
                <h4 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-3 flex items-center gap-2">
                    <i class="fa-solid fa-user-check text-emerald-500"></i> Alumnos Inscritos ({{ $inscritos->count() }})
                </h4>
                
                @if($inscritos->count() > 0)
                    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm">
                        @foreach($inscritos as $inscrito)
                            <div class="flex items-center justify-between p-3 border-b border-gray-100 hover:bg-gray-50 transition-colors last:border-0">
                                <div class="flex items-center gap-3">
                                    <div class="h-9 w-9 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600 font-bold text-xs border border-indigo-100">
                                        {{ substr($inscrito->user->name, 0, 1) }}{{ substr($inscrito->user->apellido, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-800 text-sm">{{ $inscrito->user->name }} {{ $inscrito->user->apellido }}</p>
                                        <p class="text-xs text-gray-500">
                                            <i class="fa-regular fa-id-card mr-1"></i> {{ $inscrito->user->registroUniversitario ?? 'S/R' }}
                                        </p>
                                    </div>
                                </div>
                                <button wire:click="rechazarSolicitud({{ $inscrito->id }})" title="Dar de baja" onclick="return confirm('¿Estás seguro de que deseas dar de baja a este estudiante?')" 
                                    class="text-gray-400 hover:text-red-500 hover:bg-red-50 p-2 rounded-lg transition">
                                    <i class="fa-solid fa-user-minus"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 bg-gray-50 rounded-xl border border-dashed border-gray-200">
                        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-gray-100 mb-3">
                            <i class="fa-solid fa-user-graduate text-xl text-gray-400"></i>
                        </div>
                        <p class="text-gray-500 text-sm font-medium">Aún no hay estudiantes inscritos en esta clase.</p>
                    </div>
                @endif
            </div>

        </div>

        <!-- FOOTER -->
        <div class="flex justify-end mt-6 pt-4 border-t border-gray-100">
            <button @click="open = false"
                class="px-5 py-2 rounded-lg bg-gray-100 text-gray-700 font-semibold hover:bg-gray-200 transition">
                Cerrar
            </button>
        </div>

    </div>
</div>
