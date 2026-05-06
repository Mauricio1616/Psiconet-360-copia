<div class="h-full flex flex-col bg-white">
    <!-- Header -->
    <div class="flex justify-between items-center p-6 border-b border-gray-100">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                {{ $isEditing ? '✏️ Editar Boletín' : '➕ Nuevo Boletín' }}
            </h2>
            <p class="text-sm text-gray-500 mt-1">Completa los detalles del boletín informativo.</p>
        </div>
        <button type="button" @click="openModal=false; $wire.resetForm()"
            class="text-gray-400 hover:text-gray-600 bg-gray-100 rounded-full p-2 hover:bg-gray-200 transition-all">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>

    <form wire:submit.prevent="{{ $isEditing ? 'update' : 'create' }}"
        class="flex-1 flex flex-col md:flex-row overflow-hidden">

        <!-- Left Side: Cover Image -->
        <div class="md:w-1/3 bg-gray-50 p-8 border-r border-gray-100 flex flex-col items-center overflow-y-auto">
            <div class="w-full max-w-sm sticky top-0">
                <label class="block text-sm font-bold text-gray-700 mb-3 text-center">
                    📸 Portada del Boletín
                </label>

                <div
                    class="relative w-full aspect-[3/4] bg-white rounded-lg shadow-inner border-2 border-dashed border-gray-300 hover:border-blue-400 transition-colors cursor-pointer group overflow-hidden">
                    <input type="file" wire:model.live="imgBoletin" accept="image/*"
                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">

                    @if ($imgBoletin)
                        <img src="{{ $imgBoletin->temporaryUrl() }}" class="absolute inset-0 w-full h-full object-cover">
                    @elseif ($imgBoletinActual)
                        <img src="{{ asset('storage/' . $imgBoletinActual) }}"
                            class="absolute inset-0 w-full h-full object-cover">
                    @else
                        <div
                            class="absolute inset-0 flex flex-col items-center justify-center text-gray-400 group-hover:text-blue-500 transition-colors p-4 text-center">
                            <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            <span class="text-xs font-medium">Click para subir portada</span>
                        </div>
                    @endif

                    <div
                        class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity z-0 pointer-events-none">
                        <span class="text-white font-medium text-sm">Cambiar Imagen</span>
                    </div>
                </div>
                @error('imgBoletin') <span class="text-red-500 text-xs mt-1 block text-center">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- Right Side: Form Details -->
        <div class="md:w-2/3 flex flex-col overflow-hidden bg-white">
            <div class="flex-1 overflow-y-auto p-8 space-y-5">

                <!-- Row 1: Title & Status -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Título</label>
                        <input type="text" wire:model="tituloBoletin"
                            class="w-full rounded-md border-gray-200 bg-gray-50 focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all text-sm py-2"
                            placeholder="Ej: Boletín Informativo Enero 2025">
                        @error('tituloBoletin') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Estado</label>
                        <select wire:model="estadoBoletin"
                            class="w-full rounded-md border-gray-200 bg-gray-50 focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all text-sm py-2">
                            <option value="">Seleccionar...</option>
                            <option value="borrador">🟡 Borrador</option>
                            <option value="publicado">🟢 Publicado</option>
                            <option value="archivado">⚫ Archivado</option>
                        </select>
                        @error('estadoBoletin') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Row 2: Author & Description -->
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Autor / Institución (principal)</label>
                    <input type="text" wire:model="autorBoletin"
                        class="w-full rounded-md border-gray-200 bg-gray-50 focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all text-sm py-2"
                        placeholder="Nombre del autor o departamento">
                    @error('autorBoletin') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Descripción</label>
                    <textarea wire:model="descripcionBoletin" rows="3"
                        class="w-full rounded-md border-gray-200 bg-gray-50 focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all text-sm"
                        placeholder="Resumen del contenido..."></textarea>
                </div>

                <div class="mt-4" x-data="editorStaff()">
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">
                        Staff / Equipo
                    </label>

                    <!-- Toolbar -->
                    <div class="flex space-x-2 mb-2">
                        <!-- Negrita -->
                        <button type="button" :class="isBold ? 'bg-blue-600 text-white' : 'bg-blue-100 text-blue-700'"
                            @click="exec('bold')" class="px-3 py-1 rounded-md text-sm">
                            <b>B</b>
                        </button>

                        <!-- Cursiva -->
                        <button type="button" :class="isItalic ? 'bg-blue-600 text-white' : 'bg-blue-100 text-blue-700'"
                            @click="exec('italic')" class="px-3 py-1 rounded-md text-sm">
                            <i>I</i>
                        </button>
                    </div>

                    <!-- Editor -->
                    <div wire:ignore contenteditable="true" x-ref="editor" @input="sync()" @keyup="updateState()"
                        @mouseup="updateState()"
                        class="w-full min-h-[120px] rounded-md border border-gray-300 bg-white px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 overflow-auto"
                        placeholder="Ejemplo:
                    Autor: Juan Pérez
                    Redacción: María López">
                    </div>

                    @error('staff')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Content Type Toggle -->
                <div class="bg-blue-50/50 rounded-lg p-5 border border-blue-100">
                    <label class="block text-xs font-bold text-blue-800 uppercase mb-3">Tipo de Contenido</label>

                    <div class="flex space-x-4 mb-4">
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="radio" wire:model.live="tipoContenido" value="pdf"
                                class="form-radio text-blue-600 w-4 h-4">
                            <span class="ml-2 text-sm font-medium text-gray-700">📄 Archivo PDF</span>
                        </label>
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="radio" wire:model.live="tipoContenido" value="enlace"
                                class="form-radio text-blue-600 w-4 h-4">
                            <span class="ml-2 text-sm font-medium text-gray-700">🔗 Enlace Externo</span>
                        </label>
                    </div>

                    <div class="transition-all duration-300 ease-in-out">
                        @if ($tipoContenido === 'pdf')
                            <div class="relative">
                                <input type="file" wire:model="pdfBoletin" accept=".pdf" class="block w-full text-sm text-gray-500
                                                  file:mr-4 file:py-2 file:px-4
                                                  file:rounded-full file:border-0
                                                  file:text-xs file:font-semibold
                                                  file:bg-blue-100 file:text-blue-700
                                                  hover:file:bg-blue-200
                                                " />
                                @if($pdfBoletinActual && !$pdfBoletin)
                                    <div class="mt-2 text-xs text-green-600 flex items-center">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        Archivo actual disponible
                                    </div>
                                @endif
                                @error('pdfBoletin') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>
                        @elseif ($tipoContenido === 'enlace')
                            <div>
                                <div class="flex">
                                    <span
                                        class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-gray-100 text-gray-500 text-xs">https://</span>
                                    <input type="text" wire:model="enlaceBoletin"
                                        class="flex-1 block w-full rounded-none rounded-r-md border-gray-300 focus:border-blue-500 focus:ring-blue-200 text-sm py-2"
                                        placeholder="ejemplo.com/boletin">
                                </div>
                                @error('enlaceBoletin') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="p-6 border-t border-gray-100 flex justify-end gap-3 bg-white">
                <button type="button" @click="openModal=false; $wire.resetForm()"
                    class="px-5 py-2.5 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-800 transition-colors">
                    Cancelar
                </button>
                <button type="submit"
                    class="px-5 py-2.5 rounded-lg text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 shadow-md hover:shadow-lg transition-all flex items-center">
                    <span wire:loading.remove>{{ $isEditing ? 'Guardar Cambios' : 'Registrar Boletín' }}</span>
                    <span wire:loading class="flex items-center">
                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                            </circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                        Procesando...
                    </span>
                </button>
            </div>
        </div>
    </form>
</div>

@push('scripts')
    <script>
        function editorStaff() {
            return {
                isBold: false,
                isItalic: false,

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
                    @this.set('staff', this.$refs.editor.innerHTML);
                }
            }
        }
    </script>
@endpush