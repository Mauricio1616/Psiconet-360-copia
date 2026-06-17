<div class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6" style="background-color: rgba(0,0,0,0.5);">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-hidden flex flex-col relative" @click.away="$wire.closeModal()">
        
        <!-- Botón cerrar (flotante) -->
        <button wire:click="closeModal" class="absolute top-4 right-4 bg-white/50 hover:bg-white text-gray-800 rounded-full w-8 h-8 flex items-center justify-center shadow transition z-10">
            <i class="fas fa-times"></i>
        </button>

        <!-- Header con Imagen -->
        <div class="h-48 sm:h-56 bg-indigo-900 relative flex-shrink-0">
            @if($selectedPasantia->imagenPasantia)
                <img src="{{ asset('storage/' . $selectedPasantia->imagenPasantia) }}" class="w-full h-full object-cover opacity-80">
            @else
                <div class="w-full h-full flex items-center justify-center bg-gradient-to-r from-indigo-500 to-purple-600 opacity-80">
                    <i class="fas fa-briefcase text-6xl text-white opacity-30"></i>
                </div>
            @endif
            <div class="absolute bottom-0 left-0 w-full p-6 bg-gradient-to-t from-black/80 to-transparent">
                <span class="px-2 py-1 bg-indigo-500 text-white text-xs font-bold rounded-md uppercase tracking-wider mb-2 inline-block shadow">
                    {{ $selectedPasantia->empresaPasantia }}
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-white leading-tight line-clamp-2">
                    {{ $selectedPasantia->cargoPasantia }}
                </h2>
            </div>
        </div>

        <!-- Contenido -->
        <div class="p-6 overflow-y-auto flex-grow bg-gray-50">
            
            <!-- Grid de Info Rápida -->
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div class="bg-white p-3 rounded-xl shadow-sm border border-gray-100 flex items-center">
                    <div class="w-10 h-10 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-500 mr-3">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-bold uppercase">Ubicación</p>
                        <p class="text-sm text-gray-800 font-semibold line-clamp-1">{{ $selectedPasantia->ubicacionPasantia }}</p>
                    </div>
                </div>
                <div class="bg-white p-3 rounded-xl shadow-sm border border-gray-100 flex items-center">
                    <div class="w-10 h-10 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-500 mr-3">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-bold uppercase">Horario</p>
                        <p class="text-sm text-gray-800 font-semibold line-clamp-1">{{ $selectedPasantia->horarioPasantia }}</p>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2 border-b pb-1">Descripción</h3>
                    <div class="text-gray-700 text-sm leading-relaxed prose prose-sm max-w-none">{!! $selectedPasantia->descripcionPasantia !!}</div>
                </div>
                
                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2 border-b pb-1">Requisitos</h3>
                    <div class="text-gray-700 text-sm leading-relaxed prose prose-sm max-w-none">{!! $selectedPasantia->requisitosPasantia !!}</div>
                </div>
                
                <div class="bg-indigo-50 rounded-xl p-4 border border-indigo-100">
                    <h3 class="text-sm font-bold text-indigo-900 mb-3">Información de Contacto</h3>
                    <div class="space-y-2">
                        <a href="mailto:{{ $selectedPasantia->correoElectronicoPasantia }}" class="flex items-center text-sm text-gray-700 hover:text-indigo-600 transition">
                            <i class="fas fa-envelope text-indigo-400 mr-2"></i> {{ $selectedPasantia->correoElectronicoPasantia }}
                        </a>
                        @if($selectedPasantia->numeroWhatsappPasantia)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $selectedPasantia->numeroWhatsappPasantia) }}" target="_blank" class="flex items-center text-sm text-gray-700 hover:text-green-600 transition">
                            <i class="fab fa-whatsapp text-green-500 mr-2 text-lg"></i> {{ $selectedPasantia->numeroWhatsappPasantia }}
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer / Acciones -->
        <div class="p-4 bg-white border-t border-gray-200 flex justify-between items-center" x-data="{ copied: false }">
            
            <button @click="navigator.clipboard.writeText('{{ route('pasantias.show', $selectedPasantia->uuid) }}'); copied = true; setTimeout(() => copied = false, 2000)" 
                    class="flex items-center text-gray-600 hover:text-indigo-600 transition font-semibold px-3 py-2 rounded-lg hover:bg-indigo-50">
                <i class="fas fa-share-alt mr-2"></i>
                <span x-text="copied ? '¡Enlace copiado!' : 'Copiar enlace'"></span>
            </button>
            
            <a href="{{ route('pasantias.show', $selectedPasantia->uuid) }}" target="_blank" class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl hover:bg-indigo-700 transition font-bold shadow-md flex items-center">
                Ver Página Pública <i class="fas fa-external-link-alt ml-2 text-sm"></i>
            </a>
            
        </div>
    </div>
</div>
