@if ($openCommentModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/90" wire:click.self="cerrarModalComentario">

        <!-- Botón cerrar (arriba derecha) -->
        <button wire:click="cerrarModalComentario" class="absolute top-4 right-4 bg-black/50 text-white hover:bg-black/70 w-10 h-10 rounded-full flex items-center justify-center text-xl transition z-[60]">
            <i class="fa-solid fa-times"></i>
        </button>

        <!-- Modal principal -->
        <div class="w-full h-full md:w-[90%] md:h-[90%] flex flex-col md:flex-row overflow-hidden bg-white md:rounded-xl shadow-2xl">

            <!-- Lado izquierdo: Imagen del post o globo de pensamiento -->
            <div class="w-full md:w-2/3 bg-black flex-col items-center justify-center relative shrink-0 
                {{ (is_array($selectedPost->imagenes) && count($selectedPost->imagenes) > 0) ? 'flex h-[40vh] sm:h-[50vh] md:h-full' : 'hidden md:flex md:h-full' }}">
                
                @if (is_array($selectedPost->imagenes) && count($selectedPost->imagenes) > 0)
                    <div x-data="{ activeSlide: 0, totalSlides: {{ count($selectedPost->imagenes) }} }" class="w-full h-full relative flex items-center justify-center overflow-hidden">
                        
                        <!-- Imágenes -->
                        @foreach ($selectedPost->imagenes as $index => $imagen)
                            <div x-show="activeSlide === {{ $index }}" 
                                 x-transition:enter="transition ease-out duration-300"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 class="absolute inset-0 flex items-center justify-center w-full h-full p-0 md:p-4">
                                <img src="{{ asset('storage/' . $imagen) }}" alt="Imagen" class="object-contain w-full h-full shadow-lg">
                            </div>
                        @endforeach

                        <!-- Controles (Flechas) si hay más de 1 imagen -->
                        @if (count($selectedPost->imagenes) > 1)
                            <button @click="activeSlide = activeSlide === 0 ? totalSlides - 1 : activeSlide - 1" 
                                    class="absolute left-2 sm:left-4 bg-black/50 hover:bg-black/70 text-white rounded-full w-8 h-8 md:w-10 md:h-10 flex items-center justify-center transition backdrop-blur-sm z-10">
                                <i class="fa-solid fa-chevron-left text-sm md:text-lg"></i>
                            </button>
                            
                            <button @click="activeSlide = activeSlide === totalSlides - 1 ? 0 : activeSlide + 1" 
                                    class="absolute right-2 sm:right-4 bg-black/50 hover:bg-black/70 text-white rounded-full w-8 h-8 md:w-10 md:h-10 flex items-center justify-center transition backdrop-blur-sm z-10">
                                <i class="fa-solid fa-chevron-right text-sm md:text-lg"></i>
                            </button>

                            <!-- Indicadores (Puntos) -->
                            <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex gap-1.5 z-10 bg-black/40 px-3 py-1.5 rounded-full backdrop-blur-md">
                                @foreach ($selectedPost->imagenes as $index => $imagen)
                                    <button @click="activeSlide = {{ $index }}" 
                                            :class="{'bg-blue-500 w-3': activeSlide === {{ $index }}, 'bg-white/70 w-1.5': activeSlide !== {{ $index }}}" 
                                            class="h-1.5 rounded-full transition-all duration-300"></button>
                                @endforeach
                            </div>
                            
                            <!-- Contador visual (e.g. 1/3) -->
                            <div class="absolute top-3 right-3 bg-black/60 text-white text-xs px-2 py-1 rounded-full z-10 font-medium">
                                <span x-text="activeSlide + 1"></span>/{{ count($selectedPost->imagenes) }}
                            </div>
                        @endif

                    </div>
                @else
                    <div class="text-white text-2xl font-medium text-center px-8 whitespace-pre-line break-words max-w-2xl">
                        {{ $selectedPost->contenidoPost }}
                    </div>
                @endif
            </div>

            <!-- Lado derecho: Comentarios -->
            <div class="w-full md:w-1/3 flex flex-col flex-1 md:h-full bg-white min-h-0">

                <!-- Header de la publicación (autor) -->
                <div class="p-4 border-b border-gray-200 flex items-center space-x-3">
                    <div class="h-10 w-10 rounded-full overflow-hidden bg-gray-100 flex-shrink-0 border border-gray-200">
                        @if ($selectedPost->institucion)
                            @if ($selectedPost->institucion->profile_photo_path)
                                <img src="{{ asset('storage/' . $selectedPost->institucion->profile_photo_path) }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-indigo-100 text-indigo-500 font-bold">
                                    {{ strtoupper(substr($selectedPost->institucion->nombre, 0, 1)) }}
                                </div>
                            @endif
                        @else
                            <img src="{{ $selectedPost->user->profile_photo_path ? asset('storage/' . $selectedPost->user->profile_photo_path) : 'https://i.ibb.co/GQS5RfQV/user.jpg' }}" alt="Perfil" class="w-full h-full object-cover">
                        @endif
                    </div>
                    <div>
                        <span class="font-bold text-gray-900 text-[15px] hover:underline cursor-pointer">
                            @if ($selectedPost->institucion)
                                {{ $selectedPost->institucion->nombre }}
                            @else
                                {{ $selectedPost->user->name }} {{ $selectedPost->user->apellido }}
                            @endif
                        </span>
                        <p class="text-xs text-gray-500">{{ $selectedPost->created_at->diffForHumans() }}</p>
                    </div>
                </div>

                <!-- Contenido del post -->
                @if ($selectedPost->contenidoPost)
                    @php
                        $hasImages = is_array($selectedPost->imagenes) && count($selectedPost->imagenes) > 0;
                    @endphp
                    <div class="p-4 text-[15px] text-gray-800 whitespace-pre-line border-b border-gray-100 {{ $hasImages ? '' : 'md:hidden' }}">
                        {{ $selectedPost->contenidoPost }}
                    </div>
                @endif

                <!-- Lista de comentarios -->
                <div class="flex-1 overflow-y-auto p-4 space-y-4">
                    @forelse ($selectedPost->comentarios as $comentario)
                        <div class="flex items-start space-x-2">
                            <img src="{{ $comentario->user->profile_photo_path ? asset('storage/' . $comentario->user->profile_photo_path) : 'https://i.ibb.co/GQS5RfQV/user.jpg' }}" alt="Perfil" class="w-8 h-8 rounded-full object-cover">
                            
                            <div class="flex flex-col">
                                <div class="bg-gray-100 px-3 py-2 rounded-2xl max-w-[250px] sm:max-w-sm break-words">
                                    <span class="font-semibold text-gray-900 text-[13px] hover:underline cursor-pointer">{{ $comentario->user->name }}</span>
                                    <p class="text-gray-800 text-[14px]">{{ $comentario->contenido }}</p>
                                </div>
                                <span class="text-[12px] text-gray-500 ml-2 mt-1">{{ $comentario->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-gray-500 py-8">
                            <i class="fa-regular fa-comments text-3xl mb-2 text-gray-300"></i>
                            <p class="text-sm">Aún no hay comentarios.</p>
                            <p class="text-xs">Sé el primero en comentar.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Input fijo abajo -->
                <div class="p-3 border-t border-gray-200 bg-white">
                    <div class="flex items-center space-x-2">
                        <img src="{{ Auth::user()->profile_photo_path ? asset('storage/' . Auth::user()->profile_photo_path) : 'https://i.ibb.co/GQS5RfQV/user.jpg' }}" class="w-8 h-8 rounded-full object-cover">
                        <div class="flex-1 relative">
                            <input type="text" wire:model.defer="comentario" wire:keydown.enter="crearComentarioModal" placeholder="Escribe un comentario..." class="w-full bg-gray-100 border-none rounded-full px-4 py-2 text-[14px] focus:ring-0">
                            <button wire:click="crearComentarioModal" class="absolute right-2 top-1/2 -translate-y-1/2 text-blue-500 hover:text-blue-600 font-semibold text-sm">
                                <i class="fa-solid fa-paper-plane"></i>
                            </button>
                        </div>
                    </div>
                    @error('comentario')
                        <span class="text-red-500 text-xs ml-10 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

            </div>
        </div>
    </div>
@endif
