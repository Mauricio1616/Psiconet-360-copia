<div class="sm:hidden bottom-0 left-0 right-0 bg-white border-t border-gray-200 px-2 py-1">
    <ul class="flex items-center justify-around ">
        @php
            $links = [
                'estudiante.feed' => ['icon' => 'fa-house', 'label' => 'Muro'],
                // 'estudiante.amigos' => ['icon' => 'fa-user-friends', 'label' => 'Amigos'],
                'estudiante.buscar' => ['icon' => 'fa-magnifying-glass', 'label' => 'Buscar'],
                'estudiante.consultas' => ['icon' => 'fa-comment-dots', 'label' => 'Consultas'],
                'estudiante.documentos.formales' => ['icon' => 'fa-file-alt', 'label' => 'Docs'],
                'estudiante.menu' => ['icon' => 'fa-solid fa-bars', 'label' => 'Menú'],
            ];
        @endphp

        @foreach ($links as $ruta => $info)
            <li>
                <a href="{{ route($ruta) }}" wire:navigate @class([
                    'flex flex-col items-center justify-center w-14 h-14 rounded-lg transition',
                    'text-c-pri bg-c-pri/10' => request()->routeIs($ruta), // activo
                    'text-gray-600 hover:bg-gray-100' => !request()->routeIs($ruta),
                ])>
                    <i class="fa-solid {{ $info['icon'] }} text-xl"></i>
                    @if ($togleNav)
                        <span class="text-[10px] mt-1">{{ $info['label'] }}</span>
                    @endif
                </a>
            </li>
        @endforeach
    </ul>
</div>
