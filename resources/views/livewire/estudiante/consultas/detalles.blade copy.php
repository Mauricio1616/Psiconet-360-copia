@if ($openModal && $selectedConsulta)
<div class="fixed inset-0 flex items-start justify-center pt-32 z-50">
    {{-- Fondo oscuro --}}
    <div class="absolute inset-0 bg-black/40" wire:click="cerrarModal"></div>

    {{-- Contenedor del chat --}}
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-2xl p-6 z-10 flex flex-col h-[70vh]">

        {{-- Header --}}
        <div class="pb-3 border-b border-gray-200">
            <h2 class="text-lg font-bold text-indigo-800">Consulta #00{{ $selectedConsulta->id }}</h2>
            <p class="text-xs text-gray-500">
                {{ $selectedConsulta->categoriaConsulta }} · {{ $selectedConsulta->semestreActual }}
            </p>
        </div>

        {{-- Cuerpo del chat --}}
        <div class="flex-1 overflow-y-auto space-y-3 py-4">

            {{-- Mensaje del estudiante --}}
            <div class="flex items-end gap-2">
                <img src="https://ui-avatars.com/api/?name=Estudiante&background=6366f1&color=fff"
                     class="w-8 h-8 rounded-full">
                <div class="max-w-xs lg:max-w-md">
                    <div class="bg-gray-100 text-gray-800 rounded-2xl rounded-bl-none px-4 py-2 shadow">
                        {{ $selectedConsulta->detalleMotivo }}
                    </div>
                    <span class="text-[10px] text-gray-400 ml-3">
                        {{ \Carbon\Carbon::parse($selectedConsulta->created_at)->diffForHumans() }}
                    </span>
                </div>
            </div>

            {{-- Respuesta del administrativo (solo si existe) --}}
            @if ($selectedConsulta->estadoConsulta === 'atendida')
                <div class="flex items-end justify-end gap-2">
                    <div class="max-w-xs lg:max-w-md">
                        <div class="bg-indigo-600 text-white rounded-2xl rounded-br-none px-4 py-2 shadow">
                            {!! nl2br(e($selectedConsulta->respuestaConsulta)) !!}
                        </div>
                        <span class="text-[13px] text-gray-400 block text-right mr-3">
                            Respondido por <b>{{ $selectedConsulta->adminResponder }}</b>
                            · {{ \Carbon\Carbon::parse($selectedConsulta->updated_at)->diffForHumans() }}
                        </span>
                    </div>
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($selectedConsulta->adminResponder) }}&background=10b981&color=fff"
                         class="w-8 h-8 rounded-full">
                </div>
            @endif
        </div>

        {{-- Footer / cerrar --}}
        <div class="pt-3 border-t border-gray-200">
            <button wire:click="cerrarModal"
                    class="w-full bg-red-500 text-white py-2 rounded-lg hover:bg-red-600 transition">
                Cerrar
            </button>
        </div>
    </div>
</div>
@endif

