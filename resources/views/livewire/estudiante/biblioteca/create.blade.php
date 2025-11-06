<div x-data="{ open: false }" x-init="$watch('open', value => {
    document.body.style.overflow = value ? 'hidden' : 'auto';
})">

    {{-- @can('subir-libro-biblioteca-vista-estudiante') --}}
        <button @click="open = true" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-400">
            <i class="fa-solid fa-plus"></i> Subir
        </button>
    {{-- @endcan --}}




    <!-- Modal -->
    <div x-show="open" x-cloak class="fixed inset-0 z-40 flex items-center justify-center bg-black bg-opacity-50">
        <form wire:submit.prevent="create"
            class="space-y-4 bg-white p-6 rounded-lg w-full max-w-3xl overflow-y-auto max-h-[90vh]">
            @php $inputClass = 'w-full border rounded-lg p-2 focus:outline-none focus:ring-2'; @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- IZQUIERDA --}}
                <div class="space-y-3">
                    <label class="block text-sm font-semibold text-gray-700">Título</label>
                    <input wire:model="tituloLibro" type="text" class="{{ $inputClass }}" required>

                    <label class="block text-sm font-semibold text-gray-700">Autor</label>
                    <input wire:model="autorLibro" type="text" class="{{ $inputClass }}" required>

                    <label class="block text-sm font-semibold text-gray-700">Área</label>
                    <input wire:model="areaLibro" type="text" class="{{ $inputClass }}">

                    <label class="block text-sm font-semibold text-gray-700">Asignatura</label>
                    <input wire:model="asignaturaLibro" type="text" class="{{ $inputClass }}">

                    <label class="block text-sm font-semibold text-gray-700">Categoría</label>
                    <select wire:model="categoriaLibro" class="{{ $inputClass }}">
                        <option value="">Seleccione una categoría</option>
                        @foreach ($categorias as $cat)
                            <option value="{{ $cat }}">{{ $cat }}</option>
                        @endforeach
                    </select>

                    <label class="block text-sm font-semibold text-gray-700">Descripción</label>
                    <textarea wire:model="descripcionLibro" rows="4" class="{{ $inputClass }}"></textarea>

                    <label class="block text-sm font-semibold text-gray-700">Estado</label>
                    <select wire:model="estadoLibro" class="{{ $inputClass }}">
                        <option value="">Seleccione</option>
                        <option value="borrador">Borrador</option>
                        <option value="publicado">Publicado</option>
                        <option value="archivado">Archivado</option>
                    </select>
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

            {{-- Botones --}}
            <div class="flex justify-end space-x-3 pt-4">
                <button type="button" @click="open = false"
                    class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300">Cancelar</button>
                <button type="submit"
                    class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Guardar</button>
            </div>
        </form>
    </div>
</div>
