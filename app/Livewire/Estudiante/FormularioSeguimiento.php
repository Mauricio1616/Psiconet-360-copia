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
        'q2_1' => null, 'q2_2' => null, 'q2_3' => null, 'q2_4' => null, 'q2_5' => null, 'q2_6' => null, 'q2_7' => null, 'q2_8' => null,
        'q3_1' => null, 'q3_2' => null, 'q3_3' => null, 'q3_4' => null, 'q3_5' => null,
        'q4_1' => null, 'q4_2' => null, 'q4_3' => null,
        'q5_1' => null, 'q5_2' => null, 'q5_3' => null, 'q5_4' => null, 'q5_5' => null,
        'q6_evidencias' => [],
        'q7_1' => '', 'q7_2' => '', 'q7_3' => '', 'q7_4' => '',
        'q8_1' => null, 'q8_2' => null, 'q8_3' => null, 'q8_motivo' => ''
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

        $rules = [
            'respuestas.q2_1' => 'required', 'respuestas.q2_2' => 'required', 'respuestas.q2_3' => 'required', 'respuestas.q2_4' => 'required',
            'respuestas.q2_5' => 'required', 'respuestas.q2_6' => 'required', 'respuestas.q2_7' => 'required', 'respuestas.q2_8' => 'required',
            'respuestas.q3_1' => 'required', 'respuestas.q3_2' => 'required', 'respuestas.q3_3' => 'required', 'respuestas.q3_4' => 'required', 'respuestas.q3_5' => 'required',
            'respuestas.q4_1' => 'required', 'respuestas.q4_2' => 'required', 'respuestas.q4_3' => 'required',
            'respuestas.q5_1' => 'required', 'respuestas.q5_2' => 'required', 'respuestas.q5_3' => 'required', 'respuestas.q5_4' => 'required', 'respuestas.q5_5' => 'required',
            'respuestas.q6_evidencias' => 'required|array|min:1',
            'respuestas.q7_1' => 'required', 'respuestas.q7_2' => 'required', 'respuestas.q7_3' => 'required', 'respuestas.q7_4' => 'required',
            'respuestas.q8_1' => 'required', 'respuestas.q8_2' => 'required', 'respuestas.q8_3' => 'required',
        ];

        $messages = [
            'respuestas.*.required' => 'Esta pregunta es obligatoria.',
            'respuestas.q6_evidencias.required' => 'Debes seleccionar al menos una evidencia (o "Ninguna").',
            'respuestas.q6_evidencias.min' => 'Debes seleccionar al menos una evidencia (o "Ninguna").',
        ];

        $tieneAlerta = (
            (isset($this->respuestas['q8_1']) && $this->respuestas['q8_1'] === 'si') || 
            (isset($this->respuestas['q8_2']) && $this->respuestas['q8_2'] === 'si') || 
            (isset($this->respuestas['q8_3']) && $this->respuestas['q8_3'] === 'si')
        );

        if ($tieneAlerta) {
            $rules['respuestas.q8_motivo'] = 'required|min:10';
            $messages['respuestas.q8_motivo.required'] = 'Debe explicar el motivo de la alerta académica.';
            $messages['respuestas.q8_motivo.min'] = 'El motivo debe tener al menos 10 caracteres.';
        }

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
            'tiene_alerta' => $tieneAlerta,
        ]);

        session()->flash('message', 'Formulario de seguimiento enviado correctamente. ¡Gracias por tu participación!');
        return redirect()->route('estudiante.programa');
    }

    private function buildStructuredResponses()
    {
        return [
            [
                'seccion' => 'Seguimiento del Avance Académico',
                'preguntas' => [
                    ['id' => 'q2_1', 'pregunta' => '¿El docente desarrolla los temas según el programa académico?', 'respuesta' => $this->respuestas['q2_1']],
                    ['id' => 'q2_2', 'pregunta' => '¿El avance registrado coincide con lo realizado en clases?', 'respuesta' => $this->respuestas['q2_2']],
                    ['id' => 'q2_3', 'pregunta' => '¿Las unidades se desarrollan en orden?', 'respuesta' => $this->respuestas['q2_3']],
                    ['id' => 'q2_4', 'pregunta' => '¿El docente cumple con las horas de clase programadas?', 'respuesta' => $this->respuestas['q2_4']],
                    ['id' => 'q2_5', 'pregunta' => '¿Se respetan las fechas del cronograma?', 'respuesta' => $this->respuestas['q2_5']],
                    ['id' => 'q2_6', 'pregunta' => '¿Las actividades realizadas corresponden al contenido planificado?', 'respuesta' => $this->respuestas['q2_6']],
                    ['id' => 'q2_7', 'pregunta' => '¿El avance actual de la materia es adecuado?', 'respuesta' => $this->respuestas['q2_7']],
                    ['id' => 'q2_8', 'pregunta' => '¿El docente concluye los temas planificados en cada clase?', 'respuesta' => $this->respuestas['q2_8']]
                ]
            ],
            [
                'seccion' => 'Desarrollo de Contenidos',
                'preguntas' => [
                    ['id' => 'q3_1', 'pregunta' => '¿El docente presentó el programa analítico al inicio?', 'respuesta' => $this->respuestas['q3_1']],
                    ['id' => 'q3_2', 'pregunta' => '¿Se socializaron los criterios de evaluación?', 'respuesta' => $this->respuestas['q3_2']],
                    ['id' => 'q3_3', 'pregunta' => '¿Se entregan materiales de apoyo?', 'respuesta' => $this->respuestas['q3_3']],
                    ['id' => 'q3_4', 'pregunta' => '¿Se realizan prácticas o actividades relacionadas?', 'respuesta' => $this->respuestas['q3_4']],
                    ['id' => 'q3_5', 'pregunta' => '¿Se explican claramente los contenidos?', 'respuesta' => $this->respuestas['q3_5']]
                ]
            ],
            [
                'seccion' => 'Control de Cumplimiento',
                'preguntas' => [
                    ['id' => 'q4_1', 'pregunta' => '¿Cómo considera el avance de la materia?', 'respuesta' => $this->respuestas['q4_1']],
                    ['id' => 'q4_2', 'pregunta' => '¿Cuánto del programa considera que se ha desarrollado?', 'respuesta' => $this->respuestas['q4_2']],
                    ['id' => 'q4_3', 'pregunta' => '¿Existen temas pendientes importantes?', 'respuesta' => $this->respuestas['q4_3']]
                ]
            ],
            [
                'seccion' => 'Participación y Metodología',
                'preguntas' => [
                    ['id' => 'q5_1', 'pregunta' => '¿Existe participación de los estudiantes?', 'respuesta' => $this->respuestas['q5_1']],
                    ['id' => 'q5_2', 'pregunta' => '¿El docente responde preguntas y dudas?', 'respuesta' => $this->respuestas['q5_2']],
                    ['id' => 'q5_3', 'pregunta' => '¿Las clases ayudan al aprendizaje?', 'respuesta' => $this->respuestas['q5_3']],
                    ['id' => 'q5_4', 'pregunta' => '¿La metodología utilizada es adecuada?', 'respuesta' => $this->respuestas['q5_4']],
                    ['id' => 'q5_5', 'pregunta' => '¿Existe interacción durante las clases?', 'respuesta' => $this->respuestas['q5_5']]
                ]
            ],
            [
                'seccion' => 'Evidencias de Avance',
                'preguntas' => [
                    ['id' => 'q6_evidencias', 'pregunta' => '¿Qué actividades realizó el docente?', 'respuesta' => $this->respuestas['q6_evidencias']]
                ]
            ],
            [
                'seccion' => 'Observaciones del Estudiante',
                'preguntas' => [
                    ['id' => 'q7_1', 'pregunta' => '¿Qué temas considera que faltan desarrollar?', 'respuesta' => $this->respuestas['q7_1']],
                    ['id' => 'q7_2', 'pregunta' => '¿Qué problemas identifica en el avance de la materia?', 'respuesta' => $this->respuestas['q7_2']],
                    ['id' => 'q7_3', 'pregunta' => '¿Qué sugerencias propone?', 'respuesta' => $this->respuestas['q7_3']],
                    ['id' => 'q7_4', 'pregunta' => 'Comentarios adicionales', 'respuesta' => $this->respuestas['q7_4']]
                ]
            ],
            [
                'seccion' => 'Alerta Académica',
                'preguntas' => [
                    ['id' => 'q8_1', 'pregunta' => '¿Considera que existe retraso significativo en la materia?', 'respuesta' => $this->respuestas['q8_1']],
                    ['id' => 'q8_2', 'pregunta' => '¿Considera que el programa no se está cumpliendo?', 'respuesta' => $this->respuestas['q8_2']],
                    ['id' => 'q8_3', 'pregunta' => '¿Existen dificultades frecuentes en las clases?', 'respuesta' => $this->respuestas['q8_3']],
                    ['id' => 'q8_motivo', 'pregunta' => 'Motivo de la alerta', 'respuesta' => $this->respuestas['q8_motivo']]
                ]
            ]
        ];
    }

    public function render()
    {
        return view('livewire.estudiante.formulario-seguimiento')->layout('layouts.feed');
    }
}
