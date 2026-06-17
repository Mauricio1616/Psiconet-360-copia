<form wire:submit.prevent="{{ $isEditing ? 'update' : 'create' }}">
    <div class="flex flex-col md:flex-row gap-6">
        <!-- Columna Izquierda: Imagen (1:1) -->
        <div class="w-full md:w-1/3 flex flex-col space-y-2">
            <label class="block text-sm font-bold text-gray-700 mb-1">Imagen de la Oferta</label>
            
            <div class="flex items-center justify-center w-full aspect-square">
                <label for="dropzone-file-bolsa" class="flex flex-col items-center justify-center w-full h-full border-2 border-indigo-200 border-dashed rounded-xl cursor-pointer bg-gray-50 hover:bg-indigo-50 transition duration-150 relative overflow-hidden group shadow-inner">
                    
                    @if ($imagenOferta)
                        <img src="{{ $imagenOferta->temporaryUrl() }}" class="absolute inset-0 w-full h-full object-cover opacity-90 group-hover:opacity-50 transition duration-300">
                        <div class="absolute inset-0 bg-black bg-opacity-40 flex flex-col items-center justify-center text-white font-bold opacity-0 group-hover:opacity-100 transition duration-300">
                            <i class="fas fa-camera text-2xl mb-2"></i>
                            Cambiar Imagen
                        </div>
                    @elseif ($imagenOfertaActual)
                        <img src="{{ asset('storage/' . $imagenOfertaActual) }}" class="absolute inset-0 w-full h-full object-cover opacity-90 group-hover:opacity-50 transition duration-300">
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
                    <input id="dropzone-file-bolsa" type="file" wire:model="imagenOferta" accept="image/*" class="hidden" />
                </label>
            </div>
            
            <div wire:loading wire:target="imagenOferta" class="text-sm text-indigo-600 font-bold mt-2 text-center animate-pulse">Procesando imagen...</div>
            @error('imagenOferta') <span class="text-red-500 text-xs mt-1 block text-center font-semibold">{{ $message }}</span> @enderror
        </div>

        <!-- Columna Derecha: Datos Principales -->
        <div class="w-full md:w-2/3 grid grid-cols-1 sm:grid-cols-2 gap-4 h-fit">
            <div class="sm:col-span-2">
                <label class="block text-sm font-bold text-gray-700 mb-1">Empresa <span class="text-red-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-building text-gray-400"></i>
                    </div>
                    <input type="text" wire:model="empresaTrabajo" class="pl-10 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm bg-gray-50 focus:bg-white transition" placeholder="Nombre de la empresa">
                </div>
                @error('empresaTrabajo') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Cargo <span class="text-red-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-briefcase text-gray-400"></i>
                    </div>
                    <input type="text" wire:model="cargoTrabajo" class="pl-10 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm bg-gray-50 focus:bg-white transition" placeholder="Ej: Desarrollador Web">
                </div>
                @error('cargoTrabajo') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Tipo de Contrato <span class="text-red-500">*</span></label>
                <select wire:model="tipoContrato" class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm bg-gray-50 focus:bg-white transition appearance-none py-2 px-3">
                    <option value="">Selecciona...</option>
                    <option value="Tiempo Completo">Tiempo Completo</option>
                    <option value="Medio Tiempo">Medio Tiempo</option>
                    <option value="Temporal">Temporal</option>
                    <option value="Prácticas">Prácticas</option>
                    <option value="Freelance">Freelance</option>
                </select>
                @error('tipoContrato') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Horario <span class="text-red-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-clock text-gray-400"></i>
                    </div>
                    <input type="text" wire:model="horarioTrabajo" class="pl-10 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm bg-gray-50 focus:bg-white transition" placeholder="Ej: L a V de 08:00 a 16:00">
                </div>
                @error('horarioTrabajo') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Salario <span class="text-gray-400 font-normal text-xs">(Opcional)</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-money-bill-wave text-gray-400"></i>
                    </div>
                    <input type="text" wire:model="salarioTrabajo" class="pl-10 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm bg-gray-50 focus:bg-white transition" placeholder="Ej: $1,500 o 'A convenir'">
                </div>
                @error('salarioTrabajo') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Ubicación <span class="text-red-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-map-marker-alt text-gray-400"></i>
                    </div>
                    <input type="text" wire:model="ubicacionTrabajo" class="pl-10 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm bg-gray-50 focus:bg-white transition" placeholder="Ciudad, País o Remoto">
                </div>
                @error('ubicacionTrabajo') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Fecha Límite <span class="text-gray-400 font-normal text-xs">(Opcional)</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-calendar-alt text-gray-400"></i>
                    </div>
                    <input type="date" wire:model="fechaLimitePostulacion" class="pl-10 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm bg-gray-50 focus:bg-white transition">
                </div>
                @error('fechaLimitePostulacion') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>
    </div>

    <!-- Resto de Datos -->
    <div class="mt-6 border-t border-gray-200 pt-6">
        <h4 class="text-md font-bold text-indigo-800 mb-4 flex items-center">
            <i class="fas fa-id-card mr-2"></i> Información de Contacto y Estado
        </h4>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Correo Electrónico <span class="text-red-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-envelope text-gray-400"></i>
                    </div>
                    <input type="email" wire:model="correoElectronicoTrabajo" class="pl-10 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm bg-gray-50 focus:bg-white transition" placeholder="rrhh@empresa.com">
                </div>
                @error('correoElectronicoTrabajo') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">WhatsApp <span class="text-gray-400 font-normal text-xs">(Opcional)</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fab fa-whatsapp text-gray-400"></i>
                    </div>
                    <input type="text" wire:model="numeroWhatsappTrabajo" class="pl-10 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm bg-gray-50 focus:bg-white transition" placeholder="+1234567890">
                </div>
                @error('numeroWhatsappTrabajo') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Estado de la Oferta <span class="text-red-500">*</span></label>
                <select wire:model="estadoTrabajo" class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm bg-gray-50 focus:bg-white transition appearance-none py-2 px-3">
                    <option value="Activa">🟢 Activa</option>
                    <option value="Inactiva">🟡 Inactiva</option>
                    <option value="Cerrada">🔴 Cerrada</option>
                </select>
                @error('estadoTrabajo') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            
            <div class="md:col-span-3 mt-4">
                <div class="space-y-2" x-data="{
                        isBold: false,
                        isItalic: false,
                        content: @entangle('descripcionTrabajo'),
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
                    <label class="block text-sm font-bold text-gray-700 mb-1">Descripción del Puesto <span class="text-red-500">*</span></label>
                    <div class="border border-gray-300 rounded-lg overflow-hidden focus-within:ring-2 focus-within:ring-indigo-500 focus-within:border-indigo-500 transition-all bg-white shadow-sm">
                        <div class="flex items-center gap-1 p-2 border-b border-gray-200 bg-gray-50">
                            <button type="button" @click="exec('bold')" :class="isBold ? 'bg-indigo-100 text-indigo-700' : 'hover:bg-gray-200 text-gray-600'" class="w-8 h-8 rounded-md flex items-center justify-center transition-all"><i class="fa-solid fa-bold text-sm"></i></button>
                            <button type="button" @click="exec('italic')" :class="isItalic ? 'bg-indigo-100 text-indigo-700' : 'hover:bg-gray-200 text-gray-600'" class="w-8 h-8 rounded-md flex items-center justify-center transition-all"><i class="fa-solid fa-italic text-sm"></i></button>
                            <div class="w-[1px] h-4 bg-gray-300 mx-1"></div>
                            <button type="button" @click="exec('insertUnorderedList')" class="w-8 h-8 rounded-md flex items-center justify-center hover:bg-gray-200 text-gray-600 transition-all"><i class="fa-solid fa-list-ul text-sm"></i></button>
                        </div>
                        <div wire:ignore contenteditable="true" x-ref="editor" @input="sync()" @keyup="updateState()" @mouseup="updateState()"
                            class="w-full min-h-[140px] max-h-[300px] p-4 text-sm text-gray-800 focus:outline-none overflow-y-auto" placeholder="Detalles de la oferta..."></div>
                    </div>
                    @error('descripcionTrabajo') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="md:col-span-3 mt-4">
                <div class="space-y-2" x-data="{
                        isBold: false,
                        isItalic: false,
                        content: @entangle('funcionesTrabajo'),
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
                    <label class="block text-sm font-bold text-gray-700 mb-1">Funciones <span class="text-red-500">*</span></label>
                    <div class="border border-gray-300 rounded-lg overflow-hidden focus-within:ring-2 focus-within:ring-indigo-500 focus-within:border-indigo-500 transition-all bg-white shadow-sm">
                        <div class="flex items-center gap-1 p-2 border-b border-gray-200 bg-gray-50">
                            <button type="button" @click="exec('bold')" :class="isBold ? 'bg-indigo-100 text-indigo-700' : 'hover:bg-gray-200 text-gray-600'" class="w-8 h-8 rounded-md flex items-center justify-center transition-all"><i class="fa-solid fa-bold text-sm"></i></button>
                            <button type="button" @click="exec('italic')" :class="isItalic ? 'bg-indigo-100 text-indigo-700' : 'hover:bg-gray-200 text-gray-600'" class="w-8 h-8 rounded-md flex items-center justify-center transition-all"><i class="fa-solid fa-italic text-sm"></i></button>
                            <div class="w-[1px] h-4 bg-gray-300 mx-1"></div>
                            <button type="button" @click="exec('insertUnorderedList')" class="w-8 h-8 rounded-md flex items-center justify-center hover:bg-gray-200 text-gray-600 transition-all"><i class="fa-solid fa-list-ul text-sm"></i></button>
                        </div>
                        <div wire:ignore contenteditable="true" x-ref="editor" @input="sync()" @keyup="updateState()" @mouseup="updateState()"
                            class="w-full min-h-[140px] max-h-[300px] p-4 text-sm text-gray-800 focus:outline-none overflow-y-auto" placeholder="Funciones a realizar..."></div>
                    </div>
                    @error('funcionesTrabajo') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="md:col-span-3 mt-4">
                <div class="space-y-2" x-data="{
                        isBold: false,
                        isItalic: false,
                        content: @entangle('requisitosTrabajo'),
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
                        <div class="flex items-center gap-1 p-2 border-b border-gray-200 bg-gray-50">
                            <button type="button" @click="exec('bold')" :class="isBold ? 'bg-indigo-100 text-indigo-700' : 'hover:bg-gray-200 text-gray-600'" class="w-8 h-8 rounded-md flex items-center justify-center transition-all"><i class="fa-solid fa-bold text-sm"></i></button>
                            <button type="button" @click="exec('italic')" :class="isItalic ? 'bg-indigo-100 text-indigo-700' : 'hover:bg-gray-200 text-gray-600'" class="w-8 h-8 rounded-md flex items-center justify-center transition-all"><i class="fa-solid fa-italic text-sm"></i></button>
                            <div class="w-[1px] h-4 bg-gray-300 mx-1"></div>
                            <button type="button" @click="exec('insertUnorderedList')" class="w-8 h-8 rounded-md flex items-center justify-center hover:bg-gray-200 text-gray-600 transition-all"><i class="fa-solid fa-list-ul text-sm"></i></button>
                        </div>
                        <div wire:ignore contenteditable="true" x-ref="editor" @input="sync()" @keyup="updateState()" @mouseup="updateState()"
                            class="w-full min-h-[140px] max-h-[300px] p-4 text-sm text-gray-800 focus:outline-none overflow-y-auto" placeholder="Requisitos del puesto..."></div>
                    </div>
                    @error('requisitosTrabajo') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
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
            {{ $isEditing ? 'Actualizar Oferta' : 'Guardar Oferta' }}
        </button>
    </div>
</form>
