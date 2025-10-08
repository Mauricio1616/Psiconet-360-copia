@if ($openModalCreate)
    <div class="fixed inset-0 flex items-center justify-center z-50">
        <div class="absolute inset-0 bg-black/40" wire:click="$set('openModalCreate', false)"></div>

        <div class="relative bg-white rounded-xl shadow-2xl max-w-4xl w-full p-6 space-y-4 z-10">
            <h2 class="text-lg font-bold text-indigo-800 mb-4">Nuevo Libro</h2>

            <form wire:submit.prevent="create" class="space-y-4">
                @php
                    $inputClass = 'w-full border rounded-lg p-2 focus:outline-none focus:ring-2';
                @endphp

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- IZQUIERDA --}}
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Título</label>
                            <input wire:model="tituloLibro" type="text"
                                class="{{ $inputClass }} @error('tituloLibro') border-red-500 focus:ring-red-500 @else border-gray-300 focus:ring-indigo-500 @enderror">
                            @error('tituloLibro')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Autor</label>
                            <input wire:model="autorLibro" type="text"
                                class="{{ $inputClass }} @error('autorLibro') border-red-500 focus:ring-red-500 @else border-gray-300 focus:ring-indigo-500 @enderror">
                            @error('autorLibro')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Categoría</label>
                            <select wire:model="categoriaLibro"
                                class="{{ $inputClass }} @error('categoriaLibro') border-red-500 focus:ring-red-500 @else border-gray-300 focus:ring-indigo-500 @enderror">
                                <option value="">Seleccione una categoría</option>
                                @foreach ($categorias as $categoria)
                                    <option value="{{ $categoria }}">{{ $categoria }}</option>
                                @endforeach
                            </select>
                            @error('categoriaLibro')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>



                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Descripción</label>
                            <textarea wire:model="descripcionLibro" rows="4"
                                class="{{ $inputClass }} @error('descripcionLibro') border-red-500 focus:ring-red-500 @else border-gray-300 focus:ring-indigo-500 @enderror"></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Estado</label>
                            <select wire:model="estadoLibro"
                                class="{{ $inputClass }} @error('estadoLibro') border-red-500 focus:ring-red-500 @else border-gray-300 focus:ring-indigo-500 @enderror">
                                <option value="">Seleccione</optiozn>
                                <option value="borrador">Borrador</option>
                                <option value="publicado">Publicado</option>
                                <option value="archivado">Archivado</option>
                            </select>
                        </div>
                    </div>

                    {{-- DERECHA --}}
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Archivo PDF</label>
                            <input wire:model="archivoLibro" type="file" accept="application/pdf"
                                class="{{ $inputClass }} @error('archivoLibro') border-red-500 focus:ring-red-500 @else border-gray-300 focus:ring-indigo-500 @enderror">
                            @error('archivoLibro')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror

                            @if ($archivoLibro)
                                <div class="mt-2 text-xs text-gray-600 flex items-center gap-2">
                                    <span class="font-medium">{{ $archivoLibro->getClientOriginalName() }}</span>
                                    <i class="fa-solid fa-circle-check text-green-600"></i>
                                </div>
                            @endif
                            <div wire:loading wire:target="archivoLibro" class="text-indigo-600 text-sm">Subiendo PDF...
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Portada (opcional)</label>
                            <input wire:model="portadaLibro" type="file" accept="image/*"
                                class="{{ $inputClass }} @error('portadaLibro') border-red-500 focus:ring-red-500 @else border-gray-300 focus:ring-indigo-500 @enderror">
                            @error('portadaLibro')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror

                            <div wire:loading wire:target="portadaLibro" class="mt-2 text-xs text-indigo-600">Cargando
                                imagen...</div>

                            @if ($portadaLibro)
                                <div class="mt-3 relative inline-block">
                                    <img src="{{ $portadaLibro->temporaryUrl() }}" alt="Preview"
                                        class="w-[150px] h-[210px] object-cover rounded-lg border border-gray-300 shadow">
                                    <div class="absolute -top-2 -right-2 bg-white rounded-full p-1 shadow">
                                        <i class="fa-solid fa-circle-check text-green-600 text-lg"></i>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" wire:click="$set('openModalCreate', false)"
                        class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition">
                        Cancelar
                    </button>
                    <button type="submit"
                        class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                        Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif
