<div>
    <header class="bg-white shadow px-4 md:px-6 py-3 flex items-center justify-between">
        <h1 class="text-gray-700 font-semibold text-lg mx-6 px-2">{{ $title ?? 'Panel de Administrador' }}</h1>

        <div class="relative" wire:poll.visible.30s="cargarNotificaciones">
            <!-- Botón campanita -->
            <button id="notiDropdown" class="relative text-gray-700 hover:text-indigo-600 transition">
                <i class="fas fa-bell text-xl " style="width: 30px"></i>
                @if($unread && $unread->count())
                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                        {{ $unread->count() }}
                    </span>
                @endif
            </button>

            <!-- Dropdown -->
            <div id="notiMenu" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg border z-50">
                <div class="px-4 py-2 border-b text-sm font-semibold text-gray-700">
                    Notificaciones
                </div>

                <ul class="max-h-96 overflow-y-auto">
                    @forelse($unread as $n)
                        <li class="flex justify-between items-center px-4 py-2 border-b text-sm hover:bg-gray-100">
                            <div>
                                <b>{{ $n->data['titulo'] ?? 'Nueva notificación' }}</b><br>
                                <span class="text-gray-600">{{ $n->data['mensaje'] ?? '' }}</span><br>
                                <small class="text-gray-400">{{ $n->created_at->diffForHumans() }}</small>
                            </div>
                            <button type="button"
                                class="text-xs text-indigo-600 hover:underline"
                                wire:click="marcarComoLeida('{{ $n->id }}')">
                                Atender
                            </button>
                        </li>
                    @empty
                        <li class="px-4 py-2 text-gray-500 text-sm">Sin notificaciones</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </header>
</div>

@push('scripts')
    <script>
        const btn = document.getElementById('notiDropdown');
        const menu = document.getElementById('notiMenu');

        btn?.addEventListener('click', e => {
            e.stopPropagation();
            menu.classList.toggle('hidden');
        });

        document.addEventListener('click', e => {
            if (!btn?.contains(e.target) && !menu?.contains(e.target)) {
                menu?.classList.add('hidden');
            }
        });
    </script>
@endpush
