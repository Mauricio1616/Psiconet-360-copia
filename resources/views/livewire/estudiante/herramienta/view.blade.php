@if ($openModal && $herramientaSeleccionada)
    <div class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-indigo-900/40 backdrop-blur-sm">
        <div class="absolute inset-0" wire:click="cerrarModal"></div>
        
        <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-xl overflow-hidden flex flex-col z-10">
            
            {{-- Portada --}}
            <div class="h-48 relative bg-indigo-900 flex items-center justify-center overflow-hidden">
                @if ($herramientaSeleccionada->portada)
                    <div class="absolute inset-0 opacity-30 blur-xl">
                         <img src="{{ asset('storage/' . $herramientaSeleccionada->portada) }}" class="w-full h-full object-cover">
                    </div>
                    <img src="{{ asset('storage/' . $herramientaSeleccionada->portada) }}" alt="{{ $herramientaSeleccionada->nombreHerramienta }}"
                        class="h-32 w-32 object-cover rounded-2xl shadow-2xl relative z-10 border-4 border-white/20">
                @else
                    <div class="w-full h-full flex flex-col items-center justify-center text-indigo-300/30">
                        <i class="fa-solid fa-screwdriver-wrench text-6xl"></i>
                    </div>
                @endif

                <button wire:click="cerrarModal" class="absolute top-4 right-4 p-2 bg-black/20 hover:bg-black/40 text-white rounded-full transition-colors backdrop-blur-md">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="p-8">
                <div class="flex items-start justify-between gap-4 mb-4">
                    <div>
                        <h3 class="text-2xl font-black text-indigo-900 leading-tight">
                            {{ $herramientaSeleccionada->nombreHerramienta }}
                        </h3>
                        <p class="text-sm font-bold text-indigo-500 mt-1 uppercase tracking-widest">
                            Por: {{ $herramientaSeleccionada->autor ?? 'Comunidad Psiconet' }}
                        </p>
                    </div>
                    
                    <button wire:click="compartir('{{ $herramientaSeleccionada->slug }}')"
                        class="p-3 bg-indigo-50 text-indigo-600 rounded-2xl hover:bg-indigo-600 hover:text-white transition-all shadow-sm"
                        title="Compartir">
                        <i class="fa-solid fa-share-nodes"></i>
                    </button>
                </div>

                <div class="space-y-4">
                    <div class="text-gray-600 text-sm leading-relaxed text-justify">
                        {!! nl2br(e($herramientaSeleccionada->descripcion)) !!}
                    </div>

                    <div class="pt-6 flex flex-col sm:flex-row gap-3">
                        @if($herramientaSeleccionada->enlace)
                            <a href="{{ $herramientaSeleccionada->enlace }}" target="_blank"
                                class="flex-1 inline-flex items-center justify-center gap-2 bg-indigo-600 text-white px-6 py-4 rounded-2xl font-bold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-100 group">
                                <span>Abrir Herramienta</span>
                                <i class="fa-solid fa-arrow-up-right-from-square group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform"></i>
                            </a>
                        @endif
                        
                        <button wire:click="cerrarModal"
                            class="px-6 py-4 rounded-2xl border border-gray-100 text-gray-500 font-bold hover:bg-gray-50 transition-all">
                            Cerrar
                        </button>
                    </div>
                </div>
            </div>

            {{-- Info adicional --}}
            <div class="px-8 py-4 bg-gray-50 border-t border-gray-100 flex items-center justify-between text-[10px] text-gray-400 font-medium">
                <div class="flex items-center gap-1">
                    <i class="fa-regular fa-calendar"></i>
                    <span>Compartido el {{ $herramientaSeleccionada->created_at->format('d/m/Y') }}</span>
                </div>
                <div class="flex items-center gap-1">
                    <i class="fa-solid fa-link"></i>
                    <span>Slug: {{ $herramientaSeleccionada->slug }}</span>
                </div>
            </div>
        </div>
    </div>
@endif
