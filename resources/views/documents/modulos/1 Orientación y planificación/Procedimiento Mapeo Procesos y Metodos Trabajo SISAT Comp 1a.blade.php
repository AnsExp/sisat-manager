<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PROCEDIMIENTO TÉCNICO DE MAPEO DE PROCESOS DE LA ACTIVIDAD LABORAL Y MÉTODOS DE TRABAJO</title>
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
                    <p style="text-align: center; font-weight: bold;">PROCEDIMIENTO TÉCNICO DE MAPEO DE PROCESOS DE LA ACTIVIDAD LABORAL Y MÉTODOS DE TRABAJO</p>
                    <p style="text-align: center; font-size: 8pt; color: gray;">SISTEMA INTEGRAL DE SALUD EN EL TRABAJO (SISAT)<br>Acuerdo Ministerial Nro. 00004-2026 | Art. 15 (Comp. 1.a) y Art. 16</p>
                </td>
                <th style="width: 25%;">Código: SISAT-PR-01-1A<br>Versión / Fecha: V1.0 | [DD/MM/AAAA]</th>
            </tr>
            <tr>
                <th>Categoría SISAT: [Cat. II / III / IV / V]</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">1. OBJETIVO</th>
            </tr>
        </thead>
    </table>

    <p>
        Establecer la metodología sistemática, estandarizada y transdisciplinaria para identificar, levantar, diagramar y caracterizar los procesos de la actividad laboral y los métodos de trabajo (procedimientos operativos) en [Nombre de la Empresa], con el fin de vincular las tareas ejecutadas con los agentes de exposición ocupacional, conformar los Grupos de Exposición Similar (GES) y orientar la vigilancia de la salud en el trabajo conforme al Componente 1.a del Acuerdo Ministerial Nro. 00004-2026.
    </p>

    <table>
        <thead>
            <tr>
                <th class="accent">2. ALCANCE Y ÁMBITO DE APLICACIÓN</th>
            </tr>
        </thead>
    </table>

    <p>
        El presente procedimiento es de cumplimiento obligatorio en todos los lugares y/o centros de trabajo (incluyendo modalidades presenciales, operativas en campo y teletrabajo, Art. 3.18) de [Nombre de la Empresa], abarcando a todo el personal propio, contratistas, servicios complementarios y grupos prioritarios o en condición de vulnerabilidad.
    </p>

    <p>
        Conforme a la Tabla 2 (Artículo 16) del Acuerdo Ministerial Nro. 00004-2026, este instrumento es exigible para empresas clasificadas en Categoría II (25 a 49 trabajadores de riesgo medio), Categoría III (50 a 99 trabajadores, o menos de 50 trabajadores en actividades de Alto Riesgo), Categoría IV (100 a 199 trabajadores) y Categoría V (200 trabajadores en adelante).
    </p>

    <table>
        <thead>
            <tr>
                <th class="accent">3. BASE LEGAL Y DEFINICIONES CLAVE</th>
            </tr>
        </thead>
    </table>

    <ul>
        <li>
            <b>Normativa Supranacional:</b> Instrumento Andino de Seguridad y Salud en el Trabajo (Decisión 584) y su Reglamento (Resolución 957).
        </li>
        <li>
            <b>Normativa Nacional:</b> Decreto Ejecutivo Nro. 255 (Reglamento de Seguridad y Salud en el Trabajo) y Código del Trabajo (Arts. 410 y 430).
        </li>
        <li>
            <b>Acuerdo Ministerial Nro. 00004-2026:</b> Reglamento de los Servicios Integrales de Salud en el Trabajo (SISAT): Art. 3 (Definiciones), Art. 5 (Enfoque Sistémico), Art. 6 (Transdisciplina), Art. 15 Tabla 1 (Componente 1.a y 1.f), Art. 16 Tabla 2 (Implementación por categoría) y Art. 29 (Verificación de condiciones de trabajo).
        </li>
    </ul>

    <h3>3.1 Definiciones Operativas (Art. 3 del A.M. 00004-2026)</h3>

    <ul>
        <li>
            <b>Actividad económica (Art. 3.2):</b> Combinación de recursos (equipos, mano de obra, técnicas de fabricación e insumos) para la producción de bienes o servicios.
        </li>
        <li>
            <b>Condiciones de trabajo (Art. 3.5):</b> Agentes o factores de riesgo que influyen significativamente en la generación de riesgos para la seguridad y salud: instalaciones/máquinas/herramientas, agentes biológicos/físicos/químicos, procedimientos de utilización de dichos agentes, y organización/ordenamiento de labores incluidos factores ergonómicos y psicosociales.
        </li>
        <li>
            <b>Grupos de Exposición Similar - GES (Art. 3.16):</b> Conjunto de trabajadores que comparten un mismo perfil de exposición hacia un agente o conjunto de agentes de riesgo.
        </li>
        <li>
            <b>Método de trabajo:</b> Secuencia estructurada de pasos, técnicas, posturas, ritmos, herramientas y sustancias empleadas por un trabajador para ejecutar una tarea específica.
        </li>
    </ul>

    <table>
        <thead>
            <tr>
                <th class="accent">4. RESPONSABILIDADES (ARTICULACIÓN TRANSDISCIPLINARIA - TABLA 1)</th>
            </tr>
        </thead>
    </table>

    <p>
        De acuerdo con la Tabla 1 del Artículo 15 del Acuerdo Ministerial Nro. 00004-2026, la ejecución del Componente 1.a responde al principio de transdisciplina:
    </p>

    <table>
        <tbody>
            <tr>
                <th class="accent">Actor / Rol</th>
                <th class="accent">Rol Tabla 1</th>
                <th class="accent">Responsabilidades Específicas en el Mapeo</th>
            </tr>
            <tr>
                <th>Monitor o Técnico de Seguridad e Higiene del Trabajo</th>
                <th>RESPONSABLE LÍDER</th>
                <td>
                    <ul>
                        <li>
                            Liderar el levantamiento técnico de procesos, subprocesos, tareas y métodos de trabajo.<br>• Elaborar los flujogramas operativos y fichas de descripción de procesos (Anexo 1).<br>• Identificar maquinarias, herramientas, sustancias químicas y condiciones locativas.<br>• Actualizar el mapeo ante cambios tecnológicos o inicio de nuevas actividades (Comp. 1.f).
                        </li>
                    </ul>
                </td>
            </tr>
            <tr>
                <th>Profesionales de la Salud del SISAT (Médico / Enfermería / Psicología)</th>
                <th>APOYO TÉCNICO DIRECTO</th>
                <td>
                    <ul>
                        <li>
                            Participar en las inspecciones de puestos de trabajo ejerciendo su derecho de libre ingreso y acceso a información sobre métodos y sustancias (Art. 29.1 y 29.2).<br>• Analizar la exigencia física, biomecánica, sensorial y mental de cada método de trabajo.<br>• Definir los Grupos de Exposición Similar (GES) y vincular los perfiles de exposición con la Matriz de Exámenes Ocupacionales (Comp. 2.2.a y 2.3.b).
                        </li>
                    </ul>
                </td>
            </tr>
            <tr>
                <th>Empleador / Gerencia / Jefes de Área</th>
                <th>FACILITADOR Y APROBADOR</th>
                <td>
                    <ul>
                        <li>
                            Garantizar el acceso irrestricto del equipo técnico y de salud a todas las áreas e información operativa (Art. 29).<br>• Proveer los recursos necesarios (Art. 11.4) y aprobar el mapa de procesos institucional.
                        </li>
                    </ul>
                </td>
            </tr>
            <tr>
                <th>Trabajadores y Comité / Delegado SST</th>
                <th>PARTICIPACIÓN ACTIVA</th>
                <td>
                    <ul>
                        <li>
                            Validar en campo la secuencia real de las tareas ejecutadas frente al procedimiento escrito (Art. 7 y Art. 12.2).<br>• Reportar variaciones operativas, esfuerzos adicionales o exposición a agentes no declarados.
                        </li>
                    </ul>
                </td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">5. DESARROLLO METODOLÓGICO DEL PROCEDIMIENTO (5 FASES)</th>
            </tr>
        </thead>
    </table>

    <h3>Fase 1: Clasificación de Macroprocesos Institucionales</h3>

    <p>
        El Técnico SST y los Jefes de Área inventarían los procesos del centro de trabajo clasificándolos en tres niveles:
    </p>

    <ol>
        <li>
            <b>Procesos Estratégicos / Gobernantes:</b> Planeación gerencial, gestión administrativa, talento humano, sistemas integrados de gestión.
        </li>
        <li>
            <b>Procesos Operativos / Agregadores de Valor:</b> Producción, manufactura, extracción, construcción, logística, prestación directa de servicios (donde se concentra la mayor carga de exposición ocupacional).
        </li>
        <li>
            <b>Procesos de Apoyo / Soporte:</b> Mantenimiento mecánico/eléctrico, limpieza, bodega, transporte, seguridad física, servicios de alimentación.
        </li>
    </ol>

    <h3>Fase 2: Desglose de Subprocesos, Actividades y Tareas</h3>

    <p>
        Por cada proceso identificado se desagrega su flujo operativo hasta llegar al nivel de tarea elemental, diferenciando obligatoriamente:
    </p>

    <ul>
        <li>
            <b>Tareas Rutinarias:</b> Aquellas que se ejecutan diariamente o de forma cíclica dentro de la jornada ordinaria.
        </li>
        <li>
            <b>Tareas No Rutinarias:</b> Arranques/paradas de planta, mantenimientos correctivos, limpieza de tanques, emergencias, trabajos en alturas/espacios confinados o tareas esporádicas.
        </li>
    </ul>

    <h3>Fase 3: Caracterización de Métodos de Trabajo y Verificación en Sitio (Art. 29)</h3>

    <p>
        El Técnico SST en conjunto con el Médico Ocupacional realizan recorridos técnicos por cada puesto (ejerciendo el libre ingreso garantizado en el Art. 29.1) para levantar la Ficha Técnica de Proceso y Método de Trabajo (Anexo 1), documentando:
    </p>

    <ul>
        <li>
            <b>Infraestructura y Tecnología:</b> Equipos estáticos/móviles, herramientas manuales/eléctricas, vehículos y sistemas de control existentes.
        </li>
        <li>
            <b>Insumos y Sustancias:</b> Materias primas, productos intermedios, residuos y fichas de datos de seguridad (FDS/MSDS) de sustancias químicas (Art. 29.2).
        </li>
        <li>
            <b>Método Operativo y Organización:</b> Secuencia real de ejecución paso a paso, posturas forzadas, manipulación manual de cargas, movimientos repetitivos, turnos, pausas y ritmo de trabajo.
        </li>
        <li>
            <b>Agentes de Exposición (Art. 3.5):</b> Identificación de agentes físicos (ruido, vibración, temperatura, radiación), químicos, biológicos, ergonómicos y psicosociales asociados a cada paso.
        </li>
    </ul>

    <h3>Fase 4: Diagramación de Flujo y Validación Transdisciplinaria</h3>

    <p>
        Se elabora el diagrama de flujo (flujograma) de cada proceso incorporando entradas, transformaciones, salidas y puntos críticos de exposición. El Médico Ocupacional valida la correspondencia entre el método de trabajo observado y:
    </p>

    <ul>
        <li>
            <b>Conformación de GES (Comp. 2.3.b):</b> Agrupación de puestos con perfil homogéneo de riesgo para vigilancia epidemiológica.
        </li>
        <li>
            <b>Matriz de Exámenes Ocupacionales (Comp. 2.2.a):</b> Selección de pruebas clínicas y paraclínicas específicas para evaluaciones pre-ocupacionales, periódicas, de reintegro y de retiro.
        </li>
        <li>
            <b>Criterios de Aptitud y Adaptación (Art. 11.9):</b> Restricciones médicas para puestos sensibles (embarazo, lactancia, discapacidad o patologías preexistentes).
        </li>
    </ul>

    <h3>Fase 5: Revisión, Actualización y Gestión del Cambio (Comp. 1.f)</h3>

    <p>
        El mapeo de procesos y métodos de trabajo se revisará como mínimo una (1) vez al año durante el primer trimestre, y de forma extraordinaria e inmediata cada vez que ocurra:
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
            Ocurrencia de un accidente de trabajo grave, evento centinela (Art. 3.14) o diagnóstico de enfermedad profesional.
        </li>
    </ul>

    <table>
        <thead>
            <tr>
                <th class="accent">6. REGISTROS AUDITABLES Y CONFIDENCIALIDAD (ARTS. 29.2 Y 45)</th>
            </tr>
        </thead>
    </table>

    <ul>
        <li>
            <b>Custodia de Evidencias:</b> Archivo digital y físico en la Carpeta 01 (Orientación y Planificación) del SISAT, disponible para inspecciones del Ministerio de Salud Pública (ACESS) y del ente rector del trabajo.
        </li>
        <li>
            <b>Resguardo de Información Reservada:</b> En caso de que los métodos de trabajo, fórmulas o sustancias utilizadas tengan carácter de secreto industrial o información reservada de la empresa, los profesionales de la salud y el técnico SST garantizarán su estricta confidencialidad conforme al Artículo 29.2 del Acuerdo Ministerial Nro. 00004-2026.
        </li>
    </ul>

    <table>
        <thead>
            <tr>
                <th class="accent">7. APROBACIÓN Y CONTROL DE CAMBIOS</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>ELABORADO POR (Líder Técnico):</th>
                <th>REVISADO POR (Apoyo Salud):</th>
                <th>APROBADO POR (Empleador):</th>
            </tr>
            <tr>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Firma y Sello</p>
                    </div>
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Firma y Sello</p>
                    </div>
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Firma y Sello</p>
                    </div>
                </td>
            </tr>
            <tr>
                <td>Nombre: [Nombre Técnico SST]<br>Cargo: Monitor / Técnico SST<br>Registro: [Nro. Registro]</td>
                <td>Nombre: [Nombre Médico]<br>Cargo: Médico Ocupacional SISAT<br>Reg. ACESS: [Nro. Habilitación]</td>
                <td>Nombre: [Nombre Representante]<br>Cargo: Representante Legal / Gerente<br>Fecha: [DD/MM/AAAA]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">ANEXO 1. FICHA TÉCNICA DE CARACTERIZACIÓN DE PROCESO Y MÉTODO DE TRABAJO (COMP. 1.A)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Código Proceso:</th>
                <td>[Ej. PRO-OPE-01]</td>
                <th>Tipo Proceso:</th>
                <td>[ ] Estratégico [ ] Operativo [ ] Apoyo</td>
            </tr>
            <tr>
                <th>Nombre del Proceso:</th>
                <td>[Nombre del proceso]</td>
                <th>Área / Centro Trabajo:</th>
                <td>[Ubicación física]</td>
            </tr>
            <tr>
                <th>Responsable Área:</th>
                <td>[Cargo / Nombre]</td>
                <th>N° Trabajadores Expuestos:</th>
                <td>[H: __ | M: __ | Total: __]</td>
            </tr>
            <tr>
                <th>Jornada y Turnos:</th>
                <td>[Ej. 08h00-17h00 / Rotativo]</td>
                <th>GES Asignado:</th>
                <td>[Código GES-01]</td>
            </tr>
            <tr>
                <td colspan="4"><b>OBJETIVO Y ALCANCE DEL PROCESO:</b><br>[Describir brevemente qué transforma el proceso, desde qué actividad inicia hasta qué producto/servicio entrega]</td>
            </tr>
            <tr>
                <td colspan="4"><b>ENTRADAS (Materias primas, insumos, sustancias químicas con FDS, energía):</b><br>[Detallar materiales, químicos utilizados, concentraciones y estado físico]</td>
            </tr>
            <tr>
                <td colspan="4"><b>MAQUINARIA, EQUIPOS Y HERRAMIENTAS UTILIZADAS:</b><br>[Listar máquinas, equipos móviles, herramientas manuales o de poder]</td>
            </tr>
            <tr>
                <td colspan="4"><b>DESCRIPCIÓN SECUENCIAL DEL MÉTODO DE TRABAJO (Paso a paso, posturas, cargas, ritmo):</b><br>1. [Paso 1 - Rutinario/No rutinario - Duración]<br>2. [Paso 2 - Posturas / Manipulación de cargas]<br>3. [Paso 3 - Interacción con agentes de exposición]</td>
            </tr>
            <tr>
                <td colspan="4"><b>CONTROLES EXISTENTES (Ingeniería, Administrativos, EPP) Y OBSERVACIONES MÉDICAS:</b><br>[Sistemas de extracción, guardas, rotación de puestos, EPP específico, restricciones médicas aplicables]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">ANEXO 2. MATRIZ DE VINCULACIÓN: TAREA – MÉTODO – EXPOSICIÓN – VIGILANCIA MÉDICA</th>
            </tr>
        </thead>
    </table>

    <p>
        Esta matriz consolida el análisis transdisciplinario entre el Técnico SST y el Médico Ocupacional para alimentar directamente la Matriz IPER (Comp. 2.1.a), los Grupos de Exposición Similar (Comp. 2.3.b) y la Matriz de Exámenes Ocupacionales (Comp. 2.2.a).
    </p>

    <table>
        <tbody>
            <tr>
                <th class="accent">Proceso / Puesto</th>
                <th class="accent">Tarea / Método de Trabajo</th>
                <th class="accent">Tipo Tarea (R / NR)</th>
                <th class="accent">Agentes de Exposición (Fís, Quím, Bio, Erg, Psi)</th>
                <th class="accent">Tiempo / Frecuencia Exposición</th>
                <th class="accent">Código GES</th>
                <th class="accent">Exámenes / Vigilancia Médica (Comp. 2.2.a)</th>
            </tr>
            <tr>
                <td>[Ej. Producción / Operador]</td>
                <td>[Ej. Corte y ensamblaje de piezas metálicas de pie]</td>
                <td>Rutinaria (R)</td>
                <td>Físico: Ruido &gt;85dB<br>Ergonómico: Bipedestación, repetitividad</td>
                <td>8 horas/día<br>(5 días/sem)</td>
                <td>GES-01</td>
                <td>Audiometría tonal, Eval. osteomuscular, Clínica general</td>
            </tr>
            @foreach (range(1, 5) as $i)
                <tr>
                    <td style="height: 20px;"></td>
                    <td style="height: 20px;"></td>
                    <td style="height: 20px;"></td>
                    <td style="height: 20px;"></td>
                    <td style="height: 20px;"></td>
                    <td style="height: 20px;"></td>
                    <td style="height: 20px;"></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="note">
        Nota: Este documento forma parte del Sistema Integral de Salud en el Trabajo (SISAT) conforme al Acuerdo Ministerial Nro. 00004-2026 del Ministerio de Salud Pública del Ecuador. La información médica derivada de este análisis se maneja bajo estricta confidencialidad (Art. 45).
    </p>
</body>

</html>
