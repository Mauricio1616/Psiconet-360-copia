@props(['imagenes'])

@php
    $count = is_array($imagenes) ? count($imagenes) : 0;
@endphp

@if($count > 0)
    <div class="w-full bg-gray-100 border-y border-gray-100 overflow-hidden">
        
        @if($count == 1)
            {{-- 1 Imagen: Ancho completo --}}
            <img src="{{ asset('storage/' . $imagenes[0]) }}" class="w-full h-auto max-h-[600px] object-cover sm:object-contain cursor-pointer">
            
        @elseif($count == 2)
            {{-- 2 Imágenes: 50/50 --}}
            <div class="grid grid-cols-2 gap-1 h-[300px] sm:h-[400px]">
                @foreach(array_slice($imagenes, 0, 2) as $img)
                    <img src="{{ asset('storage/' . $img) }}" class="w-full h-full object-cover cursor-pointer">
                @endforeach
            </div>
            
        @elseif($count == 3)
            {{-- 3 Imágenes: 1 grande izquierda, 2 pequeñas derecha --}}
            <div class="grid grid-cols-2 gap-1 h-[300px] sm:h-[400px]">
                <div class="h-full">
                    <img src="{{ asset('storage/' . $imagenes[0]) }}" class="w-full h-full object-cover cursor-pointer">
                </div>
                <div class="grid grid-rows-2 gap-1 h-full">
                    <img src="{{ asset('storage/' . $imagenes[1]) }}" class="w-full h-full object-cover cursor-pointer">
                    <img src="{{ asset('storage/' . $imagenes[2]) }}" class="w-full h-full object-cover cursor-pointer">
                </div>
            </div>
            
        @elseif($count == 4)
            {{-- 4 Imágenes: 2x2 --}}
            <div class="grid grid-cols-2 grid-rows-2 gap-1 h-[300px] sm:h-[400px]">
                @foreach(array_slice($imagenes, 0, 4) as $img)
                    <img src="{{ asset('storage/' . $img) }}" class="w-full h-full object-cover cursor-pointer">
                @endforeach
            </div>
            
        @else
            {{-- 5+ Imágenes: 1 grande izquierda, 3 pequeñas derecha con overlay --}}
            <div class="grid grid-cols-2 gap-1 h-[300px] sm:h-[400px]">
                <div class="h-full">
                    <img src="{{ asset('storage/' . $imagenes[0]) }}" class="w-full h-full object-cover cursor-pointer">
                </div>
                <div class="grid grid-rows-3 gap-1 h-full">
                    <img src="{{ asset('storage/' . $imagenes[1]) }}" class="w-full h-full object-cover cursor-pointer">
                    <img src="{{ asset('storage/' . $imagenes[2]) }}" class="w-full h-full object-cover cursor-pointer">
                    <div class="relative w-full h-full cursor-pointer">
                        <img src="{{ asset('storage/' . $imagenes[3]) }}" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
                            <span class="text-white text-2xl sm:text-3xl font-bold">+{{ $count - 4 }}</span>
                        </div>
                    </div>
                </div>
            </div>
        @endif

    </div>
@endif
