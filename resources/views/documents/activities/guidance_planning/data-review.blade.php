<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REVISIÓN DE LOS DATOS DISPONIBLES DE ENFERMEDADES PROFESIONALES Y ACCIDENTES DE TRABAJO</title>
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
                    <p style="text-align: center; font-weight: bold;">REVISIÓN DE LOS DATOS DISPONIBLES DE ENFERMEDADES PROFESIONALES Y ACCIDENTES DE TRABAJO</p>
                    <p style="text-align: center; font-size: 8pt; color: gray;">Componente 5 y 10 – Reglamento SISAT (Acuerdo Ministerial MSP Nro. 00004-2026) / Res. C.D. 513 IESS</p>
                </td>
                <th style="width: 25%;">CÓDIGO: SISAT-C5-INF-001<br>VERSIÓN: 01</th>
            </tr>
            <tr>
                <th>FECHA: [DD/MM/AAAA]</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">1. DATOS GENERALES DE LA ORGANIZACIÓN Y FUENTES AUDITADAS</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Razón Social:</th>
                <td>[Nombre de la Empresa]</td>
                <th>RUC:</th>
                <td>[Número de RUC]</td>
            </tr>
            <tr>
                <th>Actividad Económica (CIIU):</th>
                <td>[Código y descripción]</td>
                <th>Categoría SISAT:</th>
                <td>[Cat. I / II / III / IV / V]</td>
            </tr>
            <tr>
                <th>Centro de Trabajo / Dirección:</th>
                <td>[Provincia, cantón, parroquia, dirección]</td>
                <th>Total Trabajadores:</th>
                <td>[Nro. hombres / Nro. mujeres]</td>
            </tr>
            <tr>
                <th>Período de Revisión:</th>
                <td>[Ej. Enero – Diciembre 2026]</td>
                <th>Fecha de Emisión:</th>
                <td>[DD/MM/AAAA]</td>
            </tr>
            <tr>
                <th>Responsable Médico Ocupacional:</th>
                <td>[Nombre y Reg. ACESS]</td>
                <th>Responsable Técnico SST:</th>
                <td>[Nombre y Reg. MDT]</td>
            </tr>
        </tbody>
    </table>

    <h3>Fuentes documentales y registros verificados en la revisión (marcar con X):</h3>

    <table>
        <tbody>
            <tr>
                <td>[ ] Avisos de Accidentes de Trabajo y Enfermedades Profesionales (SGRT - IESS)</td>
                <td>[ ] Registros de atención en tópico médico / Bitácora de primeros auxilios</td>
            </tr>
            <tr>
                <td>[ ] Certificados médicos de reposo y consolidado de ausentismo (Talento Humano)</td>
                <td>[ ] Informes de investigación de accidentes y actas del Comité Paritario SST</td>
            </tr>
            <tr>
                <td>[ ] Evaluaciones Médicas Ocupacionales – FEMO (inicio, periódicas, reintegro, retiro)</td>
                <td>[ ] Reportes anuales en el Sistema Único de Trabajo – SUT (Ministerio del Trabajo)</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">2. CONSOLIDADO DE ACCIDENTES DE TRABAJO E INCIDENTES (SINIESTRALIDAD)</th>
            </tr>
        </thead>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent">Cód.</th>
                <th class="accent">Fecha</th>
                <th class="accent">Área / GES</th>
                <th class="accent">Puesto de Trabajo</th>
                <th class="accent">Tipo de Evento<br>(Incidente / AT)</th>
                <th class="accent">Agente / Mecanismo de Lesión</th>
                <th class="accent">Cód.<br>CIE-10</th>
                <th class="accent">Días Baja</th>
                <th class="accent">Reporte IESS<br>(Sí/No - Trámite)</th>
            </tr>
            <tr>
                <th>AT-01</th>
                <td>[dd/mm/aa]</td>
                <td>[Operativo]</td>
                <td>[Operador]</td>
                <td>AT con baja</td>
                <td>[Caída al mismo nivel]</td>
                <td>[S93.4]</td>
                <td>[5]</td>
                <td>Sí - Nro. [0000]</td>
            </tr>
            <tr>
                <th>AT-02</th>
                <td>[dd/mm/aa]</td>
                <td>[Bodega]</td>
                <td>[Auxiliar]</td>
                <td>Incidente</td>
                <td>[Golpe por objeto sin lesión]</td>
                <td>N/A</td>
                <td>0</td>
                <td>N/A (Interno)</td>
            </tr>
            <tr>
                <th>AT-03</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>AT-04</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>AT-05</th>
                <td style="height: 20px;"></td>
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
                <th class="accent">3. CONSOLIDADO DE ENFERMEDADES PROFESIONALES (CALIFICADAS Y PRESUNTIVAS)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Cód.</th>
                <th class="accent">Fecha Detección</th>
                <th class="accent">Área / GES</th>
                <th class="accent">Puesto de Trabajo</th>
                <th class="accent">Factor de Riesgo Asociado</th>
                <th class="accent">Cód.<br>CIE-10</th>
                <th class="accent">Estado del Caso<br>(Presuntivo / SGRT / Calificada)</th>
                <th class="accent">Reubicación / Restricción Aplicada</th>
            </tr>
            <tr>
                <th>EP-01</th>
                <td>[dd/mm/aa]</td>
                <td>[Producción]</td>
                <td>[Ensamblador]</td>
                <td>[Ergonómico - Repetitividad]</td>
                <td>[G56.0]</td>
                <td>En evaluación SGRT</td>
                <td>[Rotación de tarea]</td>
            </tr>
            <tr>
                <th>EP-02</th>
                <td>[dd/mm/aa]</td>
                <td>[Taller]</td>
                <td>[Técnico]</td>
                <td>[Físico - Ruido &gt; 85 dB]</td>
                <td>[H83.3]</td>
                <td>Presuntivo / Vigilancia</td>
                <td>[Doble protección auditiva]</td>
            </tr>
            <tr>
                <th>EP-03</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>EP-04</th>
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
                <th class="accent">4. INDICADORES REACTIVOS DE SINIESTRALIDAD Y COMPARATIVO ANUAL</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Indicador de Gestión</th>
                <th class="accent">Fórmula de Cálculo (Constante K = 200.000)</th>
                <th class="accent">Período Anterior</th>
                <th class="accent">Período Actual</th>
                <th class="accent">Variación (%)</th>
            </tr>
            <tr>
                <th>Total Horas-Hombre Trabajadas (HHT)</th>
                <td>Sumatoria de horas reales trabajadas en el período</td>
                <td>[Valor]</td>
                <td>[Valor]</td>
                <td>[%]</td>
            </tr>
            <tr>
                <th>Índice de Frecuencia (IF)</th>
                <td>(Nro. Accidentes con baja × 200.000) / HHT</td>
                <td>[Valor]</td>
                <td>[Valor]</td>
                <td>[%]</td>
            </tr>
            <tr>
                <th>Índice de Gravedad (IG)</th>
                <td>(Total días perdidos por AT × 200.000) / HHT</td>
                <td>[Valor]</td>
                <td>[Valor]</td>
                <td>[%]</td>
            </tr>
            <tr>
                <th>Tasa de Riesgo (TR)</th>
                <td>Índice de Gravedad (IG) / Índice de Frecuencia (IF)</td>
                <td>[Valor]</td>
                <td>[Valor]</td>
                <td>[%]</td>
            </tr>
            <tr>
                <th>Tasa de Incidencia de Enfermedad Prof.</th>
                <td>(Casos nuevos de EP × 100) / Total expuestos</td>
                <td>[Valor]</td>
                <td>[Valor]</td>
                <td>[%]</td>
            </tr>
            <tr>
                <th>Tasa de Ausentismo por Causa Médica</th>
                <td>(Total horas ausencia médica / Horas programadas) × 100</td>
                <td>[Valor]</td>
                <td>[Valor]</td>
                <td>[%]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">5. ANÁLISIS DE CAUSALIDAD Y BRECHAS EN EL REGISTRO</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Principales causas inmediatas y básicas identificadas:</th>
                <td>[Describir actos y condiciones subestándar recurrentes, fallas de ingeniería, falta de EPP o factores organizacionales]</td>
            </tr>
            <tr>
                <th>Brechas de registro y notificación detectadas:</th>
                <td>[ ] Subregistro de incidentes sin lesión [ ] Desfase entre certificados médicos y tópico [ ] Avisos IESS fuera de plazo (10 días)</td>
            </tr>
            <tr>
                <th>Áreas / GES críticos priorizados para intervención:</th>
                <td>[Indicar los Grupos de Exposición Similar con mayor tasa de accidentabilidad o sospecha de enfermedad profesional]</td>
            </tr>
            <tr>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">6. PLAN DE ACCIÓN CORRECTIVO, PREVENTIVO Y DE VIGILANCIA</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Hallazgo / Brecha</th>
                <th class="accent">Acción Correctiva / Preventiva</th>
                <th class="accent">Área / GES</th>
                <th class="accent">Responsable</th>
                <th class="accent">Fecha Límite</th>
                <th class="accent">Estado</th>
            </tr>
            <tr>
                <td>[Ej. Recurrencia caídas bodega]</td>
                <td>[Señalización antideslizante y orden/limpieza]</td>
                <td>[GES-02]</td>
                <td>[Técnico SST]</td>
                <td>[dd/mm/aa]</td>
                <td>Pendiente</td>
            </tr>
            <tr>
                <td>[Ej. Sospecha túnel carpiano]</td>
                <td>[Evaluación ergonómica OCRA y rotación]</td>
                <td>[GES-01]</td>
                <td>[Médico Ocup.]</td>
                <td>[dd/mm/aa]</td>
                <td>En proceso</td>
            </tr>
            <tr>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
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
                <th class="accent">7. FIRMAS DE REVISIÓN Y APROBACIÓN</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>ELABORADO POR:</th>
                <th>REVISADO POR:</th>
                <th>APROBADO POR:</th>
            </tr>
            <tr>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">[Nombre del Médico Ocupacional]</p>
                    </div>
                    Médico Ocupacional – Reg. ACESS<br>C.I.: [Número]
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">[Nombre Técnico SST / Comité Paritario]</p>
                    </div>
                    Responsable SST – Reg. MDT<br>C.I.: [Número]
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">[Nombre del Representante Legal]</p>
                    </div>
                    Gerente General / Representante Legal<br>C.I.: [Número]
                </td>
            </tr>
        </tbody>
    </table>

    <p class="note">

    </p>
</body>

</html>
