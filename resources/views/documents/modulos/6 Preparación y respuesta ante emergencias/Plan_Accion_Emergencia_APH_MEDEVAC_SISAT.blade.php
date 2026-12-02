<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PLAN DE ACCIÓN DE RESPUESTA ANTE EMERGENCIAS, ATENCIÓN PREHOSPITALARIA (APH) Y EVACUACIÓN MÉDICA (MEDEVAC)</title>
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
                    <p style="text-align: center; font-weight: bold;">PLAN DE ACCIÓN DE RESPUESTA ANTE EMERGENCIAS, ATENCIÓN PREHOSPITALARIA (APH) Y EVACUACIÓN MÉDICA (MEDEVAC)</p>
                    <p style="text-align: center; font-size: 8pt; color: gray;">Próxima Revisión:<br>[DD/MM/AAAA]<br>SISAT-C6-PLN-001 | PLAN DE ACCIÓN ANTE EMERGENCIAS, APH Y MEDEVAC (MSP 00004-2026)</p>
                </td>
                <th style="width: 25%;">Código SISAT: SISAT-C6-PLN-001<br>Componente SISAT: Componente 6 – Planes de Emergencia<br>Versión: 01 (Alineado AM 00004-2026)</th>
            </tr>
            <tr>
                <th>Fecha de Emisión: [DD/MM/AAAA]<br>Categoría Empresa: [Cat. I / II / III / IV / V]</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">1. OBJETIVO, ALCANCE Y ARTICULACIÓN NORMATIVA SISAT</th>
            </tr>
        </thead>
    </table>

    <p>
        Establecer los procedimientos operativos estandarizados de respuesta inmediata, atención prehospitalaria (APH) y evacuación médica (MEDEVAC) ante emergencias clínicas o traumáticas en el lugar de trabajo, en cumplimiento del Reglamento de los Servicios Integrales de Salud en el Trabajo (SISAT – Acuerdo Ministerial MSP Nro. 00004-2026) y las directrices del Sistema Nacional Descentralizado de Gestión de Riesgos y ECU 9-1-1.
    </p>

    <h3>1.1 Matriz de Trazabilidad y Codificación SISAT</h3>

    <table>
        <tbody>
            <tr>
                <th class="accent">Código SISAT</th>
                <th class="accent">Componente / Documento</th>
                <th class="accent">Articulación Operativa en el Plan</th>
            </tr>
            <tr>
                <th>SISAT-C6-PLN-001</th>
                <td>Componente 6: Planes de Emergencia</td>
                <td>Plan rector de respuesta inmediata, triaje, APH y traslado MEDEVAC.</td>
            </tr>
            <tr>
                <th>SISAT-C6-MAN-001</th>
                <td>Componente 6: Manual Primeros Auxilios</td>
                <td>Protocolos clínicos detallados aplicados por la brigada de APH.</td>
            </tr>
            <tr>
                <th>SISAT-C6-ANX-001</th>
                <td>Componente 6: Ficha Transferencia MIST</td>
                <td>Registro obligatorio de estabilización y entrega de paciente a ambulancia.</td>
            </tr>
            <tr>
                <th>SISAT-C5-REG-001 / C9</th>
                <td>Comp. 5 (Accidentes) y Comp. 9 (Registros)</td>
                <td>Investigación de accidente laboral, aviso IESS (10 días) y custodia documental.</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">2. DATOS GENERALES DE LA ORGANIZACIÓN Y LOCALIZACIÓN</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Razón Social / Empresa:</th>
                <td>[Completar Razón Social]</td>
            </tr>
            <tr>
                <th>RUC / Registro ACESS-MDT:</th>
                <td>[Número de RUC] | [Código de Registro de Tópico / Servicio Médico]</td>
            </tr>
            <tr>
                <th>Ubicación Exacta y Coordenadas:</th>
                <td>[Provincia, Cantón, Parroquia, Calles y Referencias / Coordenadas GPS]</td>
            </tr>
            <tr>
                <th>Punto de Encuentro / Acceso Ambulancia:</th>
                <td>[Indicar puerta de ingreso despejada, ancho de vía o helipunto]</td>
            </tr>
            <tr>
                <th>Responsable Médico Ocupacional / SST:</th>
                <td>[Nombre completo, Registro SENESCYT / ACESS, Teléfono 24/7]</td>
            </tr>
            <tr>
                <th>Población Cubierta / Turnos:</th>
                <td>[N° Trabajadores, Contratistas y Visitantes] | [Horarios de operación]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">3. ESTRUCTURA DE COMANDO Y BRIGADAS DE RESPUESTA (SCI BÁSICO)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Rol en la Emergencia</th>
                <th class="accent">Titular / Teléfono</th>
                <th class="accent">Suplente</th>
                <th class="accent">Responsabilidades Críticas (SISAT-C6)</th>
            </tr>
            <tr>
                <th>Comandante de Incidente<br>(Coordinador SST)</th>
                <td>[Nombre y Celular]</td>
                <td>[Nombre]</td>
                <td>Asume mando único, activa el plan SISAT-C6-PLN-001, autoriza evacuación y enlaza con ECU 9-1-1.</td>
            </tr>
            <tr>
                <th>Líder de Atención Prehospitalaria (APH)</th>
                <td>[Médico/Enfermero/Líder]</td>
                <td>[Nombre]</td>
                <td>Ejecuta triaje, dirige estabilización XABCDE, llena ficha SISAT-C6-ANX-001 y entrega paciente.</td>
            </tr>
            <tr>
                <th>Líder de Evacuación y Logística MEDEVAC</th>
                <td>[Nombre y Celular]</td>
                <td>[Nombre]</td>
                <td>Despeja rutas, controla punto de encuentro, guía ambulancia externa y custodia lista de personal.</td>
            </tr>
            <tr>
                <th>Brigadista de Control de Riesgos</th>
                <td>[Nombre y Celular]</td>
                <td>[Nombre]</td>
                <td>Asegura escena (corte eléctrico, bloqueo maquinaria, control tránsito/incendio) antes de ingreso APH.</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">4. FASE I: RESPUESTA INMEDIATA Y ACTIVACIÓN (PRIMEROS 3 MINUTOS)</th>
            </tr>
        </thead>
    </table>

    <ol>
        <li>
            <b>Detección y Alarma Interna:</b> Cualquier trabajador que identifique una emergencia notifica por radio, teléfono interno o pulsa la alarma indicando lugar exacto y naturaleza del evento.
        </li>
        <li>
            <b>Aseguramiento de Escena (Proteger):</b> La brigada verifica peligros activos (energía eléctrica, maquinaria en movimiento, fugas químicas, fuego o tránsito). Ningún brigadista ingresa sin EPP ni si la escena es insegura.
        </li>
        <li>
            <b>Activación Externa (Alertar – ECU 9-1-1):</b> El Comandante de Incidente llama al 9-1-1 reportando: ubicación exacta y referencias, tipo de incidente, número de víctimas, estado de conciencia/respiración y riesgos presentes.
        </li>
        <li>
            <b>Evacuación Preventiva del Área:</b> El personal no involucrado en el evento evacúa ordenadamente hacia el Punto de Encuentro Seguro siguiendo la señalética establecida.
        </li>
    </ol>

    <table>
        <thead>
            <tr>
                <th class="accent">5. FASE II: PROTOCOLO DE ATENCIÓN PREHOSPITALARIA (APH)</th>
            </tr>
        </thead>
    </table>

    <h3>5.1 Clasificación de Prioridades (Triaje Prehospitalario SISAT)</h3>

    <table>
        <tbody>
            <tr>
                <th class="accent">Código / Prioridad</th>
                <th class="accent">Criterios Clínicos y Traumáticos</th>
                <th class="accent">Conducta Operativa y Traslado</th>
            </tr>
            <tr>
                <th>CÓDIGO ROJO<br>(Prioridad 1 – Inmediata)</th>
                <td>Paro cardiorrespiratorio, obstrucción vía aérea, hemorragia exanguinante, shock, TCE grave, dolor torácico agudo (SCA), déficit neurológico agudo (ACV).</td>
                <td>Estabilización vital inmediata y evacuación urgente en ambulancia SVA (Soporte Vital Avanzado).</td>
            </tr>
            <tr>
                <th>CÓDIGO AMARILLO<br>(Prioridad 2 – Urgente)</th>
                <td>Fracturas cerradas de huesos largos, quemaduras moderadas, heridas profundas con hemorragia controlada, trauma moderado estable.</td>
                <td>Inmovilización completa, control de signos vitales y traslado asistido en ambulancia SVB.</td>
            </tr>
            <tr>
                <th>CÓDIGO VERDE<br>(Prioridad 3 – Diferida)</th>
                <td>Contusiones menores, cortes superficiales, escoriaciones, crisis de ansiedad leve sin descompensación hemodinámica.</td>
                <td>Atención primaria en tópico médico / botiquín y derivación ambulatoria si requiere.</td>
            </tr>
            <tr>
                <th>CÓDIGO NEGRO<br>(Fallecido / No recuperable)</th>
                <td>Ausencia de signos vitales incompatibles con la vida o tras RCP avanzada fallida certificada por profesional médico.</td>
                <td>No mover el cuerpo. Acordonar área, custodiar escena y notificar a Policía Nacional / Fiscalía.</td>
            </tr>
        </tbody>
    </table>

    <h3>5.2 Evaluación Primaria y Estabilización (Enfoque XABCDE – Ref. SISAT-C6-MAN-001)</h3>

    <ul>
        <li>
            <b>X – Control de Hemorragias Exanguinantes:</b> Presión directa firme, vendaje compresivo o torniquete táctico certificado en extremidades (registrar hora exacta de colocación).
        </li>
        <li>
            <b>A – Vía Aérea y Control Cervical:</b> Permeabilizar vía aérea (maniobra frente-mentón o tracción mandibular en trauma) e inmovilización manual cervical.
        </li>
        <li>
            <b>B – Respiración y Ventilación:</b> Evaluar expansión torácica, frecuencia respiratoria y oximetría; administrar oxígeno suplementario si SatO2 &lt; 94%.
        </li>
        <li>
            <b>C – Circulación y Control de Shock:</b> Verificar pulso radial/carotídeo, llenado capilar, temperatura de piel y prevenir hipotermia mediante manta térmica.
        </li>
        <li>
            <b>D – Déficit Neurológico:</b> Valorar estado de conciencia mediante escala AVDI, simetría pupilar y glucometría capilar.
        </li>
        <li>
            <b>E – Exposición y Control Ambiental:</b> Inspeccionar lesiones ocultas respetando la privacidad del paciente y cubriéndolo inmediatamente.
        </li>
    </ul>

    <table>
        <thead>
            <tr>
                <th class="accent">6. FASE III: LOGÍSTICA DE EVACUACIÓN MÉDICA (MEDEVAC)</th>
            </tr>
        </thead>
    </table>

    <ol>
        <li>
            <b>Acondicionamiento de Ruta y Empaquetamiento:</b> Inmovilizar en tabla espinal rígida con collarín cervical, inmovilizadores laterales y correas tipo araña antes de movilizar pacientes traumatizados.
        </li>
        <li>
            <b>Despeje y Recepción de Ambulancia:</b> El Líder de Logística abre accesos, detiene tráfico interno, guía la ambulancia hacia el Punto de Transferencia y mantiene libre el retorno.
        </li>
        <li>
            <b>Transferencia Clínica Estandarizada (Reporte MIST):</b> El Líder de APH entrega verbalmente y por escrito la ficha SISAT-C6-ANX-001 detallando: Mecanismo, Lesiones (Injuries), Signos vitales seriados y Tratamientos aplicados.
        </li>
        <li>
            <b>Acompañamiento y Custodia:</b> Un representante designado por la empresa acompaña o realiza seguimiento inmediato en el hospital receptor y coordina con familiares.
        </li>
    </ol>

    <table>
        <thead>
            <tr>
                <th class="accent">7. RED DE DERIVACIÓN HOSPITALARIA Y DIRECTORIO DE EMERGENCIAS</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Nivel / Red Asistencial</th>
                <th class="accent">Establecimiento de Salud</th>
                <th class="accent">Dirección y Tiempo Estimado</th>
                <th class="accent">Teléfono Directo</th>
            </tr>
            <tr>
                <th>Despacho Integrado Nacional</th>
                <td>ECU 9-1-1 (MSP / IESS / Bomberos / Cruz Roja)</td>
                <td>Cobertura Nacional / Local</td>
                <th>9-1-1</th>
            </tr>
            <tr>
                <th>Nivel I – Urgencias Básicas</th>
                <td>[Ej. Centro de Salud Tipo C / Dispensario IESS]</td>
                <td>[Dirección – Ej. 5 min]</td>
                <td>[Teléfono]</td>
            </tr>
            <tr>
                <th>Nivel II – Hospital General</th>
                <td>[Ej. Hospital Básico o General IESS / MSP]</td>
                <td>[Dirección – Ej. 15 min]</td>
                <td>[Teléfono]</td>
            </tr>
            <tr>
                <th>Nivel III – Trauma / Alta Complejidad</th>
                <td>[Ej. Hospital Especialidades / Clínica Convenio]</td>
                <td>[Dirección – Ej. 25 min]</td>
                <td>[Teléfono]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">8. DOTACIÓN MÍNIMA DE EQUIPAMIENTO Y CIERRE LEGAL (SISAT-C5 / C9)</th>
            </tr>
        </thead>
    </table>

    <ul>
        <li>
            <b>Equipamiento de Inmovilización y Trauma:</b> Tabla espinal rígida con correas, inmovilizadores cefálicos, collarín cervical ajustable, férulas moldeables, torniquetes certificados, gasas estériles, vendas y manta térmica (verificado mediante SISAT-C6-CHK-001).
        </li>
        <li>
            <b>Monitoreo, Vía Aérea y Bioseguridad:</b> Desfibrilador Externo Automático (DEA), bolsa-válvula-mascarilla (Ambu), pulsioxímetro, tensiómetro, fonendoscopio, glucómetro, guantes de nitrilo, mascarillas N95, gafas y fundas rojas para desechos infecciosos.
        </li>
        <li>
            <b>Investigación y Notificación Legal (SISAT-C5 / IESS):</b> Todo accidente laboral que genere lesión o traslado médico debe registrarse en la bitácora SISAT-C5-REG-001, investigarse internamente y notificarse al Seguro General de Riesgos del Trabajo del IESS dentro de los diez (10) días laborables posteriores al evento.
        </li>
        <li>
            <b>Custodia Documental (SISAT-C9):</b> La ficha de transferencia médica (SISAT-C6-ANX-001), registros de atención y certificados de reposo se archivarán garantizando confidencialidad clínica conforme al Componente 9 del SISAT.
        </li>
    </ul>

    <table>
        <thead>
            <tr>
                <th class="accent">9. CONTROL DE APROBACIÓN Y RESPONSABILIDAD</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>ELABORADO POR (Médico / Enfermería SST)</th>
                <th>REVISADO POR (Responsable Seguridad)</th>
                <th>APROBADO POR (Representante Legal)</th>
            </tr>
            <tr>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Firma</p>
                    </div>
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Firma</p>
                    </div>
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Firma</p>
                    </div>
                </td>
            </tr>
            <tr>
                <td>Nombre: [Nombre Completo]<br>Reg. ACESS / SENESCYT: [Nro.]<br>Fecha: [DD/MM/AAAA]</td>
                <td>Nombre: [Nombre Completo]<br>Cargo: [Técnico / Jefe SST]<br>Fecha: [DD/MM/AAAA]</td>
                <td>Nombre: [Nombre Completo]<br>Cargo: [Gerente / Representante]<br>Fecha: [DD/MM/AAAA]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent" colspan="4">ANEXO 1: FICHA DE TRANSFERENCIA MÉDICA PREHOSPITALARIA (REPORTE MIST)</th>
            </tr>
            <tr>
                <th>Código Registro:</th>
                <th>SISAT-C6-ANX-001</th>
                <th>Plan Vinculado:</th>
                <td>SISAT-C6-PLN-001</td>
            </tr>
            <tr>
                <th>Fecha / Hora Evento:</th>
                <td>[DD/MM/AAAA – HH:MM]</td>
                <th>N° Caso / Bitácora:</th>
                <td>[CASO-2026-___]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">A. IDENTIFICACIÓN DEL PACIENTE Y CONTACTO DE EMERGENCIA</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Apellidos y Nombres:</th>
                <td>[Completar]</td>
                <th>Cédula / Pasaporte:</th>
                <td>[Nro. Identificación]</td>
            </tr>
            <tr>
                <th>Edad / Sexo:</th>
                <td>[__ años] / [M / F]</td>
                <th>Cargo / Área:</th>
                <td>[Puesto de trabajo]</td>
            </tr>
            <tr>
                <th>Tipo Sangre / Alergias:</th>
                <td>[Grupo Rh] / [Alergias]</td>
                <th>Antecedentes / Fármacos:</th>
                <td>[Patologías / Medicación]</td>
            </tr>
            <tr>
                <th>Contacto Emergencia:</th>
                <td>[Nombre y Parentesco]</td>
                <th>Teléfono Contacto:</th>
                <td>[Celular / Convencional]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">B. CLASIFICACIÓN TRIAJE Y REPORTE CLÍNICO MIST</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Prioridad Triaje SISAT:</th>
                <td>[ ] CÓDIGO ROJO (Inmediata) [ ] CÓDIGO AMARILLO (Urgente) [ ] CÓDIGO VERDE (Diferida)</td>
            </tr>
            <tr>
                <th>M – Mecanismo / Enfermedad:</th>
                <td>[Describir cinemática del trauma, agente causal o inicio súbito de síntomas clínicos y hora exacta]</td>
            </tr>
            <tr>
                <th>I – Injuries (Hallazgos Clínicos):</th>
                <td>[Describir lesiones anatómicas encontradas, foco de dolor, déficit neurológico o sangrado]</td>
            </tr>
            <tr>
                <th>T – Tratamiento Aplicado:</th>
                <td>[Detallar procedimientos: control hemorragia, hora torniquete, inmovilización cervical/espinal, O2 L/min, DEA]</td>
            </tr>
            <tr>
                <th>Dispositivos Instalados:</th>
                <td>[ ] Collarín cervical [ ] Tabla espinal [ ] Férula [ ] Torniquete (Hora: ____) [ ] Oxígeno</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">C. MONITOREO SERIADO DE SIGNOS VITALES (S)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Hora</th>
                <th class="accent">AVDI</th>
                <th class="accent">FC (lpm)</th>
                <th class="accent">FR (rpm)</th>
                <th class="accent">TA (mmHg)</th>
                <th class="accent">SatO2 (%)</th>
                <th class="accent">Temp (°C)</th>
                <th class="accent">Gluc (mg/dL)</th>
            </tr>
            <tr>
                <td>__:__</td>
                <td>__</td>
                <td>__</td>
                <td>__</td>
                <td>__</td>
                <td>__</td>
                <td>__</td>
                <td>__</td>
            </tr>
            <tr>
                <td>__:__</td>
                <td>__</td>
                <td>__</td>
                <td>__</td>
                <td>__</td>
                <td>__</td>
                <td>__</td>
                <td>__</td>
            </tr>
            <tr>
                <td>__:__</td>
                <td>__</td>
                <td>__</td>
                <td>__</td>
                <td>__</td>
                <td>__</td>
                <td>__</td>
                <td>__</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">D. DATOS DE EVACUACIÓN MEDEVAC Y FIRMAS DE TRANSFERENCIA</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <td>Unidad / Ambulancia Receptora: [MSP / IESS / Bomberos / Privada]</td>
                <td>Placa / Código Unidad: [________] | Hora Salida: [HH:MM]</td>
            </tr>
            <tr>
                <td>Establecimiento de Salud Destino: [Nombre Hospital / Clínica]</td>
                <td>Acompañante Empresa: [Nombre y Cédula]</td>
            </tr>
            <tr>
                <th>ENTREGA (Líder APH / Médico Empresa):<br><br>Firma: ______________________<br>Nombre y Reg.: ______________________</th>
                <th>RECEPCIÓN (Tripulación Ambulancia / Médico Receptor):<br><br>Firma: ______________________<br>Nombre y Reg.: ______________________</th>
            </tr>
        </tbody>
    </table>

    <p class="note">

    </p>
</body>

</html>
