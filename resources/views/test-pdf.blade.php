@php
    /**
     * @var App\Models\Employee $employee
     * @var App\Enums\EvaluationType $evaluationType
     * @var App\Enums\WorkAptitude $workAptitude
     * @var int $numberCertificate
     * @var string $restrictions
     */
    $employee = App\Models\Employee::find(1);
    $evaluationType = App\Enums\EvaluationType::INCOME;
    $workAptitude = App\Enums\WorkAptitude::FIT;
    $numberCertificate = 12345;
    $restrictions = "Sin restricciones";
@endphp

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        * {
            font-family: sans-serif;
            font-size: 8.5pt;
        }

        th {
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
                    <p style="text-align: center; font-weight: bold;">
                        CERTIFICADO DE EVALUACIÓN MÉDICA OCUPACIONAL
                    </p>
                    <p style="text-align: center; font-size: 8pt; color: gray;">
                        SISTEMA DE INFORMACIÓN DE SALUD EN EL TRABAJO (SISAT) - MSP / SUT
                        PROCEDIMIENTO TÉCNICO DE MAPEO DE PROCESOS DE LA ACTIVIDAD LABORAL Y MÉTODOS DE TRABAJO
                    </p>
                </td>
                <th style="width: 25%;">
                    Codigo: SSO-MED-{{ $numberCertificate }}<br>
                    Version: 01-2026
                </th>
            </tr>
            <tr>
                <th>
                    Fecha: {{ now()->format('d') }} / {{ now()->format('M') }} / {{ now()->format('Y') }}<br>
                    N Cert.: {{ $numberCertificate }}
                </th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">
                    1. OBJETIVO
                </th>
            </tr>
        </thead>
    </table>

    <p>
        Establecer la metodología sistemática, estandarizada y transdisciplinaria para identificar, levantar, diagramar
        y caracterizar los procesos de la actividad laboral y los métodos de trabajo (procedimientos operativos) en
        [Nombre de la Empresa], con el fin de vincular las tareas ejecutadas con los agentes de exposición ocupacional,
        conformar los Grupos de Exposición Similar (GES) y orientar la vigilancia de la salud en el trabajo conforme al
        Componente 1.a del Acuerdo Ministerial Nro. 00004-2026.
    </p>

    <table>
        <thead>
            <tr>
                <th class="accent">
                    2. ALCANCE Y ÁMBITO DE APLICACIÓN
                </th>
            </tr>
        </thead>
    </table>

    <p>
        Establecer la metodología sistemática, estandarizada y transdisciplinaria para identificar, levantar, diagramar
        y caracterizar los procesos de la actividad laboral y los métodos de trabajo (procedimientos operativos) en
        [Nombre de la Empresa], con el fin de vincular las tareas ejecutadas con los agentes de exposición ocupacional,
        conformar los Grupos de Exposición Similar (GES) y orientar la vigilancia de la salud en el trabajo conforme al
        Componente 1.a del Acuerdo Ministerial Nro. 00004-2026.
    </p>

    <table>
        <thead>
            <tr>
                <th class="accent">
                    3. BASE LEGAL Y DEFINICIONES CLAVE
                </th>
            </tr>
        </thead>
    </table>

    <ul>
        <li>
            <b>Normativa Supranacional:</b> Instrumento Andino de Seguridad y Salud en el Trabajo (Decisión 584) y su
            Reglamento (Resolución 957).
        </li>
        <li>
            <b>Normativa Nacional:</b> Decreto Ejecutivo Nro. 255 (Reglamento de Seguridad y Salud en el Trabajo) y
            Código del Trabajo (Arts. 410 y 430).
        </li>
        <li>
            <b>Acuerdo Ministerial Nro. 00004-2026:</b> Reglamento de los Servicios Integrales de Salud en el Trabajo
            (SISAT): Art. 3 (Definiciones), Art. 5 (Enfoque Sistémico), Art. 6 (Transdisciplina), Art. 15 Tabla 1
            (Componente 1.a y 1.f), Art. 16 Tabla 2 (Implementación por categoría) y Art. 29 (Verificación de
            condiciones de trabajo).
        </li>
    </ul>

    <h3>3.1 Definiciones Operativas (Art. 3 del A.M. 00004-2026)</h3>

    <ul>
        <li>
            <b>Actividad económica (Art. 3.2):</b> Combinación de recursos (equipos, mano de obra, técnicas de
            fabricación e insumos) para la producción de bienes o servicios.
        </li>
        <li>
            <b>Condiciones de trabajo (Art. 3.5):</b> Agentes o factores de riesgo que influyen significativamente en la
            generación de riesgos para la seguridad y salud: instalaciones/máquinas/herramientas, agentes
            biológicos/físicos/químicos, procedimientos de utilización de dichos agentes, y organización/ordenamiento de
            labores incluidos factores ergonómicos y psicosociales.
        </li>
        <li>
            <b>Grupos de Exposición Similar - GES (Art. 3.16):</b> Conjunto de trabajadores que comparten un mismo
            perfil de exposición hacia un agente o conjunto de agentes de riesgo.
        </li>
        <li>
            <b>Método de trabajo:</b> Secuencia estructurada de pasos, técnicas, posturas, ritmos, herramientas y
            sustancias empleadas por un trabajador para ejecutar una tarea específica.
        </li>
    </ul>

    <table>
        <thead>
            <tr>
                <th class="accent">
                    4. RESPONSABILIDADES (ARTICULACIÓN TRANSDISCIPLINARIA - TABLA 1)
                </th>
            </tr>
        </thead>
    </table>

    <p>
        De acuerdo con la Tabla 1 del Artículo 15 del Acuerdo Ministerial Nro. 00004-2026, la ejecución del Componente
        1.a responde al principio de transdisciplina:
    </p>

    <table>
        <thead>
            <tr>
                <th class="accent">Actor / Rol</th>
                <th class="accent">Rol Tabla 1</th>
                <th class="accent">Responsabilidades Específicas</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th>Monitor o Técnico de Seguridad e Higiene del Trabajo</th>
                <td>RESPONSABLE LÍDER</td>
                <td>
                    <ul>
                        <li>
                            Liderar el levantamiento técnico de procesos, subprocesos, tareas y métodos de trabajo.
                        </li>
                        <li>
                            Elaborar los flujogramas operativos y fichas de descripción de procesos (Anexo 1).
                        </li>
                        <li>
                            Identificar maquinarias, herramientas, sustancias químicas y condiciones locativas.
                        </li>
                        <li>
                            Actualizar el mapeo ante cambios tecnológicos o inicio de nuevas actividades (Comp. 1.f).
                        </li>
                    </ul>
                </td>
            </tr>
            <tr>
                <th>Empleador / Gerencia / Jefes de Área</th>
                <td>FACILITADOR Y APROBADOR</td>
                <td>
                    <ul>
                        <li>
                            Garantizar el acceso irrestricto del equipo técnico y de salud a todas las áreas e
                            información operativa (Art. 29).
                        </li>
                        <li>
                            Proveer los recursos necesarios (Art. 11.4) y aprobar el mapa de procesos institucional.
                        </li>
                    </ul>
                </td>
            </tr>
            <tr>
                <th>Trabajadores y Comité / Delegado SST</th>
                <td>PARTICIPACIÓN ACTIVA</td>
                <td>
                    <ul>
                        <li>
                            Validar en campo la secuencia real de las tareas ejecutadas frente al procedimiento escrito
                            (Art. 7 y Art. 12.2).
                        </li>
                        <li>
                            Reportar variaciones operativas, esfuerzos adicionales o exposición a agentes no declarados.
                        </li>
                    </ul>
                </td>
            </tr>
        </tbody>
    </table>


    <table>
        <thead>
            <tr>
                <th class="accent">
                    5. DESARROLLO METODOLÓGICO DEL PROCEDIMIENTO (5 FASES)
                </th>
            </tr>
        </thead>
    </table>

    <h3>Fase 1: Clasificación de Macroprocesos Institucionales</h3>

    <p>
        El Técnico SST y los Jefes de Área inventarían los procesos del centro de trabajo clasificándolos en tres
        niveles:
    </p>

    <ol>
        <li>
            <b>Procesos Estratégicos / Gobernantes</b>: Planeación gerencial, gestión administrativa, talento humano,
            sistemas
            integrados de gestión.
        </li>
        <li>
            <b>Procesos Operativos / Agregadores de Valor</b>: Producción, manufactura, extracción, construcción,
            logística,
            prestación directa de servicios (donde se concentra la mayor carga de exposición ocupacional).
        </li>
        <li>
            <b>Procesos de Apoyo / Soporte</b>: Mantenimiento mecánico/eléctrico, limpieza, bodega, transporte,
            seguridad
            física, servicios de alimentación.
        </li>
    </ol>

    <h3>Fase 2: Desglose de Subprocesos, Actividades y Tareas</h3>

    <p>
        Por cada proceso identificado se desagrega su flujo operativo hasta llegar al nivel de tarea elemental,
        diferenciando obligatoriamente:
    </p>

    <ul>
        <li>
            <b>Tareas Rutinarias</b>: Aquellas que se ejecutan diariamente o de forma cíclica dentro de la jornada
            ordinaria.
        </li>
        <li>
            <b>Tareas No Rutinarias</b>: Arranques/paradas de planta, mantenimientos correctivos, limpieza de tanques,
            emergencias, trabajos en alturas/espacios confinados o tareas esporádicas.
        </li>
    </ul>

    <p class="note">
        NOTA DE CONFIDENCIALIDAD LEGAL: De conformidad con la Ley Orgánica de Protección de Datos Personales y el
        Acuerdo Ministerial MSP-00004-2026, este certificado constituye el único documento entregable al empleador
        para
        el expediente de Talento Humano y SUT. La Historia Clínica Ocupacional completa y resultados paraclínicos
        permanecen bajo custodia exclusiva del Médico Ocupacional.
    </p>
</body>

</html>