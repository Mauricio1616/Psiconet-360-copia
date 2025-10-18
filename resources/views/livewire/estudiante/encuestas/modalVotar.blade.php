<!-- Modal de Votar -->
@if ($openModal && $encuestaSeleccionada)
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">Votar en Encuesta</h2>
                    <button wire:click="cerrarModal" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <!-- Información de la encuesta -->
                <div class="mb-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $encuestaSeleccionada->titulo }}</h3>
                    @if ($encuestaSeleccionada->descripcion)
                        <p class="text-gray-600 mb-4">{{ $encuestaSeleccionada->descripcion }}</p>
                    @endif

                    @if ($encuestaSeleccionada->permite_multiple_voto)
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 mb-4">
                            <p class="text-blue-800 text-sm">
                                <i class="fas fa-info-circle"></i>
                                Puedes seleccionar múltiples opciones
                            </p>
                        </div>
                    @endif
                </div>

                <!-- Opciones de votación -->
                <form wire:submit.prevent="votar">
                    <div class="space-y-3 mb-6">
                        @foreach ($encuestaSeleccionada->opciones as $opcion)
                            <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition-colors">
                                @if ($encuestaSeleccionada->permite_multiple_voto)
                                    <!-- Voto múltiple -->
                                    <label class="flex items-center cursor-pointer">
                                        <input type="checkbox" wire:model="votosMultiples" value="{{ $opcion->id }}"
                                            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                        <span class="ml-3 text-gray-700">{{ $opcion->opcion }}</span>
                                    </label>
                                @else
                                    <!-- Voto único -->
                                    <label class="flex items-center cursor-pointer">
                                        <input type="radio" wire:model="votoSeleccionado" value="{{ $opcion->id }}"
                                            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300">
                                        <span class="ml-3 text-gray-700">{{ $opcion->opcion }}</span>
                                    </label>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <!-- Botones -->
                    <div class="flex justify-center gap-3">
                        <button type="button" wire:click="cerrarModal"
                            class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                            Cancelar
                        </button>
                        <button type="submit"
                            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg flex items-center gap-2">
                            <i class="fas fa-vote-yea"></i>
                            Votar
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
@endif
