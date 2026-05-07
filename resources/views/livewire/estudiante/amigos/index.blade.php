<div class="max-w-7xl mx-auto px-4 py-6" wire:init="loadInitial">
    <h2 class="text-2xl font-bold text-c-pri mb-6">Amigos</h2>

    <!-- Grid de tarjetas -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach ($usuarios as $usuario)
            <!-- Tarjeta de Amigo -->
            <div class="bg-white rounded-2xl shadow hover:shadow-lg transition overflow-hidden">
                <div class="p-4 flex flex-col items-center">
                    <!-- Foto -->
                    <div class="w-24 h-24 rounded-full overflow-hidden border-4 border-c-pri shadow">
                        @if ($usuario->profile_photo_path)
                            <img src="{{ asset('storage/' . $usuario->profile_photo_path) }}" alt="{{ $usuario->name }}"
                                class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gray-200 text-gray-600 font-bold text-2xl">
                                {{ strtoupper(substr($usuario->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>

                    <!-- Nombre -->
                    <h3 class="mt-4 text-lg font-semibold text-gray-800">{{ $usuario->name }} {{ $usuario->apellido }}</h3>

                    <!-- Rol -->
                    <p class="text-sm text-gray-500">
                        @php
                            $rol = $usuario->getRoleNames()->first();
                        @endphp

                        @if ($rol === 'estudiante')
                            Estudiante de Psicología
                        @elseif($rol === 'administrador')
                            Administrador de la plataforma
                        @elseif($rol === 'docente')
                            Docente de Psicología
                        @else
                            Usuario
                        @endif
                    </p>

                    <!-- Botón -->
                    <a href="#"
                        class="mt-4 w-full bg-c-pri text-white font-medium px-4 py-2 rounded-xl hover:bg-opacity-90 transition text-center">
                        Ver Perfil
                    </a>
                </div>
            </div>
        @endforeach

        {{-- Skeleton Loading --}}
        @if(!$readyToLoad || $loading)
            @for($i = 0; $i < 4; $i++)
                <div class="bg-white rounded-2xl shadow p-4 flex flex-col items-center animate-pulse">
                    <div class="w-24 h-24 rounded-full bg-gray-200 mb-4"></div>
                    <div class="h-4 bg-gray-200 rounded w-3/4 mb-2"></div>
                    <div class="h-3 bg-gray-200 rounded w-1/2 mb-4"></div>
                    <div class="h-10 bg-gray-200 rounded w-full"></div>
                </div>
            @endfor
        @endif
    </div>

    @if ($hasMore && $readyToLoad)
        <div id="loadMoreTriggerAmigos" class="h-20 flex items-center justify-center mt-6">
            @if($loading)
                <div class="w-8 h-8 border-4 border-c-pri border-t-transparent rounded-full animate-spin"></div>
            @endif
        </div>
    @endif

    @if (!$hasMore && $readyToLoad && count($usuarios) > 0)
        <div class="text-center py-10 text-gray-500">
            <p>Has visto a todos tus compañeros</p>
        </div>
    @endif
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let observerAmigos;

            function initAmigosObserver() {
                if (observerAmigos) observerAmigos.disconnect();

                let trigger = document.getElementById('loadMoreTriggerAmigos');
                if (trigger) {
                    observerAmigos = new IntersectionObserver((entries) => {
                        if (entries[0].isIntersecting) {
                            @this.dispatch('load-more');
                        }
                    }, { rootMargin: '200px' });
                    observerAmigos.observe(trigger);
                }
            }

            initAmigosObserver();

            Livewire.hook('morph.updated', () => {
                setTimeout(initAmigosObserver, 100);
            });
        });
    </script>
@endpush
