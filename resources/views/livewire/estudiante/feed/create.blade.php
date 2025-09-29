@if ($openModal)
    <div class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
        <div class="bg-white rounded-2xl shadow-lg w-full max-w-lg p-6 relative">
            <!-- Botón cerrar -->
            <button wire:click="cerrarModal"
                class="absolute top-3 right-3 text-gray-400 hover:text-gray-600 text-2xl font-bold">
                ✕
            </button>

            <h2 class="text-xl font-bold text-gray-800 mb-4">Crear publicación</h2>

            <form wire:submit.prevent="createPublicacion" class="space-y-4" x-data="{ vistaPrevia: null }">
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
                    <label class="block text-gray-600 mb-2">Imagen (opcional)</label>

                    <!-- Botón custom para subir -->
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center cursor-pointer hover:bg-gray-50 transition relative"
                        @click="$refs.imagenInput.click()">
                        <i class="fa-solid fa-image text-4xl text-c-pri mb-2"></i>
                        <p class="text-gray-500">Haz clic para subir una imagen</p>
                        <input type="file" wire:model="imagenPost" accept="image/*" x-ref="imagenInput"
                            class="hidden @error('imagenPost') border-red-500 @enderror" @change="vistaPrevia = URL.createObjectURL($refs.imagenInput.files[0])">
                        @error('imagenPost')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Vista previa -->
                    <template x-if="vistaPrevia">
                        <div class="mt-4 relative">
                            <img :src="vistaPrevia" alt="Vista previa"
                                class="w-full aspect-square object-cover rounded-lg shadow">
                            <!-- Botón para quitar imagen -->
                            <button type="button" @click="vistaPrevia = null; $refs.imagenInput.value = ''"
                                class="absolute top-2 right-2 bg-black bg-opacity-60 text-white rounded-full px-2 py-1 text-xs">
                                ✕
                            </button>
                        </div>
                    </template>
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
