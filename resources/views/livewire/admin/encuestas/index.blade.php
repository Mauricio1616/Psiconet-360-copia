<div>
    <!-- Header -->
    <div class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="py-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Gestión de Encuestas</h1>
                        <p class="mt-2 text-gray-600">Crea y administra encuestas para los estudiantes</p>
                    </div>
                    <button wire:click="create"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center gap-2">
                        <i class="fas fa-plus"></i>
                        Nueva Encuesta
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Alertas -->
    @if (session()->has('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif
           <!-- Featured Card: Psiconet360 -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl shadow-xl overflow-hidden text-white relative">
            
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
                    <a href="https://test.psiconet360.cloud/360_Panel_Administracion.html" target="_blank"
                        class="inline-flex items-center gap-2 px-6 py-3 bg-white text-indigo-700 font-bold rounded-full hover:bg-indigo-50 transition transform hover:scale-105 shadow-lg">
                        <span>
                            Administrar Encuesta
                        </span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- Lista de Encuestas -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
 
        @if($encuestas->count() > 0)
            <div class="grid gap-6">
                @foreach($encuestas as $encuesta)
                    <div class="bg-white rounded-lg shadow-md p-6">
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
                                        Creada por: {{ $encuesta->user->name }}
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

                                <!-- Opciones de la encuesta -->
                                <div class="mb-4">
                                    <h4 class="font-medium text-gray-700 mb-2">Opciones:</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                        @foreach($encuesta->opciones as $opcion)
                                            <div class="flex items-center justify-between p-2 bg-gray-50 rounded">
                                                <span class="text-sm">{{ $opcion->opcion }}</span>
                                                <span class="text-xs text-gray-500">{{ $opcion->votos }} votos</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <!-- Estado y acciones -->
                            <div class="flex flex-col items-end gap-2">
                                <span class="px-3 py-1 rounded-full text-xs font-medium
                                    {{ $encuesta->estado === 'activa' ? 'bg-green-100 text-green-800' :
                                       ($encuesta->estado === 'cerrada' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800') }}">
                                    {{ ucfirst($encuesta->estado) }}
                                </span>

                                <div class="flex gap-2">
                                    <button wire:click="edit({{ $encuesta->id }})"
                                        class="text-blue-600 hover:text-blue-800 text-sm">
                                        <i class="fas fa-edit"></i> Editar
                                    </button>
                                    <button wire:click="toggleEstado({{ $encuesta->id }})"
                                        class="text-green-600 hover:text-green-800 text-sm">
                                        <i class="fas fa-toggle-{{ $encuesta->estado === 'activa' ? 'on' : 'off' }}"></i>
                                        {{ $encuesta->estado === 'activa' ? 'Cerrar' : 'Activar' }}
                                    </button>
                                    <button wire:click="delete({{ $encuesta->id }})"
                                        wire:confirm="¿Estás seguro de eliminar esta encuesta?"
                                        class="text-red-600 hover:text-red-800 text-sm">
                                        <i class="fas fa-trash"></i> Eliminar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <i class="fas fa-poll text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No hay encuestas creadas</h3>
                <p class="text-gray-500 mb-4">Comienza creando tu primera encuesta</p>
                <button wire:click="create"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                    Crear Encuesta
                </button>
            </div>
        @endif
    </div>

    <!-- Modal de Crear/Editar Encuesta -->
    @if($openModal)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg max-w-4xl w-full mx-4 max-h-[90vh] overflow-y-auto">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-900">
                            {{ $editing ? 'Editar Encuesta' : 'Nueva Encuesta' }}
                        </h2>
                        <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>

                    <form wire:submit.prevent="save">
                        <!-- Información básica -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Título *</label>
                                <input type="text" wire:model="titulo"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                @error('titulo') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Estado</label>
                                <select wire:model="estado"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="borrador">Borrador</option>
                                    <option value="activa">Activa</option>
                                    <option value="cerrada">Cerrada</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Descripción</label>
                            <textarea wire:model="descripcion" rows="3"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                placeholder="Describe el propósito de la encuesta..."></textarea>
                        </div>

                        <!-- Fechas -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Fecha de Inicio</label>
                                <input type="datetime-local" wire:model="fecha_inicio"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Fecha de Fin</label>
                                <input type="datetime-local" wire:model="fecha_fin"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                        </div>

                        <!-- Opciones de configuración -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div class="flex items-center">
                                <input type="checkbox" wire:model="permite_multiple_voto"
                                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 text-sm text-gray-700">Permitir múltiples votos</label>
                            </div>

                            <div class="flex items-center">
                                <input type="checkbox" wire:model="es_anonima"
                                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 text-sm text-gray-700">Votos anónimos</label>
                            </div>
                        </div>

                        <!-- Opciones de la encuesta -->
                        <div class="mb-6">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-medium text-gray-900">Opciones de la Encuesta *</h3>
                                <button type="button" wire:click="agregarOpcionVacia"
                                    class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm">
                                    <i class="fas fa-plus"></i> Agregar Opción
                                </button>
                            </div>

                            <div class="space-y-3">
                                @foreach($opciones as $index => $opcion)
                                    <div class="flex items-center gap-3">
                                        <span class="text-sm text-gray-500 w-8">{{ $index + 1 }}.</span>
                                        <input type="text" wire:model="opciones.{{ $index }}.texto"
                                            placeholder="Escribe la opción..."
                                            class="flex-1 border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        @if(count($opciones) > 2)
                                            <button type="button" wire:click="eliminarOpcion({{ $index }})"
                                                class="text-red-600 hover:text-red-800">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        @endif
                                    </div>
                                    @error('opciones.'.$index.'.texto')
                                        <span class="text-red-500 text-sm">{{ $message }}</span>
                                    @enderror
                                @endforeach
                            </div>
                            @error('opciones') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Botones -->
                        <div class="flex justify-end gap-3">
                            <button type="button" wire:click="closeModal"
                                class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                                Cancelar
                            </button>
                            <button type="submit"
                                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">
                                {{ $editing ? 'Actualizar' : 'Crear' }} Encuesta
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>


