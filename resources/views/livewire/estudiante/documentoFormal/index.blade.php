<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    {{-- alert --}}
    @include('components.alert')
    
    {{-- modal --}}
    @include('livewire.estudiante.documentoFormal.viewPdf')

    {{-- Contenido principal --}}
    <div class="text-center mb-12 px-4 sm:px-0">
        <h2 class="text-3xl sm:text-4xl font-extrabold text-indigo-700 mb-4 drop-shadow-md">
            Repositorio de Documentos de Psicología
        </h2>
        <p class="text-gray-600 text-base sm:text-lg max-w-2xl mx-auto">
            Encuentra artículos, investigaciones, guías y material académico de psicología organizados para tu consulta.
        </p>
    </div>

    {{-- Buscador y Filtros --}}
    <div class="mb-10 max-w-xl mx-auto">
        <div class="relative group">
            <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400 group-focus-within:text-indigo-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </span>
            <input type="text" wire:model.live.debounce.400ms="search"
                placeholder="Buscar por título o descripción..."
                class="w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-2xl shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all text-sm outline-none" />
        </div>
    </div>

    {{-- Cuadrícula de Documentos --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-4 gap-8">
        @forelse ($docs as $doc)
            <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col relative group border border-gray-100">
                
                {{-- Badge de Anclado --}}
                @if($doc->is_pinned)
                    <div class="absolute top-3 left-3 z-10 bg-indigo-600 text-white px-2 py-1 rounded-lg shadow-lg flex items-center gap-1 text-[10px] font-bold uppercase tracking-wider">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" />
                        </svg>
                        Anclado
                    </div>
                @endif

                {{-- Botón de Anclar (Solo Admin/Administrativo) --}}
                @hasanyrole('administrador|administrativo')
                    <button wire:click="togglePin({{ $doc->id }})" 
                        class="absolute top-3 right-3 z-10 p-2 rounded-full transition-all duration-300 {{ $doc->is_pinned ? 'bg-indigo-600 text-white' : 'bg-white/80 text-gray-400 hover:text-indigo-600 backdrop-blur-sm' }} shadow-md">
                        <svg class="w-4 h-4" fill="{{ $doc->is_pinned ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                        </svg>
                    </button>
                @endhasanyrole

                {{-- Carátula --}}
                <div wire:click="abrirModal({{ $doc->id }})" class="cursor-pointer overflow-hidden aspect-[5/7] bg-gray-50 relative">
                    @if ($doc->caratulaDF)
                        <img src="{{ asset('storage/' . $doc->caratulaDF) }}" alt="{{ $doc->tituloDF }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center">
                            <svg class="w-16 h-16 text-indigo-200 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <span class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Sin Portada</span>
                        </div>
                    @endif
                    
                    {{-- Hover Overlay --}}
                    <div class="absolute inset-0 bg-indigo-900/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                        <span class="bg-white text-indigo-900 px-4 py-2 rounded-full text-xs font-bold shadow-xl transform translate-y-4 group-hover:translate-y-0 transition-transform">Leer Documento</span>
                    </div>
                </div>

                {{-- Información --}}
                <div class="p-4 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-gray-800 line-clamp-2 leading-snug mb-2 group-hover:text-indigo-600 transition-colors">
                            {{ $doc->tituloDF }}
                        </h3>
                        @if($doc->descripcionDF)
                            <p class="text-[11px] text-gray-500 line-clamp-2">
                                {{ $doc->descripcionDF }}
                            </p>
                        @endif
                    </div>
                    
                    <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between">
                        <button wire:click="abrirModal({{ $doc->id }})" 
                            class="text-indigo-600 font-bold text-[11px] hover:text-indigo-800 transition-colors flex items-center gap-1">
                            <i class="fa-solid fa-eye"></i> Leer ahora
                        </button>
                        
                        <button wire:click="compartir('{{ $doc->slug }}')" 
                            class="text-gray-400 hover:text-indigo-600 transition-colors p-1.5 rounded-lg hover:bg-indigo-50"
                            title="Compartir documento">
                            <i class="fa-solid fa-share-nodes text-sm"></i>
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-20 flex flex-col items-center justify-center text-center">
                <div class="bg-gray-50 rounded-full p-8 mb-4">
                    <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <h4 class="text-lg font-bold text-gray-900">No se encontraron documentos</h4>
                <p class="text-sm text-gray-500 mt-1">Intenta con otros términos de búsqueda.</p>
            </div>
        @endforelse
    </div>

    {{-- Paginación --}}
    <div class="mt-12 flex justify-center">
        {{ $docs->links() }}
    </div>
</div>
