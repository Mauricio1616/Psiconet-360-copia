@if ($verDetalleId)
    <div class="fixed inset-0 z-40 flex items-center justify-center bg-black bg-opacity-40">
        <div class="bg-white rounded-xl shadow-lg w-11/12 max-w-md p-4 relative">
            <button
                wire:click="$set('verDetalleId', null)"
                class="absolute top-2 right-2 text-gray-500 hover:text-red-600 text-xl">
                &times;
            </button>

            @php
                $d = $docs->firstWhere('id', $verDetalleId);
            @endphp

            <h2 class="text-base font-bold text-gray-800 mb-2">{{ $d->tituloDF }}</h2>
            <p class="text-sm text-gray-700 whitespace-pre-line">{{ $d->descripcionDF }}</p>
        </div>
    </div>
@endif
