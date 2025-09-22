<div class="flex h-screen">
    <aside style="width: 22rem" class="bg-white text-c-pri p-4 flex flex-col h-full overflow-auto scrollbar-hide">
        <!-- Perfil -->
        <div class="flex items-center space-x-4 mb-8">
            <div class="w-12 h-12 rounded-full overflow-hidden border-2 border-c-pri">
                <img src="https://upload.wikimedia.org/wikipedia/commons/a/af/Tio_Douglas_Perfil.png" alt="Perfil"
                     class="w-full h-full object-cover">
            </div>
            <h2 class="text-xl font-bold truncate">
                {{-- nombre de usuario  dinamico con auth--}}
            </h2>
        </div>

        <!-- Menú -->
        <ul class="space-y-2 flex-1">
            <li>
                <a wire:navigate href="{{ route('estudiante.feed') }}"
                   class="w-full flex items-center px-4 py-2 rounded-lg transition {{ request()->routeIs('estudiante.feed') ? 'bg-c-pri text-white shadow-md font-semibold' : 'bg-white text-c-pri hover:shadow hover:bg-gray-50' }}">
                    <i class="fa-solid fa-house mr-3"></i> Muroo
                </a>
            </li>
            <li>
                <a wire:navigate href="{{ route('estudiante.consultas') }}"
                   class="w-full flex items-center px-4 py-2 rounded-lg transition {{ request()->routeIs('estudiante.consultas') ? 'bg-c-pri text-white shadow-md font-semibold' : 'bg-white text-c-pri hover:shadow hover:bg-gray-50' }}">
                    <i class="fa-solid fa-comment-dots mr-3"></i> Consultas
                </a>
            </li>
            <li>
                <a wire:navigate href="{{ route('estudiante.amigos') }}"
                   class="w-full flex items-center px-4 py-2 rounded-lg transition {{ request()->routeIs('estudiante.amigos') ? 'bg-c-pri text-white shadow-md font-semibold' : 'bg-white text-c-pri hover:shadow hover:bg-gray-50' }}">
                    <i class="fa-solid fa-user-friends mr-3"></i> Amigos
                </a>
            </li>
            <li>
                <a wire:navigate href="{{ route('estudiante.buscar') }}"
                   class="w-full flex items-center px-4 py-2 rounded-lg transition {{ request()->routeIs('estudiante.buscar') ? 'bg-c-pri text-white shadow-md font-semibold' : 'bg-white text-c-pri hover:shadow hover:bg-gray-50' }}">
                    <i class="fa-solid fa-magnifying-glass mr-3"></i> Buscar Amigos
                </a>
            </li>
        </ul>

        <!-- Pie de Sidebar -->
        <div class="mt-auto text-sm text-gray-400 px-4 py-2">
            © 2025 Psiconet-360
        </div>
    </aside>
</div>
