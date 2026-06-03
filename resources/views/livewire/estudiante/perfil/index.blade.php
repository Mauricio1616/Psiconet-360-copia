<div class="max-w-5xl mx-auto sm:px-6">

    @include('components.alert')
    @include('livewire.estudiante.perfil.comentario')
    @include('livewire.estudiante.feed.delete')

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mt-4">
            <strong class="font-bold">¡Error de validación!</strong>
            <ul class="list-disc pl-5 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="w-full mt-4 sm:mt-10">

        {{-- TARJETA DE PERFIL AMPLIA (HEADER) --}}
        <div class="bg-white rounded-b-2xl sm:rounded-2xl shadow-sm border sm:border-gray-200 overflow-hidden relative w-full mb-6">

            {{-- PORTADA --}}
            <div class="h-48 sm:h-80 w-full relative bg-gray-200">
                <img src="https://i.ibb.co/Y7ZJxHQM/portada.png" alt="Portada" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-b from-transparent via-transparent to-black/30"></div>
            </div>

            {{-- PERFIL INFO --}}
            <div class="px-4 sm:px-8 pb-6">
                <div class="flex flex-col sm:flex-row sm:items-end -mt-16 sm:-mt-20 mb-4 gap-4">
                    {{-- FOTO PERFIL --}}
                    <div class="relative inline-block mx-auto sm:mx-0">
                        <div class="w-32 h-32 sm:w-40 sm:h-40 rounded-full overflow-hidden border-4 border-white shadow-md bg-white">
                            @if ($profile_photo)
                                <img src="{{ $profile_photo->temporaryUrl() }}" alt="Foto perfil" class="w-full h-full object-cover">
                            @elseif(Auth::user()->profile_photo_path)
                                <img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}" alt="Foto perfil" class="w-full h-full object-cover">
                            @else
                                <img src="https://i.ibb.co/WNXVHhT9/perfil1.png" alt="Perfil" class="w-full h-full object-cover">
                            @endif

                            @if ($editMode)
                                <label for="profile_photo" class="absolute inset-0 flex items-center justify-center bg-black/40 hover:bg-black/60 cursor-pointer rounded-full transition z-10">
                                    <i class="fas fa-camera text-white text-2xl"></i>
                                </label>
                                <input id="profile_photo" type="file" class="hidden" wire:model="profile_photo" accept="image/*">
                            @endif
                        </div>
                    </div>

                    {{-- INFO PRINCIPAL Y BOTÓN EDITAR --}}
                    <div class="flex-1 flex flex-col sm:flex-row justify-between items-center sm:items-end pb-2">
                        <div class="text-center sm:text-left mb-4 sm:mb-0">
                            @if(!$editMode)
                                <h1 class="text-3xl font-bold text-gray-900">{{ Auth::user()->name }} {{ Auth::user()->apellido }}</h1>
                                <p class="text-[15px] font-medium text-gray-500 mt-1">Estudiante</p>
                            @else
                                <div class="flex flex-col mt-2 w-full gap-2">
                                    <div class="flex flex-col sm:flex-row gap-2">
                                        <div class="w-full sm:w-auto">
                                            <input type="text" wire:model="name" disabled class="border border-gray-300 rounded-lg px-3 py-1.5 focus:ring-indigo-500 focus:border-indigo-500 w-full text-lg font-semibold" placeholder="Nombre">
                                            @error('name') <span class="text-red-500 text-xs block">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="w-full sm:w-auto">
                                            <input type="text" wire:model="apellido" disabled class="border border-gray-300 rounded-lg px-3 py-1.5 focus:ring-indigo-500 focus:border-indigo-500 w-full text-lg font-semibold" placeholder="Apellido">
                                            @error('apellido') <span class="text-red-500 text-xs block">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                        
                        <div class="flex gap-2">
                            <button wire:click="$toggle('editMode')" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold px-4 py-2 rounded-lg transition flex items-center gap-2">
                                @if($editMode)
                                    <i class="fa-solid fa-times"></i> Cancelar
                                @else
                                    <i class="fa-solid fa-pen"></i> Editar perfil
                                @endif
                            </button>
                            @if($editMode)
                            <button wire:click="save" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg transition flex items-center gap-2 shadow-sm">
                                <i class="fa-solid fa-save"></i> Guardar
                            </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- CONTENIDO PERFIL (2 COLUMNAS) --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            {{-- COLUMNA IZQUIERDA: Detalles --}}
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Detalles</h2>
                    
                    <div class="space-y-4 text-[15px] text-gray-700">
                        {{-- Email --}}
                        <div class="flex flex-col">
                            <div class="flex items-center gap-3">
                                <i class="fa-solid fa-envelope text-gray-400 text-xl w-6 text-center"></i>
                                @if(!$editMode)
                                    <span class="break-all">{{ Auth::user()->email }}</span>
                                @else
                                    <div class="w-full">
                                        <input type="email" wire:model="email" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 focus:ring-indigo-500 focus:border-indigo-500">
                                        @error('email') <span class="text-red-500 text-xs block">{{ $message }}</span> @enderror
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Whatsapp --}}
                        <div class="flex flex-col">
                            <div class="flex items-center gap-3">
                                <i class="fa-brands fa-whatsapp text-gray-400 text-xl w-6 text-center"></i>
                                @if(!$editMode)
                                    <span>{{ Auth::user()->numWhatsapp ?: 'No especificado' }}</span>
                                @else
                                    <div class="w-full">
                                        <input type="text" wire:model="numWhatsapp" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 focus:ring-indigo-500 focus:border-indigo-500">
                                        @error('numWhatsapp') <span class="text-red-500 text-xs block">{{ $message }}</span> @enderror
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Registro Universitario --}}
                        <div class="flex flex-col">
                            <div class="flex items-center gap-3">
                                <i class="fa-solid fa-id-card text-gray-400 text-xl w-6 text-center"></i>
                                @if(!$editMode)
                                    <span>Registro: {{ Auth::user()->registroUniversitario ?: 'No especificado' }}</span>
                                @else
                                    <input type="text" wire:model="registroUniversitario" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 bg-gray-100 cursor-not-allowed" readonly disabled>
                                @endif
                            </div>
                        </div>

                        {{-- Número de CI --}}
                        <div class="flex flex-col">
                            <div class="flex items-center gap-3">
                                <i class="fa-solid fa-address-card text-gray-400 text-xl w-6 text-center"></i>
                                @if(!$editMode)
                                    <span>CI: {{ Auth::user()->numeroCi ?: 'No especificado' }}</span>
                                @else
                                    <input type="text" wire:model="numeroCi" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 bg-gray-100 cursor-not-allowed" readonly disabled>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- COLUMNA DERECHA: Publicaciones --}}
            <div class="lg:col-span-2 space-y-4">
                
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-4 flex items-center justify-between">
                    <h3 class="text-xl font-bold text-gray-900">Publicaciones</h3>
                </div>

                @if ($publicaciones->count())
                    @foreach ($publicaciones as $publicacion)
                        <!-- Unified Facebook-like Card -->
                        <div class="bg-white sm:rounded-xl shadow-sm sm:border sm:border-gray-200 mb-4 overflow-hidden relative">
                            {{-- Opciones (solo dueño) --}}
                            @auth
                                @if ($publicacion->user_id === auth()->id())
                                    <div x-data="{ open: false }" @click.outside="open = false" class="absolute top-4 right-4 z-10">
                                        <button @click="open = !open" class="w-8 h-8 flex items-center justify-center rounded-full text-gray-500 hover:bg-gray-100 transition">
                                            <i class="fa-solid fa-ellipsis"></i>
                                        </button>
                                        <div x-show="open" x-transition style="display: none;" class="absolute right-0 mt-1 w-40 bg-white border border-gray-200 rounded-lg shadow-lg">
                                            <button wire:click="togglePin({{ $publicacion->id }})" class="block w-full text-left text-sm text-gray-700 px-4 py-2 hover:bg-gray-50 rounded-t-lg font-medium">
                                                <i class="fa-solid fa-thumbtack mr-2"></i> 
                                                {{ $publicacion->is_pinned ? 'Desanclar' : 'Anclar publicación' }}
                                            </button>
                                            <button @click="$dispatch('confirm-delete', { id: {{ $publicacion->id }} })" class="block w-full text-left text-sm text-red-600 px-4 py-2 hover:bg-red-50 rounded-b-lg font-medium border-t border-gray-100">
                                                <i class="fa-solid fa-trash mr-2"></i> Eliminar
                                            </button>
                                        </div>
                                    </div>
                                @endif
                            @endauth

                            {{-- Header --}}
                            <div class="px-4 pt-4 pb-2 flex items-center space-x-3">
                                {{-- Avatar --}}
                                <div class="h-10 w-10 rounded-full overflow-hidden bg-gray-100 flex-shrink-0 border border-gray-200">
                                    @if ($publicacion->institucion)
                                        @if ($publicacion->institucion->profile_photo_path)
                                            <img src="{{ asset('storage/' . $publicacion->institucion->profile_photo_path) }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center bg-indigo-100 text-indigo-500 font-bold">
                                                {{ strtoupper(substr($publicacion->institucion->nombre, 0, 1)) }}
                                            </div>
                                        @endif
                                    @else
                                        @if ($publicacion->user->profile_photo_path)
                                            <img src="{{ asset('storage/' . $publicacion->user->profile_photo_path) }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center bg-gray-200 text-gray-600 font-bold">
                                                {{ strtoupper(substr($publicacion->user->name ?? 'A', 0, 1)) }}
                                            </div>
                                        @endif
                                    @endif
                                </div>

                                {{-- Info --}}
                                <div class="flex flex-col">
                                    <a href="#" class="text-[15px] font-semibold text-gray-900 hover:underline">
                                        @if ($publicacion->institucion)
                                            {{ $publicacion->institucion->nombre }}
                                        @else
                                            {{ $publicacion->user->name }} {{ $publicacion->user->apellido }}
                                        @endif
                                    </a>
                                    <div class="flex items-center text-[13px] text-gray-500">
                                        <span class="hover:underline cursor-pointer">{{ $publicacion->created_at->diffForHumans() }}</span>
                                        <span class="mx-1">&middot;</span>
                                        <i class="fa-solid fa-earth-americas text-[11px]"></i>
                                        @if($publicacion->is_pinned)
                                            <span class="mx-1">&middot;</span>
                                            <i class="fa-solid fa-thumbtack text-[11px] text-gray-500" title="Publicación anclada"></i>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            {{-- Contenido --}}
                            @if($publicacion->contenidoPost)
                                <div class="px-4 pb-3 text-[15px] text-gray-800 whitespace-pre-line break-words">
                                    {!! preg_replace(
                                        '/(https?:\/\/[^\s]+)/',
                                        '<a href="$1" target="_blank" class="text-blue-600 hover:underline">$1</a>',
                                        e($publicacion->contenidoPost),
                                    ) !!}
                                </div>
                            @endif

                            {{-- Imágenes --}}
                            <div wire:click="abrirModalComentario({{ $publicacion->id }})">
                                <x-post-images :imagenes="$publicacion->imagenes" />
                            </div>

                            {{-- Footer Stats --}}
                            <div class="px-4 py-2.5 mx-4 flex items-center justify-between text-gray-500 text-[14px] border-b border-gray-200">
                                <div class="flex items-center space-x-1.5 cursor-pointer hover:underline">
                                    <div class="bg-red-500 rounded-full flex items-center justify-center w-5 h-5">
                                        <i class="fa-solid fa-heart text-white text-[10px]"></i>
                                    </div>
                                    <span>{{ $publicacion->reacciones->where('tipo', 'like')->count() }}</span>
                                </div>
                                <div class="flex space-x-3">
                                    <span class="hover:underline cursor-pointer" wire:click="abrirModalComentario({{ $publicacion->id }})">
                                        {{ $publicacion->comentarios->where('contenido', '!=', null)->count() }} comentarios
                                    </span>
                                </div>
                            </div>

                            {{-- Action Buttons --}}
                            <div class="px-2 py-1 flex items-center justify-between">
                                <button wire:click="reaccionar({{ $publicacion->id }}, 'like')"
                                    class="flex-1 flex items-center justify-center space-x-2 py-2 mx-1 text-gray-600 hover:bg-gray-100 rounded-md font-semibold text-[15px] transition
                                    {{ $publicacion->reacciones->contains(fn($r) => $r->tipo === 'like' && $r->user_id === auth()->id()) ? 'text-red-500' : '' }}">
                                    <i class="fa-{{ $publicacion->reacciones->contains(fn($r) => $r->tipo === 'like' && $r->user_id === auth()->id()) ? 'solid' : 'regular' }} fa-heart text-[20px]"></i>
                                    <span>Me encanta</span>
                                </button>

                                <button wire:click="abrirModalComentario({{ $publicacion->id }})"
                                    class="flex-1 flex items-center justify-center space-x-2 py-2 mx-1 text-gray-600 hover:bg-gray-100 rounded-md font-semibold text-[15px] transition">
                                    <i class="fa-regular fa-comment text-[20px]"></i>
                                    <span>Comentar</span>
                                </button>

                                <button @click="$dispatch('abrir-reporte', { id: {{ $publicacion->id }} })"
                                    class="flex-1 flex items-center justify-center space-x-2 py-2 mx-1 text-gray-600 hover:bg-gray-100 rounded-md font-semibold text-[15px] transition">
                                    <i class="fa-regular fa-flag text-[20px]"></i>
                                    <span>Reportar</span>
                                </button>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center">
                        <i class="fa-solid fa-images text-gray-300 text-4xl mb-3"></i>
                        <h3 class="text-lg font-bold text-gray-900 mb-1">Sin publicaciones</h3>
                        <p class="text-gray-500">Aún no has realizado ninguna publicación.</p>
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>
