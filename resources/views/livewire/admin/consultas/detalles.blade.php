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
            <p><span class="font-semibold"><b>Motivo:</b></span> {{ $selectedConsulta->categoriaConsulta }} / {{ $selectedConsulta->detalleMotivo }}</p>
            <p>
                <span class="font-semibold"><b>Estado:</b></span>
                <span class="px-3 py-1 rounded-full text-white text-sm
                    @if (strtolower($selectedConsulta->estadoConsulta) === 'atendida') bg-green-600
                    @elseif(strtolower($selectedConsulta->estadoConsulta) === 'pendiente') bg-yellow-500
                    @elseif(strtolower($selectedConsulta->estadoConsulta) === 'rechazada') bg-red-500
                    @else bg-gray-400 @endif
                ">
                    {{ $selectedConsulta->estadoConsulta }}
                </span>
            </p>
        </div>

        <!-- Formulario para responder -->
        <form wire:submit.prevent="responderConsulta" class="space-y-3">
            <label class="block text-sm font-semibold text-gray-700">Respuesta:</label>
            <textarea wire:model.defer="respuesta" rows="4"
                class="w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                placeholder="Escribe tu respuesta aquí..."></textarea>
            @error('respuesta') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

            <label class="block text-sm font-semibold text-gray-700">Estado:</label>
            <select wire:model="estadoRespuesta"
                class="w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">Selecciona un estado</option>
                <option value="atendida">Atendida</option>
                {{-- <option value="pendiente">Pendiente</option> --}}
                <option value="rechazada">Rechazada</option>
            </select>
            @error('estadoRespuesta') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

            <button type="submit"
                class="w-full mt-2 bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition">
                Enviar Respuesta
            </button>
        </form>

        <button wire:click="cerrarModal"
            class="w-full mt-2 bg-red-500 text-white py-2 rounded-lg hover:bg-red-600 transition">
            Cerrar
        </button>
    </div>
</div>
@endif
