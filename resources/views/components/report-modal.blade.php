<div
    x-data="{ open: false, id: null, motivo: '' }"
    x-on:abrir-reporte.window="open = true; id = $event.detail.id"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-40 min-h-full flex items-center justify-center p-4">

    <!-- Overlay -->
    <div class="fixed inset-0 bg-black/50" @click="open = false"></div>

    <!-- Modal -->
    <div class="relative w-full max-w-sm bg-white rounded-xl shadow-lg p-5 pointer-events-auto">

        <!-- Cerrar -->
        <button
            class="absolute top-3 right-3 text-gray-400 hover:text-gray-600"
            @click="open = false">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <!-- Contenido -->
        <h2 class="text-lg font-bold text-center mb-2">Reportar Publicación</h2>
        <p class="text-sm text-gray-600 mb-3 text-center">Describe el motivo del reporte:</p>

        <textarea
            x-model="motivo"
            class="w-full border rounded-md p-2 text-sm"
            rows="3"
            placeholder="Escribe tu motivo aquí..."></textarea>

        <!-- Botones -->
        <div class="grid grid-cols-2 gap-3 mt-4">

            <button
                @click="open = false"
                class="py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100">
                Cancelar
            </button>

            <button
                @click="
                    if (motivo.trim() !== '') {
                        $wire.reportar(id, motivo);
                        motivo = '';
                        open = false;
                    }
                "
                class="py-2 rounded-lg bg-red-600 text-white hover:bg-red-500">
                Enviar
            </button>

        </div>
    </div>

</div>
