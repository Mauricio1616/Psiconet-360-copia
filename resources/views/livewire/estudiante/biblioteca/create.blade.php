<div x-data="{ open: false }" x-init="$watch('open', value => {
    document.body.style.overflow = value ? 'hidden' : 'auto';
})" @cerrar-modal-crear.window="open = false">

    @can('subir-libro-biblioteca-vista-estudiante')
        <button @click="open = true" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-400">
            <i class="fa-solid fa-plus"></i> Subir
        </button>
    @endcan




    <!-- Modal -->
    <div x-show="open" x-cloak class="fixed inset-0 z-40 flex items-center justify-center bg-black bg-opacity-50">
        <form wire:submit.prevent="subirLibro"
            class="space-y-4 bg-white p-6 rounded-lg w-full max-w-3xl overflow-y-auto max-h-[90vh]">
            @php $inputClass = 'w-full border rounded-lg p-2 focus:outline-none focus:ring-2'; @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- IZQUIERDA --}}
                <div class="space-y-3">
                    <label class="block text-sm font-semibold text-gray-700">Título</label>
                    <input wire:model="tituloLibro" type="text" class="{{ $inputClass }}" required>

                    <label class="block text-sm font-semibold text-gray-700">Autor</label>
                    <input wire:model="autorLibro" type="text" class="{{ $inputClass }}" required>

                    <label class="block text-sm font-semibold text-gray-700 ">Área</label>
                    <select wire:model="areaLibro"
                        class="{{ $inputClass }} @error('areaLibro') border-red-500 focus:ring-red-500 @enderror">
                        <option value="">Seleccione un Area</option>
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






                    <label class="block text-sm font-semibold text-gray-700 ">Asignatura</label>
                    <select wire:model="asignaturaLibro"
                        class="{{ $inputClass }} @error('asignaturaLibro') border-red-500 focus:ring-red-500 @enderror">
                        <option value="">Seleccione una Asignatura</option>
                        <option>Antropología Cultural</option>
                        <option>Antropología Cultural Boliviana</option>
                        <option>Biopsicología</option>
                        <option>Psicofisiología</option>
                        <option>Neuro-psicología I</option>
                        <option>Neuro-psicología II</option>
                        <option>Sociología II</option>
                        <option>Sociología I</option>
                        <option>Psicología Social</option>
                        <option>Psicología de la Personalidad I</option>
                        <option>Etnoecología</option>
                        <option>Comportamiento Grupal y Organizacional I</option>
                        <option>Diagnóstico de Necesidades</option>
                        <option>Proyectos I</option>
                        <option>Técnicas de Intervención Socio-organizacional I</option>
                        <option>Proyectos II</option>
                        <option>Técnicas de Intervención Socio-organizacional II</option>
                        <option>Etología</option>
                        <option>Ética Profesional I</option>
                        <option>Ética Profesional II</option>
                        <option>Estadística I</option>
                        <option>Estadística II</option>
                        <option>Filosofía</option>
                        <option>Filosofía Epistemología</option>
                        <option>Investigación I</option>
                        <option>Investigación II</option>
                        <option>Investigación III</option>
                        <option>Investigación IV</option>
                        <option>Investigación V</option>
                        <option>Investigación VI</option>
                        <option>Psicología I</option>
                        <option>Psicología II</option>
                        <option>Desarrollo Humano I</option>
                        <option>Estrategias de Aprendizaje</option>
                        <option>Teorías y Sistemas I</option>
                        <option>Desarrollo Humano II</option>
                        <option>Psicología Cognitiva I</option>
                        <option>Teorías y Sistemas II</option>
                        <option>Módulo Electivo I</option>
                        <option>Evaluación Psicológica I</option>
                        <option>Psicología Cognitiva II</option>
                        <option>Psicopatología I</option>
                        <option>Psicología de la Personalidad II</option>
                        <option>Evaluación Psicológica II</option>
                        <option>Técnicas de Intervención Educativa I</option>
                        <option>Psicopatología II</option>
                        <option>Técnicas de Intervención Clínica I</option>
                        <option>Técnicas Proyectivas</option>
                        <option>Técnicas de Intervención Educativa II / Módulo Electivo I</option>
                        <option>Técnicas de Intervención Clínica II</option>

                    </select>

                    <label class="block text-sm font-semibold text-gray-700">Categoría</label>
                    <select wire:model="categoriaLibro"
                        class="{{ $inputClass }} @error('categoriaLibro') border-red-500 focus:ring-red-500 @enderror">
                        <option value="">Seleccione una categoría</option>
                        @foreach ($categorias as $cat)
                            <option value="{{ $cat }}">{{ $cat }}</option>
                        @endforeach
                    </select>

                    <label class="block text-sm font-semibold text-gray-700">Descripción</label>
                    <textarea wire:model="descripcionLibro" rows="4"
                        class="{{ $inputClass }} @error('descripcionLibro') border-red-500 focus:ring-red-500 @enderror"></textarea>

                    <label class="block text-sm font-semibold text-gray-700">Estado</label>
                    <select wire:model="estadoLibro"
                        class="{{ $inputClass }} @error('estadoLibro') border-red-500 focus:ring-red-500 @enderror">
                        <option value="">Seleccione</option>
                        <option value="publicado">Publicar Libro</option>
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
                            class="{{ $inputClass }} @error('portadaLibro') border-red-500 focus:ring-red-500 @enderror">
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
