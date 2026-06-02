<!-- Modal Fullscreen -->
@if ($openModal)
    <div class="fixed inset-0 bg-white z-50 flex flex-col">
        <!-- Modal Header -->
        <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 px-6 py-4 flex justify-between items-center shadow-lg">
            <h2 class="text-2xl font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-user-graduate"></i>
                {{ $asignacion_id ? 'Editar Asignación' : 'Nueva Asignación Académica' }}
            </h2>
            <button wire:click="$set('openModal', false)" class="text-white hover:text-gray-200 transition">
                <i class="fa-solid fa-times text-2xl"></i>
            </button>
        </div>

        <!-- Modal Body -->
        <div class="flex-1 overflow-y-auto p-6 bg-gray-50">
            <div class="max-w-full mx-auto">
                <form wire:submit.prevent="create">
                    @if(!$asignacion_id)
                        {{-- Create Mode with Alpine.js for filtering --}}
                        <div x-data="{
                            selectedGrupo: '',
                            selectedMaterias: @entangle('materia_id'),
                            toggleMateria(id) {
                                const index = this.selectedMaterias.indexOf(id);
                                if (index === -1) {
                                    this.selectedMaterias.push(id);
                                } else {
                                    this.selectedMaterias.splice(index, 1);
                                }
                            },
                            isSelected(id) {
                                return this.selectedMaterias.includes(id);
                            },
                            clearAll() {
                                this.selectedMaterias = [];
                            }
                        }">
                            {{-- Top Filters Row --}}
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                                {{-- Gestion Filter --}}
                                <div class="bg-white p-4 rounded-xl shadow-lg border-2 border-gray-200">
                                    <label class="block text-gray-800 font-semibold mb-3 text-base flex items-center gap-2">
                                        <i class="fa-solid fa-calendar-days text-indigo-600"></i>
                                        Gestión
                                    </label>
                                    <select wire:model.live="gestion_id"
                                        class="w-full border-2 rounded-lg px-4 py-2 text-base focus:ring-2 focus:border-indigo-500 transition @error('gestion_id') border-red-500 focus:ring-red-500 @else border-gray-300 focus:ring-indigo-500 @enderror">
                                        <option value="">Seleccione Gestión</option>
                                        @foreach($gestiones as $gestion)
                                            <option value="{{ $gestion->id }}">
                                                {{ $gestion->nombre }} ({{ $gestion->anio }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('gestion_id') <span class="text-red-600 text-sm mt-2 block font-medium">{{ $message }}</span> @enderror
                                </div>

                                {{-- Docente Filter --}}
                                <div class="bg-white p-4 rounded-xl shadow-lg border-2 border-gray-200">
                                    <label class="block text-gray-800 font-semibold mb-3 text-base flex items-center gap-2">
                                        <i class="fa-solid fa-chalkboard-user text-indigo-600"></i>
                                        Docente
                                    </label>
                                    <select wire:model="user_id"
                                        class="w-full border-2 border-gray-300 rounded-lg px-4 py-2 text-base focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                                        <option value="">Todos</option>
                                        @foreach($docentes as $docente)
                                            <option value="{{ $docente->id }}">
                                                {{ $docente->name }} {{ $docente->apellido }} - CI: {{ $docente->numeroCi }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('user_id') <span class="text-red-600 text-sm mt-2 block font-medium">{{ $message }}</span> @enderror
                                </div>

                                {{-- Grupo Filter with Alpine --}}
                                <div class="bg-white p-4 rounded-xl shadow-lg border-2 border-gray-200">
                                    <label class="block text-gray-800 font-semibold mb-3 text-base flex items-center gap-2">
                                        <i class="fa-solid fa-users text-indigo-600"></i>
                                        Grupo
                                    </label>
                                    <select x-model="selectedGrupo"
                                        class="w-full border-2 border-gray-300 rounded-lg px-4 py-2 text-base focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                                        <option value="">Todos</option>
                                        @foreach($materias->pluck('grupo')->unique()->filter()->sort() as $grupo)
                                            <option value="{{ $grupo }}">Grupo {{ $grupo }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- Materias Grid Section --}}
                            <div class="bg-white p-6 rounded-xl shadow-lg border-2 border-gray-200">
                                <div class="text-center mb-4">
                                    <label class="text-gray-800 font-bold text-lg tracking-wide">
                                        ESTADO DE MATERIAS REGISTRADO
                                    </label>
                                    {{-- Color Legend --}}
                                    <div class="flex flex-wrap justify-center gap-4 mt-3 text-xs">
                                        <div class="flex items-center gap-1">
                                            <div class="w-4 h-4 rounded border-2 border-blue-400 bg-blue-50"></div>
                                            <span class="text-gray-600">Grupo A</span>
                                        </div>
                                        <div class="flex items-center gap-1">
                                            <div class="w-4 h-4 rounded border-2 border-purple-400 bg-purple-50"></div>
                                            <span class="text-gray-600">Grupo B</span>
                                        </div>
                                        <div class="flex items-center gap-1">
                                            <div class="w-4 h-4 rounded border-2 border-amber-500 bg-amber-100"></div>
                                            <span class="text-gray-600">Ya asignada</span>
                                        </div>
                                        <div class="flex items-center gap-1">
                                            <div class="w-4 h-4 rounded ring-2 ring-green-500 bg-green-100"></div>
                                            <span class="text-gray-600">Seleccionada</span>
                                        </div>
                                    </div>
                                </div>

                                {{-- Materias Grid by Semestre Columns --}}
                                <div class="overflow-x-auto border-2 border-gray-200 rounded-lg p-4 bg-gray-50" style="max-height: calc(100vh - 400px);">
                                    @php
                                        $materiasBySemestre = $materias->groupBy('semestre')->sortKeys();
                                        $allSemestres = ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12'];
                                    @endphp
                                    
                                    <div class="flex gap-4 min-w-max">
                                        @foreach($allSemestres as $sem)
                                            @php
                                                $materiasGrupo = $materiasBySemestre->get($sem, collect([]));
                                                $gruposEnSemestre = $materiasGrupo->pluck('grupo')->unique()->filter()->values()->toArray();
                                            @endphp
                                            <div class="semestre-column flex-shrink-0" 
                                                x-show="selectedGrupo === '' || {{ json_encode($gruposEnSemestre) }}.includes(selectedGrupo)"
                                                style="width: 130px;">
                                                {{-- Semestre Header --}}
                                                <div class="bg-gray-100 text-gray-600 px-3 py-2 rounded-t-lg font-bold text-sm text-center border-b-2 border-gray-300">
                                                    @if($sem == '11')
                                                        Electivas
                                                    @elseif($sem == '12')
                                                        Talleres
                                                    @else
                                                        {{ $sem }}°
                                                    @endif
                                                </div>
                                                
                                                {{-- Materias Cards Stack --}}
                                                <div class="space-y-2 pt-2 max-h-[500px] overflow-y-auto">
                                                    @foreach($materiasGrupo as $materia)
                                                        @php
                                                            $isAsignada = in_array($materia->id, $materiasAsignadas ?? []);
                                                            $grupoColor = match($materia->grupo) {
                                                                'A' => 'border-blue-400 hover:border-blue-600',
                                                                'B' => 'border-purple-400 hover:border-purple-600',
                                                                default => 'border-gray-400 hover:border-gray-600'
                                                            };
                                                            $grupoBgColor = match($materia->grupo) {
                                                                'A' => 'bg-blue-50',
                                                                'B' => 'bg-purple-50',
                                                                default => 'bg-gray-50'
                                                            };
                                                            $checkmarkColor = match($materia->grupo) {
                                                                'A' => 'bg-blue-400',
                                                                'B' => 'bg-purple-400',
                                                                default => 'bg-gray-400'
                                                            };
                                                        @endphp
                                                        <div class="materia-card relative rounded-lg p-2 cursor-pointer transition-all hover:shadow-lg border-2 {{ $isAsignada ? 'border-amber-500 bg-amber-100' : $grupoColor . ' ' . $grupoBgColor }}"
                                                            x-show="selectedGrupo === '' || '{{ $materia->grupo }}' === selectedGrupo"
                                                            x-bind:class="isSelected({{ $materia->id }}) ? 'ring-2 ring-green-500 !bg-green-100' : ''"
                                                            @click="toggleMateria({{ $materia->id }})"
                                                            data-asignada="{{ $isAsignada ? 'true' : 'false' }}">
                                                            
                                                            {{-- Status Indicator --}}
                                                            @if($isAsignada)
                                                                <div class="absolute top-1 left-1 w-4 h-4 rounded-full bg-amber-500 flex items-center justify-center" title="Ya asignada a un docente">
                                                                    <i class="fa-solid fa-user-check text-white text-[6px]"></i>
                                                                </div>
                                                            @endif
                                                            
                                                            {{-- Checkmark Icon --}}
                                                            <div class="checkmark absolute top-1 right-1 w-4 h-4 rounded-full flex items-center justify-center transition-all {{ $checkmarkColor }}"
                                                                x-bind:class="isSelected({{ $materia->id }}) ? 'bg-green-600' : ''">
                                                                <i class="fa-solid fa-check text-white text-[8px]"></i>
                                                            </div>
                                                            
                                                            {{-- Group Badge --}}
                                                            <!-- <div class="absolute bottom-1 right-1 text-[8px] font-bold {{ $materia->grupo === 'A' ? 'text-blue-600' : 'text-purple-600' }}">
                                                                {{ $materia->grupo }}
                                                            </div> -->
                                                            
                                                            {{-- Materia Content --}}
                                                            <div class="pr-5 {{ $isAsignada ? 'pl-5' : '' }}">
                                                                <h4 class="font-semibold text-[9px] {{ $isAsignada ? 'text-amber-800' : 'text-gray-700' }} leading-tight line-clamp-2" title="{{ $materia->nombre }}">
                                                                    {{ Str::limit($materia->nombre, 18) }}
                                                                </h4>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                    
                                                    @if($materiasGrupo->isEmpty())
                                                        <div class="text-center text-gray-400 text-xs py-4 italic">
                                                            Sin materias
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                {{-- Selection Counter --}}
                                <div class="mt-4 bg-gradient-to-r from-indigo-50 to-indigo-100 px-4 py-3 rounded-lg border-2 border-indigo-200">
                                    <div class="flex items-center justify-between">
                                        <span class="text-base text-gray-700 font-medium">Materias seleccionadas:</span>
                                        <span class="text-2xl font-bold text-indigo-600" x-text="selectedMaterias.length"></span>
                                    </div>
                                    <button type="button" 
                                        x-show="selectedMaterias.length > 0"
                                        @click="clearAll()"
                                        class="mt-2 text-sm text-red-600 hover:text-red-800 font-medium flex items-center gap-1">
                                        <i class="fa-solid fa-times-circle"></i>
                                        Limpiar selección
                                    </button>
                                </div>
                                
                                @error('materia_id') <span class="text-red-600 text-sm mt-2 block font-medium">{{ $message }}</span> @enderror
                                @error('materia_id.*') <span class="text-red-600 text-sm mt-2 block font-medium">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    @else
                        {{-- Edit Mode: Docente and Materia Selection --}}
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                            {{-- Gestion Filter --}}
                            <div class="bg-white p-4 rounded-xl shadow-lg border-2 border-gray-200">
                                <label class="block text-gray-800 font-semibold mb-3 text-base flex items-center gap-2">
                                    <i class="fa-solid fa-calendar-days text-indigo-600"></i>
                                    Gestión
                                </label>
                                <select wire:model.live="gestion_id"
                                    class="w-full border-2 border-gray-300 rounded-lg px-4 py-2 text-base focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                                    <option value="">Seleccione Gestión</option>
                                    @foreach($gestiones as $gestion)
                                        <option value="{{ $gestion->id }}">
                                            {{ $gestion->nombre }} ({{ $gestion->anio }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('gestion_id') <span class="text-red-600 text-sm mt-2 block font-medium">{{ $message }}</span> @enderror
                            </div>

                            <div class="bg-white p-4 rounded-xl shadow-lg border-2 border-gray-200">
                                <label class="block text-gray-800 font-semibold mb-3 text-base flex items-center gap-2">
                                    <i class="fa-solid fa-chalkboard-user text-indigo-600"></i>
                                    Docente
                                </label>
                                <select wire:model="user_id"
                                    class="w-full border-2 border-gray-300 rounded-lg px-4 py-2 text-base focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                                    <option value="">Seleccione un docente</option>
                                    @foreach($docentes as $docente)
                                        <option value="{{ $docente->id }}">
                                            {{ $docente->name }} {{ $docente->apellido }} - CI: {{ $docente->numeroCi }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('user_id') <span
                                class="text-red-600 text-sm mt-2 block font-medium">{{ $message }}</span> @enderror
                            </div>

                            <div class="bg-white p-4 rounded-xl shadow-lg border-2 border-gray-200">
                                <label class="block text-gray-800 font-semibold mb-3 text-base flex items-center gap-2">
                                    <i class="fa-solid fa-book text-indigo-600"></i>
                                    Materia
                                </label>
                                <select wire:model="materia_id.0"
                                    class="w-full border-2 border-gray-300 rounded-lg px-4 py-2 text-base focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                                    <option value="">Seleccione una materia</option>
                                    @foreach($materias as $materia)
                                        <option value="{{ $materia->id }}">
                                            {{ $materia->nombre }} ({{ $materia->codigo }}) - {{ $materia->horas }}h
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    @endif

                </form>
            </div>
        </div>

        <!-- Modal Footer - Fixed at bottom -->
        <div class="bg-white border-t-2 border-gray-300 px-8 py-4 flex justify-end gap-4 shadow-lg">
            <button type="button" wire:click="$set('openModal', false)"
                class="px-8 py-3 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400 transition font-semibold text-base flex items-center gap-2">
                <i class="fa-solid fa-times"></i>
                Cancelar
            </button>

            <button type="submit" wire:click="create"
                class="px-8 py-3 bg-gradient-to-r from-indigo-600 to-indigo-700 text-white rounded-lg hover:from-indigo-700 hover:to-indigo-800 transition font-semibold text-base shadow-lg flex items-center gap-2">
                <i class="fa-solid fa-save"></i>
                {{ $asignacion_id ? 'Actualizar' : 'Guardar Asignación' }}
            </button>
        </div>
    </div>
@endif