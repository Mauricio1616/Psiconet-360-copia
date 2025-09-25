@if($openModal)
<div class="fixed inset-0 flex items-center justify-center z-50">
    <!-- Fondo semitransparente -->
    <div class="absolute inset-0 bg-black bg-opacity-40" wire:click="$set('openModal', false)"></div>

    <!-- Contenido del modal -->
    <div class="relative bg-white rounded-xl shadow-2xl max-w-md w-full p-6 space-y-4 z-10">
        <h2 class="text-lg font-bold text-indigo-800 mb-4">Registrar Estudiante</h2>

        <form wire:submit.prevent="registrarEstudiante" class="space-y-3">
            @php
                $classes = 'w-full border rounded-lg p-2 focus:outline-none focus:ring-2';
            @endphp

            <div>
                <label class="block text-sm font-semibold text-gray-700">Nombre:</label>
                <input type="text" wire:model.defer="name"
                    class="{{ $classes }} @error('name') border-red-500 focus:ring-red-500 @else border-gray-300 focus:ring-indigo-500 @enderror"
                    placeholder="Nombre">
                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700">Apellidos:</label>
                <input type="text" wire:model.defer="apellido"
                    class="{{ $classes }} @error('apellido') border-red-500 focus:ring-red-500 @else border-gray-300 focus:ring-indigo-500 @enderror"
                    placeholder="Apellido">
                @error('apellido') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700">Número de WhatsApp:</label>
                <input type="text" wire:model.defer="numWhatsapp"
                    class="{{ $classes }} @error('numWhatsapp') border-red-500 focus:ring-red-500 @else border-gray-300 focus:ring-indigo-500 @enderror"
                    placeholder="Opcional">
                @error('numWhatsapp') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700">Email:</label>
                <input type="email" wire:model.defer="email"
                    class="{{ $classes }} @error('email') border-red-500 focus:ring-red-500 @else border-gray-300 focus:ring-indigo-500 @enderror"
                    placeholder="Correo electrónico">
                @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700">Registro Universitario:</label>
                <input type="text" wire:model.defer="registroUniversitario"
                    class="{{ $classes }} @error('registroUniversitario') border-red-500 focus:ring-red-500 @else border-gray-300 focus:ring-indigo-500 @enderror"
                    placeholder="Registro Universitario">
                @error('registroUniversitario') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700">Número de C.I.:</label>
                <input type="text" wire:model.defer="numeroCi"
                    class="{{ $classes }} @error('numeroCi') border-red-500 focus:ring-red-500 @else border-gray-300 focus:ring-indigo-500 @enderror"
                    placeholder="Número de C.I.">
                @error('numeroCi') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <button type="submit"
                class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition">
                Registrar
            </button>
        </form>

        <button wire:click="$set('openModal', false)"
            class="w-full mt-2 bg-red-500 text-white py-2 rounded-lg hover:bg-red-600 transition">
            Cancelar
        </button>
    </div>
</div>
@endif
