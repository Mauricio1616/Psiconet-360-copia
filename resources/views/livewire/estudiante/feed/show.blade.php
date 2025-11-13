@extends('layouts.share')

@section('content')
    <div class="max-w-xl mx-auto p-4 bg-white rounded-lg shadow-md relative">

        <!-- Botón de cerrar -->
        <a href="{{ route('estudiante.feed') }}"
            class="absolute top-3 right-3 text-gray-500 hover:text-red-600 transition">
            <i class="fa-solid fa-xmark fa-2x"></i>
        </a>

        <div class="flex items-center space-x-3 mb-4 mt-2">
            <div class="w-12 h-12 rounded-full overflow-hidden">
                @if ($post->user->profile_photo_path)
                    <img src="{{ asset('storage/' . $post->user->profile_photo_path) }}" alt="Perfil"
                        class="w-full h-full object-cover">
                @else
                    <img src="https://i.pravatar.cc/150?u={{ $post->user->id }}" alt="Perfil"
                        class="w-full h-full object-cover">
                @endif
            </div>
            <div>
                <p class="font-bold">{{ $post->user->name }} {{ $post->user->apellido }}</p>
                <p class="text-sm text-gray-500">{{ $post->created_at->diffForHumans() }}</p>
            </div>
        </div>

        <p class="text-gray-700 mb-4">{{ $post->contenidoPost }}</p>

        @if ($post->imagenPost)
            <div class="w-full aspect-square rounded-lg overflow-hidden mb-4">
                <img src="{{ asset('storage/' . $post->imagenPost) }}" class="w-full h-full object-cover"
                    alt="Imagen del post">
            </div>
        @endif

        <div class="flex justify-around items-center py-4 bg-white border-t border-gray-200 rounded-b-lg">
            <!-- Me gusta -->
            <button wire:click="reaccionar({{ $post->id }}, 'like')"
                class="flex-1 flex justify-center items-center space-x-2 text-gray-600 hover:text-c-pri text-lg py-3
        {{ $post->reacciones->where('tipo', 'like')->where('user_id', auth()->id())->count()? 'text-red-500 font-bold': '' }}">
                <i class="fa-solid fa-heart fa-lg"></i>
                <span class="text-base">{{ $post->reacciones->where('tipo', 'like')->count() }} Me gusta</span>
            </button>

            <!-- Comentar -->
            <button wire:click="abrirModalComentario({{ $post->id }})"
                class="flex-1 flex justify-center items-center space-x-2 text-gray-600 hover:text-c-pri text-lg py-3
        {{ $post->reacciones->where('tipo', 'comment')->where('user_id', auth()->id())->count()? 'text-blue-500 font-bold': '' }}">
                <i class="fa-solid fa-comment fa-lg"></i>
                <span class="text-base">{{ $post->comentarios->where('contenido', '!=', null)->count() }} Comentar</span>
            </button>

            <!-- Reportar -->
            <button wire:click="reportar({{ $post->id }})"
                class="flex-1 flex justify-center items-center space-x-2 text-gray-600 hover:text-c-pri text-lg py-3">
                <i class="fa-solid fa-flag fa-lg"></i>
                <span class="text-base">Reportar</span>
            </button>
        </div>
    </div>
@endsection
