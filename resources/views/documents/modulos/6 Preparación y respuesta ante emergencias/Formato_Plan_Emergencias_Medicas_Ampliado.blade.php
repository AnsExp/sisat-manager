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
                    <p style="text-align: center; font-size: 8pt; color: gray;">PROTOCOLOS CLÍNICOS, TRAUMÁTICOS Y DE DERIVACIÓN ASISTENCIAL</p>
                </td>
                <th style="width: 25%;">Código: SST-PEM-002<br>Versión: 02</th>
            </tr>
            <tr>
                <th>Fecha: [DD/MM/AAAA]</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">1. DATOS GENERALES Y COBERTURA ASISTENCIAL</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Razón Social / Institución:</th>
                <td>[Nombre completo de la empresa o institución]</td>
            </tr>
            <tr>
                <th>Dirección Exacta y Referencias:</th>
                <td>[Provincia, cantón, parroquia, calles y punto de acceso para ambulancias]</td>
            </tr>
            <tr>
                <th>Responsable Médico / SST:</th>
                <td>[Nombre, cargo, registro profesional y teléfono de contacto 24/7]</td>
            </tr>
            <tr>
                <th>Población Cubierta:</th>
                <td>[N.° de trabajadores, contratistas y visitantes promedio diario]</td>
            </tr>
            <tr>
                <th>Red Asistencial / Seguros:</th>
                <td>[Convenio con clínica privada, póliza de accidentes o red pública IESS/MSP]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">2. MATRIZ DE IDENTIFICACIÓN DE EMERGENCIAS MÉDICAS</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Emergencia Médica</th>
                <th class="accent">Factores Desencadenantes</th>
                <th class="accent">Probabilidad</th>
                <th class="accent">Nivel de Riesgo</th>
            </tr>
            <tr>
                <th>Síndrome Coronario Agudo (SCA)</th>
                <td>Estrés laboral, esfuerzo físico intenso, antecedentes cardiovasculares</td>
                <td>[Media]</td>
                <td>[Alto]</td>
            </tr>
            <tr>
                <th>Accidente Cerebrovascular (ACV)</th>
                <td>Hipertensión arterial no controlada, estrés agudo, antecedentes vasculares</td>
                <td>[Baja]</td>
                <td>[Alto]</td>
            </tr>
            <tr>
                <th>Hipoglucemia / Hiperglucemia</th>
                <td>Diabetes mellitus, ayuno prolongado, omisión o exceso de medicación</td>
                <td>[Media]</td>
                <td>[Medio]</td>
            </tr>
            <tr>
                <th>Quemaduras (Térmicas / Eléctricas / Químicas)</th>
                <td>Contacto con superficies calientes, arcos eléctricos, manipulación de químicos</td>
                <td>[Media]</td>
                <td>[Alto]</td>
            </tr>
            <tr>
                <th>Accidentes en Automóvil o Motocicleta</th>
                <td>Desplazamientos in itinere, traslados laborales, logística vehicular</td>
                <td>[Media]</td>
                <td>[Alto]</td>
            </tr>
            <tr>
                <th>Traumatismos y Fracturas</th>
                <td>Caídas al mismo o distinto nivel, atrapamientos, golpes con objetos</td>
                <td>[Alta]</td>
                <td>[Alto]</td>
            </tr>
            <tr>
                <th>Heridas y Hemorragias</th>
                <td>Manipulación de herramientas cortopunzantes, maquinaria</td>
                <td>[Media]</td>
                <td>[Medio]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">3. RECURSOS MÉDICOS Y BRIGADA DE PRIMEROS AUXILIOS</th>
            </tr>
        </thead>
    </table>

    <ul>
        <li>
            <b>Tópico / Área de Estabilización:</b> [Ubicación exacta dentro de las instalaciones, camilla fija, lavamanos e iluminación].
        </li>
        <li>
            <b>Equipamiento Biomédico y Reanimación:</b> [Desfibrilador Externo Automático (DEA), tensiómetro, pulsioxímetro, glucómetro con tirillas, termómetro, tanque de oxígeno portátil con cánula/mascarilla].
        </li>
        <li>
            <b>Inmovilización y Traslado:</b> [Camilla rígida (tabla espinal) con sujetadores tipo araña, inmovilizadores laterales de cabeza, collarín cervical ajustable, férulas rígidas/moldeables].
        </li>
        <li>
            <b>Botiquines de Primeros Auxilios:</b> [Cantidad y ubicación exacta; insumos de curación, solución salina 0.9%, mantas térmicas, glucosa oral/gel, guantes de nitrilo, mascarillas RCP].
        </li>
    </ul>

    <table>
        <tbody>
            <tr>
                <th class="accent">Rol en la Emergencia</th>
                <th class="accent">Responsable Designado</th>
                <th class="accent">Funciones Clave</th>
            </tr>
            <tr>
                <th>Coordinador Médico / SST</th>
                <td>[Nombre y teléfono]</td>
                <td>Lidera la respuesta, activa el ECU 9-1-1, coordina derivación hospitalaria y notifica a familiares.</td>
            </tr>
            <tr>
                <th>Líder de Brigada de Primeros Auxilios</th>
                <td>[Nombre y teléfono]</td>
                <td>Evalúa seguridad de escena, ejecuta valoración primaria (XABCDE) y aplica protocolos clínicos.</td>
            </tr>
            <tr>
                <th>Brigadistas de Apoyo y Logística</th>
                <td>[Nombres]</td>
                <td>Trasladan DEA, botiquín y camilla; despejan accesos y guían al personal paramédico.</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">4. FLUJO GENERAL DE ACTUACIÓN (MÉTODO PAS Y TRIAJE)</th>
            </tr>
        </thead>
    </table>

    <ul>
        <li>
            <b>1. PROTEGER (P):</b> Evaluar riesgos eléctricos, mecánicos, químicos o vehiculares antes de abordar al paciente. Colocarse Equipo de Protección Personal (EPP: guantes y mascarilla).
        </li>
        <li>
            <b>2. ALERTAR (A):</b> Activar la alarma interna y llamar de inmediato al 9-1-1 indicando ubicación exacta, tipo de evento, número de afectados, estado de conciencia y respiración.
        </li>
        <li>
            3. SOCORRER (S) - Clasificación por Prioridad (Triaje):
        </li>
        <li>
            <b>Prioridad I (Rojo - Crítico):</b> Paro cardiorrespiratorio, dolor torácico agudo, déficit neurológico súbito (ACV), hemorragia exanguinante, quemaduras extensas/vía aérea, politrauma grave. Traslado inmediato.
        </li>
        <li>
            <b>Prioridad II (Amarillo - Urgente):</b> Fracturas cerradas, quemaduras moderadas sin compromiso respiratorio, hiperglucemia sin alteración de conciencia. Estabilización y traslado asistido.
        </li>
        <li>
            <b>Prioridad III (Verde - Leve):</b> Heridas superficiales, contusiones menores, hipoglucemia leve en paciente consciente y cooperador. Atención en tópico y observación.
        </li>
    </ul>

    <table>
        <thead>
            <tr>
                <th class="accent">5. PROTOCOLOS ESPECÍFICOS DE ATENCIÓN PREHOSPITALARIA</th>
            </tr>
        </thead>
    </table>

    <h3>5.1. Síndrome Coronario Agudo (SCA / Infarto Agudo de Miocardio)</h3>

    <ul>
        <li>
            <b>Signos de alarma:</b> Dolor o presión opresiva en el centro del pecho (&gt;5 min) que puede irradiarse a brazo izquierdo, cuello, mandíbula o espalda; sudoración fría, palidez, dificultad para respirar, náuseas o mareo.
        </li>
        <li>
            <b>Actuación inmediata:</b> Llamar al 9-1-1 de inmediato. Colocar al paciente en reposo absoluto, en posición semisentada (45°) y aflojar prendas ajustadas. No permitir que camine ni realice esfuerzos.
        </li>
        <li>
            <b>Soporte y monitoreo:</b> Controlar signos vitales (pulso, presión arterial, saturación). Tener el DEA listo junto al paciente. Si el paciente está consciente, sin alergia conocida ni contraindicación médica (úlcera sangrante), administrar ácido acetilsalicílico (aspirina 160–325 mg masticada) según protocolo médico institucional. Si pierde la conciencia y no respira, iniciar RCP de alta calidad y usar el DEA.
        </li>
    </ul>

    <h3>5.2. Accidente Cerebrovascular (ACV / Ictus)</h3>

    <ul>
        <li>
            <b>Identificación rápida (Escala FAST / CAMALEÓN):</b> Cara colgada o asimetría facial al sonreír; debilidad o caída de un brazo/pierna al levantarlos; dificultad para hablar, arrastrar palabras o comprender; aparición brusca de pérdida de visión, equilibrio o cefalea intensa.
        </li>
        <li>
            <b>Actuación inmediata:</b> Llamar al 9-1-1 e informar sospecha de ACV (tiempo-dependiente). Registrar la hora exacta en que iniciaron los síntomas o la última vez que se vio al paciente normal (dato crítico para trombólisis hospitalaria).
        </li>
        <li>
            <b>Cuidados y restricciones:</b> Colocar al paciente acostado con la cabeza y hombros ligeramente elevados (30°) o en posición lateral de seguridad si presenta vómito o somnolencia. NO administrar alimentos, líquidos ni medicamentos por vía oral (riesgo de broncoaspiración). No administrar aspirina.
        </li>
    </ul>

    <h3>5.3. Descompensación Glucémica: Hipoglucemia e Hiperglucemia</h3>

    <ul>
        <li>
            <b>Medición inicial:</b> Si se dispone de glucómetro, realizar punción capilar para confirmar niveles (Hipoglucemia: &lt;70 mg/dL | Hiperglucemia: &gt;180–250 mg/dL).
        </li>
        <li>
            <b>Protocolo de Hipoglucemia (Sudoración fría, temblor, confusión, debilidad, hambre intensa):</b> Si el paciente está CONSCIENTE y puede tragar, aplicar la Regla del 15: administrar 15 g de carbohidratos de absorción rápida (medio vaso de jugo azucarado, refresco regular o 3 cucharaditas de azúcar en agua). Reevaluar glucemia a los 15 minutos y repetir si sigue &lt;70 mg/dL. Si está INCONSCIENTE o convulsiona, NO dar nada por boca, colocar en posición lateral de seguridad y llamar al 9-1-1.
        </li>
        <li>
            <b>Protocolo de Hiperglucemia (Sed intensa, micción frecuente, aliento cetónico, náuseas, respiraciones profundas, somnolencia):</b> Mantener al paciente en reposo, hidratar con agua simple (solo si está plenamente consciente y sin náuseas/vómito). No administrar insulina sin prescripción y supervisión médica directa. Solicitar traslado médico urgente si hay confusión, vómito o respiración agitada.
        </li>
    </ul>

    <h3>5.4. Quemaduras (Térmicas, Eléctricas y Químicas)</h3>

    <ul>
        <li>
            <b>Seguridad y detención del agente:</b> En quemaduras eléctricas, cortar la fuente de energía antes de tocar a la víctima. En quemaduras térmicas, extinguir llamas (detenerse, tirarse y rodar) y retirar anillos, relojes o ropa no adherida antes de que aparezca edema.
        </li>
        <li>
            <b>Enfriamiento y cobertura:</b> Irrigar la zona afectada con abundante agua limpia a temperatura ambiente durante 10 a 20 minutos (en quemaduras químicas, irrigar por al menos 20–30 minutos retirando ropa contaminada). Cubrir suavemente con gasas estériles húmedas o apósitos limpios antiadherentes.
        </li>
        <li>
            <b>Prohibiciones y traslado:</b> NO aplicar hielo directo, cremas, aceites, pasta dental ni remedios caseros. NO reventar ampollas ni desprender ropa pegada a la piel. Trasladar de urgencia (9-1-1) si afecta cara, cuello, manos, pies, genitales, articulaciones, vía aérea (hollín nasal, ronquera) o supera el 10% de superficie corporal.
        </li>
    </ul>

    <h3>5.5. Accidentes de Tránsito en Automóvil o Motocicleta</h3>

    <ul>
        <li>
            <b>Aseguramiento de la escena vial:</b> Estacionar vehículos de apoyo en zona segura, encender luces de emergencia, colocar triángulos reflectivos (mínimo a 50–100 m) y apagar el motor/contacto de los vehículos siniestrados. Activar de inmediato al 9-1-1 (ECU 9-1-1 / Tránsito).
        </li>
        <li>
            <b>Control de hemorragias e inmovilización:</b> Controlar hemorragias externas graves mediante presión directa con gasas/apósitos limpios (o torniquete homologado en extremidades si el sangrado es masivo). Mantener alineación manual de cabeza y cuello (control cervical) ante sospecha de trauma raquimedular.
        </li>
        <li>
            <b>Reglas críticas (Motociclistas y Vehículos):</b> NO retirar el casco a un motociclista accidentado (salvo que esté inconsciente, no respire y sea indispensable para iniciar RCP, realizándolo entre dos socorristas entrenados). NO mover ni extraer a los heridos del vehículo a menos que exista peligro inminente de incendio, explosión o atropello.
        </li>
    </ul>

    <table>
        <thead>
            <tr>
                <th class="accent">6. DIRECTORIO DE EMERGENCIAS Y CENTROS DE DERIVACIÓN (ECUADOR)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Entidad / Centro Asistencial</th>
                <th class="accent">Tipo de Atención / Cobertura</th>
                <th class="accent">Teléfono / Tiempo Estimado</th>
            </tr>
            <tr>
                <th>ECU 9-1-1 (Emergencias Integradas)</th>
                <td>Ambulancias MSP/IESS/Cruz Roja, Bomberos, Tránsito</td>
                <td>9-1-1 (Inmediato)</td>
            </tr>
            <tr>
                <th>Cruz Roja Ecuatoriana</th>
                <td>Atención prehospitalaria y ambulancias</td>
                <td>131 / [Teléfono local]</td>
            </tr>
            <tr>
                <th>Centro de Salud / Dispensario IESS Cercano</th>
                <td>Urgencias de baja y mediana complejidad</td>
                <td>[Nombre, dirección y min.]</td>
            </tr>
            <tr>
                <th>Hospital General (MSP / IESS)</th>
                <td>Trauma, unidad coronaria, ictus y quemados</td>
                <td>[Nombre, dirección y min.]</td>
            </tr>
            <tr>
                <th>Clínica Privada de Convenio / Póliza</th>
                <td>Atención integral según cobertura institucional</td>
                <td>[Nombre, dirección y min.]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">7. REGISTRO POST-EVENTO Y RESPONSABILIDAD</th>
            </tr>
        </thead>
    </table>

    <ul>
        <li>
            <b>Bitácora de Atención Prehospitalaria:</b> Documentar fecha, hora de inicio del evento, signos vitales seriados, procedimientos aplicados, medicación administrada y hora de entrega al personal de ambulancia.
        </li>
        <li>
            <b>Reporte Legal (SST - Ecuador):</b> En caso de accidente laboral o in itinere, notificar el Aviso de Accidente de Trabajo ante el Seguro General de Riesgos del Trabajo del IESS dentro de los 10 días laborables posteriores al evento.
        </li>
    </ul>

    <table>
        <tbody>
            <tr>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Nombre y Firma</p>
                    </div>
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Nombre y Firma</p>
                    </div>
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Nombre y Firma</p>
                    </div>
                </td>
            </tr>
            <tr>
                <th>ELABORADO POR:<br>Responsable Médico / SST</th>
                <th>REVISADO POR:<br>Comité Paritario / Brigada</th>
                <th>APROBADO POR:<br>Representante Legal / Gerencia</th>
            </tr>
        </tbody>
    </table>

    <p class="note">

    </p>
</body>

</html>
