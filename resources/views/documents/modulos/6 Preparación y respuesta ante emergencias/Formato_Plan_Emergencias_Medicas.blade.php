<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PLAN DE EMERGENCIAS MÉDICAS (PEM)</title>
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
                    <p style="text-align: center; font-weight: bold;">PLAN DE EMERGENCIAS MÉDICAS (PEM)</p>
                    <p style="text-align: center; font-size: 8pt; color: gray;">SEGURIDAD Y SALUD EN EL TRABAJO (SST)</p>
                </td>
                <th style="width: 25%;">Código: SST-PEM-001<br>Versión: 01</th>
            </tr>
            <tr>
                <th>Fecha: ____/____/202__</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">1. DATOS GENERALES Y COBERTURA</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Razón Social / Institución:</th>
                <td>[Completar nombre de la empresa o institución]</td>
            </tr>
            <tr>
                <th>RUC:</th>
                <td>[Completar número de RUC]</td>
            </tr>
            <tr>
                <th>Dirección Exacta y Referencias:</th>
                <td>[Provincia, cantón, parroquia, calles principales y punto de referencia para acceso de ambulancias]</td>
            </tr>
            <tr>
                <th>Responsable Médico / SST:</th>
                <td>[Nombre completo, cargo, registro profesional y teléfono de contacto 24/7]</td>
            </tr>
            <tr>
                <th>Población Cubierta:</th>
                <td>[N.º de trabajadores fijos: ___ | Contratistas: ___ | Visitantes promedio: ___]</td>
            </tr>
            <tr>
                <th>Póliza de Seguros / Red Asistencial:</th>
                <td>[Nombre de aseguradora médica, seguro de accidentes o convenio con clínica privada, si aplica]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">2. EVALUACIÓN DE RIESGOS MÉDICOS</th>
            </tr>
        </thead>
    </table>

    <p>
        Identificación de las emergencias clínicas o traumáticas más probables según la actividad económica y procesos de la organización:
    </p>

    <table>
        <tbody>
            <tr>
                <th class="accent">Tipo de Emergencia Médica</th>
                <th class="accent">Causa / Origen Probable</th>
                <th class="accent">Nivel de Riesgo</th>
                <th class="accent">Medidas Preventivas Clave</th>
            </tr>
            <tr>
                <th>Traumatismos y fracturas</th>
                <td>Caídas a distinto o mismo nivel, golpes con equipos o maquinaria</td>
                <td>[Alto / Medio / Bajo]</td>
                <td>[Señalización, orden y limpieza, uso de EPP]</td>
            </tr>
            <tr>
                <th>Heridas y hemorragias</th>
                <td>Manipulación de herramientas cortopunzantes, atrapamientos</td>
                <td>[Alto / Medio / Bajo]</td>
                <td>[Guardas de seguridad, guantes anticorte]</td>
            </tr>
            <tr>
                <th>Quemaduras (térmicas/químicas)</th>
                <td>Contacto con superficies calientes, arcos eléctricos o químicos</td>
                <td>[Alto / Medio / Bajo]</td>
                <td>[Aislamiento térmico, duchas/lavaojos, hojas MSDS]</td>
            </tr>
            <tr>
                <th>Paro cardiorrespiratorio / Síncope</th>
                <td>Sobreesfuerzo físico, electrocución, antecedentes médicos</td>
                <td>[Alto / Medio / Bajo]</td>
                <td>[Vigilancia de salud ocupacional, pausas activas]</td>
            </tr>
            <tr>
                <th>Intoxicaciones / Alergias graves</th>
                <td>Inhalación de vapores, ingesta accidental, picaduras</td>
                <td>[Alto / Medio / Bajo]</td>
                <td>[Ventilación adecuada, control de sustancias]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">3. RECURSOS MÉDICOS Y EQUIPAMIENTO DE RESPUESTA</th>
            </tr>
        </thead>
    </table>

    <p>
        Inventario de insumos, áreas y equipos disponibles en las instalaciones para la estabilización inicial del paciente:
    </p>

    <table>
        <tbody>
            <tr>
                <th class="accent">Recurso / Equipo</th>
                <th class="accent">Cantidad</th>
                <th class="accent">Ubicación Exacta</th>
                <th class="accent">Responsable de Inspección</th>
            </tr>
            <tr>
                <td>Área de atención / Tópico médico</td>
                <td>[___]</td>
                <td>[Ej. Planta baja, junto a recepción]</td>
                <td>[Nombre / Cargo]</td>
            </tr>
            <tr>
                <td>Botiquines de primeros auxilios equipados</td>
                <td>[___]</td>
                <td>[Ej. Área operativa, oficinas, bodega]</td>
                <td>[Nombre / Cargo]</td>
            </tr>
            <tr>
                <td>Equipos de inmovilización (camilla rígida, collarín cervical, férulas)</td>
                <td>[___]</td>
                <td>[Ej. Pasillo principal / Tópico]</td>
                <td>[Nombre / Cargo]</td>
            </tr>
            <tr>
                <td>Equipos de reanimación y monitoreo (DEA, tensiómetro, pulsioxímetro, glucómetro, O2 portátil)</td>
                <td>[___]</td>
                <td>[Ej. Tópico médico / Vigilancia]</td>
                <td>[Nombre / Cargo]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">4. CADENA DE MANDO Y BRIGADA DE PRIMEROS AUXILIOS</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Rol en la Emergencia</th>
                <th class="accent">Nombre Completo</th>
                <th class="accent">Cargo / Área</th>
                <th class="accent">Teléfono / Extensión</th>
            </tr>
            <tr>
                <th>Coordinador de Emergencias Médicas<br>(Evalúa gravedad, autoriza traslado y contacta familiares)</th>
                <td>[Completar nombre]</td>
                <td>[Cargo]</td>
                <td>[Teléfono]</td>
            </tr>
            <tr>
                <th>Líder de Brigada de Primeros Auxilios<br>(Asegura escena, realiza evaluación primaria y aplica soporte)</th>
                <td>[Completar nombre]</td>
                <td>[Cargo]</td>
                <td>[Teléfono]</td>
            </tr>
            <tr>
                <th>Brigadistas de Apoyo<br>(Trasladan equipos, despejan rutas y reciben ambulancia)</th>
                <td>[Completar nombres]</td>
                <td>[Cargos]</td>
                <td>[Teléfonos]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">5. PROTOCOLO DE ACTUACIÓN Y FLUJO DE ATENCIÓN (MÉTODO PAS)</th>
            </tr>
        </thead>
    </table>

    <h3>Paso 1: PROTEGER (P)</h3>

    <ul>
        <li>
            <b>Seguridad de la escena:</b> Verificar que no existan riesgos activos antes de acercarse al paciente (desconectar energía eléctrica, detener maquinaria, ventilar el área o controlar derrames).
        </li>
        <li>
            <b>Bioseguridad:</b> Colocarse equipo de protección personal básico (guantes de nitrilo, mascarilla y gafas de protección) antes de tener contacto con fluidos corporales.
        </li>
    </ul>

    <h3>Paso 2: ALERTAR (A)</h3>

    <ul>
        <li>
            <b>Activación interna:</b> Notificar de inmediato al Líder de Brigada de Primeros Auxilios y al Coordinador de Emergencias Médicas.
        </li>
        <li>
            <b>Llamada al ECU 9-1-1:</b> Comunicar con calma: ubicación exacta y referencias, qué sucedió, número de personas afectadas, estado de conciencia y si respiran. No colgar hasta que el operador lo indique.
        </li>
    </ul>

    <h3>Paso 3: SOCORRER (S) Y CLASIFICACIÓN DE PRIORIDAD (TRIAJE)</h3>

    <ul>
        <li>
            <b>Evaluación primaria:</b> Verificar hemorragias exanguinantes, estado de conciencia, permeabilidad de la vía aérea, respiración y circulación. No mover al paciente si se sospecha trauma de columna, salvo peligro inminente.
        </li>
    </ul>

    <table>
        <tbody>
            <tr>
                <th class="accent">Categoría / Color</th>
                <th class="accent">Criterios Clínicos</th>
                <th class="accent">Acción y Destino</th>
            </tr>
            <tr>
                <th>PRIORIDAD 1<br>ROJO (Crítico)</th>
                <td>Paro cardiorrespiratorio, hemorragia severa no controlada, obstrucción de vía aérea, trauma craneoencefálico grave, quemaduras extensas.</td>
                <td>Soporte vital básico inmediato (RCP, control de hemorragias, DEA) y traslado urgente en ambulancia a hospital de alta complejidad.</td>
            </tr>
            <tr>
                <th>PRIORIDAD 2<br>AMARILLO (Urgente)</th>
                <td>Fracturas cerradas, quemaduras moderadas, heridas profundas con hemorragia controlada, dolor torácico estable.</td>
                <td>Inmovilización, curación estéril, monitoreo de signos vitales y traslado asistido a centro de urgencias.</td>
            </tr>
            <tr>
                <th>PRIORIDAD 3<br>VERDE (Leve)</th>
                <td>Cortes superficiales, contusiones menores, esguinces leves, mareos sin pérdida de conciencia.</td>
                <td>Atención primaria en tópico médico o con botiquín, reposo y observación clínica.</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">6. RUTA DE EVACUACIÓN MÉDICA Y CENTROS DE DERIVACIÓN</th>
            </tr>
        </thead>
    </table>

    <p>
        Establecimientos de salud más cercanos según la complejidad del caso (priorizando red pública MSP/IESS o convenios privados):
    </p>

    <table>
        <tbody>
            <tr>
                <th class="accent">Nivel de Atención</th>
                <th class="accent">Centro de Salud / Hospital</th>
                <th class="accent">Dirección y Tiempo Estimado</th>
                <th class="accent">Teléfono Directo</th>
            </tr>
            <tr>
                <th>Emergencias Generales / Ambulancia</th>
                <td>Sistema Integrado de Seguridad ECU 9-1-1 / Cruz Roja</td>
                <td>Cobertura nacional / local</td>
                <td>9-1-1 / 131</td>
            </tr>
            <tr>
                <th>Atención Primaria / Urgencias (MSP / IESS)</th>
                <td>[Ej. Centro de Salud Tipo C / Dispensario IESS]</td>
                <td>[Dirección exacta y minutos en vehículo]</td>
                <td>[Teléfono]</td>
            </tr>
            <tr>
                <th>Trauma y Alta Complejidad (Hospital / Clínica)</th>
                <td>[Ej. Hospital General / Clínica de Convenio]</td>
                <td>[Dirección exacta y minutos en vehículo]</td>
                <td>[Teléfono]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">7. REGISTRO, NOTIFICACIÓN LEGAL Y SEGUIMIENTO POST-EMERGENCIA</th>
            </tr>
        </thead>
    </table>

    <ul>
        <li>
            <b>Bitácora de atención médica:</b> Registrar fecha, hora del evento, datos del paciente, mecanismo de lesión o síntomas, signos vitales iniciales, procedimientos aplicados y hora de entrega al personal prehospitalario.
        </li>
        <li>
            <b>Aviso de accidente de trabajo (IESS):</b> En caso de accidente laboral, el empleador debe reportar el evento ante el Seguro General de Riesgos del Trabajo del IESS dentro de los diez (10) días laborables siguientes.
        </li>
        <li>
            <b>Reposición de insumos:</b> Inspeccionar el botiquín y equipos utilizados inmediatamente después de la emergencia para reponer materiales consumidos y verificar operatividad del DEA y oxígeno.
        </li>
        <li>
            <b>Capacitación y simulacros:</b> Ejecutar capacitaciones periódicas en Soporte Vital Básico (SVB), control de hemorragias e inmovilización, además de al menos un simulacro anual de emergencia médica.
        </li>
    </ul>

    <table>
        <thead>
            <tr>
                <th class="accent">8. APROBACIÓN Y FIRMAS DE RESPONSABILIDAD</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Elaborado por:<br>Responsable Médico / SST</th>
                <th>Revisado por:<br>Líder Brigada Primeros Auxilios</th>
                <th>Aprobado por:<br>Representante Legal / Gerencia</th>
            </tr>
            <tr>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Nombre: [Completar]</p>
                    </div>
                    C.I. / Reg.: [Completar]
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Nombre: [Completar]</p>
                    </div>
                    C.I. / Reg.: [Completar]
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Nombre: [Completar]</p>
                    </div>
                    C.I. / Reg.: [Completar]
                </td>
            </tr>
        </tbody>
    </table>

    <p class="note">

    </p>
</body>

</html>
