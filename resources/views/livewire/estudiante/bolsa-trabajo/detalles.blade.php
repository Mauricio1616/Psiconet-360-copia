<div class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6" style="background-color: rgba(0,0,0,0.5);">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-hidden flex flex-col relative" @click.away="$wire.closeModal()">
        
        <!-- Botón cerrar -->
        <button wire:click="closeModal" class="absolute top-4 right-4 bg-white/50 hover:bg-white text-gray-800 rounded-full w-8 h-8 flex items-center justify-center shadow transition z-10">
            <i class="fas fa-times"></i>
        </button>

        <!-- Header -->
        <div class="h-48 sm:h-56 bg-indigo-900 relative flex-shrink-0">
            @if($selectedOferta->imagenOferta)
                <img src="{{ asset('storage/' . $selectedOferta->imagenOferta) }}" class="w-full h-full object-cover opacity-80">
            @else
                <div class="w-full h-full flex items-center justify-center bg-gradient-to-r from-indigo-500 to-purple-600 opacity-80">
                    <i class="fas fa-briefcase text-6xl text-white opacity-30"></i>
                </div>
            @endif
            <div class="absolute bottom-0 left-0 w-full p-6 bg-gradient-to-t from-black/80 to-transparent">
                <span class="px-2 py-1 bg-indigo-500 text-white text-xs font-bold rounded-md uppercase tracking-wider mb-2 inline-block shadow">
                    {{ $selectedOferta->empresaTrabajo }}
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-white leading-tight line-clamp-2">
                    {{ $selectedOferta->cargoTrabajo }}
                </h2>
            </div>
        </div>

        <!-- Contenido -->
        <div class="p-6 overflow-y-auto flex-grow bg-gray-50">
            <!-- Grid de Info Rápida -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white p-3 rounded-xl shadow-sm border border-gray-100 flex flex-col justify-center text-center">
                    <i class="fas fa-map-marker-alt text-indigo-500 text-xl mb-1"></i>
                    <p class="text-[10px] text-gray-500 font-bold uppercase">Ubicación</p>
                    <p class="text-xs text-gray-800 font-semibold line-clamp-1" title="{{ $selectedOferta->ubicacionTrabajo }}">{{ $selectedOferta->ubicacionTrabajo }}</p>
                </div>
                <div class="bg-white p-3 rounded-xl shadow-sm border border-gray-100 flex flex-col justify-center text-center">
                    <i class="fas fa-file-contract text-indigo-500 text-xl mb-1"></i>
                    <p class="text-[10px] text-gray-500 font-bold uppercase">Contrato</p>
                    <p class="text-xs text-gray-800 font-semibold line-clamp-1" title="{{ $selectedOferta->tipoContrato }}">{{ $selectedOferta->tipoContrato }}</p>
                </div>
                <div class="bg-white p-3 rounded-xl shadow-sm border border-gray-100 flex flex-col justify-center text-center">
                    <i class="fas fa-clock text-indigo-500 text-xl mb-1"></i>
                    <p class="text-[10px] text-gray-500 font-bold uppercase">Horario</p>
                    <p class="text-xs text-gray-800 font-semibold line-clamp-1" title="{{ $selectedOferta->horarioTrabajo }}">{{ $selectedOferta->horarioTrabajo }}</p>
                </div>
                <div class="bg-white p-3 rounded-xl shadow-sm border border-gray-100 flex flex-col justify-center text-center">
                    <i class="fas fa-calendar-alt text-indigo-500 text-xl mb-1"></i>
                    <p class="text-[10px] text-gray-500 font-bold uppercase">Cierre</p>
                    <p class="text-xs text-gray-800 font-semibold line-clamp-1">
                        {{ $selectedOferta->fechaLimitePostulacion ? $selectedOferta->fechaLimitePostulacion->format('d/m/y') : 'No definido' }}
                    </p>
                </div>
            </div>

            <div class="space-y-6">
                @if($selectedOferta->salarioTrabajo)
                <div class="bg-green-50 border border-green-200 rounded-xl p-4 flex items-center">
                    <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-600 mr-3">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-green-800 uppercase tracking-wider">Salario Ofrecido</p>
                        <p class="text-sm font-semibold text-green-900">{{ $selectedOferta->salarioTrabajo }}</p>
                    </div>
                </div>
                @endif

                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2 border-b pb-1">Descripción del Puesto</h3>
                    <div class="text-gray-700 text-sm leading-relaxed prose max-w-none">{!! $selectedOferta->descripcionTrabajo !!}</div>
                </div>

                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2 border-b pb-1">Funciones</h3>
                    <div class="text-gray-700 text-sm leading-relaxed prose max-w-none">{!! $selectedOferta->funcionesTrabajo !!}</div>
                </div>
                
                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2 border-b pb-1">Requisitos</h3>
                    <div class="text-gray-700 text-sm leading-relaxed prose max-w-none">{!! $selectedOferta->requisitosTrabajo !!}</div>
                </div>
                
                <div class="bg-indigo-50 rounded-xl p-4 border border-indigo-100">
                    <h3 class="text-sm font-bold text-indigo-900 mb-3">Contacto</h3>
                    <div class="space-y-2">
                        <a href="mailto:{{ $selectedOferta->correoElectronicoTrabajo }}" class="flex items-center text-sm text-gray-700 hover:text-indigo-600 transition">
                            <i class="fas fa-envelope text-indigo-400 mr-2 w-5 text-center"></i> {{ $selectedOferta->correoElectronicoTrabajo }}
                        </a>
                        @if($selectedOferta->numeroWhatsappTrabajo)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $selectedOferta->numeroWhatsappTrabajo) }}" target="_blank" class="flex items-center text-sm text-gray-700 hover:text-green-600 transition">
                            <i class="fab fa-whatsapp text-indigo-400 mr-2 w-5 text-center"></i> {{ $selectedOferta->numeroWhatsappTrabajo }}
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer / Acciones -->
        <div class="p-4 border-t border-gray-100 bg-white flex flex-col sm:flex-row justify-between items-center gap-3">
            <div class="flex items-center gap-2 w-full sm:w-auto" x-data="{ copied: false }">
                <button @click="navigator.clipboard.writeText('{{ route('bolsa.show', $selectedOferta->uuid) }}'); copied = true; setTimeout(() => copied = false, 2000)" 
                    class="text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 px-3 py-2 rounded-lg transition text-sm font-semibold flex items-center w-full justify-center">
                    <i class="fas fa-link mr-2"></i>
                    <span x-text="copied ? '¡Copiado!' : 'Copiar Enlace'"></span>
                </button>
            </div>
            
            <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
                <a href="{{ route('bolsa.show', $selectedOferta->uuid) }}" target="_blank" class="text-gray-600 hover:bg-gray-100 px-4 py-2 rounded-lg transition text-sm font-semibold flex-1 text-center">
                    Ver Página Pública
                </a>
                <button wire:click="openPostularModal" class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-bold shadow-md hover:bg-indigo-700 hover:shadow-lg transition flex-1 text-center">
                    Postular Ahora
                </button>
            </div>
        </div>
    </div>
</div>
