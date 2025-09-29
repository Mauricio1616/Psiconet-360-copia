<div class="flex h-screen overflow-hidden ">
    {{-- boton para ocultar --}}
    {{-- <button>
        <i class="fa-solid fa-bars text-2xl m-4 cursor-pointer"  wire:click="$toggle('togleNav')"></i>
    </button> --}}



    @if ($togleNav == true)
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
    @endif
</div>
