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
                        <button wire:click="openModal({{ $boletin->id }})"
                            class="text-white text-sm font-bold px-4 py-2 rounded-lg bg-red-600 hover:bg-red-700 transition flex items-center shadow-lg transform hover:scale-105">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                            Ver PDF
                        </button>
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

    {{-- Modal Preview PDF --}}
    @if($showModal && $selectedBoletin)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6"
            style="background-color: rgba(0,0,0,0.75);">
            <div
                class="bg-white rounded-xl shadow-2xl w-full max-w-5xl h-[90vh] flex flex-col overflow-hidden animate-fade-in-up">

                {{-- Modal Header --}}
                <div class="flex justify-between items-center p-4 border-b border-gray-200 bg-gray-50">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800 line-clamp-1"
                            title="{{ $selectedBoletin->tituloBoletin }}">
                            {{ $selectedBoletin->tituloBoletin }}
                        </h3>
                        <p class="text-sm text-gray-500">{{ $selectedBoletin->autorBoletin }}</p>
                    </div>
                    <button wire:click="closeModal"
                        class="text-gray-400 hover:text-gray-600 focus:outline-none p-2 rounded-full hover:bg-gray-200 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                            </path>
                        </svg>
                    </button>
                </div>

                {{-- Modal Body --}}
                <div class="flex-1 bg-gray-50 overflow-y-auto p-4 sm:p-8 custom-scrollbar">
                    <div class="max-w-5xl mx-auto space-y-8">

                        {{-- Presentation Section --}}
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
                            <div class="flex flex-col md:flex-row gap-8">
                                {{-- Cover Image --}}
                                <div class="w-full md:w-1/3 flex-shrink-0">
                                    <div
                                        class="aspect-[3/4] rounded-xl shadow-lg border border-gray-100 overflow-hidden bg-gray-50 relative group">
                                        @if($selectedBoletin->imgBoletin)
                                            <img src="{{ asset('storage/' . $selectedBoletin->imgBoletin) }}"
                                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                                        @else
                                            <div
                                                class="absolute inset-0 flex flex-col items-center justify-center text-gray-300 bg-gray-50">
                                                <svg class="w-16 h-16 mb-2" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                    </path>
                                                </svg>
                                                <span class="text-xs font-medium uppercase tracking-wider">Sin Portada</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                {{-- Details --}}
                                <div class="flex-1 space-y-6">
                                    <div>
                                        <h2
                                            class="text-2xl sm:text-4xl font-extrabold text-gray-900 leading-tight tracking-tight">
                                            {{ $selectedBoletin->tituloBoletin }}
                                        </h2>
                                        <div class="mt-3 flex flex-wrap items-center gap-3 text-sm">
                                            <div
                                                class="inline-flex items-center px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 font-medium">
                                                <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                </svg>
                                                {{ $selectedBoletin->autorBoletin }}
                                            </div>
                                            <span class="text-gray-300">|</span>
                                            <span class="text-gray-500 flex items-center">
                                                <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                {{ $selectedBoletin->created_at->format('d M, Y') }}
                                            </span>
                                        </div>
                                    </div>

                                    <div class="prose prose-sm text-gray-600">
                                        <h4
                                            class="text-xs font-bold text-gray-900 uppercase tracking-widest mb-2 border-b border-gray-100 pb-1">
                                            Descripción</h4>
                                        <p class="leading-relaxed">
                                            {{ $selectedBoletin->descripcionBoletin }}
                                        </p>
                                    </div>

                                    @if($selectedBoletin->staff)
                                        <div class="pt-4 mt-4 border-t border-gray-100">
                                            <h4 class="text-xs font-bold text-gray-900 uppercase tracking-widest mb-3">Staff /
                                                Créditos</h4>
                                            <div
                                                class="prose prose-sm prose-indigo text-gray-600 bg-gray-50/50 p-4 rounded-lg border border-gray-100">
                                                {!! $selectedBoletin->staff !!}
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- PDF Preview Section --}}
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                            <div
                                class="px-6 py-4 border-b border-gray-100 bg-gray-50/80 backdrop-blur-sm flex justify-between items-center sticky top-0 z-10">
                                <h3 class="font-bold text-gray-800 flex items-center text-lg">
                                    <svg class="w-5 h-5 mr-2 text-red-500" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    Vista Previa del Documento
                                </h3>
                                <a href="{{ asset('storage/' . $selectedBoletin->pdfBoletin) }}" target="_blank"
                                    class="text-xs font-medium text-indigo-600 hover:text-indigo-800 flex items-center">
                                    Abrir en nueva pestaña
                                    <svg class="w-3 h-3 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                </a>
                            </div>
                            <div class="h-[800px] bg-gray-100 relative group">
                                <div
                                    class="absolute inset-0 flex items-center justify-center pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity bg-black/5 z-0">
                                </div>
                                <iframe src="{{ asset('storage/' . $selectedBoletin->pdfBoletin) }}"
                                    class="w-full h-full relative z-10" frameborder="0">
                                </iframe>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Modal Footer --}}
                <div class="p-4 border-t border-gray-200 bg-white flex justify-end">
                    <button wire:click="closeModal"
                        class="px-5 py-2.5 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-100 transition">
                        Cerrar
                    </button>
                    <a href="{{ asset('storage/' . $selectedBoletin->pdfBoletin) }}"
                        download="Boletin-{{ Str::slug($selectedBoletin->tituloBoletin) }}.pdf"
                        class="ml-3 px-5 py-2.5 rounded-lg text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 shadow-md flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        Descargar
                    </a>
                </div>
            </div>
        </div>
    @endif

</div>