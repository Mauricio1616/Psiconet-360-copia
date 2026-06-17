<div class="flex h-screen overflow-hidden ">
    <aside class="w-88 bg-white text-c-pri p-6 flex flex-col overflow-auto">
        <!-- Perfil -->
        <a href="{{ route('estudiante.perfil') }}" class="block">
            <div class="flex items-center space-x-4 mb-8 hover:bg-gray-100 p-2 rounded-lg transition">
                <div class="w-12 h-12 rounded-full overflow-hidden border-2 border-c-pri">
                    <img src="{{ Auth::user()->profile_photo_path
                        ? asset('storage/' . Auth::user()->profile_photo_path)
                        : 'https://www.pngkey.com/png/detail/114-1149878_setting-user-avatar-in-specific-size-without-breaking.png' }}"
                        alt="Perfil" class="w-full h-full object-cover">
                </div>
                <h2 class="text-xl font-bold truncate">{{ Auth::user()->name }}</h2>
            </div>
        </a>
        {{-- perfil --}}
        <ul class="space-y-2 flex-1">
            @foreach ([
        'admin.panel' => ['icon' => 'fa-solid fa-globe', 'label' => 'Portal (Admin)'],
        'estudiante.feed' => ['icon' => 'fa-house', 'label' => 'Muro'],
        'estudiante.buscar' => ['icon' => 'fa-magnifying-glass', 'label' => 'Buscar Amigos'],
        'estudiante.consultas' => ['icon' => 'fa-comment-dots', 'label' => 'Consultas'],
        'estudiante.documentos.formales' => ['icon' => 'fa-file-alt', 'label' => 'Documentos Formales'],
        'estudiante.biblioteca' => ['icon' => 'fa-book', 'label' => 'Biblioteca'],
        'estudiante.memorias' => ['icon' => 'fa-book', 'label' => 'Memorias'],
        'estudiante.boletines' => ['icon' => 'fa-book', 'label' => 'Boletines'],
        'estudiante.revista' => ['icon' => 'fa-solid fa-layer-group', 'label' => 'Revista'],
        'estudiante.encuestas' => ['icon' => 'fa-poll', 'label' => 'Encuestas'],
        'estudiante.herramienta' => ['icon' => 'fa-solid fa-layer-group', 'label' => 'Herramientas'],
        'estudiante.programa' => ['icon' => 'fa-solid fa-layer-group', 'label' => 'Gestión Academica'],
        'estudiante.instituciones.index' => ['icon' => 'fa-solid fa-layer-group', 'label' => 'Instituciones'],
        'estudiante.pasantias.index' => ['icon' => 'fa-briefcase', 'label' => 'Pasantías'],
        'estudiante.bolsa.index' => ['icon' => 'fa-building', 'label' => 'Bolsa de Trabajo'],
    ] as $ruta => $info)
                @if ($ruta === 'admin.panel')
                    @can('cambiar-panel-admin')
                        <li>
                            <a href="{{ route($ruta) }}" wire:navigate
                                class="w-full flex items-center px-4 py-2 rounded-lg transition
                        {{ request()->routeIs($ruta) ? 'bg-c-pri text-white font-semibold' : 'hover:bg-gray-100' }}">
                                <i class="fa-solid {{ $info['icon'] }} mr-3"></i>
                                {{ $info['label'] }}
                            </a>
                        </li>
                    @endcan
                @else
                    <li>
                        <a href="{{ route($ruta) }}" wire:navigate
                            class="w-full flex items-center px-4 py-2 rounded-lg transition
                    {{ request()->routeIs($ruta) ? 'bg-c-pri text-white font-semibold' : 'hover:bg-gray-100' }}">
                            <i class="fa-solid {{ $info['icon'] }} mr-3"></i>
                            {{ $info['label'] }}
                        </a>
                    </li>
                @endif
            @endforeach

        </ul>
        <!-- Pie de Sidebar -->
        <div class="mt-auto text-sm text-gray-400">
            © 2025 Psiconet-360
        </div>
    </aside>
</div>
