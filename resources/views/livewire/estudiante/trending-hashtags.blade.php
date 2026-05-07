<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-bold text-gray-900 flex items-center">
            <i class="fa-solid fa-fire text-orange-500 mr-2"></i>
            Tendencias
        </h2>
    </div>

    <div class="space-y-4">
        @forelse($trending as $tag)
            <a href="{{ route('estudiante.hashtags.show', $tag->slug) }}" class="block group" wire:navigate>
                <div class="flex flex-col">
                    <span class="text-[15px] font-bold text-gray-900 group-hover:text-blue-600 transition">
                        #{{ $tag->nombre }}
                    </span>
                    <span class="text-[12px] text-gray-500">
                        {{ $tag->contador_uso }} {{ Str::plural('publicación', $tag->contador_uso) }}
                    </span>
                </div>
            </a>
        @empty
            <p class="text-sm text-gray-500 italic">No hay hashtags aún.</p>
        @endforelse
    </div>
    
    @if($trending->count() > 0)
        <div class="mt-4 pt-4 border-t border-gray-100">
            <a href="#" class="text-blue-600 text-[13px] font-medium hover:underline">Ver más</a>
        </div>
    @endif
</div>
