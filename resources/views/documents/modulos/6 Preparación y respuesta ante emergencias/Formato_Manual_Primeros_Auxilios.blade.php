<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MANUAL DE PRIMEROS AUXILIOS Y ATENCIÓN BÁSICA DE EMERGENCIAS</title>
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
                    <p style="text-align: center; font-weight: bold;">MANUAL DE PRIMEROS AUXILIOS Y ATENCIÓN BÁSICA DE EMERGENCIAS</p>
                    <p style="text-align: center; font-size: 8pt; color: gray;">SISTEMA DE GESTIÓN DE SEGURIDAD Y SALUD EN EL TRABAJO</p>
                </td>
                <th style="width: 25%;">Código: SST-MAN-PA-001<br>Versión: 01</th>
            </tr>
            <tr>
                <th>Fecha: ____/____/2026</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">1. OBJETIVO, ALCANCE Y DATOS DE LA INSTITUCIÓN</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <td><b>Razón Social / Institución:</b> [Completar nombre de la empresa o institución]</td>
                <td><b>RUC:</b> [Completar RUC]</td>
            </tr>
            <tr>
                <td><b>Dirección / Ubicación:</b> [Provincia, Cantón, Parroquia, Calle y Referencia]</td>
                <td><b>Teléfono Emergencia:</b> [Teléfono interno / ECU 9-1-1]</td>
            </tr>
            <tr>
                <td><b>Responsable Médico / SST:</b> [Nombre completo y registro profesional]</td>
                <td><b>Líder de Brigada:</b> [Nombre completo del líder]</td>
            </tr>
            <tr>
                <td><b>Alcance y Población:</b> Aplica a trabajadores, contratistas, estudiantes y visitantes dentro de las instalaciones.</td>
                <td><b>Vigencia / Revisión:</b> Anual o tras actualización normativa</td>
            </tr>
        </tbody>
    </table>

    <p>
        <b>Objetivo:</b> Establecer lineamientos claros, estandarizados y seguros para brindar atención inmediata y temporal a personas lesionadas o con enfermedad súbita en el lugar del incidente, preservando la vida, evitando complicaciones y asegurando su derivación oportuna a servicios médicos especializados.
    </p>

    <table>
        <thead>
            <tr>
                <th class="accent">2. PRINCIPIOS GENERALES DE ACTUACIÓN (MÉTODO PAS Y BIOSEGURIDAD)</th>
            </tr>
        </thead>
    </table>

    <ul>
        <li>
            <b>Bioseguridad Obligatoria:</b> Antes de tocar al paciente, colocarse guantes de nitrilo/látex, mascarilla y gafas de protección. Evitar el contacto directo con sangre o fluidos corporales.
        </li>
        <li>
            <b>P - PROTEGER:</b> Asegurar la escena para el auxiliador, la víctima y terceros (cortar corriente eléctrica, apagar maquinaria, señalar vías, ventilar el área). No mover al paciente salvo peligro inminente de muerte.
        </li>
        <li>
            <b>A - ALERTAR:</b> Activar la brigada interna de primeros auxilios y llamar inmediatamente al ECU 9-1-1 indicando ubicación exacta, tipo de emergencia, número de víctimas y estado general.
        </li>
        <li>
            <b>S - SOCORRER:</b> Evaluar el estado de conciencia y respiración, aplicar los protocolos básicos descritos en este manual y acompañar al paciente hasta la llegada de la ambulancia.
        </li>
    </ul>

    <table>
        <thead>
            <tr>
                <th class="accent">3. EVALUACIÓN PRIMARIA DEL PACIENTE (ENFOQUE XABCDE)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Sigla</th>
                <th class="accent">Parámetro a Evaluar</th>
                <th class="accent">Acción Inmediata de Primeros Auxilios</th>
            </tr>
            <tr>
                <th>X</th>
                <th>Hemorragias Exanguinantes</th>
                <td>Detener sangrados masivos de inmediato mediante presión directa firme, vendaje compresivo o torniquete táctico en extremidades.</td>
            </tr>
            <tr>
                <th>A</th>
                <th>Vía Aérea y Control Cervical</th>
                <td>Verificar si habla o tiene la vía libre. Si hay sospecha de trauma (caída, choque), inmovilizar manualmente cabeza y cuello.</td>
            </tr>
            <tr>
                <th>B</th>
                <th>Respiración (Ventilación)</th>
                <td>Observar expansión del tórax y escuchar/sentir respiración durante máximo 10 segundos (Ver, Oír, Sentir).</td>
            </tr>
            <tr>
                <th>C</th>
                <th>Circulación y Perfusión</th>
                <td>Verificar pulso carotídeo/radial, coloración y temperatura de la piel, y signos de shock (palidez, sudoración fría).</td>
            </tr>
            <tr>
                <th>D</th>
                <th>Déficit Neurológico</th>
                <td>Evaluar nivel de respuesta con escala AVDI (Alerta, responde a Voz, responde al Dolor, Inconsciente) y simetría pupilar.</td>
            </tr>
            <tr>
                <th>E</th>
                <th>Exposición y Control Térmico</th>
                <td>Descubrir únicamente la zona lesionada para evaluarla y cubrir al paciente con manta térmica para prevenir hipotermia.</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">4. PROTOCOLOS ESPECÍFICOS DE ATENCIÓN PREHOSPITALARIA</th>
            </tr>
        </thead>
    </table>

    <h3>4.1. Reanimación Cardiopulmonar (RCP) en Adultos y Uso de DEA</h3>

    <ul>
        <li>
            <b>Identificación:</b> Paciente inconsciente que no responde a estímulos y no respira o solo jadea/boquea.
        </li>
        <li>
            <b>Activación:</b> Llamar al 9-1-1 y solicitar el Desfibrilador Externo Automático (DEA) de inmediato.
        </li>
        <li>
            <b>Compresiones Torácicas:</b> Colocar el talón de una mano en el centro del pecho (mitad inferior del esternón) y la otra encima. Comprimir fuerte y rápido a un ritmo de 100 a 120 compresiones por minuto, con profundidad de 5 a 6 cm, permitiendo la reexpansión completa del tórax.
        </li>
        <li>
            <b>Uso del DEA:</b> Encender el equipo, colocar los parches sobre el pecho seco según los gráficos, alejarse mientras analiza el ritmo y presionar descarga si el equipo lo indica. Reiniciar compresiones de inmediato.
        </li>
    </ul>

    <h3>4.2. Obstrucción de la Vía Aérea por Cuerpo Extraño (OVACE / Atragantamiento)</h3>

    <ul>
        <li>
            <b>Obstrucción Leve (tos efectiva):</b> Animar a la persona a seguir tosiendo con fuerza. No golpear la espalda mientras pueda toser o hablar.
        </li>
        <li>
            <b>Obstrucción Grave (no habla, no tose, manos al cuello):</b> Aplicar la Maniobra de Heimlich: situarse detrás del paciente, rodear su cintura, colocar un puño cerrado justo encima del ombligo (debajo del esternón), sujetarlo con la otra mano y realizar compresiones abdominales rápidas hacia adentro y hacia arriba hasta expulsar el objeto.
        </li>
        <li>
            <b>Si pierde la conciencia:</b> Recostar suavemente en el suelo, activar el 9-1-1 e iniciar RCP.
        </li>
    </ul>

    <h3>4.3. Control de Hemorragias y Heridas</h3>

    <ul>
        <li>
            <b>Presión Directa:</b> Cubrir la herida con gasas estériles o paño limpio y presionar firmemente con ambas manos durante al menos 5 a 10 minutos sin retirar las gasas empapadas (colocar nuevas encima).
        </li>
        <li>
            <b>Vendaje Compresivo:</b> Fijar las gasas con venda elástica manteniendo presión firme sin cortar la circulación distal.
        </li>
        <li>
            <b>Torniquete (solo extremidades con sangrado masivo que no cede):</b> Colocar 5 a 7 cm por encima de la herida (nunca sobre articulaciones), ajustar hasta detener el sangrado y anotar la hora exacta de colocación.
        </li>
        <li>
            <b>Objetos Empalados:</b> Nunca retirar objetos incrustados; estabilizarlos alrededor con gasas y vendar para evitar movimiento durante el traslado.
        </li>
    </ul>

    <h3>4.4. Quemaduras (Térmicas, Químicas y Eléctricas)</h3>

    <ul>
        <li>
            <b>Térmicas:</b> Retirar fuente de calor, quitar joyas/relojes antes de que inflame, enfriar la zona con agua limpia a temperatura ambiente durante 15-20 minutos. Cubrir con gasa estéril húmeda o plástico limpio sin apretar. No aplicar cremas, pasta dental, aceites ni reventar ampollas.
        </li>
        <li>
            <b>Químicas:</b> Usar guantes, retirar ropa contaminada y lavar con abundante agua corriente continua durante al menos 20 minutos (si es polvo seco, cepillar antes de mojar).
        </li>
        <li>
            <b>Eléctricas:</b> Desconectar primero la fuente eléctrica antes de tocar a la víctima. Evaluar signos vitales (riesgo de paro cardiorrespiratorio) y cubrir puntos de entrada y salida.
        </li>
    </ul>

    <h3>4.5. Fracturas, Esguinces y Traumatismos</h3>

    <ul>
        <li>
            <b>Inmovilización:</b> No intentar acomodar o reducir huesos deformados. Inmovilizar la extremidad en la posición encontrada abarcando las articulaciones proximal y distal mediante férulas rígidas o improvisadas.
        </li>
        <li>
            <b>Trauma Craneoencefálico o de Columna:</b> No mover al paciente. Mantener alineación manual de cabeza y cuello hasta que llegue personal con tabla espinal y collarín cervical.
        </li>
    </ul>

    <h3>4.6. Emergencias Clínicas Frecuentes (Síncope, Convulsiones, SCA, ACV, Glucemia)</h3>

    <ul>
        <li>
            <b>Desmayo / Síncope:</b> Recostar boca arriba, elevar las piernas unos 30 cm si no hay trauma, aflojar prendas ajustadas y ventilar el ambiente.
        </li>
        <li>
            <b>Convulsiones:</b> Proteger la cabeza con algo blando, retirar objetos cercanos, girar de lado (posición lateral de seguridad) al ceder los movimientos. No introducir objetos ni dedos en la boca ni sujetar extremidades.
        </li>
        <li>
            <b>Dolor Torácico (Sospecha de Infarto / SCA):</b> Mantener en reposo absoluto sentado o semisentado (45°), aflojar ropa, llamar al 9-1-1 y tener el DEA cerca.
        </li>
        <li>
            <b>Sospecha de ACV (Escala CAMALEÓN):</b> Evaluar Cara colgada, Mano pesada/débil y Lengua trabada. Si aparece alguno, llamar al 9-1-1 de inmediato y anotar la hora exacta de inicio de síntomas. No dar agua ni alimentos.
        </li>
        <li>
            <b>Hipoglucemia (paciente consciente con sudoración, temblor, confusión):</b> Administrar 15 g de azúcar de absorción rápida (medio vaso de jugo azucarado o agua con 3 cucharaditas de azúcar) y reevaluar a los 15 minutos. Si está inconsciente, no dar nada por boca y llamar al 9-1-1.
        </li>
    </ul>

    <table>
        <thead>
            <tr>
                <th class="accent">5. DOTACIÓN MÍNIMA DEL BOTIQUÍN DE PRIMEROS AUXILIOS (REFERENCIA SST ECUADOR)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Insumo / Material Médico</th>
                <th class="accent">Cantidad Mínima</th>
                <th class="accent">Uso Principal</th>
            </tr>
            <tr>
                <td>Guantes de nitrilo / látex descartables</td>
                <td>10 pares</td>
                <td>Bioseguridad y barrera de protección</td>
            </tr>
            <tr>
                <td>Mascarillas quirúrgicas / N95 y gafas protectoras</td>
                <td>5 unidades / 2</td>
                <td>Protección respiratoria y ocular</td>
            </tr>
            <tr>
                <td>Gasas estériles (10x10 cm) y apósitos estériles</td>
                <td>20 sobres / 5 unid.</td>
                <td>Limpieza y compresión de heridas</td>
            </tr>
            <tr>
                <td>Vendas elásticas y vendas de gasa (varios tamaños)</td>
                <td>6 rollos</td>
                <td>Sujeción de apósitos e inmovilización</td>
            </tr>
            <tr>
                <td>Esparadrapo hipoalergénico / micropore</td>
                <td>2 rollos</td>
                <td>Fijación de gasas y vendajes</td>
            </tr>
            <tr>
                <td>Solución salina (Cloruro de sodio 0.9% - 250/500 ml)</td>
                <td>2 frascos</td>
                <td>Lavado de heridas y ojos</td>
            </tr>
            <tr>
                <td>Antiséptico tópico (Clorhexidina o Yodopovidona)</td>
                <td>1 frasco</td>
                <td>Desinfección peri-herida</td>
            </tr>
            <tr>
                <td>Tijera punta roma (uso médico) y pinza</td>
                <td>1 unidad c/u</td>
                <td>Corte de ropa y vendajes</td>
            </tr>
            <tr>
                <td>Termómetro digital, tensiómetro y pulsioxímetro</td>
                <td>1 unidad c/u</td>
                <td>Control de signos vitales básicos</td>
            </tr>
            <tr>
                <td>Manta térmica aluminizada y férulas moldeables</td>
                <td>2 mantas / 2 férulas</td>
                <td>Prevención de hipotermia e inmovilización</td>
            </tr>
        </tbody>
    </table>

    <p class="note">
        <b>Nota importante:</b> El botiquín básico de brigada no debe contener medicamentos orales de libre consumo (analgésicos, antibióticos, antiinflamatorios) sin prescripción ni supervisión del Médico Ocupacional.
    </p>

    <table>
        <thead>
            <tr>
                <th class="accent">6. DIRECTORIO DE EMERGENCIAS (ECUADOR) Y APROBACIÓN</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Entidad / Servicio</th>
                <th class="accent">Teléfono</th>
                <th class="accent">Ubicación / Referencia Local</th>
            </tr>
            <tr>
                <td>Sistema Integrado de Seguridad ECU 9-1-1</td>
                <th>9-1-1</th>
                <td>Atención integral (Ambulancias, Bomberos, Policía)</td>
            </tr>
            <tr>
                <td>Cruz Roja Ecuatoriana / Ambulancia Local</td>
                <th>131 / [Local]</th>
                <td>[Completar base más cercana]</td>
            </tr>
            <tr>
                <td>Centro de Salud / Hospital IESS o MSP cercano</td>
                <th>[Completar]</th>
                <td>[Nombre, dirección y tiempo de traslado]</td>
            </tr>
            <tr>
                <td>Dispensario Médico Interno / Responsable SST</td>
                <th>[Extensión / Cel]</th>
                <td>[Ubicación del tópico en la empresa]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th>ELABORADO POR (Médico / Técnico SST)</th>
                <th>REVISADO POR (Líder de Brigada / Comité)</th>
                <th>APROBADO POR (Representante Legal)</th>
            </tr>
            <tr>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Nombre:</p>
                    </div>
                    Cargo / Registro:
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Nombre:</p>
                    </div>
                    Cargo / Registro:
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Nombre:</p>
                    </div>
                    Cargo / Registro:
                </td>
            </tr>
        </tbody>
    </table>

    <p class="note">

    </p>
</body>

</html>
