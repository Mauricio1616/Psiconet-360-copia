<div class="max-w-5xl mx-auto sm:px-6">

    @include('components.alert')
    @include('livewire.estudiante.perfil.comentario')

    <div class="w-full mt-10">

        {{-- TARJETA DE PERFIL AMPLIA --}}
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden relative w-full">

            {{-- PORTADA --}}
            <div class="h-60 w-full relative">
                <img src="https://i.ibb.co/Y7ZJxHQM/portada.png" alt="Portada" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-b from-transparent via-black/20 to-black/50"></div>
            </div>
            {{-- FOTO PERFIL --}}
            <div
                class="relative z-10 -mt-16 mx-auto w-32 h-32 sm:w-28 sm:h-28 rounded-full overflow-hidden border-4 border-white shadow-2xl">

                {{-- Imagen --}}
                @if ($profile_photo)
                    <img src="{{ $profile_photo->temporaryUrl() }}" alt="Foto perfil" class="w-full h-full object-cover">
                @elseif(Auth::user()->profile_photo_path)
                    <img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}" alt="Foto perfil"
                        class="w-full h-full object-cover">
                @else
                    <img src="https://i.ibb.co/WNXVHhT9/perfil1.png" alt="Perfil" class="w-full h-full object-cover">
                @endif

                {{-- Botón de cámara dentro del círculo --}}
                @if ($editMode)
                    <label for="profile_photo"
                        class="absolute inset-0 flex items-center justify-center bg-black/30 hover:bg-black/50 cursor-pointer rounded-full transition">
                        <i class="fas fa-camera text-white text-xl"></i>
                    </label>
                    <input id="profile_photo" type="file" class="hidden" wire:model="profile_photo" accept="image/*">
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
                              w-full sm:w-auto"
                            readonly disabled>
                        <input type="text" wire:model.defer="apellido"
                            class="border rounded-xl px-3 py-1
                              focus:ring-indigo-500 focus:border-indigo-500
                              w-full sm:w-auto"
                            readonly disabled>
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
                              focus:ring-indigo-500 focus:border-indigo-500"
                            readonly disabled>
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
        <div class="mt-5 space-y-3 sm:px-0 ">
            <h3 class="text-xl font-bold text-indigo-800 mb-4">Mis publicaciones</h3>

            @if ($publicaciones->count())
                @foreach ($publicaciones as $publicacion)
                    <div class="max-w-xl mx-auto bg-white sm:rounded-2xl shadow-md p-4 flex flex-col space-y-3">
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

                          <div
                            class="flex justify-around items-center py-4 bg-white border-t border-gray-200 rounded-b-lg">
                            <!-- Me gusta -->
                            <button wire:click="reaccionar({{ $publicacion->id }}, 'like')"
                                class="flex-1 flex justify-center items-center space-x-2 text-gray-600 hover:text-c-pri text-lg py-3
                                    {{ $publicacion->reacciones->where('tipo', 'like')->where('user_id', auth()->id())->count()? 'text-red-500 font-bold': '' }}">
                                <i class="fa-solid fa-heart fa-lg"></i>
                                <span class="text-base">{{ $publicacion->reacciones->where('tipo', 'like')->count() }} Me
                                    gusta</span>
                            </button>

                            <!-- Comentar -->
                            <button wire:click="abrirModalComentario({{ $publicacion->id }})"
                                class="flex-1 flex justify-center items-center space-x-2 text-gray-600 hover:text-c-pri text-lg py-3
                                   {{ $publicacion->reacciones->where('tipo', 'comment')->where('user_id', auth()->id())->count()? 'text-blue-500 font-bold': '' }}">
                                <i class="fa-solid fa-comment fa-lg"></i>
                                <span
                                    class="text-base">{{ $publicacion->comentarios->where('contenido', '!=', null)->count() }}
                                    Comentar</span>
                            </button>

                            <!-- Reportar -->
                            <button wire:click="reportar({{ $publicacion->id }})"
                                class="flex-1 flex justify-center items-center space-x-2 text-gray-600 hover:text-c-pri text-lg py-3">
                                <i class="fa-solid fa-flag fa-lg"></i>
                                <span class="text-base">Reportar</span>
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
