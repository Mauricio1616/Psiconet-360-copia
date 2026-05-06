<div>
    <section class="max-w-7xl mx-auto px-6 py-12">
        <div class="text-center mb-16">
            <h1 class="text-4xl font-bold text-gray-800 tracking-tight">Boletines Informativos</h1>
            <p class="text-gray-500 mt-3 max-w-2xl mx-auto text-lg">
                Mantente informado con nuestras últimas publicaciones y comunicados.
            </p>
        </div>

        @if($boletines->count() > 0)
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-x-8 gap-y-16">
                @foreach($boletines as $boletin)
                    <div class="group relative flex flex-col items-center">

                        <!-- EFFECT 3D BOOK -->
                        <div
                            class="relative w-full max-w-[200px] aspect-[2/3] transition-transform duration-500 transform hover:-translate-y-4 hover:rotate-2 perspective-1000">

                            <!-- Book Cover -->
                            <div
                                class="absolute inset-0 bg-white rounded-r-md rounded-l-sm shadow-2xl overflow-hidden z-10 border-l-4 border-gray-800/20">
                                @if($boletin->imgBoletin)
                                    <img src="{{ asset('storage/' . $boletin->imgBoletin) }}" alt="{{ $boletin->tituloBoletin }}"
                                        class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-[#0a2f6b] flex flex-col justify-between p-4 text-white">
                                        <div class="text-xs opacity-50 font-bold tracking-widest uppercase">Boletín</div>
                                        <div class="text-center font-serif leading-tight">
                                            {{ Str::limit($boletin->tituloBoletin, 40) }}
                                        </div>
                                        <div class="text-center">
                                            <div
                                                class="w-8 h-8 mx-auto border-2 border-white/30 rounded-full flex items-center justify-center">
                                                <span class="text-xs font-bold">{{ substr($boletin->autorBoletin, 0, 1) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- Spine Highlight (Shiny left edge) -->
                                <div
                                    class="absolute top-0 bottom-0 left-0 w-2 bg-gradient-to-r from-white/40 to-transparent z-20 pointer-events-none">
                                </div>

                                <!-- Overlay on Hover -->
                                <div
                                    class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col items-center justify-center space-y-3 p-4 backdrop-blur-[2px]">
                                    @if($boletin->pdfBoletin)
                                        <button wire:click="openModal({{ $boletin->id }})"
                                            class="bg-red-600 hover:bg-red-700 text-white text-xs font-bold py-2 px-4 rounded-full shadow-lg transform scale-90 hover:scale-105 transition-all w-full text-center">
                                            LEER PDF
                                        </button>
                                    @endif
                                    @if($boletin->enlaceBoletin)
                                        <a href="{{ $boletin->enlaceBoletin }}" target="_blank"
                                            class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold py-2 px-4 rounded-full shadow-lg transform scale-90 hover:scale-105 transition-all w-full text-center">
                                            VER ENLACE
                                        </a>
                                    @endif
                                </div>
                            </div>

                            <!-- Book Pages Effect (Right side depth) -->
                            <div
                                class="absolute top-1 bottom-1 -right-2 w-4 bg-gray-100 border border-gray-300 rounded-r-sm shadow-sm z-0 transform translate-x-1 translate-y-1">
                            </div>
                            <div
                                class="absolute top-2 bottom-2 -right-3 w-4 bg-white border border-gray-200 rounded-r-sm shadow-md z-0 transform translate-x-1 translate-y-1">
                            </div>
                        </div>

                        <!-- Book Shadow Base -->
                        <div
                            class="w-[80%] h-4 bg-black/20 blur-md rounded-[100%] mt-[-10px] opacity-0 group-hover:opacity-60 transition-opacity duration-500">
                        </div>

                        <!-- Metadata -->
                        <div class="mt-5 text-center px-2 w-full">
                            <h3
                                class="font-bold text-gray-900 leading-tight text-sm mb-1 line-clamp-2 min-h-[2.5em] group-hover:text-[#0a2f6b] transition-colors">
                                {{ $boletin->tituloBoletin }}
                            </h3>
                            <p class="text-xs text-gray-500 font-medium">
                                {{ $boletin->autorBoletin }}
                            </p>
                            <p class="text-[10px] text-gray-400 mt-1 uppercase tracking-wide">
                                {{ $boletin->created_at->format('Y') }}
                            </p>
                        </div>

                    </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="flex flex-col items-center justify-center py-20 text-gray-400">
                <div
                    class="w-24 h-32 bg-gray-100 border-2 border-dashed border-gray-300 rounded mb-4 flex items-center justify-center">
                    <svg class="w-10 h-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                        </path>
                    </svg>
                </div>
                <p>No hay boletines publicados aún.</p>
            </div>
        @endif
    </section>

    {{-- Enhanced Modal Preview PDF --}}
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
                                    <div class="aspect-[3/4] rounded-xl shadow-lg border border-gray-100 overflow-hidden bg-gray-50 relative group">
                                        @if($selectedBoletin->imgBoletin)
                                            <img src="{{ asset('storage/' . $selectedBoletin->imgBoletin) }}" 
                                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                                        @else
                                            <div class="absolute inset-0 flex flex-col items-center justify-center text-gray-300 bg-gray-50">
                                                <svg class="w-16 h-16 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                                <span class="text-xs font-medium uppercase tracking-wider">Sin Portada</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                {{-- Details --}}
                                <div class="flex-1 space-y-6">
                                    <div>
                                        <h2 class="text-2xl sm:text-4xl font-extrabold text-gray-900 leading-tight tracking-tight">
                                            {{ $selectedBoletin->tituloBoletin }}
                                        </h2>
                                        <div class="mt-3 flex flex-wrap items-center gap-3 text-sm">
                                            <div class="inline-flex items-center px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 font-medium">
                                                <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                </svg>
                                                {{ $selectedBoletin->autorBoletin }}
                                            </div>
                                            <span class="text-gray-300">|</span>
                                            <span class="text-gray-500 flex items-center">
                                                <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                {{ $selectedBoletin->created_at->format('d M, Y') }}
                                            </span>
                                        </div>
                                    </div>

                                    <div class="prose prose-sm text-gray-600">
                                        <h4 class="text-xs font-bold text-gray-900 uppercase tracking-widest mb-2 border-b border-gray-100 pb-1">Descripción</h4>
                                        <p class="leading-relaxed">
                                            {{ $selectedBoletin->descripcionBoletin }}
                                        </p>
                                    </div>

                                    @if($selectedBoletin->staff)
                                        <div class="pt-4 mt-4 border-t border-gray-100">
                                            <h4 class="text-xs font-bold text-gray-900 uppercase tracking-widest mb-3">Staff / Créditos</h4>
                                            <div class="prose prose-sm prose-indigo text-gray-600 bg-gray-50/50 p-4 rounded-lg border border-gray-100">
                                                {!! $selectedBoletin->staff !!}
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- PDF Preview Section --}}
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/80 backdrop-blur-sm flex justify-between items-center sticky top-0 z-10">
                                <h3 class="font-bold text-gray-800 flex items-center text-lg">
                                    <svg class="w-5 h-5 mr-2 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    Vista Previa del Documento
                                </h3>
                                <a href="{{ asset('storage/' . $selectedBoletin->pdfBoletin) }}" target="_blank"
                                   class="text-xs font-medium text-indigo-600 hover:text-indigo-800 flex items-center">
                                    Abrir en nueva pestaña
                                    <svg class="w-3 h-3 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                </a>
                            </div>
                            <div class="h-[800px] bg-gray-100 relative group">
                                <div class="absolute inset-0 flex items-center justify-center pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity bg-black/5 z-0">
                                </div>
                                <iframe src="{{ asset('storage/' . $selectedBoletin->pdfBoletin) }}" 
                                        class="w-full h-full relative z-10" 
                                        frameborder="0">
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
