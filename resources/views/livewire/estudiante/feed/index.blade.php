<div x-data="{ open: false }">
    {{-- alerta --}}
    @include('components.alert')
    @include('livewire.estudiante.feed.create')
    <!-- Header del Feed -->
    <div class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="py-6">
                <h1 class="text-3xl font-bold text-gray-900">
                    ¡Bienvenido a Psiconet-360, {{ Auth::user()->name }}!
                </h1>
                <p class="mt-2 text-gray-600">
                    Aquí puedes ver las últimas actualizaciones
                </p>
            </div>
        </div>
    </div>

    {{-- 3 cards --}}
    <div class="max-w-8xl mx-auto px-2 sm:px-2 lg:px-2 py-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Tarjeta de ejemplo 1 -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="h-8 w-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                </path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-medium text-gray-900">Recursos de Estudio</h3>
                            <p class="text-sm text-gray-500">Accede a materiales de psicología</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tarjeta de ejemplo 2 -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="h-8 w-8 text-green-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-medium text-gray-900">Comunidad</h3>
                            <p class="text-sm text-gray-500">Conecta con otros estudiantes</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tarjeta de ejemplo 3 -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="h-8 w-8 text-purple-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                                </path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-medium text-gray-900">Progreso</h3>
                            <p class="text-sm text-gray-500">Revisa tu avance académico</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenido del Feed -->
    <div class="max-w-3xl mx-auto px-2 sm:px-2 lg:px-2 py-0">
        <!-- Botón para abrir modal -->
        <div class="mt-4">
            <button wire:click="abrirModal"
                class="w-full bg-white shadow rounded-lg p-4 flex items-center space-x-3 hover:shadow-md transition">
                <div class="h-10 w-10 rounded-full bg-c-pri flex items-center justify-center text-white font-bold">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <span class="text-gray-600">¿Qué estás pensando, {{ Auth::user()->name }}?</span>
            </button>
        </div>





        <!-- Feed de publicaciones -->
        <div class="mt-4 space-y-6 ">
            @foreach ($posts as $post)
                <div class="bg-white shadow rounded-lg p-6 ">
                    <div class="flex items-start space-x-3 ">
                        {{-- Avatar: primeras 2 letras del nombre --}}
                        <div
                            class="h-10 w-10 rounded-full bg-c-pri flex items-center justify-center text-white font-bold">
                            {{ Str::upper(Str::substr($post->user->name ?? 'AN', 0, 2)) }}
                        </div>

                        <div class="flex-1">
                            {{-- Nombre y fecha --}}
                            <p class="text-sm font-medium text-gray-900">{{ $post->user->name ?? 'Anónimo' }}
                                {{ $post->user->apellido ?? 'Anónimo' }}</p>
                            <p class="text-xs text-gray-500">{{ $post->created_at->diffForHumans() }}</p>

                            {{-- Texto del post --}}
                            <div class="mt-0 text-gray-700 whitespace-pre-line">
                                {{ $post->contenidoPost }}
                            </div>


                            {{-- Imagen 1:1 solo si existe --}}
                            @if ($post->imagenPost)
                                <div class="w-full aspect-square overflow-hidden rounded-lg shadow bg-black relative">
                                    <img src="{{ Storage::url($post->imagenPost) }}" alt="Post"
                                        class="w-full h-full object-contain"
                                        style="max-height: 100%; max-width: 100%; margin: auto;">
                                </div>
                            @endif

                            {{-- Reacciones --}}
                            <div class="flex items-center space-x-4 mt-4 text-sm text-gray-600">
                                <button class="hover:text-c-pri">👍 Me gusta</button>
                                <button class="hover:text-c-pri">💬 Comentar</button>
                                <button class="hover:text-red-500">🚩 Reportar</button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</div>
