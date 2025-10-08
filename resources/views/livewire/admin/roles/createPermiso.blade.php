@if ($openModalPermiso)
    <div class="fixed inset-0 bg-black bg-opacity-40 backdrop-blur-sm flex items-center justify-center z-50">
        <div class="bg-white w-96 p-6 rounded-2xl shadow-xl border border-gray-200">
            <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <i class="fa-solid fa-key text-blue-600"></i>
                {{ $roleId ? 'Editar Permiso' : 'Nuevo Permiso' }}
            </h2>

            <form wire:submit.prevent="savePermiso" class="space-y-4">
                <!-- Nombre del permiso -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Nombre del Permiso
                    </label>
                    <input type="text" wire:model="name"
                        class="w-full border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 rounded-lg px-3 py-2 text-gray-800 placeholder-gray-400"
                        placeholder="Ej: gestionar usuarios">
                    @error('name')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Descripción -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Descripción
                    </label>
                    <textarea wire:model="description"
                        class="w-full border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 rounded-lg px-3 py-2 text-gray-800 placeholder-gray-400 resize-none"
                        rows="3" placeholder="Describe brevemente el propósito de este permiso..."></textarea>
                    @error('description')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Botones -->
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="$set('openModalPermiso', false)"
                        class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                        <i class="fa-solid fa-xmark"></i> Cancelar
                    </button>
                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        <i class="fa-solid fa-floppy-disk"></i> Guardar
                    </button>
                </div>
            </form>

        </div>
    </div>
@endif
