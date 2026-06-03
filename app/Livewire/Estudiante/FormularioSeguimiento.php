<?php

namespace App\Livewire\Estudiante;

use Livewire\Component;
use App\Models\Materia;
use App\Models\SeguimientoAcademico;
use App\Models\Gestion;

class FormularioSeguimiento extends Component
{
    public $materia;
    public $gestionActiva;
    public $docenteAsignado;
    public $archivoPdf = null;
    public $yaRealizado = false;

    public $respuestas = [
        'q1' => null, 'q2' => null, 'q3' => null, 'q4' => null, 'q5' => null, 'q6' => null, 'q7' => null, 'q8' => null, 'q9' => null, 'q10' => null,
        'q11' => null, 'q12' => null, 'q13' => null, 'q14' => null, 'q15' => null, 'q16' => null, 'q17' => null, 'q18' => null, 'q19' => null, 'q20' => null,
        'q21' => null, 'q22' => null, 'q23' => null, 'q24' => null, 'q25' => null, 'q26' => null, 'q27' => null
    ];

    public function mount($materia)
    {
        $this->materia = Materia::with('programas')->findOrFail($materia);
        $this->archivoPdf = $this->materia->programas->first()?->archivo_pdf;
        $this->gestionActiva = Gestion::where('estado', true)->first();

        if ($this->gestionActiva) {
            $asignacion = $this->materia->asignaciones()
                ->where('gestion_id', $this->gestionActiva->id)
                ->with('user')
                ->first();
            if ($asignacion && $asignacion->user) {
                $this->docenteAsignado = $asignacion->user->name . ' ' . $asignacion->user->apellido;
            } else {
                $this->docenteAsignado = 'Sin Docente Asignado';
            }

            $seguimiento = SeguimientoAcademico::where('user_id', auth()->id())
                ->where('materia_id', $this->materia->id)
                ->where('gestion_id', $this->gestionActiva->id)
                ->first();

            if ($seguimiento) {
                $this->yaRealizado = true;
                $respuestasData = is_string($seguimiento->respuestas) ? json_decode($seguimiento->respuestas, true) : $seguimiento->respuestas;
                if (isset($respuestasData['raw'])) {
                    $this->respuestas = array_merge($this->respuestas, $respuestasData['raw']);
                } else {
                    $this->respuestas = array_merge($this->respuestas, $respuestasData ?? []);
                }
            }
        } else {
            $this->docenteAsignado = 'Sin Gestión Activa';
        }
    }

    public function submit()
    {
        if ($this->yaRealizado) return;

        $rules = [];
        for ($i = 1; $i <= 27; $i++) {
            $rules['respuestas.q' . $i] = 'required';
        }

        $messages = [
            'respuestas.*.required' => 'Esta pregunta es obligatoria.',
        ];

        try {
            $this->validate($rules, $messages);
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('mostrar-alerta-errores');
            throw $e;
        }

        $payload = [
            'raw' => $this->respuestas,
            'estructurado' => $this->buildStructuredResponses()
        ];

        SeguimientoAcademico::create([
            'user_id' => auth()->id(),
            'materia_id' => $this->materia->id,
            'gestion_id' => $this->gestionActiva ? $this->gestionActiva->id : null,
            'respuestas' => $payload,
            'tiene_alerta' => false,
        ]);

        session()->flash('message', 'Formulario de seguimiento enviado correctamente. ¡Gracias por tu participación!');
        return redirect()->route('estudiante.programa');
    }

    private function buildStructuredResponses()
    {
        return [
            [
                'seccion' => 'I. Asistencia y Puntualidad',
                'preguntas' => [
                    ['id' => 'q1', 'pregunta' => 'La asistencia del docente a clases presenciales o en plataforma virtual a la fecha es:', 'respuesta' => $this->respuestas['q1']],
                    ['id' => 'q2', 'pregunta' => 'El cumplimiento del docente en el horario de entrada y salida a clases presenciales o en plataforma virtual es:', 'respuesta' => $this->respuestas['q2']],
                ]
            ],
            [
                'seccion' => 'II. Formación y Planificación',
                'preguntas' => [
                    ['id' => 'q3', 'pregunta' => 'El conocimiento y dominio de la asignatura que muestra el docente:', 'respuesta' => $this->respuestas['q3']],
                    ['id' => 'q4', 'pregunta' => '¿El docente aplicó la metodología adecuada a la modalidad (presencial, virtual, etc.)?', 'respuesta' => $this->respuestas['q4']],
                    ['id' => 'q5', 'pregunta' => 'El docente presentó los objetivos/competencias de la asignatura en sus primeras clases de manera:', 'respuesta' => $this->respuestas['q5']],
                    ['id' => 'q6', 'pregunta' => '¿Presentó su sistema de evaluación en sus primeras clases?', 'respuesta' => $this->respuestas['q6']],
                    ['id' => 'q7', 'pregunta' => '¿Hace conocer las fechas de evaluaciones y actividades académicas?', 'respuesta' => $this->respuestas['q7']],
                    ['id' => 'q8', 'pregunta' => '¿Presentó su programa de asignatura y cronograma en sus primeras clases?', 'respuesta' => $this->respuestas['q8']],
                ]
            ],
            [
                'seccion' => 'III. Comunicación',
                'preguntas' => [
                    ['id' => 'q9', 'pregunta' => 'La comunicación oral del docente con los estudiantes es:', 'respuesta' => $this->respuestas['q9']],
                    ['id' => 'q10', 'pregunta' => '¿Los medios de enseñanza (herramientas digitales, plataformas, etc.) han sido utilizados adecuadamente?', 'respuesta' => $this->respuestas['q10']],
                    ['id' => 'q11', 'pregunta' => '¿El docente desarrolla con claridad los contenidos de la materia?', 'respuesta' => $this->respuestas['q11']],
                    ['id' => 'q12', 'pregunta' => '¿El docente motiva e inspira confianza para plantear dudas o expresar opiniones?', 'respuesta' => $this->respuestas['q12']],
                    ['id' => 'q13', 'pregunta' => '¿Crea un clima de cordialidad y respeto en el aula?', 'respuesta' => $this->respuestas['q13']],
                ]
            ],
            [
                'seccion' => 'IV. Desarrollo del Programa',
                'preguntas' => [
                    ['id' => 'q14', 'pregunta' => 'Desarrolla la asignatura con una secuencia lógica en temas y contenidos:', 'respuesta' => $this->respuestas['q14']],
                    ['id' => 'q15', 'pregunta' => '¿Parte de la bibliografía sugerida es actualizada (últimos 10 años)?', 'respuesta' => $this->respuestas['q15']],
                    ['id' => 'q16', 'pregunta' => '¿Los trabajos prácticos han sido coherentes con el contenido?', 'respuesta' => $this->respuestas['q16']],
                    ['id' => 'q17', 'pregunta' => '¿Cumple el cronograma de avance a la fecha de llenado de este formulario?', 'respuesta' => $this->respuestas['q17']],
                ]
            ],
            [
                'seccion' => 'V. Prácticas de Campo, Laboratorio y Talleres',
                'preguntas' => [
                    ['id' => 'q18', 'pregunta' => '¿Explica el proceso de desarrollo de las prácticas a realizar?:', 'respuesta' => $this->respuestas['q18']],
                    ['id' => 'q19', 'pregunta' => '¿Utiliza guías de prácticas elaboradas con anticipación?', 'respuesta' => $this->respuestas['q19']],
                    ['id' => 'q20', 'pregunta' => '¿Imparte personalmente el laboratorio, taller y/o prácticas?', 'respuesta' => $this->respuestas['q20']],
                    ['id' => 'q21', 'pregunta' => '¿Orienta en la interpretación de los resultados de laboratorio o prácticas?', 'respuesta' => $this->respuestas['q21']],
                ]
            ],
            [
                'seccion' => 'VI. Evaluación',
                'preguntas' => [
                    ['id' => 'q22', 'pregunta' => '¿Las evaluaciones fueron estructuradas de acuerdo con los contenidos desarrollados?', 'respuesta' => $this->respuestas['q22']],
                    ['id' => 'q23', 'pregunta' => '¿Las evaluaciones son claras y de acuerdo al contenido?', 'respuesta' => $this->respuestas['q23']],
                    ['id' => 'q24', 'pregunta' => '¿El tiempo asignado a las evaluaciones es suficiente?', 'respuesta' => $this->respuestas['q24']],
                    ['id' => 'q25', 'pregunta' => '¿Entrega los resultados de las evaluaciones en la siguiente semana de haberla realizado?', 'respuesta' => $this->respuestas['q25']],
                    ['id' => 'q26', 'pregunta' => '¿Analiza y resuelve en clases los resultados en la siguiente semana?', 'respuesta' => $this->respuestas['q26']],
                ]
            ],
            [
                'seccion' => 'VII. Apreciación Global',
                'preguntas' => [
                    ['id' => 'q27', 'pregunta' => 'Califique en forma global el desempeño del (la) docente hasta la fecha:', 'respuesta' => $this->respuestas['q27']],
                ]
            ]
        ];
    }

    public function render()
    {
        return view('livewire.estudiante.formulario-seguimiento')->layout('layouts.feed');
    }
}

