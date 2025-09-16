<!-- resources/views/layouts/feed.blade.php -->
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Feed</title>
    <script src="https://cdn.tailwindcss.com"></script>
    {{-- <link rel="stylesheet" href="{{ asset('css/colores.css') }}"> --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://kit.fontawesome.com/97cfb591ae.js" crossorigin="anonymous"></script>
    @livewireStyles
</head>

<body class="bg-gray-100">

    <!-- Navbar moderno -->
    <nav class="bg-c-pri shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex-shrink-0">
                    <a href="{{ route('feed') }}"
                        class="text-2xl font-bold text-white hover:text-white transition-colors">Psiconet-360</a>
                </div>

                <!-- Buscador -->
                <div class="hidden sm:flex flex-1 mx-6 relative max-w-md">
                    <input type="text" placeholder="Busca enPsiconet-360..."
                        class="w-full py-2.5 pl-4 pr-10 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-700 text-sm transition">
                    <i class="fas fa-search absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>

                <div class="flex-1"></div>

                <!-- Perfil, mensajes y notificaciones -->
                <div class="flex items-center space-x-4 relative">
                    <button
                        class="relative w-11 h-11 flex items-center justify-center rounded-full bg-blue-50 text-blue-600 hover:bg-blue-100 transition">
                        <i class="fa-solid fa-envelope text-lg"></i>

                        <span
                            class="absolute top-0 right-0 inline-block w-3 h-3 bg-red-500 rounded-full ring-2 ring-white"></span>
                    </button>

                    <button
                        class="relative w-11 h-11 flex items-center justify-center rounded-full bg-blue-50 text-blue-600 hover:bg-blue-100 transition">
                        <i class="fas fa-bell text-lg"></i>
                        <span
                            class="absolute top-0 right-0 inline-block w-3 h-3 bg-red-500 rounded-full ring-2 ring-white"></span>
                    </button>

                    <div class="relative">
                        <button id="profileBtn"
                            class="flex items-center cursor-pointer rounded-full transition transform ">
                            <div
                                class="relative w-12 h-12 rounded-full shadow-xl hover:shadow-2xl border-4 border-gradient-to-br from-blue-400 via-purple-500 to-pink-500 overflow-hidden">
                                <img src="{{ Auth::user()->profile_photo_url }}" alt="Perfil"
                                    class="w-full h-full object-cover rounded-full">
                            </div>
                            <i class="fas fa-caret-down text-gray-500 ml-2"></i>
                        </button>

                        <div id="profileMenu"
                            class="hidden absolute right-0 mt-2 w-48 bg-white shadow-lg rounded-lg py-2 z-50">
                            <a href="{{ route('profile.show') }}"
                                class="block px-4 py-2 text-gray-700 hover:bg-gray-100 transition">Mi perfil</a>
                            <form method="POST" action="{{ route('logout') }}" x-data>
                                @csrf
                                <a href="{{ route('logout') }}" @click.prevent="$root.submit();"
                                    class="block px-4 py-2 text-gray-700 hover:bg-gray-100 transition">Cerrar sesión</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="flex flex-1 overflow-hidden">
        <!-- Sidebar -->
        @livewire('sidebar-layout')
    </div>

    @livewireScripts
    <script>
        const profileBtn = document.getElementById('profileBtn');
        const profileMenu = document.getElementById('profileMenu');
        profileBtn.addEventListener('click', () => {
            profileMenu.classList.toggle('hidden');
        });
        window.addEventListener('click', (e) => {
            if (!profileBtn.contains(e.target) && !profileMenu.contains(e.target)) profileMenu.classList.add(
                'hidden');
        });
    </script>
</body>

</html>
