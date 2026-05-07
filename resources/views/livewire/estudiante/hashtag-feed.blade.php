<div>
    <div class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="py-6 flex items-center space-x-4">
                <div class="h-16 w-16 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 text-3xl font-bold">
                    #
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">
                        {{ $hashtag->nombre }}
                    </h1>
                    <p class="mt-1 text-gray-600">
                        {{ $hashtag->contador_uso }} {{ Str::plural('publicación', $hashtag->contador_uso) }} relacionada{{ $hashtag->contador_uso != 1 ? 's' : '' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-3xl mx-auto px-0 sm:px-0 lg:px-0 py-4">
        @if (count($posts))
            <div class="space-y-3">
                @foreach ($posts as $post)
                    <!-- Simplified Card for Hashtag Feed (reusing styles from main feed) -->
                    <div class="bg-white sm:rounded-xl shadow-sm border-y sm:border border-gray-200 mb-3 sm:mb-4 overflow-hidden relative">
                        {{-- Header --}}
                        <div class="px-4 pt-4 pb-2 flex items-center space-x-3">
                            <div class="h-10 w-10 rounded-full overflow-hidden bg-gray-100 flex-shrink-0 border border-gray-200">
                                @if ($post->user->profile_photo_path)
                                    <img src="{{ asset('storage/' . $post->user->profile_photo_path) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gray-200 text-gray-600 font-bold">
                                        {{ strtoupper(substr($post->user->name ?? 'A', 0, 1)) }}
                                    </div>
                                @endif
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[15px] font-semibold text-gray-900">{{ $post->user->name }} {{ $post->user->apellido }}</span>
                                <div class="text-[13px] text-gray-500">{{ $post->created_at->diffForHumans() }}</div>
                            </div>
                        </div>

                        {{-- Contenido con "Ver más" --}}
                        <div class="px-4 pb-2 text-[15px] text-gray-800 whitespace-pre-line break-words" x-data="{ expanded: false }">@if(mb_strlen($post->contenidoPost) > 300)<span x-show="!expanded">{!! \App\Helpers\HashtagHelper::render(Str::limit($post->contenidoPost, 300, '...')) !!} <button @click="expanded = true" class="text-blue-600 font-semibold hover:underline">Ver más</button></span><span x-show="expanded" style="display: none;">{!! \App\Helpers\HashtagHelper::render($post->contenidoPost) !!} <button @click="expanded = false" class="text-blue-600 font-semibold hover:underline">Ver menos</button></span>@else{!! \App\Helpers\HashtagHelper::render($post->contenidoPost) !!}@endif</div>

                        {{-- Imágenes --}}
                        <x-post-images :imagenes="$post->imagenes" />
                        
                        <div class="px-4 py-3 border-t border-gray-100 bg-gray-50 flex justify-between">
                            <a href="{{ route('estudiante.feed') }}" class="text-blue-600 text-sm font-medium hover:underline">
                                <i class="fa-solid fa-arrow-left mr-1"></i> Volver al feed
                            </a>
                            <span class="text-gray-500 text-sm">
                                <i class="fa-solid fa-heart mr-1"></i> {{ $post->reacciones->count() }}
                                <i class="fa-solid fa-comment ml-3 mr-1"></i> {{ $post->comentarios->count() }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="mt-4">
                {{ $posts->links() }}
            </div>
        @else
            <div class="bg-white rounded-xl p-12 text-center shadow-sm border border-gray-200">
                <div class="text-gray-400 mb-4">
                    <i class="fa-solid fa-hashtag text-6xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">No hay publicaciones</h3>
                <p class="text-gray-600">Sé el primero en usar este hashtag en una publicación.</p>
                <a href="{{ route('estudiante.feed') }}" class="mt-6 inline-block bg-blue-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-blue-700 transition">
                    Ir al Feed
                </a>
            </div>
        @endif
    </div>
</div>
