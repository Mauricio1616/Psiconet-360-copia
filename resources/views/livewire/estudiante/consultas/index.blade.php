<div class="max-w-6xl mx-auto p-4 sm:p-6 lg:p-8 space-y-12">
    @include('components.alert')
    @include('livewire.estudiante.consultas.detalles')

    {{-- Encabezado de la página --}}
    <div class="text-center space-y-3">
        <h2 class="text-3xl sm:text-4xl font-black text-indigo-900 tracking-tight">Atención al Estudiante</h2>
        <p class="text-gray-500 max-w-2xl mx-auto text-sm sm:text-base">
            Utiliza este canal oficial para realizar consultas académicas, trámites o solicitudes especiales. Nuestro equipo administrativo te responderá a la brevedad.
        </p>
    </div>

    {{-- Formulario Principal --}}
    <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-indigo-100 border border-gray-100 overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-5 h-full">
            
            {{-- Lado Izquierdo: Información del Usuario (Read Only) --}}
            <div class="lg:col-span-2 bg-gradient-to-br from-indigo-600 to-indigo-800 p-8 sm:p-10 text-white flex flex-col justify-between">
                <div class="space-y-8">
                    <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 inline-flex">
                        <i class="fa-solid fa-user-graduate text-3xl"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold mb-2">Datos Académicos</h3>
                        <p class="text-indigo-100 text-sm leading-relaxed">
                            Esta información se carga automáticamente desde tu perfil oficial de estudiante.
                        </p>
                    </div>

                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-id-card text-sm"></i>
                            </div>
                            <div>
                                <p class="text-[10px] uppercase tracking-widest text-indigo-200 font-bold">Nombre Completo</p>
                                <p class="text-base font-semibold">{{ $nombreCompleto }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-hashtag text-sm"></i>
                            </div>
                            <div>
                                <p class="text-[10px] uppercase tracking-widest text-indigo-200 font-bold">Registro Univ.</p>
                                <p class="text-base font-semibold">{{ $registroUniversitario }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center flex-shrink-0">
                                <i class="fa-brands fa-whatsapp text-sm"></i>
                            </div>
                            <div>
                                <p class="text-[10px] uppercase tracking-widest text-indigo-200 font-bold">WhatsApp Contacto</p>
                                <p class="text-base font-semibold">{{ $numWhatsapp }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-12 p-4 bg-white/5 rounded-2xl border border-white/10">
                    <p class="text-[11px] italic text-indigo-100 leading-tight">
                        <i class="fa-solid fa-shield-halved mr-1"></i>
                        Tu consulta será gestionada siguiendo los protocolos de confidencialidad institucional.
                    </p>
                </div>
            </div>

            {{-- Lado Derecho: Formulario de Consulta --}}
            <div class="lg:col-span-3 p-8 sm:p-10">
                <form wire:submit.prevent="create" class="space-y-6">
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        {{-- Semestre --}}
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-700 uppercase tracking-wider ml-1">Semestre Actual</label>
                            <select wire:model='semestreActual'
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 transition-all text-sm @error('semestreActual') border-red-500 @enderror">
                                <option value="">Seleccione...</option>
                                @for($i=1; $i<=10; $i++)
                                    <option>{{ $i }}{{ ($i==1) ? 'er' : (($i==2) ? 'do' : (($i==3) ? 'er' : 'to')) }} semestre</option>
                                @endfor
                            </select>
                            @error('semestreActual') <span class="text-[10px] text-red-500 font-bold ml-1">{{ $message }}</span> @enderror
                        </div>

                        {{-- Categoría --}}
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-700 uppercase tracking-wider ml-1">Categoría del Motivo</label>
                            <select wire:model="categoriaConsulta"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 transition-all text-sm @error('categoriaConsulta') border-red-500 @enderror">
                                <option value="">Seleccione...</option>
                                <option value="Beca">Beca</option>
                                <option value="Certificados">Certificados</option>
                                <option value="Materias / Horarios">Materias / Horarios</option>
                                <option value="Pagos / Financiero">Pagos / Financiero</option>
                                <option value="Otros">Otros</option>
                            </select>
                            @error('categoriaConsulta') <span class="text-[10px] text-red-500 font-bold ml-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    {{-- Editor de Detalles --}}
                    <div class="space-y-2" x-data="editor()">
                        <label class="text-xs font-bold text-gray-700 uppercase tracking-wider ml-1">Detalles de la Consulta</label>
                        
                        <div class="border border-gray-200 rounded-2xl overflow-hidden focus-within:ring-2 focus-within:ring-indigo-500 transition-all bg-gray-50/30">
                            {{-- Toolbar --}}
                            <div class="flex items-center gap-1 p-2 border-b border-gray-100 bg-white">
                                <button type="button" @click="exec('bold')" :class="isBold ? 'bg-indigo-100 text-indigo-600' : 'hover:bg-gray-100 text-gray-500'" class="w-8 h-8 rounded-lg flex items-center justify-center transition-all">
                                    <i class="fa-solid fa-bold text-xs"></i>
                                </button>
                                <button type="button" @click="exec('italic')" :class="isItalic ? 'bg-indigo-100 text-indigo-600' : 'hover:bg-gray-100 text-gray-500'" class="w-8 h-8 rounded-lg flex items-center justify-center transition-all">
                                    <i class="fa-solid fa-italic text-xs"></i>
                                </button>
                                <div class="w-[1px] h-4 bg-gray-200 mx-1"></div>
                                <button type="button" @click="exec('insertUnorderedList')" class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-gray-100 text-gray-500 transition-all">
                                    <i class="fa-solid fa-list-ul text-xs"></i>
                                </button>
                            </div>

                            {{-- Editable Area --}}
                            <div wire:ignore contenteditable="true" x-ref="editor" @input="sync()" @keyup="updateState()" @mouseup="updateState()"
                                class="w-full min-h-[160px] p-4 text-sm text-gray-800 focus:outline-none overflow-auto"
                                placeholder="Escribe aquí tu solicitud detallada…">
                            </div>
                        </div>
                        @error('detalleMotivo') <span class="text-[10px] text-red-500 font-bold ml-1">{{ $message }}</span> @enderror
                    </div>

                    {{-- Confirmación --}}
                    <div class="bg-indigo-50/50 rounded-2xl p-4 border border-indigo-100">
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <div class="relative flex items-center">
                                <input wire:model='confirmarConsulta' type="checkbox"
                                    class="w-5 h-5 rounded-lg border-indigo-300 text-indigo-600 focus:ring-indigo-500 transition-all cursor-pointer @error('confirmarConsulta') border-red-500 @enderror" />
                            </div>
                            <span class="text-xs text-indigo-900 font-medium group-hover:text-indigo-700 transition-colors">
                                Declaro que la información proporcionada es verídica y acepto ser contactado vía WhatsApp si es necesario.
                            </span>
                        </label>
                        @error('confirmarConsulta') <span class="text-[10px] text-red-500 font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    {{-- Botón de Envío --}}
                    <div class="pt-4">
                        <button type="submit"
                            class="w-full bg-indigo-600 text-white py-4 rounded-2xl font-black shadow-xl shadow-indigo-100 hover:bg-indigo-700 hover:shadow-indigo-200 active:scale-[0.98] transition-all flex items-center justify-center gap-2">
                            <i class="fa-solid fa-paper-plane text-sm"></i>
                            <span>Enviar Consulta Oficial</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Sección de Historial / Estados --}}
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <h3 class="text-xl font-black text-indigo-900 flex items-center gap-2">
                <i class="fa-solid fa-clock-rotate-left"></i>
                Historial de Consultas
            </h3>
            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest bg-gray-50 px-3 py-1 rounded-full border border-gray-100">
                {{ $consultas->count() }} Registros
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($consultas as $row)
                <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 group">
                    <div class="flex items-start justify-between mb-4">
                        <div class="space-y-1">
                            <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest flex items-center gap-1">
                                <i class="fa-solid fa-fingerprint"></i> #00{{ $row->id }}
                            </span>
                            <h4 class="font-bold text-indigo-900 text-base line-clamp-1">{{ $row->categoriaConsulta }}</h4>
                        </div>
                        <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-wider
                            @if ($row->estadoConsulta === 'atendido') bg-green-100 text-green-700
                            @elseif($row->estadoConsulta === 'pendiente') bg-yellow-100 text-yellow-700
                            @elseif($row->estadoConsulta === 'rechazado') bg-red-100 text-red-700 @endif">
                            {{ $row->estadoConsulta }}
                        </span>
                    </div>

                    <div class="space-y-3 mb-6">
                        <div class="flex items-center gap-2 text-[11px] text-gray-500">
                            <i class="fa-solid fa-calendar-day w-4"></i>
                            <span>{{ \Carbon\Carbon::parse($row->created_at)->translatedFormat('d M, Y - H:i') }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-[11px] text-gray-500">
                            <i class="fa-solid fa-graduation-cap w-4"></i>
                            <span>{{ $row->semestreActual }}</span>
                        </div>
                    </div>

                    <button wire:click="verDetalle({{ $row->id }})"
                        class="w-full py-3 bg-indigo-50 text-indigo-600 rounded-xl font-bold text-xs group-hover:bg-indigo-600 group-hover:text-white transition-all shadow-sm">
                        Ver Seguimiento
                    </button>
                </div>
            @empty
                <div class="col-span-full py-20 bg-gray-50/50 rounded-[2.5rem] border-2 border-dashed border-gray-200 flex flex-col items-center justify-center text-center">
                    <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center shadow-sm mb-4">
                        <i class="fa-solid fa-inbox text-3xl text-gray-200"></i>
                    </div>
                    <h5 class="text-lg font-bold text-gray-900">Sin consultas registradas</h5>
                    <p class="text-xs text-gray-500 max-w-xs mx-auto mt-1">
                        Tus solicitudes aparecerán aquí una vez que envíes tu primer formulario.
                    </p>
                </div>
            @endforelse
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
