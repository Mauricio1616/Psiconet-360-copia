@if ($openModal && $selectedConsulta)
    <div class="fixed inset-0 flex items-start justify-center pt-32 z-50">
        <!-- Fondo semitransparente -->
        <div class="absolute inset-0 bg-black bg-opacity-40" wire:click="cerrarModal"></div>

        <!-- Contenido del modal -->
        <div class="relative bg-white rounded-xl shadow-2xl max-w-md w-full p-6 space-y-4 z-10">
            <h2 class="text-lg font-bold text-indigo-800">Detalle de la Consulta</h2>

            <div class="space-y-2 text-sm text-gray-700">
                <p><span class="font-semibold"><b>Código:</b></span> 00{{ $selectedConsulta->id }}</p>
                <p><span class="font-semibold"><b>Semestre:</b></span> {{ $selectedConsulta->semestreActual }}</p>
                <p><span class="font-semibold"><b>Motivo:</b></span> {{ $selectedConsulta->categoriaConsulta }} /
                    {{ $selectedConsulta->detalleMotivo }}</p>
                <p>
                    <span class="font-semibold"><b>Estado:</b></span>
                    <span
                        class="px-3 py-1 rounded-full text-white text-sm
        @if (strtolower($selectedConsulta->estadoConsulta) === 'atendida') bg-green-600
        @elseif(strtolower($selectedConsulta->estadoConsulta) === 'pendiente') bg-yellow-500
        @elseif(strtolower($selectedConsulta->estadoConsulta) === 'rechazada') bg-red-500
        @else bg-gray-400 @endif
    ">
                        {{ $selectedConsulta->estadoConsulta }}
                    </span>
                </p>
            </div>

            <button wire:click="cerrarModal"
                class="w-full mt-3 bg-red-500 text-white py-2 rounded-lg hover:bg-red-600 transition">
                Cerrar
            </button>
        </div>
    </div>
@endif
