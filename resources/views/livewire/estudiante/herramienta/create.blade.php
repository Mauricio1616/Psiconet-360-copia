<div x-data="{ open: false }" @cerrar-modal-crear.window="open = false">
    {{-- Botón para abrir el modal --}}
    <button @click="open = true"
        class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-3 rounded-xl font-bold transition-all shadow-lg hover:shadow-indigo-200 active:scale-95 text-sm">
        <i class="fa-solid fa-plus text-xs"></i>
        <span>Registrar Herramienta</span>
    </button>

    {{-- Modal --}}
    <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
        class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-indigo-900/40 backdrop-blur-sm"
        style="display: none;">

        <div @click.away="open = false"
            class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl overflow-hidden flex flex-col max-h-[90vh]">
            
            {{-- Header --}}
            <div class="px-8 py-6 border-b border-gray-100 flex items-center justify-between bg-indigo-50/50">
                <div>
                    <h3 class="text-xl font-extrabold text-indigo-900">🚀 Nueva Herramienta</h3>
                    <p class="text-xs text-indigo-600 mt-1">Comparte un recurso con la comunidad académica</p>
                </div>
                <button @click="open = false" class="text-gray-400 hover:text-red-500 transition-colors">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>

            {{-- Formulario --}}
            <div class="p-8 overflow-y-auto space-y-6">
                <form wire:submit.prevent="registrarHerramienta" class="space-y-6">
                    
                    {{-- Grid 2 columnas --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Nombre --}}
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-700 uppercase tracking-wider ml-1">Nombre de la Herramienta</label>
                            <input type="text" wire:model="nombreHerramienta" 
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all text-sm bg-gray-50/50"
                                placeholder="Ej: Canva, Mendeley, ChatGPT...">
                            @error('nombreHerramienta') <span class="text-[10px] text-red-500 font-bold ml-1">{{ $message }}</span> @enderror
                        </div>

                        {{-- Autor --}}
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-700 uppercase tracking-wider ml-1">Autor / Desarrollador</label>
                            <input type="text" wire:model="autor" 
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all text-sm bg-gray-50/50"
                                placeholder="Ej: OpenAI, Google, etc.">
                            @error('autor') <span class="text-[10px] text-red-500 font-bold ml-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    {{-- Enlace --}}
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-gray-700 uppercase tracking-wider ml-1">Enlace Directo (URL)</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400">
                                <i class="fa-solid fa-link text-xs"></i>
                            </span>
                            <input type="url" wire:model="enlace" 
                                class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all text-sm bg-gray-50/50"
                                placeholder="https://ejemplo.com">
                        </div>
                        @error('enlace') <span class="text-[10px] text-red-500 font-bold ml-1">{{ $message }}</span> @enderror
                    </div>

                    {{-- Descripción --}}
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-gray-700 uppercase tracking-wider ml-1">Descripción</label>
                        <textarea wire:model="descripcion" rows="3"
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all text-sm bg-gray-50/50 resize-none"
                            placeholder="Describe brevemente para qué sirve esta herramienta..."></textarea>
                        @error('descripcion') <span class="text-[10px] text-red-500 font-bold ml-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-gray-700 uppercase tracking-wider ml-1">Imagen de Portada (Opcional)</label>
                        <div class="relative group cursor-pointer">
                            <input type="file" wire:model="portada" class="absolute inset-0 opacity-0 cursor-pointer z-10">
                            <div class="border-2 border-dashed border-indigo-200 rounded-2xl p-6 flex flex-col items-center justify-center bg-indigo-50/30 group-hover:bg-indigo-50 transition-all">
                                @if ($portada)
                                    <div class="w-32 h-32 relative">
                                        <img src="{{ $portada->temporaryUrl() }}" class="w-full h-full object-cover rounded-xl shadow-sm border-2 border-white">
                                        <div class="absolute -top-2 -right-2 bg-indigo-600 text-white rounded-full p-1 shadow-sm">
                                            <i class="fa-solid fa-check text-[8px]"></i>
                                        </div>
                                    </div>
                                @else
                                    <i class="fa-solid fa-camera text-3xl text-indigo-300 mb-2 transition-transform group-hover:scale-110"></i>
                                    <span class="text-xs text-indigo-500 font-bold">Subir Icono/Logo</span>
                                    <span class="text-[10px] text-gray-400 mt-1">Arrastra aquí</span>
                                @endif
                            </div>
                        </div>
                        <div class="bg-blue-50 border-l-4 border-blue-400 p-3 mt-2 rounded-r-lg">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-circle-info text-blue-500 text-xs"></i>
                                <p class="text-[10px] text-blue-700 font-medium">
                                    <b>Nota:</b> Para un mejor diseño, usa una imagen cuadrada (proporción 1:1).
                                </p>
                            </div>
                        </div>
                        <div wire:loading wire:target="portada" class="text-[10px] text-indigo-600 font-bold italic">
                            <i class="fa-solid fa-spinner animate-spin"></i> Subiendo imagen...
                        </div>
                        @error('portada') <span class="text-[10px] text-red-500 font-bold ml-1">{{ $message }}</span> @enderror
                    </div>

                    {{-- Footer Modal --}}
                    <div class="pt-4 flex gap-3">
                        <button type="button" @click="open = false"
                            class="flex-1 px-6 py-3 rounded-xl border border-gray-200 text-gray-600 font-bold hover:bg-gray-50 transition-all text-sm">
                            Cancelar
                        </button>
                        <button type="submit" wire:loading.attr="disabled"
                            class="flex-1 px-6 py-3 rounded-xl bg-indigo-600 text-white font-bold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-100 disabled:opacity-50 text-sm">
                            <span wire:loading.remove wire:target="registrarHerramienta">Guardar Herramienta</span>
                            <span wire:loading wire:target="registrarHerramienta">Guardando...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
