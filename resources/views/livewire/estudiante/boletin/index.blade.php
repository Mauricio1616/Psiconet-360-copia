<div class="max-w-7xl mx-auto p-6">

    {{-- Título --}}
    <div class="text-center mb-8">
        <h2 class="text-3xl sm:text-4xl font-extrabold text-indigo-800 mb-2">📰 Boletines Informativos</h2>
        <p class="text-gray-600 text-sm sm:text-base">
            Accede a las últimas noticias y comunicados importantes.
        </p>
    </div>

    <div class="flex flex-col sm:flex-row justify-center mb-8 gap-3">
        {{-- Buscador por texto --}}
        <div class="lg:mx-3 flex w-full sm:w-96 shadow-sm">
            <input type="text" wire:model.live.debounce.300ms="search"
                placeholder="Buscar por título, autor o descripción..."
                class="flex-1 px-4 py-2 border border-gray-300 border-r-0 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition" />

            <div class="bg-indigo-600 text-white px-4 py-2 rounded-r-lg flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
        </div>
    </div>


    {{-- Galería responsiva --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
        @forelse ($boletines as $boletin)
            <div
                class="relative group cursor-pointer border-4 border-white rounded-xl shadow-xl overflow-hidden hover:shadow-lg transition">
                {{-- Portada --}}
                @if ($boletin->imgBoletin)
                    <img src="{{ asset('storage/' . $boletin->imgBoletin) }}" alt="{{ $boletin->tituloBoletin }}"
                        class="w-full h-80 object-cover transition-transform duration-300 group-hover:scale-105">
                @else
                    <div
                        class="w-full h-80 flex flex-col items-center justify-center bg-gray-200 text-gray-400 p-4 text-center">
                        <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                            </path>
                        </svg>
                        <span class="text-sm font-bold">Sin Portada</span>
                    </div>
                @endif

                {{-- Overlay hover --}}
                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-60
                                flex flex-col items-center justify-center opacity-0 group-hover:opacity-100
                                transition duration-300 gap-3 p-4">

                    <h3 class="text-white text-center font-bold text-sm mb-2 line-clamp-3">
                        {{ $boletin->tituloBoletin }}
                    </h3>

                    @if($boletin->enlaceBoletin)
                        <a href="{{ Str::startsWith($boletin->enlaceBoletin, ['http://', 'https://']) ? $boletin->enlaceBoletin : 'https://' . $boletin->enlaceBoletin }}"
                            target="_blank"
                            class="text-white text-sm font-bold px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 transition flex items-center shadow-lg transform hover:scale-105">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                            </svg>
                            Ver Enlace
                        </a>
                    @endif

                    @if($boletin->pdfBoletin)
                        <a href="{{ asset('storage/' . $boletin->pdfBoletin) }}" target="_blank"
                            class="text-white text-sm font-bold px-4 py-2 rounded-lg bg-red-600 hover:bg-red-700 transition flex items-center shadow-lg transform hover:scale-105">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                            Ver PDF
                        </a>
                    @endif
                </div>

                {{-- Título (Bottom Label) --}}
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black via-black/70 to-transparent text-white
                                text-xs font-semibold p-3 pt-6 text-center truncate">
                    {{ $boletin->tituloBoletin }}
                    <div class="text-[10px] text-gray-300 font-normal mt-0.5">
                        {{ $boletin->autorBoletin }}
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center text-gray-600 py-10">
                <div class="flex flex-col items-center">
                    <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                        </path>
                    </svg>
                    <p class="text-lg font-medium">No se encontraron boletines disponibles.</p>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Paginación --}}
    <div class="mt-8">
        {{ $boletines->links() }}
    </div>

</div>