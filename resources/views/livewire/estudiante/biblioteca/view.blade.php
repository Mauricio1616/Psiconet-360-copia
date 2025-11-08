@if ($openModal && $libroSeleccionado)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-2 sm:p-4">

        {{-- Fondo oscuro --}}
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" wire:click="cerrarModal"></div>

        {{-- Contenedor modal --}}
        <div
            class="relative bg-white w-full sm:max-w-5xl h-screen sm:h-[90vh] rounded-none sm:rounded-xl overflow-hidden shadow-2xl flex flex-col">

            {{-- Header fijo --}}
            <div class="flex justify-between items-center p-4 border-b bg-indigo-600 text-white flex-none">
                <h3 class="text-lg sm:text-xl font-semibold truncate pr-4">
                    {{ $libroSeleccionado->tituloLibro }}
                </h3>
                <button wire:click="cerrarModal"
                    class="text-white hover:text-gray-200 text-3xl leading-none">&times;</button>
            </div>

            {{-- Contenido scrollable --}}
            <div class="flex-1 overflow-auto p-4 space-y-6">

                {{-- 1) Portada e info --}}
                @if ($mostrarPortada)
                    <div class="max-w-4xl mx-auto flex flex-col sm:flex-row gap-6">
                        {{-- Portada --}}
                        <div class="flex-shrink-0 w-full sm:w-48">
                            <img src="{{ asset('storage/' . $libroSeleccionado->portadaLibro) }}"
                                alt="Portada {{ $libroSeleccionado->tituloLibro }}"
                                class="rounded-lg w-full h-auto aspect-[2/3] object-cover shadow-md">
                        </div>

                        {{-- Información del libro --}}
                        <div class="flex-1 flex flex-col justify-between">
                            <div class="space-y-2">
                                <h2 class="text-2xl sm:text-3xl font-bold text-gray-800">
                                    {{ $libroSeleccionado->tituloLibro }}
                                </h2>
                                <p class="text-gray-500 text-sm sm:text-base">
                                    Autor: <span
                                        class="text-indigo-600 font-medium">{{ $libroSeleccionado->autorLibro ?? 'Desconocido' }}</span>
                                    &bull; {{ $libroSeleccionado->categoriaLibro }}
                                    &bull; <span
                                        class="text-gray-600">{{ $libroSeleccionado->created_at?->format('d M Y') ?? 'Fecha no disponible' }}</span>
                                </p>
                                <p class="text-gray-500 text-sm sm:text-base">Categoría &bull;
                                    {{ $libroSeleccionado->categoriaLibro }}</p>
                                <p class="text-gray-500 text-sm sm:text-base">Área &bull;
                                    {{ $libroSeleccionado->areaLibro }}</p>
                                <p class="text-gray-500 text-sm sm:text-base">Asignatura &bull;
                                    {{ $libroSeleccionado->asignaturaLibro }}</p>
                                <p class="text-gray-700 text-sm sm:text-base line-clamp-5">
                                    Descripción:
                                    {{ $libroSeleccionado->descripcionLibro ?? 'No hay descripción disponible.' }}
                                </p>
                            </div>

                            {{-- Botón leer --}}
                            <div class="flex flex-col sm:flex-row sm:justify-start gap-3 mt-4 sm:mt-auto">
                                <div class="sm:flex-1 flex justify-center sm:justify-start">
                                    <button wire:click="verPdf"
                                        class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition font-semibold flex items-center gap-2">
                                        📖 Leer ahora
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- 2) Lector PDF --}}
                @include('livewire.estudiante.biblioteca.viewLector')

            </div>

            {{-- Footer fijo --}}
            <div class="p-3 bg-gray-50 flex-none">
                <p class="text-sm text-gray-500 mb-2 text-center">💬 Escribe tu comentario:</p>
                <div class="flex justify-center">
                    <input type="text" placeholder="Escribe aquí..."
                        class="w-full sm:w-3/4 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        disabled>
                </div>
            </div>

        </div>
    </div>
@endif
