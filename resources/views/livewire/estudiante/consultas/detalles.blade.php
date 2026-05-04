@if ($openModal && $selectedConsulta)
    <div class="fixed inset-0 flex items-start justify-center pt-32 z-50">
        {{-- Fondo --}}
        <div class="absolute inset-0 bg-black/40" wire:click="cerrarModal"></div>

        {{-- Hoja institucional --}}
        <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-2xl z-10 flex flex-col h-[70vh]">

            {{-- MEMBRETE --}}
            <div class="px-8 pt-6 pb-3 border-b-2 border-blue-800">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-blue-900 font-bold text-lg">PSICONET - CONSULTAS</div>
                        <div class="text-gray-600 text-sm">Cod: #00{{ $selectedConsulta->id }}

                        </div>
                    </div>
                    <img src="{{ asset('img/logo-h.png') }}" alt="Logo" class="h-16">
                </div>
            </div>

            {{-- CUERPO DEL OFICIO --}}
            <div class="flex-1 overflow-y-auto px-8 py-4 text-gray-800 text-sm leading-relaxed">

                <div class="mb-4 text-xs text-right text-gray-500">
                    <b>Ref.:</b> 00{{ $selectedConsulta->id }}-PSI-{{ now()->year }}<br>
                    <b>Fecha:</b>
                    {{ \Carbon\Carbon::parse($selectedConsulta->updated_at)->translatedFormat('d \d\e F \d\e Y') }}
                </div>

                <div class="mb-4">
                    <b>ASUNTO:</b> {{ $selectedConsulta->categoriaConsulta }}
                </div>

                <div class="mb-4">
                    <b>Señor(ita):</b><br>
                    <span class="uppercase">{{ $selectedConsulta->estudiante ?? 'Estudiante' }}</span><br>
                </div>

                <div class="text-justify space-y-3">
                    <p>
                        En respuesta a su consulta:
                        <br>
                        <b>Motivo:</b> {{ $selectedConsulta->categoriaConsulta }} <br>
                    <div class="mt-2 p-4 bg-gray-100 border border-gray-300 rounded-lg shadow-sm text-gray-800 text-sm">
                        <b>Detalles de la Consulta:</b>
                        <div class="mt-1">
                            {!! $selectedConsulta->detalleMotivo !!}
                        </div>
                    </div>

                    <br>
                    <b>Respuesta:</b>
                    {{-- Nombre del administrador que respondió --}}
                    {{-- @if ($selectedConsulta->adminResponder)
                        <p class="text-sm text-gray-600">
                            <span class="font-semibold">Respondido por:</span>
                            <i class="fa-regular fa-circle-user"></i>
                            <b>{{ $selectedConsulta->adminResponder }}</b>
                        </p>
                    @endif --}}
                    </p>
                    @if ($selectedConsulta->estadoConsulta === 'atendido')
                        <p>{!! $selectedConsulta->respuestaConsulta !!}</p>
                        <p>
                            Sin otro particular, saludo cordialmente.
                        </p>
                    @elseif ($selectedConsulta->estadoConsulta === 'rechazado')
                        <p>{!! $selectedConsulta->respuestaConsulta !!}</p>
                        <p>
                            Sin otro particular, saludo cordialmente.
                        </p>
                    @else
                        <div class="flex items-center space-x-2">
                            <svg class="animate-spin h-5 w-5 text-indigo-600" xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8v4l3-3-3-3v4a8 8 0 11-8 8z"></path>
                            </svg>
                            <span class="text-sm text-gray-600">Esperando Respuesta...</span>
                        </div>
                    @endif

                    @if($selectedConsulta->documento_slug)
                        <div class="mt-4 p-4 bg-indigo-50 border border-indigo-200 rounded-xl flex items-center justify-between group hover:bg-indigo-100 transition-colors">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-indigo-600 rounded-lg text-white">
                                    <i class="fa-solid fa-file-pdf"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-indigo-900 uppercase">Documento Adjunto</p>
                                    <p class="text-[10px] text-indigo-600">Referencia académica sugerida</p>
                                </div>
                            </div>
                            <a href="{{ route('estudiante.documentos.formales', ['search' => $selectedConsulta->documento_slug]) }}" 
                               class="px-4 py-2 bg-white text-indigo-600 text-xs font-bold rounded-lg border border-indigo-200 hover:bg-indigo-600 hover:text-white transition-all shadow-sm">
                                Ver Documento
                            </a>
                        </div>
                    @endif
                </div>

                {{-- FIRMA --}}
                @if ($selectedConsulta->estadoConsulta === 'atendido' || $selectedConsulta->estadoConsulta === 'rechazado')
                    <div class="mt-8 text-center text-xs">
                        <div class="font-semibold">{{ $selectedConsulta->adminResponder }}</div>
                        <div class="text-gray-500">Atención de consultas al estudiante</div>
                    </div>
                @endif
            </div>

            {{-- FOOTER / CERRAR --}}
            <div class="px-8 pb-6 pt-3 border-t border-gray-200">
                <button wire:click="cerrarModal"
                    class="w-full bg-red-500 text-white py-2 rounded-lg hover:bg-red-600 transition">
                    Cerrar
                </button>
            </div>
        </div>
    </div>
@endif
