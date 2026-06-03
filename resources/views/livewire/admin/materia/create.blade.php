<!-- Modal -->
@if ($openModal)
    <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
        <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-lg">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">
                {{ $materia_id ? 'Editar Materia' : 'Registrar Materia' }}
            </h2>

            <form wire:submit.prevent="create">
                <div class="mb-4">
                    <label class="block text-gray-700">Nombre</label>
                    <input type="text" wire:model="nombre"
                        class="w-full border rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @error('nombre') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Sigla</label>
                    <input type="text" wire:model="codigo"
                        class="w-full border rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @error('codigo') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Plan</label>
                    <select wire:model="plan"
                        class="w-full border rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Seleccione un plan</option>
                        <option value="PLAN 148-1(ANTIGUO)">PLAN 148-1(ANTIGUO)</option>
                        <option value="PLAN 148-2(NUEVO)">PLAN 148-2(NUEVO)</option>
                    </select>
                    @error('plan') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Horas</label>
                    <input type="number" wire:model="horas"
                        class="w-full border rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500"
                        placeholder="Ej: 80">
                    @error('horas') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Turno</label>
                    <select wire:model="turno"
                        class="w-full border rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Seleccione un turno</option>
                        <option value="Mañana">Mañana</option>
                        <option value="Tarde">Tarde</option>
                        <option value="Noche">Noche</option>
                    </select>
                    @error('turno') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Grupo</label>
                    <select wire:model="grupo"
                        class="w-full border rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Seleccione un grupo</option>
                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="C">C</option>
                        <option value="D">D</option>
                        <option value="E">E</option>
                    </select>
                    @error('grupo') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 mb-2 font-semibold">Semestre</label>

                    <select wire:model="semestre"
                        class="w-full border rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">

                        <option value="">Seleccione un semestre</option>

                        <option value="1">Primer Semestre</option>
                        <option value="2">Segundo Semestre</option>
                        <option value="3">Tercer Semestre</option>
                        <option value="4">Cuarto Semestre</option>
                        <option value="5">Quinto Semestre</option>
                        <option value="6">Sexto Semestre</option>
                        <option value="7">Séptimo Semestre</option>
                        <option value="8">Octavo Semestre</option>
                        <option value="9">Noveno Semestre</option>
                        <option value="10">Décimo Semestre</option>

                        {{-- Opciones especiales --}}
                        <option value="11">Electivas</option>
                        <option value="12">Talleres</option>
                    </select>

                    @error('semestre')
                        <span class="text-red-600 text-sm">{{ $message }}</span>
                    @enderror
                </div>


                <div class="mb-4">
                    <label class="flex items-center">
                        <input type="checkbox" wire:model="estado"
                            class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 mr-2">
                        <span class="text-gray-700">Materia Activa</span>
                    </label>
                    @error('estado') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" wire:click="$set('openModal', false)"
                        class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 transition">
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