<div class="flex h-screen overflow-hidden bg-b-pri">

    <aside class="w-full bg-white text-gray-800 flex flex-col overflow-y-auto shadow-xl">

        {{-- 1. Header – tu perfil --}}
        <a href="{{ route('estudiante.perfil') }}"
            class="flex items-center gap-4 p-4 mb-2 rounded-2xl hover:bg-gray-100 transition">
            <img src="{{ Auth::user()->profile_photo_path
                ? asset('storage/' . Auth::user()->profile_photo_path)
                : 'https://www.pngkey.com/png/detail/114-1149878_setting-user-avatar-in-specific-size-without-breaking.png' }}"
                alt="Perfil" class="w-12 h-12 rounded-full object-cover border-2 border-c-pri">
            <div class="leading-tight">
                <h2 class="font-bold text-lg truncate">{{ Auth::user()->name }}</h2>
                <span class="text-xs text-gray-500">Ver tu perfil</span>
            </div>
        </a>

        {{-- 2. Menú principal – estilo FB “Memories” --}}
        <nav class="flex-1 px-3 space-y-1">

            @php
                $menu = [
                    'estudiante.feed' => [
                        'icon' => 'fa-house',
                        'label' => 'Muro',
                        'color' => 'bg-blue-100 text-blue-600',
                    ],
                    // 'estudiante.amigos' => [
                    //     'icon' => 'fa-user-friends',
                    //     'label' => 'Amigos',
                    //     'color' => 'bg-green-100 text-green-600',
                    // ],
                    'estudiante.instituciones.index' => [
                        'icon' => 'fa-building',
                        'label' => 'Instituciones / Páginas',
                        'color' => 'bg-teal-100 text-teal-600',
                    ],
                    'estudiante.buscar' => [
                        'icon' => 'fa-magnifying-glass',
                        'label' => 'Buscar amigos',
                        'color' => 'bg-purple-100 text-purple-600',
                    ],
                    'estudiante.consultas' => [
                        'icon' => 'fa-comment-dots',
                        'label' => 'Consultas',
                        'color' => 'bg-orange-100 text-orange-600',
                    ],
                    'estudiante.documentos.formales' => [
                        'icon' => 'fa-file-alt',
                        'label' => 'Documentos',
                        'color' => 'bg-indigo-100 text-indigo-600',
                    ],
                    'estudiante.biblioteca' => [
                        'icon' => 'fa-book',
                        'label' => 'Biblioteca',
                        'color' => 'bg-indigo-100 text-indigo-600',
                    ],
                    // MEMORIA
                    'estudiante.memorias' => [
                        'icon' => 'fa-book',
                        'label' => 'Memorias',
                        'color' => 'bg-indigo-100 text-indigo-600',
                    ],
                    'estudiante.revista' => [
                        'icon' => 'fa-book',
                        'label' => 'Revista Científica',
                        'color' => 'bg-indigo-100 text-indigo-600',
                    ],
                    'estudiante.encuestas' => [
                        'icon' => 'fa-poll',
                        'label' => 'Encuestas/Votación',
                        'color' => 'bg-indigo-100 text-indigo-600',
                    ],
                    'estudiante.herramienta' => [
                        'icon' => 'fa-solid fa-layer-group',
                        'label' => 'Herramientas',
                        'color' => 'bg-indigo-100 text-indigo-600',
                    ],
                    'estudiante.programa' => [
                        'icon' => 'fa-solid fa-layer-group',
                        'label' => 'Programa',
                        'color' => 'bg-indigo-100 text-indigo-600',
                    ],
                    'estudiante.instituciones.index' => [
                        'icon' => 'fa-solid fa-layer-group',
                        'label' => 'Instituciones',
                        'color' => 'bg-indigo-100 text-indigo-600',
                    ],
                    'estudiante.pasantias.index' => [
                        'icon' => 'fa-briefcase',
                        'label' => 'Pasantías',
                        'color' => 'bg-pink-100 text-pink-600',
                    ],
                    'estudiante.bolsa.index' => [
                        'icon' => 'fa-building',
                        'label' => 'Bolsa de Trabajo',
                        'color' => 'bg-yellow-100 text-yellow-600',
                    ],
                ];
            @endphp

            @foreach ($menu as $ruta => $m)
                <a href="{{ route($ruta) }}" wire:navigate @class([
                    'flex items-center gap-3 px-3 py-2.5 rounded-xl transition',
                    'bg-c-pri/10 text-c-pri font-semibold' => request()->routeIs($ruta),
                    'hover:bg-gray-100' => !request()->routeIs($ruta),
                ])>
                    {{-- Ícono redondo con color brand --}}
                    <div class="w-10 h-10 rounded-full flex items-center justify-center {{ $m['color'] }}">
                        <i class="fa-solid {{ $m['icon'] }}"></i>
                    </div>

                    <span class="text-sm font-medium">{{ $m['label'] }}</span>

                    {{-- “Novedad” (opcional) --}}
                    @if (request()->routeIs($ruta))
                        <span class="ml-auto w-2 h-2 rounded-full bg-c-pri"></span>
                    @endif
                </a>
            @endforeach
        </nav>

        {{-- 3. Footer --}}
        <footer class="p-4 text-xs text-gray-400 border-t border-gray-100">
            © 2025 Psiconet-360
        </footer>
    </aside>
</div>
