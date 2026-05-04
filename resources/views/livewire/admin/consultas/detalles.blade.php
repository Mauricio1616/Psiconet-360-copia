@if ($openModal && $selectedConsulta)
    <div class="fixed inset-0 flex items-start justify-center pt-32 z-50">
        <!-- Fondo semitransparente -->
        <div class="absolute inset-0 bg-black bg-opacity-40" wire:click="cerrarModal"></div>

        <!-- Contenido del modal -->
        <div class="relative bg-white rounded-xl shadow-2xl max-w-4xl w-full p-6 z-10 flex flex-col md:flex-row gap-6">

            <!-- Lado izquierdo: Detalles de la consulta -->
            <div class="md:w-1/2 space-y-4">
                <h2 class="text-lg font-bold text-indigo-800">Detalle de la Consulta</h2>

                <div class="space-y-2 text-sm text-gray-700">
                    <p><span class="font-semibold"><b>Código:</b></span> 00{{ $selectedConsulta->id }}</p>
                    <p><span class="font-semibold"><b>Estudiante:</b></span> {{ $selectedConsulta->user->name }}
                        {{ $selectedConsulta->user->apellido }}</p>
                    <p><span class="font-semibold"><b>Semestre:</b></span> {{ $selectedConsulta->semestreActual }}</p>
                    <p><span class="font-semibold"><b>Motivo:</b></span> {{ $selectedConsulta->categoriaConsulta }}</p>
                    <div
                        class="mt-2 p-3 bg-gray-100 border border-gray-300 rounded-lg shadow-sm min-h-[100px] text-gray-800 text-sm overflow-auto">
                        {!! $selectedConsulta->detalleMotivo !!}
                    </div>

                    <p>
                        <span class="font-semibold"><b>Estado:</b></span>
                        <span
                            class="px-3 py-1 rounded-full text-white text-sm
                        @if (strtolower($selectedConsulta->estadoConsulta) === 'atendido') bg-green-600
                        @elseif(strtolower($selectedConsulta->estadoConsulta) === 'pendiente') bg-yellow-500
                        @elseif(strtolower($selectedConsulta->estadoConsulta) === 'rechazado') bg-red-500
                        @else bg-gray-400 @endif
                    ">
                            {{ $selectedConsulta->estadoConsulta }}
                        </span>
                    </p>
                </div>
            </div>

            <!-- Lado derecho: Formulario para responder -->
            @if ($selectedConsulta->estadoConsulta === 'pendiente')
                <div class="md:w-1/2">
                    <h2 class="text-lg font-bold text-indigo-800 mb-4">Responder Consulta</h2>

                    <form wire:submit.prevent="responderConsulta" class="space-y-3">
                        <label class="block text-sm font-semibold text-gray-700">Respuesta:</label>
                        {{-- <textarea wire:model.defer="respuesta" rows="6"
                        class="w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        placeholder="Escribe tu respuesta aquí..."></textarea> --}}
                        <div class="mt-4" x-data="editorRespuesta()">
                            <label class="block text-sm font-medium text-indigo-700 mb-1">
                                Respuesta
                            </label>

                            <!-- Toolbar -->
                            <div class="flex space-x-2 mb-2">
                                <!-- Negrita -->
                                <button type="button"
                                    :class="{ 'bg-indigo-700 text-white': isBold, 'bg-indigo-100 text-indigo-700': !isBold }"
                                    @click="exec('bold')"
                                    class="px-3 py-1 rounded-lg shadow transition-all duration-200">
                                    <b>B</b>
                                </button>

                                <!-- Cursiva -->
                                <button type="button"
                                    :class="{ 'bg-indigo-700 text-white': isItalic, 'bg-indigo-100 text-indigo-700': !isItalic }"
                                    @click="exec('italic')"
                                    class="px-3 py-1 rounded-lg shadow transition-all duration-200">
                                    <i>I</i>
                                </button>
                            </div>

                            <!-- Editor -->
                            <div wire:ignore contenteditable="true" x-ref="editorRespuesta" @input="sync()"
                                @keyup="updateState()" @mouseup="updateState()"
                                class="mt-1 block w-full min-h-[120px] rounded-xl border border-indigo-300 bg-white px-4 py-3 text-sm text-indigo-800 shadow-inner focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all duration-200 resize-none overflow-auto"
                                placeholder="Escribe tu respuesta aquí…">
                            </div>

                            @error('respuesta')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        @error('respuesta')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror

                        <label class="block text-sm font-semibold text-gray-700">Estado:</label>
                        <select wire:model="estadoRespuesta"
                            class="w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="">Selecciona un estado</option>
                            <option value="atendido">Atendida</option>
                            <option value="rechazado">Rechazada</option>
                        </select>
                        @error('estadoRespuesta')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror

                        <label class="block text-sm font-semibold text-gray-700 mt-3">Adjuntar Documento (Opcional):</label>
                        <select wire:model="documento_slug"
                            class="w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="">Ninguno</option>
                            @foreach($documentos as $doc)
                                <option value="{{ $doc->slug }}">{{ $doc->tituloDF }}</option>
                            @endforeach
                        </select>
                        <p class="text-[10px] text-gray-500 mt-1">El estudiante podrá ver el enlace directo al documento.</p>

                        <button type="submit"
                            class="w-full mt-2 bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition">
                            Enviar Respuesta
                        </button>

                        <button type="button" wire:click="cerrarModal"
                            class="w-full mt-2 bg-red-500 text-white py-2 rounded-lg hover:bg-red-600 transition">
                            Cerrar
                        </button>
                    </form>
                </div>
            @else
                <div class="md:w-1/2 space-y-3">
                    <h2 class="text-lg font-bold text-indigo-800 mb-2">Respuesta</h2>

                    {{-- Nombre del administrador que respondió --}}
                    @if ($selectedConsulta->adminResponder)
                        <p class="text-sm text-gray-600">
                            <span class="font-semibold">Respondido por:</span>
                            <i class="fa-regular fa-circle-user"></i>
                            <b>{{ $selectedConsulta->adminResponder }}</b>
                        </p>
                    @endif

                    {{-- Contenido de la respuesta --}}
                    <div
                        class="mt-1 p-3 bg-gray-100 border border-gray-300 rounded-lg shadow-sm min-h-[100px] text-gray-800 text-sm overflow-auto">
                        {!! $selectedConsulta->respuestaConsulta ?? '<em>No se ha proporcionado respuesta aún.</em>' !!}
                    </div>
                </div>

            @endif


        </div>
    </div>
@endif
@push('scripts')
    <script>
        function editorRespuesta() {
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
                    @this.set('respuesta', this.$refs.editorRespuesta.innerHTML);
                }
            }
        }
    </script>
@endpush
