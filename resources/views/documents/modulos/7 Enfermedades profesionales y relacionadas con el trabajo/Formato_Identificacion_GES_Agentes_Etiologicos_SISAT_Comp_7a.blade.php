<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MATRIZ DE IDENTIFICACIÓN DE GRUPOS DE EXPOSICIÓN SIMILAR (GES) Y AGENTES ETIOLÓGICOS DE ENFERMEDADES PROFESIONALES</title>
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
                    <p style="text-align: center; font-weight: bold;">MATRIZ DE IDENTIFICACIÓN DE GRUPOS DE EXPOSICIÓN SIMILAR (GES) Y AGENTES ETIOLÓGICOS DE ENFERMEDADES PROFESIONALES</p>
                    <p style="text-align: center; font-size: 8pt; color: gray;">SISTEMA DE SALUD EN EL TRABAJO (SISAT) | Acuerdo Ministerial Nro. 00004-2026 – Tabla 1 (Componente 7.a y 2.3.b) y Tabla 2 (Art. 16) | Aplicable: Categorías II, III, IV, V y &lt;50 trab. Riesgo Alto</p>
                </td>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th colspan="2">RAZÓN SOCIAL / EMPRESA:</th>
                <td colspan="2"></td>
                <th colspan="2">RUC:</th>
                <td colspan="2"></td>
                <th colspan="2">CATEGORÍA SISAT:</th>
                <td colspan="2">Categoría III</td>
                <th colspan="2">CÓDIGO DOC.:</th>
                <td colspan="2">SISAT-FOR-7A-001</td>
            </tr>
            <tr>
                <th colspan="2">CENTRO DE TRABAJO / SEDE:</th>
                <td colspan="2"></td>
                <th colspan="2">ACTIVIDAD ECONÓMICA (CIIU):</th>
                <td colspan="2"></td>
                <th colspan="2">NIVEL DE RIESGO LABORAL:</th>
                <td colspan="2">Alto</td>
                <th colspan="2">FECHA ELABORACIÓN:</th>
                <td colspan="2"></td>
            </tr>
            <tr>
                <th colspan="2">MÉDICO OCUPACIONAL RESPONSABLE:</th>
                <td colspan="2"></td>
                <th colspan="2">REG. ACESS / MSP:</th>
                <td colspan="2"></td>
                <th colspan="2">TÉCNICO / MONITOR SST:</th>
                <td colspan="2"></td>
                <th colspan="2">NÓMINA TOTAL ACTIVA:</th>
                <td colspan="2"></td>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th colspan="16">1. CARACTERIZACIÓN DE GRUPOS DE EXPOSICIÓN SIMILAR (GES), AGENTES ETIOLÓGICOS Y VIGILANCIA MÉDICA ESPECÍFICA</th>
            </tr>
            <tr>
                <th class="accent">Código GES</th>
                <th class="accent">Denominación del Grupo de Exposición Similar (GES)</th>
                <th class="accent">Área / Proceso Operativo</th>
                <th class="accent">Puestos de Trabajo Agrupados</th>
                <th class="accent">Tareas Críticas / Actividades Homogéneas</th>
                <th class="accent">Horas / Día Exposición</th>
                <th class="accent">N° Trab. Expuestos</th>
                <th class="accent">Tipo de Factor de Riesgo</th>
                <th class="accent">Agente Etiológico Específico (Físico, Químico, Biológico, Ergonómico, Psicosocial)</th>
                <th class="accent">Vía de Ingreso / Órgano Diana</th>
                <th class="accent">Posible Enfermedad Profesional Asociada (CIE-10 / OIT / SGRT)</th>
                <th class="accent">Nivel de Riesgo IPER / Higiene</th>
                <th class="accent">Medición Ambiental / Higiénica Disponible</th>
                <th class="accent">Protocolo de Vigilancia Médica y Paraclínicos Específicos</th>
                <th class="accent">Periodicidad Vigilancia</th>
                <th class="accent">¿Requiere PMEE? (Art. 41)</th>
            </tr>
            <tr>
                <td>GES-01</td>
                <td>Operadores de Maquinaria Pesada y Molienda</td>
                <td>Producción / Planta</td>
                <td>Operador de molino, Ayudante de planta</td>
                <td>Molienda continua, alimentación de tolvas, limpieza de filtros</td>
                <td>8</td>
                <td>14</td>
                <td>Físico</td>
                <td>Ruido continuo e intermitente (&gt;85 dBA) y vibración cuerpo entero</td>
                <td>Auditivo / Sistema osteomuscular</td>
                <td>Hipoacusia neurosensorial inducida por ruido (H83.3) / Trastornos por vibración (T75.2)</td>
                <td>Alto</td>
                <td>Dosimetría de ruido: 89.4 dBA (Supera TLV)</td>
                <td>Audiometría tonal aérea/ósea basal y periódica + Otoscopia + Cuestionario osteomuscular</td>
                <td>Semestral</td>
                <td>SÍ - Obligatorio</td>
            </tr>
            <tr>
                <td>GES-02</td>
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
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-03</td>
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
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-04</td>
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
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-05</td>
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
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-06</td>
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
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-07</td>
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
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-08</td>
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
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-09</td>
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
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-10</td>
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
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-11</td>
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
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-12</td>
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
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-13</td>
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
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-14</td>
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
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-15</td>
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
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-16</td>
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
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-17</td>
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
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-18</td>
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
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-19</td>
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
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-20</td>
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
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-21</td>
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
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-22</td>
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
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-23</td>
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
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-24</td>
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
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-25</td>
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
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <th colspan="6">TOTAL TRABAJADORES AGRUPADOS EN GRUPOS DE EXPOSICIÓN SIMILAR (GES)</th>
                <th></th>
                <th colspan="9"></th>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th colspan="16">2. VALIDACIÓN TÉCNICA, ARTICULACIÓN MÉDICA Y PARTICIPACIÓN DE LOS TRABAJADORES (Art. 16 Tabla 2 y Art. 27 AM 00004-2026)</th>
            </tr>
            <tr>
                <th colspan="4">ELABORADO POR (Técnico / Monitor SST - Líder Comp. 7.a)</th>
                <th colspan="4">REVISADO / ARTICULADO POR (Médico Ocupacional - Apoyo)</th>
                <th colspan="4">APROBADO POR (Representante Legal / Empleador)</th>
                <th colspan="4">CONOCIMIENTO SOCIAL (Comité Paritario / Delegado SST)</th>
            </tr>
            <tr>
                <td colspan="4" style="height: 20px;"></td>
                <td colspan="4" style="height: 20px;"></td>
                <td colspan="4" style="height: 20px;"></td>
                <td colspan="4" style="height: 20px;"></td>
            </tr>
            <tr>
                <td colspan="4">Nombre:<br>C.I. / Registro:<br>Fecha:</td>
                <td colspan="4">Nombre:<br>C.I. / Registro:<br>Fecha:</td>
                <td colspan="4">Nombre:<br>C.I. / Registro:<br>Fecha:</td>
                <td colspan="4">Nombre:<br>C.I. / Registro:<br>Fecha:</td>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent" colspan="11">REGISTRO NOMINAL DE TRABAJADORES ASIGNADOS A GRUPOS DE EXPOSICIÓN SIMILAR (GES)</th>
            </tr>
            <tr>
                <th class="accent" colspan="11">ANEXO OPERATIVO DE TRAZABILIDAD CLÍNICO-OCUPACIONAL | Uso Confidencial del Servicio de Salud en el Trabajo (Art. 45 AM 00004-2026)</th>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent">N°</th>
                <th class="accent">Cédula / Pasaporte</th>
                <th class="accent">Apellidos y Nombres del Trabajador</th>
                <th class="accent">Sexo</th>
                <th class="accent">Fecha Ingreso</th>
                <th class="accent">Área / Proceso</th>
                <th class="accent">Puesto de Trabajo</th>
                <th class="accent">Código GES Asignado</th>
                <th class="accent">Agente(s) Etiológico(s) Principal(es)</th>
                <th class="accent">Grupo Prioritario / Vulnerable (Comp. 2.3.e)</th>
                <th class="accent">Estado de Inclusión en Vigilancia Médica</th>
            </tr>
            @foreach (range(1, 51) as $i)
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
                </tr>
            @endforeach
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent" colspan="5">GUÍA TÉCNICA DE REFERENCIA: CONFORMACIÓN DE GES Y AGENTES ETIOLÓGICOS DE ENFERMEDADES PROFESIONALES</th>
            </tr>
            <tr>
                <th class="accent" colspan="5">Basado en el Acuerdo Ministerial Nro. 00004-2026 (Art. 3.17, Art. 16 Tabla 2 Comp. 2.3.b / 7.a, Art. 41) y Listado de Enfermedades Profesionales OIT / SGRT-IESS</th>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Factor de Riesgo</th>
                <th class="accent">Agentes Etiológicos Frecuentes</th>
                <th class="accent">Patologías Ocupacionales Asociadas (CIE-10)</th>
                <th class="accent">Criterios para Agrupar en un Mismo GES</th>
                <th class="accent">Evaluaciones y Biomarcadores Sugeridos</th>
            </tr>
            <tr>
                <th>1. AGENTES FÍSICOS</th>
                <td>Ruido (&gt;85 dBA), vibraciones mano-brazo / cuerpo entero, radiaciones ionizantes y no ionizantes, temperaturas extremas (calor/frío), presiones anormales.</td>
                <td>Hipoacusia neurosensorial (H83.3), Síndrome de Raynaud / trastornos por vibración (T75.2), Catarata por radiación (H26.8), Golpe de calor (T67.0).</td>
                <td>Misma fuente emisora, mismo nivel de intensidad/dosis medida, tiempo de exposición equivalente y uso del mismo tipo de control/EPP.</td>
                <td>Audiometría tonal, espirometría, examen osteomuscular/vascular periférico, dosimetría personal, valoración oftalmológica.</td>
            </tr>
            <tr>
                <th>2. AGENTES QUÍMICOS</th>
                <td>Polvos minerales (sílice, asbesto, carbón), humos metálicos (plomo, soldadura), solventes orgánicos (benceno, tolueno, xileno), plaguicidas (organofosforados), gases irritantes.</td>
                <td>Neumoconiosis / Silicosis (J62), Asma ocupacional (J45), Dermatitis de contacto (L23), Intoxicación por plomo (T56.0) o plaguicidas (T60.0), Leucemias ocupacionales (C91-C95).</td>
                <td>Manipulación o presencia ambiental de la misma sustancia química, vía de ingreso similar (inhalatoria/dérmica) y concentración ambiental homogénea.</td>
                <td>Espirometría (FVC/FEV1), Rx tórax técnica OIT, biometría hemática, perfil hepático/renal, colinesterasa eritrocitaria, plombemia, ácido hipúrico/metilhipúrico.</td>
            </tr>
            <tr>
                <th>3. AGENTES BIOLÓGICOS</th>
                <td>Virus (Hepatitis B/C, VIH, SARS-CoV-2, Rabia), bacterias (Mycobacterium tuberculosis, Brucella, Leptospira), hongos y parásitos en salud, agroindustria o residuos.</td>
                <td>Tuberculosis ocupacional (A15), Hepatitis viral B/C (B16/B17.1), Brucelosis (A23), Leptospirosis (A27), Micosis profundas (B35-B49).</td>
                <td>Contacto directo o indirecto con fluidos biológicos, animales, suelos contaminados o desechos sanitarios bajo procedimientos similares.</td>
                <td>Serología viral (Anti-HBs, Anti-HCV, VIH), PPD / IGRA, esquema de inmunizaciones ocupacionales (Comp. 8.a), tamizaje respiratorio.</td>
            </tr>
            <tr>
                <th>4. FACTORES ERGONÓMICOS</th>
                <td>Manipulación manual de cargas, movimientos repetitivos de extremidad superior, posturas forzadas o estáticas prolongadas, diseño inadecuado de puesto.</td>
                <td>Síndrome del túnel carpiano (G56.0), Epicondilitis (M77.1), Tendinitis del manguito rotador (M75.1), Lumbalgia mecánica / Hernia discal (M51.2 / M54.5).</td>
                <td>Tareas con demanda biomecánica equivalente (misma frecuencia de ciclos, peso manipulado, grupo muscular exigido y diseño de estación).</td>
                <td>Cuestionario Nórdico de síntomas musculoesqueléticos, examen físico osteomuscular dirigido (Phalen, Tinel, Finkelstein, Lasègue), métodos RULA/REBA/NIOSH.</td>
            </tr>
            <tr>
                <th>5. FACTORES PSICOSOCIALES</th>
                <td>Sobrecarga cuantitativa/cualitativa, trabajo nocturno/turnos rotativos, alta exigencia emocional, violencia/acoso laboral, bajo control sobre la tarea.</td>
                <td>Trastorno de estrés postraumático (F43.1), Síndrome de desgaste profesional / Burnout (Z73.0), Trastornos de ansiedad y depresión relacionados con el trabajo (F32 / F41).</td>
                <td>Misma estructura jerárquica, régimen de turnos, carga mental o exposición a atención al público/emergencias.</td>
                <td>Batería de evaluación de riesgo psicosocial (MDT), tamizaje de salud mental (Art. 35), cuestionarios de fatiga/sueño y seguimiento psicológico.</td>
            </tr>
        </tbody>
    </table>
</body>

</html>
