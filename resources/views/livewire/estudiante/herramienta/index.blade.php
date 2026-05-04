<div class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">

    {{-- Título y Encabezado --}}
    <div class="text-center mb-10">
        <h2 class="text-4xl font-extrabold text-indigo-900 mb-3 tracking-tight">🛠️ Herramientas Académicas</h2>
        <p class="text-gray-500 max-w-2xl mx-auto text-base sm:text-lg leading-relaxed">
            Descubre y comparte herramientas digitales, recursos y enlaces útiles para potenciar tu formación académica.
        </p>
    </div>

    {{-- Filtros y Buscador --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-6 mb-10">
        <div class="flex flex-col lg:flex-row items-center gap-4">
            
            {{-- Buscador Principal --}}
            <div class="relative w-full lg:flex-1">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </span>
                <input type="text" wire:model.live.debounce.400ms="search"
                    placeholder="Buscar por nombre, autor o descripción..."
                    class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all text-sm shadow-sm" />
            </div>

            {{-- Botones de Acción --}}
            <!-- cualquier rol menos los estudiantes -->
            @if(!Auth::user()->hasRole('estudiante'))
                <div class="flex gap-2 w-full lg:w-auto justify-end">
                    @include('livewire.estudiante.herramienta.create')
                </div>
            @endif
        </div>
    </div>

    {{-- Estado de Carga --}}
    <div wire:loading.delay class="w-full flex justify-center mb-6">
        <div class="flex items-center space-x-2 text-indigo-600 font-medium bg-indigo-50 px-4 py-2 rounded-full border border-indigo-100 shadow-sm animate-pulse">
            <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span>Buscando herramientas...</span>
        </div>
    </div>

    {{-- Galería de Herramientas --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse ($herramientas as $h)
            <div class="relative group bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-2xl transition-all duration-500 border border-transparent hover:border-indigo-100 transform hover:-translate-y-1 flex flex-col">
                
                {{-- Portada / Preview --}}
                <div class="aspect-square overflow-hidden relative bg-gray-100">
                    @if ($h->portada)
                        <img src="{{ asset('storage/' . $h->portada) }}" alt="{{ $h->nombreHerramienta }}"
                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center text-indigo-300">
                            <i class="fa-solid fa-screwdriver-wrench text-5xl opacity-40"></i>
                        </div>
                    @endif

                    {{-- Botón Compartir --}}
                    <button wire:click="compartir('{{ $h->slug }}')"
                        class="absolute top-2 right-2 p-2 bg-white/90 backdrop-blur-sm text-gray-600 rounded-full shadow-lg opacity-0 group-hover:opacity-100 transition-all duration-300 hover:bg-indigo-600 hover:text-white z-20"
                        title="Compartir herramienta">
                        <i class="fa-solid fa-share-nodes text-xs"></i>
                    </button>

                    <div class="absolute inset-0 bg-indigo-900/40 opacity-0 group-hover:opacity-100 transition-all duration-400 flex items-center justify-center backdrop-blur-[1px]">
                         <button wire:click="abrirModal({{ $h->id }})"
                            class="bg-white text-indigo-900 font-bold px-5 py-2 rounded-full shadow-lg transform translate-y-2 group-hover:translate-y-0 transition-all duration-500 hover:bg-indigo-50">
                            Ver Detalles
                        </button>
                    </div>
                </div>

                {{-- Info --}}
                <div class="p-5 flex-1 flex flex-col">
                    <h3 class="font-bold text-gray-900 text-base mb-1 line-clamp-1">
                        {{ $h->nombreHerramienta }}
                    </h3>
                    <p class="text-xs text-gray-500 mb-3 line-clamp-2">
                        {{ $h->descripcion }}
                    </p>
                    
                    <div class="mt-auto pt-3 border-t border-gray-50 flex items-center justify-between">
                        <span class="text-[10px] font-semibold text-indigo-600 uppercase tracking-wider bg-indigo-50 px-2 py-0.5 rounded">
                            {{ $h->autor ?? 'Anónimo' }}
                        </span>
                        @if($h->enlace)
                            <a href="{{ $h->enlace }}" target="_blank" class="text-indigo-600 hover:text-indigo-800 text-xs font-bold flex items-center gap-1">
                                <i class="fa-solid fa-up-right-from-square"></i> Abrir
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @empty
             <div class="col-span-full py-20 text-center">
                <div class="bg-gray-50 rounded-full p-8 mb-4 inline-block">
                    <i class="fa-solid fa-box-open text-5xl text-gray-200"></i>
                </div>
                <h4 class="text-lg font-bold text-gray-900">No hay herramientas registradas</h4>
                <p class="text-sm text-gray-500 mt-1">Sé el primero en compartir una herramienta útil.</p>
            </div>
        @endforelse
    </div>

    {{-- Paginación --}}
    <div class="mt-12 flex justify-center">
        {{ $herramientas->links() }}
    </div>

    {{-- Modales --}}
    @include('livewire.estudiante.herramienta.view')
</div>
