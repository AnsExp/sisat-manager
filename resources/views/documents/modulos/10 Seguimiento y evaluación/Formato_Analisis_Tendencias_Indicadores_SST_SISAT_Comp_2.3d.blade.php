<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FORMATO DE ANÁLISIS DE TENDENCIAS E INDICADORES DE SEGURIDAD Y SALUD EN EL TRABAJO (SISAT)</title>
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
                    <p style="text-align: center; font-weight: bold;">FORMATO DE ANÁLISIS DE TENDENCIAS E INDICADORES DE SEGURIDAD Y SALUD EN EL TRABAJO (SISAT)</p>
                    <p style="text-align: center; font-size: 8pt; color: gray;">Acuerdo Ministerial Nro. 00004-2026 | Tabla 1 (Art. 15) y Tabla 2 (Art. 16) — Componente 2.3.d (Exposición, Morbilidad, Accidentes, Enf. Profesionales y Ausentismo)</p>
                </td>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent" colspan="17">1. IDENTIFICACIÓN DEL CENTRO DE TRABAJO, GOBERNANZA Y GARANTÍA DE CONFIDENCIALIDAD (ARTS. 10.3, 32.7 Y 45)</th>
            </tr>
            <tr>
                <th colspan="2">Razón Social / Empresa:</th>
                <td colspan="4">[Ingrese Razón Social]</td>
                <th colspan="2">RUC:</th>
                <td colspan="4">[Ingrese RUC]</td>
                <th colspan="2">Categoría SISAT (Art. 15):</th>
                <td colspan="3"><b>Categoría IV (200-499 trab.)</b></td>
            </tr>
            <tr>
                <th colspan="2">Centro de Trabajo / Sede:</th>
                <td colspan="4">[Matriz / Planta / Sucursal]</td>
                <th colspan="2">CIIU / Actividad Económica:</th>
                <td colspan="4">[Código y Actividad]</td>
                <th colspan="2">Nivel de Riesgo Laboral:</th>
                <td colspan="3">Riesgo Alto</td>
            </tr>
            <tr>
                <th colspan="2">Período de Análisis:</th>
                <td colspan="4">Año 2026 (Enero - Diciembre)</td>
                <th colspan="2">Médico Salud Trabajo (Líder):</th>
                <td colspan="4">[Nombre y Reg. ACESS]</td>
                <th colspan="2">Técnico/Monitor SST (Apoyo):</th>
                <td colspan="3">[Nombre y Reg. MDT]</td>
            </tr>
            <tr>
                <td colspan="17">NOTA LEGAL DE CONFIDENCIALIDAD (ARTS. 10.3, 32.7 Y 45 A.M. 00004-2026): Este reporte consolida indicadores estadísticos anonimizados para la toma de decisiones del Empleador, el Comité Paritario/Delegado SST (Art. 27) y la Autoridad Sanitaria (Art. 46.1). Queda estrictamente prohibida la inclusión de nombres o diagnósticos individuales.</td>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent" colspan="17">2. TABLERO EJECUTIVO DE INDICADORES ANUALES CONSOLIDADOS (CÁLCULO AUTOMÁTICO DESDE SERIE MENSUAL)</th>
            </tr>
            <tr>
                <th colspan="3">NÓMINA PROMEDIO ANUAL</th>
                <th colspan="3">% EXPOSICIÓN CRÍTICA (&gt;TLV)</th>
                <th colspan="2">TASA MORBILIDAD GENERAL</th>
                <th colspan="3">ÍNDICE FRECUENCIA ACCID. (IF)</th>
                <th colspan="2">ÍNDICE GRAVEDAD ACCID. (IG)</th>
                <th colspan="2">ENF. RELACIONADAS / PROF.</th>
                <th colspan="2">% AUSENTISMO MÉDICO TOTAL</th>
            </tr>
            <tr>
                <td colspan="3" style="height: 20px;"></td>
                <td colspan="3" style="height: 20px;"></td>
                <td colspan="2" style="height: 20px;"></td>
                <td colspan="3" style="height: 20px;"></td>
                <td colspan="2" style="height: 20px;"></td>
                <td colspan="2" style="height: 20px;"></td>
                <td colspan="2" style="height: 20px;"></td>
            </tr>
            <tr>
                <th class="accent" colspan="17">3. SERIE TEMPORAL MENSUAL DE DATOS OPERATIVOS E INDICADORES DE GESTIÓN SST (ENERO - DICIEMBRE)</th>
            </tr>
            <tr>
                <th class="accent">Mes</th>
                <th class="accent">Periodo / Año</th>
                <th class="accent">N° Trabajadores Activos</th>
                <th class="accent">Horas-Hombre Trabajadas (HHT)</th>
                <th class="accent">Trabajadores Expuestos (&gt;Nivel Acción)</th>
                <th class="accent">% Expuestos sobre Nómina</th>
                <th class="accent">Casos Morbilidad General (CIE-10)</th>
                <th class="accent">Prevalencia Morbilidad (%)</th>
                <th class="accent">Accidentes de Trabajo Calificados/Presuntos</th>
                <th class="accent">Días Perdidos por Accidentes</th>
                <th class="accent">Casos Enf. Relacionadas al Trabajo (PMEE)</th>
                <th class="accent">Presuntas Enf. Profesionales / Calificadas</th>
                <th class="accent">Días Ausentismo Enfermedad Común</th>
                <th class="accent">Días Ausentismo Enf. Profesional</th>
                <th class="accent">Total Horas Ausentismo Médico</th>
                <th class="accent">Índice Frecuencia Accid. (IF x200k)</th>
                <th class="accent">% Tasa Ausentismo Médico (Art. 38)</th>
            </tr>
            <tr>
                <td><b>Enero</b></td>
                <td>2026-01</td>
                <td>240</td>
                <td>42240</td>
                <td>88</td>
                <td></td>
                <td>34</td>
                <td></td>
                <td>2</td>
                <td>14</td>
                <td>6</td>
                <td>0</td>
                <td>28</td>
                <td>0</td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <th>Febrero</th>
                <td>2026-02</td>
                <td>242</td>
                <td>38720</td>
                <td>88</td>
                <th></th>
                <td>31</td>
                <th></th>
                <td>1</td>
                <td>6</td>
                <td>5</td>
                <td>1</td>
                <td>22</td>
                <td>5</td>
                <th></th>
                <th></th>
                <th></th>
            </tr>
            <tr>
                <td><b>Marzo</b></td>
                <td>2026-03</td>
                <td>245</td>
                <td>43120</td>
                <td>85</td>
                <td></td>
                <td>29</td>
                <td></td>
                <td>1</td>
                <td>4</td>
                <td>4</td>
                <td>0</td>
                <td>19</td>
                <td>0</td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <th>Abril</th>
                <td>2026-04</td>
                <td>245</td>
                <td>41160</td>
                <td>82</td>
                <th></th>
                <td>26</td>
                <th></th>
                <td>0</td>
                <td>0</td>
                <td>4</td>
                <td>0</td>
                <td>16</td>
                <td>0</td>
                <th></th>
                <th></th>
                <th></th>
            </tr>
            <tr>
                <td><b>Mayo</b></td>
                <td>2026-05</td>
                <td>248</td>
                <td>43648</td>
                <td>80</td>
                <td></td>
                <td>25</td>
                <td></td>
                <td>1</td>
                <td>5</td>
                <td>3</td>
                <td>0</td>
                <td>18</td>
                <td>0</td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <th>Junio</th>
                <td>2026-06</td>
                <td>250</td>
                <td>42000</td>
                <td>78</td>
                <th></th>
                <td>22</td>
                <th></th>
                <td>0</td>
                <td>0</td>
                <td>3</td>
                <td>0</td>
                <td>15</td>
                <td>0</td>
                <th></th>
                <th></th>
                <th></th>
            </tr>
            <tr>
                <td><b>Julio</b></td>
                <td>2026-07</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td></td>
                <td>0</td>
                <td></td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <th>Agosto</th>
                <td>2026-08</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <th></th>
                <td>0</td>
                <th></th>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <th></th>
                <th></th>
                <th></th>
            </tr>
            <tr>
                <td><b>Septiembre</b></td>
                <td>2026-09</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td></td>
                <td>0</td>
                <td></td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <th>Octubre</th>
                <td>2026-10</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <th></th>
                <td>0</td>
                <th></th>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <th></th>
                <th></th>
                <th></th>
            </tr>
            <tr>
                <td><b>Noviembre</b></td>
                <td>2026-11</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td></td>
                <td>0</td>
                <td></td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <th>Diciembre</th>
                <td>2026-12</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <th></th>
                <td>0</td>
                <th></th>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <th></th>
                <th></th>
                <th></th>
            </tr>
            <tr>
                <th>CONSOLIDADO ANUAL</th>
                <th>2026</th>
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
                <th class="accent" colspan="17">4. ANÁLISIS COMPARATIVO DE TENDENCIAS INTERANUALES (AÑO BASE VS. AÑO ACTUAL) Y EVALUACIÓN DE METAS</th>
            </tr>
            <tr>
                <th class="accent" colspan="3">Dimensión Epidemiológica / SST</th>
                <th class="accent" colspan="3">Indicador Clave de Desempeño (KPI)</th>
                <th class="accent" colspan="2">Línea Base (Año Anterior)</th>
                <th class="accent" colspan="2">Resultado Actual (2026)</th>
                <th class="accent" colspan="2">Meta Institucional</th>
                <th class="accent" colspan="2">Variación % Interanual</th>
                <th class="accent">Tendencia</th>
                <th class="accent" colspan="2">Estado vs. Meta</th>
            </tr>
            <tr>
                <td colspan="3"><b>Exposición Ocupacional (Comp. 9.b)</b></td>
                <td colspan="3">% Trabajadores Expuestos &gt; Nivel de Acción</td>
                <td colspan="2">42%</td>
                <td colspan="2"></td>
                <td colspan="2">30%</td>
                <td colspan="2"></td>
                <td></td>
                <td colspan="2"></td>
            </tr>
            <tr>
                <th colspan="3">Morbilidad General (Comp. 9.a)</th>
                <td colspan="3">Tasa de Prevalencia de Morbilidad Común (%)</td>
                <td colspan="2">78%</td>
                <th colspan="2"></th>
                <td colspan="2">65%</td>
                <td colspan="2"></td>
                <th></th>
                <th colspan="2"></th>
            </tr>
            <tr>
                <td colspan="3"><b>Accidentabilidad Laboral (Comp. 5.a / 9.e)</b></td>
                <td colspan="3">Índice de Frecuencia de Accidentes (IF x200.000 HHT)</td>
                <td colspan="2">3.1</td>
                <td colspan="2"></td>
                <td colspan="2">2</td>
                <td colspan="2"></td>
                <td></td>
                <td colspan="2"></td>
            </tr>
            <tr>
                <th colspan="3">Severidad de Accidentes (Comp. 9.e)</th>
                <td colspan="3">Índice de Gravedad de Accidentes (IG x200.000 HHT)</td>
                <td colspan="2">18.5</td>
                <th colspan="2"></th>
                <td colspan="2">12</td>
                <td colspan="2"></td>
                <th></th>
                <th colspan="2"></th>
            </tr>
            <tr>
                <td colspan="3"><b>Enfermedades Relacionadas (Art. 41 PMEE)</b></td>
                <td colspan="3">Incidencia Anual de Casos en Vigilancia PMEE (%)</td>
                <td colspan="2">12%</td>
                <td colspan="2"></td>
                <td colspan="2">8%</td>
                <td colspan="2"></td>
                <td></td>
                <td colspan="2"></td>
            </tr>
            <tr>
                <th colspan="3">Enfermedades Profesionales (Comp. 7.d / 9.d)</th>
                <td colspan="3">Tasa de Presuntas / Calificadas Enf. Prof. (x100 trab.)</td>
                <td colspan="2">0.85</td>
                <th colspan="2"></th>
                <td colspan="2">0.4</td>
                <td colspan="2"></td>
                <th></th>
                <th colspan="2"></th>
            </tr>
            <tr>
                <td colspan="3"><b>Ausentismo Médico Global (Art. 38)</b></td>
                <td colspan="3">Tasa Global de Ausentismo por Causa Médica (%)</td>
                <td colspan="2">1.5%</td>
                <td colspan="2"></td>
                <td colspan="2">1%</td>
                <td colspan="2"></td>
                <td></td>
                <td colspan="2"></td>
            </tr>
            <tr>
                <th colspan="3">Salud Mental en el Trabajo (Art. 35 / Comp. 8.d)</th>
                <td colspan="3">% Cobertura Tamizaje Psicosocial y PAP</td>
                <td colspan="2">75%</td>
                <th colspan="2">92%</th>
                <td colspan="2">90%</td>
                <td colspan="2"></td>
                <th></th>
                <th colspan="2"></th>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent" colspan="17">5. INTERPRETACIÓN EPIDEMIOLÓGICA DE TENDENCIAS, ALERTAS TEMPRANAS Y ACCIONES PREVENTIVAS (ART. 11.4 Y COMP. 4.a)</th>
            </tr>
            <tr>
                <th colspan="4">Análisis de Exposición y Morbilidad por GES:</th>
                <td colspan="13">[Describir tendencias observadas en los Grupos de Exposición Similar, reducción de exposición por controles de ingeniería y comportamiento de enfermedades crónicas o respiratorias.]</td>
            </tr>
            <tr>
                <th colspan="4">Análisis de Siniestralidad y Ausentismo (Art. 38):</th>
                <td colspan="13">[Detallar evolución de índices de frecuencia/gravedad, áreas críticas de accidentabilidad e impacto de la Gestoría de Casos (Art. 40) en la reducción de días perdidos.]</td>
            </tr>
            <tr>
                <th colspan="4">Recomendaciones Técnicas y Médicas al Empleador:</th>
                <td colspan="13">[Establecer prioridades de intervención bajo jerarquía de controles (Comp. 4.a), actualización de PMEE (Art. 41) y recursos para el próximo período.]</td>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent" colspan="17">6. VALIDACIÓN TÉCNICA, PARTICIPACIÓN SOCIAL (ART. 27) Y RECEPCIÓN DEL EMPLEADOR</th>
            </tr>
            <tr>
                <td colspan="4" style="height: 20px;"></td>
                <td colspan="4" style="height: 20px;"></td>
                <td colspan="5" style="height: 20px;"></td>
                <td colspan="4" style="height: 20px;"></td>
            </tr>
            <tr>
                <th colspan="4">ELABORADO POR (LÍDER):<br>Médico de Salud en el Trabajo<br>Reg. ACESS / SENESCYT</th>
                <th colspan="4">APOYO TÉCNICO:<br>Técnico / Monitor de SST<br>Reg. MDT / SENESCYT</th>
                <th colspan="5">REVISADO POR (ART. 27):<br>Comité Paritario / Delegado SST<br>Representante Trabajadores</th>
                <th colspan="4">RECIBIDO Y APROBADO POR:<br>Representante Legal / Empleador<br>Fecha de Recepción: ____/____/2026</th>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent" colspan="11">DESGLOSE DE TENDENCIAS POR GRUPO DE EXPOSICIÓN SIMILAR (GES) Y FICHAS DE INDICADORES SST</th>
            </tr>
            <tr>
                <th class="accent" colspan="11">Complemento al Componente 2.3.d (Acuerdo Ministerial Nro. 00004-2026) — Estratificación por Riesgo y Fórmulas Oficiales de Cálculo</th>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent" colspan="11">1. ESTRATIFICACIÓN DE TENDENCIAS POR GRUPO DE EXPOSICIÓN SIMILAR (GES) Y FACTOR DE RIESGO</th>
            </tr>
            <tr>
                <th class="accent">Código GES</th>
                <th class="accent">Área / Proceso Operativo</th>
                <th class="accent">Factor de Riesgo Principal</th>
                <th class="accent">N° Expuestos</th>
                <th class="accent">Nivel Exposición (% TLV)</th>
                <th class="accent">Prevalencia Hallazgos Año Ant. (%)</th>
                <th class="accent">Prevalencia Hallazgos Año Act. (%)</th>
                <th class="accent">Variación Prevalencia</th>
                <th class="accent">Casos en PMEE (Art. 41)</th>
                <th class="accent">Accidentes en el GES</th>
                <th class="accent">Prioridad Intervención (Comp. 4.a)</th>
            </tr>
            <tr>
                <th>GES-01</th>
                <td>Producción / Molienda</td>
                <td>Físico (Ruido &gt;85 dBA)</td>
                <td>32</td>
                <td>108%</td>
                <td>28%</td>
                <td>22%</td>
                <th></th>
                <td>7</td>
                <td>1</td>
                <td>ALTA - Control Ingeniería</td>
            </tr>
            <tr>
                <td><b>GES-02</b></td>
                <td>Bodega y Despacho</td>
                <td>Ergonómico (Carga Manual)</td>
                <td>28</td>
                <td>92%</td>
                <td>35%</td>
                <td>29%</td>
                <td></td>
                <td>8</td>
                <td>2</td>
                <td>ALTA - Ayudas Mecánicas</td>
            </tr>
            <tr>
                <th>GES-03</th>
                <td>Laboratorio y Mezclas</td>
                <td>Químico (Solventes Orgánicos)</td>
                <td>14</td>
                <td>78%</td>
                <td>14%</td>
                <td>7%</td>
                <th></th>
                <td>1</td>
                <td>0</td>
                <td>MEDIA - Vigilancia PMEE</td>
            </tr>
            <tr>
                <td><b>GES-04</b></td>
                <td>Atención al Cliente / Caja</td>
                <td>Psicosocial (Alta Demanda)</td>
                <td>24</td>
                <td>85%</td>
                <td>25%</td>
                <td>21%</td>
                <td></td>
                <td>5</td>
                <td>0</td>
                <td>MEDIA - Programa Salud Mental</td>
            </tr>
            <tr>
                <th>GES-05</th>
                <td>Mantenimiento Eléctrico</td>
                <td>Mecánico / Eléctrico</td>
                <td>12</td>
                <td>70%</td>
                <td>8%</td>
                <td>8%</td>
                <th></th>
                <td>1</td>
                <td>1</td>
                <td>MEDIA - Permisos Trabajo</td>
            </tr>
            <tr>
                <td><b>GES-06</b></td>
                <td>[Ingrese Código GES]</td>
                <td>[Seleccione Factor]</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td></td>
                <td>0</td>
                <td>0</td>
                <td>[Definir Prioridad]</td>
            </tr>
            <tr>
                <th>GES-07</th>
                <td>[Ingrese Código GES]</td>
                <td>[Seleccione Factor]</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <th></th>
                <td>0</td>
                <td>0</td>
                <td>[Definir Prioridad]</td>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent" colspan="11">2. DICCIONARIO METODOLÓGICO Y FÓRMULAS ESTÁNDAR DE INDICADORES SST (MSP / SGRT-IESS / OIT)</th>
            </tr>
            <tr>
                <th class="accent" colspan="3">Nombre del Indicador</th>
                <th class="accent" colspan="4">Fórmula de Cálculo Estandarizada</th>
                <th class="accent" colspan="2">Constante / Unidad</th>
                <th class="accent" colspan="2">Referencia Normativa</th>
            </tr>
            <tr>
                <td colspan="3"><b>Índice de Frecuencia de Accidentes (IF)</b></td>
                <td colspan="4">(N° Total de Accidentes de Trabajo / Total Horas-Hombre Trabajadas) × 200.000</td>
                <td colspan="2">Por 200.000 HHT</td>
                <td colspan="2">Res. C.D. 513 IESS / OSHA / Art. 46.1</td>
            </tr>
            <tr>
                <th colspan="3">Índice de Gravedad de Accidentes (IG)</th>
                <td colspan="4">(N° Total de Días Perdidos por Accidentes / Total Horas-Hombre Trabajadas) × 200.000</td>
                <td colspan="2">Por 200.000 HHT</td>
                <td colspan="2">Res. C.D. 513 IESS / Art. 46.1</td>
            </tr>
            <tr>
                <td colspan="3"><b>Tasa de Incidencia de Enfermedad Profesional</b></td>
                <td colspan="4">(N° Casos Nuevos Presuntos o Calificados EP / Promedio Trabajadores Expuestos) × 100</td>
                <td colspan="2">Porcentaje (%)</td>
                <td colspan="2">Comp. 7.d y 9.d A.M. 00004-2026</td>
            </tr>
            <tr>
                <th colspan="3">Prevalencia de Hallazgos Tempranos (PMEE)</th>
                <td colspan="4">(Total Trabajadores con Hallazgos Clínicos Asociados / Total Trabajadores Evaluados en GES) × 100</td>
                <td colspan="2">Porcentaje (%)</td>
                <td colspan="2">Art. 3.20 y Art. 41 A.M. 00004-2026</td>
            </tr>
            <tr>
                <td colspan="3"><b>Tasa Global de Ausentismo Médico</b></td>
                <td colspan="4">(Total Horas Perdidas por Incapacidad Médica [AT + EP + EC] / Total HHT Programadas) × 100</td>
                <td colspan="2">Porcentaje (%)</td>
                <td colspan="2">Art. 38 y Art. 46.1 A.M. 00004-2026</td>
            </tr>
            <tr>
                <th colspan="3">Porcentaje de Exposición Crítica (&gt;TLV)</th>
                <td colspan="4">(N° Trabajadores en GES con Mediciones ≥ 100% TLV / Nómina Total Activa) × 100</td>
                <td colspan="2">Porcentaje (%)</td>
                <td colspan="2">Comp. 9.b A.M. 00004-2026</td>
            </tr>
        </tbody>
    </table>
</body>

</html>
