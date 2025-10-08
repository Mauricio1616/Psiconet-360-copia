<div>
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

                    {{-- campana y menu --}}
                    <div class="relative">
                        <!-- Botón campana -->
                        <button wire:click="toggleDropdown"
                            class="relative w-11 h-11 flex items-center justify-center rounded-full bg-blue-50 text-blue-600 hover:bg-blue-100">
                            <i class="fas fa-bell text-lg"></i>

                            @if ($unreadNotifications->count() > 0)
                                <span
                                    class="absolute -top-1 -right-1 min-w-[18px] h-[18px] bg-red-500 text-white text-xs font-bold rounded-full flex items-center justify-center ring-2 ring-white">
                                    {{ $unreadNotifications->count() }}
                                </span>
                            @endif
                        </button>

                        <!-- Dropdown Notificaciones -->
                        @if ($openDropdown)
                            <div
                                class="absolute right-0 mt-2 w-80 bg-white border border-gray-200 rounded-lg shadow-lg z-50">
                                <div class="p-3">
                                    <h2 class="text-base font-semibold">🔔 Notificaciones</h2>
                                </div>

                                @if ($allNotifications->isEmpty())
                                    <p class="text-gray-500 text-sm px-3 pb-3">No tienes notificaciones pendientes.</p>
                                @else
                                    <ul class="max-h-60 overflow-y-auto divide-y divide-gray-200">
                                        @foreach ($allNotifications as $notification)
                                            <li wire:click="mostrarRespuesta('{{ $notification->id }}')"
                                                class="px-3 py-2 text-sm cursor-pointer hover:bg-gray-50
            {{ is_null($notification->read_at) ? 'bg-blue-50 font-semibold' : 'text-gray-500' }}">

                                                <b>Respuesta a su consulta:</b>
                                                {{ $notification->data['mensaje'] ?? 'Tienes una nueva consulta respondida' }}
                                                <br>
                                                <small
                                                    class="text-gray-400">{{ $notification->created_at->diffForHumans() }}</small>
                                            </li>
                                        @endforeach
                                    </ul>

                                @endif
                            </div>
                        @endif
                    </div>
                    {{-- campana y menu --}}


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
</div>
