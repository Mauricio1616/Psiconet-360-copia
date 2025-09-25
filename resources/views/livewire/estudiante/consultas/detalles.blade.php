@if ($openModal && $selectedConsulta)
    <div class="fixed inset-0 flex items-start justify-center pt-32 z-50">
        <!-- Fondo semitransparente -->
        <div class="absolute inset-0 bg-black bg-opacity-40" wire:click="cerrarModal"></div>

        <!-- Contenido del modal -->
        <div class="relative bg-white rounded-xl shadow-2xl max-w-md w-full p-6 space-y-4 z-10">
            <h2 class="text-lg font-bold text-indigo-800">Detalle de la Consulta</h2>

            <div class="space-y-2 text-sm text-gray-700">
                <p><b>Código:</b> 00{{ $selectedConsulta->id }}</p>
                <p><b>Semestre:</b> {{ $selectedConsulta->semestreActual }}</p>
                <p><b>Motivo:</b> {{ $selectedConsulta->categoriaConsulta }} / {{ $selectedConsulta->detalleMotivo }}
                </p>

                <p>
                    <b>Estado:</b>
                    <span
                        class="px-3 py-1 rounded-full text-white text-sm
                            @if (strtolower($selectedConsulta->estadoConsulta) === 'atendida') bg-green-600
                            @elseif(strtolower($selectedConsulta->estadoConsulta) === 'pendiente') bg-yellow-500
                            @elseif(strtolower($selectedConsulta->estadoConsulta) === 'rechazada') bg-red-500
                            @else bg-gray-400 @endif">
                        {{ $selectedConsulta->estadoConsulta }}
                    </span>
                </p>

                @if ($selectedConsulta->estadoConsulta === 'atendida')
                    <hr>
                    <p><b>POR:</b> {{ $selectedConsulta->adminResponder }}</p>

                    <div class="flex flex-col mt-2">
                        <label class="text-blue-600 font-semibold mb-1">RESPUESTA:</label>
                        <textarea readonly id="respuestaTextarea"
                            class="w-full rounded-lg border-gray-300 shadow-sm p-4 overflow-hidden resize-none" style="height:auto">{{ $selectedConsulta->respuestaConsulta }}</textarea>
                    </div>
                @else
                    <span class="text-gray-600">No hay respuesta aún</span>
                @endif
            </div>

            <button wire:click="cerrarModal"
                class="w-full mt-3 bg-red-500 text-white py-2 rounded-lg hover:bg-red-600 transition">
                Cerrar
            </button>
        </div>
    </div>

@endif
@push('scripts')
<script>
    document.addEventListener("livewire:navigated", ajustarTextarea);
    document.addEventListener("livewire:update", ajustarTextarea);
    document.addEventListener("DOMContentLoaded", ajustarTextarea);

    function ajustarTextarea() {
        const textarea = document.getElementById("respuestaTextarea");
        if (textarea) {
            textarea.style.height = "auto"; // reset
            textarea.style.height = textarea.scrollHeight + "px"; // ajusta al contenido
        }
    }
</script>
@endpush
