@if ($openCommentModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">

        <!-- Modal principal -->
        <div
            class="bg-white w-full h-full md:w-4/5 md:h-4/5 flex flex-col md:flex-row overflow-hidden shadow-2xl rounded-none md:rounded-lg">

            <!-- Lado izquierdo / superior: Imagen del post o globo de pensamiento -->
            <div class="w-full md:w-1/2 bg-gray-100 flex flex-col items-center justify-start p-4 space-y-3">
                <!-- Autor -->
                <div class="flex items-center space-x-2 w-full">
                    <img src="{{ $selectedPost->user->profile_photo_path
                        ? asset('storage/' . $selectedPost->user->profile_photo_path)
                        : 'https://i.ibb.co/GQS5RfQV/user.jpg' }}"
                        alt="Perfil" class="w-10 h-10 rounded-full object-cover">
                    <span class="font-semibold text-gray-800 text-sm">
                        {{ $selectedPost->user->name }} {{ $selectedPost->user->apellido }}
                    </span>
                </div>

                <!-- Imagen o globo -->
                <div class="flex-1 flex items-center justify-center w-full">
                    @if ($selectedPost->imagenPost)
                        <img src="{{ asset('storage/' . $selectedPost->imagenPost) }}" alt="Imagen"
                            class="object-contain rounded-lg shadow-md aspect-square max-w-full max-h-full">
                    @else
                        <div
                            class="relative bg-blue-500 text-white p-4 rounded-2xl shadow-lg max-w-[180px] text-center text-sm">
                            {{ $selectedPost->contenidoPost }}
                            <div class="absolute -bottom-2 left-1/4 w-2 h-2 bg-blue-500 rounded-full"></div>
                            <div class="absolute -bottom-1 left-1/3 w-1.5 h-1.5 bg-blue-500 rounded-full"></div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Comentarios -->
            <div class="w-full md:w-1/2 flex flex-col p-4 h-full">

                <!-- Header -->
                <div class="flex justify-between items-center mb-2 flex-shrink-0">
                    <h3 class="text-md font-bold">Comentarios</h3>
                    <button wire:click="cerrarModalComentario"
                        class="text-white bg-red-500 hover:bg-red-600 w-8 h-8 flex items-center justify-center rounded-full text-xl font-bold shadow-lg transition-transform transform hover:scale-110">
                        ×
                    </button>
                </div>

                <!-- Lista de comentarios + input -->
                <div class="flex-1 overflow-y-auto space-y-3 text-sm h-0 min-h-0">

                    <!-- Lista con scroll -->
                    <div class="flex-1 overflow-y-auto space-y-3 text-sm">
                        @foreach ($selectedPost->comentarios as $comentario)
                            <div class="flex items-start space-x-2">
                                <img src="{{ $comentario->user->profile_photo_path
                                    ? asset('storage/' . $comentario->user->profile_photo_path)
                                    : 'https://i.ibb.co/GQS5RfQV/user.jpg' }}"
                                    alt="Perfil" class="w-8 h-8 rounded-full object-cover">

                                <div class="bg-gray-100 p-2 rounded-xl flex-1">
                                    <p class="font-semibold text-gray-700 text-sm">{{ $comentario->user->name }}
                                        {{ $selectedPost->user->apellido }}</p>
                                    <p class="text-gray-800 text-sm">{{ $comentario->contenido }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Input fijo abajo -->
                    <!-- Input fijo abajo -->
                    <div class="flex-shrink-0 mt-2 flex space-x-2 pt-2 border-t border-gray-200">
                        <input type="text" wire:model.defer="comentario" placeholder="Escribe un comentario"
                            class="flex-1 border rounded px-2 py-1 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <button wire:click="crearComentarioModal"
                            class="bg-gradient-to-r from-blue-500 to-cyan-400 text-white px-4 py-2 rounded-lg font-semibold shadow-md hover:shadow-lg hover:scale-105 transition-transform">
                            Comentar
                        </button>
                    </div>


                    @error('comentario')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror

                </div>
            </div>
        </div>
    </div>
@endif
