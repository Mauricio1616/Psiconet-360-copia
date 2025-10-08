<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Psiconet-360</title>

    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script> --}}
    <script src="https://kit.fontawesome.com/97cfb591ae.js" crossorigin="anonymous"></script>
    {{-- CSS principal --}}
    <link rel="stylesheet" href="{{ asset('build/assets/app-C6b6ztwU.css') }}">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfobject/2.2.12/pdfobject.min.js"></script>

    {{-- JS principal --}}
    <script src="{{ asset('build/assets/app-Bj43h_rG.js') }}" defer></script>
    {{-- text necrita --}}
    <link rel="stylesheet" href="//unpkg.com/jodit@4.1.16/es2021/jodit.min.css">
    {{-- pwa --}}
    @laravelPWA
    @livewireStyles
</head>

<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-c-pri shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex-shrink-0">
                    <a href="{{ route('estudiante.feed') }}" wire:navigate
                        class="text-2xl font-bold text-white hover:text-white transition">
                        Psiconet-360
                    </a>
                </div>

                <!-- Buscador -->
                <div class="hidden sm:flex flex-1 mx-6 relative max-w-md">
                    <input type="text" placeholder="Busca en Psiconet-360..."
                        class="w-full py-2.5 pl-4 pr-10 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-700 text-sm">
                    <i class="fas fa-search absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>

                <div class="flex-1"></div>

                <!-- Iconos y perfil -->
                <div class="flex items-center space-x-4 relative">
                    <button
                        class="relative w-11 h-11 flex items-center justify-center rounded-full bg-blue-50 text-blue-600 hover:bg-blue-100">
                        <i class="fa-solid fa-envelope text-lg"></i>
                        <span class="absolute top-0 right-0 w-3 h-3 bg-red-500 rounded-full ring-2 ring-white"></span>
                    </button>

                    <button
                        class="relative w-11 h-11 flex items-center justify-center rounded-full bg-blue-50 text-blue-600 hover:bg-blue-100">
                        <i class="fas fa-bell text-lg"></i>
                        <span class="absolute top-0 right-0 w-3 h-3 bg-red-500 rounded-full ring-2 ring-white"></span>
                    </button>

                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center cursor-pointer rounded-full">
                            <img src="{{ Auth::user()->profile_photo_path
                                ? asset('storage/' . Auth::user()->profile_photo_path)
                                : 'https://www.pngkey.com/png/detail/114-1149878_setting-user-avatar-in-specific-size-without-breaking.png' }}"
                                alt="Perfil" class="w-12 h-12 object-cover rounded-full border-2 border-white shadow">
                            <i class="fas fa-caret-down text-gray-500 ml-2"></i>
                        </button>

                        <div x-show="open" @click.outside="open = false"
                            class="absolute right-0 mt-2 w-48 bg-white shadow-lg rounded-lg py-2 z-50">
                            <a href="{{ route('estudiante.perfil') }}" wire:navigate
                                class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Mi perfil</a>
                            {{-- <a href="{{ route('profile.show') }}" wire:navigate
                                class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Mi perfil</a> --}}
                            <form method="POST" action="{{ route('logout') }}" x-data>
                                @csrf
                                <a href="{{ route('logout') }}" @click.prevent="$root.submit();"
                                    class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Cerrar sesión</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>




    {{-- Navbar cuando esté en modo móvil --}}
    @livewire('est-nav-layout-mobile')

    {{-- Contenedor principal: sidebar escritorio + contenido --}}
    <div class="flex h-screen overflow-hidden">

        {{-- Sidebar: solo visible en escritorio --}}
        <aside
            class="hidden sm:flex sm:w-100 bg-white text-c-pri flex-col rounded-xl shadow-sm border border-gray-200
          transition hover:bg-gray-100">
            @livewire('sidebar-layout')
        </aside>

        {{-- Contenido dinámico --}}
        <main class="flex-1 bg-gray-100 overflow-auto">
            {{ $slot }}
        </main>
        {{-- Contenido dinámico --}}
        {{-- <main class="flex-1 bg-gray-100 p-6 overflow-auto">
        {{ $slot }}
    </main> --}}
    </div>


    @livewireScripts
    @stack('scripts')
    <!-- Include the Jodit JS Library -->
    <script src="//unpkg.com/jodit@4.1.16/es2021/jodit.min.js"></script>
</body>

</html>
