<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MATRIZ DE CONTROL, AUDITORÍA Y ACTUALIZACIÓN DEL EXPEDIENTE ÚNICO DE SALUD EN EL TRABAJO</title>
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
                    <p style="text-align: center; font-weight: bold;">MATRIZ DE CONTROL, AUDITORÍA Y ACTUALIZACIÓN DEL EXPEDIENTE ÚNICO DE SALUD EN EL TRABAJO</p>
                    <p style="text-align: center; font-size: 8pt; color: gray;">Acuerdo Ministerial Nro. 00004-2026 (MSP) | Tabla 1 (Art. 15) Comp. 2.2 / 9.c | Tabla 2 (Art. 16) | Arts. 10.3, 32, 33, 35, 41 y 45 (Confidencialidad Clínica)</p>
                </td>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th colspan="2">RAZÓN SOCIAL / EMPRESA:</th>
                <td colspan="5"></td>
                <th colspan="2">RUC:</th>
                <td colspan="3"></td>
                <th colspan="3">CATEGORÍA SISAT:</th>
                <td colspan="2">Categoría III (100 - 199 trabajadores)</td>
                <th colspan="3">FECHA CORTE AUDITORÍA:</th>
                <td colspan="6"></td>
            </tr>
            <tr>
                <th colspan="2">CENTRO DE TRABAJO:</th>
                <td colspan="5"></td>
                <th colspan="2">UNICÓDIGO ACESS:</th>
                <td colspan="3"></td>
                <th colspan="3">NIVEL RIESGO LABORAL:</th>
                <td colspan="2">Alto</td>
                <th colspan="3">PERÍODO EVALUADO:</th>
                <td colspan="6">Año 2026</td>
            </tr>
            <tr>
                <th colspan="2">MÉDICO RESPONSABLE:</th>
                <td colspan="5"></td>
                <th colspan="2">REG. SENESCYT:</th>
                <td colspan="3"></td>
                <th colspan="3">CUSTODIA DE ARCHIVO:</th>
                <th colspan="11">EXCLUSIVA DEL SERVICIO DE SALUD EN EL TRABAJO (Físico bajo llave / Digital cifrado - Art. 10.3 y Art. 45)</th>
            </tr>
            <tr>
                <th colspan="26">AVISO LEGAL DE CONFIDENCIALIDAD Y PROTECCIÓN DE DATOS DE SALUD (Arts. 10.3, 32.7 y 45 A.M. 00004-2026 / LOPDP): Este registro verifica únicamente la existencia, vigencia y completitud documental del expediente clínico ocupacional. No incluye diagnósticos médicos ni resultados clínicos sensibles.</th>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th colspan="4">TOTAL EXPEDIENTES ACTIVOS</th>
                <th colspan="4">EXPEDIENTES 100% COMPLETOS Y VIGENTES</th>
                <th colspan="4">CON PENDIENTES O DOCUMENTOS INCOMPLETOS</th>
                <th colspan="4">EVALUACIÓN PERIÓDICA VENCIDA (&gt;365 DÍAS)</th>
                <th colspan="4">% CUMPLIMIENTO DE ACTUALIZACIÓN</th>
                <th colspan="6">TRABAJADORES EN PMEE / VIGILANCIA ACTIVA</th>
            </tr>
            <tr>
                <th colspan="4" style="height: 20px;"></th>
                <th colspan="4" style="height: 20px;"></th>
                <th colspan="4" style="height: 20px;"></th>
                <th colspan="4" style="height: 20px;"></th>
                <th colspan="4" style="height: 20px;"></th>
                <th colspan="6" style="height: 20px;"></th>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent" colspan="8">1. IDENTIFICACIÓN DEL TRABAJADOR Y CODIFICACIÓN DE ARCHIVO</th>
                <th class="accent" colspan="6">2. DOCUMENTOS DE INGRESO Y CONSENTIMIENTO (Art. 32.1 / Art. 45)</th>
                <th class="accent" colspan="7">3. VIGILANCIA PERIÓDICA, PARACLÍNICOS Y PSICOLÓGICOS (Arts. 32.2 - 35)</th>
                <th class="accent" colspan="5">4. REINTEGRO, RETIRO, AUDITORÍA Y ESTADO FINAL</th>
            </tr>
            <tr>
                <th class="accent">N°</th>
                <th class="accent">Código Expediente<br>(HC-SST)</th>
                <th class="accent">Apellidos y Nombres<br>del Trabajador</th>
                <th class="accent">Cédula / Pasaporte</th>
                <th class="accent">Sexo<br>(H/M)</th>
                <th class="accent">Puesto de Trabajo</th>
                <th class="accent">Código GES<br>(Comp. 7.a)</th>
                <th class="accent">Fecha de<br>Ingreso</th>
                <th class="accent">Consentimiento<br>Informado Firmado</th>
                <th class="accent">Historia Clínica<br>Ocupacional (MSP)</th>
                <th class="accent">Eval. Médica<br>Pre-Ocupacional</th>
                <th class="accent">Eval. Psicológica<br>de Ingreso / Riesgo</th>
                <th class="accent">Exámenes Auxiliares<br>Basales (Lab/Gab)</th>
                <th class="accent">Certificado Aptitud<br>Ingreso Emitido</th>
                <th class="accent">Fecha Última Eval.<br>Periódica Anual</th>
                <th class="accent">Días Transcurridos<br>(Desde Últ. Eval.)</th>
                <th class="accent">Eval. Médica<br>Periódica Vigente</th>
                <th class="accent">Eval. Psicológica /<br>Salud Mental (Art. 35)</th>
                <th class="accent">Paraclínicos Específicos<br>según GES (Audio/Espiro/Lab)</th>
                <th class="accent">Carnet Inmunizaciones<br>Actualizado (Comp. 8.a)</th>
                <th class="accent">Certificado Aptitud<br>Periódica Vigente</th>
                <th class="accent">Eval. Reintegro /<br>Cambio Puesto (Si aplica)</th>
                <th class="accent">Incluye Ficha<br>PMEE (Art. 41)</th>
                <th class="accent">Eval. de Retiro<br>(≤5 días post-salida)</th>
                <th class="accent">ESTADO DE ACTUALIZACIÓN<br>DEL EXPEDIENTE</th>
                <th class="accent">Observaciones / Hallazgos<br>de Auditoría Documental</th>
            </tr>
            <tr>
                <td>1</td>
                <td>HC-2026-001</td>
                <td>EJEMPLO GUÍA - Pérez Gómez Juan Carlos</td>
                <td>1712345678</td>
                <td>H</td>
                <td>Operador de Maquinaria Pesada</td>
                <td>GES-RUI-01</td>
                <td>15/03/2024</td>
                <td>Cumple</td>
                <td>Cumple</td>
                <td>Cumple</td>
                <td>Cumple</td>
                <td>Cumple</td>
                <td>Cumple</td>
                <td>10/03/2026</td>
                <td></td>
                <td>Cumple</td>
                <td>Cumple</td>
                <td>Cumple</td>
                <td>Cumple</td>
                <td>Cumple</td>
                <td>No Aplica</td>
                <td>Sí</td>
                <td>No Aplica</td>
                <th></th>
                <td>Expediente físico foliado y respaldo digital cifrado verificados.</td>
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

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent" colspan="26">VALIDACIÓN DE CUSTODIA Y AUDITORÍA DOCUMENTAL DEL EXPEDIENTE DE SALUD (Art. 10.3 y Art. 45 - A.M. 00004-2026)</th>
            </tr>
            <tr>
                <td colspan="8" style="height: 20px;"></td>
                <td colspan="9" style="height: 20px;"></td>
                <td colspan="9" style="height: 20px;"></td>
            </tr>
            <tr>
                <th colspan="8">ELABORADO Y CUSTODIADO POR:</th>
                <th colspan="9">APOYO EN GESTIÓN DE ARCHIVO / ENFERMERÍA:</th>
                <th colspan="9">VERIFICACIÓN DE CUMPLIMIENTO (SIN ACCESO A DIAGNÓSTICOS):</th>
            </tr>
            <tr>
                <td colspan="8">Médico de Salud en el Trabajo (Responsable de Historia Clínica)</td>
                <td colspan="9">Lic. Enfermería / Auxiliar de Salud en el Trabajo</td>
                <td colspan="9">Responsable SST / Representante Legal (Solo indicadores globales)</td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent" colspan="7">ESTÁNDAR DE CONTENIDO OBLIGATORIO DEL EXPEDIENTE ÚNICO DE SALUD EN EL TRABAJO (ART. 32 Y ART. 45)</th>
            </tr>
            <tr>
                <th class="accent" colspan="7">Guía de Verificación Documental y Trazabilidad Normativa conforme al Acuerdo Ministerial Nro. 00004-2026 (MSP Ecuador)</th>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Ítem</th>
                <th class="accent">Componente del Expediente</th>
                <th class="accent">Documentos Específicos que Deben Constar</th>
                <th class="accent">Base Legal<br>(A.M. 00004-2026)</th>
                <th class="accent">Periodicidad de Actualización</th>
                <th class="accent">Responsable de Generación y Custodia</th>
                <th class="accent">Indicador de Cumplimiento en Matriz</th>
            </tr>
            <tr>
                <th>01</th>
                <th>Consentimiento Informado y Confidencialidad</th>
                <td>Formato firmado de consentimiento informado previo a evaluaciones médicas, psicológicas, toma de muestras biológicas y tratamiento de datos sensibles.</td>
                <td>Arts. 10.3, 32.7 y 45 / LOPDP</td>
                <td>Al ingreso y ante cada procedimiento específico</td>
                <td>Médico de Salud en el Trabajo</td>
                <td>Columna I (Matriz 9.c)</td>
            </tr>
            <tr>
                <td><b>02</b></td>
                <td><b>Historia Clínica Ocupacional Unificada (MSP)</b></td>
                <td>Formulario oficial vigente de Historia Clínica Ocupacional con anamnesis laboral, antecedentes patológicos, exposición a riesgos (GES), examen físico y firma/sello médico.</td>
                <td>Art. 32 / Comp. 2.2 / Comp. 9.c</td>
                <td>Apertura al ingreso; actualización en cada evaluación</td>
                <td>Médico de Salud en el Trabajo</td>
                <td>Columna J (Matriz 9.c)</td>
            </tr>
            <tr>
                <th>03</th>
                <th>Evaluación Médica Pre-Ocupacional (Ingreso)</th>
                <td>Valoración clínica integral previa al inicio de labores para determinar aptitud médica acorde al profesiograma del puesto.</td>
                <td>Art. 32.1 / Comp. 2.2.a</td>
                <td>Única vez antes de iniciar actividades</td>
                <td>Médico de Salud en el Trabajo</td>
                <td>Columna K (Matriz 9.c)</td>
            </tr>
            <tr>
                <td><b>04</b></td>
                <td><b>Evaluación Psicológica Ocupacional y Salud Mental</b></td>
                <td>Tamizaje psicosocial y valoración psicológica clínica (ingreso, exposición a riesgos psicosociales, brigadistas o seguimiento de salud mental).</td>
                <td>Art. 32, Art. 35 / Comp. 6.e y 8.d</td>
                <td>Al ingreso y anual (o según nivel de riesgo)</td>
                <td>Psicólogo / Médico de Salud en el Trabajo</td>
                <td>Columnas L y R (Matriz 9.c)</td>
            </tr>
            <tr>
                <th>05</th>
                <th>Exámenes de Laboratorio, Gabinete y Paraclínicos</th>
                <td>Biometría, química sanguínea, audiometría, espirometría, optometría, radiografías, dosimetría biológica o biomarcadores según matriz GES.</td>
                <td>Arts. 32, 33 / Comp. 2.2 y 7.a</td>
                <td>Al ingreso y periódica según agente etiológico</td>
                <td>Médico de Salud en el Trabajo / Lab. Acreditado</td>
                <td>Columnas M y S (Matriz 9.c)</td>
            </tr>
            <tr>
                <td><b>06</b></td>
                <td><b>Evaluación Médica Periódica Anual</b></td>
                <td>Valoración clínica preventiva dirigida a detectar precozmente alteraciones de la salud relacionadas con los riesgos del puesto de trabajo.</td>
                <td>Art. 32.2 / Comp. 2.2.b</td>
                <td>Anual (máximo cada 365 días)</td>
                <td>Médico de Salud en el Trabajo</td>
                <td>Columnas O, P y Q (Matriz 9.c)</td>
            </tr>
            <tr>
                <th>07</th>
                <th>Certificados de Aptitud Médica Laboral</th>
                <td>Certificado de aptitud (Apto, Apto en observación, Apto con limitaciones, No Apto) entregado al empleador sin revelar diagnósticos clínicos.</td>
                <td>Arts. 32.7 y 45 / Comp. 2.2</td>
                <td>En cada evaluación (ingreso, periódica, reintegro, retiro)</td>
                <td>Médico de Salud en el Trabajo</td>
                <td>Columnas N y U (Matriz 9.c)</td>
            </tr>
            <tr>
                <td><b>08</b></td>
                <td><b>Registro de Inmunizaciones Ocupacionales</b></td>
                <td>Copia del carnet de vacunación o registro de biológicos aplicados en coordinación con el MSP según riesgos del puesto (Hepatitis B, dT, Influenza, etc.).</td>
                <td>Art. 28.4 / Comp. 8.a</td>
                <td>Según esquema MSP y refuerzos anuales</td>
                <td>Médico / Enfermería de Salud en el Trabajo</td>
                <td>Columna T (Matriz 9.c)</td>
            </tr>
            <tr>
                <th>09</th>
                <th>Evaluación de Reintegro y Cambio de Puesto</th>
                <td>Valoración médica obligatoria tras ausencia prolongada (&gt;15 días), accidente de trabajo, enfermedad profesional o traslado a puesto con nuevos riesgos.</td>
                <td>Arts. 32.3, 32.4 y 40 / Comp. 2.2.c</td>
                <td>Por evento (previo a la reincorporación efectiva)</td>
                <td>Médico de Salud en el Trabajo (Gestor de Casos)</td>
                <td>Columna V (Matriz 9.c)</td>
            </tr>
            <tr>
                <td><b>10</b></td>
                <td><b>Ficha de Vigilancia Epidemiológica Específica (PMEE)</b></td>
                <td>Registro individualizado de seguimiento clínico-paraclínico para trabajadores expuestos a agentes críticos o con manifestaciones tempranas.</td>
                <td>Arts. 3.20, 41 / Comp. 2.3.b y 7.b</td>
                <td>Trimestral / Semestral según protocolo PMEE</td>
                <td>Médico de Salud en el Trabajo</td>
                <td>Columna W (Matriz 9.c)</td>
            </tr>
            <tr>
                <th>11</th>
                <th>Notas de Atención Primaria, Morbilidad y Referencias</th>
                <td>Evoluciones de consulta médica, urgencias menores, control de enfermedades crónicas, ausentismo médico y hojas de referencia/contrareferencia.</td>
                <td>Arts. 38, 40 / Comp. 8.c y 9.a</td>
                <td>Por cada atención médica brindada</td>
                <td>Médico / Enfermería de Salud en el Trabajo</td>
                <td>Articulado con Registro 9.a</td>
            </tr>
            <tr>
                <td><b>12</b></td>
                <td><b>Evaluación Médica de Retiro (Salida)</b></td>
                <td>Valoración clínica al término de la relación laboral para documentar el estado de salud al egreso (plazo legal dentro de los 5 días posteriores a la salida).</td>
                <td>Art. 32.5 / Comp. 2.2.d</td>
                <td>Al finalizar la relación laboral (≤ 5 días)</td>
                <td>Médico de Salud en el Trabajo</td>
                <td>Columna X (Matriz 9.c)</td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent" colspan="7">LINEAMIENTOS DE CONSERVACIÓN, CUSTODIA Y AUDITORÍA DEL EXPEDIENTE DE SALUD</th>
            </tr>
            <tr>
                <td colspan="7">1. Reserva y Custodia Exclusiva (Arts. 10.3 y 45): Los expedientes médicos y psicológicos físicos deben permanecer en archivadores con llave dentro del consultorio/servicio médico, y los digitales en servidores con acceso restringido mediante usuario y contraseña exclusivos del profesional de salud.</td>
            </tr>
            <tr>
                <td colspan="7">2. Tiempo de Conservación: Conservar los expedientes de salud por un mínimo de 10 años posteriores al cese de la relación laboral (y hasta 20-30 años en exposiciones a agentes cancerígenos, fibras o radiación ionizante), garantizando su entrega al trabajador si lo solicita.</td>
            </tr>
            <tr>
                <td colspan="7">3. Evidencia ante Inspecciones MSP / MDT / IESS: Para auditorías externas, el Médico de Salud en el Trabajo exhibirá esta matriz de control de vigencia y los Certificados de Aptitud sin vulnerar el secreto profesional ni exponer diagnósticos clínicos a personal no sanitario.</td>
            </tr>
        </tbody>
    </table>
</body>

</html>
