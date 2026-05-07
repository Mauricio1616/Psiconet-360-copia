<div>
    @include('components.alert')
<div class="max-w-7xl mx-auto pb-10 sm:px-6 lg:px-8">
    <!-- Portada y Perfil -->
    <div class="bg-white dark:bg-gray-800 rounded-b-2xl shadow-xl overflow-hidden mb-6">
        <div class="h-64 sm:h-80 bg-gray-200 dark:bg-gray-700 relative">
            @if($institucion->portada_photo_path)
                <img src="{{ asset('storage/' . $institucion->portada_photo_path) }}" class="w-full h-full object-cover" alt="Portada">
            @else
                <div class="w-full h-full bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500"></div>
            @endif
        </div>
        
        <div class="px-6 sm:px-10 pb-6 relative">
            <div class="flex flex-col sm:flex-row sm:items-end -mt-16 sm:-mt-24 mb-4 gap-6">
                <!-- Foto de Perfil -->
                <div class="relative inline-block">
                    @if($institucion->profile_photo_path)
                        <img src="{{ asset('storage/' . $institucion->profile_photo_path) }}" class="w-32 h-32 sm:w-40 sm:h-40 rounded-full border-4 border-white dark:border-gray-800 shadow-xl object-cover bg-white dark:bg-gray-800">
                    @else
                        <div class="w-32 h-32 sm:w-40 sm:h-40 rounded-full border-4 border-white dark:border-gray-800 shadow-xl bg-indigo-100 dark:bg-indigo-900 flex items-center justify-center text-indigo-500 dark:text-indigo-300 font-bold text-5xl">
                            {{ substr($institucion->nombre, 0, 1) }}
                        </div>
                    @endif
                </div>
                
                <!-- Info principal y Botones -->
                <div class="flex-1 flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4 pb-2">
                    <div>
                        <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white">{{ $institucion->nombre }}</h1>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mt-1">
                            {{ $institucion->seguidores()->count() }} seguidores
                        </p>
                    </div>
                    
                    <div class="flex items-center gap-3 w-full sm:w-auto">
                        @auth
                            @if(auth()->user()->id !== $institucion->user_id)
                                <button wire:click="toggleFollow" class="flex-1 sm:flex-none inline-flex justify-center items-center px-4 py-2 border rounded-lg font-semibold text-sm transition shadow-sm {{ $institucion->seguidores()->where('user_id', auth()->id())->exists() ? 'bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 border-transparent hover:bg-gray-300 dark:hover:bg-gray-600' : 'bg-indigo-600 border-transparent text-white hover:bg-indigo-700' }}">
                                    @if($institucion->seguidores()->where('user_id', auth()->id())->exists())
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        Siguiendo
                                    @else
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                        Seguir
                                    @endif
                                </button>
                            @else
                                <a href="{{ route('estudiante.instituciones.edit', $institucion->slug) }}" class="flex-1 sm:flex-none inline-flex justify-center items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg font-semibold text-sm text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition shadow-sm">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                    Editar Perfil
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
            
            @if($institucion->descripcion)
                <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <p class="text-gray-700 dark:text-gray-300">{{ $institucion->descripcion }}</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Feed de la Institución -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Columna Izquierda: Info -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Información</h3>
                <div class="space-y-4">
                    @if($institucion->email)
                    <div class="flex items-center text-sm text-gray-600 dark:text-gray-400">
                        <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        {{ $institucion->email }}
                    </div>
                    @endif
                    @if($institucion->telefono)
                    <div class="flex items-center text-sm text-gray-600 dark:text-gray-400">
                        <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        {{ $institucion->telefono }}
                    </div>
                    @endif
                    <div class="flex items-center text-sm text-gray-600 dark:text-gray-400">
                        <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Creado el {{ $institucion->created_at->format('d M, Y') }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Columna Derecha: Publicaciones -->
        <div class="lg:col-span-2 space-y-6">
            @auth
                @if(auth()->user()->id === $institucion->user_id)
                    <!-- Componente para crear publicación, pasando el institucion_id -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-6">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Crear Publicación</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Publica en nombre de {{ $institucion->nombre }}.</p>
                        <!-- Botón para abrir modal de publicación -->
                        <button wire:click="abrirModal"
                            class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg p-4 flex items-center space-x-3 hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                            <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-500 font-bold">
                                {{ substr($institucion->nombre, 0, 1) }}
                            </div>
                            <span class="text-gray-500 dark:text-gray-400">Escribe algo como {{ $institucion->nombre }}...</span>
                        </button>
                    </div>
                @endif
            @endauth

            <!-- Lista de Publicaciones -->
            @forelse($publicaciones as $post)
                <!-- Aquí se reutiliza la vista de un post del feed, por ahora mockeamos -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-6 relative">
                    {{-- Opciones (solo dueño) --}}
                    @auth
                        @if ($post->user_id === auth()->id())
                            <div x-data="{ open: false }" @click.outside="open = false" class="absolute top-4 right-4 z-10">
                                <button @click="open = !open" class="w-8 h-8 flex items-center justify-center rounded-full text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                                    <i class="fa-solid fa-ellipsis"></i>
                                </button>
                                <div x-show="open" x-transition style="display: none;" class="absolute right-0 mt-1 w-40 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg shadow-lg">
                                    <button wire:click="togglePin({{ $post->id }})" class="block w-full text-left text-sm text-gray-700 dark:text-gray-200 px-4 py-2 hover:bg-gray-50 dark:hover:bg-gray-600 rounded-t-lg font-medium">
                                        <i class="fa-solid fa-thumbtack mr-2"></i> 
                                        {{ $post->is_pinned ? 'Desanclar' : 'Anclar publicación' }}
                                    </button>
                                    <button @click="$dispatch('confirm-delete', { id: {{ $post->id }} })" class="block w-full text-left text-sm text-red-600 px-4 py-2 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-b-lg font-medium border-t border-gray-100 dark:border-gray-600">
                                        <i class="fa-solid fa-trash mr-2"></i> Eliminar
                                    </button>
                                </div>
                            </div>
                        @endif
                    @endauth

                    <div class="flex items-center space-x-3 mb-4">
                        @if($institucion->profile_photo_path)
                            <img src="{{ asset('storage/' . $institucion->profile_photo_path) }}" class="w-10 h-10 rounded-full object-cover">
                        @else
                            <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-500 font-bold">
                                {{ substr($institucion->nombre, 0, 1) }}
                            </div>
                        @endif
                        <div>
                            <h4 class="font-bold text-gray-900 dark:text-white">{{ $institucion->nombre }}</h4>
                            <div class="flex items-center text-xs text-gray-500">
                                <span>{{ $post->created_at->diffForHumans() }}</span>
                                @if($post->is_pinned)
                                    <span class="mx-1">&middot;</span>
                                    <i class="fa-solid fa-thumbtack text-[10px]" title="Publicación anclada"></i>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="text-gray-800 dark:text-gray-200 mb-4 px-4" x-data="{ expanded: false }">
                        @if(mb_strlen($post->contenidoPost) > 300)
                            <span x-show="!expanded">
                                {!! \App\Helpers\HashtagHelper::render(Str::limit($post->contenidoPost, 300, '...')) !!}
                                <button @click="expanded = true" class="text-blue-600 font-semibold hover:underline">Ver más</button>
                            </span>
                            <span x-show="expanded" style="display: none;">
                                {!! \App\Helpers\HashtagHelper::render($post->contenidoPost) !!}
                                <button @click="expanded = false" class="text-blue-600 font-semibold hover:underline">Ver menos</button>
                            </span>
                        @else
                            {!! \App\Helpers\HashtagHelper::render($post->contenidoPost) !!}
                        @endif
                    </div>

                    {{-- Imágenes --}}
                    <div wire:click="abrirModalComentario({{ $post->id }})" class="cursor-pointer">
                        <x-post-images :imagenes="$post->imagenes" />
                    </div>

                    {{-- Footer Stats --}}
                    <div class="px-4 py-2.5 mx-4 flex items-center justify-between text-gray-500 text-[14px] border-b border-gray-200 dark:border-gray-700">
                        <div class="flex items-center space-x-1.5 cursor-pointer hover:underline">
                            <div class="bg-red-500 rounded-full flex items-center justify-center w-5 h-5">
                                <i class="fa-solid fa-heart text-white text-[10px]"></i>
                            </div>
                            <span>{{ $post->reacciones->where('tipo', 'like')->count() }}</span>
                        </div>
                        <div class="flex space-x-3">
                            <span class="hover:underline cursor-pointer" wire:click="abrirModalComentario({{ $post->id }})">
                                {{ $post->comentarios->where('contenido', '!=', null)->count() }} comentarios
                            </span>
                        </div>
                    </div>

                    {{-- Botones de acción --}}
                    <div class="px-4 py-1 flex items-center justify-between">
                        <button wire:click="reaccionar({{ $post->id }}, 'like')"
                            class="flex-1 flex items-center justify-center space-x-2 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition {{ $post->reacciones->where('tipo', 'like')->where('user_id', auth()->id())->count() ? 'text-red-500 font-bold' : 'text-gray-600 dark:text-gray-400' }}">
                            <i class="fa-{{ $post->reacciones->where('tipo', 'like')->where('user_id', auth()->id())->count() ? 'solid' : 'regular' }} fa-heart text-xl"></i>
                            <span class="text-[14px]">Me gusta</span>
                        </button>

                        <button wire:click="abrirModalComentario({{ $post->id }})"
                            class="flex-1 flex items-center justify-center space-x-2 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition text-gray-600 dark:text-gray-400">
                            <i class="fa-regular fa-comment text-xl"></i>
                            <span class="text-[14px]">Comentar</span>
                        </button>
                    </div>
                </div>
            @empty
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-12 text-center">
                    <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2.5 2.5 0 00-2.5-2.5H15"></path></svg>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-1">Sin publicaciones</h3>
                    <p class="text-gray-500 dark:text-gray-400 text-sm">Esta institución aún no ha publicado nada.</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Modales --}}
    @include('livewire.institucion.comentar')

    @if ($openModal)
        @include('livewire.institucion.modal-create-post')
    @endif
</div>
