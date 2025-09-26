<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Psiconet-360</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script> --}}
    <script src="https://kit.fontawesome.com/97cfb591ae.js" crossorigin="anonymous"></script>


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
                            <img src="{{ Auth::user()->profile_photo_url }}" alt="Perfil"
                                class="w-12 h-12 object-cover rounded-full border-2 border-white shadow">
                            <i class="fas fa-caret-down text-gray-500 ml-2"></i>
                        </button>

                        <div x-show="open" @click.outside="open = false"
                            class="absolute right-0 mt-2 w-48 bg-white shadow-lg rounded-lg py-2 z-50">
                            <a href="{{ route('profile.show') }}" wire:navigate
                                class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Mi perfil</a>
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

    <!-- Layout fijo -->
    <div class="flex h-screen overflow-hidden">

        <!-- Sidebar -->
        <aside class="w-88 bg-white text-c-pri p-6 flex flex-col overflow-auto">
            <!-- Perfil -->
            <div class="flex items-center space-x-4 mb-8">
                <div class="w-12 h-12 rounded-full overflow-hidden border-2 border-c-pri">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/a/af/Tio_Douglas_Perfil.png" alt="Perfil"
                        class="w-full h-full object-cover">
                </div>
                <h2 class="text-xl font-bold truncate">{{ Auth::user()->name }}</h2>
            </div>
            <ul class="space-y-2 flex-1">
                @foreach ([
        'estudiante.feed' => ['icon' => 'fa-house', 'label' => 'Muro'],
        'estudiante.amigos' => ['icon' => 'fa-user-friends', 'label' => 'Amigos'],
        'estudiante.buscar' => ['icon' => 'fa-magnifying-glass', 'label' => 'Buscar Amigos'],
        'estudiante.consultas' => ['icon' => 'fa-comment-dots', 'label' => 'Consultas'],
        'estudiante.documentos.formales' => ['icon' => 'fa-file-alt', 'label' => 'Documentos Formales'],
    ] as $ruta => $info)
                    <li>
                        <a href="{{ route($ruta) }}" wire:navigate
                            class="w-full flex items-center px-4 py-2 rounded-lg transition
                           {{ request()->routeIs($ruta) ? 'bg-c-pri text-white font-semibold' : 'hover:bg-gray-100' }}">
                            <i class="fa-solid {{ $info['icon'] }} mr-3"></i> {{ $info['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
            <!-- Pie de Sidebar -->
            <div class="mt-auto text-sm text-gray-400">
                © 2025 Psiconet-360
            </div>
        </aside>

        <!-- Contenido dinámico -->
        <main class="flex-1 bg-gray-100 p-6 overflow-auto">
            {{ $slot }}
        </main>
    </div>
    @stack('scripts')
    @livewireScripts
</body>

</html>
