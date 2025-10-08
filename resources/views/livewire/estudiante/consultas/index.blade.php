<div>
    @include('components.alert')
    @include('livewire.estudiante.consultas.detalles')
    <!-- Formulario de Atención al Estudiante – Fake Mejorado -->
    <div
        class="max-w-4xl mx-auto p-6 sm:p-8 lg:p-10 bg-gradient-to-r from-indigo-50 to-white rounded-3xl shadow-2xl space-y-8">
        <form wire:submit.prevent="create">
            <!-- Título -->
            <h1 class="text-2xl sm:text-3xl font-extrabold text-center text-indigo-800 tracking-wide">
                Formulario de Atención al Estudiante
            </h1>

            <!-- Nombre y registro en la misma fila -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-indigo-700 mb-0">Nombre y apellidos</label>
                    <input wire:model='nombreCompleto' type="text" placeholder="Ej. Ana García López" disabled
                        class="mt-1 block w-full rounded-xl border border-indigo-300 bg-white px-4 py-2 text-sm text-indigo-800 shadow-sm placeholder-indigo-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all duration-200" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-indigo-700 mb-0">Registro universitario</label>
                    <input wire:model='registroUniversitario' type="text" disabled placeholder="Ej. 20200745"
                        class="mt-1 block w-full rounded-xl border border-indigo-300 bg-white px-4 py-2 text-sm text-indigo-800 shadow-sm placeholder-indigo-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all duration-200  " />


                </div>
            </div>

            <!-- Teléfono -->
            <div>
                <label class="block text-sm font-medium text-indigo-700 mb-0">WhatsApp</label>
                <input wire:model='numWhatsapp' disabled type="tel" placeholder="Ej. 62385555"
                    class="mt-1 block w-full rounded-xl border border-indigo-300 bg-white px-4 py-2 text-sm text-indigo-800 shadow-sm placeholder-indigo-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all duration-200" />
            </div>

            <!-- Semestre -->
            <div>
                <label class="block text-sm font-medium text-indigo-700 mb-0">Semestre actual</label>
                <select wire:model='semestreActual'
                    class="mt-1 block w-full rounded-xl border border-indigo-300 bg-white px-4 py-2 text-sm text-indigo-800 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all duration-200 @error('semestreActual') border-red-500 focus:border-red-500 focus:ring-red-200 @enderror">
                    <option selected value="">Seleccione</option>
                    <option>1er semestre</option>
                    <option>2do semestre</option>
                    <option>3er semestre</option>
                    <option>4to semestre</option>
                    <option>5to semestre</option>
                    <option>6to semestre</option>
                    <option>7mo semestre</option>
                    <option>8vo semestre</option>
                    <option>9no semestre</option>
                    <option>10mo semestre</option>
                </select>
            </div>

            <!-- Categorización del motivo -->
            <!-- Categorización del motivo – cada campo en su propia fila -->
            <div>
                <label class="block text-sm font-medium text-indigo-700 mb-1">Categoría del motivo</label>
                <select wire:model="categoriaConsulta"
                    class="mt-1 block w-full rounded-xl border border-indigo-300 bg-white px-4 py-2 text-sm text-indigo-800 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all duration-200 @error('categoriaConsulta') border-red-500 focus:border-red-500 focus:ring-red-200 @enderror">
                    <option value="" selected>Seleccione categoría</option>
                    <option value="Beca">Beca</option>
                    <option value="Certificados">Certificados</option>
                    <option value="Materias / Horarios">Materias / Horarios</option>
                    <option value="Pagos / Financiero">Pagos / Financiero</option>
                    <option value="Otros">Otros</option>
                </select>
            </div>
            <div class="mt-4" x-data="editor()">
                <label class="block text-sm font-medium text-indigo-700 mb-1">
                    Detalles de la Consulta
                </label>

                <!-- Toolbar -->
                <div class="flex space-x-2 mb-2">
                    <!-- Negrita -->
                    <button type="button"
                        :class="{ 'bg-indigo-700 text-white': isBold, 'bg-indigo-100 text-indigo-700': !isBold }"
                        @click="exec('bold')" class="px-3 py-1 rounded-lg shadow transition-all duration-200">
                        <b>B</b>
                    </button>

                    <!-- Cursiva -->
                    <button type="button"
                        :class="{ 'bg-indigo-700 text-white': isItalic, 'bg-indigo-100 text-indigo-700': !isItalic }"
                        @click="exec('italic')" class="px-3 py-1 rounded-lg shadow transition-all duration-200">
                        <i>I</i>
                    </button>
                </div>

                <!-- Editor -->
                <div wire:ignore contenteditable="true" x-ref="editor" @input="sync()" @keyup="updateState()"
                    @mouseup="updateState()"
                    class="mt-1 block w-full min-h-[120px] rounded-xl border border-indigo-300 bg-white px-4 py-3 text-sm text-indigo-800 shadow-inner focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all duration-200 resize-none overflow-auto"
                    placeholder="Escribe aquí…">
                </div>

                @error('detalleMotivo')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>




            <!-- Aceptación -->
            <fieldset class="border border-indigo-200 rounded-xl p-4">
                <legend class="text-sm font-medium text-indigo-700 px-2">Confirmación</legend>
                <div class="space-y-3 mt-2">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input wire:model='confirmarConsulta' type="checkbox"
                            class="rounded border-indigo-300 text-indigo-600 focus:ring-indigo-500 @error('confirmarConsulta') border-red-500 focus:border-red-500 focus:ring-red-200 @enderror" />
                        <span class="text-sm text-indigo-800">Acepto que la información proporcionada es correcta y
                            envío mi
                            consulta</span>
                    </label>
                </div>
            </fieldset>

            <!-- Botón -->
            <div class="pt-2 text-center">
                <button type="submit"
                    class="w-full sm:w-auto inline-flex justify-center rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-lg hover:bg-indigo-700 hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all duration-200">
                    Enviar formulario
                </button>
            </div>
        </form>
    </div>


    <!-- Tabla Fake de Estados de Consultas – Con detalle y botón -->
    <div class="max-w-4xl mx-auto mt-10 bg-white rounded-3xl shadow-2xl p-6 sm:p-8 lg:p-10">
        <h2 class="text-xl font-bold text-indigo-800 mb-6 text-center">Estados de las Consultas</h2>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-indigo-200">
                <thead class="bg-indigo-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase tracking-wider">Detalles
                        </th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase tracking-wider">
                            Estado</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase tracking-wider">
                            Cod.</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase tracking-wider">
                            Fecha</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase tracking-wider">
                            Semestre</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase tracking-wider">
                            Motivo</th>

                        {{-- <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase tracking-wider">
                            Detalle</th> --}}
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-indigo-100">
                    @forelse ($consultas as $index => $row)
                        <tr class="hover:bg-indigo-50 transition-colors duration-200">
                             <!-- Botón detalle -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">
                                <button wire:click="verDetalle({{ $row->id }})"
                                    class="bg-indigo-600 text-white px-3 py-1 rounded-lg text-sm hover:bg-indigo-700 transition">
                                    Ver detalle
                                </button>
                            </td>
                             <!-- Estado -->
                            <td
                                class="px-6 py-4 whitespace-nowrap text-sm font-semibold
            @if ($row->estadoConsulta === 'atendido') text-green-600
            @elseif($row->estadoConsulta === 'pendiente') text-yellow-500
            @elseif($row->estadoConsulta === 'rechazado') text-red-500 @endif
        ">
                                {{ $row->estadoConsulta }}
                            </td>
                            <!-- Número de fila -->
                            {{-- <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">{{ $index + 1 }}</td> --}}

                            <!-- ID o código de consulta -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">00{{ $row->id }}</td>
                            {{-- Fecha --}}

                            {{-- Fecha --}}
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">
                                {{ \Carbon\Carbon::parse($row->created_at)->translatedFormat('d \d\e F \d\e Y \a \l\a\s h:i A') }}
                            </td>

                            <!-- Semestre -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">{{ $row->semestreActual }}
                            </td>

                            <!-- Motivo -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">
                                {{ $row->categoriaConsulta }}
                            </td>



                            <!-- Botón detalle -->
                            {{-- <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">
                                <button wire:click="verDetalle({{ $row->id }})"
                                    class="bg-indigo-600 text-white px-3 py-1 rounded-lg text-sm hover:bg-indigo-700 transition">
                                    Ver detalle
                                </button>
                            </td> --}}
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800 text-center">
                                No hay consultas registradas.
                            </td>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>
</div>
@push('scripts')
    <script>
        function editor() {
            return {
                isBold: false,
                isItalic: false,
                exec(command) {
                    document.execCommand(command, false, null);
                    this.updateState();
                    this.sync();
                },
                updateState() {
                    this.isBold = document.queryCommandState('bold');
                    this.isItalic = document.queryCommandState('italic');
                },
                sync() {
                    @this.set('detalleMotivo', this.$refs.editor.innerHTML);
                }
            }
        }
    </script>
@endpush
