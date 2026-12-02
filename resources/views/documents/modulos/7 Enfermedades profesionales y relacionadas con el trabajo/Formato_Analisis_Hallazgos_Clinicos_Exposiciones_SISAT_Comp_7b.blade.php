<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MATRIZ DE ANÁLISIS DE HALLAZGOS CLÍNICOS ASOCIADOS CON EXPOSICIONES ESPECÍFICAS (COMPONENTE 7.b)</title>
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
                    <p style="text-align: center; font-weight: bold;">MATRIZ DE ANÁLISIS DE HALLAZGOS CLÍNICOS ASOCIADOS CON EXPOSICIONES ESPECÍFICAS (COMPONENTE 7.b)</p>
                    <p style="text-align: center; font-size: 8pt; color: gray;">Acuerdo Ministerial Nro. 00004-2026 (Normativa Técnica SISAT) | Tabla 1 (Art. 15) y Tabla 2 (Art. 16) - Comp. 7.b | Arts. 32, 34, 41, 43 y 45 | Aplicable: Categorías II, III, IV, V y &lt;50 Trab. Alto Riesgo</p>
                </td>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th colspan="22">AVISO DE CONFIDENCIALIDAD CLÍNICA (ART. 45 Y ART. 10.3): Documento de custodia exclusiva del Médico Ocupacional del SISAT. Contiene datos sensibles de salud (diagnósticos CIE-10 y biomarcadores). Prohibida su divulgación nominativa al empleador o terceros no autorizados.</th>
            </tr>
            <tr>
                <th colspan="3">RAZÓN SOCIAL / EMPRESA:</th>
                <td colspan="5"></td>
                <th colspan="3">RUC:</th>
                <td colspan="4"></td>
                <th colspan="3">CATEGORÍA SISAT:</th>
                <td colspan="4">Categoría III (100 - 499 Trab.)</td>
            </tr>
            <tr>
                <th colspan="3">CENTRO DE TRABAJO / SEDE:</th>
                <td colspan="5"></td>
                <th colspan="3">NIVEL DE RIESGO LABORAL:</th>
                <td colspan="4">Alto</td>
                <th colspan="3">PERÍODO DE ANÁLISIS:</th>
                <td colspan="4">Año 2026 - Semestre I</td>
            </tr>
            <tr>
                <th colspan="3">MÉDICO OCUPACIONAL RESPONSABLE:</th>
                <td colspan="5"></td>
                <th colspan="3">REGISTRO SENESCYT / ACESS:</th>
                <td colspan="4"></td>
                <th colspan="3">TÉCNICO SST ARTICULADOR (COMP. 7.a):</th>
                <td colspan="4"></td>
            </tr>
            <tr>
                <th colspan="3">TOTAL TRABAJADORES EXPUESTOS (GES):</th>
                <th colspan="5"></th>
                <th colspan="3">CASOS CON HALLAZGOS ASOCIADOS:</th>
                <th colspan="4"></th>
                <th colspan="3">CASOS DERIVADOS A INVESTIGACIÓN (7.c/7.d):</th>
                <th colspan="4"></th>
            </tr>
            <tr>
                <th class="accent" colspan="5">I. IDENTIFICACIÓN DEL TRABAJADOR Y PUESTO</th>
                <th class="accent" colspan="4">II. EXPOSICIÓN ESPECÍFICA (ARTICULACIÓN COMP. 7.a)</th>
                <th class="accent" colspan="5">III. HALLAZGOS CLÍNICOS, PARACLÍNICOS Y BIOMARCADORES (ART. 32)</th>
                <th class="accent" colspan="5">IV. CRITERIOS DE ASOCIACIÓN Y EXCLUSIÓN (ARTS. 34 Y 41)</th>
                <th class="accent" colspan="3">V. DICTAMEN Y CONDUCTA MÉDICA (COMP. 7.c / 7.d)</th>
            </tr>
            <tr>
                <th class="accent">N°</th>
                <th class="accent">Cédula / ID</th>
                <th class="accent">Apellidos y Nombres</th>
                <th class="accent">Puesto de Trabajo / Área</th>
                <th class="accent">Antigüedad en Puesto (Meses)</th>
                <th class="accent">Código GES (Comp. 7.a)</th>
                <th class="accent">Factor de Riesgo Principal</th>
                <th class="accent">Agente Etiológico Específico</th>
                <th class="accent">Nivel Exposición Higiénica (TLV / Evaluación)</th>
                <th class="accent">Tipo de Evaluación Médica (Art. 32)</th>
                <th class="accent">Síntomas / Signos Clínicos Reportados</th>
                <th class="accent">Hallazgos en Exámenes Específicos / Biomarcadores</th>
                <th class="accent">Diagnóstico Presuntivo / Definitivo (Código CIE-10)</th>
                <th class="accent">Clasificación del Hallazgo (Art. 3)</th>
                <th class="accent">Coherencia Órgano Diana - Agente (¿Sí/No?)</th>
                <th class="accent">Secuencia Temporal Compatible (¿Sí/No?)</th>
                <th class="accent">Relación Dosis-Respuesta / Tiempo (¿Sí/No?)</th>
                <th class="accent">Factores Extralaborales Descartados (Art. 34)</th>
                <th class="accent">Puntaje Causalidad (0-4)</th>
                <th class="accent">Grado de Asociación Clínica - Exposición</th>
                <th class="accent">Aptitud Médica Laboral (Art. 32.7)</th>
                <th class="accent">Acción Médica y Epidemiológica (Comp. 7.c / 7.d / Art. 41)</th>
            </tr>
            <tr>
                <td>1</td>
                <td>EJ-0912345678</td>
                <td>[EJEMPLO] Pérez Gómez Juan Carlos</td>
                <td>Operador de Prensa Hidráulica / Planta</td>
                <td>48</td>
                <td>GES-01</td>
                <td>Físico</td>
                <td>Ruido continuo &gt; 85 dB(A)</td>
                <td>Alto (&gt; TLV: 89.5 dB(A))</td>
                <td>Periódica Anual</td>
                <td>Acúfenos bilaterales vespertinos e hipoacusia leve</td>
                <td>Audiometría: Escotoma bilateral a 4000 Hz (45 dB OI / 40 dB OD)</td>
                <td>H83.3 - Efectos del ruido sobre el oído interno</td>
                <td>Manifestación Temprana (Art. 3.20)</td>
                <td>Sí</td>
                <td>Sí</td>
                <td>Sí</td>
                <td>Sí</td>
                <td></td>
                <td></td>
                <td>Apto con Restricciones / Reubicación</td>
                <td>Derivar a Investigación EP (Comp. 7.c/7.d)</td>
            </tr>
            @foreach (range(2, 31) as $i)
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
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent" colspan="11">CONSOLIDADO EPIDEMIOLÓGICO DE HALLAZGOS CLÍNICOS POR GRUPO DE EXPOSICIÓN SIMILAR (GES)</th>
            </tr>
            <tr>
                <th class="accent" colspan="11">Anexo Técnico Anonimizado para Comité Paritario, Técnico SST (Comp. 4.a) y Alta Dirección | Protección de Confidencialidad Médica (Art. 45)</th>
            </tr>
            <tr>
                <td colspan="11">INSTRUCCIÓN DE USO: Este tablero consolida tasas de prevalencia por GES sin nombres ni cédulas, permitiendo priorizar controles de ingeniería/administrativos y activar PMEE (Art. 41).</td>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent">Código GES</th>
                <th class="accent">Área / Proceso Operativo</th>
                <th class="accent">Factor de Riesgo y Agente Etiológico</th>
                <th class="accent">Total Trabajadores en GES (N)</th>
                <th class="accent">Trabajadores Evaluados (n)</th>
                <th class="accent">% Cobertura Evaluación</th>
                <th class="accent">Casos con Manifestaciones Tempranas (Art. 3.20)</th>
                <th class="accent">Casos con Alta Asociación / Presunta EP</th>
                <th class="accent">% Prevalencia de Hallazgos Asociados</th>
                <th class="accent">Nivel de Alerta Epidemiológica del GES</th>
                <th class="accent">Medida de Intervención Prioritaria (Jerarquía Comp. 4.a / PMEE)</th>
            </tr>
            <tr>
                <td>GES-01</td>
                <td>Prensado y Estampado</td>
                <td>Físico: Ruido continuo &gt; 85 dB(A)</td>
                <td>25</td>
                <td>25</td>
                <td></td>
                <td>3</td>
                <td>1</td>
                <td></td>
                <td></td>
                <td>Aislamiento acústico en prensas + rotación + PMEE Auditivo</td>
            </tr>
            <tr>
                <td>GES-02</td>
                <td>Soldadura y Corte</td>
                <td>Químico: Humos metálicos (Fe, Mn, Cr)</td>
                <td>18</td>
                <td>18</td>
                <th></th>
                <td>2</td>
                <td>0</td>
                <th></th>
                <td></td>
                <td>Extracción localizada en punto de origen + espirometría semestral</td>
            </tr>
            <tr>
                <td>GES-03</td>
                <td>Bodega y Despacho</td>
                <td>Ergonómico: Manipulación manual de cargas</td>
                <td>30</td>
                <td>29</td>
                <td></td>
                <td>4</td>
                <td>1</td>
                <td></td>
                <td></td>
                <td>Ayudas mecánicas (transpaletas eléctricas) + PMEE Osteomuscular</td>
            </tr>
            @foreach (range(1, 13) as $i)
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
                </tr>
            @endforeach
            <tr>
                <th class="accent" colspan="3">TOTAL CONSOLIDADO DEL CENTRO DE TRABAJO</th>
                <th class="accent"></th>
                <th class="accent"></th>
                <th class="accent"></th>
                <th class="accent"></th>
                <th class="accent"></th>
                <th class="accent"></th>
                <th class="accent">Indicador Global de Prevalencia</th>
                <th class="accent">Alimentar Informe Epidemiológico (Comp. 2.3.h)</th>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent" colspan="11">VALIDACIÓN TÉCNICA Y MÉDICA DEL ANÁLISIS EPIDEMIOLÓGICO (ART. 15 - COMPONENTE 7.b)</th>
            </tr>
            <tr>
                <th colspan="4">ELABORADO POR (LÍDER DEL COMPONENTE 7.b):<br>Médico Ocupacional del SISAT<br>Nombre: ___________________________<br>Registro SENESCYT / ACESS: __________<br>Firma y Sello: ______________________</th>
                <th colspan="4">ARTICULADO CON (GESTIÓN DE RIESGOS 7.a):<br>Técnico / Responsable de SST<br>Nombre: ___________________________<br>Registro SENESCYT: __________________<br>Firma: _____________________________</th>
                <th colspan="3">REVISADO / CONOCIMIENTO:<br>Representante Empleador / Comité Paritario<br>Nombre: ___________________________<br>Cargo: _____________________________<br>Firma y Fecha: ______________________</th>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent" colspan="5">GUÍA METODOLÓGICA PARA EL ANÁLISIS DE ASOCIACIÓN CLÍNICO - EXPOSICIÓN (COMP. 7.b)</th>
            </tr>
            <tr>
                <th class="accent" colspan="5">Criterios Técnicos de Causalidad (Art. 41), Exclusión de Factores Extralaborales (Art. 34) y Ruta de Derivación Normativa</th>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Criterio / Variable</th>
                <th class="accent">Base Legal (AM 00004-2026)</th>
                <th class="accent">Descripción Operativa para el Médico Ocupacional</th>
                <th class="accent">Preguntas Clave de Verificación</th>
                <th class="accent">Acción en la Matriz (Pestaña 1)</th>
            </tr>
            <tr>
                <th>1. Coherencia Órgano Diana - Agente</th>
                <td>Art. 41 (Especificidad y Coherencia)</td>
                <td>El cuadro clínico, laboratorio o estudio funcional corresponde biológicamente al mecanismo de acción del agente identificado en el GES.</td>
                <td>¿El órgano afectado y la patología CIE-10 están descritos científicamente para el agente etiológico del puesto?</td>
                <td>Marcar 'Sí' o 'No' en Columna O.</td>
            </tr>
            <tr>
                <td><b>2. Secuencia Temporal Compatible</b></td>
                <td>Art. 41 (Secuencia Temporal)</td>
                <td>La exposición laboral al agente específico precedió al inicio de los síntomas, signos o alteraciones paraclínicas.</td>
                <td>¿El trabajador ingresó sano (examen pre-ocupacional normal) y desarrolló el hallazgo tras exponerse al riesgo?</td>
                <td>Marcar 'Sí' o 'No' en Columna P.</td>
            </tr>
            <tr>
                <th>3. Relación Dosis - Respuesta / Tiempo</th>
                <td>Art. 41 (Fuerza y Dosis-Respuesta)</td>
                <td>La magnitud de la exposición (mediciones ambientales &gt; TLV o jornadas prolongadas) y la antigüedad en el puesto explican la aparición del daño.</td>
                <td>¿El nivel de exposición supera los límites permisibles o existe tiempo suficiente de latencia/acumulación?</td>
                <td>Marcar 'Sí' o 'No' en Columna Q.</td>
            </tr>
            <tr>
                <td><b>4. Exclusión de Factores Extralaborales</b></td>
                <td>Art. 34 y Comp. 7.c</td>
                <td>Evaluación diferencial de antecedentes personales, hábitos, hobbies, segundo empleo o patologías congénitas/comunes que expliquen por sí solas el cuadro.</td>
                <td>¿Se descartaron causas no laborales predominantes mediante anamnesis dirigida y exámenes complementarios?</td>
                <td>Marcar 'Sí' o 'No' en Columna R.</td>
            </tr>
            <tr>
                <th>5. Manifestaciones Tempranas y Eventos Centinela</th>
                <td>Art. 3.14, Art. 3.20 y Art. 43</td>
                <td>Detección de alteraciones subclínicas reversibles (ej. escotoma auditivo, elevación leve de biomarcador) o casos índice graves que alertan falla de controles.</td>
                <td>¿El hallazgo exige vigilancia estrecha (PMEE) o constituye un evento centinela que obliga a auditar todo el GES?</td>
                <td>Clasificar en Columna N y activar PMEE o Investigación.</td>
            </tr>
        </tbody>
    </table>
</body>

</html>
