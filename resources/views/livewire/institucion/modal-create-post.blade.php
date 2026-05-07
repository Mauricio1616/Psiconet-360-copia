@if ($openModal)
    <div class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
        <div
            class="bg-white rounded-none md:rounded-2xl shadow-lg w-full h-full md:h-auto md:max-w-lg p-6 relative overflow-y-auto">

            <!-- Botón cerrar -->
            <button wire:click="cerrarModal"
                class="absolute top-3 right-3 text-gray-400 hover:text-gray-600 text-2xl font-bold z-50">
                ✕
            </button>

            <h2 class="text-xl font-bold text-gray-800 mb-4">Crear publicación (Institución)</h2>

            <form wire:submit.prevent="createPublicacion" class="space-y-2">
                <!-- Campo de texto -->
                <div class="relative">
                    <textarea wire:model.debounce.100ms="contenidoPost" rows="4"
                        class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-c-pri focus:outline-none @error('contenidoPost') border-red-500 @enderror"
                        placeholder="Escribe algo importante para tu comunidad..."></textarea>
                    @error('contenidoPost')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror

                    <!-- Contador de caracteres -->
                    <div class="absolute bottom-1 right-2 text-sm text-gray-400">
                        {{ strlen($contenidoPost ?? '') }} / 1000
                    </div>
                </div>

                <!-- Subir imagenes -->
                <div>
                    <label class="block text-gray-600 text-sm font-medium">Imágenes (opcional, hasta 10)</label>

                    <!-- Botón custom para subir -->
                    <div class="mt-1 border-2 border-dashed border-gray-300 rounded-xl p-4 text-center cursor-pointer hover:bg-gray-50 transition relative group"
                        @click="$refs.imagenInput.click()">
                        <div class="flex flex-col items-center">
                            <i class="fa-solid fa-images text-4xl text-c-pri mb-2 group-hover:scale-110 transition-transform"></i>
                            <p class="text-sm text-gray-500">Seleccionar hasta 10 imágenes</p>
                        </div>
                        <input type="file" wire:model="newImages" accept="image/*" multiple x-ref="imagenInput"
                            class="hidden @error('newImages') border-red-500 @enderror">
                        @error('newImages')
                            <span class="text-red-500 text-xs block mt-1">{{ $message }}</span>
                        @enderror
                        @error('newImages.*')
                            <span class="text-red-500 text-xs block mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Vista previa usando Livewire -->
                    @if (!empty($imagenesPost))
                        <div class="mt-4 grid grid-cols-3 gap-2">
                            @foreach($imagenesPost as $index => $img)
                                <div class="relative w-full aspect-square group">
                                    <img src="{{ $img->temporaryUrl() }}" alt="Vista previa" class="w-full h-full object-cover rounded-lg shadow-sm">
                                    <div class="absolute inset-0 bg-black/40 flex items-start justify-end p-1 opacity-0 group-hover:opacity-100 rounded-lg transition-opacity">
                                        <button type="button" wire:click="removerImagen({{ $index }})" class="bg-red-500 hover:bg-red-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs shadow-md transition">
                                            <i class="fa-solid fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                </div>

                <!-- Botón publicar -->
                <button type="submit"
                    class="w-full bg-c-pri text-white font-semibold py-2 rounded-lg hover:bg-opacity-90 transition shadow-lg">
                    Publicar como Institución
                </button>
            </form>
        </div>
    </div>
@endif
