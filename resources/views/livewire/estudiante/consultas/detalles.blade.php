@if ($openModal && $selectedConsulta)
    <div class="fixed inset-0 z-[70] flex items-center justify-center p-4 sm:p-6 lg:p-8">
        {{-- Fondo con desenfoque --}}
        <div class="absolute inset-0 bg-indigo-950/60 backdrop-blur-md transition-opacity duration-300" wire:click="cerrarModal"></div>

        {{-- Contenedor del Chat Institucional --}}
        <div class="relative bg-white rounded-[2.5rem] shadow-2xl w-full max-w-2xl z-10 flex flex-col h-[85vh] sm:h-[80vh] overflow-hidden animate-in fade-in zoom-in duration-300">

            {{-- CABECERA: Perfil Institucional (Estilo WhatsApp) --}}
            <div class="px-6 py-4 bg-indigo-900 text-white flex items-center justify-between shadow-lg relative z-20">
                <div class="flex items-center gap-4">
                    <button wire:click="cerrarModal" class="sm:hidden text-white/80 hover:text-white transition-colors">
                        <i class="fa-solid fa-arrow-left text-lg"></i>
                    </button>
                    <div class="relative">
                        <div class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center border border-white/30 overflow-hidden backdrop-blur-sm">
                            <img src="{{ asset('img/logo-h.png') }}" class="h-8 object-contain brightness-0 invert" alt="Logo">
                        </div>
                        <div class="absolute bottom-0 right-0 w-3.5 h-3.5 bg-green-500 border-2 border-indigo-900 rounded-full shadow-sm"></div>
                    </div>
                    <div>
                        <h3 class="font-black text-sm sm:text-base leading-tight tracking-tight">Atención Estudiantil</h3>
                        <p class="text-[10px] text-indigo-200 font-bold uppercase tracking-widest flex items-center gap-1.5 mt-0.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-indigo-300 animate-pulse"></span>
                            En Línea - Consulta #00{{ $selectedConsulta->id }}
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <button onclick="window.print()" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-white/20 transition-all">
                        <i class="fa-solid fa-print text-sm"></i>
                    </button>
                    <button wire:click="cerrarModal" class="hidden sm:flex w-10 h-10 rounded-full bg-white/10 items-center justify-center hover:bg-white/20 transition-all text-white/80">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>
            </div>

            {{-- CUERPO: Chat Area --}}
            <div class="flex-1 overflow-y-auto bg-[#F0F2F5] p-6 space-y-6 flex flex-col scroll-smooth relative">
                
                {{-- Marca de agua de fondo (opcional) --}}
                <div class="absolute inset-0 opacity-[0.03] pointer-events-none flex items-center justify-center">
                    <i class="fa-solid fa-comments text-[20rem]"></i>
                </div>

                {{-- Fecha del Ticket --}}
                <div class="flex justify-center sticky top-0 z-10 py-2">
                    <span class="bg-white/80 backdrop-blur-md px-4 py-1.5 rounded-full text-[10px] font-black text-gray-500 shadow-sm border border-gray-100 uppercase tracking-widest">
                        {{ \Carbon\Carbon::parse($selectedConsulta->created_at)->translatedFormat('d F, Y') }}
                    </span>
                </div>

                {{-- BURBUJA 1: Consulta del Estudiante (Derecha) --}}
                <div class="flex flex-col items-end space-y-1 max-w-[85%] self-end">
                    <div class="bg-indigo-600 text-white p-4 rounded-2xl rounded-tr-none shadow-md relative group">
                        <div class="text-[10px] font-black text-indigo-200 uppercase tracking-widest mb-1.5 flex items-center gap-2">
                            <i class="fa-solid fa-graduation-cap"></i>
                            Mi Consulta - {{ $selectedConsulta->categoriaConsulta }}
                        </div>
                        <div class="text-sm leading-relaxed prose prose-invert max-w-none">
                            {!! $selectedConsulta->detalleMotivo !!}
                        </div>
                        <div class="flex items-center justify-end gap-1.5 mt-2 opacity-70">
                            <span class="text-[9px] font-bold">{{ \Carbon\Carbon::parse($selectedConsulta->created_at)->format('H:i') }}</span>
                            <i class="fa-solid fa-check-double text-[10px]"></i>
                        </div>
                    </div>
                </div>

                {{-- BURBUJA 2: Respuesta Institucional (Izquierda) --}}
                @if ($selectedConsulta->estadoConsulta === 'atendido' || $selectedConsulta->estadoConsulta === 'rechazado')
                    <div class="flex flex-col items-start space-y-1 max-w-[85%] self-start animate-in slide-in-from-left-4 duration-500">
                        <div class="bg-white text-gray-800 p-4 sm:p-6 rounded-2xl rounded-tl-none shadow-lg border border-gray-100 relative">
                            <div class="text-[10px] font-black text-indigo-500 uppercase tracking-widest mb-2 flex items-center gap-2">
                                <i class="fa-solid fa-building-columns"></i>
                                Respuesta Oficial
                            </div>
                            
                            <div class="text-sm leading-relaxed text-justify">
                                {!! $selectedConsulta->respuestaConsulta !!}
                            </div>

                            {{-- Firma integrada --}}
                            <div class="mt-6 pt-4 border-t border-gray-50 flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-xs">
                                    <i class="fa-solid fa-signature"></i>
                                </div>
                                <div>
                                    <p class="text-[10px] font-black text-indigo-900 uppercase tracking-tight">{{ $selectedConsulta->adminResponder }}</p>
                                    <p class="text-[8px] text-gray-400 font-bold uppercase tracking-widest">Gestión de Atención</p>
                                </div>
                            </div>

                            <div class="flex items-center justify-start gap-1.5 mt-2 opacity-40">
                                <span class="text-[9px] font-bold">{{ \Carbon\Carbon::parse($selectedConsulta->updated_at)->format('H:i') }}</span>
                            </div>
                        </div>

                        {{-- Documento Adjunto (Estilo archivo compartido) --}}
                        @if($selectedConsulta->documento_slug)
                            <div class="mt-2 w-full">
                                <a href="{{ route('estudiante.documentos.formales', ['search' => $selectedConsulta->documento_slug]) }}" 
                                   class="flex items-center gap-4 p-3 bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all group overflow-hidden">
                                    <div class="w-12 h-12 rounded-xl bg-red-50 text-red-600 flex items-center justify-center group-hover:bg-red-600 group-hover:text-white transition-colors flex-shrink-0">
                                        <i class="fa-solid fa-file-pdf text-xl"></i>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-tighter mb-0.5">Documento Adjunto</p>
                                        <p class="text-xs font-bold text-indigo-900 truncate">Ver referencia formal</p>
                                    </div>
                                    <i class="fa-solid fa-download text-gray-300 mr-2 group-hover:text-indigo-600 transition-colors"></i>
                                </a>
                            </div>
                        @endif
                    </div>
                @else
                    {{-- Indicador de Escritura / Espera --}}
                    <div class="flex flex-col items-start space-y-1 self-start">
                        <div class="bg-white px-4 py-3 rounded-2xl rounded-tl-none shadow-sm border border-gray-100 flex items-center gap-3">
                            <div class="flex gap-1">
                                <span class="w-1.5 h-1.5 bg-indigo-300 rounded-full animate-bounce [animation-delay:-0.3s]"></span>
                                <span class="w-1.5 h-1.5 bg-indigo-300 rounded-full animate-bounce [animation-delay:-0.15s]"></span>
                                <span class="w-1.5 h-1.5 bg-indigo-300 rounded-full animate-bounce"></span>
                            </div>
                            <span class="text-[10px] font-bold text-indigo-400 uppercase tracking-widest">Revisando tu solicitud...</span>
                        </div>
                    </div>
                @endif
            </div>

            {{-- FOOTER: Área de Entrada (Fake/Estética) --}}
            <div class="px-6 py-4 bg-[#F0F2F5] border-t border-gray-200 flex items-center gap-4">
                <div class="flex-1 bg-white rounded-full px-5 py-3 border border-gray-200 shadow-sm flex items-center justify-between text-gray-400 italic text-sm">
                    <span>Esta consulta ha sido cerrada</span>
                    <i class="fa-solid fa-lock text-xs"></i>
                </div>
                <button wire:click="cerrarModal" class="w-12 h-12 rounded-full bg-indigo-600 text-white flex items-center justify-center shadow-lg hover:bg-indigo-700 transition-all active:scale-90">
                    <i class="fa-solid fa-check"></i>
                </button>
            </div>
        </div>
    </div>
@endif
