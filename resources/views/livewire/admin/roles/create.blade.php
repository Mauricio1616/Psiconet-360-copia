@if ($openModal)
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="bg-white w-full max-w-3xl p-8 rounded-xl shadow-2xl overflow-hidden">
            <!-- Header -->
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">{{ $roleId ? 'Editar Rol' : 'Nuevo Rol' }}</h2>
                <button type="button" wire:click="$set('openModal', false)"
                    class="text-gray-500 hover:text-gray-700 transition">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>

            <form wire:submit.prevent="save" class="space-y-6">
                <!-- Nombre del Rol -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nombre del Rol</label>
                    <input type="text" wire:model="name"
                        class="w-full border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 rounded-lg px-4 py-3 text-gray-800"
                        placeholder="Ej: Administrador">
                    @error('name')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Lista de Permisos -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Permisos</label>
                    <div class="flex flex-col gap-2 max-h-80 overflow-y-auto p-3 border rounded-lg bg-gray-50">
                        @foreach ($permissions as $perm)
                            <label
                                class="flex items-start gap-3 p-3 border border-gray-200 rounded-lg shadow-sm hover:shadow-md hover:bg-white transition cursor-pointer w-full">
                                <input type="checkbox" wire:model="selectedPermissions" value="{{ $perm->name }}"
                                    class="mt-1 h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                <div class="flex flex-col">
                                    <span class="font-semibold text-gray-800">{{ $perm->name }}</span>
                                    @if ($perm->description)
                                        <span class="text-gray-500 text-sm">{{ $perm->description }}</span>
                                    @endif
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>



                <!-- Botones -->
                <div class="flex justify-end space-x-3 mt-4">
                    <button type="button" wire:click="$set('openModal', false)"
                        class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition flex items-center gap-2">
                        <i class="fa-solid fa-xmark"></i> Cancelar
                    </button>
                    <button type="submit"
                        class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i> Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif
