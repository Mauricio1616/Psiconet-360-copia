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
    <div class="max-w-3xl mx-auto px-0 sm:px-0 lg:px-0 py-2 sm:py-4">
        <button wire:click="abrirModal"
            class="w-full bg-white sm:rounded-xl shadow-sm border-y sm:border border-gray-200 p-3 sm:p-4 flex items-center space-x-3 hover:bg-gray-50 transition">
            <div class="h-10 w-10 rounded-full bg-c-pri flex items-center justify-center text-white font-bold flex-shrink-0">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <span class="text-gray-500 text-[15px] sm:text-base font-medium">¿Qué estás pensando, {{ Auth::user()->name }}?</span>
        </button>
    </div>

    <!-- Feed -->
    <div class="max-w-3xl mx-auto px-0 sm:px-0 lg:px-0 py-0">
        @if (count($posts))
            <div class="mt-4 space-y-3">
                @foreach ($posts as $post)
                    <!-- Unified Facebook-like Card -->
                    <div class="bg-white sm:rounded-xl shadow-sm border-y sm:border border-gray-200 mb-3 sm:mb-4 overflow-hidden relative">
                        {{-- Opciones (solo dueño) --}}
                        @auth
                            @if ($post->user_id === auth()->id())
                                <div x-data="{ open: false }" @click.outside="open = false" class="absolute top-4 right-4 z-10">
                                    <button @click="open = !open" class="w-8 h-8 flex items-center justify-center rounded-full text-gray-500 hover:bg-gray-100 transition">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                    <div x-show="open" x-transition style="display: none;" class="absolute right-0 mt-1 w-40 bg-white border border-gray-200 rounded-lg shadow-lg">
                                        <button wire:click="togglePin({{ $post->id }})" class="block w-full text-left text-sm text-gray-700 px-4 py-2 hover:bg-gray-50 rounded-t-lg font-medium">
                                            <i class="fa-solid fa-thumbtack mr-2"></i> 
                                            {{ $post->is_pinned ? 'Desanclar' : 'Anclar publicación' }}
                                        </button>
                                        <button @click="$dispatch('confirm-delete', { id: {{ $post->id }} })" class="block w-full text-left text-sm text-red-600 px-4 py-2 hover:bg-red-50 rounded-b-lg font-medium border-t border-gray-100">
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
                                @if ($post->institucion)
                                    @if ($post->institucion->profile_photo_path)
                                        <img src="{{ asset('storage/' . $post->institucion->profile_photo_path) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-indigo-100 text-indigo-500 font-bold">
                                            {{ strtoupper(substr($post->institucion->nombre, 0, 1)) }}
                                        </div>
                                    @endif
                                @else
                                    @if ($post->user->profile_photo_path)
                                        <img src="{{ asset('storage/' . $post->user->profile_photo_path) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-gray-200 text-gray-600 font-bold">
                                            {{ strtoupper(substr($post->user->name ?? 'A', 0, 1)) }}
                                        </div>
                                    @endif
                                @endif
                            </div>

                            {{-- Info --}}
                            <div class="flex flex-col">
                                <a href="#" class="text-[15px] font-semibold text-gray-900 hover:underline">
                                    @if ($post->institucion)
                                        {{ $post->institucion->nombre }}
                                    @else
                                        {{ $post->user->name }} {{ $post->user->apellido }}
                                    @endif
                                </a>
                                <div class="flex items-center text-[13px] text-gray-500">
                                    <span class="hover:underline cursor-pointer">{{ $post->created_at->diffForHumans() }}</span>
                                    <span class="mx-1">&middot;</span>
                                    <i class="fa-solid fa-earth-americas text-[11px]"></i>
                                    @if($post->is_pinned)
                                        <span class="mx-1">&middot;</span>
                                        <i class="fa-solid fa-thumbtack text-[11px] text-gray-500" title="Publicación anclada"></i>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Contenido --}}
                        @if($post->contenidoPost)
                            <div class="px-4 pb-3 text-[15px] text-gray-800 whitespace-pre-line break-words">
                                {!! preg_replace(
                                    '/(https?:\/\/[^\s]+)/',
                                    '<a href="$1" target="_blank" class="text-blue-600 hover:underline">$1</a>',
                                    e($post->contenidoPost),
                                ) !!}
                            </div>
                        @endif

                        {{-- Imágenes --}}
                        <div wire:click="abrirModalComentario({{ $post->id }})">
                            <x-post-images :imagenes="$post->imagenes" />
                        </div>

                        {{-- Footer Stats --}}
                        <div class="px-4 py-2.5 mx-4 flex items-center justify-between text-gray-500 text-[14px] border-b border-gray-200">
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

                        {{-- Action Buttons --}}
                        <div class="px-1 sm:px-2 py-1 flex items-center justify-between border-t sm:border-none border-gray-100">
                            <button wire:click="reaccionar({{ $post->id }}, 'like')"
                                class="flex-1 flex flex-row items-center justify-center gap-1.5 sm:gap-2 py-2 mx-0.5 sm:mx-1 text-gray-600 hover:bg-gray-100 rounded-md font-semibold text-[13px] sm:text-[15px] transition
                                {{ $post->reacciones->contains(fn($r) => $r->tipo === 'like' && $r->user_id === auth()->id()) ? 'text-red-500' : '' }}">
                                <i class="fa-{{ $post->reacciones->contains(fn($r) => $r->tipo === 'like' && $r->user_id === auth()->id()) ? 'solid' : 'regular' }} fa-heart text-[18px] sm:text-[20px]"></i>
                                <span class="hidden xs:inline sm:inline">Me encanta</span>
                            </button>

                            <button wire:click="abrirModalComentario({{ $post->id }})"
                                class="flex-1 flex flex-row items-center justify-center gap-1.5 sm:gap-2 py-2 mx-0.5 sm:mx-1 text-gray-600 hover:bg-gray-100 rounded-md font-semibold text-[13px] sm:text-[15px] transition">
                                <i class="fa-regular fa-comment text-[18px] sm:text-[20px]"></i>
                                <span class="hidden xs:inline sm:inline">Comentar</span>
                            </button>

                            <button @click="$dispatch('abrir-reporte', { id: {{ $post->id }} })"
                                class="flex-1 flex flex-row items-center justify-center gap-1.5 sm:gap-2 py-2 mx-0.5 sm:mx-1 text-gray-600 hover:bg-gray-100 rounded-md font-semibold text-[13px] sm:text-[15px] transition">
                                <i class="fa-regular fa-flag text-[18px] sm:text-[20px]"></i>
                                <span class="hidden xs:inline sm:inline">Reportar</span>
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
                    <!-- Unified Skeleton -->
                    <div class="bg-white sm:rounded-xl shadow-sm border-y sm:border border-gray-200 mb-3 sm:mb-4 overflow-hidden relative p-4 animate-pulse">
                        <div class="flex items-center space-x-3 mb-4">
                            <div class="h-10 w-10 rounded-full bg-gray-200"></div>
                            <div class="flex-1 space-y-2">
                                <div class="h-3 bg-gray-200 rounded w-1/4"></div>
                                <div class="h-2 bg-gray-200 rounded w-1/6"></div>
                            </div>
                        </div>
                        <div class="space-y-2 mb-4">
                            <div class="h-3 bg-gray-200 rounded w-full"></div>
                            <div class="h-3 bg-gray-200 rounded w-5/6"></div>
                        </div>
                        <div class="w-full h-64 bg-gray-200 rounded-lg mb-4"></div>
                        <div class="flex justify-between border-t border-gray-100 pt-3">
                            <div class="h-8 bg-gray-200 rounded w-1/4"></div>
                            <div class="h-8 bg-gray-200 rounded w-1/4"></div>
                            <div class="h-8 bg-gray-200 rounded w-1/4"></div>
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
