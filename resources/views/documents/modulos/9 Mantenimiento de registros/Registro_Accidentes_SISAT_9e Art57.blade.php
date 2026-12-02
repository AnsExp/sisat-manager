<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REGISTRO DE INVESTIGACIÓN, REPORTE Y DATOS DE PRESUNTOS ACCIDENTES DE TRABAJO Y ACCIDENTES CALIFICADOS</title>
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
                    <p style="text-align: center; font-weight: bold;">REGISTRO DE INVESTIGACIÓN, REPORTE Y DATOS DE PRESUNTOS ACCIDENTES DE TRABAJO Y ACCIDENTES CALIFICADOS</p>
                </td>
            </tr>
        </tbody>
    </table>

    <p class="note">
        Acuerdo Ministerial Nro. 00004-2026 (MSP) | Tabla 1 (Art. 15) – Componente 9.e | Tabla 2 (Art. 16) | Arts. 10.3, 37, 38, 40, 42, 45 y 46.1 | Resolución C.D. 513 IESS (Art. 57)
    </p>

    <table class="wide">
        <tbody>
            <tr>
                <td colspan="3"><b>RAZÓN SOCIAL / INSTITUCIÓN:</b></td>
                <td colspan="6">[Completar Razón Social]</td>
                <td colspan="3"><b>RUC:</b></td>
                <td colspan="5">[Número de RUC]</td>
                <td colspan="4"><b>CATEGORÍA SISAT (Art. 14):</b></td>
                <td colspan="6">Categoría III (50-99 trab.)</td>
            </tr>
            <tr>
                <td colspan="3"><b>CENTRO DE TRABAJO / SEDE:</b></td>
                <td colspan="6">[Sede / Planta]</td>
                <td colspan="3"><b>UNICÓDIGO ACESS:</b></td>
                <td colspan="5">[Código ACESS]</td>
                <td colspan="4"><b>NIVEL DE RIESGO LABORAL:</b></td>
                <td colspan="6">Alto</td>
            </tr>
            <tr>
                <td colspan="3"><b>RESPONSABLE SST (LÍDER):</b></td>
                <td colspan="6">[Nombre Técnico/Monitor SST]</td>
                <td colspan="3"><b>MÉDICO OCUPACIONAL (GESTOR):</b></td>
                <td colspan="5">[Nombre Médico SISAT]</td>
                <td colspan="4"><b>PERÍODO / AÑO DE REGISTRO:</b></td>
                <td colspan="6">2026</td>
            </tr>
        </tbody>
    </table>

    <p class="note">
        CONFIDENCIALIDAD CLÍNICA Y PROTECCIÓN DE DATOS (Arts. 10.3, 32.7 y 45 AM 00004-2026): La descripción clínica detallada y diagnósticos CIE-10 son de custodia exclusiva del Servicio de Salud en el Trabajo. Para el empleador, Comité Paritario y reportes estadísticos al MSP (Art. 46.1) e IESS (Art. 57 Res. C.D. 513) se empleará únicamente la pestaña '2_Consolidado_MSP_IESS' anonimizada.
    </p>

    <table class="wide">
        <tbody>
            <tr>
                <th colspan="3">TOTAL EVENTOS REGISTRADOS</th>
                <th colspan="3">PRESUNTOS ACCIDENTES (SGRT)</th>
                <th colspan="3">ACCIDENTES CALIFICADOS (SÍ)</th>
                <th colspan="3">ACCIDENTES IN ITINERE</th>
                <th colspan="3">REPORTADOS IESS ≤ 10 DÍAS</th>
                <th colspan="3">ACCIDENTES GRAVES / MORTALES</th>
                <th colspan="3">TOTAL DÍAS REPOSO + CARGO</th>
                <th colspan="6">EN GESTORÍA / REINSERCIÓN (Art. 40)</th>
            </tr>
            <tr>
                <td colspan="3" style="height: 20px;"></td>
                <td colspan="3" style="height: 20px;"></td>
                <td colspan="3" style="height: 20px;"></td>
                <td colspan="3" style="height: 20px;"></td>
                <td colspan="3" style="height: 20px;"></td>
                <td colspan="3" style="height: 20px;"></td>
                <td colspan="3" style="height: 20px;"></td>
                <td colspan="6" style="height: 20px;"></td>
            </tr>
            <tr>
                <th class="accent" colspan="7">FASE 1: IDENTIFICACIÓN DEL TRABAJADOR Y LUGAR</th>
                <th class="accent" colspan="7">FASE 2: CARACTERIZACIÓN DEL EVENTO E INVESTIGACIÓN CAUSAL (Comp. 5.a)</th>
                <th class="accent" colspan="6">FASE 3: VALORACIÓN MÉDICA RESERVADA, REPOSO Y DÍAS DE CARGO (Arts. 38, 45 y Art. 57 CD 513)</th>
                <th class="accent" colspan="7">FASE 4: REPORTE SGRT-IESS, CALIFICACIÓN Y GESTIÓN DE CASO (Arts. 37 y 40)</th>
            </tr>
            <tr>
                <th class="accent">N°</th>
                <th class="accent">Código Evento</th>
                <th class="accent">Fecha Accidente</th>
                <th class="accent">Hora</th>
                <th class="accent">Apellidos y Nombres (Reserva Art. 45)</th>
                <th class="accent">Cédula / ID</th>
                <th class="accent">Sexo / Grupo Prioritario</th>
                <th class="accent">Tipo de Evento / Modalidad</th>
                <th class="accent">Área / Puesto / Código GES</th>
                <th class="accent">Agente Material / Forma del Accidente</th>
                <th class="accent">Parte del Cuerpo Afectada</th>
                <th class="accent">Causa Inmediata Principal (Acto/Condición)</th>
                <th class="accent">Causa Básica Principal (Personal/Trabajo)</th>
                <th class="accent">Medida Jerarquía Controles (Comp. 4.a)</th>
                <th class="accent">Diagnóstico Médico CIE-10 (Custodia Médica)</th>
                <th class="accent">Gravedad Inicial del Caso</th>
                <th class="accent">Dictamen Presuntivo Inicial</th>
                <th class="accent">Atención PAP / Primeros Auxilios (Art. 42)</th>
                <th class="accent">Días Reposo Médico (Art. 38)</th>
                <th class="accent">Días de Cargo Baremo (Art. 57 CD 513)</th>
                <th class="accent">Fecha Aviso SGRT-IESS</th>
                <th class="accent">Días Hábiles Transcurridos</th>
                <th class="accent">Cumplimiento Plazo Legal (≤10 días)</th>
                <th class="accent">Estado Calificación SGRT-IESS</th>
                <th class="accent">N° Trámite / Resolución IESS</th>
                <th class="accent">Gestoría de Casos y Reinserción (Art. 40)</th>
                <th class="accent">Estado Cierre / Eficacia Control</th>
            </tr>
            <tr>
                <td>1</td>
                <td>AT-2026-001</td>
                <td>2026-03-12</td>
                <td>10:35</td>
                <td>[EJEMPLO GUÍA] Pérez Gómez Juan Carlos</td>
                <td>1712345678</td>
                <td>Hombre - Ninguno</td>
                <td>En el Centro de Trabajo</td>
                <td>Planta Metalmecánica / Operador Corte / GES-02</td>
                <td>Cizalla hidráulica / Atrapamiento entre objetos</td>
                <td>Mano derecha (dedos índice y medio)</td>
                <td>Condición: Resguardo móvil desactivado</td>
                <td>Factor trabajo: Falta de bloqueo/etiquetado LOTO</td>
                <td>3. Ingeniería (Enclavamiento) + 4. Admin (LOTO)</td>
                <td>S61.0 Herida de dedo(s) de la mano sin daño de uña</td>
                <td>Moderado</td>
                <td>Presunto Accidente de Trabajo</td>
                <td>Sí - Atención primaria + PAP aplicados</td>
                <td>14</td>
                <td>0</td>
                <td>2026-03-18</td>
                <td></td>
                <td></td>
                <td>Calificado SÍ (IESS)</td>
                <td>SGRT-2026-88412</td>
                <td>Reinsertado Sin Restricción</td>
                <td>Cerrado - Control Eficaz</td>
            </tr>
            @foreach (range(2, 51) as $i)
                <tr>
                    <td style="height: 20px;">{{ $i }}</td>
                    <td style="height: 20px;"></td>
                    <td style="height: 20px;"></td>
                    <td style="height: 20px;"></td>
                    <td style="height: 20px;"></td>
                    <td style="height: 20px;"></td>
                    <td style="height: 20px;"></td>
                    <td style="height: 20px;"></td>
                    <td style="height: 20px;"></td>
                    <td style="height: 20px;"></td>
                    <td style="height: 20px;"></td>
                    <td style="height: 20px;"></td>
                    <td style="height: 20px;"></td>
                    <td style="height: 20px;"></td>
                    <td style="height: 20px;"></td>
                    <td style="height: 20px;"></td>
                    <td style="height: 20px;"></td>
                    <td style="height: 20px;"></td>
                    <td style="height: 20px;"></td>
                    <td style="height: 20px;"></td>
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

    <table>
        <tbody>
            <tr>
                <th class="accent" colspan="10">REPORTE ESTADÍSTICO ANONIMIZADO DE ACCIDENTES DE TRABAJO E INCIDENTES (MSP / SGRT-IESS / EMPLEADOR)</th>
            </tr>
            <tr>
                <td colspan="10">Acuerdo Ministerial Nro. 00004-2026 (Comp. 9.e y Art. 46.1) | Resolución C.D. 513 IESS – Art. 57 (Índices Reactivos IF, IG, TR y Días de Cargo) | Sin Datos Nominativos</td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <td colspan="2"><b>RAZÓN SOCIAL:</b></td>
                <td colspan="4"></td>
                <td colspan="2"><b>CATEGORÍA SISAT:</b></td>
                <td colspan="2"></td>
            </tr>
            <tr>
                <td colspan="2"><b>NÓMINA PROMEDIO ANUAL:</b></td>
                <td>85</td>
                <td colspan="2"><b>HORAS-HOMBRE/MUJER TRABAJADAS (HHT):</b></td>
                <td>170000</td>
                <td colspan="2"><b>AÑO DE REPORTE:</b></td>
                <td colspan="2"></td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent" colspan="10">1. CONSOLIDADO POR MODALIDAD DE EVENTO, SEXO Y DÍAS DE AUSENTISMO (Art. 38 y Art. 46.1 AM 00004-2026)</th>
            </tr>
            <tr>
                <th class="accent">Modalidad del Evento</th>
                <th class="accent">Total Registrados</th>
                <th class="accent">Hombres</th>
                <th class="accent">Mujeres</th>
                <th class="accent">Grupos Prioritarios</th>
                <th class="accent">Calificados SÍ (IESS)</th>
                <th class="accent">En Trámite SGRT</th>
                <th class="accent">Negados / No Laboral</th>
                <th class="accent">Días Reposo + Cargo</th>
                <th class="accent">% Participación</th>
            </tr>
            <tr>
                <td>En el Centro de Trabajo</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>In Itinere (Trayecto)</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>Comisión de Servicios</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>Incidente sin Lesión</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <th>TOTAL GENERAL</th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent" colspan="10">2. DISTRIBUCIÓN POR GRAVEDAD CLÍNICA DEL EVENTO (Res. C.D. 513 / AM 00004-2026)</th>
            </tr>
            <tr>
                <th class="accent">Nivel de Gravedad</th>
                <th class="accent">N° Eventos</th>
                <th class="accent">% del Total</th>
                <th class="accent">Días Reposo + Cargo</th>
                <th class="accent">Promedio Días/Caso</th>
                <th class="accent" colspan="5">Observación Normativa (Res. C.D. 513 IESS / AM 00004-2026)</th>
            </tr>
            <tr>
                <td>Leve (Sin baja)</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td colspan="5">Atención ambulatoria inmediata; no genera incapacidad temporal (&gt;1 jornada). No computa para IF según Art. 57 Res. C.D. 513.</td>
            </tr>
            <tr>
                <td>Leve (Con baja ≤3d)</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td colspan="5">Reposo médico de 1 a 3 días; registro interno y seguimiento médico obligatorio (Art. 38 AM 00004-2026).</td>
            </tr>
            <tr>
                <td>Moderado</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td colspan="5">Incapacidad temporal &gt;3 días; requiere aviso SGRT-IESS (≤10 días hábiles) y vigilancia de retorno.</td>
            </tr>
            <tr>
                <td>Grave</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td colspan="5">Hospitalización, fracturas mayores o pérdida anatómica/funcional (aplica Tabla Días de Cargo Art. 57); Gestoría de Casos (Art. 40).</td>
            </tr>
            <tr>
                <td>Mortal</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td colspan="5">Notificación inmediata (≤24h) a autoridades laborales, SGRT-IESS (6.000 días de cargo Art. 57) y soporte PAP (Art. 42.4).</td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent" colspan="10">3. ÍNDICES REACTIVOS DE SINIESTRALIDAD (ART. 57 REGLAMENTO SGRT – RES. C.D. 513 IESS) Y GESTIÓN LEGAL</th>
            </tr>
            <tr>
                <th class="accent" colspan="4">Indicador Epidemiológico / Legal (Art. 57 Res. C.D. 513)</th>
                <th class="accent" colspan="3">Fórmula Normativa (Constante K = 200.000 HHT)</th>
                <th class="accent">Resultado</th>
                <th class="accent" colspan="2">Criterio / Estándar Normativo (Envío en Enero)</th>
            </tr>
            <tr>
                <td colspan="4"><b>Índice de Frecuencia (IF) – Art. 57 lit. a)</b></td>
                <td colspan="3">IF = (# Lesiones con baja &gt;1 jornada × 200.000) / # H H/M trabajadas</td>
                <th></th>
                <td colspan="2">Art. 57 Res. C.D. 513: Incluye AT y EP que demanden &gt;1 jornada diaria de trabajo.</td>
            </tr>
            <tr>
                <td colspan="4"><b>Índice de Gravedad (IG) – Art. 57 lit. b)</b></td>
                <td colspan="3">IG = (# Días perdidos [Reposo + Días Cargo] × 200.000) / # H H/M trabajadas</td>
                <th></th>
                <td colspan="2">Art. 57 Res. C.D. 513: Suma días actuales de ausentismo + días de cargo según baremo.</td>
            </tr>
            <tr>
                <td colspan="4"><b>Tasa de Riesgo (TR) – Art. 57 lit. c)</b></td>
                <td colspan="3">TR = # Días perdidos / # Lesiones  (o equivalente: TR = IG / IF)</td>
                <th></th>
                <td colspan="2">Art. 57 Res. C.D. 513: Promedio de días perdidos por cada lesión incapacitante.</td>
            </tr>
            <tr>
                <td colspan="4">Tasa de Incidencia Anual (por 100 trabajadores)</td>
                <td colspan="3">(N° Accidentes calificados SÍ × 100) / Nómina promedio anual</td>
                <td></td>
                <td colspan="2">Indicador complementario de vigilancia epidemiológica (AM 00004-2026 Art. 46.1).</td>
            </tr>
            <tr>
                <td colspan="4">Oportunidad de Notificación SGRT-IESS (≤10 días)</td>
                <td colspan="3">(Avisos presentados ≤10 días hábiles / Total avisos IESS) × 100</td>
                <td></td>
                <td colspan="2">100% dentro de 10 días laborables (Art. 44 Res. C.D. 513 IESS).</td>
            </tr>
            <tr>
                <td colspan="4">Eficacia de Cierre de Controles (Comp. 4.a)</td>
                <td colspan="3">(Casos cerrados con control eficaz / Total eventos) × 100</td>
                <td></td>
                <td colspan="2">≥ 95% de medidas correctivas verificadas en el puesto de trabajo.</td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent" colspan="10">4. TABLA DE DÍAS DE CARGO PARA CÁLCULO DEL ÍNDICE DE GRAVEDAD (ART. 57 RESOLUCIÓN C.D. 513 IESS)</th>
            </tr>
            <tr>
                <th class="accent" colspan="4">Naturaleza de las Lesiones</th>
                <th class="accent">Jornadas Perdidas</th>
                <th class="accent" colspan="4">Naturaleza de las Lesiones</th>
                <th class="accent">Jornadas Perdidas</th>
            </tr>
            <tr>
                <td colspan="4">Muerte</td>
                <td><b>6000</b></td>
                <td colspan="4">Pérdida o invalidez permanente de cuatro dedos</td>
                <td><b>1800</b></td>
            </tr>
            <tr>
                <td colspan="4">Incapacidad permanente absoluta (I.P.A.)</td>
                <td><b>6000</b></td>
                <td colspan="4">Pérdida o invalidez permanente del pulgar y un dedo</td>
                <td><b>1200</b></td>
            </tr>
            <tr>
                <td colspan="4">Incapacidad permanente total (I.P.T.)</td>
                <td><b>4500</b></td>
                <td colspan="4">Pérdida o invalidez permanente del pulgar y dos dedos</td>
                <td><b>1500</b></td>
            </tr>
            <tr>
                <td colspan="4">Pérdida del brazo por encima del codo</td>
                <td><b>4500</b></td>
                <td colspan="4">Pérdida o invalidez permanente del pulgar y tres dedos</td>
                <td><b>2000</b></td>
            </tr>
            <tr>
                <td colspan="4">Pérdida del brazo por el codo o debajo</td>
                <td><b>3600</b></td>
                <td colspan="4">Pérdida o invalidez permanente del pulgar y cuatro dedos</td>
                <td><b>2400</b></td>
            </tr>
            <tr>
                <td colspan="4">Pérdida de la mano</td>
                <td><b>3000</b></td>
                <td colspan="4">Pérdida de una pierna por encima de la rodilla</td>
                <td><b>4500</b></td>
            </tr>
            <tr>
                <td colspan="4">Pérdida o invalidez permanente del pulgar</td>
                <td><b>600</b></td>
                <td colspan="4">Pérdida de una pierna por la rodilla o debajo</td>
                <td><b>3000</b></td>
            </tr>
            <tr>
                <td colspan="4">Pérdida o invalidez permanente de un dedo cualquiera</td>
                <td><b>300</b></td>
                <td colspan="4">Pérdida del pie</td>
                <td><b>2400</b></td>
            </tr>
            <tr>
                <td colspan="4">Pérdida o invalidez permanente de dos dedos</td>
                <td><b>750</b></td>
                <td colspan="4">Pérdida/invalidez dedo gordo o ≥2 dedos del pie</td>
                <td><b>300</b></td>
            </tr>
            <tr>
                <td colspan="4">Pérdida o invalidez permanente de tres dedos</td>
                <td><b>1200</b></td>
                <td colspan="4">Pérdida visión un ojo (1.800) / Ceguera total (6.000)</td>
                <td><b>6000</b></td>
            </tr>
            <tr>
                <td colspan="4">Pérdida de un oído (uno solo)</td>
                <td><b>600</b></td>
                <td colspan="4">Sordera total</td>
                <td><b>3000</b></td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent" colspan="10">5. FIRMAS DE ELABORACIÓN, ARTICULACIÓN MÉDICA Y CONOCIMIENTO PARTICIPATIVO (Tabla 2 y Art. 27 AM 00004-2026)</th>
            </tr>
            <tr>
                <th colspan="3">ELABORADO POR (LÍDER COMP. 9.e):</th>
                <th colspan="4">REVISIÓN MÉDICA Y GESTORÍA DE CASOS:</th>
                <th colspan="3">RECEPCIÓN EMPLEADOR / COMITÉ PARITARIO:</th>
            </tr>
            <tr>
                <td colspan="3">________________________________________<br>Técnico / Monitor de Seguridad y Salud en el Trabajo<br>Reg. SENESCYT: ____________________</td>
                <td colspan="4">________________________________________<br>Médico de Salud en el Trabajo (Art. 40)<br>Reg. ACESS / SENESCYT: _______________</td>
                <td colspan="3">________________________________________<br>Representante Legal / Delegado SST (Art. 27)<br>Fecha de Corte: ____________________</td>
            </tr>
        </tbody>
    </table>
</body>

</html>
