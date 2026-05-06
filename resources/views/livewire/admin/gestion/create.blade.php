<div class="fixed z-50 inset-0 overflow-y-auto ease-out duration-300" aria-labelledby="modal-title" role="dialog"
    aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">

        <!-- Background Overlay -->
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>

        <!-- Spacer -->
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div
            class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">

            <!-- Modal Header -->
            <div class="bg-indigo-600 px-4 py-3 sm:px-6">
                <h3 class="text-lg leading-6 font-medium text-white" id="modal-title">
                    {{ $gestion_id ? 'Editar Gestión' : 'Nueva Gestión' }}
                </h3>
            </div>

            <!-- Modal Body -->
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6">
                <form>
                    <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-2">

                        <!-- Año -->
                        <div class="sm:col-span-1">
                            <label for="anio" class="block text-sm font-medium text-gray-700">Año</label>
                            <div class="mt-1">
                                <input type="text" wire:model="anio" id="anio"
                                    class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md"
                                    placeholder="Ej: 2025">
                            </div>
                            @error('anio') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <!-- Periodo -->
                        <div class="sm:col-span-1">
                            <label for="periodo" class="block text-sm font-medium text-gray-700">Periodo</label>
                            <div class="mt-1">
                                <input type="text" wire:model="periodo" id="periodo"
                                    class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md"
                                    placeholder="Ej: 1">
                            </div>
                            @error('periodo') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <!-- Nombre - Full Width -->
                        <div class="sm:col-span-2">
                            <label for="nombre" class="block text-sm font-medium text-gray-700">Nombre</label>
                            <div class="mt-1">
                                <input type="text" wire:model="nombre" id="nombre"
                                    class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md"
                                    placeholder="Ej: 1/2025">
                            </div>
                            @error('nombre') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <!-- Fecha Inicio -->
                        <div class="sm:col-span-1">
                            <label for="inicio" class="block text-sm font-medium text-gray-700">Fecha Inicio</label>
                            <div class="mt-1">
                                <input type="date" wire:model="inicio" id="inicio"
                                    class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md">
                            </div>
                            @error('inicio') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <!-- Fecha Fin -->
                        <div class="sm:col-span-1">
                            <label for="fin" class="block text-sm font-medium text-gray-700">Fecha Fin</label>
                            <div class="mt-1">
                                <input type="date" wire:model="fin" id="fin"
                                    class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md">
                            </div>
                            @error('fin') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <!-- Estado -->
                        <div class="sm:col-span-2">
                            <div class="flex items-start">
                                <div class="flex items-center h-5">
                                    <input id="estado" wire:model="estado" type="checkbox"
                                        class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                                </div>
                                <div class="ml-3 text-sm">
                                    <label for="estado" class="font-medium text-gray-700">Activo</label>
                                    <p class="text-gray-500">Marca esta casilla para activar la gestión.</p>
                                </div>
                            </div>
                            @error('estado') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </form>
            </div>

            <!-- Modal Footer -->
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                @if($gestion_id)
                    <button wire:click.prevent="update()" wire:loading.attr="disabled" type="button"
                        class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50">
                        <span wire:loading.remove wire:target="update">Actualizar</span>
                        <span wire:loading wire:target="update">Actualizando...</span>
                    </button>
                @else
                    <button wire:click.prevent="store()" wire:loading.attr="disabled" type="button"
                        class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50">
                        <span wire:loading.remove wire:target="store">Guardar</span>
                        <span wire:loading wire:target="store">Guardando...</span>
                    </button>
                @endif
                <button wire:click="closeModal()" type="button"
                    class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                    Cancelar
                </button>
            </div>

        </div>
    </div>
</div>