<div class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">

    {{-- Título y Encabezado --}}
    <div class="text-center mb-10">
        <h2 class="text-4xl font-extrabold text-indigo-900 mb-3 tracking-tight">📚 Biblioteca Digital</h2>
        <p class="text-gray-500 max-w-2xl mx-auto text-base sm:text-lg leading-relaxed">
            Accede a nuestra amplia colección de recursos académicos. Filtra por área o asignatura para encontrar material relevante para tu formación.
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
                    placeholder="Buscar por título, autor o palabras clave..."
                    class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all text-sm shadow-sm" />
            </div>

            {{-- Filtros Select --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 w-full lg:w-auto">
                <div class="relative min-w-[200px]">
                    <select wire:model.live="selectedArea"
                        class="w-full pl-3 pr-10 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all text-sm shadow-sm appearance-none bg-white">
                        <option value="">Todas las Áreas</option>
                        @foreach ($areaLibros as $row)
                            <option value="{{ $row->areaLibro }}">{{ $row->areaLibro }}</option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                    </div>
                </div>

                <div class="relative min-w-[200px]">
                    <select wire:model.live="selectedAsignatura"
                        class="w-full pl-3 pr-10 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all text-sm shadow-sm appearance-none bg-white">
                        <option value="">Todas las Asignaturas</option>
                        @foreach ($asignaturaLibros as $row)
                            <option value="{{ $row->asignaturaLibro }}">{{ $row->asignaturaLibro }}</option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                    </div>
                </div>
            </div>

            {{-- Botones de Acción --}}
            <div class="flex gap-2 w-full lg:w-auto justify-end">
                <button wire:click="resetearSelect"
                    class="p-3 text-gray-500 hover:text-red-600 hover:bg-red-50 rounded-xl transition-all duration-300 group shadow-sm border border-gray-100"
                    title="Limpiar filtros">
                    <svg class="w-5 h-5 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                </button>
                @include('livewire.estudiante.biblioteca.create')
            </div>
        </div>
    </div>

    {{-- Estado de Carga --}}
    <div wire:loading.delay class="w-full flex justify-center mb-6">
        <div class="flex items-center space-x-2 text-indigo-600 font-medium bg-indigo-50 px-4 py-2 rounded-full border border-indigo-100 shadow-sm animate-pulse">
            <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span>Buscando recursos...</span>
        </div>
    </div>

    {{-- Galería de Libros --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6 sm:gap-8">
        @forelse ($libros as $libro)
            <div
                class="relative group bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-2xl transition-all duration-500 border border-transparent hover:border-indigo-100 transform hover:-translate-y-1">
                
                {{-- Portada --}}
                <div class="aspect-[3/4.2] overflow-hidden relative">
                    @if ($libro->portadaLibro)
                        <img src="{{ asset('storage/' . $libro->portadaLibro) }}" alt="{{ $libro->tituloLibro }}"
                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200 text-gray-400 p-4 text-center">
                            <svg class="w-12 h-12 mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                            <span class="text-xs font-bold uppercase tracking-wider">Sin Portada</span>
                        </div>
                    @endif

                    {{-- Botón Compartir (Esquina superior derecha) --}}
                    <button wire:click="compartir('{{ $libro->slug }}')"
                        class="absolute top-2 right-2 p-2 bg-white/90 backdrop-blur-sm text-gray-600 rounded-full shadow-lg opacity-0 group-hover:opacity-100 transition-all duration-300 hover:bg-indigo-600 hover:text-white z-20"
                        title="Compartir libro">
                        <i class="fa-solid fa-share-nodes text-xs"></i>
                    </button>

                    {{-- Overlay interactivo --}}
                    <div class="absolute inset-0 bg-indigo-900/60 opacity-0 group-hover:opacity-100 transition-all duration-400 flex flex-col items-center justify-center p-4 backdrop-blur-[2px]">
                        <button wire:click="abrirModal({{ $libro->id }})"
                            class="bg-white text-indigo-900 font-bold px-6 py-2.5 rounded-full shadow-lg transform translate-y-4 group-hover:translate-y-0 transition-all duration-500 hover:bg-indigo-50 active:scale-95">
                            Leer Ahora
                        </button>
                        @if($libro->areaLibro)
                            <span class="mt-4 text-[10px] text-indigo-100 font-medium uppercase tracking-widest">{{ $libro->areaLibro }}</span>
                        @endif
                    </div>
                </div>

                {{-- Información del Libro --}}
                <div class="p-4 bg-white">
                    <h3 class="font-bold text-gray-900 text-sm mb-1 line-clamp-2 leading-tight min-h-[2.5rem]">
                        {{ $libro->tituloLibro }}
                    </h3>
                    <div class="flex flex-col gap-1">
                        <p class="text-[11px] text-gray-500 font-medium truncate">
                            {{ $libro->autorLibro }}
                        </p>
                        @if($libro->asignaturaLibro)
                            <div class="flex items-center text-[10px] text-indigo-500 font-semibold bg-indigo-50 rounded px-2 py-0.5 w-fit mt-1">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                                </svg>
                                {{ Str::limit($libro->asignaturaLibro, 20) }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-20">
                <div class="flex flex-col items-center justify-center text-center">
                    <div class="bg-gray-50 rounded-full p-8 mb-6 shadow-inner">
                        <svg class="w-20 h-20 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <h4 class="text-xl font-bold text-gray-900 mb-2">No se encontraron resultados</h4>
                    <p class="text-gray-500 max-w-sm mx-auto">
                        Prueba ajustando los filtros o intentando con palabras clave diferentes.
                    </p>
                    <button wire:click="resetearSelect" class="mt-6 text-indigo-600 font-bold hover:text-indigo-800 transition-colors">
                        Ver todos los libros
                    </button>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Paginación --}}
    @if($libros->hasPages())
        <div class="mt-12 flex justify-center">
            <div class="bg-white px-4 py-3 rounded-2xl shadow-sm border border-gray-100">
                {{ $libros->links() }}
            </div>
        </div>
    @endif

    {{-- Modal para ver libro --}}
    @include('livewire.estudiante.biblioteca.view')
</div>
