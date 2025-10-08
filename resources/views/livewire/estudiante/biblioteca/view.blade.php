@if ($openModal && $libroSeleccionado)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" wire:click="cerrarModal"></div>

        <div class="relative bg-white w-full max-w-5xl h-[90vh] rounded-xl overflow-hidden shadow-2xl flex flex-col">
            <div class="flex justify-between items-center p-4 border-b bg-indigo-600 text-white">
                <h3 class="text-lg sm:text-xl font-semibold truncate pr-4">
                    {{ $libroSeleccionado->tituloLibro }}
                </h3>
                <button wire:click="cerrarModal"
                    class="text-white hover:text-gray-200 text-2xl leading-none">&times;</button>
            </div>

            <div class="flex-1 overflow-hidden">
                <iframe
                    src="{{ asset('pdfjs/web/viewer.html') }}?file={{ urlencode(Storage::url($libroSeleccionado->archivoLibro)) }}#toolbar=0&view=FitH&navpanes=0"
                    class="w-full h-full" allowfullscreen frameborder="0">
                </iframe>

            </div>

            <div class="p-3 text-center text-sm text-gray-500 bg-gray-50">
                <span>📖 Visualización interna — Compatible con móvil y escritorio</span>
            </div>
        </div>
    </div>
@endif
