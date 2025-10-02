<div class="max-w-5xl mx-auto">
    @include('components.alert')
    {{-- 📸 PORTADA CON PERFIL CENTRADO --}}
    <div class="relative h-64 w-full rounded-t-3xl overflow-hidden shadow-xl bg-gray-100">

        {{-- Imagen de portada --}}
        <img src="https://images.unsplash.com/photo-1503264116251-35a269479413?auto=format&fit=crop&w=1400&q=80"
            alt="Portada" class="w-full h-full object-cover">

        {{-- Overlay suave --}}
        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-black/20 to-black/50"></div>

        {{-- 🎯 CONTENEDOR CENTRAL --}}
        <div class="absolute inset-0 flex flex-col items-center justify-center text-white text-center px-6">

            {{-- 📷 CÍRCULO DE PERFIL --}}
            <div
                class="w-50 h-50 rounded-full overflow-hidden border-[5px] border-white shadow-2xl mb-4 transition-transform duration-300 hover:scale-180">
                @if ($profile_photo)
                    <img src="{{ $profile_photo->temporaryUrl() }}" alt="Foto perfil" class="w-full h-full object-cover">
                @elseif(Auth::user()->profile_photo_path)
                    <img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}" alt="Foto perfil"
                        class="w-full h-full object-cover">
                @else
                    {{-- Foto fake de ejemplo --}}
                    <img src="https://i.pravatar.cc/320?u={{ Auth::id() }}" alt="Perfil"
                        class="w-full h-full object-cover">
                @endif
            </div>

            {{-- 👤 NOMBRE FAKE --}}
            <h2 class="text-2xl font-bold tracking-wide drop-shadow-md">{{ Auth::user()->name }}
                {{ Auth::user()->apellido }}</h2>

            {{-- 📝 DESCRIPCIÓN FAKE --}}
            <p class="text-base opacity-90 drop-shadow-sm mt-1">
                “No dejes de mirar las estrellas con los pies en el suelo.”
            </p>
        </div>

        {{-- 🔄 BOTÓN PARA CAMBIAR FOTO (esquina inferior-derecha del círculo) --}}
        <label for="profile_photo"
            class="absolute bottom-4 right-4 bg-indigo-600 text-white p-3 rounded-full cursor-pointer hover:bg-indigo-700 shadow-lg flex items-center justify-center transition-transform duration-300 hover:scale-110">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3 8l7.89 7.89a2 2 0 002.828 0L21 6m-9-4v4m0 0h4m-4 0H8" />
            </svg>
        </label>
        <input type="file" id="profile_photo" wire:model="profile_photo" class="hidden">
    </div>

    {{-- FORMULARIO DE PERFIL --}}
    <div class="bg-white mt-5 p-6 rounded-2xl shadow-lg">
        <h2 class="text-2xl font-bold text-indigo-800 mb-6 text-center">Mi Perfil</h2>



        <form wire:submit.prevent="save" class="space-y-6">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold mb-1">Nombre</label>
                    <input type="text" wire:model.defer="name"
                        class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @error('name')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label class="block font-semibold mb-1">Apellido</label>
                    <input type="text" wire:model.defer="apellido"
                        class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @error('apellido')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold mb-1">Whatsapp</label>
                    <input type="text" wire:model.defer="numWhatsapp"
                        class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @error('numWhatsapp')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label class="block font-semibold mb-1">Email</label>
                    <input type="email" wire:model.defer="email"
                        class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @error('email')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold mb-1">Registro Universitario</label>
                    <input readonly disabled type="text" wire:model.defer="registroUniversitario"
                        class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @error('registroUniversitario')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label class="block font-semibold mb-1">Número de CI</label>
                    <input type="text" wire:model.defer="numeroCi"
                        class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @error('numeroCi')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            {{-- <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold mb-1">Nueva Contraseña</label>
                    <input type="password" wire:model.defer="password"
                        class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @error('password')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label class="block font-semibold mb-1">Confirmar Contraseña</label>
                    <input type="password" wire:model.defer="password_confirmation"
                        class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
            </div> --}}

            <div class="text-center">
                <button type="submit"
                    class="bg-indigo-600 text-white px-6 py-2 rounded-full hover:bg-indigo-700 transition font-semibold shadow-md">
                    Guardar cambios
                </button>
            </div>
        </form>
    </div>

    {{-- PUBLICACIONES --}}
    <div class="mt-10 space-y-6">
        <h3 class="text-xl font-bold text-indigo-800 mb-4">Mis publicaciones</h3>

        @if ($publicaciones->count())
            @foreach ($publicaciones as $publicacion)
                <div class="bg-white rounded-2xl shadow-md p-4 flex flex-col space-y-2">
                    <div class="flex items-center space-x-4">
                        <div class="w-10 h-10 rounded-full overflow-hidden">
                            @if ($publicacion->user->profile_photo_path)
                                <img src="{{ asset('storage/' . $publicacion->user->profile_photo_path) }}"
                                    alt="Foto de perfil de {{ $publicacion->user->name }}" class="w-full h-full object-cover">
                            @else
                                <img src="https://i.pravatar.cc/150?u={{ $publicacion->user->id }}"
                                    alt="Foto de perfil de {{ $publicacion->user->name }}" class="w-full h-full object-cover">
                            @endif
                        </div>
                        <div>
                            <p class="font-semibold">{{ $publicacion->user->name }}</p>
                            <p class="text-xs text-gray-500">{{ $publicacion->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    <p class="text-gray-700">{{ $publicacion->contenidoPost }}</p>
                    @if ($publicacion->imagenPost)
                        <img src="{{ asset('storage/' . $publicacion->imagenPost) }}"
                            class="w-full rounded-lg object-cover">
                    @endif
                </div>
            @endforeach
        @else
            <div class="bg-white rounded-2xl shadow-md p-4 text-center">
                <p class="text-gray-500">Aún no has realizado ninguna publicación.</p>
            </div>
        @endif
    </div>
    {{-- FIN PUBLICACIONES --}}

</div>
