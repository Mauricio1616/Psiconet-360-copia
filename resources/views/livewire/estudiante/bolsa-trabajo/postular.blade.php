<div class="fixed inset-0 z-[60] flex items-center justify-center p-4 sm:p-6" style="background-color: rgba(0,0,0,0.6);">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden flex flex-col relative" @click.away="$wire.closePostularModal()">
        
        <div class="bg-indigo-600 p-6 text-white text-center">
            <h3 class="text-xl font-bold">Postular a Vacante</h3>
            <p class="text-indigo-100 text-sm mt-1">{{ $selectedOferta->cargoTrabajo }} en {{ $selectedOferta->empresaTrabajo }}</p>
        </div>

        <form wire:submit.prevent="postular" class="p-6">
            <div class="space-y-4">
                
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Curriculum Vitae (PDF) <span class="text-red-500">*</span></label>
                    <div class="flex items-center justify-center w-full">
                        <label for="cv-file" class="flex flex-col items-center justify-center w-full h-32 border-2 border-indigo-200 border-dashed rounded-xl cursor-pointer bg-gray-50 hover:bg-indigo-50 transition relative overflow-hidden">
                            @if($curriculum)
                                <div class="flex flex-col items-center text-green-600">
                                    <i class="fas fa-file-pdf text-3xl mb-2"></i>
                                    <span class="text-sm font-bold truncate max-w-[200px] px-2">{{ $curriculum->getClientOriginalName() }}</span>
                                    <span class="text-xs text-gray-500 mt-1">Clic para cambiar archivo</span>
                                </div>
                            @else
                                <div class="flex flex-col items-center justify-center pt-5 pb-6 text-gray-500">
                                    <i class="fas fa-cloud-upload-alt text-3xl mb-2 text-indigo-400"></i>
                                    <p class="mb-1 text-sm"><span class="font-bold text-indigo-600">Sube tu CV</span> o arrástralo</p>
                                    <p class="text-xs">Solo formato PDF (Max. 5MB)</p>
                                </div>
                            @endif
                            <input id="cv-file" type="file" wire:model="curriculum" accept=".pdf,application/pdf" class="hidden" />
                        </label>
                    </div>
                    <div wire:loading wire:target="curriculum" class="text-xs text-indigo-600 font-bold mt-2 text-center animate-pulse">Subiendo archivo...</div>
                    @error('curriculum') <span class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Carta de Presentación <span class="text-gray-400 font-normal text-xs">(Opcional)</span></label>
                    <textarea wire:model="cartaPresentacion" rows="4" class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm bg-gray-50 focus:bg-white transition resize-none" placeholder="Escribe un breve mensaje explicando por qué eres el candidato ideal para este puesto..."></textarea>
                    @error('cartaPresentacion') <span class="text-red-500 text-xs mt-1 block font-bold">{{ $message }}</span> @enderror
                </div>

            </div>

            <div class="mt-8 flex justify-end gap-3 pt-4 border-t border-gray-100">
                <button type="button" wire:click="closePostularModal" class="px-4 py-2 text-gray-700 font-bold bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                    Cancelar
                </button>
                <button type="submit" class="px-6 py-2 bg-indigo-600 text-white font-bold rounded-lg shadow-md hover:bg-indigo-700 transition flex items-center justify-center min-w-[140px]" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="postular">Enviar Postulación</span>
                    <span wire:loading wire:target="postular" class="flex items-center">
                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        Enviando...
                    </span>
                </button>
            </div>
        </form>
    </div>
</div>
