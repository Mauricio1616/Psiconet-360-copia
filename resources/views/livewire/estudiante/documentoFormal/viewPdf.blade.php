@if ($openModal)
    <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
        <div class="bg-white w-11/12 md:w-4/5 lg:w-3/4 rounded-xl shadow-lg relative overflow-hidden">

            {{-- Botón cerrar --}}
            <button wire:click="cerrarModal"
                class="absolute top-3 right-3 text-gray-600 hover:text-red-600 text-2xl">&times;</button>

            <div class="grid grid-cols-1 md:grid-cols-2 h-[80vh]">

                {{-- Lado Izquierdo: Visor PDF --}}
                <div class="border-r border-gray-200">
                    <iframe src="{{ $pdfUrl }}?toolbar=0&navpanes=0&scrollbar=0&statusbar=0&messages=0&view=FitH"
                        class="w-full h-full" frameborder="0"></iframe>
                </div>

                {{-- Lado Derecho: Comentarios --}}
                <div class="flex flex-col">
                    {{-- CABECERA FIJA --}}
                    {{-- Cabecera con avatar y nombre --}}
                    <div class="flex items-center space-x-3">
                        <div
                            class="mt-4 mx-4 w-12 h-12 flex-shrink-0 rounded-full overflow-hidden bg-gray-200 flex items-center justify-center text-indigo-700 font-bold text-lg">
                            @if ($img)
                                <img src="{{ asset('storage/' . $img) }}" alt="{{ $name }}"
                                    class="w-full h-full object-cover">
                            @else
                                {{ Str::upper(Str::substr($name ?? 'AN', 0, 2)) }}
                            @endif
                        </div>
                        <div>
                            <h2 class="text-base font-semibold text-indigo-800">{{ $name }} {{ $apellido }}
                            </h2>
                            <p class="text-sm text-gray-500">{{ $titulo }}</p>
                        </div>
                    </div>

                    {{-- LISTA SCROLLABLE --}}
                    <div class="flex-1 overflow-y-auto p-4 space-y-3">
                        @forelse ($comentarios as $comentario)
                            <div class="bg-gray-100 rounded-lg p-2">
                                <p class="text-sm text-gray-800">
                                    <span class="font-bold">{{ $comentario->user->name }}</span>:
                                    {{ $comentario->contenido }}
                                </p>
                                <p class="text-xs text-gray-500">{{ $comentario->created_at->diffForHumans() }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500 text-center">Aún no hay comentarios.</p>
                        @endforelse
                    </div>

                    {{-- FORMULARIO FIJO ABAJO --}}
                    <div class="p-4 border-t bg-gray-50 shrink-0">
                        <form wire:submit.prevent="guardarComentario">
                            <div class="flex items-center gap-2">
                                <input type="text" wire:model.defer="nuevoComentario"
                                    placeholder="Escribe un comentario..."
                                    class="flex-1 border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <button type="submit"
                                    class="px-3 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                                    Enviar
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endif
