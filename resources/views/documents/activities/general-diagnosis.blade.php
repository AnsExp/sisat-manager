@php

    use App\Enums\CompanyCategory;
    use App\Enums\Gender;

    /**
     * @var App\Models\Company $company
     * @var App\Models\SisatModule $module
     * @var App\Models\SisatActivity $activity
     */

    $totalEmployees = $company->employees()->count();
    $totalEmployeesMale = $company->employees()->where('gender', Gender::MALE->value)->count();
    $totalEmployeesFemale = $company->employees()->where('gender', Gender::FEMALE->value)->count();

@endphp

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DIAGNÓSTICO GENERAL DE SALUD EN EL TRABAJO</title>
    <style>
        * {
            font-family: sans-serif;
            font-size: 8.5pt;
        }

        th,
        .th {
            background-color: #d7e3f6;
            text-align: left;
        }

        th.accent {
            color: white;
            background-color: #0d1c35;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin: 20pt 0;
        }

        td,
        th {
            border: 1pt solid gray;
            padding: 5px 7px;
        }

        table.wide td,
        table.wide th {
            font-size: 6.5pt;
            padding: 2px 3px;
        }

        .note {
            font-size: 8pt;
            color: gray;
            font-style: italic;
        }

        div.checkbox {
            width: 8pt;
            height: 8pt;
            display: inline-block;
            border: 0.5pt solid gray;
        }

        div.checkbox.checked {
            background-color: #0d1c35
        }

        .sign {
            margin-top: 30pt;
            display: inline-block;
            padding: 10px 20px;
            border-top: 1px black solid;
        }
    </style>
</head>

<body>
    <table>
        <tbody>
            <tr>
                <td style="width: 25%; padding: 0;" rowspan="2">
                    <img src="{{ public_path('img/sisag-logo.jpeg') }}" alt="Logo SISAG S.A.S." style="width:100%;">
                </td>
                <td style="width: 50%;" rowspan="2">
                    <p style="text-align: center; font-weight: bold;">DIAGNÓSTICO GENERAL DE SALUD EN EL TRABAJO</p>
                    <p style="text-align: center; font-size: 8pt; color: gray;">SISTEMA DE GESTIÓN DE SEGURIDAD Y SALUD
                        EN EL TRABAJO</p>
                </td>
                <th style="width: 25%;">Código: SISAT-C2-INF-001<br>Versión: 01</th>
            </tr>
            <tr>
                <th>Base Legal: Acuerdo Ministerial MSP 00004-2026</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">1. DATOS GENERALES DE LA ORGANIZACIÓN Y CATEGORIZACIÓN SISAT</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Razón Social / Institución:</th>
                <td>{{ $company->name }}</td>
                <th>RUC:</th>
                <td>{{ $company->ruc }}</td>
            </tr>
            <tr>
                <th>Actividad Económica (CIIU):</th>
                <td>{{ $company->ciiu->code }}</td>
                <th>Categoría SISAT:</th>
                <td>{{ CompanyCategory::fromCompany($company)->label() }}</td>
            </tr>
            <tr>
                <th>Dirección del Centro de Trabajo:</th>
                <td>{{ $company->address }}</td>
                <th>Período Evaluado:</th>
                <td>[Ej. Enero – Diciembre 2026]</td>
            </tr>
            <tr>
                <th>Representante Legal:</th>
                <td>[Nombre completo]</td>
                <th>Registro ACESS / MDT:</th>
                <td>[Código / Nro. Registro]</td>
            </tr>
            <tr>
                <th>Médico Ocupacional Responsable:</th>
                <td>[Nombre completo y Nro. Senescyt/ACESS]</td>
                <th>Total Trabajadores:</th>
                <td>{{ $totalEmployees }}</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">2. CARACTERIZACIÓN SOCIODEMOGRÁFICA DE LA POBLACIÓN TRABAJADORA</th>
            </tr>
        </thead>
    </table>

    <p>
        Distribución estadística de la población activa evaluada mediante el Formulario de Evaluación Médica Ocupacional
        (FEMO) y registros de Talento Humano:
    </p>

    <table>
        <tbody>
            <tr>
                <th class="accent">Variable Sociodemográfica</th>
                <th class="accent">Categoría / Rango</th>
                <th class="accent">Cantidad (n)</th>
                <th class="accent">Porcentaje (%)</th>
            </tr>
            <tr>
                <td>Sexo</td>
                <td>Masculino</td>
                <td>{{ $totalEmployeesMale }}</td>
                <td>{{ number_format(($totalEmployeesMale / $totalEmployees) * 100, 2) }}%</td>
            </tr>
            <tr>
                <th>Sexo</th>
                <th>Femenino</th>
                <th>{{ $totalEmployeesFemale }}</th>
                <th>{{ number_format(($totalEmployeesFemale / $totalEmployees) * 100, 2) }}%</th>
            </tr>
            <tr>
                <td>Grupo Etario</td>
                <td>18 a 29 años</td>
                <td>
                    @php
                        $count = $company
                            ->employees()
                            ->whereNotNull('birthday')
                            ->whereBetween('birthday', [
                                now()->subYears(29)->toDateString(),
                                now()->subYears(18)->toDateString()
                            ])
                            ->count();
                    @endphp
                    {{ $count }}
                </td>
                <td>{{ number_format(($count / $totalEmployees) * 100, 2) }}%</td>
            </tr>
            <tr>
                <th>Grupo Etario</th>
                <th>30 a 44 años</th>
                <th>
                    @php
                        $count = $company
                            ->employees()
                            ->whereNotNull('birthday')
                            ->whereBetween('birthday', [
                                now()->subYears(44)->toDateString(),
                                now()->subYears(30)->toDateString()
                            ])
                            ->count();
                    @endphp
                    {{ $count }}
                </th>
                <th>{{ number_format(($count / $totalEmployees) * 100, 2) }}%</th>
            </tr>
            <tr>
                <td>Grupo Etario</td>
                <td>45 a 59 años</td>
                <td>
                    @php
                        $count = $company
                            ->employees()
                            ->whereNotNull('birthday')
                            ->whereBetween('birthday', [
                                now()->subYears(59)->toDateString(),
                                now()->subYears(45)->toDateString()
                            ])
                            ->count();
                    @endphp
                    {{ $count }}
                </td>
                <td>{{ number_format(($count / $totalEmployees) * 100, 2) }}%</td>
            </tr>
            <tr>
                <th>Grupo Etario</th>
                <th>60 años o más</th>
                <th>
                    @php
                        $count = $company
                            ->employees()
                            ->whereNotNull('birthday')
                            ->whereDate('birthday', '<=', now()->subYears(60)->toDateString())
                            ->count();
                    @endphp
                    {{ $count }}
                </th>
                <th>{{ number_format(($count / $totalEmployees) * 100, 2) }}%</th>
            </tr>
            @foreach ($company->workspaces()->orderBy('name')->get() as $workspace)
                @foreach ($workspace->positions()->orderBy('name')->get() as $position)
                    @php
                        $employeesInPositionCount = $position->employees()->count();
                    @endphp
                    <tr>
                        <td @class(['th' => !$loop->odd])>Área / Cargo</td>
                        <td @class(['th' => !$loop->odd])>{{ $workspace->name }} / {{ $position->name }}</td>
                        <td @class(['th' => !$loop->odd])>{{ $employeesInPositionCount }}</td>
                        <td @class(['th' => !$loop->odd])>{{ number_format(($employeesInPositionCount / $totalEmployees) * 100, 2) }}%</td>
                    </tr>
                @endforeach
            @endforeach
            <tr>
                <td>Grupos de Atención Prioritaria</td>
                <td>Embarazadas / Lactancia / Discapacidad / Enf. Catastrófica</td>
                <td>[n]</td>
                <td>[%]</td>
            </tr>
            <tr>
                <th>TOTAL POBLACIÓN ACTIVA</th>
                <th>Total trabajadores evaluados</th>
                <th>[N]</th>
                <th>100%</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">3. IDENTIFICACIÓN DE PELIGROS Y GRUPOS DE EXPOSICIÓN SIMILAR (GES)</th>
            </tr>
        </thead>
    </table>

    <p>
        Relación de puestos de trabajo según perfil de exposición a factores de riesgo ocupacional (Componentes 2 y 7
        SISAT):
    </p>

    <table>
        <tbody>
            <tr>
                <th class="accent">Código y Nombre del GES</th>
                <th class="accent">Áreas / Puestos Incluidos</th>
                <th class="accent">N° Trab.</th>
                <th class="accent">Factores de Riesgo Predominantes (Físico, Químico, Biológico, Ergonómico,
                    Psicosocial, Mecánico)</th>
            </tr>
            <tr>
                <td>GES-01: Administrativo</td>
                <td>Gerencia, Contabilidad, Talento Humano, Recepción</td>
                <td>[n]</td>
                <td>Ergonómico (pantallas de visualización, sedestación prolongada), Psicosocial (carga mental)</td>
            </tr>
            <tr>
                <th>GES-02: Operativo / Planta</th>
                <th>Producción, Bodega, Mantenimiento, Limpieza</th>
                <th>[n]</th>
                <th>Físico (ruido, vibración, temperatura), Mecánico (maquinaria, herramientas), Ergonómico (cargas)
                </th>
            </tr>
            <tr>
                <td>GES-03: Logística / Campo</td>
                <td>Conductores, Mensajería, Ventas externas</td>
                <td>[n]</td>
                <td>Mecánico (accidente vehicular), Físico (vibración cuerpo entero, radiación UV), Psicosocial</td>
            </tr>
            <tr>
                <th>GES-04: [Otro grupo específico]</th>
                <th>[Detallar puestos]</th>
                <th>[n]</th>
                <th>[Detallar factores de riesgo identificados en matriz IPER]</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">4. PERFIL EPIDEMIOLÓGICO Y MORBILIDAD GENERAL</th>
            </tr>
        </thead>
    </table>

    <h3>4.1. Cobertura de Evaluaciones Médicas Ocupacionales y Aptitud Laboral (FEMO)</h3>

    <table>
        <tbody>
            <tr>
                <th class="accent">Tipo de Evaluación Médica</th>
                <th class="accent">Programadas</th>
                <th class="accent">Ejecutadas (n)</th>
                <th class="accent">Cobertura (%)</th>
            </tr>
            <tr>
                <td>Evaluación de Inicio / Preocupacional</td>
                <td>[n]</td>
                <td>[n]</td>
                <td>[%]</td>
            </tr>
            <tr>
                <th>Evaluación Periódica Anual</th>
                <th>[n]</th>
                <th>[n]</th>
                <th>[%]</th>
            </tr>
            <tr>
                <td>Evaluación de Reintegro Laboral</td>
                <td>[n]</td>
                <td>[n]</td>
                <td>[%]</td>
            </tr>
            <tr>
                <th>Evaluación de Retiro / Salida</th>
                <th>[n]</th>
                <th>[n]</th>
                <th>[%]</th>
            </tr>
            <tr>
                <td>Evaluaciones Especiales (Vulnerables / Cambios de puesto)</td>
                <td>[n]</td>
                <td>[n]</td>
                <td>[%]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Concepto de Aptitud Médica Laboral (FEMO)</th>
                <th class="accent">Cantidad (n)</th>
                <th class="accent">Porcentaje (%)</th>
            </tr>
            <tr>
                <td>Apto sin restricciones</td>
                <td>[n]</td>
                <td>[%]</td>
            </tr>
            <tr>
                <th>Apto en observación</th>
                <th>[n]</th>
                <th>[%]</th>
            </tr>
            <tr>
                <td>Apto con limitaciones / restricciones laborales</td>
                <td>[n]</td>
                <td>[%]</td>
            </tr>
            <tr>
                <th>No apto</th>
                <th>[n]</th>
                <th>[%]</th>
            </tr>
        </tbody>
    </table>

    <h3>4.2. Principales Causas de Morbilidad Detectada (Clasificación CIE-10)</h3>

    <table>
        <tbody>
            <tr>
                <th class="accent">Orden</th>
                <th class="accent">Diagnóstico / Grupo Patológico (Código CIE-10)</th>
                <th class="accent">Origen Probable</th>
                <th class="accent">Casos (n)</th>
                <th class="accent">Prevalencia (%)</th>
            </tr>
            <tr>
                <td>1</td>
                <td>[Ej. Trastornos musculoesqueléticos / Dorsalgias (M54)]</td>
                <td>[Presuntivo Laboral]</td>
                <td>[n]</td>
                <td>[%]</td>
            </tr>
            <tr>
                <th>2</th>
                <th>[Ej. Trastornos metabólicos / Dislipidemias / Obesidad (E66–E78)]</th>
                <th>[Común]</th>
                <th>[n]</th>
                <th>[%]</th>
            </tr>
            <tr>
                <td>3</td>
                <td>[Ej. Hipertensión arterial esencial (I10)]</td>
                <td>[Común]</td>
                <td>[n]</td>
                <td>[%]</td>
            </tr>
            <tr>
                <th>4</th>
                <th>[Ej. Trastornos de la refracción y acomodación visual (H52)]</th>
                <th>[Común / Mixto]</th>
                <th>[n]</th>
                <th>[%]</th>
            </tr>
            <tr>
                <td>5</td>
                <td>[Ej. Enfermedades respiratorias agudas (J00–J06)]</td>
                <td>[Común]</td>
                <td>[n]</td>
                <td>[%]</td>
            </tr>
            <tr>
                <th>6</th>
                <th>[Ej. Trastornos de ansiedad / estrés laboral (F41 / Z56)]</th>
                <th>[Mixto]</th>
                <th>[n]</th>
                <th>[%]</th>
            </tr>
            <tr>
                <td>7</td>
                <td>[Otros diagnósticos relevantes]</td>
                <td>[Común / Laboral]</td>
                <td>[n]</td>
                <td>[%]</td>
            </tr>
        </tbody>
    </table>

    <h3>4.3. Resultados de Exámenes Paraclínicos, Inmunizaciones y Hábitos</h3>

    <table>
        <tbody>
            <tr>
                <th class="accent">Parámetro / Examen Complementario</th>
                <th class="accent">Total Evaluados</th>
                <th class="accent">Hallazgos Alterados (n)</th>
                <th class="accent">Observaciones Clínicas</th>
            </tr>
            <tr>
                <td>Audiometría tonal (GES expuesto a ruido)</td>
                <td>[n]</td>
                <td>[n]</td>
                <td>[Ej. Caída en frecuencias agudas / Hipoacusia]</td>
            </tr>
            <tr>
                <th>Espirometría (GES expuesto a polvo/químicos)</th>
                <th>[n]</th>
                <th>[n]</th>
                <th>[Ej. Patrón normal / restrictivo leve]</th>
            </tr>
            <tr>
                <td>Laboratorio clínico (Perfil lipídico, glucemia, biometría)</td>
                <td>[n]</td>
                <td>[n]</td>
                <td>[Ej. Hipercolesterolemia, prediabetes]</td>
            </tr>
            <tr>
                <th>Esquema de Inmunización (Tétanos, Hepatitis B, Influenza)</th>
                <th>[n]</th>
                <th>[n] incompletos</th>
                <th>[Programar refuerzos en campaña anual]</th>
            </tr>
            <tr>
                <td>Hábitos (Tabaco, Alcohol, Sedentarismo)</td>
                <td>[n]</td>
                <td>[n] sedentarios</td>
                <td>[Incluir en programa de estilos de vida saludable]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">5. INDICADORES DE ACCIDENTABILIDAD, ENFERMEDADES PROFESIONALES Y AUSENTISMO</th>
            </tr>
        </thead>
    </table>

    <p>
        Consolidado estadístico para reporte y seguimiento de siniestralidad laboral (Componentes 5 y 10 SISAT):
    </p>

    <table>
        <tbody>
            <tr>
                <th class="accent">Indicador de Gestión de Salud y Seguridad</th>
                <th class="accent">Fórmula / Criterio de Cálculo</th>
                <th class="accent">Resultado del Período</th>
            </tr>
            <tr>
                <td>Accidentes de Trabajo (AT) Reportados al IESS</td>
                <td>N° total de AT calificados o reportados en el período</td>
                <td>[n] accidentes</td>
            </tr>
            <tr>
                <th>Días Perdidos por Accidentes de Trabajo</th>
                <th>Total días de incapacidad temporal generados por AT</th>
                <th>[n] días</th>
            </tr>
            <tr>
                <td>Índice de Frecuencia (IF)</td>
                <td>(N° AT con baja × 200.000) / Total horas-hombre trabajadas</td>
                <td>[Valor IF]</td>
            </tr>
            <tr>
                <th>Índice de Gravedad (IG)</th>
                <th>(N° días perdidos × 200.000) / Total horas-hombre trabajadas</th>
                <th>[Valor IG]</th>
            </tr>
            <tr>
                <td>Enfermedades Profesionales (EP)</td>
                <td>N° casos calificados por IESS / N° casos presuntivos en estudio</td>
                <td>[n] calif. / [n] estudio</td>
            </tr>
            <tr>
                <th>Tasa de Ausentismo Médico General</th>
                <th>(Total horas ausencia por causa médica / Total horas programadas) × 100</th>
                <th>[%]</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">6. DIAGNÓSTICO DE INFRAESTRUCTURA Y CUMPLIMIENTO NORMATIVO SISAT</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Componente / Requisito SISAT</th>
                <th class="accent">Estado Actual</th>
                <th class="accent">Observaciones / Brechas Identificadas</th>
            </tr>
            <tr>
                <td>Infraestructura física (Tópico / Consultorio / Botiquines)</td>
                <td>[Cumple / Parcial / No cumple]</td>
                <td>[Detallar estado de equipamiento y habilitación ACESS]</td>
            </tr>
            <tr>
                <th>Talento humano en salud (Médico / Enfermería / Psicología)</th>
                <th>[Cumple / Parcial / No cumple]</th>
                <th>[Detallar carga horaria según Categoría SISAT]</th>
            </tr>
            <tr>
                <td>Vigilancia de la Salud (FEMO inicio, periódico, reintegro, retiro)</td>
                <td>[Cumple / Parcial / No cumple]</td>
                <td>[Porcentaje de cumplimiento y custodia confidencial]</td>
            </tr>
            <tr>
                <th>Programa de Prevención de Riesgos Psicosociales y Salud Mental</th>
                <th>[Cumple / Parcial / No cumple]</th>
                <th>[Aplicación de cuestionarios MDT y planes de intervención]</th>
            </tr>
            <tr>
                <td>Programa de Prevención Integral del Uso y Consumo de Drogas</td>
                <td>[Cumple / Parcial / No cumple]</td>
                <td>[Registro en plataforma SUT / MDT]</td>
            </tr>
            <tr>
                <th>Plan de Emergencias Médicas y Brigadas (Componente 6)</th>
                <th>[Cumple / Parcial / No cumple]</th>
                <th>[Manual SISAT-C6-MAN-001 y Plan APH/MEDEVAC]</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">7. CONCLUSIONES Y RECOMENDACIONES PARA EL PLAN ANUAL DE SALUD</th>
            </tr>
        </thead>
    </table>

    <p>
        1. Vigilancia Epidemiológica Prioritaria: [Ej. Implementar programa de vigilancia ergonómica, higiene postural y
        pausas activas dirigido al GES-02 debido a la prevalencia de trastornos musculoesqueléticos].
    </p>

    <p>
        2. Prevención de Enfermedades Crónicas No Transmisibles: [Ej. Ejecutar campañas trimestrales de control de
        presión arterial, nutrición saludable y actividad física para el personal con sobrepeso, dislipidemia o
        hipertensión].
    </p>

    <p>
        3. Gestión de Aptitud y Restricciones Laborales: [Ej. Realizar seguimiento médico trimestral a los trabajadores
        catalogados como 'Apto en observación' y verificar el cumplimiento de reubicaciones o adaptaciones de puesto].
    </p>

    <p>
        4. Cumplimiento Documental SISAT: [Ej. Completar las evaluaciones médicas periódicas pendientes y mantener
        actualizado el archivo clínico confidencial conforme al Acuerdo Ministerial MSP Nro. 00004-2026].
    </p>

    <table>
        <thead>
            <tr>
                <th class="accent">8. FIRMAS DE ELABORACIÓN Y APROBACIÓN</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">ELABORADO POR (MÉDICO OCUPACIONAL)</th>
                <th class="accent">REVISADO Y APROBADO POR (REPRESENTANTE LEGAL / GERENCIA)</th>
            </tr>
            <tr>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Nombre: [Nombre del Médico Ocupacional]</p>
                    </div>
                    C.I.: [Número de cédula]<br>Registro ACESS / Senescyt: [Número]
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Nombre: [Nombre del Representante Legal]</p>
                    </div>
                    Cargo: [Gerente General / Representante Legal]<br>Fecha de aprobación: [DD/MM/AAAA]
                </td>
            </tr>
        </tbody>
    </table>

    <p class="note">

    </p>
</body>

</html>