<div class="flex h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-800 text-white p-4">
        <h2 class="text-xl font-bold mb-4">Menú</h2>
        <ul class="space-y-2">
            <li>
                <button wire:click="seleccionarModulo('dashboard')"
                        class="w-full text-left px-4 py-2 rounded hover:bg-gray-700 {{ $modulo === 'dashboard' ? 'bg-gray-700' : '' }}">
                    Dashboard
                </button>
            </li>
            <li>
                <button wire:click="seleccionarModulo('reportes')"
                        class="w-full text-left px-4 py-2 rounded hover:bg-gray-700 {{ $modulo === 'reportes' ? 'bg-gray-700' : '' }}">
                    Reportes
                </button>
            </li>
            <li>
                <button wire:click="seleccionarModulo('usuarios')"
                        class="w-full text-left px-4 py-2 rounded hover:bg-gray-700 {{ $modulo === 'usuarios' ? 'bg-gray-700' : '' }}">
                    Usuarios
                </button>
            </li>
        </ul>
    </aside>

    <!-- Contenido -->
    <main class="flex-1 bg-gray-100 p-6">
    @if($modulo === 'dashboard')
        @livewire('dashboard-component')
    @elseif($modulo === 'reportes')
        @livewire('reportes-component')
    @elseif($modulo === 'usuarios')
        @livewire('usuarios-component')
    @endif
</main>

</div>
