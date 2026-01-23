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
                                        <a href="{{ asset('storage/' . $boletin->pdfBoletin) }}" target="_blank"
                                            class="bg-red-600 hover:bg-red-700 text-white text-xs font-bold py-2 px-4 rounded-full shadow-lg transform scale-90 hover:scale-105 transition-all w-full text-center">
                                            LEER PDF
                                        </a>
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
</div>
