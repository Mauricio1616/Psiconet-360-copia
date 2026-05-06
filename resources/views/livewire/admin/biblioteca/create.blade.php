<form wire:submit.prevent="create" class="space-y-6">

    @php
        $input = 'w-full rounded-lg border-gray-300 bg-gray-50 p-2 text-sm
                  focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500';
        $label = 'block text-sm font-semibold text-gray-700 mb-1';
    @endphp

    {{-- HEADER --}}
    <div class="flex justify-between items-center border-b pb-3">
        <h3 class="text-xl font-bold text-indigo-800">📘 Subir Nuevo Libro</h3>
        <button type="button"
            @click="openModal=false; $wire.resetForm()"
            class="text-gray-400 hover:text-gray-600 transition">
            <i class="fa-solid fa-xmark text-xl"></i>
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

        {{-- IZQUIERDA --}}
        <div class="space-y-4">

            {{-- Título --}}
            <div>
                <label class="{{ $label }}">Título</label>
                <input wire:model.defer="tituloLibro" type="text" class="{{ $input }}">
                @error('tituloLibro') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Autor --}}
            <div>
                <label class="{{ $label }}">Autor</label>
                <input wire:model.defer="autorLibro" type="text" class="{{ $input }}">
                @error('autorLibro') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Área y Categoría --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="{{ $label }}">Área</label>
                    <select wire:model.defer="areaLibro" class="{{ $input }}">
                        <option value="">Seleccione</option>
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
                    @error('areaLibro') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $label }}">Categoría</label>
                    <select wire:model.defer="categoriaLibro" class="{{ $input }}">
                        <option value="">Seleccione</option>
                        @foreach ($categorias as $cat)
                            <option value="{{ $cat }}">{{ $cat }}</option>
                        @endforeach
                    </select>
                    @error('categoriaLibro') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Asignatura --}}
            <div>
                <label class="{{ $label }}">Asignatura</label>
                <select wire:model.defer="asignaturaLibro" class="{{ $input }}">
                    <option value="">Seleccione</option>
                    <option>Antropología Cultural</option>
                    <option>Biopsicología</option>
                    <option>Neuro-psicología I</option>
                    <option>Psicología Social</option>
                    <option>Investigación I</option>
                    <option>Investigación II</option>
                    <option>Estadística I</option>
                    <option>Psicopatología I</option>
                    <option>Técnicas de Intervención Clínica I</option>
                    {{-- Agrega más asignaturas según necesites --}}
                </select>
                @error('asignaturaLibro') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Descripción --}}
            <div>
                <label class="{{ $label }}">Descripción</label>
                <textarea wire:model.defer="descripcionLibro" rows="4" class="{{ $input }}"></textarea>
                @error('descripcionLibro') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Estado --}}
            <div>
                <label class="{{ $label }}">Estado</label>
                <select wire:model.defer="estadoLibro" class="{{ $input }}">
                    <option value="">Seleccione</option>
                    <option value="borrador">Borrador</option>
                    <option value="publicado">Publicado</option>
                    <option value="archivado">Archivado</option>
                </select>
                @error('estadoLibro') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

        </div>

        {{-- DERECHA --}}
        <div class="space-y-5">

            {{-- Archivo PDF --}}
            <div>
                <label class="{{ $label }}">Archivo PDF</label>
                <input wire:model="archivoLibro" type="file" accept="application/pdf" class="{{ $input }}">
                @error('archivoLibro') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror

                <div wire:loading wire:target="archivoLibro" class="text-indigo-600 text-xs mt-1">
                    Subiendo PDF...
                </div>

                @if ($archivoLibro)
                    <div class="mt-2 flex items-center gap-2 text-xs text-gray-600">
                        <i class="fa-solid fa-circle-check text-green-600"></i>
                        {{ $archivoLibro->getClientOriginalName() }}
                    </div>
                @endif
            </div>

            {{-- Portada tipo libro --}}
            <div class="space-y-2">
                <label class="{{ $label }}">Portada del libro <span class="text-gray-400">(opcional, tamaño libro)</span></label>

                <div class="relative flex items-center justify-center w-[250px] h-[350px]
                            border-2 border-dashed border-indigo-300 rounded-lg
                            bg-indigo-50 hover:bg-indigo-100 transition">

                    <input wire:model="portadaLibro" type="file" accept="image/*"
                        class="absolute inset-0 opacity-0 cursor-pointer">

                    @if ($portadaLibro)
                        <img src="{{ $portadaLibro->temporaryUrl() }}"
                            class="w-[250px] h-[350px] object-cover rounded shadow-lg border border-gray-300">
                    @else
                        <div class="text-center text-indigo-600">
                            <i class="fa-solid fa-image text-3xl mb-2"></i>
                            <p class="text-sm font-medium">Subir portada</p>
                            <p class="text-xs text-indigo-400">JPG, PNG, WEBP (150x210px aprox)</p>
                        </div>
                    @endif
                </div>

                @error('portadaLibro')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
                <div wire:loading wire:target="portadaLibro" class="text-indigo-600 text-xs mt-1">
                    Cargando imagen...
                </div>
            </div>

        </div>

    </div>

    {{-- FOOTER --}}
    <div class="flex justify-end gap-3 pt-4 border-t">
        <button type="button"
            @click="openModal=false; $wire.resetForm()"
            class="px-4 py-2 rounded-lg bg-gray-200 hover:bg-gray-300 text-sm">
            Cancelar
        </button>

        <button type="submit"
            wire:loading.attr="disabled"
            class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm disabled:opacity-50">
            <span wire:loading.remove wire:target="create">Guardar</span>
            <span wire:loading wire:target="create">Guardando...</span>
        </button>
    </div>

</form>
