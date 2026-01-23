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

                [
                    'icon' => 'fa-poll',
                    'route' => 'admin.encuestas',
                    'label' => 'Encuestas',
                    'permiso' => 'ruta-encuestas-administrador',
                ],

                [
                    'icon' => 'fa-user-graduate',
                    'route' => 'admin.estudiantes',
                    'label' => 'Estudiantes',
                    'permiso' => 'ruta-estudiantes-administrador',
                ],

                [
                    'icon' => 'fa-user',
                    'route' => 'admin.usuarios',
                    'label' => 'Usuarios',
                    'permiso' => 'ruta-usuarios-administrador',
                ],


                ['icon' => 'fa-tags', 'route' => 'admin.roles', 'label' => 'Roles', 'permiso' => 'ruta-roles-administrador'],
                [
                    'icon' => 'fa-solid fa-bug',
                    'route' => 'admin.reportes',
                    'label' => 'Reportes',
                    'permiso' => 'ruta-usuarios-administrador',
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
                @foreach ([['icon' => 'fa-tachometer-alt', 'route' => 'admin.panel', 'label' => 'Dashboard'], ['icon' => 'fa-file-alt', 'route' => 'admin.consultas', 'label' => 'Consultas'], ['icon' => 'fa-file-alt', 'route' => 'admin.documentos.formales', 'label' => 'Documentos Formales'], ['icon' => 'fa-book', 'route' => 'admin.libros', 'label' => 'Biblioteca'], ['icon' => 'fa-poll', 'route' => 'admin.encuestas', 'label' => 'Encuestas'], ['icon' => 'fa-user-graduate', 'route' => 'admin.estudiantes', 'label' => 'Estudiantes'], ['icon' => 'fa-user', 'route' => 'admin.usuarios', 'label' => 'Usuarios']] as $item)
                    @php
                        $isActive = request()->routeIs($item['route'] . '*');
                        $baseClasses = 'flex items-center gap-3 py-2 px-3 rounded transition';
                        $activeClasses = $isActive ? 'bg-gray-700 border-l-4 border-blue-400' : 'hover:bg-gray-700';
                    @endphp

                    <a href="{{ route($item['route']) }}" class="{{ $baseClasses }} {{ $activeClasses }}">
                        <i class="fas {{ $item['icon'] }} w-5"></i> {{ $item['label'] }}
                    </a>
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
