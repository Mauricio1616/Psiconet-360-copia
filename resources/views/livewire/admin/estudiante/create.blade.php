<!-- Modal -->
@if ($openModal)
    <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
        <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-lg">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">
                {{ $estudiante_id ? 'Editar Estudiante' : 'Registrar Estudiante' }}
            </h2>

            <form wire:submit.prevent="guardar">
                <div class="mb-4">
                    <label class="block text-gray-700">Nombre</label>
                    <input type="text" wire:model="name"
                        class="w-full border rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Apellido</label>
                    <input type="text" wire:model="apellido"
                        class="w-full border rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @error('apellido') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Email</label>
                    <input type="email" wire:model="email"
                        class="w-full border rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Registro Universitario</label>
                    <input type="text" wire:model="registroUniversitario"
                        class="w-full border rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                        @error('registroUniversitario') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Número de CI</label>
                    <input type="text" wire:model="numeroCi"
                        class="w-full border rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                        @error('numeroCi') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4" x-data="{ showPass: false }">
                    <label class="block text-gray-700">Contraseña 
                        <span class="text-xs text-gray-400 font-normal">
                            {{ $estudiante_id ? '(Dejar en blanco para no cambiar)' : '(Opcional: Por defecto es su C.I.)' }}
                        </span>
                    </label>
                    <div class="relative">
                        <input x-bind:type="showPass ? 'text' : 'password'" wire:model="password"
                            class="w-full border rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <button type="button" x-on:click="showPass = !showPass" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 focus:outline-none focus:text-indigo-500">
                            <i class="fa-solid" x-bind:class="showPass ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                    @error('password') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Estado de Cuenta</label>
                    <select wire:model="estadoCuenta"
                        class="w-full border rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="1">Activo</option>
                        <option value="0">Desactivado</option>
                    </select>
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
