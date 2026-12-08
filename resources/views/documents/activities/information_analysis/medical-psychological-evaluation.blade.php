<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FORMATO DE EVALUACIÓN MÉDICA Y PSICOLÓGICA OCUPACIONAL (APTITUD LABORAL Y CONDICIONES DE SALUD)</title>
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
                    <p style="text-align: center; font-weight: bold;">FORMATO DE EVALUACIÓN MÉDICA Y PSICOLÓGICA OCUPACIONAL (APTITUD LABORAL Y CONDICIONES DE SALUD)</p>
                    <p style="text-align: center; font-size: 8pt; color: gray;">Acuerdo Ministerial Nro. 00004-2026 | Art. 15 Tabla 1 (Comp. 2.2.b-f) | Art. 16 Tabla 2 (Cat. I a V) | Arts. 32, 35, 39 y 45<br>DOCUMENTO ESTRICTAMENTE CONFIDENCIAL – CUSTODIA EXCLUSIVA DEL MÉDICO DIRECTOR DEL SISAT (ART. 45)</p>
                </td>
                <th style="width: 25%;">Código: SISAT-FOR-2.2b-01</th>
            </tr>
            <tr>
                <th>Versión: 01 | Vigencia: 2026</th>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th>
                    NOTA DE CONFIDENCIALIDAD Y APLICABILIDAD: Este instrumento integra la valoración médica (Comp. 2.2.b-f) y psicológica (Art. 35 y Art. 45 LOSM) aplicable a todas las categorías del SISAT (I a V). Toda la información clínica y psicométrica aquí registrada forma parte del Expediente Personal Confidencial (Art. 39) y bajo ningún concepto podrá entregarse a Talento Humano o terceros sin consentimiento expreso del trabajador (Art. 45.1). Para archivo administrativo se emitirá únicamente el CERTIFICADO DE SALUD EN EL TRABAJO (Parte II de este documento, Art. 32.7).
                </th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">1. DATOS GENERALES DE LA EMPRESA, TIPO DE EVALUACIÓN Y DEL TRABAJADOR</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Razón Social / Empresa:</th>
                <td>[Nombre de la Empresa]</td>
                <th>RUC:</th>
                <td>[Número de RUC]</td>
            </tr>
            <tr>
                <th>Categoría SISAT (Tabla 2):</th>
                <td>[ ] Cat. I [ ] Cat. II [ ] Cat. III [ ] Cat. IV [ ] Cat. V</td>
                <th>Fecha de Evaluación:</th>
                <td>[DD / MM / AAAA]</td>
            </tr>
            <tr>
                <th>Tipo de Evaluación (Art. 32):</th>
                <td>[ ] Pre-ocupacional (2.2.c) [ ] Periódica Anual (2.2.d)</td>
                <th>Modalidad Adicional:</th>
                <td>[ ] Reintegro/Especial (2.2.e) [ ] Retiro - 5 días (2.2.f)</td>
            </tr>
            <tr>
                <th>Apellidos y Nombres:</th>
                <td>[Apellidos y Nombres Completos]</td>
                <th>Cédula / Pasaporte:</th>
                <td>[Número de Identificación]</td>
            </tr>
            <tr>
                <th>Fecha Nacimiento / Edad:</th>
                <td>[DD/MM/AAAA] ([ ] años)</td>
                <th>Sexo / Grupo Sanguíneo:</th>
                <td>[ ] M [ ] F | Grupo/Rh: [ ]</td>
            </tr>
            <tr>
                <th>Puesto de Trabajo / Cargo:</th>
                <td>[Nombre del Cargo]</td>
                <th>Área / Proceso (1.a):</th>
                <td>[Área Operativa / Administrativa]</td>
            </tr>
            <tr>
                <th>Grupo Exposición (GES):</th>
                <td>[Código GES - Comp. 2.3.b]</td>
                <th>Antigüedad en Puesto:</th>
                <td>[ ] años [ ] meses | Jornada: [Diurna / Rotativa]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">2. PERFIL DE RIESGOS DEL PUESTO Y ANTECEDENTES DE SALUD (ART. 12.3 Y ART. 29)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Factores de Riesgo del Puesto (Matriz IPER 2.1.a):</th>
                <td>[ ] Físicos (Ruido/Vibración/Temp.) [ ] Químicos [ ] Biológicos [ ] Ergonómicos [ ] Psicosociales [ ] Mecánicos/Alturas<br>Agentes específicos y EPP asignado: [Detallar agentes de exposición y tiempo de exposición diario]</td>
            </tr>
            <tr>
                <th>Antecedentes Patológicos Personales y Quirúrgicos:</th>
                <td>[ ] Niega [ ] Refiere: [Hipertensión, Diabetes, Asma, Alergias, Cirugías, Tratamiento farmacológico/natural actual - Art. 12.3]</td>
            </tr>
            <tr>
                <th>Antecedentes Laborales (Accidentes / EP previas):</th>
                <td>[ ] Niega [ ] Refiere: [Empresa anterior, puesto, tiempo de exposición, accidentes de trabajo o enfermedades profesionales calificadas]</td>
            </tr>
            <tr>
                <th>Hábitos y Condiciones Extralaborales (Art. 34):</th>
                <td>Actividad física: [Sí/No - Frec.] | Tabaco: [Sí/No] | Alcohol: [Sí/No] | Sueño: [ h/día] | Carga doméstica/red apoyo: [Detalle]</td>
            </tr>
            <tr>
                <th>Condición de Vulnerabilidad / Grupo Prioritario (2.3.e):</th>
                <td>[ ] Ninguna [ ] Embarazo (FUM: ) [ ] Lactancia [ ] Discapacidad (Tipo/%: ) [ ] Adulto Mayor [ ] Enf. Catastrófica</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">3. EVALUACIÓN MÉDICA: SIGNOS VITALES, EXAMEN FÍSICO Y PARACLÍNICOS (COMP. 1.c Y 2.2)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>TA (mmHg)</th>
                <th>FC (lpm)</th>
                <th>FR (rpm)</th>
                <th>Temp (°C)</th>
                <th>SatO2 (%)</th>
                <th>Peso (kg)</th>
                <th>Talla (m)</th>
                <th>IMC (kg/m²)</th>
            </tr>
            <tr>
                <td>[ ]</td>
                <td>[ ]</td>
                <td>[ ]</td>
                <td>[ ]</td>
                <td>[ ]</td>
                <td>[ ]</td>
                <td>[ ]</td>
                <td>[ ]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Sistema / Región</th>
                <th>Estado</th>
                <th>Sistema / Región</th>
                <th>Hallazgos Clínicos Relevantes y Observaciones</th>
            </tr>
            <tr>
                <th>Piel, Faneras y Cabeza</th>
                <td>[ ] N [ ] A</td>
                <th>Cardiopulmonar</th>
                <td>[Detalle de hallazgos positivos o 'Sin patología aparente']</td>
            </tr>
            <tr>
                <th>Ojos / Agudeza Visual</th>
                <td>[ ] N [ ] A</td>
                <th>Abdomen / Genitourinario</th>
                <td>[Detalle de hallazgos positivos o 'Sin patología aparente']</td>
            </tr>
            <tr>
                <th>Oídos / Otoscopia</th>
                <td>[ ] N [ ] A</td>
                <th>Columna Vertebral</th>
                <td>[Detalle de hallazgos positivos o 'Sin patología aparente']</td>
            </tr>
            <tr>
                <th>Nariz, Boca y Cuello</th>
                <td>[ ] N [ ] A</td>
                <th>Extremidades Sup. e Inf.</th>
                <td>[Detalle de hallazgos positivos o 'Sin patología aparente']</td>
            </tr>
            <tr>
                <th>Neurológico / Reflejos</th>
                <td>[ ] N [ ] A</td>
                <th>Vascular Periférico</th>
                <td>[Detalle de hallazgos positivos o 'Sin patología aparente']</td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Exámenes de Laboratorio y Gabinete (Comp. 2.2.a):</th>
                <td>[ ] Biometría [ ] Química Sanguínea [ ] EMO [ ] Audiometría [ ] Espirometría [ ] Rx Columna/Tórax [ ] EKG [ ] Biomarcadores<br>Resumen de resultados: [Consignar valores alterados o 'Dentro de parámetros normales según matriz de puesto']</td>
            </tr>
            <tr>
                <th>Diagnóstico(s) Médico(s) (Código CIE-10):</th>
                <td>1. [Código CIE-10 y Descripción] | 2. [Código CIE-10 y Descripción] | ¿Posible relación laboral?: [ ] Sí [ ] No</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">4. EVALUACIÓN PSICOLÓGICA Y CONDICIÓN DE SALUD MENTAL (COMP. 1.d, ART. 35 Y ART. 45 LOSM)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Examen Mental y Funciones Cognitivas:</th>
                <td>Orientación: [Conservada/Alt.] | Atención y Memoria: [Conservada/Alt.] | Afecto y Ánimo: [Eutímico/Ansioso/Depresivo] | Sueño/Estrés: [Detalle]</td>
            </tr>
            <tr>
                <th>Instrumentos / Tamizaje Aplicados:</th>
                <td>[ ] Cuestionario Riesgo Psicosocial [ ] Escala Estrés/Burnout [ ] Tamizaje Ansiedad/Depresión [ ] Entrevista Clínica Ocupacional<br>Resultados e interpretación: [Nivel de riesgo psicosocial / Presencia de manifestaciones tempranas de deterioro de salud mental]</td>
            </tr>
            <tr>
                <th>Impresión Diagnóstica Psicológica (CIE-10):</th>
                <td>[Código CIE-10 o 'Sin alteración psicopatológica que interfiera con el desempeño del cargo']</td>
            </tr>
            <tr>
                <th>Recomendaciones e Intervención (Art. 35):</th>
                <td>[ ] Seguimiento preventivo SISAT [ ] Inclusión en Programa Salud Mental [ ] Referencia a Especialidad (Psiquiatría/SNS - Art. 35.4)</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">5. CONCEPTO INTEGRAL DE APTITUD MÉDICA LABORAL Y GESTIÓN PREVENTIVA (ART. 32.4 - 32.5)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Dictamen de Aptitud Laboral (Art. 32):</th>
                <td>[ ] APTO (Sin restricciones para el cargo)<br>[ ] APTO EN OBSERVACIÓN (Requiere vigilancia periódica / PMEE específico)<br>[ ] APTO CON RESTRICCIONES ( [ ] Temporal [ ] Permanente – Garantía de estabilidad laboral Art. 32.4)<br>[ ] NO APTO LABORALMENTE (Reubicación de puesto o trámite Seguridad Social Art. 32.5)</td>
            </tr>
            <tr>
                <th>Restricciones Laborales / Adaptación Puesto (Art. 11.9):</th>
                <td>[Especificar restricciones ergonómicas, ambientales o de tareas sin revelar diagnósticos médicos para el Certificado de Salud]</td>
            </tr>
            <tr>
                <th>Inclusión en Vigilancia Especializada / Gestor de Casos:</th>
                <td>[ ] Ingreso a PMEE (Art. 41): [Nombre del PMEE] | [ ] Activación Programa 'Gestor de Casos' / Reinserción (Arts. 37 y 40)</td>
            </tr>
            <tr>
                <th>Consentimiento Informado y Veracidad (Arts. 10.1, 12.3):</th>
                <td>El trabajador declara que la información proporcionada es verídica, ha sido informado de los resultados de su evaluación y autoriza su custodia confidencial en el SISAT.</td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th>MÉDICO OCUPACIONAL / DIR. SISAT</th>
                <th>PROFESIONAL PSICOLOGÍA (Si aplica)</th>
                <th>TRABAJADOR EVALUADO</th>
            </tr>
            <tr>
                <td>Firma y Sello Habilitación ACESS<br>Reg. SENESCYT: [ ]</td>
                <td>Firma y Sello Habilitación ACESS<br>Reg. SENESCYT: [ ]</td>
                <td>Firma y Huella / C.I.: [ ]<br>Recibí información de resultados (Art. 10.1)</td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th>[LOGO EMPRESA]<br>SISAT</th>
                <th class="accent">CERTIFICADO DE SALUD EN EL TRABAJO<br>(APTITUD MÉDICA LABORAL – SIN DIAGNÓSTICOS)</th>
                <th>Código: SISAT-FOR-32.7-02<br>Versión: 01 | Vigencia: 2026</th>
            </tr>
            <tr>
                <th colspan="3">Acuerdo Ministerial Nro. 00004-2026 | Art. 32 Numeral 7 | Art. 45 Numeral 4 | Comp. 2.2.b-f<br>ÚNICO DOCUMENTO ACCESIBLE PARA TALENTO HUMANO Y AUTORIDADES DE CONTROL (MSP / MDT / IESS)</th>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th>
                    BASE LEGAL (ART. 32.7 Y ART. 45.4): 'Como resultado de las evaluaciones ocupacionales, se emitirá el certificado de salud en el trabajo, el mismo no tendrá diagnósticos de salud específicos y es el único documento al que podrá acceder el personal externo a los SISAT y los entes de control durante inspecciones y procesos de seguimiento.'
                </th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">1. IDENTIFICACIÓN DEL CENTRO DE TRABAJO Y DEL TRABAJADOR</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Razón Social / Empleador:</th>
                <td>[Nombre de la Empresa]</td>
                <th>RUC:</th>
                <td>[Número de RUC]</td>
            </tr>
            <tr>
                <th>Categoría SISAT:</th>
                <td>[ ] Cat. I [ ] Cat. II [ ] Cat. III [ ] Cat. IV [ ] Cat. V</td>
                <th>Fecha de Emisión:</th>
                <td>[DD / MM / AAAA]</td>
            </tr>
            <tr>
                <th>Apellidos y Nombres:</th>
                <td>[Apellidos y Nombres Completos]</td>
                <th>Cédula / Pasaporte:</th>
                <td>[Número de Identificación]</td>
            </tr>
            <tr>
                <th>Puesto de Trabajo:</th>
                <td>[Cargo del Trabajador]</td>
                <th>Área / Proceso:</th>
                <td>[Área Operativa / Administrativa]</td>
            </tr>
            <tr>
                <th>Motivo de Evaluación:</th>
                <td>[ ] Pre-ocupacional (Inicio) [ ] Periódica Anual</td>
                <th>Otras Evaluaciones:</th>
                <td>[ ] Reintegro / Especial [ ] Retiro (Post-salida)</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">2. CERTIFICACIÓN DE APTITUD MÉDICA LABORAL (ART. 32 NUMERALES 4, 5 Y 7)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Certificación Médica:</th>
                <td>El suscrito Profesional Médico del Servicio Integral de Salud en el Trabajo (SISAT), legalmente habilitado ante la Autoridad Sanitaria Nacional (ACESS), CERTIFICA que el/la trabajador(a) arriba identificado(a) ha cumplido con la evaluación ocupacional correspondiente conforme al Art. 32 del Acuerdo Ministerial Nro. 00004-2026.</td>
            </tr>
            <tr>
                <th>Condición de Aptitud para el Puesto:</th>
                <td>[ ] APTO (Puede desempeñar las funciones inherentes a su puesto sin restricciones)<br>[ ] APTO EN OBSERVACIÓN (Puede desempeñar su puesto sujeto a seguimiento médico preventivo periódico)<br>[ ] APTO CON RESTRICCIONES ( [ ] Temporal [ ] Permanente – Requiere adaptación de puesto Art. 11.9 y 32.4)<br>[ ] NO APTO LABORALMENTE (Aplicar procedimiento de reubicación o Seguridad Social Art. 32.5)</td>
            </tr>
            <tr>
                <th>Restricciones y Recomendaciones Generales para el Empleador (Sin diagnósticos):</th>
                <td>[Describir únicamente las limitaciones funcionales o adaptaciones ergonómicas/ambientales requeridas en el puesto de trabajo, ej. 'Evitar manipulación manual de cargas &gt; 10 kg por 30 días', respetando estrictamente la confidencialidad clínica]</td>
            </tr>
            <tr>
                <th>Vigencia del Certificado:</th>
                <td>Válido hasta la próxima evaluación periódica anual ([DD/MM/AAAA]) o hasta que cambien sus condiciones de salud o puesto.</td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th>EMITIDO POR: MÉDICO SISAT</th>
                <th>RECEPCIÓN: TRABAJADOR(A)</th>
                <th>RECEPCIÓN: TALENTO HUMANO / SST</th>
            </tr>
            <tr>
                <td>Dr./Dra.: [Nombre Completo]<br>Firma y Sello Habilitación ACESS</td>
                <td>Firma del Trabajador(a)<br>C.I.: [ ] | Fecha: [ ]</td>
                <td>Recibido para archivo administrativo<br>Nombre / Cargo / Firma</td>
            </tr>
        </tbody>
    </table>

    <p class="note">
        Este documento es de carácter informativo y de gestión administrativa ocupacional conforme al Acuerdo Ministerial Nro. 00004-2026. Para diagnóstico o tratamiento médico especializado, consulte a un profesional de la salud.
    </p>
</body>

</html>
