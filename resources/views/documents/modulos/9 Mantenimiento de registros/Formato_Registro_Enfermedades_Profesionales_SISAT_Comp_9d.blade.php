<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REGISTRO MAESTRO DE INVESTIGACIÓN, REPORTE Y DATOS DE PRESUNTAS ENFERMEDADES PROFESIONALES Y ENFERMEDADES PROFESIONALES CALIFICADAS (COMPONENTE 9.d)</title>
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
                    <p style="text-align: center; font-weight: bold;">REGISTRO MAESTRO DE INVESTIGACIÓN, REPORTE Y DATOS DE PRESUNTAS ENFERMEDADES PROFESIONALES Y ENFERMEDADES PROFESIONALES CALIFICADAS (COMPONENTE 9.d)</p>
                    <p style="text-align: center; font-size: 8pt; color: gray;">Acuerdo Ministerial Nro. 00004-2026 (Tabla 1 Art. 15, Tabla 2 Art. 16, Arts. 10.3, 34, 37, 40, 41, 43, 44, 45 y 46.1) | Ministerio de Salud Pública del Ecuador</p>
                </td>
            </tr>
        </tbody>
    </table>

    <p>
        <b>AVISO DE CONFIDENCIALIDAD CLÍNICA (ARTS. 10.3, 32.7 Y 45): Esta pestaña contiene diagnósticos médicos nominativos bajo custodia exclusiva del Médico de Salud en el Trabajo. Para reportes al empleador, Comité Paritario o auditorías administrativas utilice únicamente la Pestaña 2 (Consolidado Estadístico Anonimizado).</b>
    </p>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent" colspan="14">1. IDENTIFICACIÓN DEL CENTRO DE TRABAJO Y RESPONSABLES TÉCNICO-MÉDICOS</th>
                <th class="accent" colspan="14">2. INDICADORES CLAVE DE VIGILANCIA Y CALIFICACIÓN (KPIs AUTOMÁTICOS)</th>
            </tr>
            <tr>
                <th colspan="2">Razón Social / Empleador:</th>
                <td colspan="4"></td>
                <th colspan="2">RUC:</th>
                <td colspan="2"></td>
                <th colspan="2">Categoría SISAT (Art. 15):</th>
                <th colspan="2">Categoría IV (200 - 499 trab.)</th>
                <th colspan="2" rowspan="2">TOTAL CASOS INVESTIGADOS</th>
                <th colspan="2" rowspan="2">PRESUNTAS ENF. PROF. (SGRT)</th>
                <th colspan="2" rowspan="2">CALIFICADAS POR IESS (SÍ)</th>
                <th colspan="2" rowspan="2">EN TRÁMITE / EVALUACIÓN IESS</th>
                <th colspan="2" rowspan="2">DESCARTADAS / ENF. COMÚN</th>
                <th colspan="2" rowspan="2">REPORTADAS EN PLAZO (&lt;=10 DÍAS)</th>
                <th colspan="2" rowspan="2">DÍAS REPOSO / INCAPACIDAD</th>
            </tr>
            <tr>
                <th colspan="2">Centro de Trabajo / Sede:</th>
                <td colspan="4"></td>
                <th colspan="2">Unicódigo ACESS:</th>
                <td colspan="2"></td>
                <th colspan="2">Nivel de Riesgo Laboral:</th>
                <td colspan="2">Alto</td>
            </tr>
            <tr>
                <th colspan="2">Médico Salud Trabajo (Líder):</th>
                <td colspan="4"></td>
                <th colspan="2">Reg. SENESCYT:</th>
                <td colspan="2"></td>
                <th colspan="2">Período de Registro (Año):</th>
                <td colspan="2">2026</td>
                <td colspan="2" rowspan="2"></td>
                <td colspan="2" rowspan="2"></td>
                <td colspan="2" rowspan="2"></td>
                <td colspan="2" rowspan="2"></td>
                <td colspan="2" rowspan="2"></td>
                <td colspan="2" rowspan="2"></td>
                <td colspan="2" rowspan="2"></td>
            </tr>
            <tr>
                <th colspan="2">Técnico / Monitor SST (Apoyo):</th>
                <td colspan="4"></td>
                <th colspan="2">Reg. SENESCYT:</th>
                <td colspan="2"></td>
                <th colspan="2">Total Trabajadores Activos:</th>
                <td colspan="2"><b>250</b></td>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent" colspan="8">FASE A: IDENTIFICACIÓN DEL CASO Y EXPOSICIÓN OCUPACIONAL (GES - COMP. 7.a / 9.b)</th>
                <th class="accent" colspan="7">FASE B: HALLAZGOS CLÍNICOS Y DIAGNÓSTICO CIE-10 (COMP. 7.b / ART. 41)</th>
                <th class="accent" colspan="7">FASE C: INVESTIGACIÓN CAUSAL Y EXCLUSIÓN EXTRALABORAL (COMP. 7.c-7.d / ART. 34)</th>
                <th class="accent" colspan="6">FASE D: REPORTE SGRT-IESS, CALIFICACIÓN Y GESTIÓN DE CASO (ARTS. 37, 40 Y 46.1)</th>
            </tr>
            <tr>
                <th class="accent">N°</th>
                <th class="accent">Código Caso / Expediente</th>
                <th class="accent">Fecha Detección / Sospecha</th>
                <th class="accent">Cédula / ID Trabajador (Confidencial)</th>
                <th class="accent">Apellidos y Nombres (Confidencial)</th>
                <th class="accent">Sexo</th>
                <th class="accent">Puesto de Trabajo y Código GES</th>
                <th class="accent">Factor de Riesgo y Agente Etiológico</th>
                <th class="accent">Tiempo Exposición (Meses) y Medición TLV</th>
                <th class="accent">Fuente de Detección</th>
                <th class="accent">Tipo de Hallazgo (Art. 3.14 / 3.20)</th>
                <th class="accent">Diagnóstico Clínico Presuntivo / Definitivo</th>
                <th class="accent">Código CIE-10</th>
                <th class="accent">Grupo Prioritario / Vulnerable (Comp. 2.3.e)</th>
                <th class="accent">Fecha Inicio Investigación Interna</th>
                <th class="accent">Criterio 1: Coherencia Órgano Diana</th>
                <th class="accent">Criterio 2: Secuencia Temporal / Dosis</th>
                <th class="accent">Criterio 3: Exclusión Factores No Ocup. (Art. 34)</th>
                <th class="accent">Puntaje Causalidad (0-6)</th>
                <th class="accent">Dictamen Médico-Preventivo Interno</th>
                <th class="accent">Fecha Cierre Investigación Interna</th>
                <th class="accent">Clasificación Caso (Presunta / Común)</th>
                <th class="accent">Fecha Aviso / Reporte SGRT-IESS</th>
                <th class="accent">Días Transcurridos (Sospecha -&gt; Aviso)</th>
                <th class="accent">Cumplimiento Plazo Legal (&lt;=10 d. lab.)</th>
                <th class="accent">Estado Calificación SGRT-IESS</th>
                <th class="accent">Días Reposo / Incapacidad Acum.</th>
                <th class="accent">Gestor de Casos / Reinserción (Art. 40)</th>
            </tr>
            <tr>
                <td>1</td>
                <td>EJEMPLO-EP-001</td>
                <td>2026-03-10</td>
                <td>1712345678</td>
                <td>PÉREZ GÓMEZ JUAN CARLOS (FILA GUÍA - NO SUMA)</td>
                <td>Hombre</td>
                <td>Operador Prensa / GES-FIS-01</td>
                <td>Físico - Ruido continuo (&gt;85 dBA)</td>
                <td>64 meses | 91.5 dBA (107% TLV)</td>
                <td>Examen Periódico Anual</td>
                <td>Manifestación Temprana (Art. 3.20)</td>
                <td>Hipoacusia neurosensorial bilateral inducida por ruido</td>
                <td>H83.3</td>
                <td>No aplica</td>
                <td>2026-03-11</td>
                <td>Sí (2 pts)</td>
                <td>Sí (2 pts)</td>
                <td>Excluidos (2 pts)</td>
                <td></td>
                <td>Alta asociación ocupacional; derivar a SGRT-IESS e ingresar a PMEE Auditivo</td>
                <td>2026-03-18</td>
                <td>Presunta Enfermedad Profesional (SGRT)</td>
                <td>2026-03-20</td>
                <td></td>
                <td></td>
                <td>Calificada como Enfermedad Profesional (SÍ)</td>
                <td>12</td>
                <td>Reubicación temporal área &lt;80 dBA; control audiométrico semestral y reporte MSP</td>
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
                    <td style="height: 20px;"></td>
                    <td style="height: 20px;"></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent" colspan="11">CONSOLIDADO ESTADÍSTICO ANONIMIZADO DE ENFERMEDADES PROFESIONALES PARA MSP, EMPLEADOR Y COMITÉ PARITARIO (COMP. 9.d)</th>
            </tr>
            <tr>
                <th class="accent" colspan="11">Artículos 27, 44.3, 45 y 46.1 del Acuerdo Ministerial Nro. 00004-2026 | Sin exposición de datos nominativos ni diagnósticos individuales</th>
            </tr>
            <tr>
                <th colspan="11">GARANTÍA DE PROTECCIÓN DE DATOS DE SALUD (ART. 45): Este consolidado se alimenta automáticamente de la Pestaña 1 excluyendo nombres, cédulas y expedientes individuales, cumpliendo con el envío anual obligatorio a la Autoridad Sanitaria Nacional (MSP).</th>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th colspan="2">Razón Social:</th>
                <td colspan="4"></td>
                <th colspan="2">Categoría SISAT:</th>
                <td colspan="3"></td>
            </tr>
            <tr>
                <th colspan="2">Período Evaluado:</th>
                <td colspan="4"></td>
                <th colspan="2">Nómina Activa Total:</th>
                <td colspan="3"></td>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent" colspan="11">1. CONSOLIDADO POR FACTOR DE RIESGO OCUPACIONAL Y ESTATUS DE CALIFICACIÓN SGRT-IESS</th>
            </tr>
            <tr>
                <th class="accent">Factor de Riesgo Etiológico</th>
                <th class="accent">Total Casos Investigados</th>
                <th class="accent">Hombres</th>
                <th class="accent">Mujeres</th>
                <th class="accent">Presuntas Enf. Prof. (Reportadas SGRT)</th>
                <th class="accent">Calificadas SÍ (IESS)</th>
                <th class="accent">En Trámite / Evaluación IESS</th>
                <th class="accent">Descartadas / Enf. Común</th>
                <th class="accent">Tasa Incidencia Calificada (%)</th>
                <th class="accent">Días Reposo Acumulados</th>
                <th class="accent">Cumplimiento Plazo &lt;=10d (%)</th>
            </tr>
            <tr>
                <td>Físico (Ruido, Vibración, Radiaciones, Temp.)</td>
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
            </tr>
            <tr>
                <td>Químico (Polvos, Humos, Vapores, Solventes)</td>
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
            </tr>
            <tr>
                <td>Biológico (Virus, Bacterias, Hongos, Parásitos)</td>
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
            </tr>
            <tr>
                <td>Ergonómico (Posturas, Carga, Repetitividad)</td>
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
            </tr>
            <tr>
                <td>Psicosocial (Estrés laboral, Acoso, Burnout)</td>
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
            </tr>
            <tr>
                <td>Otros Factores / Exposiciones Mixtas</td>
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
            </tr>
            <tr>
                <th>TOTAL GENERAL DEL PERÍODO</th>
                <th></th>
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

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent" colspan="11">2. INDICADORES EPIDEMIOLÓGICOS Y DE GESTIÓN LEGAL (ARTÍCULOS 37, 40, 41 Y 46.1)</th>
            </tr>
            <tr>
                <th class="accent" colspan="4">Indicador de Gestión Epidemiológica</th>
                <th class="accent" colspan="3">Fórmula / Criterio Normativo</th>
                <th class="accent">Resultado</th>
                <th class="accent">Meta Legal</th>
                <th class="accent" colspan="2">Interpretación / Acción Requerida</th>
            </tr>
            <tr>
                <td colspan="4">Tasa de Oportunidad en Reporte al SGRT-IESS (Art. 37)</td>
                <td colspan="3">(Avisos &lt;=10 días laborables / Total presuntas EP) x 100</td>
                <td></td>
                <td>100.0%</td>
                <td colspan="2"></td>
            </tr>
            <tr>
                <td colspan="4">Índice de Confirmación Diagnóstica SGRT-IESS</td>
                <td colspan="3">(EP Calificadas SÍ / Total presuntas EP reportadas) x 100</td>
                <td></td>
                <td>Referencial</td>
                <td colspan="2">Evalúa pertinencia de investigación causal (Comp. 7.b-7.c)</td>
            </tr>
            <tr>
                <td colspan="4">Detección de Manifestaciones Tempranas y Eventos Centinela</td>
                <td colspan="3">Total casos detectados en fase temprana (Arts. 3.14 y 3.20)</td>
                <td></td>
                <td>&gt;= 100% en PMEE</td>
                <td colspan="2">Obliga activación inmediata de PMEE (Art. 41) y controles (Comp. 4.a)</td>
            </tr>
            <tr>
                <td colspan="4">Cobertura de Reinserción y Gestoría de Casos (Art. 40)</td>
                <td colspan="3">Casos calificados o presuntos con seguimiento activo</td>
                <td></td>
                <td>100% Casos</td>
                <td colspan="2">Acompañamiento integral desde el día 1 hasta alta o reubicación</td>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent" colspan="11">3. VALIDACIÓN TÉCNICO-MÉDICA Y RECEPCIÓN INSTITUCIONAL</th>
            </tr>
            <tr>
                <th colspan="4">ELABORADO POR (CUSTODIA CLÍNICA):<br>Médico de Salud en el Trabajo<br>Reg. SENESCYT / ACESS:</th>
                <th colspan="4">ARTICULADO CON (PREVENCIÓN TÉCNICA):<br>Técnico / Monitor de Seguridad y Salud<br>Reg. SENESCYT:</th>
                <th colspan="3">RECEPCIÓN DE ESTADÍSTICA ANONIMIZADA:<br>Representante Legal / Comité Paritario<br>Fecha de Entrega:</th>
            </tr>
            <tr>
                <td colspan="4">Firma y Sello: ____________________________________</td>
                <td colspan="4">Firma y Sello: ____________________________________</td>
                <td colspan="3">Firma y Sello: ____________________________________</td>
            </tr>
        </tbody>
    </table>
</body>

</html>
