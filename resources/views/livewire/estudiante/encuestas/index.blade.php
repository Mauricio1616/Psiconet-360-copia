<div>
    @include('livewire.estudiante.encuestas.modalVotar')
    <!-- Header -->
    <div class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Encuestas</h1>
                    <p class="mt-2 text-gray-600">Participa en las encuestas de la comunidad</p>
                </div>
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


    <!-- Featured Card: Psiconet360 -->
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl shadow-xl overflow-hidden text-white relative">
            <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-white opacity-10 rounded-full blur-xl"></div>
            <div class="absolute bottom-0 left-0 -mb-4 -ml-4 w-24 h-24 bg-white opacity-10 rounded-full blur-xl"></div>
            
            <div class="flex flex-col sm:flex-row items-center p-6 sm:p-8 gap-6">
                <!-- Icono/Imagen -->
                <div class="flex-shrink-0 bg-white/20 p-4 rounded-full backdrop-blur-sm">
                    <i class="fas fa-brain text-4xl sm:text-5xl text-white"></i>
                </div>

                <!-- Contenido -->
                <div class="flex-1 text-center sm:text-left">
                    <h2 class="text-2xl font-bold mb-2">Primera Encuesta - Psiconet 360</h2>
                    <p class="text-indigo-100 mb-4 text-sm sm:text-base">
                        Encuesta para Estudiantes sobre Situación Académica y Transición al Nuevo Currículo.
                    </p>
                    <a href="https://test.psiconet360.cloud/" target="_blank"
                        class="inline-flex items-center gap-2 px-6 py-3 bg-white text-indigo-700 font-bold rounded-full hover:bg-indigo-50 transition transform hover:scale-105 shadow-lg">
                        <span>Ir a la Encuesta</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Lista de Encuestas -->
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
        @if ($encuestas->count() > 0)
            @foreach ($encuestas as $encuesta)
                <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-2xl transition-shadow duration-300">

                    <!-- Header: Usuario -->
                    <div class="flex items-center gap-3 p-4 border-b border-gray-100">
                        <img src="{{ $encuesta->user->foto_perfil ?? 'https://i.ibb.co/WNXVHhT9/perfil1.png' }}"
                            alt="{{ $encuesta->user->name }}" class="w-10 h-10 rounded-full object-cover">
                        <div class="flex flex-col">
                            <span class="font-semibold text-gray-900">{{ $encuesta->user->name }}</span>
                            <span class="text-xs text-gray-500">{{ $encuesta->created_at->diffForHumans() }}</span>
                        </div>
                    </div>

                    <!-- Pregunta -->
                    <div class="p-4 space-y-3">
                        <h3 class="text-lg sm:text-xl font-bold text-gray-900">{{ $encuesta->titulo }}</h3>
                        @if ($encuesta->descripcion)
                            <p class="text-gray-600 text-sm sm:text-base line-clamp-3">{{ $encuesta->descripcion }}</p>
                        @endif

                        <!-- Opciones -->
                        <div class="space-y-2 mt-2">
                            @foreach ($encuesta->opciones as $opcion)
                                @php
                                    $porcentaje =
                                        $encuesta->total_votos > 0
                                        ? round(($opcion->votos / $encuesta->total_votos) * 100, 1)
                                        : 0;
                                @endphp
                                <div
                                    class="bg-gray-100 rounded-full min-h-[2rem] flex items-center px-4 justify-between hover:bg-gray-200 transition-colors cursor-pointer">
                                    <span class="text-gray-800 truncate max-w-[80%]">{{ $opcion->opcion }}</span>
                                    @if ($encuesta->total_votos > 0)
                                        <span class="text-xs text-gray-600 ml-2">{{ $porcentaje }}%</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>


                        <!-- Info final -->
                        <div class="flex justify-between items-center mt-3 text-xs text-gray-500">
                            <span>{{ $encuesta->total_votos }} voto{{ $encuesta->total_votos > 1 ? 's' : '' }}</span>
                            @if ($encuesta->fecha_fin)
                                <span>Finaliza en {{ $encuesta->fecha_fin->diffForHumans() }}</span>
                            @endif
                        </div>

                        <!-- Botones sociales -->
                        <div class="flex border-t border-gray-100 mt-3 pt-2 gap-2">
                            <!-- Me gusta -->
                            <button
                                class="flex-1 flex items-center justify-center gap-2 py-2 rounded-lg hover:bg-gray-100 transition">
                                <i class="fas fa-thumbs-up"></i> Me gusta
                            </button>

                            <!-- Votar / Ya votaste / Cerrada -->
                            @if ($encuesta->votos->count() > 0)
                                <button
                                    class="flex-1 flex items-center justify-center gap-2 py-2 rounded-lg bg-green-100 text-green-800 cursor-default">
                                    <i class="fas fa-check-circle"></i> Ya votaste
                                </button>
                            @elseif($encuesta->estaActiva())
                                <button wire:click="verEncuesta({{ $encuesta->id }})"
                                    class="flex-1 flex items-center justify-center gap-2 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition transform hover:scale-105">
                                    <i class="fas fa-vote-yea"></i> Votar
                                </button>
                            @else
                                <button
                                    class="flex-1 flex items-center justify-center gap-2 py-2 rounded-lg bg-gray-100 text-gray-500 cursor-not-allowed">
                                    <i class="fas fa-lock"></i> Cerrada
                                </button>
                            @endif

                            <!-- Comentar -->
                            <button
                                class="flex-1 flex items-center justify-center gap-2 py-2 rounded-lg hover:bg-gray-100 transition">
                                <i class="fas fa-comment"></i> Comentar
                            </button>
                        </div>

                    </div>
                </div>
            @endforeach
        @else
            <div class="text-center py-12">
                <i class="fas fa-poll text-6xl text-gray-300 mb-4 animate-bounce"></i>
                <h3 class="text-lg sm:text-xl font-semibold text-gray-900 mb-2">No hay encuestas activas</h3>
                <p class="text-gray-500">Vuelve más tarde para participar en nuevas encuestas</p>
            </div>
        @endif
    </div>





</div>