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
                    <p style="text-align: center; font-size: 8pt; color: gray;">Acuerdo Ministerial Nro. 00004-2026 (MSP) | Tabla 1 (Art. 15) – Componente 9.e | Tabla 2 (Art. 16) | Arts. 10.3, 37, 38, 40, 42, 45 y 46.1 | Resolución C.D. 513 IESS</p>
                </td>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th colspan="3">RAZÓN SOCIAL / INSTITUCIÓN:</th>
                <td colspan="6"></td>
                <th colspan="3">RUC:</th>
                <td colspan="5"></td>
                <th colspan="4">CATEGORÍA SISAT (Art. 14):</th>
                <td colspan="5">Categoría III (50-99 trab.)</td>
            </tr>
            <tr>
                <th colspan="3">CENTRO DE TRABAJO / SEDE:</th>
                <td colspan="6"></td>
                <th colspan="3">UNICÓDIGO ACESS:</th>
                <td colspan="5"></td>
                <th colspan="4">NIVEL DE RIESGO LABORAL:</th>
                <td colspan="5">Alto</td>
            </tr>
            <tr>
                <th colspan="3">RESPONSABLE SST (LÍDER):</th>
                <td colspan="6"></td>
                <th colspan="3">MÉDICO OCUPACIONAL (GESTOR):</th>
                <td colspan="5"></td>
                <th colspan="4">PERÍODO / AÑO DE REGISTRO:</th>
                <td colspan="5">2026</td>
            </tr>
        </tbody>
    </table>

    <p>
        <b>CONFIDENCIALIDAD CLÍNICA Y PROTECCIÓN DE DATOS (Arts. 10.3, 32.7 y 45 AM 00004-2026): La descripción clínica detallada y diagnósticos CIE-10 son de custodia exclusiva del Servicio de Salud en el Trabajo. Para el empleador, Comité Paritario y reportes estadísticos al MSP (Art. 46.1) se empleará únicamente la pestaña '2_Consolidado_MSP_IESS' anonimizada.</b>
    </p>

    <table class="wide">
        <tbody>
            <tr>
                <th colspan="3">TOTAL EVENTOS REGISTRADOS</th>
                <th colspan="3">PRESUNTOS ACCIDENTES (SGRT)</th>
                <th colspan="3">ACCIDENTES CALIFICADOS (SÍ)</th>
                <th colspan="3">ACCIDENTES IN ITINERE</th>
                <th colspan="3">REPORTADOS IESS ≤ 10 DÍAS</th>
                <th colspan="4">ACCIDENTES GRAVES / MORTALES</th>
                <th colspan="3">TOTAL DÍAS DE REPOSO MÉDICO</th>
                <th colspan="4">EN GESTORÍA / REINSERCIÓN (Art. 40)</th>
            </tr>
            <tr>
                <th colspan="3" style="height: 20px;"></th>
                <th colspan="3" style="height: 20px;"></th>
                <th colspan="3" style="height: 20px;"></th>
                <th colspan="3" style="height: 20px;"></th>
                <th colspan="3" style="height: 20px;"></th>
                <th colspan="4" style="height: 20px;"></th>
                <th colspan="3" style="height: 20px;"></th>
                <th colspan="4" style="height: 20px;"></th>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent" colspan="7">FASE 1: IDENTIFICACIÓN DEL TRABAJADOR Y LUGAR</th>
                <th class="accent" colspan="7">FASE 2: CARACTERIZACIÓN DEL EVENTO E INVESTIGACIÓN CAUSAL (Comp. 5.a)</th>
                <th class="accent" colspan="5">FASE 3: VALORACIÓN MÉDICA RESERVADA Y REPOSO (Arts. 38 y 45)</th>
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
                <td>12/03/2026</td>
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
                <td>18/03/2026</td>
                <td></td>
                <td></td>
                <td>Calificado SÍ (IESS)</td>
                <td>SGRT-2026-88412</td>
                <td>Reinsertado Sin Restricción</td>
                <td>Cerrado - Control Eficaz</td>
            </tr>
            @foreach (range(2, 101) as $i)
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
                <th class="accent" colspan="10">Acuerdo Ministerial Nro. 00004-2026 | Componente 9.e y Art. 46.1 (Consolidado Anual MSP) | Sin Datos Nominativos (Art. 45)</th>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th colspan="2">RAZÓN SOCIAL:</th>
                <td colspan="4"></td>
                <th colspan="2">CATEGORÍA SISAT:</th>
                <td colspan="2"></td>
            </tr>
            <tr>
                <th colspan="2">NÓMINA PROMEDIO ANUAL:</th>
                <td colspan="2"><b>85</b></td>
                <th colspan="2">HORAS-HOMBRE TRABAJADAS (HHT):</th>
                <td colspan="2"><b>170000</b></td>
                <th>AÑO REPORTE:</th>
                <td></td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent" colspan="10">1. CONSOLIDADO POR MODALIDAD DE EVENTO, SEXO Y DÍAS DE AUSENTISMO (Art. 38 y Art. 46.1)</th>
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
                <th class="accent">Días Reposo Acumulados</th>
                <th class="accent">% Participación</th>
            </tr>
            <tr>
                <td><b>En el Centro de Trabajo</b></td>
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
                <td><b>In Itinere (Trayecto)</b></td>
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
                <td><b>Comisión de Servicios</b></td>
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
                <td><b>Incidente sin Lesión</b></td>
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
                <th class="accent" colspan="10">2. DISTRIBUCIÓN POR GRAVEDAD CLÍNICA DEL EVENTO</th>
            </tr>
            <tr>
                <th class="accent">Nivel de Gravedad</th>
                <th class="accent">N° Eventos</th>
                <th class="accent">% del Total</th>
                <th class="accent">Días de Reposo</th>
                <th class="accent">Promedio Días/Caso</th>
                <th class="accent" colspan="5">Observación Normativa (Res. C.D. 513 / AM 00004-2026)</th>
            </tr>
            <tr>
                <td><b>Leve (Sin baja)</b></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td colspan="5">Atención ambulatoria inmediata; no genera incapacidad temporal.</td>
            </tr>
            <tr>
                <td><b>Leve (Con baja ≤3d)</b></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td colspan="5">Reposo médico de 1 a 3 días; registro interno y seguimiento médico (Art. 38).</td>
            </tr>
            <tr>
                <td><b>Moderado</b></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td colspan="5">Incapacidad temporal &gt;3 días; requiere aviso SGRT-IESS y vigilancia de retorno.</td>
            </tr>
            <tr>
                <td><b>Grave</b></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td colspan="5">Hospitalización, fracturas mayores o pérdida anatómica/funcional; investigación prioritaria y Gestoría de Casos (Art. 40).</td>
            </tr>
            <tr>
                <td><b>Mortal</b></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td colspan="5">Notificación inmediata (≤24h) a autoridades laborales, SGRT-IESS y soporte PAP a compañeros (Art. 42.4).</td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent" colspan="10">3. INDICADORES DE ACCIDENTABILIDAD Y GESTIÓN LEGAL (SGRT-IESS / MSP)</th>
            </tr>
            <tr>
                <th class="accent" colspan="4">Indicador Epidemiológico / Legal</th>
                <th class="accent" colspan="3">Fórmula de Cálculo</th>
                <th class="accent">Resultado</th>
                <th class="accent" colspan="2">Meta / Estándar Normativo</th>
            </tr>
            <tr>
                <td colspan="4"><b>Índice de Frecuencia (IF - por 200.000 HHT)</b></td>
                <td colspan="3">(N° Accidentes con baja × 200.000) / HHT</td>
                <th></th>
                <td colspan="2">Reducción progresiva anual</td>
            </tr>
            <tr>
                <td colspan="4"><b>Índice de Gravedad (IG - por 200.000 HHT)</b></td>
                <td colspan="3">(Total días perdidos × 200.000) / HHT</td>
                <th></th>
                <td colspan="2">Tendencia decreciente</td>
            </tr>
            <tr>
                <td colspan="4"><b>Tasa de Incidencia Anual (por 100 trabajadores)</b></td>
                <td colspan="3">(N° Accidentes calificados SÍ × 100) / Nómina</td>
                <th></th>
                <td colspan="2">Comparación sectorial SGRT</td>
            </tr>
            <tr>
                <td colspan="4"><b>Oportunidad de Notificación SGRT-IESS (≤10 días)</b></td>
                <td colspan="3">(Avisos ≤10 días hábiles / Total avisos) × 100</td>
                <th></th>
                <td colspan="2">100% dentro de 10 días laborables</td>
            </tr>
            <tr>
                <td colspan="4"><b>Eficacia de Cierre de Controles (Comp. 4.a)</b></td>
                <td colspan="3">(Casos cerrados con control eficaz / Total) × 100</td>
                <th></th>
                <td colspan="2">≥ 95% de acciones verificadas</td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent" colspan="10">4. FIRMAS DE ELABORACIÓN, ARTICULACIÓN MÉDICA Y CONOCIMIENTO PARTICIPATIVO (Tabla 2 y Art. 27 AM 00004-2026)</th>
            </tr>
            <tr>
                <td colspan="3" style="height: 20px;"></td>
                <td colspan="4" style="height: 20px;"></td>
                <td colspan="3" style="height: 20px;"></td>
            </tr>
            <tr>
                <th colspan="3">ELABORADO POR (LÍDER COMP. 9.e):</th>
                <th colspan="4">REVISIÓN MÉDICA Y GESTORÍA DE CASOS:</th>
                <th colspan="3">RECEPCIÓN EMPLEADOR / COMITÉ PARITARIO:</th>
            </tr>
            <tr>
                <td colspan="3">Técnico / Monitor de Seguridad y Salud en el Trabajo<br>Reg. SENESCYT: ____________________</td>
                <td colspan="4">Médico de Salud en el Trabajo (Art. 40)<br>Reg. ACESS / SENESCYT: _______________</td>
                <td colspan="3">Representante Legal / Delegado SST (Art. 27)<br>Fecha de Corte: ____________________</td>
            </tr>
        </tbody>
    </table>
</body>

</html>
