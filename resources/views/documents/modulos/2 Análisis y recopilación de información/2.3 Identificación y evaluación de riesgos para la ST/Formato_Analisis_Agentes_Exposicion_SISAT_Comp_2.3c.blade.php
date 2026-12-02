<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MATRIZ DE ANÁLISIS DE AGENTES DE EXPOSICIÓN EN LOS TRABAJADORES (COMPONENTE 2.3.c)</title>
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
                    <p style="text-align: center; font-weight: bold;">MATRIZ DE ANÁLISIS DE AGENTES DE EXPOSICIÓN EN LOS TRABAJADORES (COMPONENTE 2.3.c)</p>
                </td>
            </tr>
        </tbody>
    </table>

    <p class="note">
        Acuerdo Ministerial Nro. 00004-2026 (MSP Ecuador) | Tabla 1 (Art. 15), Tabla 2 (Art. 16 - Obligatorio Cat. IV y V) y Art. 29.4-29.5 | Articulado con 2.3.a y 2.3.b (GES)
    </p>

    <table class="wide">
        <tbody>
            <tr>
                <th colspan="2">Razón Social:</th>
                <td colspan="4">[Nombre de la Empresa]</td>
                <th colspan="2">RUC:</th>
                <td colspan="4">[Número de RUC]</td>
                <th colspan="2">Categoría SISAT:</th>
                <td colspan="5">Categoría IV (100-199 trab.)</td>
            </tr>
            <tr>
                <th colspan="2">Líder Responsable (Tabla 1):</th>
                <td colspan="4">Monitor / Técnico de Seguridad e Higiene del Trabajo</td>
                <th colspan="2">Apoyo Técnico (Tabla 1):</th>
                <td colspan="4">Profesionales de la Salud (SISAT)</td>
                <th colspan="2">Fecha / Periodo:</th>
                <td colspan="5">[Mes / Año]</td>
            </tr>
            <tr>
                <th colspan="2">Norma Referencia TLV:</th>
                <td colspan="4">INEN / ACGIH / NIOSH / OSHA</td>
                <th colspan="2">N° Total Trabajadores:</th>
                <td colspan="4">[N°]</td>
                <th colspan="2">Código Documento:</th>
                <td colspan="5">SISAT-FOR-2.3c-01</td>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent" colspan="4">1. ARTICULACIÓN CON LITERALES 2.3.a Y 2.3.b (GES)</th>
                <th class="accent" colspan="7">2. CARACTERIZACIÓN DE EXPOSICIÓN Y VALORES LÍMITE PERMISIBLES (TLV)</th>
                <th class="accent" colspan="4">3. EFECTOS ADVERSOS A LA SALUD Y VIGILANCIA (2.3.a)</th>
                <th class="accent" colspan="4">4. CONTROLES Y SEGUIMIENTO (4.a)</th>
            </tr>
            <tr>
                <th class="accent">Código GES<br>(Comp. 2.3.b)</th>
                <th class="accent">Puestos / Área<br>Involucrados</th>
                <th class="accent">N° Trab.<br>Expuestos</th>
                <th class="accent">Hallazgos Vigilancia<br>Epidemiológica (Comp. 2.3.a)</th>
                <th class="accent">Factor de<br>Riesgo</th>
                <th class="accent">Agente Etiológico<br>Específico (Art. 3.3)</th>
                <th class="accent">Vía(s) de<br>Entrada</th>
                <th class="accent">Tipo y Tiempo<br>de Exposición</th>
                <th class="accent">Valor Límite<br>Permisible (TLV)</th>
                <th class="accent">Resultado<br>Medición (2.1.d)</th>
                <th class="accent">Nivel / % Dosis<br>Exposición</th>
                <th class="accent">Órgano(s) Diana<br>Afectados</th>
                <th class="accent">Efectos Adversos<br>Agudos y Crónicos</th>
                <th class="accent">Manifestaciones Tempranas<br>/ Eventos Centinela</th>
                <th class="accent">Protocolo Vigilancia /<br>PMEE Asignado (Art. 41)</th>
                <th class="accent">Controles Actuales<br>Implementados</th>
                <th class="accent">Eficacia<br>Control</th>
                <th class="accent">Acción Preventiva /<br>Correctiva (Comp. 4.a)</th>
                <th class="accent">Responsable y<br>Fecha Cierre</th>
            </tr>
            <tr>
                <td>GES-01</td>
                <td>Operadores de Prensa y Corte / Planta</td>
                <td>14</td>
                <td>2 trabajadores con caída umbral auditivo 4000 Hz (Comp. 2.3.a)</td>
                <td>Físico</td>
                <td>Ruido continuo e impacto (88-92 dBA)</td>
                <td>Auditiva (Oído)</td>
                <td>Continua / 8 h diarias</td>
                <td>85 dBA (TWA 8h)</td>
                <td>89.5 dBA</td>
                <th>Supera TLV (&gt;100%)</th>
                <td>Sistema auditivo (Cóclea) y SNC</td>
                <td>Agudo: fatiga auditiva, acúfenos.<br>Crónico: Hipoacusia neurosensorial bilateral (CIE-10: H83.3), hipertensión.</td>
                <td>Escotoma audiométrico en 4 kHz, tinnitus post-jornada.</td>
                <td>PMEE Conservación Auditiva + Audiometría semestral</td>
                <td>Orejeras NRR 27 dB + rotación parcial</td>
                <td>Media</td>
                <td>Encerramiento acústico de prensa (Ingeniería) + doble protección</td>
                <td>Técnico SST / 30-Jun</td>
            </tr>
            <tr>
                <td>GES-02</td>
                <td>Pintores y Preparadores / Cabina Pintura</td>
                <td>6</td>
                <td>1 caso con dermatitis irritativa y cefalea recurrente</td>
                <td>Químico</td>
                <td>Solventes orgánicos (Tolueno / Xileno)</td>
                <td>Inhalatoria y Dérmica</td>
                <td>Intermitente / 5 h diarias</td>
                <td>Tolueno: 20 ppm (TLV-TWA)</td>
                <td>14.5 ppm</td>
                <th>Nivel Acción (50-100%)</th>
                <td>SNC, Hígado, Riñón, Piel y Vías respiratorias</td>
                <td>Agudo: mareo, cefalea, irritación ocular/dérmica.<br>Crónico: encefalopatía tóxica, hepatotoxicidad.</td>
                <td>Alteración ácido hipúrico en orina, prurito cutáneo.</td>
                <td>PMEE Toxicológico + Ácido hipúrico / metilhipúrico en orina</td>
                <td>Extracción localizada + respirador vapores orgánicos</td>
                <td>Alta</td>
                <td>Mantenimiento trimestral de filtros y extracción + guantes nitrilo</td>
                <td>Médico y SST / 15-Jul</td>
            </tr>
            <tr>
                <td>GES-03</td>
                <td>Estibadores y Bodegueros / Logística</td>
                <td>18</td>
                <td>3 episodios de lumbalgia mecánica aguda en último año</td>
                <td>Ergonómico</td>
                <td>Manipulación manual de cargas (&gt;25 kg) y flexión tronco</td>
                <td>Biomecánica / Osteomuscular</td>
                <td>Repetitiva / 6 h diarias</td>
                <td>Límite peso recomendado NIOSH (23 kg ideal)</td>
                <td>Índice levantamiento: 1.8</td>
                <th>Supera TLV (&gt;100%)</th>
                <td>Columna dorsolumbar y miembros superiores</td>
                <td>Agudo: contractura lumbar, lumbago.<br>Crónico: hernia discal lumbar (CIE-10: M51), radiculopatía.</td>
                <td>Dolor lumbar inespecífico sin irradiación, fatiga muscular.</td>
                <td>PMEE Osteomuscular + Evaluación funcional columna</td>
                <td>Fajas lumbares (a retirar) + capacitación higiene postural</td>
                <td>Baja</td>
                <td>Implementar transpaletas eléctricas (Ingeniería) y fraccionar sacos a 20 kg</td>
                <td>Técnico SST / 31-Ago</td>
            </tr>
            @foreach (range(1, 21) as $i)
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
                </tr>
            @endforeach
            <tr>
                <th colspan="2">TOTAL TRABAJADORES ANALIZADOS POR GES:</th>
                <th></th>
                <th colspan="7">RESUMEN CUMPLIMIENTO TLV:</th>
                <th colspan="4"></th>
                <td colspan="5">Nota: Todo GES que supere TLV o Nivel de Acción debe vincularse a PMEE (Art. 41) y Jerarquía de Controles (Comp. 4.a).</td>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th colspan="6">ELABORADO POR (LÍDER COMP. 2.3.c):<br>Monitor o Técnico de Seguridad e Higiene del Trabajo</th>
                <th colspan="7">VALIDACIÓN CLÍNICO-EPIDEMIOLÓGICA (APOYO):<br>Profesional Médico / Salud SISAT (Reg. ACESS)</th>
                <th colspan="6">APROBADO POR:<br>Representante Legal / Gerencia General</th>
            </tr>
            <tr>
                <td colspan="6" rowspan="2" style="height: 20px;"></td>
                <td colspan="7" rowspan="2" style="height: 20px;"></td>
                <td colspan="6" rowspan="2" style="height: 20px;"></td>
            </tr>
            <tr>
            </tr>
            <tr>
                <td colspan="6">Nombre, Firma y Sello</td>
                <td colspan="7">Nombre, Firma y Sello</td>
                <td colspan="6">Nombre, Firma y Sello</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">GUÍA TÉCNICA PARA EL ANÁLISIS DE AGENTES DE EXPOSICIÓN (COMPONENTE 2.3.c)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Variable / Parámetro</th>
                <th class="accent">Referencia Normativa / Técnica</th>
                <th class="accent">Criterio de Aplicación en la Matriz</th>
                <th class="accent">Responsable</th>
            </tr>
            <tr>
                <td><b>1. Base Legal y Articulación</b></td>
                <td>Acuerdo Ministerial Nro. 00004-2026 (Art. 15 Tabla 1, Art. 16 Tabla 2 y Art. 29.4-29.5)</td>
                <td>El análisis del literal 2.3.c se construye obligatoriamente cruzando los hallazgos de la vigilancia epidemiológica (2.3.a) con la conformación de Grupos de Exposición Similar - GES (2.3.b). Es de cumplimiento obligatorio en Categorías IV y V, y sirve como estándar técnico para investigaciones de enfermedades profesionales en categorías inferiores.</td>
                <td>Monitor/Técnico SST (Líder) + Profesionales de Salud SISAT (Apoyo)</td>
            </tr>
            <tr>
                <td><b>2. Vías de Entrada al Organismo</b></td>
                <td>Inhalatoria, Dérmica, Digestiva, Parenteral, Auditiva y Biomecánica</td>
                <td>Determina la ruta por la cual el agente físico, químico o biológico ingresa o interactúa con el trabajador, orientando tanto la selección del EPP como los biomarcadores de exposición (BEI).</td>
                <td>Técnico SST y Médico Ocupacional</td>
            </tr>
            <tr>
                <td><b>3. Tipos y Tiempos de Exposición</b></td>
                <td>Continua, Intermitente, Ocasional o Pico</td>
                <td>Permite ponderar la dosis recibida durante la jornada laboral (8 horas diarias o 40 horas semanales) y aplicar factores de corrección en jornadas extendidas o turnos rotativos.</td>
                <td>Técnico SST</td>
            </tr>
            <tr>
                <td><b>4. Valores Límite Permisibles (TLV)</b></td>
                <td>TWA (Media Ponderada), STEL (Corto Tiempo), Ceiling (Techo) y BEI (Biológicos)</td>
                <td>Concentraciones o intensidades máximas a las que casi todos los trabajadores pueden estar expuestos repetidamente sin sufrir efectos adversos. Si la medición alcanza el 50% del TLV (Nivel de Acción), se deben activar controles preventivos y vigilancia médica.</td>
                <td>Técnico SST (Higiene) y Médico Ocupacional</td>
            </tr>
            <tr>
                <td><b>5. Efectos Adversos y Manifestaciones Tempranas</b></td>
                <td>Art. 3.14 (Eventos Centinela) y Art. 3.20 (Manifestaciones Tempranas)</td>
                <td>Identifica los órganos diana y las primeras expresiones clínicas o subclínicas (ej. escotoma audiométrico, alteración de metabolitos urinarios, fatiga muscular) para intervenir antes de que evolucionen a enfermedad profesional crónica.</td>
                <td>Médico Ocupacional (SISAT)</td>
            </tr>
            <tr>
                <td><b>6. Vinculación con PMEE y Controles</b></td>
                <td>Art. 41 (PMEE) y Componente 4.a (Jerarquía de Controles)</td>
                <td>Todo GES con exposición superior al Nivel de Acción o con hallazgos epidemiológicos positivos en 2.3.a debe ingresar a un Programa de Monitoreo Epidemiológico Especializado (PMEE) y recibir medidas bajo jerarquía: Eliminación, Sustitución, Ingeniería, Administrativos y EPP.</td>
                <td>Equipo Transdisciplinario SISAT y SST</td>
            </tr>
        </tbody>
    </table>
</body>

</html>
