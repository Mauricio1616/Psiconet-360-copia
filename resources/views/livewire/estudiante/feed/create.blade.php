@if ($openModal)
    <div class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
        <div
            class="bg-white rounded-none md:rounded-2xl shadow-lg w-full h-full md:h-auto md:max-w-lg p-6 relative overflow-y-auto">

            <!-- Botón cerrar -->
            <button wire:click="cerrarModal"
                class="absolute top-3 right-3 text-gray-400 hover:text-gray-600 text-2xl font-bold z-50">
                ✕
            </button>

            <h2 class="text-xl font-bold text-gray-800 mb-4">Crear publicación</h2>

            <form wire:submit.prevent="createPublicacion" class="space-y-2">
                <!-- Campo de texto -->
                <div class="relative">
                    <textarea wire:model.debounce.100ms="contenidoPost" rows="4"
                        class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-c-pri focus:outline-none @error('contenidoPost') border-red-500 @enderror"
                        placeholder="¿Qué estás pensando?"></textarea>
                    @error('contenidoPost')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror

                    <!-- Contador de caracteres -->
                    <div class="absolute bottom-1 right-2 text-sm text-gray-400">
                        {{ strlen($contenidoPost ?? '') }} / 500
                    </div>
                </div>

                <!-- Subir imagen -->
                <div>
                    <label class="block text-gray-600">Imagen (opcional)</label>

                    <!-- Botón custom para subir -->
                    <div class="border-2 border-dashed border-gray-300 rounded-md p-1 text-center cursor-pointer hover:bg-gray-50 transition relative"
                        @click="$refs.imagenInput.click()">
                        <i class="fa-solid fa-image text-2xl text-c-pri mb-1"></i>
                        <p class="text-xs text-gray-500">Subir imagen</p>
                        <input type="file" wire:model="imagenPost" accept="image/*" x-ref="imagenInput"
                            class="hidden @error('imagenPost') border-red-500 @enderror">
                        @error('imagenPost')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Vista previa usando Livewire -->
                    @if ($imagenPost)
                        <div class="mt-4 relative w-32 h-32 mx-auto group">
                            <!-- Imagen de vista previa 1:1 -->
                            <img src="{{ $imagenPost->temporaryUrl() }}" alt="Vista previa"
                                class="w-full h-full object-cover rounded-lg shadow-md transition-transform duration-300 group-hover:scale-105">

                            <!-- Overlay y botón para quitar imagen -->
                            <div
                                class="absolute inset-0 bg-black bg-opacity-20 flex items-start justify-end p-1 opacity-0 group-hover:opacity-100 rounded-lg transition-opacity duration-300">
                                <button type="button" wire:click="$set('imagenPost', null)"
                                    class="bg-red-600 hover:bg-red-700 text-white rounded-full px-2 py-1 text-xs shadow-md transition">
                                    ✕
                                </button>
                            </div>
                        </div>
                    @endif

                </div>

                <!-- Botón publicar -->
                <button type="submit"
                    class="w-full bg-c-pri text-white font-semibold py-2 rounded-lg hover:bg-opacity-90 transition">
                    Publicar
                </button>
            </form>
        </div>
    </div>
@endif
