<!DOCTYPE html>
<html lang="es" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name') }}</title>
    {{-- CSS principal --}}
    {{-- <link rel="stylesheet" href="{{ asset('build/assets/app-BLQnzmJG.css') }}"> --}}

    {{-- JS principal --}}
    {{-- <script src="{{ asset('build/assets/app-Bj43h_rG.js') }}" defer></script> --}}

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://kit.fontawesome.com/97cfb591ae.js" crossorigin="anonymous"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- pwa --}}
    @laravelPWA
    @livewireStyles
</head>

<body class="bg-gray-100 flex h-full">

    <!-- Sidebar (escritorio) -->
    <aside class="hidden md:flex w-64 bg-gray-800 text-white flex-col">
        <div class="p-6 text-2xl font-bold">AdminPanel</div>
        <nav class="flex-1 space-y-2 px-4">
            <a href="{{ route('admin.panel') }}"
                class="flex items-center gap-3 py-2 px-3 rounded hover:bg-gray-700 transition">
                <i class="fas fa-tachometer-alt w-5"></i> Dashboard
            </a>
            <a href="{{ route('admin.consultas') }}"
                class="flex items-center gap-3 py-2 px-3 rounded hover:bg-gray-700 transition">
                <i class="fas fa-file-alt w-5"></i> Consultas
            </a>
            <a href="{{ route('admin.documentos.formales') }}"
                class="flex items-center gap-3 py-2 px-3 rounded hover:bg-gray-700 transition">
                <i class="fas fa-file-alt w-5"></i> Documentos Formales
            </a>
            <a href="{{ route('admin.libros') }}"
                class="flex items-center gap-3 py-2 px-3 rounded hover:bg-gray-700 transition">
                <i class="fas fa-book w-5"></i> Biblioteca
            </a>
            <a href="{{ route('admin.encuestas') }}"
                class="flex items-center gap-3 py-2 px-3 rounded hover:bg-gray-700 transition">
                <i class="fas fa-poll w-5"></i> Encuestas
            </a>

            <a href="{{ route('admin.estudiantes') }}"
                class="flex items-center gap-3 py-2 px-3 rounded hover:bg-gray-700 transition">
                <i class="fas fa-user-graduate w-5"></i> Estudiantes
            </a>
            <a href="{{ route('admin.usuarios') }}"
                class="flex items-center gap-3 py-2 px-3 rounded hover:bg-gray-700 transition">
                <i class="fas fa-user w-5"></i> Usuarios </a>
            @can('ver roles')
                <a href="{{ route('admin.roles') }}"
                    class="flex items-center gap-3 py-2 px-3 rounded hover:bg-gray-700 transition">
                    <i class="fas fa-file-alt w-5"></i> Roles
                </a>
            @endcan

        </nav>
        <a href="{{ route('estudiante.feed') }}"
            class="flex items-center gap-3 py-2 px-3 rounded hover:bg-gray-700 transition">
            <i class="fa-solid fa-globe"></i> Portal (Estudiante)
        </a>
        <form method="POST" action="{{ route('logout') }}" x-data class="p-4">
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

        <!-- Contenido de página -->
        <main class="flex-1 p-4 md:p-6 overflow-y-auto">
            {{ $slot }}
        </main>
    </div>

    <!-- Sidebar móvil (overlay) -->
    <div id="mobile-sidebar" class="fixed inset-0 z-40 hidden">
        <div class="absolute inset-0 bg-black bg-opacity-50" id="sidebar-overlay"></div>
        <aside class="relative w-64 bg-gray-800 text-white h-full">
            <div class="p-6 text-2xl font-bold flex items-center justify-between">
                AdminPanel
                <button id="close-menu" class="text-gray-300 hover:text-white">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <nav class="flex-1 space-y-2 px-4">
                <a href="{{ route('admin.panel') }}"
                    class="flex items-center gap-3 py-2 px-3 rounded hover:bg-gray-700 transition">
                    <i class="fas fa-tachometer-alt w-5"></i> Dashboardb
                </a>
                <a href="{{ route('admin.estudiantes') }}"
                    class="flex items-center gap-3 py-2 px-3 rounded hover:bg-gray-700 transition">
                    <i class="fa-regular fa-graduation-cap"></i> Estudiantes
                </a>
                <a href="{{ route('admin.consultas') }}"
                    class="flex items-center gap-3 py-2 px-3 rounded hover:bg-gray-700 transition">
                    <i class="fa-regular fa-file-lines"></i> Consultas
                </a>
            </nav>
            <form method="POST" action="{{ route('logout') }}" x-data class="p-4">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-3 py-2 px-3 rounded hover:bg-gray-700 transition">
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
        const overlay = document.getElementById('sidebar-overlay');

        [menuToggle, closeMenu, overlay].forEach(el =>
            el.addEventListener('click', () => sidebar.classList.toggle('hidden'))
        );
    </script>
    @stack('scripts')
</body>

</html>
