<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REGISTRO DE DATOS DE EXPOSICIONES OCUPACIONALES DETECTADAS, MEDIDAS Y EVALUADAS (COMPONENTE 9.b)</title>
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
                    <p style="text-align: center; font-weight: bold;">REGISTRO DE DATOS DE EXPOSICIONES OCUPACIONALES DETECTADAS, MEDIDAS Y EVALUADAS (COMPONENTE 9.b)</p>
                    <p style="text-align: center; font-size: 8pt; color: gray;">SISTEMA INTEGRADO DE SALUD EN EL TRABAJO (SISAT) | Acuerdo Ministerial Nro. 00004-2026 (Tabla 1 Art. 15, Tabla 2 Art. 16, Arts. 11, 28, 32, 41 y 46.1) — Ministerio de Salud Pública del Ecuador</p>
                </td>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent" colspan="18">1. IDENTIFICACIÓN DEL CENTRO DE TRABAJO Y GOBERNANZA TÉCNICO-MÉDICA (Líder: Técnico/Monitor SST | Apoyo: Médico de Salud en el Trabajo)</th>
                <td></td>
                <th class="accent" colspan="6">INDICADORES AUTOMÁTICOS DE EXPOSICIÓN</th>
            </tr>
            <tr>
                <th colspan="3">Razón Social / Empresa:</th>
                <td colspan="4"></td>
                <th colspan="2">RUC:</th>
                <td colspan="3"></td>
                <th colspan="3">Categoría SISAT (Art. 14):</th>
                <td colspan="3">Categoría III (50 a 199 trab. - Servicio Visita Periódica)</td>
                <td></td>
                <th colspan="2">TOTAL REGISTROS EVALUADOS</th>
                <th colspan="2">EXPOSICIONES SOBRE TLV (&gt;=100%)</th>
                <th colspan="2">ZONA DE ACCIÓN (50% - 99% TLV)</th>
            </tr>
            <tr>
                <th colspan="3">Centro de Trabajo / Sucursal:</th>
                <td colspan="4"></td>
                <th colspan="2">Actividad Económica (CIIU):</th>
                <td colspan="3"></td>
                <th colspan="3">Nivel de Riesgo Laboral:</th>
                <td colspan="3">Alto</td>
                <td></td>
                <th colspan="2"></th>
                <th colspan="2"></th>
                <th colspan="2"></th>
            </tr>
            <tr>
                <th colspan="3">Provincia / Cantón / Dirección:</th>
                <td colspan="4"></td>
                <th colspan="2">Período / Año de Registro:</th>
                <td colspan="3">2026</td>
                <th colspan="3">Total Trabajadores Nómina:</th>
                <td colspan="3">85</td>
                <td></td>
                <th colspan="2">TRABAJADORES EXPUESTOS (SUMA)</th>
                <th colspan="2">DERIVADOS A PMEE (ART. 41)</th>
                <th colspan="2">% CUMPLIMIENTO ACCIONES</th>
            </tr>
            <tr>
                <th colspan="3">Técnico / Monitor SST (Líder):</th>
                <td colspan="4"></td>
                <th colspan="2">Reg. SENESCYT / MDT:</th>
                <td colspan="3"></td>
                <th colspan="3">Médico Salud en el Trabajo:</th>
                <td colspan="3"></td>
                <td></td>
                <th colspan="2"></th>
                <th colspan="2"></th>
                <th colspan="2"></th>
            </tr>
            <tr>
                <td colspan="25">NOTA NORMATIVA: Articule este registro con la Identificación de Peligros (Comp. 2.1.a), Caracterización de GES (Comp. 7.a), Jerarquía de Controles (Comp. 4.a) y Programas de Vigilancia Médica Específica - PMEE (Art. 41). Obligatorio para Categorías II, III, IV y V (y Cat. I de Alto Riesgo).</td>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent" colspan="8">FASE 1: DETECCIÓN Y CARACTERIZACIÓN DE LA EXPOSICIÓN (GES)</th>
                <th class="accent" colspan="7">FASE 2: MEDICIÓN HIGIÉNICA / INSTRUMENTAL ESTRUCTURADA</th>
                <th class="accent" colspan="5">FASE 3: EVALUACIÓN DEL RIESGO Y CUMPLIMIENTO NORMATIVO</th>
                <th class="accent" colspan="5">FASE 4: CONTROL PREVENTIVO, VIGILANCIA MÉDICA (PMEE) Y SEGUIMIENTO</th>
            </tr>
            <tr>
                <th class="accent">ID Reg.</th>
                <th class="accent">Fecha Detección / Evaluación</th>
                <th class="accent">Código GES (Comp. 7.a)</th>
                <th class="accent">Área / Proceso / Puesto Evaluado</th>
                <th class="accent">Tipo de Factor de Riesgo</th>
                <th class="accent">Agente Etiológico / Peligro Específico</th>
                <th class="accent">Fuente Generadora y Tarea Crítica</th>
                <th class="accent">N° Trab. Expuestos</th>
                <th class="accent">Tipo de Evaluación</th>
                <th class="accent">Método / Norma Técnica Aplicada</th>
                <th class="accent">Equipo Utilizado y Calibración Vigente</th>
                <th class="accent">Tiempo Exp. Diario (h/día)</th>
                <th class="accent">Valor Medido / Nivel Obtenido</th>
                <th class="accent">Unidad de Medida</th>
                <th class="accent">Límite Permisible (TLV / VLE)</th>
                <th class="accent">Índice de Exposición (% del TLV)</th>
                <th class="accent">Nivel de Riesgo Higiénico</th>
                <th class="accent">Cumplimiento Límite Legal</th>
                <th class="accent">Ratio Numérico (Medido/TLV)</th>
                <th class="accent">Prioridad de Intervención</th>
                <th class="accent">Medida de Control Implementada (Jerarquía Comp. 4.a)</th>
                <th class="accent">Derivación a Vigilancia Médica (PMEE Art. 41)</th>
                <th class="accent">Fecha Próxima Reevaluación</th>
                <th class="accent">Responsable Técnico / Médico</th>
                <th class="accent">Estado de Acción</th>
            </tr>
            <tr>
                <td>EXP-001</td>
                <td>2026-02-15</td>
                <td>GES-01</td>
                <td>Planta de Producción / Operador de Prensa</td>
                <td>Físico</td>
                <td>Ruido continuo e intermitente</td>
                <td>Prensas hidráulicas y corte metálico</td>
                <td>14</td>
                <td>Cuantitativa (Dosimetría)</td>
                <td>ISO 9612 / D.E. 2393 Art. 55</td>
                <td>Dosímetro Clase 1 (Cert. Cal. 2026-01)</td>
                <td>8</td>
                <td>88.5</td>
                <td>dB(A) Leq 8h</td>
                <td>85</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td>Ing.: Cabina acústica + Trab.: Doble protección auditiva (NRR 30 dB)</td>
                <td>Sí - Obligatorio</td>
                <td>2026-08-15</td>
                <td>Ing. SST / Dra. Salud Trabajo</td>
                <td>En Ejecución</td>
            </tr>
            @foreach (range(1, 100) as $i)
                <tr>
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
                <th class="accent" colspan="9">CONSOLIDADO ESTADÍSTICO DE EXPOSICIONES OCUPACIONALES — REPORTE ANUAL MSP / COMITÉ PARITARIO</th>
            </tr>
            <tr>
                <th class="accent" colspan="9">Resumen Anonimizado para Reporte Anual a la Autoridad Sanitaria Nacional (Art. 46.1) y Socialización Participativa (Art. 27)</th>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent" colspan="9">1. DISTRIBUCIÓN DE EXPOSICIONES POR FACTOR DE RIESGO OCUPACIONAL</th>
            </tr>
            <tr>
                <th class="accent">Factor de Riesgo Ocupacional</th>
                <th class="accent">Total Evaluaciones</th>
                <th class="accent">Trabajadores Expuestos</th>
                <th class="accent">Cumple (&lt;50% TLV)</th>
                <th class="accent">Nivel Acción (50-99% TLV)</th>
                <th class="accent">Excede TLV (&gt;=100%)</th>
                <th class="accent">% Sobre Límite Legal</th>
                <th class="accent">Casos Derivados a PMEE (Art. 41)</th>
                <th class="accent">Acciones Cerradas / Eficaces</th>
            </tr>
            <tr>
                <td><b>Físico</b></td>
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
                <td><b>Químico</b></td>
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
                <td><b>Biológico</b></td>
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
                <td><b>Ergonómico</b></td>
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
                <td><b>Psicosocial</b></td>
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
                <td><b>Mecánico / Seguridad</b></td>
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
                <th>TOTAL GENERAL DEL CENTRO DE TRABAJO</th>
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
                <th class="accent" colspan="9">2. CRITERIOS TÉCNICOS DE VALORACIÓN Y CONDUCTA OBLIGATORIA (ACUERDO MINISTERIAL 00004-2026)</th>
            </tr>
            <tr>
                <th class="accent">Rango Índice Exposición (% TLV)</th>
                <th class="accent">Clasificación Higiénica</th>
                <th class="accent">Prioridad Intervención</th>
                <th class="accent" colspan="6">Conducta Técnica y Médica Obligatoria</th>
            </tr>
            <tr>
                <th>&lt; 50% del TLV (&lt; 0.50)</th>
                <th>Tolerable / Controlado</th>
                <th>P3 - Mantenimiento Anual</th>
                <td colspan="6">Mantener controles vigentes (Comp. 4.a), reevaluar anualmente o ante cambios de proceso y continuar vigilancia periódica (Art. 32).</td>
            </tr>
            <tr>
                <th>50% a 99% del TLV (0.50 - 0.99)</th>
                <th>Importante (Nivel de Acción)</th>
                <th>P2 - Corto Plazo (&lt;90 días)</th>
                <td colspan="6">Implementar controles de ingeniería/administrativos (Comp. 4.a), reforzar capacitación (Comp. 3.b) e incluir al GES en PMEE preventivo (Art. 41).</td>
            </tr>
            <tr>
                <th>&gt;= 100% del TLV (&gt;= 1.00)</th>
                <th>Intolerable / Crítico</th>
                <th>P1 - Inmediata (&lt;30 días)</th>
                <td colspan="6">Intervención inmediata en fuente/medio según jerarquía de controles, restricción o rotación de exposición, EPP certificado e ingreso obligatorio a PMEE (Art. 41).</td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent" colspan="9">3. VALIDACIÓN TÉCNICA, ARTICULACIÓN MÉDICA Y PARTICIPACIÓN SOCIAL (ART. 27)</th>
            </tr>
            <tr>
                <td colspan="3" rowspan="3" style="height: 20px;"></td>
                <td colspan="3" rowspan="3" style="height: 20px;"></td>
                <td colspan="3" rowspan="3" style="height: 20px;"></td>
            </tr>
            <tr>
            </tr>
            <tr>
            </tr>
            <tr>
                <th colspan="3">ELABORADO POR (LÍDER):<br>Técnico / Monitor de Seguridad y Salud en el Trabajo<br>Reg. SENESCYT / MDT:</th>
                <th colspan="3">ARTICULACIÓN MÉDICA (APOYO):<br>Médico de Salud en el Trabajo<br>Reg. ACESS / MSP:</th>
                <th colspan="3">REVISIÓN Y CONOCIMIENTO:<br>Presidente / Delegado Comité Paritario SST<br>Representante Empleador:</th>
            </tr>
        </tbody>
    </table>
</body>

</html>
