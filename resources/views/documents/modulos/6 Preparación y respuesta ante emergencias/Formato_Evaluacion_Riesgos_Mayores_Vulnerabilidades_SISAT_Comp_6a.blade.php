<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EVALUACIÓN DE RIESGO DE ACCIDENTES MAYORES, ANÁLISIS DE VULNERABILIDADES Y AMENAZAS</title>
    <style>

        @page {
            size: A4 landscape;
        }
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
                    <p style="text-align: center; font-weight: bold;">EVALUACIÓN DE RIESGO DE ACCIDENTES MAYORES, ANÁLISIS DE VULNERABILIDADES Y AMENAZAS</p>
                </td>
            </tr>
        </tbody>
    </table>

    <p class="note">
        Acuerdo Ministerial Nro. 00004-2026 | Tabla 1 (Art. 15) - Componente 6.a | Tabla 2 (Art. 16): Obligatorio Categorías III, IV y V (y &lt;50 trab. Alto Riesgo)
    </p>

    <table class="wide">
        <tbody>
            <tr>
                <th colspan="2">Razón Social:</th>
                <td colspan="4">[Nombre de la Empresa]</td>
                <th colspan="2">RUC:</th>
                <td colspan="3">[Número de RUC]</td>
                <th colspan="2">Categoría SISAT:</th>
                <td colspan="3">Categoría III (50-99 trab.)</td>
            </tr>
            <tr>
                <th colspan="2">Centro / Planta:</th>
                <td colspan="4">[Nombre del Centro de Trabajo]</td>
                <th colspan="2">Actividad / Riesgo:</th>
                <td colspan="3">[Detalle - Nivel Riesgo]</td>
                <th colspan="2">Nómina Total:</th>
                <td colspan="3">75</td>
            </tr>
            <tr>
                <th colspan="2">Líder Técnico SST:</th>
                <td colspan="4">[Nombre - Reg. SENESCYT]</td>
                <th colspan="2">Apoyo Salud (Médico):</th>
                <td colspan="3">[Nombre - Reg. ACESS]</td>
                <th colspan="2">Fecha Evaluación:</th>
                <td colspan="3">2026-11-27</td>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent" colspan="16">1. MATRIZ DE IDENTIFICACIÓN DE AMENAZAS, VULNERABILIDADES Y RIESGO DE ACCIDENTES MAYORES (COMP. 6.a)</th>
            </tr>
            <tr>
                <th class="accent">Cód.</th>
                <th class="accent">Tipo de Amenaza</th>
                <th class="accent">Escenario / Evento Mayor Identificado</th>
                <th class="accent">Origen</th>
                <th class="accent">Área / Proceso / GES Expuesto</th>
                <th class="accent">Sustancias Peligrosas / Energía Involucrada</th>
                <th class="accent">Probabilidad Amenaza (P) [1-4]</th>
                <th class="accent">Vuln. Personas (Vp) [1-4]</th>
                <th class="accent">Vuln. Recursos y Brigadas (Vr) [1-4]</th>
                <th class="accent">Vuln. Sistemas y Procesos (Vs) [1-4]</th>
                <th class="accent">Índice Vulnerab. Promedio (V)</th>
                <th class="accent">Severidad / Daño Potencial (S) [1-4]</th>
                <th class="accent">Nivel de Riesgo Mayor (P × V × S)</th>
                <th class="accent">Clasificación del Riesgo</th>
                <th class="accent">Controles Preventivos y Mitigación (Plan Emergencia 6.b / MEDEVAC 6.c)</th>
                <th class="accent">Responsable y Plazo</th>
            </tr>
            <tr>
                <td><b>AM-01</b></td>
                <td>Tecnológico / Químico</td>
                <td>Incendio estructural o explosión en almacenamiento de combustibles / inflamables</td>
                <td>Interno</td>
                <td>Bodega Química / Mantenimiento</td>
                <td>GLP, solventes, combustibles líquidos</td>
                <td>3</td>
                <td>3</td>
                <td>2</td>
                <td>3</td>
                <td></td>
                <td>4</td>
                <th></th>
                <th></th>
                <td>Aislamiento, detección temprana humo/gas, red hídrica, brigada contra incendios</td>
                <td>Técnico SST / Q1</td>
            </tr>
            <tr>
                <td><b>AM-02</b></td>
                <td>Tecnológico / Químico</td>
                <td>Fuga o derrame masivo de sustancias tóxicas / corrosivas con nube tóxica</td>
                <td>Interno</td>
                <td>Planta Producción / Laboratorio</td>
                <td>Ácidos, bases, amoníaco / cloro</td>
                <td>2</td>
                <td>4</td>
                <td>3</td>
                <td>3</td>
                <td></td>
                <td>4</td>
                <th></th>
                <th></th>
                <td>Contención secundaria, duchas lavaojos, kit antiderrames, protocolo MEDEVAC toxicológico</td>
                <td>Técnico SST y Médico / Q1</td>
            </tr>
            <tr>
                <td><b>AM-03</b></td>
                <td>Tecnológico / Mecánico</td>
                <td>Falla catastrófica de recipiente a presión / caldera / sistema eléctrico de alta potencia</td>
                <td>Interno</td>
                <td>Cuarto de Máquinas / Subestación</td>
                <td>Vapor a alta presión / 13.8 kV</td>
                <td>2</td>
                <td>3</td>
                <td>2</td>
                <td>3</td>
                <td></td>
                <td>4</td>
                <th></th>
                <th></th>
                <td>Mantenimiento predictivo, válvulas de alivio, bloqueo LOTO, evacuación inmediata</td>
                <td>Jefe Mantenimiento / Q2</td>
            </tr>
            <tr>
                <td><b>AM-04</b></td>
                <td>Natural / Geológico</td>
                <td>Sismo de gran magnitud con colapso parcial de estructuras o caída de estanterías</td>
                <td>Externo</td>
                <td>Todo el Centro de Trabajo</td>
                <td>Energía sísmica estructural</td>
                <td>3</td>
                <td>3</td>
                <td>2</td>
                <td>3</td>
                <td></td>
                <td>4</td>
                <th></th>
                <th></th>
                <td>Anclaje de racks, rutas de evacuación señalizadas, puntos de encuentro, triage médico</td>
                <td>Comité Emergencias / Q1</td>
            </tr>
            <tr>
                <td><b>AM-05</b></td>
                <td>Natural / Hidrometeorológico</td>
                <td>Inundación severa, deslave o tormenta eléctrica con afectación operativa</td>
                <td>Externo</td>
                <td>Áreas bajas / Patios operativos</td>
                <td>Agua, vientos, descargas eléctricas</td>
                <td>2</td>
                <td>2</td>
                <td>2</td>
                <td>3</td>
                <td></td>
                <td>3</td>
                <th></th>
                <th></th>
                <td>Drenajes pluviales, pararrayos, suspensión de trabajos en altura/intemperie</td>
                <td>Técnico SST / Q2</td>
            </tr>
            <tr>
                <td><b>AM-06</b></td>
                <td>Antrópico / Social</td>
                <td>Intrusión armada, robo agravado, sabotaje o conmoción social externa</td>
                <td>Externo</td>
                <td>Accesos / Perímetro / Oficinas</td>
                <td>Violencia física / trauma psicológico</td>
                <td>3</td>
                <td>3</td>
                <td>3</td>
                <td>2</td>
                <td></td>
                <td>3</td>
                <th></th>
                <th></th>
                <td>Control de accesos, protocolo de resguardo seguro, Primeros Auxilios Psicológicos (PAP)</td>
                <td>Seguridad Física y Médico / Q1</td>
            </tr>
            <tr>
                <td><b>AM-07</b></td>
                <td>Sanitario / Biológico</td>
                <td>Brote epidémico agudo o intoxicación alimentaria masiva en comedor institucional</td>
                <td>Mixto</td>
                <td>Comedor / Todas las áreas</td>
                <td>Agentes biológicos / toxinas</td>
                <td>2</td>
                <td>3</td>
                <td>2</td>
                <td>2</td>
                <td></td>
                <td>3</td>
                <th></th>
                <th></th>
                <td>Inspección sanitaria comedor (2.1.e), vigilancia epidemiológica, aislamiento y derivación MSP</td>
                <td>Médico Ocupacional / Continuo</td>
            </tr>
            <tr>
                <td><b>AM-08</b></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <th></th>
                <th></th>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td><b>AM-09</b></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <th></th>
                <th></th>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td><b>AM-10</b></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <th></th>
                <th></th>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td><b>AM-11</b></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <th></th>
                <th></th>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td><b>AM-12</b></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <th></th>
                <th></th>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <th colspan="6">RESUMEN DE ESCENARIOS EVALUADOS Y PROMEDIOS DE VULNERABILIDAD</th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th colspan="2">Insumo obligatorio para Plan de Emergencia (6.b) y MEDEVAC (6.c)</th>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent" colspan="16">2. FIRMAS DE ELABORACIÓN, ARTICULACIÓN MÉDICA Y APROBACIÓN (ART. 42 Y COMP. 6.a)</th>
            </tr>
            <tr>
                <td colspan="4"><b>ELABORADO POR (LÍDER):<br>Técnico / Responsable SST<br>Firma y Registro SENESCYT</b></td>
                <td colspan="4"><b>ARTICULADO CON (APOYO):<br>Médico Ocupacional / Enfermería<br>Firma y Sello ACESS</b></td>
                <td colspan="4"><b>APROBADO POR:<br>Representante Legal / Empleador<br>Firma y Sello Empresa</b></td>
                <td colspan="4"><b>CONOCIMIENTO TRABAJADORES:<br>Comité Paritario / Delegado SST<br>Firma</b></td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent" colspan="5">GUÍA METODOLÓGICA DE VALORACIÓN DE AMENAZAS, VULNERABILIDAD Y RIESGO MAYOR</th>
            </tr>
            <tr>
                <td colspan="5">Escalas técnicas de referencia para diligenciar la Matriz de Evaluación (Componente 6.a - Acuerdo Ministerial Nro. 00004-2026)</td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent" colspan="5">1. ESCALA DE VALORACIÓN DE PROBABILIDAD (P) Y SEVERIDAD / DAÑO POTENCIAL (S)</th>
            </tr>
            <tr>
                <th class="accent">Valor</th>
                <th class="accent">Nivel Probabilidad (P)</th>
                <th class="accent">Criterio de Frecuencia / Antecedentes</th>
                <th class="accent">Nivel Severidad (S)</th>
                <th class="accent">Criterio de Impacto en Personas, Salud e Infraestructura</th>
            </tr>
            <tr>
                <td><b>1</b></td>
                <td><b>Baja / Remota</b></td>
                <td>Nunca ha ocurrido en el sector o probabilidad muy baja en 10 años.</td>
                <td><b>Leve</b></td>
                <td>Lesiones menores sin incapacidad, afectación operativa local &lt; 24h.</td>
            </tr>
            <tr>
                <td><b>2</b></td>
                <td><b>Media / Posible</b></td>
                <td>Ha ocurrido al menos una vez en la industria o existen condiciones latentes.</td>
                <td><b>Moderada</b></td>
                <td>Lesiones con incapacidad temporal, evacuación parcial, daños controlables.</td>
            </tr>
            <tr>
                <td><b>3</b></td>
                <td><b>Alta / Probable</b></td>
                <td>Ha ocurrido en la empresa o zona en los últimos 5 años; condiciones presentes.</td>
                <td><b>Grave</b></td>
                <td>Lesiones graves múltiples, hospitalización, parada operativa prolongada.</td>
            </tr>
            <tr>
                <td><b>4</b></td>
                <td><b>Muy Alta / Inminente</b></td>
                <td>Ocurre con frecuencia o existe amenaza activa comprobada en el entorno.</td>
                <td><b>Catastrófica</b></td>
                <td>Fatalidades, incapacidades permanentes masivas, destrucción grave o daño ambiental mayor.</td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent" colspan="5">2. ESCALA DE ANÁLISIS DE VULNERABILIDAD (Vp: Personas | Vr: Recursos y Brigadas | Vs: Sistemas y Procesos)</th>
            </tr>
            <tr>
                <th class="accent">Valor</th>
                <th class="accent">Nivel Vulnerabilidad</th>
                <th class="accent">Vp – Vulnerabilidad en Personas (Gestión y Capacitación)</th>
                <th class="accent">Vr – Vulnerabilidad en Recursos (Equipos, Botiquines, MEDEVAC)</th>
                <th class="accent">Vs – Vulnerabilidad en Sistemas y Procesos (Continuidad)</th>
            </tr>
            <tr>
                <td><b>1</b></td>
                <td><b>Baja</b></td>
                <td>Personal 100% capacitado en PAP y respuesta; simulacros aprobados; grupos prioritarios mapeados.</td>
                <td>Brigadas aptas médica/psicológicamente (6.e), dotación completa y vigente (6.f), ambulancia/MEDEVAC activo.</td>
                <td>Sistemas redundantes de energía/agua, respaldos críticos y protocolos de parada segura probados.</td>
            </tr>
            <tr>
                <td><b>2</b></td>
                <td><b>Media</b></td>
                <td>Capacitación parcial (&gt;70%); rutas señalizadas pero falta entrenamiento práctico reciente.</td>
                <td>Botiquines y extintores operativos, pero con brechas en equipamiento especializado o tiempos de traslado.</td>
                <td>Existen procedimientos de respaldo, pero dependen de intervención manual o proveedores externos.</td>
            </tr>
            <tr>
                <td><b>3</b></td>
                <td><b>Alta</b></td>
                <td>Capacitación &lt;70%; alta rotación; presencia de personal vulnerable sin plan específico de evacuación.</td>
                <td>Brigada incompleta o sin evaluación de aptitud; insumos insuficientes para eventos con múltiples víctimas.</td>
                <td>Sin redundancia operativa; alta dependencia de líneas vitales vulnerables a corte inmediato.</td>
            </tr>
            <tr>
                <td><b>4</b></td>
                <td><b>Muy Alta</b></td>
                <td>Sin capacitación ni organización de respuesta; desconocimiento total de rutas de evacuación.</td>
                <td>Carencia de equipos de primera respuesta, botiquines desabastecidos o sin red de derivación médica.</td>
                <td>Colapso total del proceso ante falla; ausencia de planes de contingencia o contención primaria.</td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent" colspan="5">3. INTERPRETACIÓN DEL NIVEL DE RIESGO MAYOR (R = P × V × S) [Rango: 1.0 a 64.0]</th>
            </tr>
            <tr>
                <th class="accent">Rango Puntaje</th>
                <th class="accent">Clasificación</th>
                <th class="accent">Color Alerta</th>
                <th class="accent">Nivel de Prioridad</th>
                <th class="accent">Directriz de Acción Obligatoria en el SISAT (Art. 42)</th>
            </tr>
            <tr>
                <td><b>32.0 – 64.0</b></td>
                <th>CRÍTICO</th>
                <td>Rojo</td>
                <td><b>Prioridad 1 (Inmediata)</b></td>
                <td>Intervención inmediata antes de continuar operaciones críticas; actualización urgente de Plan Emergencia (6.b) y MEDEVAC (6.c).</td>
            </tr>
            <tr>
                <td><b>18.0 – 31.9</b></td>
                <th>ALTO</th>
                <td>Naranja / Amarillo</td>
                <td><b>Prioridad 2 (Corto Plazo)</b></td>
                <td>Implementar medidas de ingeniería/administrativas en el trimestre; reforzar entrenamiento de brigadas (6.d) y simulacros (6.g).</td>
            </tr>
            <tr>
                <td><b>8.0 – 17.9</b></td>
                <th>MEDIO</th>
                <td>Amarillo Claro</td>
                <td><b>Prioridad 3 (Mediano Plazo)</b></td>
                <td>Mantener controles actuales, ejecutar inspecciones periódicas (6.f) y capacitación preventiva anual.</td>
            </tr>
            <tr>
                <td><b>1.0 – 7.9</b></td>
                <th>BAJO</th>
                <td>Verde</td>
                <td><b>Prioridad 4 (Rutinario)</b></td>
                <td>Monitoreo anual durante la revisión del Plan de Emergencia y actualización de la Matriz IPER.</td>
            </tr>
        </tbody>
    </table>
</body>

</html>
