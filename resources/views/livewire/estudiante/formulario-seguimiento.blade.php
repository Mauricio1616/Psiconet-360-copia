<div class="max-w-4xl mx-auto py-10 sm:px-6 lg:px-8">
    
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-3xl font-bold text-gray-800">
                <i class="fa-solid fa-clipboard-check text-indigo-600 mr-2"></i> Formulario de Seguimiento Académico
            </h2>
            <p class="text-gray-600 mt-1">Verificación de avance y cumplimiento del programa analítico.</p>
        </div>
        <a href="{{ route('estudiante.programa') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition font-medium">
            <i class="fa-solid fa-arrow-left mr-1"></i> Volver
        </a>
    </div>

    @if($yaRealizado)
    <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg shadow-sm">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <i class="fa-solid fa-circle-check text-green-500 text-2xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-bold text-green-800">Seguimiento Realizado</h3>
                <p class="mt-1 text-sm text-green-700">
                    Ya completaste este formulario para la gestión actual. A continuación puedes ver tus respuestas (Modo Solo Lectura).
                </p>
            </div>
        </div>
    </div>
    @endif

    @if ($errors->any())
    <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg shadow-sm animate-pulse">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <i class="fa-solid fa-triangle-exclamation text-red-500 text-2xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-bold text-red-800">Campos Incompletos</h3>
                <p class="mt-1 text-sm text-red-700">
                    Por favor, asegúrate de responder todas las preguntas obligatorias antes de enviar el formulario.
                </p>
            </div>
        </div>
    </div>
    @endif

    <form wire:submit.prevent="submit" class="space-y-8">
        <fieldset @disabled($yaRealizado)>
        
        @if($archivoPdf)
        <!-- 2. PROGRAMA ANALÍTICO PDF -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
            <h3 class="text-lg font-bold text-gray-800 border-b pb-2 mb-4 flex items-center">
                <i class="fa-solid fa-file-pdf text-red-500 mr-3"></i> Programa Analítico (Referencia)
            </h3>
            <div class="w-full h-96 bg-gray-50 border border-gray-200 rounded-lg overflow-hidden">
                <iframe src="{{ Storage::url($archivoPdf) }}" class="w-full h-[800px] border-0"></iframe>
            </div>
            <div class="mt-2 text-right">
                <a href="{{ Storage::url($archivoPdf) }}" target="_blank" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Abrir en pestaña nueva
                </a>
            </div>
        </div>
        @endif
        <!-- 1. INFORMACIÓN GENERAL -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
            <h3 class="text-lg font-bold text-gray-800 border-b pb-2 mb-4 flex items-center">
                <span class="bg-indigo-100 text-indigo-700 w-8 h-8 rounded-full flex items-center justify-center mr-3 font-bold">1</span>
                Información General
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div class="bg-gray-50 p-3 rounded-lg border border-gray-100">
                    <span class="text-gray-500 block text-xs font-semibold uppercase">Estudiante</span>
                    <span class="font-bold text-gray-800">{{ auth()->user()->name }} {{ auth()->user()->apellido }}</span>
                </div>
                <div class="bg-gray-50 p-3 rounded-lg border border-gray-100">
                    <span class="text-gray-500 block text-xs font-semibold uppercase">Materia</span>
                    <span class="font-bold text-gray-800">{{ $materia->nombre }} ({{ $materia->codigo }})</span>
                </div>
                <div class="bg-gray-50 p-3 rounded-lg border border-gray-100">
                    <span class="text-gray-500 block text-xs font-semibold uppercase">Docente</span>
                    <span class="font-bold text-gray-800">{{ $docenteAsignado }}</span>
                </div>
                <div class="bg-gray-50 p-3 rounded-lg border border-gray-100">
                    <span class="text-gray-500 block text-xs font-semibold uppercase">Gestión / Fecha</span>
                    <span class="font-bold text-gray-800">{{ $gestionActiva->nombre ?? 'N/A' }} | {{ now()->format('d/m/Y') }}</span>
                </div>
                <div class="bg-gray-50 p-3 rounded-lg border border-gray-100">
                    <span class="text-gray-500 block text-xs font-semibold uppercase">Semestre / Grupo</span>
                    <span class="font-bold text-gray-800">Semestre {{ $materia->semestre }} | Grupo {{ $materia->grupo ?? 'Único' }}</span>
                </div>
            </div>
        </div>

        <!-- 2. SEGUIMIENTO DEL AVANCE ACADÉMICO -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
            <div class="flex justify-between items-center border-b pb-2 mb-4">
                <h3 class="text-lg font-bold text-gray-800 flex items-center">
                    <span class="bg-indigo-100 text-indigo-700 w-8 h-8 rounded-full flex items-center justify-center mr-3 font-bold">2</span>
                    Seguimiento del Avance Académico
                </h3>
                <span class="text-xs font-semibold text-gray-500 bg-gray-100 px-2 py-1 rounded">Escala: 1 (Nunca) al 5 (Siempre)</span>
            </div>
            
            <div class="space-y-4">
                @php
                    $q2 = [
                        'q2_1' => '¿El docente desarrolla los temas según el programa académico?',
                        'q2_2' => '¿El avance registrado coincide con lo realizado en clases?',
                        'q2_3' => '¿Las unidades se desarrollan en orden?',
                        'q2_4' => '¿El docente cumple con las horas de clase programadas?',
                        'q2_5' => '¿Se respetan las fechas del cronograma?',
                        'q2_6' => '¿Las actividades realizadas corresponden al contenido planificado?',
                        'q2_7' => '¿El avance actual de la materia es adecuado?',
                        'q2_8' => '¿El docente concluye los temas planificados en cada clase?'
                    ];
                @endphp
                
                @foreach($q2 as $key => $question)
                <div class="flex flex-col md:flex-row md:items-center justify-between p-3 rounded-lg transition @error('respuestas.'.$key) bg-red-50 border border-red-300 shadow-sm @else hover:bg-gray-50 @enderror">
                    <label class="text-sm font-medium mb-2 md:mb-0 md:w-2/3 @error('respuestas.'.$key) text-red-700 font-bold @else text-gray-700 @enderror">{{ $question }}</label>
                    <div class="flex items-center gap-3">
                        @for($i = 1; $i <= 5; $i++)
                            <label class="flex flex-col items-center cursor-pointer">
                                <input type="radio" wire:model="respuestas.{{ $key }}" value="{{ $i }}" class="w-4 h-4 text-indigo-600 focus:ring-indigo-500">
                                <span class="text-xs text-gray-500 mt-1">{{ $i }}</span>
                            </label>
                        @endfor
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- 3. DESARROLLO DE CONTENIDOS -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
            <h3 class="text-lg font-bold text-gray-800 border-b pb-2 mb-4 flex items-center">
                <span class="bg-indigo-100 text-indigo-700 w-8 h-8 rounded-full flex items-center justify-center mr-3 font-bold">3</span>
                Desarrollo de Contenidos
            </h3>
            
            <div class="space-y-4">
                @php
                    $q3 = [
                        'q3_1' => '¿El docente presentó el programa analítico al inicio?',
                        'q3_2' => '¿Se socializaron los criterios de evaluación?',
                        'q3_3' => '¿Se entregan materiales de apoyo?',
                        'q3_4' => '¿Se realizan prácticas o actividades relacionadas?',
                        'q3_5' => '¿Se explican claramente los contenidos?'
                    ];
                @endphp
                
                @foreach($q3 as $key => $question)
                <div class="flex flex-col md:flex-row md:items-center justify-between p-3 rounded-lg transition @error('respuestas.'.$key) bg-red-50 border border-red-300 shadow-sm @else hover:bg-gray-50 @enderror">
                    <label class="text-sm font-medium mb-2 md:mb-0 md:w-2/3 @error('respuestas.'.$key) text-red-700 font-bold @else text-gray-700 @enderror">{{ $question }}</label>
                    <div class="flex items-center gap-4">
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="radio" wire:model="respuestas.{{ $key }}" value="si" class="text-indigo-600 focus:ring-indigo-500">
                            <span class="ml-2 text-sm text-gray-700">Sí</span>
                        </label>
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="radio" wire:model="respuestas.{{ $key }}" value="no" class="text-red-600 focus:ring-red-500">
                            <span class="ml-2 text-sm text-gray-700">No</span>
                        </label>
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="radio" wire:model="respuestas.{{ $key }}" value="parcialmente" class="text-yellow-600 focus:ring-yellow-500">
                            <span class="ml-2 text-sm text-gray-700">Parcialmente</span>
                        </label>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- 4. CONTROL DE CUMPLIMIENTO -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
            <h3 class="text-lg font-bold text-gray-800 border-b pb-2 mb-4 flex items-center">
                <span class="bg-indigo-100 text-indigo-700 w-8 h-8 rounded-full flex items-center justify-center mr-3 font-bold">4</span>
                Control de Cumplimiento
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="@error('respuestas.q4_1') bg-red-50 p-2 rounded-lg border border-red-300 shadow-sm @enderror">
                    <label class="block text-sm font-semibold mb-2 @error('respuestas.q4_1') text-red-700 @else text-gray-700 @enderror">¿Cómo considera el avance de la materia?</label>
                    <select wire:model="respuestas.q4_1" class="w-full rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('respuestas.q4_1') border-red-500 @else border-gray-300 @enderror">
                        <option value="">Seleccione una opción...</option>
                        <option value="Muy atrasado">Muy atrasado</option>
                        <option value="Atrasado">Atrasado</option>
                        <option value="Adecuado">Adecuado</option>
                        <option value="Avanzado">Avanzado</option>
                        <option value="Muy avanzado">Muy avanzado</option>
                    </select>
                </div>
                <div class="@error('respuestas.q4_2') bg-red-50 p-2 rounded-lg border border-red-300 shadow-sm @enderror">
                    <label class="block text-sm font-semibold mb-2 @error('respuestas.q4_2') text-red-700 @else text-gray-700 @enderror">¿Cuánto del programa considera que se ha desarrollado?</label>
                    <select wire:model="respuestas.q4_2" class="w-full rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('respuestas.q4_2') border-red-500 @else border-gray-300 @enderror">
                        <option value="">Seleccione una opción...</option>
                        <option value="0% - 20%">0% – 20%</option>
                        <option value="21% - 40%">21% – 40%</option>
                        <option value="41% - 60%">41% – 60%</option>
                        <option value="61% - 80%">61% – 80%</option>
                        <option value="81% - 100%">81% – 100%</option>
                    </select>
                </div>
                <div class="md:col-span-2 @error('respuestas.q4_3') bg-red-50 p-2 rounded-lg border border-red-300 shadow-sm @enderror">
                    <label class="block text-sm font-semibold mb-2 @error('respuestas.q4_3') text-red-700 @else text-gray-700 @enderror">¿Existen temas pendientes importantes?</label>
                    <div class="flex gap-4">
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="radio" wire:model="respuestas.q4_3" value="si" class="text-indigo-600">
                            <span class="ml-2">Sí</span>
                        </label>
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="radio" wire:model="respuestas.q4_3" value="no" class="text-indigo-600">
                            <span class="ml-2">No</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- 5. PARTICIPACIÓN Y METODOLOGÍA -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
            <div class="flex justify-between items-center border-b pb-2 mb-4">
                <h3 class="text-lg font-bold text-gray-800 flex items-center">
                    <span class="bg-indigo-100 text-indigo-700 w-8 h-8 rounded-full flex items-center justify-center mr-3 font-bold">5</span>
                    Participación y Metodología
                </h3>
                <span class="text-xs font-semibold text-gray-500 bg-gray-100 px-2 py-1 rounded">Escala: 1 (Deficiente) al 5 (Excelente)</span>
            </div>
            
            <div class="space-y-4">
                @php
                    $q5 = [
                        'q5_1' => '¿Existe participación de los estudiantes?',
                        'q5_2' => '¿El docente responde preguntas y dudas?',
                        'q5_3' => '¿Las clases ayudan al aprendizaje?',
                        'q5_4' => '¿La metodología utilizada es adecuada?',
                        'q5_5' => '¿Existe interacción durante las clases?'
                    ];
                @endphp
                
                @foreach($q5 as $key => $question)
                <div class="flex flex-col md:flex-row md:items-center justify-between p-3 rounded-lg transition @error('respuestas.'.$key) bg-red-50 border border-red-300 shadow-sm @else hover:bg-gray-50 @enderror">
                    <label class="text-sm font-medium mb-2 md:mb-0 md:w-2/3 @error('respuestas.'.$key) text-red-700 font-bold @else text-gray-700 @enderror">{{ $question }}</label>
                    <div class="flex items-center gap-3">
                        @for($i = 1; $i <= 5; $i++)
                            <label class="flex flex-col items-center cursor-pointer">
                                <input type="radio" wire:model="respuestas.{{ $key }}" value="{{ $i }}" class="w-4 h-4 text-indigo-600">
                                <span class="text-xs text-gray-500 mt-1">{{ $i }}</span>
                            </label>
                        @endfor
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- 6. EVIDENCIAS DE AVANCE -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
            <h3 class="text-lg font-bold text-gray-800 border-b pb-2 mb-4 flex items-center">
                <span class="bg-indigo-100 text-indigo-700 w-8 h-8 rounded-full flex items-center justify-center mr-3 font-bold">6</span>
                Evidencias de Avance
            </h3>
            
            <label class="block text-sm font-semibold mb-3 @error('respuestas.q6_evidencias') text-red-700 @else text-gray-700 @enderror">¿Qué actividades realizó el docente? (Selecciona todas las que apliquen)</label>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 @error('respuestas.q6_evidencias') bg-red-50 p-3 rounded-lg border border-red-300 shadow-sm @enderror">
                @php
                    $evidencias = ['Exposiciones', 'Prácticas', 'Evaluaciones', 'Trabajos grupales', 'Laboratorios', 'Debates', 'Foros', 'Investigaciones', 'Ninguna'];
                @endphp
                @foreach($evidencias as $evidencia)
                    <label class="inline-flex items-center p-2 border rounded-lg hover:bg-gray-50 cursor-pointer transition @error('respuestas.q6_evidencias') border-red-300 @enderror">
                        <input type="checkbox" wire:model="respuestas.q6_evidencias" value="{{ $evidencia }}" class="text-indigo-600 rounded">
                        <span class="ml-2 text-sm text-gray-700">{{ $evidencia }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- 7. OBSERVACIONES DEL ESTUDIANTE -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
            <h3 class="text-lg font-bold text-gray-800 border-b pb-2 mb-4 flex items-center">
                <span class="bg-indigo-100 text-indigo-700 w-8 h-8 rounded-full flex items-center justify-center mr-3 font-bold">7</span>
                Observaciones del Estudiante
            </h3>
            
            <div class="space-y-4">
                <div class="@error('respuestas.q7_1') bg-red-50 p-2 rounded-lg border border-red-300 shadow-sm @enderror">
                    <label class="block text-sm font-semibold mb-1 @error('respuestas.q7_1') text-red-700 @else text-gray-700 @enderror">¿Qué temas considera que faltan desarrollar?</label>
                    <textarea wire:model="respuestas.q7_1" rows="2" class="w-full rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('respuestas.q7_1') border-red-500 @else border-gray-300 @enderror"></textarea>
                </div>
                <div class="@error('respuestas.q7_2') bg-red-50 p-2 rounded-lg border border-red-300 shadow-sm @enderror">
                    <label class="block text-sm font-semibold mb-1 @error('respuestas.q7_2') text-red-700 @else text-gray-700 @enderror">¿Qué problemas identifica en el avance de la materia?</label>
                    <textarea wire:model="respuestas.q7_2" rows="2" class="w-full rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('respuestas.q7_2') border-red-500 @else border-gray-300 @enderror"></textarea>
                </div>
                <div class="@error('respuestas.q7_3') bg-red-50 p-2 rounded-lg border border-red-300 shadow-sm @enderror">
                    <label class="block text-sm font-semibold mb-1 @error('respuestas.q7_3') text-red-700 @else text-gray-700 @enderror">¿Qué sugerencias propone?</label>
                    <textarea wire:model="respuestas.q7_3" rows="2" class="w-full rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('respuestas.q7_3') border-red-500 @else border-gray-300 @enderror"></textarea>
                </div>
                <div class="@error('respuestas.q7_4') bg-red-50 p-2 rounded-lg border border-red-300 shadow-sm @enderror">
                    <label class="block text-sm font-semibold mb-1 @error('respuestas.q7_4') text-red-700 @else text-gray-700 @enderror">Comentarios adicionales</label>
                    <textarea wire:model="respuestas.q7_4" rows="2" class="w-full rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('respuestas.q7_4') border-red-500 @else border-gray-300 @enderror"></textarea>
                </div>
            </div>
        </div>

        <!-- 8. ALERTA ACADÉMICA -->
        <div class="bg-red-50 p-6 rounded-xl shadow-sm border border-red-200">
            <h3 class="text-lg font-bold text-red-800 border-b border-red-200 pb-2 mb-4 flex items-center">
                <span class="bg-red-600 text-white w-8 h-8 rounded-full flex items-center justify-center mr-3 font-bold">8</span>
                <i class="fa-solid fa-triangle-exclamation mr-2"></i> Alerta Académica (Muy Importante)
            </h3>
            
            <div class="space-y-4">
                <div class="flex justify-between items-center p-3 bg-white rounded-lg border @error('respuestas.q8_1') border-red-500 bg-red-50 shadow-sm @else border-red-100 @enderror">
                    <label class="text-sm font-medium @error('respuestas.q8_1') text-red-700 font-bold @else text-gray-800 @enderror">¿Considera que existe retraso significativo en la materia?</label>
                    <div class="flex gap-4">
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="radio" wire:model.live="respuestas.q8_1" value="si" class="text-red-600 focus:ring-red-500">
                            <span class="ml-2 font-medium">Sí</span>
                        </label>
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="radio" wire:model.live="respuestas.q8_1" value="no" class="text-gray-500">
                            <span class="ml-2">No</span>
                        </label>
                    </div>
                </div>
                
                <div class="flex justify-between items-center p-3 bg-white rounded-lg border @error('respuestas.q8_2') border-red-500 bg-red-50 shadow-sm @else border-red-100 @enderror">
                    <label class="text-sm font-medium @error('respuestas.q8_2') text-red-700 font-bold @else text-gray-800 @enderror">¿Considera que el programa no se está cumpliendo?</label>
                    <div class="flex gap-4">
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="radio" wire:model.live="respuestas.q8_2" value="si" class="text-red-600 focus:ring-red-500">
                            <span class="ml-2 font-medium">Sí</span>
                        </label>
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="radio" wire:model.live="respuestas.q8_2" value="no" class="text-gray-500">
                            <span class="ml-2">No</span>
                        </label>
                    </div>
                </div>

                <div class="flex justify-between items-center p-3 bg-white rounded-lg border @error('respuestas.q8_3') border-red-500 bg-red-50 shadow-sm @else border-red-100 @enderror">
                    <label class="text-sm font-medium @error('respuestas.q8_3') text-red-700 font-bold @else text-gray-800 @enderror">¿Existen dificultades frecuentes en las clases?</label>
                    <div class="flex gap-4">
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="radio" wire:model.live="respuestas.q8_3" value="si" class="text-red-600 focus:ring-red-500">
                            <span class="ml-2 font-medium">Sí</span>
                        </label>
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="radio" wire:model.live="respuestas.q8_3" value="no" class="text-gray-500">
                            <span class="ml-2">No</span>
                        </label>
                    </div>
                </div>

                <!-- CAMPO CONDICIONAL -->
                @if(isset($respuestas['q8_1']) && $respuestas['q8_1'] == 'si' || isset($respuestas['q8_2']) && $respuestas['q8_2'] == 'si' || isset($respuestas['q8_3']) && $respuestas['q8_3'] == 'si')
                <div class="mt-4 p-4 bg-white border @error('respuestas.q8_motivo') border-red-500 shadow-md @else border-red-300 shadow-inner @enderror rounded-lg animate-fade-in-up">
                    <label class="block text-sm font-bold @error('respuestas.q8_motivo') text-red-800 @else text-red-700 @enderror mb-2">
                        Has marcado una Alerta Académica. Explique el motivo (Obligatorio):
                    </label>
                    <textarea wire:model="respuestas.q8_motivo" rows="3" class="w-full rounded-lg shadow-sm focus:ring-red-500 focus:border-red-500 placeholder-red-200 @error('respuestas.q8_motivo') border-red-600 bg-red-50 @else border-red-300 @enderror" placeholder="Detalle aquí las razones de la alerta..."></textarea>
                    @error('respuestas.q8_motivo') <span class="text-red-600 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
                </div>
                @endif
            </div>
        </div>

        </fieldset>
        
        <div class="flex justify-end gap-4 pt-4">
            @if($yaRealizado)
                <a href="{{ route('estudiante.programa') }}" class="px-6 py-3 bg-indigo-600 text-white rounded-lg font-bold hover:bg-indigo-700 shadow-md transition flex items-center gap-2">
                    <i class="fa-solid fa-arrow-left"></i> Volver a Programas
                </a>
            @else
                <a href="{{ route('estudiante.programa') }}" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 font-semibold hover:bg-gray-50 transition">
                    Cancelar
                </a>
                <button type="submit" class="px-8 py-3 bg-indigo-600 text-white rounded-lg font-bold hover:bg-indigo-700 shadow-md transition flex items-center gap-2">
                    <i class="fa-solid fa-paper-plane"></i> Enviar Seguimiento
                </button>
            @endif
        </div>

    </form>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('mostrar-alerta-errores', () => {
                Swal.fire({
                    icon: 'warning',
                    title: '¡Campos Incompletos!',
                    text: 'Faltan preguntas por responder. Por favor, asegúrate de llenar todos los campos obligatorios que están marcados en rojo.',
                    confirmButtonColor: '#4f46e5',
                    confirmButtonText: 'Entendido'
                }).then(() => {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
            });
        });
    </script>
</div>
