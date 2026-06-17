<!DOCTYPE html>
<html lang="es" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name') }}</title>

    <!-- TailwindCSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- FontAwesome -->
    <script src="https://kit.fontawesome.com/97cfb591ae.js" crossorigin="anonymous"></script>

    <!-- LibreIcons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/wild-wild/LibreIcons/css/icons.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Soporte PWA --}}
    @laravelPWA

    @livewireStyles
</head>

<body class="bg-gray-100 flex h-full">

    <!-- Botón menú móvil -->
    <button id="menu-toggle" class="md:hidden p-4 text-gray-800 fixed z-50">
        <i class="fas fa-bars text-2xl"></i>
    </button>

    <!-- Sidebar (desktop) -->
    <aside class="hidden md:flex w-64 bg-gray-800 text-white flex-col">
        <div class="p-6 text-2xl font-bold">AdminPanel</div>

        @php
            $items = [
                ['icon' => 'fa-tachometer-alt', 'route' => 'admin.panel', 'label' => 'Dashboard'],

                [
                    'icon' => 'fa-file-alt',
                    'route' => 'admin.consultas',
                    'label' => 'Consultas',
                    'permiso' => 'ruta-consultas-administrador',
                ],

                [
                    'icon' => 'fa-file-alt',
                    'route' => 'admin.documentos.formales',
                    'label' => 'Documentos Formales',
                    'permiso' => 'ruta-documentos-formales-administrador',
                ],
                [
                    'icon' => 'fa-solid fa-book',
                    'route' => 'admin.libros',
                    'label' => 'Biblioteca',
                    'permiso' => 'ruta-biblioteca-administrador',
                ],
                [
                    'icon' => 'fa-solid fa-book',
                    'route' => 'admin.memorias',
                    'label' => 'Memorias',
                    'permiso' => 'ruta-memoria-administrador',
                ],
                // boletin
                [
                    'icon' => 'fa-solid fa-book',
                    'route' => 'admin.boletines',
                    'label' => 'Boletines',
                    'permiso' => 'ruta-boletin-administrador',
                ],
                // revistas cientificas
                [
                    'icon' => 'fa-solid fa-book',
                    'route' => 'admin.revistas-cientificas',
                    'label' => 'Revistas Científicas',
                    'permiso' => 'ruta-revistas-administrador',
                ],

                [
                    'icon' => 'fa-poll',
                    'route' => 'admin.encuestas',
                    'label' => 'Encuestas',
                    'permiso' => 'ruta-encuestas-administrador',
                ],
                [
                    'icon' => 'fa-briefcase',
                    'route' => 'admin.pasantias',
                    'label' => 'Pasantías',
                    'permiso' => 'ruta-usuarios-administrador', // O el permiso que corresponda
                ],
                [
                    'icon' => 'fa-building',
                    'route' => 'admin.bolsa-trabajo',
                    'label' => 'Bolsa de Trabajo',
                    'permiso' => 'ruta-usuarios-administrador', 
                ],

              
                [
                    'icon' => 'fa-solid fa-bug',
                    'route' => 'admin.reportes',
                    'label' => 'Reportes',
                    'permiso' => 'ruta-reportes-administrador',
                ],

                [
                    'icon' => 'fa-solid fa-users',
                    'label' => 'Gestión de Usuarios',
                    'permiso' => 'ruta-usuarios-administrador',
                    'children' => [
                        [
                            'icon' => 'fa-user',
                            'route' => 'admin.usuarios',
                            'label' => 'Usuarios',
                            'permiso' => 'ruta-usuarios-administrador',
                        ],
                          [
                    'icon' => 'fa-user-graduate',
                    'route' => 'admin.estudiantes',
                    'label' => 'Estudiantes',
                    'permiso' => 'ruta-estudiantes-administrador',
                ],
                        [
                            'icon' => 'fa-tags',
                            'route' => 'admin.roles',
                            'label' => 'Roles',
                            'permiso' => 'ruta-roles-administrador',
                        ],
                        // respaldos
                        [
                            'icon' => 'fa-tags',
                            'route' => 'admin.respaldos',
                            'label' => 'Respaldos',
                            'permiso' => 'ruta-respaldos-administrador',
                        ],
                    ]
                ],



                [
                    'icon' => 'fa-solid fa-graduation-cap',
                    'label' => 'Gestión Académica',
                    'permiso' => 'ruta-usuarios-administrador',
                    'children' => [
                    [
                            'icon' => 'fa-tags',
                            'route' => 'admin.gestiones',
                            'label' => 'Gestiones',
                            'permiso' => 'ruta-usuarios-administrador',
                        ],
                        [
                            'icon' => 'fa-tags',
                            'route' => 'admin.docentes',
                            'label' => 'Docentes',
                            'permiso' => 'ruta-usuarios-administrador',
                        ],
                        [
                            'icon' => 'fa-solid fa-bug',
                            'route' => 'admin.materias',
                            'label' => 'Materias',
                            'permiso' => 'ruta-usuarios-administrador',
                        ],
                        [
                            'icon' => 'fa-solid fa-bug',
                            'route' => 'admin.asignaciones',
                            'label' => 'Asignaciones',
                            'permiso' => 'ruta-usuarios-administrador',
                        ],
                        // inscripcion
                        [
                            'icon' => 'fa-solid fa-bug',
                            'route' => 'admin.inscripcion',
                            'label' => 'Inscripciones',
                            'permiso' => 'ruta-usuarios-administrador',
                        ],
                    ]
                ],




                // [
                //     'icon' => 'fa-brands fa-audible',
                //     'route' => 'admin.revistas',
                //     'label' => 'Revistas',
                //     'permiso' => 'ruta-usuarios-administrador',
                // ],
                // MEMORIA

            ];
        @endphp

        <nav class="flex-1 space-y-2 px-4">
            @foreach ($items as $item)
                @if (!isset($item['permiso']) || auth()->user()->can($item['permiso']))

                    @if (isset($item['children']))
                        <div x-data="{ open: {{ request()->routeIs($item['children'][0]['route'] . '*') ? 'true' : 'false' }} }">
                            <button @click="open = !open"
                                class="w-full flex items-center justify-between py-2 px-3 rounded hover:bg-gray-700 transition">
                                <div class="flex items-center gap-3">
                                    <i class="fas {{ $item['icon'] }} w-5"></i>
                                    {{ $item['label'] }}
                                </div>
                                <i :class="open ? 'fa-chevron-up' : 'fa-chevron-down'" class="fas fa-chevron-down text-xs"></i>
                            </button>
                            <div x-show="open" class="pl-4 space-y-1 mt-1" x-collapse>
                                @foreach ($item['children'] as $child)
                                    @if (!isset($child['permiso']) || auth()->user()->can($child['permiso']))
                                        @php
                                            $isChildActive = request()->routeIs($child['route'] . '*');
                                        @endphp
                                        <a href="{{ route($child['route']) }}"
                                            class="flex items-center gap-3 py-2 px-3 rounded transition text-sm {{ $isChildActive ? 'bg-gray-700 text-blue-400' : 'hover:bg-gray-700 text-gray-300' }}">
                                            <i class="fas {{ $child['icon'] }} w-4"></i>
                                            {{ $child['label'] }}
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @else
                        @php
                            $isActive = request()->routeIs($item['route'] . '*');
                        @endphp

                        <a href="{{ route($item['route']) }}"
                            class="flex items-center gap-3 py-2 px-3 rounded transition
                                                               {{ $isActive ? 'bg-gray-700 border-l-4 border-blue-400' : 'hover:bg-gray-700' }}">
                            <i class="fas {{ $item['icon'] }} w-5"></i>
                            {{ $item['label'] }}
                        </a>
                    @endif
                @endif
            @endforeach
        </nav>

        {{-- Enlace público o accesible --}}
        <a href="{{ route('estudiante.feed') }}"
            class="flex items-center gap-3 py-2 px-3 rounded hover:bg-gray-700 transition">
            <i class="fas fa-globe w-5"></i> Portal (Estudiante)
        </a>

        {{-- LOGOUT --}}
        <form method="POST" action="{{ route('logout') }}" class="p-4">
            @csrf
            <button type="submit" class="flex items-center gap-3 py-2 px-3 rounded hover:bg-gray-700 transition">
                <i class="fas fa-sign-out-alt w-5"></i> Cerrar sesión
            </button>
        </form>
    </aside>

    <!-- Contenedor principal -->
    <div class="flex-1 flex flex-col">

        <!-- Navbar superior -->
        <livewire:adm-nav-layout />

        <!-- Contenido principal -->
        <main class="flex-1 p-4 md:p-6 overflow-y-auto">
            {{ $slot }}
        </main>
    </div>

    <!-- Sidebar móvil -->
    <div id="mobile-sidebar" class="fixed inset-0 z-40 hidden">
        <div id="sidebar-overlay" class="absolute inset-0 bg-black bg-opacity-50 transition-opacity"></div>
        <aside id="sidebar-panel"
            class="relative w-64 bg-gray-800 text-white h-full transform -translate-x-full transition-transform duration-300">
            <div class="p-6 text-2xl font-bold flex items-center justify-between">
                AdminPanel
                <button id="close-menu" class="text-gray-300 hover:text-white">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <nav class="flex-1 space-y-2 px-4">
                @foreach ($items as $item)
                    @if (!isset($item['permiso']) || auth()->user()->can($item['permiso']))
                        @if (isset($item['children']))
                            <div x-data="{ open: false }">
                                <button @click="open = !open"
                                    class="w-full flex items-center justify-between py-2 px-3 rounded hover:bg-gray-700 transition">
                                    <div class="flex items-center gap-3">
                                        <i class="fas {{ $item['icon'] }} w-5"></i>
                                        {{ $item['label'] }}
                                    </div>
                                    <i :class="open ? 'fa-chevron-up' : 'fa-chevron-down'" class="fas fa-chevron-down text-xs"></i>
                                </button>
                                <div x-show="open" class="pl-8 space-y-1 mt-1">
                                    @foreach ($item['children'] as $child)
                                        @if (!isset($child['permiso']) || auth()->user()->can($child['permiso']))
                                            @php $isChildActive = request()->routeIs($child['route'] . '*'); @endphp
                                            <a href="{{ route($child['route']) }}"
                                                class="flex items-center gap-3 py-2 px-3 rounded transition text-sm {{ $isChildActive ? 'bg-gray-700 text-blue-400' : 'hover:bg-gray-700 text-gray-300' }}">
                                                <i class="fas {{ $child['icon'] }} w-4"></i>
                                                {{ $child['label'] }}
                                            </a>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @else
                            @php
                                $isActive = request()->routeIs($item['route'] . '*');
                            @endphp
                            <a href="{{ route($item['route']) }}"
                                class="flex items-center gap-3 py-2 px-3 rounded transition
                                                                   {{ $isActive ? 'bg-gray-700 border-l-4 border-blue-400' : 'hover:bg-gray-700' }}">
                                <i class="fas {{ $item['icon'] }} w-5"></i> {{ $item['label'] }}
                            </a>
                        @endif
                    @endif
                @endforeach
            </nav>

            <a href="{{ route('estudiante.feed') }}"
                class="flex items-center gap-3 py-2 px-3 rounded hover:bg-gray-700 transition">
                <i class="fas fa-globe w-5"></i> Portal (Estudiante)
            </a>

            <form method="POST" action="{{ route('logout') }}" class="p-4">
                @csrf
                <button type="submit" class="flex items-center gap-3 py-2 px-3 rounded hover:bg-gray-700 transition">
                    <i class="fas fa-sign-out-alt w-5"></i> Cerrar sesión
                </button>
            </form>
        </aside>
    </div>

    @livewireScripts
    <script>
        const menuToggle = document.getElementById('menu-toggle');
        const closeMenu = document.getElementById('close-menu');
        const sidebar = document.getElementById('mobile-sidebar');
        const sidebarPanel = document.getElementById('sidebar-panel');
        const overlay = document.getElementById('sidebar-overlay');

        menuToggle.addEventListener('click', () => {
            sidebar.classList.remove('hidden');
            requestAnimationFrame(() => sidebarPanel.classList.remove('-translate-x-full'));
        });

        const closeSidebar = () => {
            sidebarPanel.classList.add('-translate-x-full');
            sidebarPanel.addEventListener('transitionend', () => {
                sidebar.classList.add('hidden');
            }, {
                once: true
            });
        }

        closeMenu.addEventListener('click', closeSidebar);
        overlay.addEventListener('click', closeSidebar);
    </script>

    @stack('scripts')
</body>

</html>