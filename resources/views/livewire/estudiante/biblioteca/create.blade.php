<div x-data="{ open: false }" x-init="$watch('open', value => {
    document.body.style.overflow = value ? 'hidden' : 'auto';
})" @cerrar-modal-crear.window="open = false" class="relative">

    @can('subir-libro-biblioteca-vista-estudiante')
        <button @click="open = true" 
            class="flex items-center gap-2 px-5 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl shadow-lg shadow-indigo-200 transition-all duration-300 transform hover:scale-105 active:scale-95 font-semibold text-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Subir Recurso
        </button>
    @endcan

    <!-- Modal Overlay -->
    <div x-show="open" 
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        x-cloak 
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
        
        <!-- Modal Content -->
        <div x-show="open"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 transform scale-95"
            x-transition:enter-end="opacity-100 transform scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 transform scale-100"
            x-transition:leave-end="opacity-0 transform scale-95"
            class="bg-white rounded-2xl w-full max-w-4xl max-h-[90vh] overflow-hidden shadow-2xl flex flex-col"
            @click.away="open = false">
            
            <!-- Modal Header -->
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <div>
                    <h3 class="text-xl font-bold text-gray-900">📚 Registrar Nuevo Recurso</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Comparte conocimiento con la comunidad académica.</p>
                </div>
                <button @click="open = false" class="text-gray-400 hover:text-gray-600 p-2 rounded-full hover:bg-gray-100 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form wire:submit.prevent="subirLibro" class="flex-1 overflow-y-auto custom-scrollbar">
                <div class="p-6 md:p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        
                        {{-- Left Column: Basic Info --}}
                        <div class="space-y-5">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Título del Libro/Documento</label>
                                <input wire:model="tituloLibro" type="text" 
                                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all text-sm bg-gray-50/30" 
                                    placeholder="Ej: Introducción a la Psicofisiología" required>
                                @error('tituloLibro') <span class="text-red-500 text-[10px] mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Autor</label>
                                    <input wire:model="autorLibro" type="text" 
                                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all text-sm bg-gray-50/30" 
                                        placeholder="Nombre del autor" required>
                                    @error('autorLibro') <span class="text-red-500 text-[10px] mt-1">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Categoría</label>
                                    <select wire:model="categoriaLibro" 
                                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all text-sm bg-gray-50/30 appearance-none">
                                        <option value="">Seleccionar...</option>
                                        @foreach ($categorias as $cat)
                                            <option value="{{ $cat }}">{{ $cat }}</option>
                                        @endforeach
                                    </select>
                                    @error('categoriaLibro') <span class="text-red-500 text-[10px] mt-1">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Área Académica</label>
                                    <select wire:model="areaLibro" 
                                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all text-sm bg-gray-50/30">
                                        <option value="">Seleccionar Área</option>
                                        <option value="Clinica">Psicología Clínica</option>
                                        <option value="Neuropsicologia">Neuropsicología</option>
                                        <option value="Educativa">Psicología Educativa</option>
                                        <option value="Social">Psicología Social</option>
                                        <option value="Desarrollo">Psicología del Desarrollo</option>
                                        <option value="Metodologia">Metodología</option>
                                        <option value="Organizacional">Psicología Organizacional</option>
                                        <option value="Psicoanalisis">Psicoanálisis</option>
                                        <option value="Forense">Psicología Forense</option>
                                        <option value="Salud">Psicología de la Salud</option>
                                    </select>
                                    @error('areaLibro') <span class="text-red-500 text-[10px] mt-1">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Asignatura Relacionada</label>
                                    <select wire:model="asignaturaLibro" 
                                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all text-sm bg-gray-50/30">
                                        <option value="">Seleccionar Asignatura</option>
                                        <option>Antropología Cultural</option>
                                        <option>Biopsicología</option>
                                        <option>Psicofisiología</option>
                                        <option>Neuro-psicología I</option>
                                        <option>Neuro-psicología II</option>
                                        <option>Psicología Social</option>
                                        <option>Investigación I</option>
                                        <option>Investigación II</option>
                                        <option>Investigación III</option>
                                        <option>Psicopatología I</option>
                                        <option>Psicopatología II</option>
                                        {{-- Note: Reduced options for brevity, in a real app this would be a search or complete list --}}
                                    </select>
                                    @error('asignaturaLibro') <span class="text-red-500 text-[10px] mt-1">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Descripción / Resumen</label>
                                <textarea wire:model="descripcionLibro" rows="3"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all text-sm bg-gray-50/30"
                                    placeholder="Breve descripción del contenido..."></textarea>
                                @error('descripcionLibro') <span class="text-red-500 text-[10px] mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Estado de Publicación</label>
                                <select wire:model="estadoLibro" 
                                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all text-sm bg-gray-50/30">
                                    <option value="">Seleccionar...</option>
                                    <option value="publicado">🟢 Publicar Inmediatamente</option>
                                    <option value="borrador">🟡 Mandar a revisión</option>
                                </select>
                                @error('estadoLibro') <span class="text-red-500 text-[10px] mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        {{-- Right Column: File Uploads --}}
                        <div class="space-y-6">
                            
                            {{-- PDF Upload --}}
                            <div class="bg-indigo-50/50 p-6 rounded-2xl border border-dashed border-indigo-200">
                                <label class="block text-xs font-bold text-indigo-800 uppercase tracking-wider mb-4 text-center">Archivo del Recurso (PDF)</label>
                                
                                <div class="relative flex flex-col items-center">
                                    <input wire:model="archivoLibro" type="file" accept="application/pdf" id="pdf-upload" class="hidden">
                                    <label for="pdf-upload" class="cursor-pointer flex flex-col items-center space-y-2 group">
                                        <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-md group-hover:scale-110 transition-transform duration-300">
                                            <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                        <span class="text-xs font-medium text-indigo-600 group-hover:underline">Click para seleccionar PDF</span>
                                        <span class="text-[10px] text-gray-400">Máximo 30MB</span>
                                    </label>

                                    @if ($archivoLibro)
                                        <div class="mt-4 w-full bg-white px-4 py-2 rounded-lg border border-indigo-100 flex items-center justify-between shadow-sm">
                                            <div class="flex items-center">
                                                <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                                <span class="text-xs text-gray-600 truncate max-w-[150px]">{{ $archivoLibro->getClientOriginalName() }}</span>
                                            </div>
                                            <button type="button" wire:click="$set('archivoLibro', null)" class="text-gray-400 hover:text-red-500 transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                                            </button>
                                        </div>
                                    @endif

                                    <div wire:loading wire:target="archivoLibro" class="mt-2 flex items-center space-x-2 text-indigo-600">
                                        <svg class="animate-spin h-3 w-3" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                        <span class="text-[10px] font-bold">Subiendo...</span>
                                    </div>
                                </div>
                                @error('archivoLibro') <span class="text-red-500 text-[10px] mt-2 block text-center">{{ $message }}</span> @enderror
                            </div>

                            {{-- Portada Upload --}}
                            <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100">
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-4 text-center">Imagen de Portada (Opcional)</label>
                                
                                <div class="flex flex-col items-center">
                                    <div class="relative group cursor-pointer">
                                        <input wire:model="portadaLibro" type="file" accept="image/*" id="cover-upload" class="hidden">
                                        <label for="cover-upload" class="block w-32 h-44 bg-white rounded-xl shadow-inner border-2 border-dashed border-gray-300 hover:border-indigo-400 transition-colors overflow-hidden relative">
                                            @if ($portadaLibro)
                                                <img src="{{ $portadaLibro->temporaryUrl() }}" class="w-full h-full object-cover">
                                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                                    <span class="text-white text-[10px] font-bold">Cambiar</span>
                                                </div>
                                            @else
                                                <div class="absolute inset-0 flex flex-col items-center justify-center text-gray-400 group-hover:text-indigo-500 transition-colors p-4 text-center">
                                                    <svg class="w-8 h-8 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                    </svg>
                                                    <span class="text-[9px] font-bold uppercase">Subir Imagen</span>
                                                </div>
                                            @endif
                                        </label>
                                    </div>
                                    
                                    <div wire:loading wire:target="portadaLibro" class="mt-2 flex items-center space-x-2 text-gray-500">
                                        <svg class="animate-spin h-3 w-3" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                        <span class="text-[10px]">Cargando vista previa...</span>
                                    </div>
                                    @error('portadaLibro') <span class="text-red-500 text-[10px] mt-2 block">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Modal Footer --}}
                <div class="px-8 py-6 border-t border-gray-100 flex justify-end gap-3 bg-gray-50/30">
                    <button type="button" @click="open = false"
                        class="px-6 py-2.5 rounded-xl text-sm font-bold text-gray-500 hover:bg-white hover:text-gray-700 transition-all border border-transparent hover:border-gray-200">
                        Cancelar
                    </button>
                    <button type="submit"
                        class="px-8 py-2.5 rounded-xl text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-lg shadow-indigo-100 transition-all active:scale-95 flex items-center">
                        <span wire:loading.remove wire:target="subirLibro">Guardar Recurso</span>
                        <span wire:loading wire:target="subirLibro" class="flex items-center">
                            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Guardando...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
