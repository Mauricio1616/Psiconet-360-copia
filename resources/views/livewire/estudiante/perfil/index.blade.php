<div class="max-w-5xl mx-auto px-4 sm:px-6">

    @include('components.alert')

    <div class="w-full mt-10">

        {{-- TARJETA DE PERFIL AMPLIA --}}
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden relative w-full">

            {{-- PORTADA --}}
            <div class="h-40 w-full relative">
                <img src="https://images.unsplash.com/photo-1503264116251-35a269479413?auto=format&fit=crop&w=1400&q=80"
                    alt="Portada" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-b from-transparent via-black/20 to-black/50"></div>
            </div>

            {{-- FOTO PERFIL --}}
            {{-- FOTO PERFIL – ahora respeta el flujo del documento --}}
            <div
                class="relative z-10 -mt-16 mx-auto w-32 h-32
            sm:w-28 sm:h-28
            rounded-full overflow-hidden
            border-4 border-white shadow-2xl">
                @if ($profile_photo)
                    <img src="{{ $profile_photo->temporaryUrl() }}" alt="Foto perfil" class="w-full h-full object-cover">
                @elseif(Auth::user()->profile_photo_path)
                    <img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}" alt="Foto perfil"
                        class="w-full h-full object-cover">
                @else
                    <img src="https://i.ibb.co/WNXVHhT9/perfil1.png" alt="Perfil" class="w-full h-full object-cover">
                @endif
            </div>

            {{-- BOTÓN EDITAR --}}
            <button wire:click="$toggle('editMode')"
                class="absolute top-4 right-4
                   bg-indigo-600 text-white
                   px-4 py-2 rounded-lg shadow
                   hover:bg-indigo-700 transition
                   text-sm sm:text-xs">
                {{ $editMode ? 'Cancelar' : 'Editar' }}
            </button>

            {{-- CONTENIDO PERFIL --}}
            <div class="pt-20 pb-6 px-4 sm:px-6">

                {{-- NOMBRE --}}
                <div class="text-center mb-6">
                    {{-- Modo lectura --}}
                    <h2 class="text-2xl font-bold text-gray-800 truncate {{ $editMode ? 'hidden' : '' }}">
                        {{ Auth::user()->name }} {{ Auth::user()->apellido }}
                    </h2>

                    {{-- Modo edición --}}
                    <div
                        class="{{ $editMode ? '' : 'hidden' }}
                        flex flex-col sm:flex-row justify-center gap-2">
                        <input type="text" wire:model.defer="name"
                            class="border rounded-xl px-3 py-1
                              focus:ring-indigo-500 focus:border-indigo-500
                              w-full sm:w-auto" readonly disabled>
                        <input type="text" wire:model.defer="apellido"
                            class="border rounded-xl px-3 py-1
                              focus:ring-indigo-500 focus:border-indigo-500
                              w-full sm:w-auto" readonly disabled>
                    </div>
                </div>

                {{-- DATOS --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 text-gray-700">

                    {{-- Email --}}
                    <div>
                        <span class="font-semibold">Email:</span>
                        <span class="ml-1 {{ $editMode ? 'hidden' : '' }} truncate">
                            {{ Auth::user()->email }}
                        </span>
                        <input type="email" wire:model.defer="email"
                            class="{{ $editMode ? '' : 'hidden' }}
                              w-full border rounded-xl px-3 py-1
                              focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    {{-- Whatsapp --}}
                    <div>
                        <span class="font-semibold">Whatsapp:</span>
                        <span class="ml-1 {{ $editMode ? 'hidden' : '' }}">
                            {{ Auth::user()->numWhatsapp }}
                        </span>
                        <input type="text" wire:model.defer="numWhatsapp"
                            class="{{ $editMode ? '' : 'hidden' }}
                              w-full border rounded-xl px-3 py-1
                              focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    {{-- Registro Universitario --}}
                    <div>
                        <span class="font-semibold">Registro Universitario:</span>
                        <span class="ml-1 {{ $editMode ? 'hidden' : '' }}">
                            {{ Auth::user()->registroUniversitario }}
                        </span>
                        <input type="text" wire:model.defer="registroUniversitario"
                            class="{{ $editMode ? '' : 'hidden' }}
                              w-full border rounded-xl px-3 py-1
                              bg-gray-100 cursor-not-allowed"
                            readonly disabled>
                    </div>

                    {{-- Número de CI --}}
                    <div class="sm:col-span-2 lg:col-span-1">
                        <span class="font-semibold">Número de CI:</span>
                        <span class="ml-1 {{ $editMode ? 'hidden' : '' }}">
                            {{ Auth::user()->numeroCi }}
                        </span>
                        <input type="text" wire:model.defer="numeroCi"
                            class="{{ $editMode ? '' : 'hidden' }}
                              w-full border rounded-xl px-3 py-1
                              focus:ring-indigo-500 focus:border-indigo-500" readonly disabled>
                    </div>
                </div>

                {{-- BOTÓN GUARDAR --}}
                <div class="{{ $editMode ? '' : 'hidden' }} text-center mt-6">
                    <button wire:click="save"
                        class="bg-indigo-600 text-white
                           px-6 py-2 rounded-full
                           hover:bg-indigo-700 transition
                           font-semibold shadow-md
                           text-sm sm:text-base">
                        Guardar cambios
                    </button>
                </div>
            </div>
        </div>

        {{-- PUBLICACIONES --}}
        <div class="mt-10 space-y-6 px-2 sm:px-0">
            <h3 class="text-xl font-bold text-indigo-800 mb-4">Mis publicaciones</h3>

            @if ($publicaciones->count())
                @foreach ($publicaciones as $publicacion)
                    <div class="max-w-xl mx-auto bg-white rounded-2xl shadow-md p-4 flex flex-col space-y-3">
                        <!-- Cabecera: perfil -->
                        <div class="flex items-center space-x-3 sm:space-x-4">
                            <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full overflow-hidden">
                                @if ($publicacion->user->profile_photo_path)
                                    <img src="{{ asset('storage/' . $publicacion->user->profile_photo_path) }}"
                                        alt="Foto de perfil" class="w-full h-full object-cover">
                                @else
                                    <img src="https://i.pravatar.cc/150?u={{ $publicacion->user->id }}"
                                        alt="Foto de perfil" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="truncate">
                                <p class="font-semibold truncate">{{ $publicacion->user->name }}</p>
                                <p class="text-xs text-gray-500">{{ $publicacion->created_at->diffForHumans() }}</p>
                            </div>
                        </div>

                        <!-- Contenido -->
                        <p class="text-gray-700 break-words">{{ $publicacion->contenidoPost }}</p>

                        <!-- Imagen cuadrada 1:1 -->
                        @if ($publicacion->imagenPost)
                            <div class="w-full aspect-square rounded-lg overflow-hidden">
                                <img src="{{ asset('storage/' . $publicacion->imagenPost) }}"
                                    class="w-full h-full object-cover">
                            </div>
                        @endif

                        <!-- Botones de interacción -->
                        <div class="flex flex-col sm:flex-row justify-between mt-2 border-t border-gray-200 pt-2 gap-2">
                            <button
                                class="flex-1 flex items-center justify-center gap-2 py-2 rounded-lg hover:bg-gray-100 transition text-sm sm:text-base">
                                <i class="fas fa-thumbs-up"></i> Me gusta
                            </button>
                            <button
                                class="flex-1 flex items-center justify-center gap-2 py-2 rounded-lg hover:bg-gray-100 transition text-sm sm:text-base">
                                <i class="fas fa-comment"></i> Comentar
                            </button>
                            <button
                                class="flex-1 flex items-center justify-center gap-2 py-2 rounded-lg hover:bg-gray-100 transition text-sm sm:text-base">
                                <i class="fas fa-share"></i> Reportar
                            </button>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="bg-white rounded-2xl shadow-md p-4 text-center">
                    <p class="text-gray-500">Aún no has realizado ninguna publicación.</p>
                </div>
            @endif
        </div>

    </div>
</div>
