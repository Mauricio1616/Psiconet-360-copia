<div class="flex h-screen">

    <!-- Sidebar fijo con scroll independiente -->
<aside style="width: 22rem" class=" bg-white text-c-pri p-4 flex flex-col h-full overflow-auto scrollbar-hide">
    <!-- Perfil -->
    <div class="flex items-center space-x-4 mb-8">
        <div class="w-12 h-12 rounded-full overflow-hidden border-2 border-c-pri">
            <img src="https://upload.wikimedia.org/wikipedia/commons/a/af/Tio_Douglas_Perfil.png"
                 alt="Perfil" class="w-full h-full object-cover">
        </div>
        <h2 class="text-xl font-bold truncate">Wilder Poma</h2>
    </div>

    <!-- Menú -->
    <ul class="space-y-2 flex-1">
        <li>
            <button wire:click="seleccionarModulo('dashboard')"
                class="w-full flex items-center px-4 py-2 rounded-lg transition
                       {{ $modulo === 'dashboard' ? 'bg-c-pri text-white shadow-md font-semibold' : 'bg-white text-c-pri hover:shadow hover:bg-gray-50' }}">
                <i class="fa-solid fa-house mr-3"></i>
                Muro
            </button>
        </li>
        <li>
            <button wire:click="seleccionarModulo('reportes')"
                class="w-full flex items-center px-4 py-2 rounded-lg transition
                       {{ $modulo === 'reportes' ? 'bg-c-pri text-white shadow-md font-semibold' : 'bg-white text-c-pri hover:shadow hover:bg-gray-50' }}">
                <i class="fa-solid fa-user-friends mr-3"></i>
                Amigos
            </button>
        </li>
        <li>
            <button wire:click="seleccionarModulo('usuarios')"
                class="w-full flex items-center px-4 py-2 rounded-lg transition
                       {{ $modulo === 'usuarios' ? 'bg-c-pri text-white shadow-md font-semibold' : 'bg-white text-c-pri hover:shadow hover:bg-gray-50' }}">
                <i class="fa-solid fa-magnifying-glass mr-3"></i>
                Buscar Amigos
            </button>
        </li>
        <li>
            <button wire:click="seleccionarModulo('consultas')"
                class="w-full flex items-center px-4 py-2 rounded-lg transition
                       {{ $modulo === 'consultas' ? 'bg-c-pri text-white shadow-md font-semibold' : 'bg-white text-c-pri hover:shadow hover:bg-gray-50' }}">
                <i class="fa-solid fa-comment-dots mr-3"></i>
                Consultas
            </button>
        </li>
    </ul>

    <!-- Pie de Sidebar -->
    <div class="mt-auto text-sm text-gray-400 px-4 py-2">
        © 2025 Psiconet-360
    </div>
</aside>

    <!-- Contenido principal independiente -->
    <main style="width: 60rem"  class="flex-1 bg-gray-100 p-6 overflow-auto hover:overflow-auto">
        @if($modulo === 'dashboard')
            @livewire('dashboard-component')
        @elseif($modulo === 'reportes')
            @livewire('reportes-component')
        @elseif($modulo === 'usuarios')
            @livewire('usuarios-component')
         @elseif($modulo === 'consultas')
            {{-- @include('livewire.estudiante.consultas.index') --}}
            @livewire('estudiante.consultas.index')
        @endif
    </main>
</div>
