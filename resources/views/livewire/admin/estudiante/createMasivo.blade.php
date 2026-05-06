@if ($openModalMasivo)
    <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
        <div class="bg-white w-11/12 md:w-2/3 lg:w-1/2 xl:w-2/5 p-8 rounded-2xl shadow-2xl relative">
            <button wire:click="$set('openModalMasivo', false)"
                class="absolute top-3 right-3 text-gray-500 hover:text-gray-700 text-2xl">&times;</button>

            <h2 class="text-2xl font-bold mb-4 text-gray-800 text-center">
                📥 Importar Usuarios (Rol Estudiante)
            </h2>

            <div class="bg-blue-50 border-l-4 border-blue-400 text-blue-800 p-4 rounded-md mb-6">
                <p class="font-semibold mb-2">Instrucciones para el archivo Excel:</p>
                <ul class="list-disc pl-5 space-y-1 text-sm">
                    <li>El archivo debe tener formato <strong>.xlsx</strong>, <strong>.xls</strong> o
                        <strong>.csv</strong>.
                    </li>
                    <li>Incluye en la primera fila los siguientes encabezados (exactamente con estos nombres):</li>
                </ul>
                <div class="bg-white border border-blue-300 p-3 mt-2 rounded text-sm font-mono overflow-x-auto">
                    nombre | apellido | whatsapp | email | registrouniversitario | numeroci
                </div>
                <p class="text-xs text-gray-600 mt-2">
                    ⚠️ Asegúrate de que cada columna tenga los datos correctos. Todos los usuarios se registrarán con el
                    rol <strong>Estudiante</strong>.
                </p>
            </div>

            {{-- descarga la plantilla aqui  --}}
            <div class="bg-blue-50 border-l-4 border-blue-400 text-blue-800 p-4 rounded-md mb-6">
                <p class="font-semibold mb-2">Descarga la plantilla de Excel:</p>
                <a class="btn bg-green-600 inline-flex items-center px-4 py-2  text-white rounded hover:bg-red-700"
                    href="{{ asset('doc/plantilla.xlsx') }}" download="plantilla.xlsx">
                    <!-- icono opcional -->
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        <!-- Esquina doblada -->
                        <path fill="#10b981" d="M15 3h5v5l-5-5z" />
                    </svg>
                    Descargar plantilla
                </a>
            </div>





            @if (!empty($registrados))
                <div class="bg-green-50 text-green-800 p-4 rounded mb-4 max-h-48 overflow-y-auto border border-green-200">
                    <h3 class="font-bold mb-2 sticky top-0 bg-green-50 py-1 border-b border-green-200">
                        ✅ Se registraron {{ count($registrados) }} estudiantes:
                    </h3>
                    <ul class="list-none space-y-1 text-sm mt-2">
                        @foreach ($registrados as $index => $reg)
                            <li class="border-b last:border-0 border-green-100 py-1 flex items-center justify-between">
                                <div>
                                    <span class="font-semibold text-green-700">Registrado {{ $index + 1 }}:</span> 
                                    {{ $reg['nombre'] }}
                                </div>
                                <span class="text-xs text-gray-500 bg-white px-2 py-0.5 rounded border border-gray-100">{{ $reg['registro'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (!empty($errores))
                <div class="bg-red-100 text-red-700 p-4 rounded mb-4 max-h-64 overflow-y-auto">
                    <h3 class="font-bold mb-3">Errores en la importación:</h3>
                    <ul class="list-disc list-inside space-y-2">
                        @foreach ($errores as $error)
                            <li>
                                <strong>Fila {{ $error['fila'] }}:</strong><br>
                                Errores: {{ implode(', ', $error['errores']) }}<br>
                                Datos:
                                Nombre: {{ $error['datos']['nombre'] ?? 'N/A' }} <br>
                                Apellido: {{ $error['datos']['apellido'] ?? 'N/A' }} <br>
                                WhatsApp: {{ $error['datos']['whatsapp'] ?? 'N/A' }} <br>
                                Email: {{ $error['datos']['email'] ?? 'N/A' }} <br>
                                Registro:
                                {{ $error['datos']['registrouniversitario'] ?? ($error['datos']['registro_universitario'] ?? 'N/A') }}
                                <br>
                                Número CI: {{ $error['datos']['numeroci'] ?? ($error['datos']['numero_ci'] ?? 'N/A') }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif






            <form wire:submit.prevent="importar" class="space-y-6">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Seleccionar archivo Excel</label>
                    <input type="file" wire:model="archivoExcel" accept=".xlsx, .csv, .xls"
                        class="w-full border border-gray-300 p-3 rounded-md focus:ring focus:ring-blue-200">
                    @error('archivoExcel')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="button" wire:click="$set('openModalMasivo', false)"
                        class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg font-semibold">
                        Cancelar
                    </button>
                    <button type="submit" wire:loading.attr="disabled"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg font-semibold flex items-center min-w-[150px] justify-center">
                        <span wire:loading.remove wire:target="importar">Importar Excel</span>
                        <span wire:loading wire:target="importar" class="flex items-center">
                            <i class="fa-solid fa-spinner fa-spin mr-2"></i> Importando...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif
