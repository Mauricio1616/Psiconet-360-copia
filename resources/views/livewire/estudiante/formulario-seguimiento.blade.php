<div>
    <style>
        .eval-root {
            --primary-blue: #0b3168;
            --primary-blue-hover: #08244f;
            --secondary-red: #c1121f;
            --secondary-red-hover: #a00f19;
            --bg-body: #f4f7fb;
            --bg-card: #ffffff;
            --text-dark: #2d3748;
            --text-muted: #718096;
            --border-color: #e2e8f0;
            --error-color: #e53e3e;
            --error-bg: #fff5f5;
            --success-color: #38a169;
        }

        .eval-root .app-container {
            width: 100%;
            max-width: 850px;
            margin: 0 auto;
            background-color: var(--bg-card);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            min-height: 80vh;
        }

        /* --- Header y Progreso --- */
        .eval-root .header {
            padding: 25px 30px 20px;
            text-align: center;
            border-bottom: 1px solid var(--border-color);
            position: relative;
        }

        .eval-root .logo {
            max-width: 140px;
            margin-bottom: 10px;
            transition: transform 0.3s ease;
            margin-left: auto;
            margin-right: auto;
        }

        .eval-root .logo:hover {
            transform: scale(1.05);
        }

        .eval-root .system-title {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 1px;
        }
        .eval-root .system-title .blue { color: var(--primary-blue); }
        .eval-root .system-title .red { color: var(--secondary-red); }

        .eval-root .progress-container {
            width: 100%;
            height: 6px;
            background-color: #edf2f7;
            border-radius: 10px;
            margin-top: 20px;
            overflow: hidden;
        }

        .eval-root .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, var(--primary-blue), var(--secondary-red));
            transition: width 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .eval-root .step-indicator {
            font-size: 13px;
            color: var(--text-muted);
            margin-top: 8px;
            font-weight: 600;
        }

        /* --- Cuerpo del Formulario --- */
        .eval-root .form-body {
            flex-grow: 1;
            padding: 30px;
            position: relative;
            overflow: hidden;
        }

        .eval-root .step-section {
            animation: fadeInRight 0.4s ease forwards;
        }

        @keyframes fadeInRight {
            from { opacity: 0; transform: translateX(30px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .eval-root .section-title {
            color: var(--primary-blue);
            font-size: 18px;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .eval-root .section-title::before {
            content: '';
            display: inline-block;
            width: 6px;
            height: 20px;
            background-color: var(--secondary-red);
            border-radius: 4px;
        }

        /* --- Estilo de Preguntas y Tarjetas Interactivas --- */
        .eval-root .question-block {
            margin-bottom: 30px;
            padding: 20px;
            background-color: #f8fafc;
            border-radius: 12px;
            border: 1px solid transparent;
            transition: all 0.3s;
        }

        .eval-root .question-block.error {
            border-color: var(--error-color);
            background-color: var(--error-bg);
            animation: shake 0.4s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        .eval-root .question-text {
            font-weight: 600;
            font-size: 16px;
            color: var(--text-dark);
            margin-bottom: 15px;
        }

        .eval-root .options-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .eval-root .option-card {
            flex: 1 1 calc(33.333% - 12px);
            min-width: 140px;
            position: relative;
        }

        .eval-root .option-card input[type="radio"] {
            position: absolute;
            opacity: 0;
            cursor: pointer;
            height: 0;
            width: 0;
        }

        .eval-root .card-content {
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 12px 15px;
            height: 100%;
            background-color: var(--bg-card);
            border: 2px solid var(--border-color);
            border-radius: 8px;
            color: var(--text-muted);
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            user-select: none;
        }

        .eval-root .option-card:not(.disabled) .card-content:hover {
            border-color: var(--primary-blue);
            color: var(--primary-blue);
            background-color: #f0f4f8;
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }

        .eval-root .option-card input[type="radio"]:checked + .card-content {
            background-color: var(--primary-blue);
            border-color: var(--primary-blue);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(11, 49, 104, 0.25);
        }

        .eval-root .option-card.disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }
        .eval-root .option-card.disabled .card-content {
            cursor: not-allowed;
        }

        /* --- Pantalla de Instrucciones --- */
        .eval-root .intro-container {
            text-align: center;
            padding: 20px 10px;
        }
        .eval-root .intro-icon {
            font-size: 50px;
            margin-bottom: 15px;
        }
        .eval-root .intro-text {
            color: var(--text-muted);
            font-size: 16px;
            margin-bottom: 25px;
        }
        .eval-root .instructions-list {
            text-align: left;
            background: #f8fafc;
            padding: 20px 30px;
            border-radius: 12px;
            border-left: 4px solid var(--primary-blue);
            margin-bottom: 30px;
            list-style: disc;
            padding-left: 50px;
        }
        .eval-root .instructions-list li {
            margin-bottom: 10px;
            font-size: 15px;
        }

        /* --- Footer y Botones --- */
        .eval-root .footer {
            padding: 20px 30px;
            background-color: #f8fafc;
            border-top: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .eval-root .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .eval-root .btn-prev {
            background-color: var(--bg-card);
            color: var(--text-muted);
            border: 2px solid var(--border-color);
        }

        .eval-root .btn-prev:hover {
            background-color: var(--border-color);
            color: var(--text-dark);
        }

        .eval-root .btn-next {
            background-color: var(--primary-blue);
            color: white;
            margin-left: auto;
            box-shadow: 0 4px 10px rgba(11, 49, 104, 0.2);
        }

        .eval-root .btn-next:hover {
            background-color: var(--primary-blue-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(11, 49, 104, 0.3);
        }

        .eval-root .btn-submit {
            background-color: var(--secondary-red);
            color: white;
            margin-left: auto;
            box-shadow: 0 4px 10px rgba(193, 18, 31, 0.2);
        }

        .eval-root .btn-submit:hover {
            background-color: var(--secondary-red-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(193, 18, 31, 0.3);
        }

        @media (max-width: 600px) {
            .eval-root .option-card {
                flex: 1 1 100%;
            }
            .eval-root .form-body {
                padding: 20px 15px;
            }
            .eval-root .header {
                padding: 20px 15px 15px;
            }
            .eval-root .btn {
                padding: 10px 15px;
                font-size: 14px;
            }
        }
    </style>

    <div class="py-10 sm:px-6 lg:px-8 bg-gray-50 eval-root" x-data="{ 
        step: 0, 
        totalSteps: 8,
        init() {
            document.addEventListener('change', (e) => {
                if (e.target.matches('input[type=\'radio\']')) {
                    let block = e.target.closest('.question-block');
                    if (block) block.classList.remove('error');
                }
            });
        },
        validateStep() {
            if (this.step === 0 || {{ $yaRealizado ? 'true' : 'false' }}) return true;
            let currentSection = document.querySelector(`.step-section[x-show*='step === ${this.step}']`);
            if (!currentSection) return true;
            let questionBlocks = currentSection.querySelectorAll('.question-block');
            let isValid = true;
            let firstErrorBlock = null;
            questionBlocks.forEach(block => {
                let isAnswered = block.querySelector('input[type=\'radio\']:checked');
                if (!isAnswered) {
                    block.classList.add('error');
                    isValid = false;
                    if (!firstErrorBlock) firstErrorBlock = block;
                } else {
                    block.classList.remove('error');
                }
            });
            if (!isValid) {
                firstErrorBlock.scrollIntoView({ behavior: 'smooth', block: 'center' });
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Respuestas Faltantes',
                        text: 'Por favor, responde todas las preguntas de esta sección para continuar.',
                        confirmButtonColor: '#4f46e5'
                    });
                } else {
                    alert('Por favor, responde todas las preguntas de esta sección para continuar.');
                }
            }
            return isValid;
        }
    }">
        
        <div class="max-w-4xl mx-auto mb-6 flex justify-between items-center">
            <a href="{{ route('estudiante.programa') }}" class="px-4 py-2 bg-white text-gray-700 rounded-lg shadow-sm hover:bg-gray-50 transition font-medium border border-gray-200">
                <i class="fa-solid fa-arrow-left mr-1"></i> Volver a Programas
            </a>
        </div>

        @if($yaRealizado)
        <div class="max-w-4xl mx-auto mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg shadow-sm">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fa-solid fa-circle-check text-green-500 text-2xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-bold text-green-800">Seguimiento Realizado</h3>
                    <p class="mt-1 text-sm text-green-700">
                        Ya completaste esta evaluación. A continuación puedes ver tus respuestas en modo Solo Lectura.
                    </p>
                </div>
            </div>
        </div>
        @endif

        @if ($errors->any())
        <div class="max-w-4xl mx-auto mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg shadow-sm animate-pulse">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fa-solid fa-triangle-exclamation text-red-500 text-2xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-bold text-red-800">Campos Incompletos</h3>
                    <p class="mt-1 text-sm text-red-700">
                        Por favor, asegúrate de responder todas las preguntas obligatorias antes de enviar la evaluación.
                    </p>
                </div>
            </div>
        </div>
        @endif

        <div class="app-container">
            <div class="header">
                <!-- <img src="logo.jpeg" alt="Logo PSICONET" class="logo" onerror="this.style.display='none'"> -->
                <div class="system-title"><span class="blue">EVALUACIÓN</span> <span class="red">DOCENTE</span></div>
                
                <div class="mt-4 text-sm font-semibold text-gray-600">
                    Materia: {{ $materia->nombre }} | Docente: {{ $docenteAsignado }}
                </div>

                <div class="step-indicator" id="stepText" x-text="step === 0 ? 'Instrucciones de Evaluación' : `Sección ${step} de ${totalSteps - 1}`">Instrucciones</div>
                <div class="progress-container">
                    <div class="progress-bar" id="progressBar" :style="`width: ${(step / (totalSteps - 1)) * 100}%`"></div>
                </div>
            </div>

            <div class="form-body">
                <form wire:submit.prevent="submit" id="evaluationForm">
                    <fieldset @disabled($yaRealizado)>
                    
                    <!-- PASO 0: INSTRUCCIONES -->
                    <div class="step-section" x-show="step === 0" x-transition>
                        <div class="intro-container">
                            <div class="intro-icon">📋</div>
                            <h2 class="section-title" style="justify-content: center; margin-bottom: 10px;">Evaluación del Desempeño Docente</h2>
                            <p class="intro-text">Bienvenido. Tu opinión es fundamental para mejorar nuestro proceso académico.</p>
                            
                            <ul class="instructions-list">
                                <li>Lea cuidadosamente cada una de las preguntas antes de responder.</li>
                                <li>Debe completar todas las preguntas de cada sección para poder avanzar.</li>
                                <li>Al finalizar, presione <strong>GRABAR EVALUACIÓN</strong>.</li>
                                <li>Una vez guardada, no podrá ser modificada.</li>
                                <li>Garantizamos total confidencialidad. De su sinceridad depende la confiabilidad de los resultados.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- PASO 1: SECCIÓN I -->
                    <div class="step-section" x-cloak x-show="step === 1" x-transition>
                        <h2 class="section-title">I. Asistencia y Puntualidad</h2>
                        
                        <div class="question-block @error('respuestas.q1') error @enderror">
                            <div class="question-text">1. La asistencia del docente a clases presenciales o en plataforma virtual a la fecha es:</div>
                            <div class="options-grid">
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q1" value="Buena"><span class="card-content">Buena (80% a 100%)</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q1" value="Regular"><span class="card-content">Regular (60% al 79%)</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q1" value="Mala"><span class="card-content">Mala (menos de 60%)</span></label>
                            </div>
                        </div>

                        <div class="question-block @error('respuestas.q2') error @enderror">
                            <div class="question-text">2. El cumplimiento del docente en el horario de entrada y salida a clases presenciales o en plataforma virtual es:</div>
                            <div class="options-grid">
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q2" value="Excelente"><span class="card-content">Excelente</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q2" value="Muy bueno"><span class="card-content">Muy bueno</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q2" value="Bueno"><span class="card-content">Bueno</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q2" value="Regular"><span class="card-content">Regular</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q2" value="Malo"><span class="card-content">Malo</span></label>
                            </div>
                        </div>
                    </div>

                    <!-- PASO 2: SECCIÓN II -->
                    <div class="step-section" x-cloak x-show="step === 2" x-transition>
                        <h2 class="section-title">II. Formación y Planificación</h2>
                        
                        <div class="question-block @error('respuestas.q3') error @enderror">
                            <div class="question-text">3. El conocimiento y dominio de la asignatura que muestra el docente:</div>
                            <div class="options-grid">
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q3" value="Excelente"><span class="card-content">Excelente</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q3" value="Muy bueno"><span class="card-content">Muy bueno</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q3" value="Bueno"><span class="card-content">Bueno</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q3" value="Regular"><span class="card-content">Regular</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q3" value="Malo"><span class="card-content">Malo</span></label>
                            </div>
                        </div>

                        <div class="question-block @error('respuestas.q4') error @enderror">
                            <div class="question-text">4. ¿El docente aplicó la metodología adecuada a la modalidad (presencial, virtual, etc.)?</div>
                            <div class="options-grid">
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q4" value="Si aplicó"><span class="card-content">Si aplicó</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q4" value="Muchas veces"><span class="card-content">Muchas veces</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q4" value="Pocas veces"><span class="card-content">Pocas veces</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q4" value="Casi nunca"><span class="card-content">Casi nunca</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q4" value="No aplicó"><span class="card-content">No aplicó</span></label>
                            </div>
                        </div>

                        <div class="question-block @error('respuestas.q5') error @enderror">
                            <div class="question-text">5. El docente presentó los objetivos/competencias de la asignatura en sus primeras clases de manera:</div>
                            <div class="options-grid">
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q5" value="Muy clara"><span class="card-content">Muy clara</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q5" value="Poco clara"><span class="card-content">Poco clara</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q5" value="No lo hizo"><span class="card-content">No lo hizo</span></label>
                            </div>
                        </div>

                        <div class="question-block @error('respuestas.q6') error @enderror">
                            <div class="question-text">6. ¿Presentó su sistema de evaluación en sus primeras clases?</div>
                            <div class="options-grid">
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q6" value="Sí"><span class="card-content">Sí</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q6" value="No"><span class="card-content">No</span></label>
                            </div>
                        </div>

                        <div class="question-block @error('respuestas.q7') error @enderror">
                            <div class="question-text">7. ¿Hace conocer las fechas de evaluaciones y actividades académicas?</div>
                            <div class="options-grid">
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q7" value="Siempre"><span class="card-content">Siempre</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q7" value="Con frecuencia"><span class="card-content">Con frecuencia</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q7" value="A veces"><span class="card-content">A veces</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q7" value="Casi nunca"><span class="card-content">Casi nunca</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q7" value="Nunca"><span class="card-content">Nunca</span></label>
                            </div>
                        </div>

                        <div class="question-block @error('respuestas.q8') error @enderror">
                            <div class="question-text">8. ¿Presentó su programa de asignatura y cronograma en sus primeras clases?</div>
                            <div class="options-grid">
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q8" value="Sí"><span class="card-content">Sí</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q8" value="No"><span class="card-content">No</span></label>
                            </div>
                        </div>
                    </div>

                    <!-- PASO 3: SECCIÓN III -->
                    <div class="step-section" x-cloak x-show="step === 3" x-transition>
                        <h2 class="section-title">III. Comunicación</h2>
                        
                        <div class="question-block @error('respuestas.q9') error @enderror">
                            <div class="question-text">9. La comunicación oral del docente con los estudiantes es:</div>
                            <div class="options-grid">
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q9" value="Excelente"><span class="card-content">Excelente</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q9" value="Muy buena"><span class="card-content">Muy buena</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q9" value="Buena"><span class="card-content">Buena</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q9" value="Regular"><span class="card-content">Regular</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q9" value="Mala"><span class="card-content">Mala</span></label>
                            </div>
                        </div>

                        <div class="question-block @error('respuestas.q10') error @enderror">
                            <div class="question-text">10. ¿Los medios de enseñanza (herramientas digitales, plataformas, etc.) han sido utilizados adecuadamente?</div>
                            <div class="options-grid">
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q10" value="Siempre"><span class="card-content">Siempre</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q10" value="Con frecuencia"><span class="card-content">Con frecuencia</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q10" value="A veces"><span class="card-content">A veces</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q10" value="Casi nunca"><span class="card-content">Casi nunca</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q10" value="Nunca"><span class="card-content">Nunca</span></label>
                            </div>
                        </div>

                        <div class="question-block @error('respuestas.q11') error @enderror">
                            <div class="question-text">11. ¿El docente desarrolla con claridad los contenidos de la materia?</div>
                            <div class="options-grid">
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q11" value="Muy claro"><span class="card-content">Muy claro</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q11" value="Bastante claro"><span class="card-content">Bastante claro</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q11" value="Claro"><span class="card-content">Claro</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q11" value="Poco claro"><span class="card-content">Poco claro</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q11" value="No explica"><span class="card-content">No explica</span></label>
                            </div>
                        </div>

                        <div class="question-block @error('respuestas.q12') error @enderror">
                            <div class="question-text">12. ¿El docente motiva e inspira confianza para plantear dudas o expresar opiniones?</div>
                            <div class="options-grid">
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q12" value="Siempre"><span class="card-content">Siempre</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q12" value="Con frecuencia"><span class="card-content">Con frecuencia</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q12" value="A veces"><span class="card-content">A veces</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q12" value="Casi nunca"><span class="card-content">Casi nunca</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q12" value="Nunca"><span class="card-content">Nunca</span></label>
                            </div>
                        </div>

                        <div class="question-block @error('respuestas.q13') error @enderror">
                            <div class="question-text">13. ¿Crea un clima de cordialidad y respeto en el aula?</div>
                            <div class="options-grid">
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q13" value="Siempre"><span class="card-content">Siempre</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q13" value="Con frecuencia"><span class="card-content">Con frecuencia</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q13" value="A veces"><span class="card-content">A veces</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q13" value="Casi nunca"><span class="card-content">Casi nunca</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q13" value="Nunca"><span class="card-content">Nunca</span></label>
                            </div>
                        </div>
                    </div>

                    <!-- PASO 4: SECCIÓN IV -->
                    <div class="step-section" x-cloak x-show="step === 4" x-transition>
                        <h2 class="section-title">IV. Desarrollo del Programa</h2>
                        
                        <div class="question-block @error('respuestas.q14') error @enderror">
                            <div class="question-text">14. Desarrolla la asignatura con una secuencia lógica en temas y contenidos:</div>
                            <div class="options-grid">
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q14" value="Siempre"><span class="card-content">Siempre</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q14" value="Con frecuencia"><span class="card-content">Con frecuencia</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q14" value="A veces"><span class="card-content">A veces</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q14" value="Casi nunca"><span class="card-content">Casi nunca</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q14" value="Nunca"><span class="card-content">Nunca</span></label>
                            </div>
                        </div>

                        <div class="question-block @error('respuestas.q15') error @enderror">
                            <div class="question-text">15. ¿Parte de la bibliografía sugerida es actualizada (últimos 10 años)?</div>
                            <div class="options-grid">
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q15" value="Si"><span class="card-content">Sí</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q15" value="No"><span class="card-content">No</span></label>
                            </div>
                        </div>

                        <div class="question-block @error('respuestas.q16') error @enderror">
                            <div class="question-text">16. ¿Los trabajos prácticos han sido coherentes con el contenido?</div>
                            <div class="options-grid">
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q16" value="Siempre"><span class="card-content">Siempre</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q16" value="Con frecuencia"><span class="card-content">Con frecuencia</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q16" value="A veces"><span class="card-content">A veces</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q16" value="Casi nunca"><span class="card-content">Casi nunca</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q16" value="Nunca"><span class="card-content">Nunca</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif" style="flex: 1 1 100%;"><input type="radio" wire:model="respuestas.q16" value="No programaron"><span class="card-content">No se programaron trabajos</span></label>
                            </div>
                        </div>

                        <div class="question-block @error('respuestas.q17') error @enderror">
                            <div class="question-text">17. ¿Cumple el cronograma de avance a la fecha de llenado de este formulario?</div>
                            <div class="options-grid">
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q17" value="Si"><span class="card-content">Sí</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q17" value="No"><span class="card-content">No</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif" style="flex: 1 1 100%;"><input type="radio" wire:model="respuestas.q17" value="Causa ajena"><span class="card-content">No se cumplió por situaciones ajenas al docente</span></label>
                            </div>
                        </div>
                    </div>

                    <!-- PASO 5: SECCIÓN V -->
                    <div class="step-section" x-cloak x-show="step === 5" x-transition>
                        <h2 class="section-title">V. Prácticas de Campo, Laboratorio y Talleres</h2>
                        
                        <div class="question-block @error('respuestas.q18') error @enderror">
                            <div class="question-text">18. ¿Explica el proceso de desarrollo de las prácticas a realizar?:</div>
                            <div class="options-grid">
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q18" value="Siempre"><span class="card-content">Siempre</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q18" value="Con frecuencia"><span class="card-content">Con frecuencia</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q18" value="A veces"><span class="card-content">A veces</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q18" value="Casi nunca"><span class="card-content">Casi nunca</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q18" value="Nunca"><span class="card-content">Nunca</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif" style="flex: 1 1 100%;"><input type="radio" wire:model="respuestas.q18" value="Sin practicas"><span class="card-content">Asignatura sin prácticas / No se realizaron (Ajenas al docente)</span></label>
                            </div>
                        </div>

                        <div class="question-block @error('respuestas.q19') error @enderror">
                            <div class="question-text">19. ¿Utiliza guías de prácticas elaboradas con anticipación?</div>
                            <div class="options-grid">
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q19" value="Siempre"><span class="card-content">Siempre</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q19" value="Con frecuencia"><span class="card-content">Con frecuencia</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q19" value="A veces"><span class="card-content">A veces</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q19" value="Casi nunca"><span class="card-content">Casi nunca</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q19" value="Nunca"><span class="card-content">Nunca</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif" style="flex: 1 1 100%;"><input type="radio" wire:model="respuestas.q19" value="Sin practicas"><span class="card-content">Asignatura sin prácticas / No se realizaron (Ajenas al docente)</span></label>
                            </div>
                        </div>

                        <div class="question-block @error('respuestas.q20') error @enderror">
                            <div class="question-text">20. ¿Imparte personalmente el laboratorio, taller y/o prácticas?</div>
                            <div class="options-grid">
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q20" value="Siempre"><span class="card-content">Siempre</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q20" value="Con frecuencia"><span class="card-content">Con frecuencia</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q20" value="A veces"><span class="card-content">A veces</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q20" value="Casi nunca"><span class="card-content">Casi nunca</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q20" value="Solo auxiliar"><span class="card-content">Nunca asiste / Solo Auxiliar</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif" style="flex: 1 1 100%;"><input type="radio" wire:model="respuestas.q20" value="Sin practicas"><span class="card-content">Asignatura sin prácticas / No se realizaron (Ajenas al docente)</span></label>
                            </div>
                        </div>

                        <div class="question-block @error('respuestas.q21') error @enderror">
                            <div class="question-text">21. ¿Orienta en la interpretación de los resultados de laboratorio o prácticas?</div>
                            <div class="options-grid">
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q21" value="Siempre"><span class="card-content">Siempre</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q21" value="Con frecuencia"><span class="card-content">Con frecuencia</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q21" value="A veces"><span class="card-content">A veces</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q21" value="Casi nunca"><span class="card-content">Casi nunca</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q21" value="Solo auxiliar"><span class="card-content">Nunca / Solo Auxiliar</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif" style="flex: 1 1 100%;"><input type="radio" wire:model="respuestas.q21" value="Sin practicas"><span class="card-content">Asignatura sin prácticas / No se realizaron (Ajenas al docente)</span></label>
                            </div>
                        </div>
                    </div>

                    <!-- PASO 6: SECCIÓN VI -->
                    <div class="step-section" x-cloak x-show="step === 6" x-transition>
                        <h2 class="section-title">VI. Evaluación</h2>
                        
                        <div class="question-block @error('respuestas.q22') error @enderror">
                            <div class="question-text">22. ¿Las evaluaciones fueron estructuradas de acuerdo con los contenidos desarrollados?</div>
                            <div class="options-grid">
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q22" value="Siempre"><span class="card-content">Siempre</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q22" value="Con frecuencia"><span class="card-content">Con frecuencia</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q22" value="A veces"><span class="card-content">A veces</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q22" value="Casi nunca"><span class="card-content">Casi nunca</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q22" value="Nunca"><span class="card-content">Nunca</span></label>
                            </div>
                        </div>

                        <div class="question-block @error('respuestas.q23') error @enderror">
                            <div class="question-text">23. ¿Las evaluaciones son claras y de acuerdo al contenido?</div>
                            <div class="options-grid">
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q23" value="Siempre"><span class="card-content">Siempre</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q23" value="A veces"><span class="card-content">A veces</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q23" value="Nunca"><span class="card-content">Nunca</span></label>
                            </div>
                        </div>

                        <div class="question-block @error('respuestas.q24') error @enderror">
                            <div class="question-text">24. ¿El tiempo asignado a las evaluaciones es suficiente?</div>
                            <div class="options-grid">
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q24" value="Siempre"><span class="card-content">Siempre</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q24" value="A veces"><span class="card-content">A veces</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q24" value="Nunca"><span class="card-content">Nunca</span></label>
                            </div>
                        </div>

                        <div class="question-block @error('respuestas.q25') error @enderror">
                            <div class="question-text">25. ¿Entrega los resultados de las evaluaciones en la siguiente semana de haberla realizado?</div>
                            <div class="options-grid">
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q25" value="Siempre"><span class="card-content">Siempre</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q25" value="Con frecuencia"><span class="card-content">Con frecuencia</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q25" value="A veces"><span class="card-content">A veces</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q25" value="Casi nunca"><span class="card-content">Casi nunca</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q25" value="Nunca"><span class="card-content">Nunca</span></label>
                            </div>
                        </div>

                        <div class="question-block @error('respuestas.q26') error @enderror">
                            <div class="question-text">26. ¿Analiza y resuelve en clases los resultados en la siguiente semana?</div>
                            <div class="options-grid">
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q26" value="Siempre"><span class="card-content">Siempre</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q26" value="Con frecuencia"><span class="card-content">Con frecuencia</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q26" value="A veces"><span class="card-content">A veces</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q26" value="Casi nunca"><span class="card-content">Casi nunca</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q26" value="Nunca"><span class="card-content">Nunca</span></label>
                            </div>
                        </div>
                    </div>

                    <!-- PASO 7: SECCIÓN VII -->
                    <div class="step-section" x-cloak x-show="step === 7" x-transition>
                        <h2 class="section-title">VII. Apreciación Global</h2>
                        
                        <div class="question-block @error('respuestas.q27') error @enderror">
                            <div class="question-text">27. Califique en forma global el desempeño del (la) docente hasta la fecha:</div>
                            <div class="options-grid">
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q27" value="Excelente"><span class="card-content">Excelente 🌟</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q27" value="Muy bueno"><span class="card-content">Muy bueno 👍</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q27" value="Bueno"><span class="card-content">Bueno 🙂</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q27" value="Regular"><span class="card-content">Regular 😐</span></label>
                                <label class="option-card @if($yaRealizado) disabled @endif"><input type="radio" wire:model="respuestas.q27" value="Deficiente"><span class="card-content">Deficiente 👎</span></label>
                            </div>
                        </div>
                    </div>

                    </fieldset>
                </form>
            </div>

            <!-- Controles del Wizard -->
            <div class="footer">
                <button type="button" class="btn btn-prev" x-show="step > 0" @click="step--; window.scrollTo({ top: 0, behavior: 'smooth' })">
                    ◀ Anterior
                </button>
                <button type="button" class="btn btn-next" x-show="step < (totalSteps - 1)" @click="if(validateStep()) { step++; window.scrollTo({ top: 0, behavior: 'smooth' }) }">
                    <span x-text="step === 0 ? 'Comenzar ▶' : 'Siguiente ▶'"></span>
                </button>
                
                @if(!$yaRealizado)
                    <button type="submit" form="evaluationForm" class="btn btn-submit" x-show="step === (totalSteps - 1)" @click.prevent="if(validateStep()) { $dispatch('submit') }">
                        Grabar Evaluación ✅
                    </button>
                @endif
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('mostrar-alerta-errores', () => {
                Swal.fire({
                    icon: 'warning',
                    title: '¡Campos Incompletos!',
                    text: 'Faltan preguntas por responder. Por favor, asegúrate de llenar todos los campos de todas las secciones.',
                    confirmButtonColor: '#4f46e5',
                    confirmButtonText: 'Entendido'
                }).then(() => {
                    // La validación en el servidor pudo haber fallado en secciones previas.
                    // Alpine.js no puede "saber" cuál falló si no parseamos los errores.
                    // Pero al menos mostramos el error general.
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
            });
        });
    </script>
</div>
