@if ($openModalCreate)
    <div class="fixed inset-0 flex items-center justify-center z-50">
        <div class="absolute inset-0 bg-black/40" wire:click="$set('openModalCreate', false)"></div>

        <div class="relative bg-white rounded-xl shadow-2xl max-w-4xl w-full p-6 space-y-4 z-10">
            <h2 class="text-lg font-bold text-indigo-800 mb-4">Nuevo Documento Formal</h2>

            <form wire:submit.prevent="create" class="space-y-4">
                @php
                    $inputClass = 'w-full border rounded-lg p-2 focus:outline-none focus:ring-2';
                @endphp

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    {{-- COLUMNA IZQUIERDA --}}
                    <div class="space-y-3">

                        {{-- Título --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Título</label>
                            <input wire:model="tituloDF" type="text"
                                class="{{ $inputClass }} @error('tituloDF') border-red-500 focus:ring-red-500 @else border-gray-300 focus:ring-indigo-500 @enderror">
                            @error('tituloDF')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Descripción --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Descripción</label>
                            <textarea wire:model="descripcionDF" rows="4"
                                class="{{ $inputClass }} @error('descripcionDF') border-red-500 focus:ring-red-500 @else border-gray-300 focus:ring-indigo-500 @enderror"></textarea>
                            @error('descripcionDF')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Estado --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Estado</label>
                            <select wire:model="estadoDF"
                                class="{{ $inputClass }} @error('estadoDF') border-red-500 focus:ring-red-500 @else border-gray-300 focus:ring-indigo-500 @enderror">
                                <option value="">Seleccione</option>
                                <option value="borrador">Borrador</option>
                                <option value="publicado">Publicado</option>
                                <option value="archivado">Archivado</option>
                            </select>
                            @error('estadoDF')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- COLUMNA DERECHA --}}
                    <div class="space-y-3">

                        {{-- PDF --}}
                        {{-- PDF --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Documento PDF</label>
                            <input wire:model="documentoDF" type="file" accept="application/pdf"
                                class="{{ $inputClass }} @error('documentoDF') border-red-500 focus:ring-red-500 @else border-gray-300 focus:ring-indigo-500 @enderror">
                            @error('documentoDF')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror

                            <div class="mt-2 text-xs text-gray-600 flex items-center gap-2">
                                @if ($documentoDF)
                                    <span class="font-medium">{{ $documentoDF->getClientOriginalName() }}</span>
                                    {{-- CHECK OK --}}
                                    <i class="fa-solid fa-circle-check text-green-600"></i>
                                @endif
                                <div wire:loading wire:target="documentoDF" class="text-indigo-600">Subiendo PDF...
                                </div>
                            </div>
                        </div>

                        {{-- Carátula 5:7 + preview --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Carátula (opcional)</label>
                            <input wire:model="caratulaDF" type="file" accept="image/*"
                                class="{{ $inputClass }} @error('caratulaDF') border-red-500 focus:ring-red-500 @else border-gray-300 focus:ring-indigo-500 @enderror">
                            @error('caratulaDF')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror

                            <div wire:loading wire:target="caratulaDF" class="mt-2 text-xs text-indigo-600">Cargando
                                imagen...</div>

                            @if ($caratulaDF)
                                <div class="mt-3 relative inline-block">
                                    <img src="{{ $caratulaDF->temporaryUrl() }}" alt="Preview"
                                        class="w-[150px] h-[210px] object-cover rounded-lg border border-gray-300 shadow">
                                    {{-- CHECK SUPERIOR DERECHO --}}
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
