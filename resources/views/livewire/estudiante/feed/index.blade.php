<div wire:init="loadPosts">
    {{-- Si hay sesión, mostrar alerta --}}
    @include('components.alert')
    @include('livewire.estudiante.feed.create')
    @include('livewire.estudiante.feed.comentario')
    @include('livewire.estudiante.feed.delete')

    <!-- Bienvenida -->
    <div class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="py-6">
                <h1 class="text-3xl font-bold text-gray-900">
                    ¡Bienvenido a Psiconet360, {{ Auth::user()->name }}!
                </h1>
                <p class="mt-2 text-gray-600">
                    Aquí puedes ver las últimas actualizaciones
                </p>
            </div>
        </div>
    </div>

    <!-- Crear publicación -->
    <div class="max-w-3xl mx-auto sm:px-2 lg:px-2 py-4">
        <button wire:click="abrirModal"
            class="w-full bg-white shadow rounded-lg p-4 flex items-center space-x-3 hover:shadow-md transition">
            <div class="h-10 w-10 rounded-full bg-c-pri flex items-center justify-center text-white font-bold">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <span class="text-gray-600">¿Qué estás pensando, {{ Auth::user()->name }}?</span>
        </button>
    </div>

    <!-- Feed -->
    <div class="max-w-3xl mx-auto  sm:px-2 lg:px-2 py-0">
        @if (count($posts))
            <div class="mt-4 space-y-3">
                @foreach ($posts as $post)
                    <!-- Desktop Card -->
                    <div class="hidden sm:block bg-white shadow rounded-lg p-6 relative">
                        <!-- Botón eliminar (arriba a la derecha) -->

                        <!-- Dropdown opciones (desktop) -->
                        @auth
                            @if ($post->user_id === auth()->id())
                                <div x-data="{ dropdownOpen: false }" @click.outside="dropdownOpen = false"
                                    class="absolute top-2 right-4 inline-block text-left z-10">

                                    {{-- Botón 3 puntos --}}
                                    <button @click="dropdownOpen = !dropdownOpen"
                                        class="relative flex items-center justify-center w-10 h-10
               rounded-full bg-transparent text-gray-600
               hover:bg-gray-300 hover:shadow-lg
               transition-all duration-300">
                                        <i class="fa-solid fa-ellipsis-vertical"></i>
                                    </button>

                                    {{-- Menú desplegable --}}
                                    <div :class="dropdownOpen ? 'top-full opacity-100 visible' : 'top-[110%] invisible opacity-0'"
                                        class="absolute right-0 mt-2 w-32 rounded-xl bg-white/90 dark:bg-gray-800/90 backdrop-blur-sm
                        shadow-lg shadow-black/10 dark:shadow-black/30
                        border border-white/20 dark:border-gray-700/30
                        transition-all duration-200 ease-out">

                                        <button @click="$dispatch('confirm-delete', { id: {{ $post->id }} })"
                                            class="block w-full text-left px-3 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg">
                                            Eliminar
                                        </button>
                                    </div>
                                </div>
                            @endif
                        @endauth


                        <div class="flex items-start space-x-3">
                            {{-- Avatar --}}
                            <div
                                class="h-10 w-10 rounded-full overflow-hidden bg-c-pri flex items-center justify-center text-white font-bold">
                                @if ($post->user->profile_photo_path)
                                    <img src="{{ asset('storage/' . $post->user->profile_photo_path) }}"
                                        alt="{{ $post->user->name }}" class="w-full h-full object-cover">
                                @else
                                    {{ Str::upper(Str::substr($post->user->name ?? 'AN', 0, 2)) }}
                                @endif
                            </div>

                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900">
                                    {{ $post->user->name ?? 'Anónimo' }} {{ $post->user->apellido ?? '' }}
                                </p>
                                <p class="text-xs text-gray-500">{{ $post->created_at->diffForHumans() }}</p>

                                <div class="mt-0 text-gray-700 whitespace-pre-line">
                                    {!! preg_replace(
                                        '/(https?:\/\/[^\s]+)/',
                                        '<a href="$1" target="_blank" class="text-blue-600 hover:underline">$1</a>',
                                        e($post->contenidoPost ?? ''),
                                    ) !!}
                                </div>

                                @if ($post->imagenPost)
                                    <div
                                        class="w-full aspect-square overflow-hidden rounded-lg shadow bg-black relative mt-2">
                                        <img src="{{ asset('storage/' . $post->imagenPost) }}" alt="Post"
                                            class="w-full h-full object-contain">
                                    </div>
                                @endif

                                {{-- Botones Desktop --}}
                                <div
                                    class="flex flex-col sm:flex-row w-full mt-2 text-sm text-gray-600 border-t border-gray-200 pt-2 space-y-2 sm:space-y-0 sm:space-x-2">

                                    {{-- Me gusta --}}
                                    <button
                                        class="flex-1 flex items-center justify-center space-x-1 rounded-full px-3 py-2 sm:px-4 sm:py-2 transition {{ $post->reacciones->where('tipo', 'like')->where('user_id', auth()->id())->count()? 'bg-red-500 text-white': 'bg-gray-100 text-gray-700 hover:bg-gray-300' }}"
                                        wire:click="reaccionar({{ $post->id }}, 'like')">
                                        <i class="fa-solid fa-heart"></i>
                                        <span class="text-xs sm:text-sm">
                                            Me gusta ({{ $post->reacciones->where('tipo', 'like')->count() }})
                                        </span>
                                    </button>

                                    {{-- Comentar --}}
                                    <button
                                        class="flex-1 flex items-center justify-center space-x-1 rounded-full px-3 py-2 sm:px-4 sm:py-2 transition {{ $post->reacciones->where('tipo', 'comment')->where('user_id', auth()->id())->count()? 'bg-gray-500 text-white hover:bg-gray-600': 'bg-gray-100 text-gray-700 hover:bg-gray-300' }}"
                                        wire:click="abrirModalComentario({{ $post->id }})">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path
                                                d="M18 10c0 3.866-3.582 7-8 7a8.97 8.97 0 01-4-.923L2 17l.923-4A8.97 8.97 0 012 10c0-3.866 3.582-7 8-7s8 3.134 8 7z" />
                                        </svg>
                                        <span class="text-xs sm:text-sm">
                                            Comentar
                                            ({{ $post->comentarios->where('contenido', '!=', null)->count() }})
                                        </span>
                                    </button>

                                    {{-- Reportar --}}
                                    <button
                                        class="flex-1 flex items-center justify-center space-x-1 rounded-full px-3 py-2 sm:px-4 sm:py-2 transition {{ $post->reacciones->where('tipo', 'report')->where('user_id', auth()->id())->count()? 'bg-gray-500 text-white hover:bg-gray-600': 'bg-gray-100 text-gray-700 hover:bg-gray-300' }}">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path
                                                d="M8.257 3.099c.765-1.36 2.72-1.36 3.485 0l6.518 11.593c.75 1.334-.213 2.992-1.742 2.992H3.48c-1.53 0-2.492-1.658-1.742-2.992L8.257 3.1zM11 14a1 1 0 11-2 0 1 1 0 012 0zm-1-7a1 1 0 00-.993.883L9 8v3a1 1 0 001.993.117L11 11V8a1 1 0 00-1-1z" />
                                        </svg>
                                        <span class="text-xs sm:text-sm">Reportar</span>
                                    </button>
                                    {{-- Compartir --}}
                                    {{-- <button
                                        class="flex-1 flex items-center justify-center space-x-1 rounded-full px-3 py-2 sm:px-4 sm:py-2 transition bg-gray-100 text-gray-700 hover:bg-gray-300"
                                        wire:click="compartir('{{ $post->slug }}')">
                                        <i class="fa-solid fa-share-nodes"></i>
                                        <span class="text-xs sm:text-sm">Compartir</span>
                                    </button> --}}

                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Mobile Card -->
                    <div class="sm:hidden w-full mb-0 bg-white sm:rounded-lg shadow-md">
                        <div class="flex items-center space-x-3 p-3">
                            <!-- Avatar -->
                            <div
                                class="h-10 w-10 rounded-full overflow-hidden bg-c-pri flex items-center justify-center font-bold text-white">
                                @if ($post->user->profile_photo_path)
                                    <img src="{{ asset('storage/' . $post->user->profile_photo_path) }}"
                                        alt="{{ $post->user->name }}" class="w-full h-full object-cover">
                                @else
                                    <span
                                        class="text-darkblue">{{ Str::upper(Str::substr($post->user->name ?? 'AN', 0, 2)) }}</span>
                                @endif
                            </div>

                            <!-- Nombre y fecha -->
                            <div class="flex flex-col">
                                <p class="text-sm font-medium text-gray-900 hover:text-c-pri transition cursor-pointer">
                                    {{ $post->user->name ?? 'Anónimo' }} {{ $post->user->apellido ?? '' }}
                                </p>
                                <p class="text-xs text-gray-500">{{ $post->created_at->diffForHumans() }}</p>
                            </div>
                        </div>

                        @if ($post->contenidoPost)
                            <div class="text-gray-700 whitespace-pre-line px-3 pb-3">
                                {!! preg_replace(
                                    '/(https?:\/\/[^\s]+)/',
                                    '<a href="$1" target="_blank" class="text-blue-600 hover:underline">$1</a>',
                                    e($post->contenidoPost),
                                ) !!}
                            </div>
                        @endif

                        @if ($post->imagenPost)
                            <div class="w-full h-[400px] bg-black relative overflow-hidden">
                                <img src="{{ asset('storage/' . $post->imagenPost) }}" alt="Post"
                                    class="w-full h-full object-cover">
                            </div>
                        @endif

                        {{-- Botones Mobile --}}
                        <div
                            class="flex justify-around items-center py-4 bg-white border-t border-gray-200 rounded-b-lg">
                            <!-- Me gusta -->
                            <button wire:click="reaccionar({{ $post->id }}, 'like')"
                                class="flex-1 flex justify-center items-center space-x-2 text-gray-600 hover:text-c-pri text-lg py-3
        {{ $post->reacciones->where('tipo', 'like')->where('user_id', auth()->id())->count()? 'text-red-500 font-bold': '' }}">
                                <i class="fa-solid fa-heart fa-lg"></i>
                                <span class="text-base">{{ $post->reacciones->where('tipo', 'like')->count() }} Me
                                    gusta</span>
                            </button>

                            <!-- Comentar -->
                            <button wire:click="abrirModalComentario({{ $post->id }})"
                                class="flex-1 flex justify-center items-center space-x-2 text-gray-600 hover:text-c-pri text-lg py-3
        {{ $post->reacciones->where('tipo', 'comment')->where('user_id', auth()->id())->count()? 'text-blue-500 font-bold': '' }}">
                                <i class="fa-solid fa-comment fa-lg"></i>
                                <span
                                    class="text-base">{{ $post->comentarios->where('contenido', '!=', null)->count() }}
                                    Comentar</span>
                            </button>

                            <!-- Reportar -->
                            <button wire:click="reportar({{ $post->id }})"
                                class="flex-1 flex justify-center items-center space-x-2 text-gray-600 hover:text-c-pri text-lg py-3">
                                <i class="fa-solid fa-flag fa-lg"></i>
                                <span class="text-base">Reportar</span>
                            </button>
                            {{-- <a href="{{ route('posts.show', $post->slug) }}">Ver publicación</a> --}}
                        </div>

                    </div>
                @endforeach
            </div>

            {{-- Loading indicator para infinite scroll --}}
            @if ($loading)
                <div class="mt-6 flex justify-center">
                    <div class="w-10 h-10 border-4 border-c-pri border-t-transparent rounded-full animate-spin"></div>
                </div>
            @endif

            @if ($hasMore && !$loading)
                <div id="loadMoreTrigger" class="h-1"></div>
            @endif

            @if (!$hasMore && $readyToLoad)
                <div class="flex justify-center mt-6 py-4">
                    <p class="text-gray-500 text-sm">No hay más publicaciones para mostrar</p>
                </div>
            @endif
        @else
            {{-- Skeleton inicial para Desktop y Mobile --}}
            <div class="mt-6 space-y-6">
                @for ($i = 0; $i < 3; $i++)
                    <!-- Desktop Skeleton -->
                    <div class="hidden sm:block bg-white shadow rounded-lg p-6 animate-pulse">
                        <div class="flex items-start space-x-3">
                            <div class="h-10 w-10 rounded-full bg-gray-300"></div>
                            <div class="flex-1 space-y-2">
                                <div class="h-3 bg-gray-300 rounded w-1/3"></div>
                                <div class="h-2 bg-gray-200 rounded w-1/4"></div>
                                <div class="h-3 bg-gray-200 rounded w-full"></div>
                                <div class="h-3 bg-gray-200 rounded w-5/6"></div>
                                <div class="w-full aspect-square bg-gray-200 rounded-lg"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Mobile Skeleton -->
                    <div class="sm:hidden w-full">
                        <div class="w-full h-[400px] bg-gray-300 rounded-lg animate-pulse mb-2"></div>
                        <div class="flex justify-around items-center py-2 bg-white border-t border-gray-200">
                            <div class="h-4 w-16 bg-gray-300 rounded animate-pulse"></div>
                            <div class="h-4 w-16 bg-gray-300 rounded animate-pulse"></div>
                            <div class="h-4 w-16 bg-gray-300 rounded animate-pulse"></div>
                        </div>
                    </div>
                @endfor
            </div>
        @endif
    </div>


</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let observer;

            function initializeObserver() {
                // Limpiar observer anterior si existe
                if (observer) {
                    observer.disconnect();
                }

                let sentinel = document.getElementById('loadMoreTrigger');
                if (sentinel) {
                    observer = new IntersectionObserver((entries) => {
                        if (entries[0].isIntersecting) {
                            // Disparar evento para cargar más contenido
                            @this.dispatch('load-more');
                        }
                    }, {
                        rootMargin: '200px',
                        threshold: 0.1
                    });
                    observer.observe(sentinel);
                }
            }

            // Inicializar observer
            initializeObserver();

            // Reinicializar observer después de cada actualización de Livewire
            Livewire.hook('morph.updated', () => {
                setTimeout(initializeObserver, 100);
            });

            // Limpiar observer cuando se abandone la página
            window.addEventListener('beforeunload', function() {
                if (observer) {
                    observer.disconnect();
                }
            });
        });



        Livewire.on('copiarEnlace', (url) => {
            if (navigator.share) {
                // Si el navegador soporta la API de compartir (móvil o navegador moderno)
                navigator.share({
                    title: document.title,
                    text: 'Mira este post interesante:',
                    url: url
                });
            } else {
                // Copiar al portapapeles si no hay API de compartir
                navigator.clipboard.writeText(url);
                alert('Enlace copiado al portapapeles: ' + url);
            }
        });
    </script>
@endpush
