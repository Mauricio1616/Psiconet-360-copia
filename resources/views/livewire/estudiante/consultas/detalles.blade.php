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
                    <div class="text-gray-600 text-sm">Cod:  #00{{ $selectedConsulta->id }}

                    </div>
                </div>
                <img src="{{ asset('img/logo-h.png') }}" alt="Logo" class="h-16">
            </div>
        </div>

        {{-- CUERPO DEL OFICIO --}}
        <div class="flex-1 overflow-y-auto px-8 py-4 text-gray-800 text-sm leading-relaxed">

            <div class="mb-4 text-xs text-right text-gray-500">
                <b>Ref.:</b> 00{{ $selectedConsulta->id }}-PSI-{{ now()->year }}<br>
                <b>Fecha:</b> {{ \Carbon\Carbon::parse($selectedConsulta->updated_at)->translatedFormat('d \d\e F \d\e Y') }}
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
                    <b>{{ $selectedConsulta->categoriaConsulta }} – {{ $selectedConsulta->detalleMotivo }}</b>
                <br>
                   <b>Respuesta:</b>
                </p>

                @if ($selectedConsulta->estadoConsulta === 'atendida')
                    <p>{!! nl2br(e($selectedConsulta->respuestaConsulta)) !!}</p>
                    <p>
                        Sin otro particular, saludo cordialmente.
                    </p>
                @endif
            </div>

            {{-- FIRMA --}}
            @if ($selectedConsulta->estadoConsulta === 'atendida')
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
