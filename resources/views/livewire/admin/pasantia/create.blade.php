<form wire:submit.prevent="{{ $isEditing ? 'update' : 'create' }}">
    <div class="flex flex-col md:flex-row gap-6">
        <!-- Columna Izquierda: Imagen (1:1) -->
        <div class="w-full md:w-1/3 flex flex-col space-y-2">
            <label class="block text-sm font-bold text-gray-700 mb-1">Imagen de Portada</label>
            
            <div class="flex items-center justify-center w-full aspect-square">
                <label for="dropzone-file" class="flex flex-col items-center justify-center w-full h-full border-2 border-indigo-200 border-dashed rounded-xl cursor-pointer bg-gray-50 hover:bg-indigo-50 transition duration-150 relative overflow-hidden group shadow-inner">
                    
                    @if ($imagenPasantia)
                        <img src="{{ $imagenPasantia->temporaryUrl() }}" class="absolute inset-0 w-full h-full object-cover opacity-90 group-hover:opacity-50 transition duration-300">
                        <div class="absolute inset-0 bg-black bg-opacity-40 flex flex-col items-center justify-center text-white font-bold opacity-0 group-hover:opacity-100 transition duration-300">
                            <i class="fas fa-camera text-2xl mb-2"></i>
                            Cambiar Imagen
                        </div>
                    @elseif ($imagenPasantiaActual)
                        <img src="{{ asset('storage/' . $imagenPasantiaActual) }}" class="absolute inset-0 w-full h-full object-cover opacity-90 group-hover:opacity-50 transition duration-300">
                        <div class="absolute inset-0 bg-black bg-opacity-40 flex flex-col items-center justify-center text-white font-bold opacity-0 group-hover:opacity-100 transition duration-300">
                            <i class="fas fa-camera text-2xl mb-2"></i>
                            Cambiar Imagen
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center p-4 text-center">
                            <svg class="w-12 h-12 mb-4 text-indigo-400 group-hover:text-indigo-600 transition" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                            </svg>
                            <p class="mb-2 text-sm text-gray-600"><span class="font-bold text-indigo-600">Haz clic</span> o arrastra</p>
                            <p class="text-xs text-gray-500 font-medium">Formato 1:1 recomendado<br>Max. 2MB</p>
                        </div>
                    @endif
                    <input id="dropzone-file" type="file" wire:model="imagenPasantia" accept="image/*" class="hidden" />
                </label>
            </div>
            
            <div wire:loading wire:target="imagenPasantia" class="text-sm text-indigo-600 font-bold mt-2 text-center animate-pulse">Procesando imagen...</div>
            @error('imagenPasantia') <span class="text-red-500 text-xs mt-1 block text-center font-semibold">{{ $message }}</span> @enderror
        </div>

        <!-- Columna Derecha: Datos Principales -->
        <div class="w-full md:w-2/3 grid grid-cols-1 sm:grid-cols-2 gap-4 h-fit">
            <div class="sm:col-span-2">
                <label class="block text-sm font-bold text-gray-700 mb-1">Empresa <span class="text-red-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-building text-gray-400"></i>
                    </div>
                    <input type="text" wire:model="empresaPasantia" class="pl-10 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm bg-gray-50 focus:bg-white transition" placeholder="Nombre de la empresa">
                </div>
                @error('empresaPasantia') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Cargo <span class="text-red-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-briefcase text-gray-400"></i>
                    </div>
                    <input type="text" wire:model="cargoPasantia" class="pl-10 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm bg-gray-50 focus:bg-white transition" placeholder="Ej: Desarrollador Web">
                </div>
                @error('cargoPasantia') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Ubicación <span class="text-red-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-map-marker-alt text-gray-400"></i>
                    </div>
                    <input type="text" wire:model="ubicacionPasantia" class="pl-10 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm bg-gray-50 focus:bg-white transition" placeholder="Ciudad, País o Remoto">
                </div>
                @error('ubicacionPasantia') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Horario <span class="text-red-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-clock text-gray-400"></i>
                    </div>
                    <input type="text" wire:model="horarioPasantia" class="pl-10 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm bg-gray-50 focus:bg-white transition" placeholder="Ej: Tiempo Completo">
                </div>
                @error('horarioPasantia') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
    <label class="block text-sm font-semibold text-gray-700 mb-2">
        Estado de la Pasantía
        <span class="text-red-500">*</span>
    </label>

    <div class="relative">
        <select
            wire:model="estadoPasantia"
            class="w-full pl-6 pr-6 py-2 border border-gray-300 rounded-xl shadow-sm
                   bg-white text-gray-700
                   focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                   transition-all duration-200 appearance-none"
        >
            <option value="Activa">🟢 Activa</option>
            <option value="Inactiva">🟡 Inactiva</option>
            <option value="Finalizada">🔴 Finalizada</option>
        </select>
<!-- 
        <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none">
            <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
        </div> -->
    </div>

    @error('estadoPasantia')
        <p class="mt-2 text-sm text-red-600 flex items-center">
            <i class="fas fa-exclamation-circle mr-1"></i>
            {{ $message }}
        </p>
    @enderror
</div>
        </div>
    </div>

    <!-- Resto de Datos -->
    <div class="mt-6 border-t border-gray-200 pt-6">
        <h4 class="text-md font-bold text-indigo-800 mb-4 flex items-center">
            <i class="fas fa-id-card mr-2"></i> Detalles Adicionales
        </h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Correo de Contacto <span class="text-red-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-envelope text-gray-400"></i>
                    </div>
                    <input type="email" wire:model="correoElectronicoPasantia" class="pl-10 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm bg-gray-50 focus:bg-white transition" placeholder="contacto@empresa.com">
                </div>
                @error('correoElectronicoPasantia') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">WhatsApp <span class="text-gray-400 font-normal text-xs">(Opcional)</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fab fa-whatsapp text-gray-400"></i>
                    </div>
                    <input type="text" wire:model="numeroWhatsappPasantia" class="pl-10 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm bg-gray-50 focus:bg-white transition" placeholder="+1234567890">
                </div>
                @error('numeroWhatsappPasantia') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            
            <div class="md:col-span-2 mt-2">
                <div class="space-y-2" x-data="{
                        isBold: false,
                        isItalic: false,
                        content: @entangle('descripcionPasantia'),
                        init() {
                            this.$refs.editor.innerHTML = this.content || '';
                            this.$watch('content', value => {
                                if (document.activeElement !== this.$refs.editor) {
                                    this.$refs.editor.innerHTML = value || '';
                                }
                            });
                        },
                        exec(command) {
                            document.execCommand(command, false, null);
                            this.updateState();
                            this.sync();
                        },
                        updateState() {
                            this.isBold = document.queryCommandState('bold');
                            this.isItalic = document.queryCommandState('italic');
                        },
                        sync() {
                            this.content = this.$refs.editor.innerHTML;
                        }
                    }">
                    <label class="block text-sm font-bold text-gray-700 mb-1">Descripción <span class="text-red-500">*</span></label>
                    
                    <div class="border border-gray-300 rounded-lg overflow-hidden focus-within:ring-2 focus-within:ring-indigo-500 focus-within:border-indigo-500 transition-all bg-white shadow-sm">
                        {{-- Toolbar --}}
                        <div class="flex items-center gap-1 p-2 border-b border-gray-200 bg-gray-50">
                            <button type="button" @click="exec('bold')" :class="isBold ? 'bg-indigo-100 text-indigo-700' : 'hover:bg-gray-200 text-gray-600'" class="w-8 h-8 rounded-md flex items-center justify-center transition-all">
                                <i class="fa-solid fa-bold text-sm"></i>
                            </button>
                            <button type="button" @click="exec('italic')" :class="isItalic ? 'bg-indigo-100 text-indigo-700' : 'hover:bg-gray-200 text-gray-600'" class="w-8 h-8 rounded-md flex items-center justify-center transition-all">
                                <i class="fa-solid fa-italic text-sm"></i>
                            </button>
                            <div class="w-[1px] h-4 bg-gray-300 mx-1"></div>
                            <button type="button" @click="exec('insertUnorderedList')" class="w-8 h-8 rounded-md flex items-center justify-center hover:bg-gray-200 text-gray-600 transition-all">
                                <i class="fa-solid fa-list-ul text-sm"></i>
                            </button>
                        </div>

                        {{-- Editable Area --}}
                        <div wire:ignore contenteditable="true" x-ref="editor" @input="sync()" @keyup="updateState()" @mouseup="updateState()"
                            class="w-full min-h-[140px] max-h-[300px] p-4 text-sm text-gray-800 focus:outline-none overflow-y-auto"
                            placeholder="Escribe los detalles de la pasantía...">
                        </div>
                    </div>
                    @error('descripcionPasantia') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>
            
            <div class="md:col-span-2 mt-2">
                <div class="space-y-2" x-data="{
                        isBold: false,
                        isItalic: false,
                        content: @entangle('requisitosPasantia'),
                        init() {
                            this.$refs.editor.innerHTML = this.content || '';
                            this.$watch('content', value => {
                                if (document.activeElement !== this.$refs.editor) {
                                    this.$refs.editor.innerHTML = value || '';
                                }
                            });
                        },
                        exec(command) {
                            document.execCommand(command, false, null);
                            this.updateState();
                            this.sync();
                        },
                        updateState() {
                            this.isBold = document.queryCommandState('bold');
                            this.isItalic = document.queryCommandState('italic');
                        },
                        sync() {
                            this.content = this.$refs.editor.innerHTML;
                        }
                    }">
                    <label class="block text-sm font-bold text-gray-700 mb-1">Requisitos <span class="text-red-500">*</span></label>
                    
                    <div class="border border-gray-300 rounded-lg overflow-hidden focus-within:ring-2 focus-within:ring-indigo-500 focus-within:border-indigo-500 transition-all bg-white shadow-sm">
                        {{-- Toolbar --}}
                        <div class="flex items-center gap-1 p-2 border-b border-gray-200 bg-gray-50">
                            <button type="button" @click="exec('bold')" :class="isBold ? 'bg-indigo-100 text-indigo-700' : 'hover:bg-gray-200 text-gray-600'" class="w-8 h-8 rounded-md flex items-center justify-center transition-all">
                                <i class="fa-solid fa-bold text-sm"></i>
                            </button>
                            <button type="button" @click="exec('italic')" :class="isItalic ? 'bg-indigo-100 text-indigo-700' : 'hover:bg-gray-200 text-gray-600'" class="w-8 h-8 rounded-md flex items-center justify-center transition-all">
                                <i class="fa-solid fa-italic text-sm"></i>
                            </button>
                            <div class="w-[1px] h-4 bg-gray-300 mx-1"></div>
                            <button type="button" @click="exec('insertUnorderedList')" class="w-8 h-8 rounded-md flex items-center justify-center hover:bg-gray-200 text-gray-600 transition-all">
                                <i class="fa-solid fa-list-ul text-sm"></i>
                            </button>
                        </div>

                        {{-- Editable Area --}}
                        <div wire:ignore contenteditable="true" x-ref="editor" @input="sync()" @keyup="updateState()" @mouseup="updateState()"
                            class="w-full min-h-[140px] max-h-[300px] p-4 text-sm text-gray-800 focus:outline-none overflow-y-auto"
                            placeholder="Escribe los requisitos y habilidades necesarias...">
                        </div>
                    </div>
                    @error('requisitosPasantia') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>
    </div>
    
    <div class="mt-8 flex justify-end space-x-4 border-t border-gray-200 pt-5 bg-gray-50 -mx-6 -mb-6 px-6 pb-6 rounded-b-xl">
        <button type="button" @click="openModal=false; $wire.resetForm()" class="bg-white border border-gray-300 text-gray-700 px-5 py-2.5 rounded-lg shadow-sm hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition font-bold">
            Cancelar
        </button>
        <button type="submit" class="bg-indigo-600 text-white px-6 py-2.5 rounded-lg shadow-md hover:bg-indigo-700 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition font-bold flex items-center transform hover:-translate-y-0.5">
            <svg wire:loading wire:target="{{ $isEditing ? 'update' : 'create' }}" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <i wire:loading.remove wire:target="{{ $isEditing ? 'update' : 'create' }}" class="fas fa-save mr-2"></i>
            {{ $isEditing ? 'Actualizar Pasantía' : 'Guardar Pasantía' }}
        </button>
    </div>
</form>
