@php
    /**
     * @var App\Models\Company $company
     * @var App\Models\SisatModule $module
     * @var App\Models\SisatActivity $activity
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
            sistemas integrados de gestión.
        </li>
        <li>
            <b>Procesos Operativos / Agregadores de Valor</b>: Producción, manufactura, extracción, construcción,
            logística, prestación directa de servicios (donde se concentra la mayor carga de exposición ocupacional).
        </li>
        <li>
            <b>Procesos de Apoyo / Soporte</b>: Mantenimiento mecánico/eléctrico, limpieza, bodega, transporte,
            seguridad física, servicios de alimentación.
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

    <h3>Fase 3: Caracterización de Métodos de Trabajo y Verificación en Sitio (Art. 29)</h3>

    <p>
        El Técnico SST en conjunto con el Médico Ocupacional realizan recorridos técnicos por cada puesto (ejerciendo el
        libre ingreso garantizado en el Art. 29.1) para levantar la Ficha Técnica de Proceso y Método de Trabajo (Anexo
        1), documentando:
    </p>

    <ul>
        <li>
            <b>Infraestructura y Tecnología</b>: Equipos estáticos/móviles, herramientas manuales/eléctricas, vehículos
            y sistemas de control existentes.
        </li>
        <li>
            <b>Insumos y Sustancias</b>: Materias primas, productos intermedios, residuos y fichas de datos de seguridad
            (FDS/MSDS) de sustancias químicas (Art. 29.2).
        </li>
        <li>
            <b>Método Operativo y Organización</b>: Secuencia real de ejecución paso a paso, posturas forzadas,
            manipulación manual de cargas, movimientos repetitivos, turnos, pausas y ritmo de trabajo.
        </li>
        <li>
            <b>Agentes de Exposición (Art. 3.5)</b>: Identificación de agentes físicos (ruido, vibración, temperatura,
            radiación), químicos, biológicos, ergonómicos y psicosociales asociados a cada paso.
        </li>
    </ul>

    <h3>Fase 4: Diagramación de Flujo y Validación Transdisciplinaria</h3>

    <p>
        Se elabora el diagrama de flujo (flujograma) de cada proceso incorporando entradas, transformaciones, salidas y
        puntos críticos de exposición. El Médico Ocupacional valida la correspondencia entre el método de trabajo
        observado y:
    </p>

    <ul>
        <li>
            <b>Conformación de GES (Comp. 2.3.b)</b>: Agrupación de puestos con perfil homogéneo de riesgo para
            vigilancia epidemiológica.
        </li>
        <li>
            <b>Matriz de Exámenes Ocupacionales (Comp. 2.2.a)</b>: Selección de pruebas clínicas y paraclínicas
            específicas para evaluaciones pre-ocupacionales, periódicas, de reintegro y de retiro.
        </li>
        <li>
            <b>Método Operativo y Organización</b>: Secuencia real de ejecución paso a paso, posturas forzadas,
            manipulación manual de cargas, movimientos repetitivos, turnos, pausas y ritmo de trabajo.
        </li>
        <li>
            <b>Criterios de Aptitud y Adaptación (Art. 11.9)</b>: Restricciones médicas para puestos sensibles
            (embarazo, lactancia, discapacidad o patologías preexistentes).
        </li>
    </ul>

    <h3>Fase 5: Revisión, Actualización y Gestión del Cambio (Comp. 1.f)</h3>

    <p>
        El mapeo de procesos y métodos de trabajo se revisará como mínimo una (1) vez al año durante el primer
        trimestre, y de forma extraordinaria e inmediata cada vez que ocurra:
    </p>

    <ul>
        <li>
            Inicio de nuevas actividades económicas o apertura de frentes de trabajo.
        </li>
        <li>
            Adquisición o modificación de maquinaria, equipos, herramientas o materias primas.
        </li>
        <li>
            Cambios en los procedimientos operativos, turnos o redistribución de puestos de trabajo.
        </li>
        <li>
            Ocurrencia de un accidente de trabajo grave, evento centinela (Art. 3.14) o diagnóstico de enfermedad
            profesional.
        </li>
    </ul>

    <table>
        <thead>
            <tr>
                <th class="accent">
                    6. REGISTROS AUDITABLES Y CONFIDENCIALIDAD (ARTS. 29.2 Y 45)
                </th>
            </tr>
        </thead>
    </table>

    <ul>
        <li>
            <b>Custodia de Evidencias</b>: Archivo digital y físico en la Carpeta 01 (Orientación y Planificación) del
            SISAT, disponible para inspecciones del Ministerio de Salud Pública (ACESS) y del ente rector del trabajo.
        </li>
        <li>
            <b>Resguardo de Información Reservada</b>: En caso de que los métodos de trabajo, fórmulas o sustancias
            utilizadas tengan carácter de secreto industrial o información reservada de la empresa, los profesionales de
            la salud y el técnico SST garantizarán su estricta confidencialidad conforme al Artículo 29.2 del Acuerdo
            Ministerial Nro. 00004-2026.
        </li>
    </ul>

    <table>
        <thead>
            <tr>
                <th class="accent" colspan="3">
                    7. APROBACIÓN Y CONTROL DE CAMBIOS
                </th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th style="width: 33%;">
                    ELABORADO POR (Líder Técnico):
                </th>
                <th style="width: 33%;">
                    REVISADO POR (Apoyo Salud):
                </th>
                <th style="width: 33%;">
                    APROBADO POR (Empleador):
                </th>
            </tr>
            <tr>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Firma o Huella</p>
                    </div>
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Firma o Huella</p>
                    </div>
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Firma o Huella</p>
                    </div>
                </td>
            </tr>
            <tr>
                <td>
                    Nombre: [Nombre técnico SST]<br>
                    Cargo: [Monitor técnico]<br>
                    Registro: [Nro Registro]<br>
                </td>
                <td>
                    Nombre: [Nombre técnico SST]<br>
                    Cargo: [Monitor técnico]<br>
                    Registro: [Nro Registro]<br>
                </td>
                <td>
                    Nombre: [Nombre técnico SST]<br>
                    Cargo: [Monitor técnico]<br>
                    Registro: [Nro Registro]<br>
                </td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent" colspan="4">
                    ANEXO 1. FICHA TÉCNICA DE CARACTERIZACIÓN DE PROCESO Y MÉTODO DE TRABAJO (COMP. 1.A)
                </th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th style="width: 25%;">
                    Código Proceso:
                </th>
                <td style="width: 25%;">
                    [Código Proceso]
                </td>
                <th style="width: 25%;">
                    Tipo Proceso:
                </th>
                <td style="width: 25%;">
                    [ ] Estratégico [ ] Operativo [ ] Apoyo
                </td>
            </tr>
            <tr>
                <th style="width: 25%;">
                    Nombre del Proceso:
                </th>
                <td style="width: 25%;">
                    [Nombre del proceso]
                </td>
                <th style="width: 25%;">
                    Área / Centro Trabajo:
                </th>
                <td style="width: 25%;">
                    [Ubicación física]
                </td>
            </tr>
            <tr>
                <th style="width: 25%;">
                    Responsable Área:
                </th>
                <td style="width: 25%;">
                    [Cargo / Nombre]
                </td>
                <th style="width: 25%;">
                    N° Trabajadores Expuestos:
                </th>
                <td style="width: 25%;">
                    [H: __ | M: __ | Total: __]
                </td>
            </tr>
            <tr>
                <th style="width: 25%;">
                    Jornada y Turnos:
                </th>
                <td style="width: 25%;">
                    [Ej. 08h00-17h00 / Rotativo]
                </td>
                <th style="width: 25%;">
                    GES Asignado:
                </th>
                <td style="width: 25%;">
                    [Código GES-01]
                </td>
            </tr>
            <tr>
                <td colspan="4">
                    <h3>OBJETIVO Y ALCANCE DEL PROCESO:</h3>
                    <p>
                        [Describir brevemente qué transforma el proceso, desde qué actividad inicia hasta qué
                        producto/servicio entrega]
                    </p>
                </td>
            </tr>
            <tr>
                <td colspan="4">
                    <h3>ENTRADAS (Materias primas, insumos, sustancias químicas con FDS, energía):</h3>
                    <p>
                        [Detallar materiales, químicos utilizados, concentraciones y estado físico]
                    </p>
                </td>
            </tr>
            <tr>
                <td colspan="4">
                    <h3>MAQUINARIA, EQUIPOS Y HERRAMIENTAS UTILIZADAS:</h3>
                    <p>
                        [Listar máquinas, equipos móviles, herramientas manuales o de poder]
                    </p>
                </td>
            </tr>
            <tr>
                <td colspan="4">
                    <h3>DESCRIPCIÓN SECUENCIAL DEL MÉTODO DE TRABAJO (Paso a paso, posturas, cargas, ritmo):</h3>
                    <ol>
                        <li>
                            [Paso 1 - Rutinario/No rutinario - Duración]
                        </li>
                        <li>
                            [Paso 2 - Posturas / Manipulación de cargas]
                        </li>
                        <li>
                            [Paso 3 - Interacción con agentes de exposición]
                        </li>
                    </ol>
                </td>
            </tr>
            <tr>
                <td colspan="4">
                    <h3>CONTROLES EXISTENTES (Ingeniería, Administrativos, EPP) Y OBSERVACIONES MÉDICAS:</h3>
                    <p>
                        [Sistemas de extracción, guardas, rotación de puestos, EPP específico, restricciones médicas
                        aplicables]
                    </p>
                </td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent" colspan="7">
                    ANEXO 2. MATRIZ DE VINCULACIÓN: TAREA - MÉTODO - EXPOSICIÓN - VIGILANCIA MÉDICA
                </th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="7">
                    Esta matriz consolida el análisis transdisciplinario entre el Técnico SST y el Médico Ocupacional
                    para alimentar directamente la Matriz IPER (Comp. 2.1.a), los Grupos de Exposición Similar (Comp.
                    2.3.b) y la Matriz de Exámenes Ocupacionales (Comp. 2.2.a).
                </td>
            </tr>
            <tr>
                <th style="width: calc(100% / 7);">
                    Proceso / Puesto
                </th>
                <th style="width: calc(100% / 7);">
                    Tarea / Método de Trabajo
                </th>
                <th style="width: calc(100% / 7);">
                    Tipo Tarea (R / NR)
                </th>
                <th style="width: calc(100% / 7);">
                    Agentes de Exposición (Fís, Quím, Bio, Erg, Psi)
                </th>
                <th style="width: calc(100% / 7);">
                    Tiempo / Frecuencia Exposición
                </th>
                <th style="width: calc(100% / 7);">
                    Código GES
                </th>
                <th style="width: calc(100% / 7);">
                    Exámenes / Vigilancia Médica (Comp. 2.2.a)
                </th>
            </tr>
            @foreach (range(1, 7) as $i)
                <tr>
                    @foreach (range(1, 7) as $i)
                        <td style="height: 20px;"></td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="note">
        NOTA DE CONFIDENCIALIDAD LEGAL: De conformidad con la Ley Orgánica de Protección de Datos Personales y el
        Acuerdo Ministerial MSP-00004-2026, este certificado constituye el único documento entregable al empleador
        para
        el expediente de Talento Humano y SUT. La Historia Clínica Ocupacional completa y resultados paraclínicos
        permanecen bajo custodia exclusiva del Médico Ocupacional.
    </p>
</body>

</html>