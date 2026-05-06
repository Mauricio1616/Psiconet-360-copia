<div x-data="{ open: @entangle('openModal').live }" x-show="open" style="display: none;"
     x-on:keydown.escape.window="open = false"
     class="fixed inset-0 z-50 flex items-center justify-center">

    <!-- BACKDROP -->
    <div x-show="open" x-transition
         class="fixed inset-0 bg-black/50 backdrop-blur-sm"></div>

    <!-- MODAL -->
    <div x-show="open"
         x-transition
         class="bg-white rounded-2xl shadow-2xl w-full max-w-lg p-6 relative z-50">

        <!-- HEADER -->
        <div class="flex justify-between items-center mb-4">
            <div>
                <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    📄 {{ $materiaNombre }}
                </h3>
                <p class="text-sm text-gray-500">
                    Subir Programa Analítico (PDF)
                </p>
            </div>

            <button @click="open = false"
                class="text-gray-400 hover:text-gray-600 text-xl">
                ✕
            </button>
        </div>

        <!-- CONTENIDO -->
        <div class="space-y-4">

            @if($archivo_pdf_actual)
                <div class="bg-gray-100 p-3 rounded-lg text-sm flex items-center gap-2">
                    📎 
                    <a href="{{ Storage::url($archivo_pdf_actual) }}" target="_blank"
                       class="text-blue-600 hover:underline">
                        Ver documento actual
                    </a>
                </div>
            @endif

            <!-- INPUT FILE -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Seleccionar archivo PDF
                </label>

                <input type="file" wire:model="archivo_pdf" accept="application/pdf"
                    class="block w-full text-sm text-gray-600
                    file:mr-4 file:py-2 file:px-4
                    file:rounded-lg file:border-0
                    file:text-sm file:font-semibold
                    file:bg-c-pri file:text-white
                    hover:file:bg-c-pri/90 transition" />

                @error('archivo_pdf')
                    <span class="text-xs text-red-500">{{ $message }}</span>
                @enderror

                <div wire:loading wire:target="archivo_pdf"
                     class="text-xs text-blue-500 mt-1">
                    Subiendo archivo...
                </div>
            </div>

        </div>

        <!-- FOOTER -->
        <div class="flex justify-end gap-3 mt-6">

            <button @click="open = false"
                class="px-4 py-2 rounded-lg border text-gray-600 hover:bg-gray-100">
                Cancelar
            </button>

            <button wire:click="savePrograma" wire:loading.attr="disabled"
                class="px-5 py-2 rounded-lg bg-c-pri text-white font-semibold 
                       hover:scale-105 transition">
                💾 Guardar
            </button>

        </div>

    </div>
</div>