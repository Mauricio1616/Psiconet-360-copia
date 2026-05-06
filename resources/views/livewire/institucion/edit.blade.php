<div class="max-w-4xl mx-auto py-10 sm:px-6 lg:px-8">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden">
        <div class="px-6 py-8 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Editar Perfil Institucional</h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Actualiza la informaciÃ³n de tu pÃ¡gina.</p>
        </div>

        <form wire:submit.prevent="update" class="p-6 space-y-6">
            <!-- Nombre -->
            <div>
                <label for="nombre" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nombre de la Institución</label>
                <input type="text" wire:model.defer="nombre" id="nombre" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm" placeholder="Ej. Universidad Mayor de San SimÃ³n">
                @error('nombre') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- DescripciÃ³n -->
            <div>
                <label for="descripcion" class="block text-sm font-medium text-gray-700 dark:text-gray-300">DescripciÃ³n</label>
                <textarea wire:model.defer="descripcion" id="descripcion" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm" placeholder="Escribe algo sobre la instituciÃ³n..."></textarea>
                @error('descripcion') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Correo Electrónico (Opcional)</label>
                    <input type="email" wire:model.defer="email" id="email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">
                    @error('email') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <!-- Teléfono -->
                <div>
                    <label for="telefono" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Teléfono/Whatsapp (Opcional)</label>
                    <input type="text" wire:model.defer="telefono" id="telefono" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">
                    @error('telefono') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Fotos -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-gray-200 dark:border-gray-700">
                <!-- Foto de Perfil -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Foto de Perfil</label>
                    <div class="mt-2 flex items-center gap-x-3">
                        @if ($profile_photo)
                            <img src="{{ $profile_photo->temporaryUrl() }}" class="h-16 w-16 rounded-full object-cover border border-gray-300">
                        @elseif($institucion->profile_photo_path)
                            <img src="{{ asset('storage/' . $institucion->profile_photo_path) }}" class="h-16 w-16 rounded-full object-cover border border-gray-300">
                        @else
                            <div class="h-16 w-16 rounded-full bg-gray-200 dark:bg-gray-600 flex items-center justify-center">
                                <svg class="h-8 w-8 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                            </div>
                        @endif
                        <label for="profile_photo" class="rounded-md bg-white dark:bg-gray-700 px-3 py-2 text-sm font-semibold text-gray-900 dark:text-white shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 hover:bg-gray-50 dark:hover:bg-gray-600 cursor-pointer">
                            <span>Cambiar</span>
                            <input type="file" wire:model="profile_photo" id="profile_photo" class="sr-only" accept="image/*">
                        </label>
                    </div>
                    @error('profile_photo') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <!-- Foto de Portada -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Foto de Portada</label>
                    <div class="mt-2">
                        @if ($portada_photo)
                            <img src="{{ $portada_photo->temporaryUrl() }}" class="h-24 w-full object-cover rounded-lg border border-gray-300 mb-2">
                        @elseif($institucion->portada_photo_path)
                            <img src="{{ asset('storage/' . $institucion->portada_photo_path) }}" class="h-24 w-full object-cover rounded-lg border border-gray-300 mb-2">
                        @else
                            <div class="h-24 w-full bg-gray-200 dark:bg-gray-600 rounded-lg flex items-center justify-center mb-2">
                                <span class="text-gray-400 text-sm">Sin portada</span>
                            </div>
                        @endif
                        <label for="portada_photo" class="rounded-md bg-white dark:bg-gray-700 px-3 py-2 text-sm font-semibold text-gray-900 dark:text-white shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 hover:bg-gray-50 dark:hover:bg-gray-600 cursor-pointer inline-block">
                            <span>Subir Portada</span>
                            <input type="file" wire:model="portada_photo" id="portada_photo" class="sr-only" accept="image/*">
                        </label>
                    </div>
                    @error('portada_photo') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Actions -->
            <div class="pt-6 flex justify-end gap-3 border-t border-gray-200 dark:border-gray-700">
                <a href="{{ route('estudiante.instituciones.show', $institucion->slug) }}" class="rounded-md bg-white dark:bg-gray-700 px-4 py-2 text-sm font-semibold text-gray-900 dark:text-white shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 hover:bg-gray-50 dark:hover:bg-gray-600">
                    Cancelar
                </a>
                <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 flex items-center">
                    <span wire:loading.remove wire:target="update">Guardar Cambios</span>
                    <span wire:loading wire:target="update">Guardando...</span>
                </button>
            </div>
        </form>
    </div>
</div>
