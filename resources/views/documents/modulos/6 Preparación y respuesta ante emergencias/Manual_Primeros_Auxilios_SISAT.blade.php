<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MANUAL DE PRIMEROS AUXILIOS Y RESPUESTA INMEDIATA EN SALUD OCUPACIONAL</title>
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
                <td style="width: 25%; padding: 0;">
                    <img src="{{ public_path('img/sisag-logo.jpeg') }}" alt="Logo SISAG S.A.S." style="width:100%;">
                </td>
                <td style="width: 75%;">
                    <p style="text-align: center; font-weight: bold;">MANUAL DE PRIMEROS AUXILIOS Y RESPUESTA INMEDIATA EN SALUD OCUPACIONAL</p>
                    <p style="text-align: center; font-size: 8pt; color: gray;">Alineado al Reglamento de los Servicios Integrales de Salud en el Trabajo (SISAT) – Acuerdo Ministerial Nro. 00004-2026 (MSP Ecuador)</p>
                </td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">1. IDENTIFICACIÓN DEL ESTABLECIMIENTO Y CODIFICACIÓN SISAT</th>
            </tr>
        </thead>
    </table>

    <p>
        El presente manual forma parte de la estructura documental obligatoria de los Servicios Integrales de Salud en el Trabajo (SISAT), en cumplimiento del Acuerdo Ministerial MSP Nro. 00004-2026 (Registro Oficial Nro. 304). Su nomenclatura responde a la matriz de trazabilidad por componentes del sistema:
    </p>

    <table>
        <tbody>
            <tr>
                <th class="accent">Prefijo del Sistema</th>
                <th class="accent">Código de Componente SISAT</th>
                <th class="accent">Tipo de Documento</th>
                <th class="accent">Correlativo / Código Final</th>
            </tr>
            <tr>
                <td>SISAT<br>(Servicios Integrales de Salud en el Trabajo)</td>
                <td>C6<br>(Diseño de Planes de Emergencia y Contingencia / Respuesta Médica)</td>
                <td>MAN<br>(Manual Técnico Operativo)</td>
                <th>001<br>→ SISAT-C6-MAN-001</th>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Razón Social / Organización:</th>
                <td>[Nombre completo de la empresa o institución]</td>
            </tr>
            <tr>
                <th>RUC / Establecimiento:</th>
                <td>[Número de RUC - Código de establecimiento SRI]</td>
            </tr>
            <tr>
                <th>Categorización SISAT (Acuerdo 00004-2026):</th>
                <td>[ ] Cat. I (1-24 bajo riesgo) [ ] Cat. II (1-49) [ ] Cat. III (50-99) [ ] Cat. IV (100-499) [ ] Cat. V (≥500)</td>
            </tr>
            <tr>
                <th>Dirección y Referencia de Acceso Ambulancia:</th>
                <td>[Provincia, cantón, parroquia, calles principales y punto de referencia]</td>
            </tr>
            <tr>
                <th>Médico Ocupacional / Enfermería / Responsable SST:</th>
                <td>[Nombre completo, registro ACESS y teléfono de contacto 24/7]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">2. OBJETIVO, ALCANCE Y ARTICULACIÓN CON COMPONENTES SISAT</th>
            </tr>
        </thead>
    </table>

    <ul>
        <li>
            <b>Objetivo General:</b> Establecer protocolos estandarizados de atención inmediata, soporte vital básico y estabilización prehospitalaria para trabajadores, contratistas y visitantes ante emergencias médicas o traumáticas en el lugar de trabajo.
        </li>
        <li>
            <b>Alcance:</b> Aplica de forma obligatoria a todo el personal que integra la Brigada de Primeros Auxilios, personal de salud (Médico Ocupacional y Enfermería SISAT) y trabajadores en general de la organización.
        </li>
        <li>
            <b>Articulación Normativa SISAT (Acuerdo MSP 00004-2026):</b> Este manual opera de manera transversal con los siguientes componentes del sistema:
        </li>
    </ul>

    <table>
        <tbody>
            <tr>
                <th class="accent">Componente SISAT</th>
                <th class="accent">Denominación en el Reglamento</th>
                <th class="accent">Vinculación con este Manual</th>
            </tr>
            <tr>
                <th>SISAT-C3</th>
                <td>Comunicación y Capacitación</td>
                <td>Entrenamiento teórico-práctico anual de brigadistas en RCP, DEA, control de hemorragias y triaje.</td>
            </tr>
            <tr>
                <th>SISAT-C5</th>
                <th>Intervención frente a Accidentes de Trabajo</th>
                <th>Atención inicial en el sitio, estabilización y notificación legal ante Riesgos del Trabajo (IESS).</th>
            </tr>
            <tr>
                <th>SISAT-C6</th>
                <td>Diseño de Planes de Emergencia y Contingencia</td>
                <td>Ejecución operativa de primeros auxilios, codificación de gravedad y evacuación médica (MEDEVAC).</td>
            </tr>
            <tr>
                <th>SISAT-C9</th>
                <th>Mantenimiento de Registros</th>
                <th>Archivo confidencial de fichas de atención prehospitalaria (SISAT-C6-REG-001) e inspecciones de botiquín.</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">3. BIOSEGURIDAD, CONDUCTA PAS Y CODIFICACIÓN DE PRIORIDADES</th>
            </tr>
        </thead>
    </table>

    <h3>3.1 Medidas Obligatorias de Bioseguridad</h3>

    <ul>
        <li>
            <b>Precaución Universal:</b> Todo fluido corporal (sangre, saliva, vómito) debe considerarse potencialmente infeccioso.
        </li>
        <li>
            <b>Equipo de Protección Personal (EPP):</b> Colocarse guantes de nitrilo, mascarilla quirúrgica o N95 y gafas de protección antes de tener contacto con el paciente. Desechar el material contaminado en funda roja.
        </li>
    </ul>

    <h3>3.2 Conducta Básica de Actuación (Método PAS)</h3>

    <ol>
        <li>
            <b>PROTEGER (P):</b> Asegurar la escena antes de intervenir (cortar energía eléctrica, detener maquinaria, señalizar tránsito, ventilar gases). Si el entorno es inseguro, no ingresar.
        </li>
        <li>
            <b>ALERTAR (A):</b> Activar la brigada interna y llamar inmediatamente al ECU 9-1-1 indicando ubicación exacta, tipo de evento, número de afectados y estado de conciencia/respiración.
        </li>
        <li>
            <b>SOCORRER (S):</b> Aplicar el triaje de prioridad y ejecutar la evaluación primaria XABCDE sin mover innecesariamente al lesionado.
        </li>
    </ol>

    <h3>3.3 Codificación de Prioridades de Atención (Triaje Prehospitalario SISAT / MSP)</h3>

    <table>
        <tbody>
            <tr>
                <th class="accent">Código / Color</th>
                <th class="accent">Prioridad</th>
                <th class="accent">Criterios Clínicos / Lesiones</th>
                <th class="accent">Acción y Tiempo de Respuesta</th>
            </tr>
            <tr>
                <th>CÓDIGO ROJO<br>(Crítico)</th>
                <th>Prioridad 1<br>(Inmediata)</th>
                <td>Paro cardiorrespiratorio, obstrucción de vía aérea, hemorragia exanguinante, shock, dolor torácico agudo (SCA), déficit neurológico agudo (ACV), trauma craneoencefálico grave.</td>
                <td>Soporte vital inmediato (RCP/DEA/torniquete) y evacuación urgente en ambulancia medicalizada (0 min de espera).</td>
            </tr>
            <tr>
                <th>CÓDIGO AMARILLO<br>(Urgente)</th>
                <th>Prioridad 2<br>(Diferible corta)</th>
                <td>Fracturas cerradas de huesos largos, quemaduras de segundo grado moderadas, heridas profundas con hemorragia controlada, traumatismo moderado sin compromiso vital.</td>
                <td>Estabilización, inmovilización en camilla rígida y traslado asistido a hospital/clínica.</td>
            </tr>
            <tr>
                <th>CÓDIGO VERDE<br>(Leve)</th>
                <th>Prioridad 3<br>(No urgente)</th>
                <td>Cortes superficiales, escoriaciones, contusiones menores, lipotimia recuperada, crisis leve de ansiedad.</td>
                <td>Atención en tópico médico/botiquín SISAT y observación ambulatoria.</td>
            </tr>
            <tr>
                <th>CÓDIGO NEGRO<br>(Fallecido)</th>
                <th>Prioridad 0<br>(Sin vida)</th>
                <td>Ausencia de signos vitales incompatible con la vida o tras RCP fallida declarada por profesional médico.</td>
                <td>No mover el cuerpo; acordonar la escena y notificar a autoridades competentes (ECU 9-1-1 / Fiscalía).</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">4. EVALUACIÓN PRIMARIA SISTEMÁTICA (ENFOQUE XABCDE)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Letra / Fase</th>
                <th class="accent">Qué Evaluar</th>
                <th class="accent">Intervención Inmediata del Primer Respondiente</th>
            </tr>
            <tr>
                <th>X – Hemorragias Exanguinantes</th>
                <td>Sangrado arterial activo o profuso en extremidades o zonas de unión.</td>
                <td>Presión directa firme con gasas estériles, vendaje compresivo o aplicación inmediata de torniquete certificado (anotar hora exacta).</td>
            </tr>
            <tr>
                <th>A – Vía Aérea y Control Cervical</th>
                <th>Permeabilidad de vía aérea (habla/emite sonidos) y sospecha de trauma cervical.</th>
                <th>Maniobra frente-mentón (si no hay trauma) o tracción mandibular con inmovilización manual de cabeza y cuello.</th>
            </tr>
            <tr>
                <th>B – Respiración y Ventilación</th>
                <td>Elevación del tórax, frecuencia respiratoria y esfuerzo ventilatorio (máx. 10 seg).</td>
                <td>Si no respira o solo jadea, iniciar RCP de inmediato. Si respira con dificultad, colocar en posición cómoda y administrar oxígeno si aplica.</td>
            </tr>
            <tr>
                <th>C – Circulación y Perfusión</th>
                <th>Pulso radial/carotídeo, coloración, temperatura y humedad de la piel.</th>
                <th>Controlar sangrados menores, elevar extremidades si no hay trauma y cubrir con manta térmica para prevenir shock.</th>
            </tr>
            <tr>
                <th>D – Déficit Neurológico</th>
                <td>Nivel de conciencia mediante escala AVDI (Alerta, Verbal, Dolor, Inconsciente), pupilas y glucemia.</td>
                <td>Si está inconsciente y respira normalmente (sin trauma), colocar en Posición Lateral de Seguridad (PLS). Evaluar glucemia capilar.</td>
            </tr>
            <tr>
                <th>E – Exposición y Control Térmico</th>
                <th>Lesiones ocultas bajo la ropa (quemaduras, fracturas, objetos empalados).</th>
                <th>Retirar ropa solo en zona lesionada respetando el pudor; abrigar inmediatamente para evitar hipotermia.</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">5. PROTOCOLOS DE ATENCIÓN ANTE EMERGENCIAS FRECUENTES</th>
            </tr>
        </thead>
    </table>

    <h3>5.1 Paro Cardiorrespiratorio (RCP) y Uso del DEA (Código Rojo)</h3>

    <ul>
        <li>
            <b>Reconocimiento:</b> Víctima no responde al llamado ni al estímulo táctil y no respira o solo boquea.
        </li>
        <li>
            <b>Activación:</b> Ordenar a un testigo llamar al 9-1-1 y traer el Desfibrilador Externo Automático (DEA).
        </li>
        <li>
            <b>Compresiones Torácicas:</b> Colocar el talón de una mano en el centro del pecho (mitad inferior del esternón) y la otra encima. Comprimir fuerte (5 a 6 cm) y rápido (100 a 120 compresiones/minuto), permitiendo la reexpansión completa del tórax.
        </li>
        <li>
            <b>Ventilaciones / Solo Manos:</b> Si está entrenado y cuenta con dispositivo de barrera, alternar 30 compresiones y 2 ventilaciones. De lo contrario, realizar RCP continuo solo con las manos sin interrupciones.
        </li>
        <li>
            <b>Uso del DEA:</b> Encender el equipo apenas llegue, adherir los parches en el pecho desnudo y seco según los gráficos, alejar a todos durante el análisis y presionar descarga si el equipo lo indica. Reiniciar RCP inmediatamente.
        </li>
    </ul>

    <h3>5.2 Obstrucción de la Vía Aérea por Cuerpo Extraño – OVACE (Atragantamiento)</h3>

    <ul>
        <li>
            <b>Obstrucción Leve (Tos efectiva):</b> Animar a la persona a seguir tosiendo con fuerza. No dar golpes en la espalda ni ofrecer agua.
        </li>
        <li>
            <b>Obstrucción Grave (Consciente, no habla ni tose, manos al cuello):</b> Aplicar 5 golpes firmes entre los omóplatos seguidos de 5 compresiones abdominales rápidas hacia adentro y arriba (Maniobra de Heimlich) por encima del ombligo. En embarazadas o personas obesas, realizar compresiones en el centro del pecho.
        </li>
        <li>
            <b>Víctima Inconsciente:</b> Recostar cuidadosamente en el suelo, activar el 9-1-1 e iniciar RCP (30:2), revisando la boca antes de ventilar para retirar el objeto solo si es visible.
        </li>
    </ul>

    <h3>5.3 Heridas, Hemorragias y Amputaciones</h3>

    <ul>
        <li>
            <b>Hemorragia Externa:</b> Aplicar presión directa y continua sobre la herida usando gasas o paños limpios. Si se empapan, colocar nuevas gasas encima sin retirar las primeras y fijar con vendaje compresivo.
        </li>
        <li>
            <b>Uso de Torniquete:</b> En hemorragias graves en brazos o piernas que no ceden con presión directa, colocar un torniquete certificado 5 a 7 cm por encima de la herida (nunca sobre articulaciones), ajustar hasta detener el sangrado y anotar la hora exacta de aplicación.
        </li>
        <li>
            <b>Objetos Empalados / Amputaciones:</b> Nunca retirar un objeto clavado; estabilizarlo con gasas alrededor. En amputaciones, envolver la parte amputada en gasa estéril húmeda, introducirla en una bolsa hermética y colocarla sobre hielo (sin contacto directo con el hielo).
        </li>
    </ul>

    <h3>5.4 Quemaduras (Térmicas, Químicas y Eléctricas)</h3>

    <ul>
        <li>
            <b>Quemaduras Térmicas:</b> Retirar de la fuente de calor, quitar anillos o relojes antes de que se inflame la zona y enfriar con agua limpia a temperatura ambiente durante 15 a 20 minutos. Cubrir con gasa estéril húmeda o plástico limpio sin apretar. No aplicar hielo, cremas, pasta dental ni reventar ampollas.
        </li>
        <li>
            <b>Quemaduras Químicas:</b> Si el químico es en polvo, cepillar primero en seco; luego irrigar con abundante agua corriente durante al menos 20 minutos retirando la ropa contaminada.
        </li>
        <li>
            <b>Quemaduras Eléctricas:</b> Cortar la corriente eléctrica antes de tocar a la víctima. Evaluar signos vitales (alto riesgo de arritmias/paro), buscar puntos de entrada y salida de corriente y trasladar siempre a hospital.
        </li>
    </ul>

    <h3>5.5 Traumatismos, Fracturas y Lesión de Columna</h3>

    <ul>
        <li>
            <b>Inmovilización:</b> No intentar alinear ni reducir huesos deformados. Inmovilizar la articulación superior e inferior a la lesión mediante férulas acolchadas.
        </li>
        <li>
            <b>Sospecha de Trauma Cervical/Medular (caídas de altura, accidentes viales):</b> Mantener la cabeza alineada con el eje del cuerpo manualmente hasta colocar collarín cervical y tabla espinal rígida con correas.
        </li>
    </ul>

    <h3>5.6 Emergencias Clínicas Frecuentes</h3>

    <ul>
        <li>
            <b>Síndrome Coronario Agudo (Dolor Torácico):</b> Reposo absoluto en posición semisentada (45°), aflojar prendas ajustadas, activar 9-1-1 y preparar el DEA. No permitir que el paciente camine.
        </li>
        <li>
            <b>Accidente Cerebrovascular – ACV (Escala CAMALEÓN):</b> Evaluar CAra colgada, MAno pesada, LEngua trabada; si presenta alguno, llamar de inmediato al 9-1-1 (ON) y anotar la hora exacta de inicio de síntomas. No administrar alimentos, líquidos ni medicamentos por boca.
        </li>
        <li>
            <b>Convulsiones:</b> Proteger la cabeza de golpes, retirar objetos cercanos y colocar de costado (PLS) una vez cedan los movimientos. No introducir objetos en la boca ni sujetar las extremidades.
        </li>
        <li>
            <b>Hipoglucemia (Paciente consciente):</b> Ante sudoración fría, temblor, confusión y glucemia &lt; 70 mg/dL, aplicar la Regla del 15: administrar 15 g de carbohidratos de absorción rápida (medio vaso de jugo azucarado o 3 cucharaditas de azúcar en agua) y reevaluar a los 15 minutos.
        </li>
    </ul>

    <table>
        <thead>
            <tr>
                <th class="accent">6. DOTACIÓN MÍNIMA DEL BOTIQUÍN DE PRIMEROS AUXILIOS (CODIFICACIÓN SISAT-C6-CHK-001)</th>
            </tr>
        </thead>
    </table>

    <p>
        De conformidad con el Reglamento SISAT (Acuerdo MSP 00004-2026) y el Código del Trabajo del Ecuador, los botiquines deben mantenerse en lugares visibles, señalizados, libres de candados y ser inspeccionados mensualmente mediante el registro SISAT-C6-CHK-001:
    </p>

    <table>
        <tbody>
            <tr>
                <th class="accent">Insumo / Dispositivo Médico</th>
                <th class="accent">Presentación / Especificación</th>
                <th class="accent">Cantidad Mínima Sugerida</th>
            </tr>
            <tr>
                <td>Guantes de examen de nitrilo (sin talco)</td>
                <td>Tallas M y L (pares)</td>
                <td>10 pares</td>
            </tr>
            <tr>
                <th>Mascarillas quirúrgicas / N95 y gafas protectoras</th>
                <th>Desechables / Policarbonato</th>
                <th>10 mascarillas / 2 gafas</th>
            </tr>
            <tr>
                <td>Gasas estériles</td>
                <td>Sobres individuales 10 x 10 cm</td>
                <td>20 sobres</td>
            </tr>
            <tr>
                <th>Apósitos estériles absorbentes</th>
                <th>10 x 20 cm</th>
                <th>6 unidades</th>
            </tr>
            <tr>
                <td>Vendas elásticas y vendas triangulares</td>
                <td>Vendas 3", 4" y 6" + triangular de tela</td>
                <td>6 elásticas / 2 triangulares</td>
            </tr>
            <tr>
                <th>Esparadrapo hipoalergénico y curitas</th>
                <th>Rollo 2.5 cm / Caja de banditas</th>
                <th>2 rollos / 1 caja</th>
            </tr>
            <tr>
                <td>Solución salina fisiológica (Cloruro de Sodio 0.9%)</td>
                <td>Frascos de 250 ml o 500 ml (lavado de heridas/ojos)</td>
                <td>2 frascos</td>
            </tr>
            <tr>
                <th>Antiséptico tópico (Clorhexidina 2% o Yodopovidona)</th>
                <th>Frasco gotero o spray 120 ml</th>
                <th>1 frasco</th>
            </tr>
            <tr>
                <td>Tijera de trauma (punta roma) y pinza</td>
                <td>Acero inoxidable</td>
                <td>1 tijera / 1 pinza</td>
            </tr>
            <tr>
                <th>Manta térmica aluminizada y bolsa roja bioseguridad</th>
                <th>160 x 210 cm / Fundas rojas</th>
                <th>2 mantas / 5 fundas</th>
            </tr>
        </tbody>
    </table>

    <p class="note">
        <b>Nota Restrictiva SISAT:</b> El botiquín básico de primeros auxilios NO debe contener medicamentos orales ni inyectables de administración libre. Toda medicación de urgencia permanece bajo custodia exclusiva del Médico Ocupacional o personal de Enfermería habilitado en el tópico SISAT.
    </p>

    <table>
        <thead>
            <tr>
                <th class="accent">7. DIRECTORIO DE EMERGENCIAS Y REGISTROS ASOCIADOS SISAT</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Entidad / Servicio de Respuesta</th>
                <th class="accent">Teléfono / Canal</th>
                <th class="accent">Observaciones Operativas</th>
            </tr>
            <tr>
                <td>Servicio Integrado de Seguridad ECU 9-1-1</td>
                <th>9-1-1</th>
                <td>Activación única para ambulancias MSP, IESS, Cruz Roja y Bomberos.</td>
            </tr>
            <tr>
                <th>Cuerpo de Bomberos / Policía Nacional</th>
                <th>9-1-1 / [UPC Local]</th>
                <th>Rescate vehicular, incendios, materiales peligrosos y seguridad.</th>
            </tr>
            <tr>
                <td>Establecimiento de Salud Derivación (IESS / MSP)</td>
                <th>[Teléfono directo]</th>
                <td>[Nombre del Hospital / Centro de Salud Tipo C más cercano]</td>
            </tr>
            <tr>
                <th>Tópico Médico SISAT / Responsable SST</th>
                <th>[Extensión / Celular]</th>
                <th>[Nombre del Médico Ocupacional / Enfermero(a) de turno]</th>
            </tr>
        </tbody>
    </table>

    <h3>7.1 Registros y Formatos Vinculados (Trazabilidad SISAT-C9)</h3>

    <ul>
        <li>
            <b>SISAT-C6-REG-001:</b> Ficha de Atención Prehospitalaria y Transferencia Médica (Reporte MIST).
        </li>
        <li>
            <b>SISAT-C6-CHK-001:</b> Lista de Verificación Mensual de Botiquines, DEA y Equipos de Inmovilización.
        </li>
        <li>
            <b>SISAT-C5-REG-001:</b> Registro Interno de Investigación y Reporte de Accidentes de Trabajo (Aviso IESS).
        </li>
    </ul>

    <table>
        <thead>
            <tr>
                <th class="accent">8. CONTROL DE APROBACIÓN Y VIGENCIA DOCUMENTAL</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>ELABORADO POR (Salud Ocupacional)</th>
                <th>REVISADO POR (Seguridad / Comité)</th>
                <th>APROBADO POR (Representante Legal)</th>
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
                <td>Médico Ocupacional / Enfermería SISAT<br>Registro ACESS: [Número]</td>
                <td>Responsable de SST / Comité Paritario<br>Registro MDT: [Número]</td>
                <td>Gerente General / Representante Legal<br>C.I.: [Número]</td>
            </tr>
            <tr>
                <th>Fecha: ____ / ____ / 2026</th>
                <th>Fecha: ____ / ____ / 2026</th>
                <th>Fecha: ____ / ____ / 2026</th>
            </tr>
        </tbody>
    </table>

    <p class="note">

    </p>
</body>

</html>
