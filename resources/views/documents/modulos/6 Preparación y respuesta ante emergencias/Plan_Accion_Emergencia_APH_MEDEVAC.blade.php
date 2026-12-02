<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PLAN DE ACCIÓN DE RESPUESTA ANTE EMERGENCIAS, ATENCIÓN PREHOSPITALARIA Y EVACUACIÓN MÉDICA (MEDEVAC)</title>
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
                    <p style="text-align: center; font-weight: bold;">PLAN DE ACCIÓN DE RESPUESTA ANTE EMERGENCIAS, ATENCIÓN PREHOSPITALARIA Y EVACUACIÓN MÉDICA (MEDEVAC)</p>
                </td>
                <th style="width: 25%;">Código: SST-PEM-001<br>Versión / Fecha: 01 / Noviembre 2026</th>
            </tr>
            <tr>
                <th>Página: 1 de 1</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">1. DATOS GENERALES Y LOCALIZACIÓN DE LA OPERACIÓN</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Razón Social / Proyecto:</th>
                <th>[Nombre completo de la empresa o institución]</th>
            </tr>
            <tr>
                <th>RUC / Actividad Económica:</th>
                <td>[Número de RUC] – [Giro de negocio principal]</td>
            </tr>
            <tr>
                <th>Ubicación Exacta:</th>
                <th>[Provincia, Cantón, Parroquia, Calles principales y referencias visibles]</th>
            </tr>
            <tr>
                <th>Punto de Encuentro / Acceso Ambulancia:</th>
                <td>[Ubicación exacta del punto seguro y vía de ingreso para vehículos de emergencia]</td>
            </tr>
            <tr>
                <th>Responsable Médico / Técnico SST:</th>
                <th>[Nombre completo, cargo y teléfono móvil operativo 24/7]</th>
            </tr>
            <tr>
                <th>Población Cubierta / Aforo:</th>
                <td>[N.º de trabajadores administrativos, operativos, contratistas y visitantes]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">2. ESTRUCTURA DE COMANDO Y BRIGADAS DE RESPUESTA (SCI BÁSICO)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Rol en la Emergencia</th>
                <th class="accent">Responsable Titular</th>
                <th class="accent">Suplente</th>
                <th class="accent">Funciones Críticas</th>
            </tr>
            <tr>
                <th>Comandante de Incidente (Coordinador)</th>
                <td>[Nombre y Teléfono]</td>
                <td>[Nombre]</td>
                <td>Asume el mando, activa el plan, autoriza evacuaciones y coordina con el ECU 9-1-1.</td>
            </tr>
            <tr>
                <th>Líder de Atención Prehospitalaria (APH)</th>
                <th>[Nombre y Teléfono]</th>
                <th>[Nombre]</th>
                <th>Realiza triaje, dirige la estabilización clínica y entrega el reporte MIST a la ambulancia.</th>
            </tr>
            <tr>
                <th>Líder de Evacuación y Logística</th>
                <td>[Nombre y Teléfono]</td>
                <td>[Nombre]</td>
                <td>Despeja rutas de escape, controla el punto de encuentro, guía ambulancias y verifica listas.</td>
            </tr>
            <tr>
                <th>Brigadista de Control de Riesgos</th>
                <th>[Nombre y Teléfono]</th>
                <th>[Nombre]</th>
                <th>Asegura la escena (corte de energía, gas, control de tránsito o control de amagos).</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">3. FASE I: RESPUESTA INMEDIATA ANTE LA EMERGENCIA (ACTIVACIÓN)</th>
            </tr>
        </thead>
    </table>

    <ol>
        <li>
            <b>Detección y Alarma:</b> Quien identifique la emergencia notifica de inmediato por radio, teléfono o pulsador de alarma, indicando el lugar exacto y la naturaleza del evento.
        </li>
        <li>
            <b>Aseguramiento de la Escena (Proteger):</b> La brigada evalúa peligros activos (riesgo eléctrico, estructural, químico, vehicular o delincuencial). Ningún brigadista interviene si su integridad física corre peligro.
        </li>
        <li>
            <b>Activación Externa (Alertar al 9-1-1):</b> El Comandante de Incidente se comunica con el ECU 9-1-1 proporcionando: dirección exacta y referencias, tipo de evento, número de afectados y estado aparente.
        </li>
        <li>
            <b>Evacuación Preventiva (si aplica):</b> Si el incidente compromete la seguridad física de las instalaciones (sismo, incendio, fuga), el personal no lesionado evacúa en orden hacia el Punto de Encuentro.
        </li>
    </ol>

    <table>
        <thead>
            <tr>
                <th class="accent">4. FASE II: PROTOCOLO DE ATENCIÓN PREHOSPITALARIA (APH)</th>
            </tr>
        </thead>
    </table>

    <p>
        Todo interviniente debe colocarse Equipo de Protección Personal (guantes de nitrilo, mascarilla y gafas de seguridad) antes del contacto con el paciente.
    </p>

    <h3>4.1. Clasificación de Prioridades (Triaje)</h3>

    <table>
        <tbody>
            <tr>
                <th class="accent">Categoría / Color</th>
                <th class="accent">Criterios Clínicos y Traumáticos</th>
                <th class="accent">Conducta y Prioridad de Traslado</th>
            </tr>
            <tr>
                <th>ROJO (Prioridad 1 - Crítico)</th>
                <td>Paro cardiorrespiratorio, obstrucción de vía aérea, hemorragia severa, shock, trauma craneoencefálico grave, dolor torácico agudo (SCA), déficit neurológico agudo (ACV).</td>
                <td>Soporte vital inmediato (RCP/DEA/control de sangrado) y evacuación urgente en ambulancia SVA.</td>
            </tr>
            <tr>
                <th>AMARILLO (Prioridad 2 - Urgente)</th>
                <td>Fracturas cerradas de huesos largos, quemaduras moderadas, heridas profundas con hemorragia controlada, traumatismos sin compromiso vital inmediato.</td>
                <td>Inmovilización espinal/extremidades, cobertura estéril y traslado asistido en ambulancia SVB.</td>
            </tr>
            <tr>
                <th>VERDE (Prioridad 3 - Leve)</th>
                <td>Contusiones menores, escoriaciones, cortes superficiales, mareos leves o crisis de ansiedad sin descompensación.</td>
                <td>Atención en tópico/botiquín, observación y traslado ambulatorio acompañado si requiere valoración.</td>
            </tr>
            <tr>
                <th>NEGRO (Fallecido)</th>
                <td>Ausencia de signos vitales incompatibles con la vida o tras maniobras de RCP fallidas confirmadas por personal médico.</td>
                <td>No movilizar el cuerpo; acordonar y preservar la escena para autoridades competentes.</td>
            </tr>
        </tbody>
    </table>

    <h3>4.2. Evaluación Primaria y Estabilización (Enfoque XABCDE)</h3>

    <ul>
        <li>
            <b>X – Control de hemorragias exanguinantes:</b> Presión directa firme, vendaje compresivo o aplicación de torniquete táctico en extremidades ante sangrado arterial activo.
        </li>
        <li>
            <b>A – Vía aérea y control cervical:</b> Verificar permeabilidad de vía aérea; realizar tracción mandibular e inmovilización manual de columna cervical ante sospecha de trauma.
        </li>
        <li>
            <b>B – Respiración y ventilación:</b> Evaluar frecuencia respiratoria, simetría torácica y saturación (SpO2); administrar oxígeno suplementario si está disponible y SpO2 &lt; 94%.
        </li>
        <li>
            <b>C – Circulación y perfusión:</b> Controlar pulso radial/carotídeo, llenado capilar y temperatura cutánea; prevenir hipotermia mediante manta térmica.
        </li>
        <li>
            <b>D – Déficit neurológico:</b> Valorar estado de conciencia (Escala AVDI: Alerta, Verbal, Dolor, Inconsciente), tamaño/reactividad pupilar y glucemia capilar.
        </li>
        <li>
            <b>E – Exposición y protección ambiental:</b> Examinar lesiones ocultas respetando la privacidad del paciente y cubriéndolo inmediatamente después.
        </li>
    </ul>

    <table>
        <thead>
            <tr>
                <th class="accent">5. FASE III: LOGÍSTICA DE EVACUACIÓN MÉDICA (MEDEVAC)</th>
            </tr>
        </thead>
    </table>

    <ul>
        <li>
            <b>Acondicionamiento de ruta:</b> El Líder de Logística despeja pasillos, puertas de emergencia, ascensores camilleros y vías de acceso vehicular.
        </li>
        <li>
            <b>Empaquetamiento e inmovilización:</b> En pacientes traumáticos, realizar movilización en bloque sobre tabla espinal rígida con collarín cervical, inmovilizadores laterales y correas tipo araña.
        </li>
        <li>
            <b>Punto de transferencia:</b> Ubicar al paciente en un área segura, iluminada y de fácil acceso para la recepción por parte de la tripulación de la ambulancia.
        </li>
        <li>
            <b>Transferencia clínica (Reporte MIST):</b> El Líder de APH entrega verbalmente y mediante el Anexo 1 (Ficha de Transferencia Médica) el resumen del caso al personal receptor.
        </li>
    </ul>

    <table>
        <thead>
            <tr>
                <th class="accent">6. RED DE DERIVACIÓN HOSPITALARIA Y DIRECTORIO DE EMERGENCIAS</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Nivel / Tipo de Atención</th>
                <th class="accent">Establecimiento de Salud / Entidad</th>
                <th class="accent">Dirección y Tiempo Estimado</th>
                <th class="accent">Teléfono Directo</th>
            </tr>
            <tr>
                <th>Emergencias Integradas</th>
                <td>ECU 9-1-1 (MSP / IESS / Bomberos / Cruz Roja)</td>
                <td>Cobertura Nacional / Local</td>
                <th>9-1-1</th>
            </tr>
            <tr>
                <th>Nivel I – Urgencias Básicas</th>
                <th>[Ej. Centro de Salud Tipo C / Dispensario IESS]</th>
                <th>[Dirección y referencia – Ej. 5 min]</th>
                <th>[Teléfono]</th>
            </tr>
            <tr>
                <th>Nivel II – Hospital General</th>
                <td>[Ej. Hospital Básico / General IESS o MSP]</td>
                <td>[Dirección y referencia – Ej. 15 min]</td>
                <td>[Teléfono]</td>
            </tr>
            <tr>
                <th>Nivel III – Alta Complejidad / Trauma</th>
                <th>[Ej. Hospital de Especialidades / Clínica Convenio]</th>
                <th>[Dirección y referencia – Ej. 25 min]</th>
                <th>[Teléfono]</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">7. INVENTARIO MÍNIMO DE RECURSOS PARA APH Y MEDEVAC</th>
            </tr>
        </thead>
    </table>

    <ul>
        <li>
            <b>Inmovilización y traslado:</b> Tabla espinal rígida con correas de sujeción (araña), inmovilizadores laterales de cabeza, collarín cervical ajustable adulto/pediátrico, juego de férulas.
        </li>
        <li>
            <b>Control de hemorragias y trauma:</b> Torniquetes certificados, gasas estériles, apósitos compresivos, vendas elásticas, esparadrapo, tijera de trauma, manta térmica aluminizada.
        </li>
        <li>
            <b>Vía aérea y monitoreo:</b> Desfibrilador Externo Automático (DEA), resucitador manual (Ambu), cánulas orofaríngeas, pulsioxímetro, tensiómetro, fonendoscopio, glucómetro con tirillas.
        </li>
        <li>
            <b>Bioseguridad y desechos:</b> Guantes de nitrilo, mascarillas quirúrgicas/N95, gafas protectoras, alcohol antiséptico, funda roja para desechos biológicos.
        </li>
    </ul>

    <table>
        <thead>
            <tr>
                <th class="accent">8. REGISTRO POST-EVENTO Y NOTIFICACIÓN LEGAL (SST)</th>
            </tr>
        </thead>
    </table>

    <ul>
        <li>
            <b>Archivo de Ficha de Transferencia:</b> Conservar copia firmada del Anexo 1 (Ficha de Transferencia Médica) en el expediente clínico/SST de la institución.
        </li>
        <li>
            <b>Notificación a familiares y aseguradora:</b> El Coordinador informa al contacto de emergencia registrado y gestiona la activación de pólizas privadas si aplica.
        </li>
        <li>
            <b>Aviso de Accidente de Trabajo (IESS):</b> En caso de accidente laboral, reportar al Seguro General de Riesgos del Trabajo del IESS dentro de los 10 días laborables posteriores al evento.
        </li>
    </ul>

    <table>
        <thead>
            <tr>
                <th class="accent">9. APROBACIÓN Y FIRMAS DE RESPONSABILIDAD</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Elaborado por (Médico / Técnico SST)</th>
                <th class="accent">Revisado por (Comité / Delegado SST)</th>
                <th class="accent">Aprobado por (Representante Legal)</th>
            </tr>
            <tr>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Nombre:</p>
                    </div>
                    Cargo / Registro:<br>Fecha:
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Nombre:</p>
                    </div>
                    Cargo / Registro:<br>Fecha:
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Nombre:</p>
                    </div>
                    Cargo / Registro:<br>Fecha:
                </td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent" colspan="2">ANEXO 1: FICHA DE TRANSFERENCIA MÉDICA PREHOSPITALARIA (REPORTE MIST)</th>
            </tr>
            <tr>
                <th>Institución / Proyecto: _______________________________</th>
                <th>Fecha: ____/____/20___ Hora incidente: ____:____</th>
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
                <td>Apellidos y Nombres completos:</td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Firma</p>
                    </div>
                </td>
            </tr>
            <tr>
                <td>Cédula / Pasaporte: ________________________</td>
                <td>Edad: _______ años Sexo: [ ] M [ ] F</td>
            </tr>
            <tr>
                <td>Cargo / Área de trabajo: ___________________</td>
                <td>Tipo de Sangre: ________ Alergias: _________________</td>
            </tr>
            <tr>
                <td>Contacto de emergencia (Nombre): ______________________</td>
                <td>Parentesco: _______________ Tel: __________________</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">B. CLASIFICACIÓN DE TRIAJE Y MECANISMO DE LESIÓN / EVENTO (M)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Prioridad asignada: [ ] ROJO (Crítico) [ ] AMARILLO (Urgente) [ ] VERDE (Leve)</th>
            </tr>
            <tr>
                <td>Tipo de evento: [ ] Trauma / Caída [ ] Accidente vial [ ] Clínico / Cardiovascular [ ] Quemadura [ ] Otro: __________</td>
            </tr>
            <tr>
                <td>
                    M – Mecanismo de lesión / Enfermedad actual (descripción breve y hora de inicio de síntomas):
                    <div style="text-align: center;">
                        <p class="sign">Firma</p>
                    </div>
                    <div style="text-align: center;">
                        <p class="sign">Firma</p>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">C. HALLAZGOS CLÍNICOS Y LESIONES ENCONTRADAS (I)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <td>Estado neurológico inicial (AVDI): [ ] Alerta [ ] Respuesta Verbal [ ] Respuesta al Dolor [ ] Inconsciente</td>
            </tr>
            <tr>
                <td>
                    I – Lesiones identificadas / Síntomas principales (ubicación anatómica, sangrado, deformidad, dolor):
                    <div style="text-align: center;">
                        <p class="sign">Firma</p>
                    </div>
                    <div style="text-align: center;">
                        <p class="sign">Firma</p>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">D. MONITOREO DE SIGNOS VITALES (S)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Hora</th>
                <th class="accent">FC (lpm)</th>
                <th class="accent">FR (rpm)</th>
                <th class="accent">TA (mmHg)</th>
                <th class="accent">SpO2 (%)</th>
                <th class="accent">Temp (°C)</th>
                <th class="accent">Glucemia</th>
                <th class="accent">Pupilas</th>
            </tr>
            <tr>
                <td>____:____</td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>____:____</th>
                <th style="height: 20px;"></th>
                <th style="height: 20px;"></th>
                <th style="height: 20px;"></th>
                <th style="height: 20px;"></th>
                <th style="height: 20px;"></th>
                <th style="height: 20px;"></th>
                <th style="height: 20px;"></th>
            </tr>
            <tr>
                <td>____:____</td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">E. TRATAMIENTO Y PROCEDIMIENTOS APLICADOS EN EL SITIO (T)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <td>Procedimientos realizados:<br>[ ] Control de hemorragia / Vendaje [ ] Torniquete (Hora colocación: ____:____) [ ] Collarín cervical / Tabla espinal<br>[ ] Oxígeno (____ L/min) [ ] RCP / Uso de DEA (N.º descargas: ____) [ ] Curación / Inmovilización férula</td>
            </tr>
            <tr>
                <td>Medicación / Soluciones administradas (fármaco, dosis, vía y hora): ______________________________________________</td>
            </tr>
            <tr>
                <th>Antecedentes médicos relevantes conocidos (HTA, Diabetes, Cardiopatías, etc.): ____________________________________</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">F. DATOS DE EVACUACIÓN Y ENTREGA DEL PACIENTE</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <td>Unidad / Ambulancia receptora: ______________________</td>
                <td>Institución (MSP/IESS/Bomberos/Privada): ______________</td>
            </tr>
            <tr>
                <td>Hospital / Centro de destino: ________________________</td>
                <td>Hora de salida de ambulancia: ____:____</td>
            </tr>
            <tr>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Entrega (Médico / Líder APH)</p>
                    </div>
                    Nombre y C.I.:
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Recibe (Paramédico / Médico Ambulancia)</p>
                    </div>
                    Nombre y Registro:
                </td>
            </tr>
        </tbody>
    </table>

    <p class="note">

    </p>
</body>

</html>
