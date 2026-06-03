<div x-data="{ open: false, id: null, method: 'delete' }"
     x-on:confirm-delete.window="open = true; id = $event.detail.id; method = $event.detail.method || 'delete'"
     x-show="open"
     x-cloak
     class="fixed inset-0 z-40 min-h-full overflow-y-auto overflow-x-hidden transition flex items-center">

    <!-- Overlay -->
    <div aria-hidden="true"
         class="fixed inset-0 w-full h-full bg-black/50 cursor-pointer"
         @click="open = false">
    </div>

    <!-- Modal -->
    <div class="relative w-full cursor-pointer pointer-events-none transition my-auto p-4">
        <div class="w-full py-2 bg-white relative rounded-xl mx-auto max-w-sm shadow-xl cursor-default pointer-events-auto">

            <!-- Cerrar -->
            <button type="button"
                    class="absolute top-2 right-2 text-gray-400 hover:text-gray-600"
                    @click="open = false">

                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                          d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                          clip-rule="evenodd"/>
                </svg>
            </button>

            <!-- Texto -->
            <div class="space-y-2 p-2">
                <div class="p-4 space-y-2 text-center">
                    <h2 class="text-xl font-bold tracking-tight text-gray-800">
                        ¿Eliminar?
                    </h2>

                    <p class="text-gray-500">
                        Esta acción no se puede deshacer.
                    </p>
                </div>
            </div>

            <!-- Botones -->
            <div class="space-y-2">
                <div class="border-t border-gray-200 px-2"></div>

                <div class="px-6 py-2 grid gap-2 grid-cols-2">

                    <button type="button"
                            @click="open = false"
                            class="px-4 py-2 text-sm rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition">
                        Cancelar
                    </button>

                    <button type="button"
                            @click="$wire[method](id); open = false"
                            class="px-4 py-2 text-sm rounded-lg bg-red-600 text-white hover:bg-red-500 transition">
                        Eliminar
                    </button>

                </div>
            </div>

        </div>
    </div>
</div>