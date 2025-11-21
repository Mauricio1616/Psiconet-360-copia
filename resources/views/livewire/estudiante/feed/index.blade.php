<div wire:init="loadPosts">
    {{-- Si hay sesión, mostrar alerta --}}
    @include('components.alert')
    @include('livewire.estudiante.feed.create')
    @include('livewire.estudiante.feed.comentario')
    @include('livewire.estudiante.feed.delete')
    @include('components.report-modal')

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
    <div class="max-w-3xl mx-auto px-0 sm:px-0 lg:px-0 py-0">
        @if (count($posts))
            <div class="mt-4 space-y-3">
                @foreach ($posts as $post)
                    <!-- Desktop Card -->
                    <div
                        class="hidden sm:block bg-white border border-gray-300 rounded-xl px-6 py-4 relative overflow-hidden">
                        {{-- Opciones (solo dueño) --}}
                        @auth
                            @if ($post->user_id === auth()->id())
                                <div x-data="{ open: false }" @click.outside="open = false"
                                    class="absolute top-2 right-6 z-10">
                                    {{-- Botón 3 puntos --}}
                                    <button @click="open = !open"
                                        class="w-8 h-8 flex items-center justify-center rounded-full text-gray-600 hover:bg-gray-200">
                                        <i class="fa-solid fa-ellipsis-vertical"></i>
                                    </button>

                                    {{-- Menú --}}
                                    <div x-show="open" x-transition
                                        class="absolute right-0 mt-1 w-28 bg-white border border-gray-300 rounded-lg shadow-sm">
                                        <button @click="$dispatch('confirm-delete', { id: {{ $post->id }} })"
                                            class="block w-full text-left text-sm text-red-600 px-3 py-1.5 hover:bg-red-50">
                                            Eliminar
                                        </button>
                                    </div>
                                </div>
                            @endif
                        @endauth

                        <div class="flex space-x-3">
                            {{-- Avatar --}}
                            <div
                                class="h-10 w-10 rounded-full overflow-hidden bg-gray-400 flex items-center justify-center text-white flex-shrink-0">
                                @if ($post->user->profile_photo_path)
                                    <img src="{{ asset('storage/' . $post->user->profile_photo_path) }}"
                                        class="w-full h-full object-cover">
                                @else
                                    {{ strtoupper(substr($post->user->name ?? 'AN', 0, 2)) }}
                                @endif
                            </div>

                            <div class="flex-1 min-w-0">
                                {{-- Nombre y fecha --}}
                                <p class="text-sm font-semibold text-gray-900">
                                    {{ $post->user->name }} {{ $post->user->apellido }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    {{ $post->created_at->diffForHumans() }}
                                </p>

                                {{-- Contenido --}}
                                <div class="mt-1 text-gray-800 whitespace-pre-line text-sm break-words">
                                    {!! preg_replace(
                                        '/(https?:\/\/[^\s]+)/',
                                        '<a href="$1" target="_blank" class="text-blue-600 underline">$1</a>',
                                        e($post->contenidoPost ?? ''),
                                    ) !!}
                                </div>

                                {{-- Imagen OCUPA TODO EL ANCHO DEL CARD --}}
                                @if ($post->imagenPost)
                                    <div class="my-3 -mx-6">
                                        <div class="image-wrapper relative w-full overflow-hidden"
                                            style="max-height: 700px;">
                                            <img src="{{ asset('storage/' . $post->imagenPost) }}"
                                                class="post-img w-full block" onload="adaptarCard(this)">
                                        </div>
                                    </div>
                                @endif

                                {{-- Botones OCUPAN TODO EL ANCHO --}}
                                <div class="-mx-6 px-6 border-t border-gray-300 mt-2">
                                    <div class="flex items-center justify-around py-2 text-gray-700 text-sm">

                                        {{-- Me gusta --}}
                                        <button
                                            class="flex items-center justify-center space-x-2 py-2 hover:bg-gray-100 flex-1 mx-1 rounded-lg"
                                            wire:click="reaccionar({{ $post->id }}, 'like')">

                                            <i
                                                class="fa-solid fa-heart
                {{ $post->reacciones->contains(fn($r) => $r->tipo === 'like' && $r->user_id === auth()->id()) ? 'text-red-500' : '' }}">
                                            </i>

                                            <span
                                                class="font-bold
                {{ $post->reacciones->contains(fn($r) => $r->tipo === 'like' && $r->user_id === auth()->id()) ? 'text-red-500' : '' }}">
                                                Me gusta ({{ $post->reacciones->where('tipo', 'like')->count() }})
                                            </span>
                                        </button>

                                        {{-- Comentar --}}
                                        <button
                                            class="flex items-center justify-center space-x-2 py-2 hover:bg-gray-100 flex-1 mx-1 rounded-lg"
                                            wire:click="abrirModalComentario({{ $post->id }})">
                                            <i class="fa-solid fa-comment"></i>
                                            Comentar<span>{{ $post->comentarios->whereNotNull('contenido')->count() }}</span>
                                        </button>

                                        {{-- Reportar --}}
                                        <button @click="$dispatch('abrir-reporte', { id: {{ $post->id }} })"
                                            class="flex items-center justify-center space-x-2 py-2 hover:bg-gray-100 flex-1 mx-1 rounded-lg">
                                            <i class="fa-solid fa-triangle-exclamation"></i>
                                            <span>Reportar ({{ $post->reports_count }})</span>
                                        </button>

                                    </div>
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
                            <div class="my-3 -mx-6">
                                <div class="image-wrapper relative w-full overflow-hidden" style="max-height: 700px;">
                                    <img src="{{ asset('storage/' . $post->imagenPost) }}"
                                        class="post-img w-full block" onload="adaptarCard(this)">
                                </div>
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
                            <button @click="$dispatch('abrir-reporte', { id: {{ $post->id }} })"
                                class="flex-1 flex justify-center items-center space-x-2 text-gray-600 hover:text-c-pri text-lg py-3">
                                <i class="fa-solid fa-flag fa-lg"></i>
                                <span class="text-base">Reportar ({{ $post->reports_count }})</span>
                            </button>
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
