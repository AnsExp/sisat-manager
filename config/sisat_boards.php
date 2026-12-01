<?php

/*
|--------------------------------------------------------------------------
| Tableros genéricos de actividades SISAT
|--------------------------------------------------------------------------
|
| Configuración de las actividades que se resuelven con un tablero genérico
| (resources/views/components/boards/*), según el patrón de su maqueta en
| references/activities. Clave: slug de la actividad.
|
| Patrones:
|  - cases:    tablero de casos por etapas (item, employee, types, stages).
|  - workers:  registro por trabajador (population, action, fields, states).
|  - program:  programa anual de actividades (participation, suggestions).
|  - report:   informes por período (sections, suggestions).
|  - document: ciclo de vida de un documento (checklist, suggestions).
|  - schedule: cronograma de verificaciones (item, suggestions).
|  - controls: jerarquía de controles de riesgos (suggestions).
|
| Las etiquetas vienen de la maqueta (datos de prueba): ajústalas a la normativa.
| No cambies las claves de una actividad con datos: se guardan en sisat_results.
|
*/

return [
    // 2.2.b · Evaluación médica y psicológica (aptitud laboral, condiciones de salud)
    'medical_psychological_evaluation' => [
        'pattern' => 'workers',
        'population' => null,
        'action' => 'Emitir certificado',
        'confidential' => false,
        'fields' => [
            'aptitud' => ['label' => 'Aptitud', 'options' => ['Apto', 'Apto con restricción', 'No apto']],
            'vence' => ['label' => 'Vence', 'type' => 'date'],
        ],
        // El primer estado es el que cumple.
        'states' => [
            'certificado_vigente' => ['label' => 'Certificado vigente', 'tone' => 'ok'],
            'por_vencer' => ['label' => 'Por vencer', 'tone' => 'warn'],
            'vencido' => ['label' => 'Vencido', 'tone' => 'bad'],
        ],
    ],

    // 2.2.c · Evaluación médica pre-ocupacional – inicio
    'preemployment_medical_exam' => [
        'pattern' => 'workers',
        'population' => 'Ingresos del período',
        'action' => 'Registrar evaluación de ingreso',
        'confidential' => false,
        'fields' => [
            'fecha_de_inicio' => ['label' => 'Fecha de inicio', 'type' => 'date'],
            'evaluado_el' => ['label' => 'Evaluado el', 'type' => 'date'],
        ],
        // El primer estado es el que cumple.
        'states' => [
            'antes_del_inicio' => ['label' => 'Antes del inicio', 'tone' => 'ok'],
            'despues_del_inicio' => ['label' => 'Después del inicio', 'tone' => 'bad'],
            'pendiente' => ['label' => 'Pendiente', 'tone' => 'warn'],
        ],
    ],

    // 2.2.d · Evaluación médica periódica
    'periodic_medical_exam' => [
        'pattern' => 'workers',
        'population' => null,
        'action' => 'Registrar evaluación periódica',
        'confidential' => false,
        'fields' => [
            'programada' => ['label' => 'Programada', 'type' => 'date'],
            'ultima_evaluacion' => ['label' => 'Última evaluación', 'type' => 'date'],
        ],
        // El primer estado es el que cumple.
        'states' => [
            'realizada' => ['label' => 'Realizada', 'tone' => 'ok'],
            'programada' => ['label' => 'Programada', 'tone' => 'warn'],
            'atrasada' => ['label' => 'Atrasada', 'tone' => 'bad'],
        ],
    ],

    // 2.2.e · Evaluación médica de reintegro / especiales
    'reintegration_medical_exam' => [
        'pattern' => 'workers',
        'population' => 'Retornos tras ausencia por salud',
        'action' => 'Registrar evaluación de reintegro',
        'confidential' => false,
        'fields' => [
            'dias_de_ausencia' => ['label' => 'Días de ausencia', 'options' => ['15', '21', '30', '45', '60']],
            'fecha_de_retorno' => ['label' => 'Fecha de retorno', 'type' => 'date'],
        ],
        // El primer estado es el que cumple.
        'states' => [
            'evaluado_antes_del_retorno' => ['label' => 'Evaluado antes del retorno', 'tone' => 'ok'],
            'pendiente' => ['label' => 'Pendiente', 'tone' => 'warn'],
            'retorno_sin_evaluacion' => ['label' => 'Retornó sin evaluación', 'tone' => 'bad'],
        ],
    ],

    // 2.2.f · Evaluación médica de retiro
    'exit_medical_exam' => [
        'pattern' => 'workers',
        'population' => 'Desvinculados del período',
        'action' => 'Registrar evaluación de retiro',
        'confidential' => false,
        'fields' => [
            'fecha_de_salida' => ['label' => 'Fecha de salida', 'type' => 'date'],
            'evaluacion' => ['label' => 'Evaluación', 'options' => ['Retiro ≤ 5 días', 'Periódica ≤ 12 meses', 'Sin evaluación']],
        ],
        // El primer estado es el que cumple.
        'states' => [
            'en_plazo' => ['label' => 'En plazo', 'tone' => 'ok'],
            'dentro_de_los_5_dias' => ['label' => 'Dentro de los 5 días', 'tone' => 'warn'],
            'fuera_de_plazo' => ['label' => 'Fuera de plazo', 'tone' => 'bad'],
        ],
    ],

    // 2.3.a · Análisis de la vigilancia epidemiológica de la salud en el trabajo
    'epidemiological_surveillance_analysis' => [
        'pattern' => 'report',
        'sections' => [
            'perfil_sociodemografico' => 'Perfil sociodemográfico',
            'morbilidad_por_diagnostico_cie_10' => 'Morbilidad por diagnóstico (CIE-10)',
            'morbilidad_por_puesto_y_ges' => 'Morbilidad por puesto y GES',
            'analisis_de_tendencias' => 'Análisis de tendencias',
            'recomendaciones' => 'Recomendaciones',
        ],
        'suggestions' => [
            '2025 – semestre 1',
            '2025 – semestre 2',
            '2026 – semestre 1',
            '2026 – semestre 2',
        ],
    ],

    // 2.3.d · Evaluación y seguimiento de las medidas de promoción de la salud y prevención de enfermedades
    'health_promotion_evaluation' => [
        'pattern' => 'program',
        'participation' => 'Participantes / convocados',
        'suggestions' => [
            'Feria de salud',
            'Campaña de hidratación',
            'Pausas activas',
            'Charla de alimentación saludable',
            'Campaña de prevención de cáncer',
            'Semana de salud visual',
        ],
    ],

    // 2.3.e · Identificación y seguimiento de grupos prioritarios y en condición de vulnerabilidad
    'vulnerable_groups_followup' => [
        'pattern' => 'workers',
        'population' => 'Trabajadores de grupos prioritarios',
        'action' => 'Registrar seguimiento',
        'confidential' => true,
        'fields' => [
            'condicion' => ['label' => 'Condición', 'options' => ['Embarazo', 'Lactancia', 'Discapacidad', 'Enfermedad catastrófica', 'Adulto mayor']],
            'ultimo_seguimiento' => ['label' => 'Último seguimiento', 'type' => 'date'],
        ],
        // El primer estado es el que cumple.
        'states' => [
            'con_plan_vigente' => ['label' => 'Con plan vigente', 'tone' => 'ok'],
            'sin_plan' => ['label' => 'Sin plan', 'tone' => 'bad'],
        ],
    ],

    // 2.3.f · Programa de monitoreo epidemiológico especializado (PMEE)
    'specialized_epidemiological_monitoring' => [
        'pattern' => 'program',
        'participation' => 'Evaluados / elegibles',
        'suggestions' => [
            'PMEE conservación auditiva',
            'PMEE osteomuscular',
            'PMEE cardiovascular',
            'PMEE respiratorio',
            'PMEE psicosocial',
        ],
    ],

    // 2.3.g · Programa de reinserción laboral para el trabajador
    'work_reintegration_program' => [
        'pattern' => 'cases',
        'item' => 'Caso',
        'employee' => true,
        'types' => [
            'lesion_por_at' => 'Lesión por AT',
            'enfermedad_profesional' => 'Enfermedad profesional',
            'enfermedad_comun' => 'Enfermedad común',
        ],
        'stages' => [
            'gestor_asignado' => 'Gestor asignado',
            'en_rehabilitacion' => 'En rehabilitación',
            'reinsertado' => 'Reinsertado',
            'seguimiento_6_meses' => 'Seguimiento 6 meses',
        ],
    ],

    // 2.3.h · Informe epidemiológico de hallazgos y resultados de las evaluaciones de salud al empleador
    'epidemiological_findings_report' => [
        'pattern' => 'report',
        'sections' => [
            'resultados_agregados_de_evaluaciones' => 'Resultados agregados de evaluaciones',
            'hallazgos_por_ges' => 'Hallazgos por GES',
            'recomendaciones_al_empleador' => 'Recomendaciones al empleador',
            'constancia_de_recepcion' => 'Constancia de recepción',
        ],
        'suggestions' => [
            'Informe 2024',
            'Informe 2025',
            'Informe 2026',
        ],
    ],

    // 3.a · Comunicación al trabajador sobre los posibles efectos en la salud de los riesgos de su puesto
    'risk_communication_worker' => [
        'pattern' => 'workers',
        'population' => null,
        'action' => 'Registrar comunicación',
        'confidential' => false,
        'fields' => [
            'ficha_de_riesgos' => ['label' => 'Ficha de riesgos', 'options' => ['Firmada', 'Pendiente']],
            'resultados_entregados' => ['label' => 'Resultados entregados', 'options' => ['Sí', 'No']],
        ],
        // El primer estado es el que cumple.
        'states' => [
            'informado' => ['label' => 'Informado', 'tone' => 'ok'],
            'pendiente' => ['label' => 'Pendiente', 'tone' => 'warn'],
        ],
    ],

    // 3.b · Capacitación interna o externa dirigida al trabajador en materia de seguridad y salud en el trabajo
    'health_safety_training' => [
        'pattern' => 'program',
        'participation' => 'Capacitados / convocados',
        'suggestions' => [
            'Inducción en SST',
            'Uso correcto de EPP',
            'Manejo manual de cargas',
            'Riesgo eléctrico',
            'Prevención de riesgos psicosociales',
            'Orden y limpieza',
        ],
    ],

    // 4.a · Control de riesgos laborales según la jerarquía de controles
    'hierarchy_risk_controls' => [
        'pattern' => 'controls',
        'suggestions' => [
            ['Ruido en prensas (95 dB)', 'Encapsulado acústico de prensas'],
            ['Humos de soldadura', 'Extracción localizada'],
            ['Solvente con tolueno', 'Cambio a solvente base agua'],
            ['Levantamiento de sacos de 50 kg', 'Elevador de vacío'],
            ['Atropellamiento por montacargas', 'Rutas peatonales señalizadas'],
            ['Cortes en manipulación de láminas', 'Guantes anticorte nivel 5'],
            ['Trabajo en altura en mantenimiento', 'Bajar equipos a nivel de piso'],
        ],
    ],

    // 6.a · Evaluación de riesgo de accidentes mayores, análisis de vulnerabilidades y amenazas
    'major_accident_risk_evaluation' => [
        'pattern' => 'document',
        'checklist' => [
            'amenazas_naturales' => 'Amenazas naturales',
            'amenazas_antropicas_y_tecnologicas' => 'Amenazas antrópicas y tecnológicas',
            'escenarios_de_accidente_mayor' => 'Escenarios de accidente mayor',
            'vulnerabilidad_de_personas' => 'Vulnerabilidad de personas',
            'vulnerabilidad_de_recursos_y_sistemas' => 'Vulnerabilidad de recursos y sistemas',
            'informe_aprobado_y_actualizado_lte_12_me' => 'Informe aprobado y actualizado (≤ 12 meses)',
        ],
        'suggestions' => [
            'Análisis de vulnerabilidad y amenazas 2026',
        ],
    ],

    // 6.c · Plan de acción ante una emergencia, atención prehospitalaria y evacuación médica
    'emergency_action_plan' => [
        'pattern' => 'document',
        'checklist' => [
            'protocolo_de_atencion_prehospitalaria' => 'Protocolo de atención prehospitalaria',
            'red_de_derivacion_y_transporte' => 'Red de derivación y transporte',
            'informacion_medica_de_emergencia_disponi' => 'Información médica de emergencia disponible',
            'responsables_y_turnos' => 'Responsables y turnos',
            'plan_actualizado' => 'Plan actualizado',
        ],
        'suggestions' => [
            'Plan de acción y evacuación médica',
        ],
    ],

    // 6.d · Programa de entrenamiento de primera respuesta para todo el personal
    'first_response_training' => [
        'pattern' => 'workers',
        'population' => null,
        'action' => 'Registrar entrenamiento',
        'confidential' => false,
        'fields' => [
            'primera_respuesta' => ['label' => 'Primera respuesta', 'options' => ['Entrenado', 'Pendiente']],
            'primeros_auxilios_psicologicos' => ['label' => 'Primeros auxilios psicológicos', 'options' => ['Entrenado', 'Pendiente']],
        ],
        // El primer estado es el que cumple.
        'states' => [
            'entrenado' => ['label' => 'Entrenado', 'tone' => 'ok'],
            'pendiente' => ['label' => 'Pendiente', 'tone' => 'warn'],
        ],
    ],

    // 6.f · Dotación, inspección y mantenimiento de instalaciones, equipos y vehículos de emergencia
    'emergency_equipment_maintenance' => [
        'pattern' => 'schedule',
        'item' => 'Equipo',
        'suggestions' => [
            'Botiquines',
            'DEA',
            'Camillas',
            'Extintores',
            'Lavaojos y duchas',
            'Vehículo de emergencia',
        ],
    ],

    // 6.g · Ejecución de simulacros (mínimo una vez al año)
    'drills_execution' => [
        'pattern' => 'program',
        'participation' => 'Evacuados / presentes',
        'suggestions' => [
            'Simulacro de sismo',
            'Simulacro de incendio',
            'Simulacro de derrame químico',
        ],
    ],

    // 7.b · Análisis de hallazgos clínicos asociados con exposiciones específicas
    'clinical_findings_analysis' => [
        'pattern' => 'cases',
        'item' => 'Hallazgo',
        'employee' => true,
        'types' => [
            'hipoacusia_inicial' => 'Hipoacusia inicial',
            'dermatitis_de_contacto' => 'Dermatitis de contacto',
            'lumbalgia_recurrente' => 'Lumbalgia recurrente',
            'alteracion_espirometrica' => 'Alteración espirométrica',
        ],
        'stages' => [
            'detectado' => 'Detectado',
            'relacionado_con_exposicion' => 'Relacionado con exposición',
            'analizado' => 'Analizado',
            'conducta_definida' => 'Conducta definida',
        ],
    ],

    // 7.c · Exclusión de factores no ocupacionales como posibles causas de enfermedades profesionales
    'non_occupational_factors_exclusion' => [
        'pattern' => 'cases',
        'item' => 'Caso sospechoso',
        'employee' => true,
        'types' => [
            'hipoacusia' => 'Hipoacusia',
            'sindrome_de_tunel_carpiano' => 'Síndrome de túnel carpiano',
            'lumbalgia' => 'Lumbalgia',
            'dermatitis' => 'Dermatitis',
        ],
        'stages' => [
            'abierto' => 'Abierto',
            'factores_extralaborales_revisados' => 'Factores extralaborales revisados',
            'causalidad_concluida' => 'Causalidad concluida',
        ],
    ],

    // 7.d · Procedimiento para la investigación, reporte y datos de posibles enfermedades profesionales
    'occupational_disease_investigation' => [
        'pattern' => 'cases',
        'item' => 'Presunta EP',
        'employee' => true,
        'types' => [
            'hipoacusia_neurosensorial' => 'Hipoacusia neurosensorial',
            'tunel_carpiano' => 'Túnel carpiano',
            'asma_ocupacional' => 'Asma ocupacional',
            'dermatitis' => 'Dermatitis',
        ],
        'stages' => [
            'sospecha' => 'Sospecha',
            'investigada' => 'Investigada',
            'reportada' => 'Reportada',
            'calificada' => 'Calificada',
        ],
    ],

    // 8.a · Programa de inmunizaciones en coordinación con la Autoridad Sanitaria Nacional
    'immunization_program' => [
        'pattern' => 'workers',
        'population' => 'Trabajadores expuestos',
        'action' => 'Registrar dosis',
        'confidential' => false,
        'fields' => [
            'vacuna' => ['label' => 'Vacuna', 'options' => ['Tétanos', 'Hepatitis B', 'Influenza', 'Fiebre amarilla']],
            'dosis' => ['label' => 'Dosis', 'options' => ['1/3', '2/3', '3/3', 'Única']],
        ],
        // El primer estado es el que cumple.
        'states' => [
            'esquema_completo' => ['label' => 'Esquema completo', 'tone' => 'ok'],
            'en_curso' => ['label' => 'En curso', 'tone' => 'warn'],
            'sin_iniciar' => ['label' => 'Sin iniciar', 'tone' => 'bad'],
        ],
    ],

    // 8.b · Programas de salud pública vigentes aplicables a los lugares o centros de trabajo
    'public_health_programs' => [
        'pattern' => 'program',
        'participation' => 'Tamizados / elegibles',
        'suggestions' => [
            'Tamizaje de hipertensión',
            'Tamizaje de diabetes',
            'Prevención de VIH/ITS',
            'Tamizaje de cáncer de mama',
            'Tamizaje de cáncer de próstata',
        ],
    ],

    // 8.c · Programa de atención primaria en salud según las necesidades del lugar de trabajo
    'primary_health_care_program' => [
        'pattern' => 'cases',
        'item' => 'Referencia',
        'employee' => true,
        'types' => [
            'traumatologia' => 'Traumatología',
            'medicina_interna' => 'Medicina interna',
            'oftalmologia' => 'Oftalmología',
            'salud_mental' => 'Salud mental',
        ],
        'stages' => [
            'atendido' => 'Atendido',
            'referido' => 'Referido',
            'contrarreferencia' => 'Contrarreferencia',
            'seguimiento_cerrado' => 'Seguimiento cerrado',
        ],
    ],

    // 8.d · Programa para el cuidado de la salud mental en el trabajo
    'workplace_mental_health_program' => [
        'pattern' => 'program',
        'participation' => 'Participantes / trabajadores',
        'suggestions' => [
            'Taller de manejo del estrés',
            'Primeros auxilios psicológicos',
            'Campaña contra el acoso laboral',
            'Grupo de apoyo',
            'Charla de higiene del sueño',
        ],
    ],

    // 9.d · Registro de presuntas enfermedades profesionales y EP calificadas
    'occupational_diseases_records' => [
        'pattern' => 'cases',
        'item' => 'Registro',
        'employee' => true,
        'types' => [
            'presunta_ep' => 'Presunta EP',
            'ep_calificada' => 'EP calificada',
        ],
        'stages' => [
            'registrada' => 'Registrada',
            'documentada' => 'Documentada',
            'conciliada' => 'Conciliada',
        ],
    ],

    // 9.e · Registro de presuntos accidentes de trabajo y AT calificados
    'work_accidents_records' => [
        'pattern' => 'cases',
        'item' => 'Registro',
        'employee' => true,
        'types' => [
            'presunto_at' => 'Presunto AT',
            'at_calificado' => 'AT calificado',
        ],
        'stages' => [
            'registrado' => 'Registrado',
            'documentado' => 'Documentado',
            'conciliado' => 'Conciliado',
        ],
    ],

    // 9.h · Todos los demás registros en materia de SST solicitados por los entes de control
    'control_entities_records' => [
        'pattern' => 'cases',
        'item' => 'Requerimiento',
        'employee' => false,
        'types' => [
            'ministerio_de_salud' => 'Ministerio de Salud',
            'ministerio_del_trabajo' => 'Ministerio del Trabajo',
            'iess' => 'IESS',
        ],
        'stages' => [
            'recibido' => 'Recibido',
            'en_preparacion' => 'En preparación',
            'respondido' => 'Respondido',
        ],
    ],

    // 10.b · Análisis de datos de las condiciones de trabajo y salud en el trabajo
    'health_work_data_analysis' => [
        'pattern' => 'report',
        'sections' => [
            'condiciones_de_trabajo_por_area' => 'Condiciones de trabajo por área',
            'condiciones_de_salud_por_ges' => 'Condiciones de salud por GES',
            'relacion_exposicion_salud' => 'Relación exposición – salud',
            'prioridades_de_intervencion' => 'Prioridades de intervención',
            'firmas_de_ambos_responsables' => 'Firmas de ambos responsables',
        ],
        'suggestions' => [
            'Informe 2024',
            'Informe 2025',
            'Informe 2026',
        ],
    ],

    // 10.d · Análisis de tendencias e indicadores de seguridad y salud en el trabajo
    'trends_indicators_analysis' => [
        'pattern' => 'report',
        'sections' => [
            'exposicion_a_riesgos_laborales' => 'Exposición a riesgos laborales',
            'morbilidad' => 'Morbilidad',
            'accidentes_de_trabajo' => 'Accidentes de trabajo',
            'enfermedades_profesionales_y_relacionada' => 'Enfermedades profesionales y relacionadas',
            'ausentismo' => 'Ausentismo',
        ],
        'suggestions' => [
            '2025 – semestre 1',
            '2025 – semestre 2',
            '2026 – semestre 1',
            '2026 – semestre 2',
        ],
    ],

    // 10.f · Identificación de necesidades para la modificación o desarrollo de nuevos servicios de salud en el trabajo
    'new_health_services_needs' => [
        'pattern' => 'cases',
        'item' => 'Necesidad',
        'employee' => false,
        'types' => [
            'nuevo_servicio' => 'Nuevo servicio',
            'modificacion_de_servicio' => 'Modificación de servicio',
        ],
        'stages' => [
            'identificada' => 'Identificada',
            'propuesta' => 'Propuesta',
            'aprobada' => 'Aprobada',
            'implementada' => 'Implementada',
        ],
    ],
];
