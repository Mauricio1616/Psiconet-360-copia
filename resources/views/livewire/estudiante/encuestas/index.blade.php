<div>
    <!-- Header -->
    <div class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="py-6">
                <h1 class="text-3xl font-bold text-gray-900">Encuestas</h1>
                <p class="mt-2 text-gray-600">Participa en las encuestas de la comunidad</p>
            </div>
        </div>
    </div>

    <!-- Alertas -->
    @if (session()->has('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 mx-4">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 mx-4">
            {{ session('error') }}
        </div>
    @endif

    <!-- Lista de Encuestas -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if($encuestas->count() > 0)
            <div class="grid gap-6">
                @foreach($encuestas as $encuesta)
                    <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                        <div class="flex justify-between items-start mb-4">
                            <div class="flex-1">
                                <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $encuesta->titulo }}</h3>
                                @if($encuesta->descripcion)
                                    <p class="text-gray-600 mb-3">{{ $encuesta->descripcion }}</p>
                                @endif
                                
                                <!-- Información de la encuesta -->
                                <div class="flex flex-wrap gap-4 text-sm text-gray-500 mb-3">
                                    <span class="flex items-center gap-1">
                                        <i class="fas fa-user"></i>
                                        Por: {{ $encuesta->user->name }}
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <i class="fas fa-calendar"></i>
                                        {{ $encuesta->created_at->format('d/m/Y H:i') }}
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <i class="fas fa-poll"></i>
                                        {{ $encuesta->total_votos }} votos
                                    </span>
                                    @if($encuesta->fecha_inicio)
                                        <span class="flex items-center gap-1">
                                            <i class="fas fa-play"></i>
                                            Inicio: {{ $encuesta->fecha_inicio->format('d/m/Y H:i') }}
                                        </span>
                                    @endif
                                    @if($encuesta->fecha_fin)
                                        <span class="flex items-center gap-1">
                                            <i class="fas fa-stop"></i>
                                            Fin: {{ $encuesta->fecha_fin->format('d/m/Y H:i') }}
                                        </span>
                                    @endif
                                </div>

                                <!-- Resultados de la encuesta -->
                                @if($encuesta->total_votos > 0)
                                    <div class="mb-4">
                                        <h4 class="font-medium text-gray-700 mb-2">Resultados:</h4>
                                        <div class="space-y-2">
                                            @foreach($encuesta->opciones as $opcion)
                                                @php
                                                    $porcentaje = $encuesta->total_votos > 0 ? round(($opcion->votos / $encuesta->total_votos) * 100, 1) : 0;
                                                @endphp
                                                <div class="flex items-center justify-between">
                                                    <span class="text-sm text-gray-600">{{ $opcion->opcion }}</span>
                                                    <div class="flex items-center gap-2">
                                                        <div class="w-32 bg-gray-200 rounded-full h-2">
                                                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $porcentaje }}%"></div>
                                                        </div>
                                                        <span class="text-xs text-gray-500 w-12">{{ $porcentaje }}%</span>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                <!-- Opciones de la encuesta (si no hay votos) -->
                                @if($encuesta->total_votos === 0)
                                    <div class="mb-4">
                                        <h4 class="font-medium text-gray-700 mb-2">Opciones:</h4>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                            @foreach($encuesta->opciones as $opcion)
                                                <div class="p-2 bg-gray-50 rounded text-sm">
                                                    {{ $opcion->opcion }}
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- Estado y botón de acción -->
                            <div class="flex flex-col items-end gap-3">
                                <span class="px-3 py-1 rounded-full text-xs font-medium
                                    {{ $encuesta->estaActiva() ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ $encuesta->estaActiva() ? 'Activa' : 'Cerrada' }}
                                </span>
                                
                                @if($encuesta->votos->count() > 0)
                                    <span class="text-sm text-green-600 flex items-center gap-1">
                                        <i class="fas fa-check-circle"></i>
                                        Ya votaste
                                    </span>
                                @elseif($encuesta->estaActiva())
                                    <button wire:click="verEncuesta({{ $encuesta->id }})" 
                                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm">
                                        <i class="fas fa-vote-yea"></i>
                                        Votar
                                    </button>
                                @else
                                    <span class="text-sm text-gray-500 flex items-center gap-1">
                                        <i class="fas fa-lock"></i>
                                        Cerrada
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <i class="fas fa-poll text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No hay encuestas activas</h3>
                <p class="text-gray-500">Vuelve más tarde para participar en nuevas encuestas</p>
            </div>
        @endif
    </div>

    <!-- Modal de Votar -->
    @if($openModal && $encuestaSeleccionada)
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
                        @if($encuestaSeleccionada->descripcion)
                            <p class="text-gray-600 mb-4">{{ $encuestaSeleccionada->descripcion }}</p>
                        @endif
                        
                        @if($encuestaSeleccionada->permite_multiple_voto)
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
                            @foreach($encuestaSeleccionada->opciones as $opcion)
                                <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition-colors">
                                    @if($encuestaSeleccionada->permite_multiple_voto)
                                        <!-- Voto múltiple -->
                                        <label class="flex items-center cursor-pointer">
                                            <input type="checkbox" 
                                                wire:model="votosMultiples" 
                                                value="{{ $opcion->id }}"
                                                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                            <span class="ml-3 text-gray-700">{{ $opcion->opcion }}</span>
                                        </label>
                                    @else
                                        <!-- Voto único -->
                                        <label class="flex items-center cursor-pointer">
                                            <input type="radio" 
                                                wire:model="votoSeleccionado" 
                                                value="{{ $opcion->id }}"
                                                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300">
                                            <span class="ml-3 text-gray-700">{{ $opcion->opcion }}</span>
                                        </label>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <!-- Botones -->
                        <div class="flex justify-end gap-3">
                            <button type="button" wire:click="cerrarModal" 
                                class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                                Cancelar
                            </button>
                            <button type="submit" 
                                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">
                                <i class="fas fa-vote-yea"></i>
                                Votar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
