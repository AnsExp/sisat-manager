<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PLAN DE EMERGENCIA Y CONTINGENCIA</title>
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
                    <p style="text-align: center; font-weight: bold;">PLAN DE EMERGENCIA Y CONTINGENCIA</p>
                    <p style="text-align: center; font-size: 8pt; color: gray;">SEGURIDAD Y SALUD EN EL TRABAJO (SST)<br>EMPRESA / INSTITUCIÓN: [NOMBRE O RAZÓN SOCIAL DE LA ORGANIZACIÓN]  |  RUC: [0000000000001]<br>Revisado por:<br>[Comité Paritario / Monitor SST]</p>
                </td>
                <th style="width: 25%;">Código: SST-PEC-001<br>Versión: 01<br>Fecha: [DD/MM/AAAA]<br>Elaborado por:</th>
            </tr>
            <tr>
                <th>[Nombre / Técnico o Médico SST]<br>Aprobado por:<br>[Representante Legal]</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">1. DATOS GENERALES DE LA ORGANIZACIÓN</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Campo</th>
                <th class="accent">Información de la Organización</th>
            </tr>
            <tr>
                <th>Razón Social / Nombre Comercial:</th>
                <td>[Completar nombre de la empresa o institución]</td>
            </tr>
            <tr>
                <th>RUC y Actividad Económica (CIIU):</th>
                <th>[Completar RUC y descripción del giro de negocio]</th>
            </tr>
            <tr>
                <th>Dirección Exacta y Referencias:</th>
                <td>[Provincia, Cantón, Parroquia, Calle principal, Secundaria, Nro.]</td>
            </tr>
            <tr>
                <th>Representante Legal:</th>
                <th>[Nombre completo, cédula, teléfono y correo electrónico]</th>
            </tr>
            <tr>
                <th>Responsable de SST / Plan:</th>
                <td>[Nombre completo, registro MDT/SENESCYT, teléfono 24/7]</td>
            </tr>
            <tr>
                <th>Población / Aforo Máximo:</th>
                <th>Trabajadores: [N°] | Visitantes/Clientes: [N°] | Personas con discapacidad/embarazadas: [N°]</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">2. OBJETIVOS Y ALCANCE</th>
            </tr>
        </thead>
    </table>

    <ul>
        <li>
            <b>Objetivo General:</b> Establecer los procedimientos técnicos, operativos y administrativos necesarios para prevenir, controlar y responder de manera oportuna y eficaz ante situaciones de emergencia de origen natural o antrópico, salvaguardando la integridad física de las personas, las instalaciones y la continuidad operativa.
        </li>
        <li>
            <b>Objetivos Específicos:</b> Identificar y evaluar las amenazas presentes; conformar y capacitar a las brigadas de emergencia; establecer protocolos de actuación específicos para incendio, sismo/terremoto, erupción volcánica, inundación y amenaza delincuencial; y ejecutar simulacros periódicos conforme a la normativa nacional vigente.
        </li>
        <li>
            <b>Alcance:</b> Este plan es de cumplimiento obligatorio para todo el personal administrativo, operativo, contratistas, proveedores y visitantes que se encuentren dentro de las instalaciones de [Nombre de la Empresa].
        </li>
    </ul>

    <table>
        <thead>
            <tr>
                <th class="accent">3. IDENTIFICACIÓN Y ANÁLISIS DE AMENAZAS</th>
            </tr>
        </thead>
    </table>

    <p>
        Matriz de evaluación de amenazas identificadas para la instalación (ajustar según inspección técnica):
    </p>

    <table>
        <tbody>
            <tr>
                <th class="accent">Amenaza / Evento Adverso</th>
                <th class="accent">Origen</th>
                <th class="accent">Probabilidad</th>
                <th class="accent">Impacto / Severidad</th>
                <th class="accent">Nivel de Riesgo</th>
            </tr>
            <tr>
                <th>Incendio Estructural / Eléctrico</th>
                <td>Antrópico</td>
                <td>[Media]</td>
                <td>[Alto]</td>
                <th>[ALTO]</th>
            </tr>
            <tr>
                <th>Sismo / Terremoto</th>
                <th>Natural</th>
                <th>[Alta]</th>
                <th>[Alto]</th>
                <th>[CRÍTICO]</th>
            </tr>
            <tr>
                <th>Erupción Volcánica / Caída de Ceniza</th>
                <td>Natural</td>
                <td>[Media]</td>
                <td>[Alto]</td>
                <th>[ALTO]</th>
            </tr>
            <tr>
                <th>Inundación / Lluvias Intensas</th>
                <th>Natural</th>
                <th>[Media]</th>
                <th>[Medio]</th>
                <th>[MEDIO]</th>
            </tr>
            <tr>
                <th>Amenaza Delincuencial / Robo / Asalto</th>
                <td>Antrópico</td>
                <td>[Alta]</td>
                <td>[Alto]</td>
                <th>[CRÍTICO]</th>
            </tr>
            <tr>
                <th>Emergencias Médicas Asociadas</th>
                <th>Antrópico / Natural</th>
                <th>[Media]</th>
                <th>[Alto]</th>
                <th>[ALTO]</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">4. INVENTARIO DE RECURSOS Y EQUIPAMIENTO DE EMERGENCIA</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Categoría</th>
                <th class="accent">Recurso / Equipo</th>
                <th class="accent">Cantidad</th>
                <th class="accent">Ubicación y Estado</th>
            </tr>
            <tr>
                <th>Contra Incendios</th>
                <td>Extintores PQS (10 lb / 20 lb) y CO2 (10 lb)</td>
                <td>[N°]</td>
                <td>[Pasillos, bodega, tablero eléctrico - Vigente]</td>
            </tr>
            <tr>
                <th>Contra Incendios</th>
                <th>Detectores de humo / Alarma sonora y estroboscópica</th>
                <th>[N°]</th>
                <th>[Áreas administrativas y operativas - Operativo]</th>
            </tr>
            <tr>
                <th>Primeros Auxilios</th>
                <td>Botiquín de primeros auxilios equipado, camilla rígida, collarín</td>
                <td>[N°]</td>
                <td>[Enfermería / Recepción - Completo]</td>
            </tr>
            <tr>
                <th>Evacuación</th>
                <th>Luces de emergencia, señalética fotoluminiscente, megáfono</th>
                <th>[N°]</th>
                <th>[Rutas de evacuación y salidas - Operativo]</th>
            </tr>
            <tr>
                <th>Contingencia Especial</th>
                <td>Mascarillas N95, gafas, lonas plásticas, sacos de arena, linternas</td>
                <td>[N°]</td>
                <td>[Bodega de emergencias - Disponible]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">5. ESTRUCTURA ORGANIZACIONAL Y BRIGADAS DE EMERGENCIA</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Rol / Brigada</th>
                <th class="accent">Integrantes Designados</th>
                <th class="accent">Cargo / Área</th>
                <th class="accent">Funciones Principales</th>
            </tr>
            <tr>
                <th>Coordinador General de Emergencias</th>
                <td>[Nombre Titular]<br>[Nombre Suplente]</td>
                <td>[Gerente / Jefe SST]</td>
                <td>Activa el plan, ordena la evacuación total o parcial, coordina con el ECU 9-1-1 y declara el fin de la emergencia.</td>
            </tr>
            <tr>
                <th>Brigada de Evacuación y Rescate</th>
                <td>[Nombre 1]<br>[Nombre 2]</td>
                <th>[Área]</th>
                <th>Guía al personal hacia las salidas de emergencia y Punto de Encuentro; verifica baños y oficinas; toma lista.</th>
            </tr>
            <tr>
                <th>Brigada de Prevención y Combate de Incendios</th>
                <td>[Nombre 1]<br>[Nombre 2]</td>
                <td>[Área]</td>
                <td>Realiza inspecciones preventivas, controla amagos de incendio con extintores y corta suministros de energía y gas.</td>
            </tr>
            <tr>
                <th>Brigada de Primeros Auxilios</th>
                <td>[Nombre 1]<br>[Nombre 2]</td>
                <th>[Área]</th>
                <th>Brinda atención prehospitalaria básica, estabiliza heridos en zona segura y coordina traslado médico.</th>
            </tr>
            <tr>
                <th>Brigada de Seguridad y Comunicación</th>
                <td>[Nombre 1]<br>[Nombre 2]</td>
                <td>[Área]</td>
                <td>Controla accesos perimetrales, resguarda bienes críticos, mantiene comunicación interna y recibe a socorristas.</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">6. PROTOCOLOS DE ACTUACIÓN POR TIPO DE AMENAZA (PLANES DE CONTINGENCIA)</th>
            </tr>
        </thead>
    </table>

    <h3>6.1. Plan de Contingencia en Caso de Incendio</h3>

    <ul>
        <li>
            <b>Antes (Prevención):</b> Mantener extintores cargados, señalizados y despejados; revisar periódicamente instalaciones eléctricas; evitar sobrecarga de tomacorrientes y almacenar sustancias inflamables en áreas ventiladas.
        </li>
        <li>
            <b>Durante (Respuesta):</b> Conservar la calma y activar la alarma de incendios. Si se trata de un amago (fuego incipiente) y está capacitado, utilice el extintor adecuado (PQS o CO2) apuntando a la base del fuego. Si el humo es denso, desplácese agachado cubriendo nariz y boca. Si el fuego no se controla en el primer intento, evacúe inmediatamente cerrando puertas sin seguro. No use ascensores.
        </li>
        <li>
            <b>Después (Recuperación):</b> Permanecer en el Punto de Encuentro hasta que el Cuerpo de Bomberos y el Coordinador autoricen el reingreso. Revisar daños estructurales y recargar extintores utilizados.
        </li>
    </ul>

    <h3>6.2. Plan de Contingencia en Caso de Sismo o Terremoto</h3>

    <ul>
        <li>
            <b>Antes (Prevención):</b> Anclar estanterías, archivadores y equipos pesados a la pared; identificar zonas seguras internas (columnas estructurales, vigas maestras) y mantener libres los pasillos y salidas de emergencia.
        </li>
        <li>
            <b>Durante (Respuesta):</b> Mantener la calma; NO correr ni gritar. Aplicar la técnica de Agacharse, Cubrirse y Sujetarse junto a columnas estructurales o muebles resistentes, lejos de ventanas, vidrios, estanterías altas y cables eléctricos. No abandonar el edificio mientras dure el movimiento telúrico. No usar ascensores.
        </li>
        <li>
            <b>Después (Recuperación):</b> Una vez cesado el sismo, evacuar de forma ordenada hacia el Punto de Encuentro siguiendo las rutas señalizadas. Cortar suministro eléctrico y de gas. Verificar el conteo de personal, atender heridos y mantenerse alerta ante posibles réplicas.
        </li>
    </ul>

    <h3>6.3. Plan de Contingencia en Caso de Erupción Volcánica y Caída de Ceniza</h3>

    <ul>
        <li>
            <b>Antes (Prevención):</b> Monitorear los boletines oficiales del Instituto Geofísico (IG-EPN) y Secretaría Nacional de Gestión de Riesgos (SNGR). Mantener stock de mascarillas N95, gafas protectoras, cinta adhesiva, lonas plásticas y agua potable.
        </li>
        <li>
            <b>Durante (Respuesta):</b> Ante alerta de caída de ceniza: cerrar puertas y ventanas; sellar rendijas con paños húmedos o cinta adhesiva; cubrir equipos electrónicos, maquinaria y reservorios de agua. Utilizar mascarilla N95 y gafas de protección si debe salir. No frotarse los ojos ni usar lentes de contacto. Ante alerta de lahares o flujos piroclásticos (si aplica por zona), evacuar inmediatamente hacia zonas altas establecidas.
        </li>
        <li>
            <b>Después (Recuperación):</b> Limpiar techos, canaletas y patios humedeciendo ligeramente la ceniza antes de barrerla en seco (nunca arrojar ceniza a los desagües o alcantarillas para evitar taponamientos). Revisar filtros de ventilación y vehículos.
        </li>
    </ul>

    <h3>6.4. Plan de Contingencia en Caso de Inundación</h3>

    <ul>
        <li>
            <b>Antes (Prevención):</b> Realizar limpieza periódica de sumideros, canaletas, bajantes y alcantarillas internas; elevar documentación crítica, equipos eléctricos e insumos sobre estanterías altas; disponer de sacos de arena o barreras de contención.
        </li>
        <li>
            <b>Durante (Respuesta):</b> Desconectar inmediatamente el interruptor principal de energía eléctrica si el agua comienza a ingresar a las instalaciones. Evitar caminar o conducir por corrientes de agua en movimiento. Trasladar al personal hacia niveles superiores o evacuar hacia zonas altas seguras siguiendo indicaciones de las autoridades.
        </li>
        <li>
            <b>Después (Recuperación):</b> No restablecer la energía eléctrica hasta que un técnico verifique que las instalaciones estén completamente secas. Desinfectar áreas afectadas por aguas estancadas o servidas para prevenir riesgos biológicos.
        </li>
    </ul>

    <h3>6.5. Plan de Contingencia en Caso de Amenaza Delincuencial (Asalto, Robo o Intrusión)</h3>

    <ul>
        <li>
            <b>Antes (Prevención):</b> Mantener controles de acceso estrictos para visitantes; verificar operatividad de cámaras de videovigilancia, botones de pánico y cerraduras; evitar rutinas predecibles en traslado de valores y mantener discreción sobre información financiera.
        </li>
        <li>
            <b>Durante (Respuesta):</b> Mantener la calma absoluta y no oponer resistencia física ante delincuentes armados. Obedecer las instrucciones con movimientos lentos y visibles; evitar el contacto visual desafiante. Activar el botón de pánico silencioso únicamente si no representa riesgo para la vida. Observar discretamente rasgos físicos, vestimenta, acento o características de vehículos para posterior reporte.
        </li>
        <li>
            <b>Después (Recuperación):</b> Una vez que los agresores se hayan retirado, asegurar las puertas y llamar de inmediato al 9-1-1 (Policía Nacional). No tocar objetos ni alterar la escena del delito. Brindar primeros auxilios y contención emocional al personal afectado.
        </li>
    </ul>

    <table>
        <thead>
            <tr>
                <th class="accent">7. DIRECTORIO TELEFÓNICO DE EMERGENCIAS (ECUADOR)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Institución / Entidad de Socorro</th>
                <th class="accent">Teléfono Nacional</th>
                <th class="accent">Teléfono Local / Sectorial</th>
            </tr>
            <tr>
                <th>Sistema Integrado de Seguridad (Emergencias Generales)</th>
                <th>9-1-1</th>
                <td>9-1-1</td>
            </tr>
            <tr>
                <th>Cuerpo de Bomberos</th>
                <th>102 / 9-1-1</th>
                <th>[Completar Estación más cercana]</th>
            </tr>
            <tr>
                <th>Policía Nacional / UPC del Sector</th>
                <th>101 / 9-1-1</th>
                <td>[Completar UPC del barrio/sector]</td>
            </tr>
            <tr>
                <th>Cruz Roja Ecuatoriana / Ambulancias</th>
                <th>131 / 9-1-1</th>
                <th>[Completar Hospital / Centro de Salud]</th>
            </tr>
            <tr>
                <th>Secretaría Nacional de Gestión de Riesgos (SNGR)</th>
                <th>9-1-1</th>
                <td>[Completar Sala Situacional]</td>
            </tr>
            <tr>
                <th>Empresa Eléctrica (Emergencias y Cortes)</th>
                <th>136</th>
                <th>[Completar Empresa Eléctrica local]</th>
            </tr>
            <tr>
                <th>Empresa Pública de Agua Potable y Alcantarillado</th>
                <th>1800-242424</th>
                <td>[Completar EPMAPS / Empresa local]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">8. PROGRAMA DE CAPACITACIÓN Y SIMULACROS</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Actividad / Tema</th>
                <th class="accent">Dirigido a</th>
                <th class="accent">Frecuencia</th>
                <th class="accent">Fecha Programada</th>
            </tr>
            <tr>
                <th>Socialización del Plan de Emergencia y Rutas de Evacuación</th>
                <td>Todo el personal</td>
                <td>Anual / Inducción</td>
                <td>[Mes / Año]</td>
            </tr>
            <tr>
                <th>Uso y Manejo de Extintores y Prevención de Incendios</th>
                <th>Brigadas y personal</th>
                <th>Anual</th>
                <th>[Mes / Año]</th>
            </tr>
            <tr>
                <th>Primeros Auxilios Básicos y Transporte de Heridos</th>
                <td>Brigada Primeros Auxilios</td>
                <td>Anual</td>
                <td>[Mes / Año]</td>
            </tr>
            <tr>
                <th>Simulacro General (Sismo / Incendio)</th>
                <th>Todo el personal</th>
                <th>Semestral / Anual</th>
                <th>[Mes / Año]</th>
            </tr>
            <tr>
                <th>Simulacro Específico (Erupción Volcánica / Seguridad)</th>
                <td>Todo el personal</td>
                <td>Anual</td>
                <td>[Mes / Año]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">9. ANEXOS OBLIGATORIOS Y FIRMAS DE RESPONSABILIDAD</th>
            </tr>
        </thead>
    </table>

    <ul>
        <li>
            <b>Anexo 1:</b> Plano arquitectónico de Riesgos y Recursos (ubicación de extintores, botiquines, tableros eléctricos y zonas seguras).
        </li>
        <li>
            <b>Anexo 2:</b> Plano de Evacuación (rutas de escape, salidas de emergencia y ubicación del Punto de Encuentro externo).
        </li>
        <li>
            <b>Anexo 3:</b> Registro de asistencia a capacitaciones e informes de evaluación de simulacros.
        </li>
    </ul>

    <table>
        <tbody>
            <tr>
                <th class="accent">ELABORADO POR:</th>
                <th class="accent">REVISADO POR:</th>
                <th class="accent">APROBADO POR:</th>
            </tr>
            <tr>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">[Nombre Completo]</p>
                    </div>
                    Responsable SST / Médico Ocupacional<br>Reg. MDT/SENESCYT: [N°]
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">[Nombre Completo]</p>
                    </div>
                    Presidente Comité Paritario / Monitor SST<br>C.I.: [N°]
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">[Nombre Completo]</p>
                    </div>
                    Representante Legal<br>C.I.: [N°]
                </td>
            </tr>
        </tbody>
    </table>
</body>

</html>
