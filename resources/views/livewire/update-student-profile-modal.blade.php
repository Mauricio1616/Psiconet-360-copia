<div>
<div>
    @if($showModal)
    <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true" x-data x-on:keydown.escape.prevent>
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <!-- Background overlay -->
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <!-- Modal panel -->
            <div class="inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full sm:p-6">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" id="modal-title">
                        Actualizar Datos de Perfil
                    </h3>
                    
                    <div class="mt-2">
                        @if($updateComplete)
                            <div class="p-4 bg-green-100 text-green-700 rounded-lg text-center">
                                <h3 class="font-bold text-lg mb-2">¡Actualización Completada!</h3>
                                <p class="mb-2">Tus datos de ingreso han sido actualizados.</p>
                                <p class="mb-2">Tus datos de ingreso han sido actualizados.</p>
                                <div class="mt-4 text-left inline-block bg-white p-4 rounded shadow border border-green-200">
                                    <p><strong>Usuario:</strong> {{ $user->registroUniversitario }}</p>
                                    <p><strong>Contraseña:</strong> {{ $user->numeroCi }}</p>
                                </div>
                            </div>
                        @else
                            <div class="text-sm text-gray-600 mb-4">
                                Por favor, completa y actualiza la siguiente información para continuar.
                            </div>
                            
                            <form wire:submit.prevent="updateProfile">
                                <div class="space-y-4">
                                    <!-- numWhatsapp -->
                                    <div>
                                        <x-label for="numWhatsapp" value="Número de WhatsApp *" />
                                        <x-input id="numWhatsapp" type="text" class="mt-1 block w-full" wire:model.defer="numWhatsapp" required />
                                        <x-input-error for="numWhatsapp" class="mt-2" />
                                    </div>

                                    <!-- numeroCi -->
                                    <div>
                                        <x-label for="numeroCi" value="Número de CI *" />
                                        <x-input id="numeroCi" type="number" class="mt-1 block w-full" wire:model.defer="numeroCi" required />
                                        <x-input-error for="numeroCi" class="mt-2" />
                                    </div>

                                    <!-- numeroCi_confirmation -->
                                    <div>
                                        <x-label for="numeroCi_confirmation" value="Vuelve a ingresar tu número de CI *" />
                                        <p class="text-xs text-blue-600 mb-1">(Nota: esta será tu nueva contraseña)</p>
                                        <x-input id="numeroCi_confirmation" type="number" class="mt-1 block w-full" wire:model.defer="numeroCi_confirmation" required />
                                        <x-input-error for="numeroCi_confirmation" class="mt-2" />
                                    </div>

                                    <!-- email -->
                                    <div>
                                        <x-label for="email" value="Correo Electrónico (opcional)" />
                                        <x-input id="email" type="email" class="mt-1 block w-full" wire:model.defer="email" />
                                        <x-input-error for="email" class="mt-2" />
                                    </div>

                                    <!-- genero -->
                                    <div>
                                        <x-label for="genero" value="Género (opcional)" />
                                        <select id="genero" wire:model.defer="genero" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full">
                                            <option value="">Seleccione un género...</option>
                                            <option value="Masculino">Masculino</option>
                                            <option value="Femenino">Femenino</option>
                                            <option value="Otro">Otro</option>
                                            <option value="Prefiero no decirlo">Prefiero no decirlo</option>
                                        </select>
                                        <x-input-error for="genero" class="mt-2" />
                                    </div>

                                    <!-- fechaNacimiento -->
                                    <div>
                                        <x-label for="fechaNacimiento" value="Fecha de Nacimiento (opcional)" />
                                        <x-input id="fechaNacimiento" type="date" class="mt-1 block w-full" wire:model.defer="fechaNacimiento" />
                                        <x-input-error for="fechaNacimiento" class="mt-2" />
                                    </div>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>
                
                <div class="mt-5 sm:mt-6 flex justify-end">
                    @if($updateComplete)
                        <x-button class="bg-indigo-600" wire:click="closeModal">
                            Entendido, Volver a iniciar sesión
                        </x-button>
                    @else
                        <x-button wire:click="updateProfile" wire:loading.attr="disabled">
                            Actualizar Datos
                        </x-button>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
</div>
