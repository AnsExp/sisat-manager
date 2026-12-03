<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FORMATO DE DIAGNÓSTICO DE SALUD FÍSICA DEL TRABAJADOR (EVALUACIÓN CLÍNICA, ANTROPOMÉTRICA Y FUNCIONAL)</title>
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
                    <p style="text-align: center; font-weight: bold;">FORMATO DE DIAGNÓSTICO DE SALUD FÍSICA DEL TRABAJADOR (EVALUACIÓN CLÍNICA, ANTROPOMÉTRICA Y FUNCIONAL)</p>
                    <p style="text-align: center; font-size: 8pt; color: gray;">Reglamento SISAT – Acuerdo Ministerial MSP Nro. 00004-2026<br>Confidencialidad: Historia Clínica</p>
                </td>
                <th style="width: 25%;">Código: SISAT-C2-REG-002</th>
            </tr>
            <tr>
                <th>Versión: 01 | Vigencia: 2026</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">1. DATOS DE IDENTIFICACIÓN DE LA EMPRESA Y DEL TRABAJADOR</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Razón Social:</th>
                <td>[Nombre de la Empresa]</td>
                <th>RUC / Categoría SISAT:</th>
                <td>[RUC] / [Cat. I - V]</td>
            </tr>
            <tr>
                <th>Apellidos y Nombres:</th>
                <td>[Apellidos y Nombres completos]</td>
                <th>Cédula / Pasaporte:</th>
                <td>[Número de identificación]</td>
            </tr>
            <tr>
                <th>Fecha de Nacimiento:</th>
                <td>[DD/MM/AAAA]</td>
                <th>Edad / Sexo:</th>
                <td>[__ años] / [M] [F]</td>
            </tr>
            <tr>
                <th>Puesto de Trabajo:</th>
                <td>[Cargo actual / GES asignado]</td>
                <th>Área / Departamento:</th>
                <td>[Área operativa/admin.]</td>
            </tr>
            <tr>
                <th>Tipo de Evaluación:</th>
                <td>[ ] Ingreso [ ] Periódica [ ] Reintegro [ ] Retiro</td>
                <th>Fecha de Evaluación:</th>
                <td>[DD/MM/AAAA]</td>
            </tr>
            <tr>
                <th>Antigüedad en Puesto:</th>
                <td>[Meses / Años]</td>
                <th>Grupo Atención Prioritaria:</th>
                <td>[ ] Ninguno [ ] Embarazo/Lact. [ ] Discapacidad</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">2. SIGNOS VITALES, ANTROPOMETRÍA Y RIESGO CARDIOMETABÓLICO</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Presión Arterial (TA):</th>
                <td>[___/___ mmHg]</td>
                <th>Frec. Cardíaca (FC):</th>
                <td>[___ lpm]</td>
                <th>Frec. Respiratoria (FR):</th>
                <td>[___ rpm]</td>
            </tr>
            <tr>
                <th>Saturación O2 (SatO2):</th>
                <td>[___ %]</td>
                <th>Temperatura Axial:</th>
                <td>[___ °C]</td>
                <th>Glucemia Capilar:</th>
                <td>[___ mg/dL] [Ayunas/Post]</td>
            </tr>
            <tr>
                <th>Peso Actual:</th>
                <td>[___.__ kg]</td>
                <th>Talla:</th>
                <td>[_.__ m]</td>
                <th>IMC (kg/m²):</th>
                <td>[__.__ kg/m²]</td>
            </tr>
            <tr>
                <th>Perímetro Abdominal:</th>
                <td>[___ cm]</td>
                <th>Perímetro Cuello:</th>
                <td>[___ cm]</td>
                <th>Índice Cintura/Talla:</th>
                <td>[_.__]</td>
            </tr>
            <tr>
                <th colspan="4">Clasificación IMC: Clasificación IMC:</th>
                <th colspan="2">Riesgo Abd.: [ ] Bajo peso (&lt;18.5) [ ] Normal (18.5-24.9) [ ] Sobrepeso (25-29.9) [ ] Obesidad (≥30)</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">3. EXAMEN FÍSICO REGIONAL Y POR SISTEMAS</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Sistema / Región Anatómica</th>
                <th>Normal</th>
                <th>Hallazgo</th>
                <th>Descripción Clínica Detallada (Lateralidad, grado, limitación funcional)</th>
            </tr>
            <tr>
                <th>1. Piel, Faneras y Tejido Subcutáneo</th>
                <td>[ ]</td>
                <td>[ ]</td>
                <td>Cicatrices, dermatosis ocupacional, lesiones, edemas:</td>
            </tr>
            <tr>
                <th>2. Cabeza, Ojos y Agudeza Visual</th>
                <td>[ ]</td>
                <td>[ ]</td>
                <td>AV lejos/cerca (con/sin corrección), test Ishihara, conjuntivas:</td>
            </tr>
            <tr>
                <th>3. Oídos, Nariz y Orofaringe</th>
                <td>[ ]</td>
                <td>[ ]</td>
                <td>Otoscopia (conducto auditivo/membrana timpánica), vías aéreas sup.:</td>
            </tr>
            <tr>
                <th>4. Cuello y Tiroides</th>
                <td>[ ]</td>
                <td>[ ]</td>
                <td>Movilidad cervical, adenopatías, tiroides, pulsos carotídeos:</td>
            </tr>
            <tr>
                <th>5. Tórax y Aparato Respiratorio</th>
                <td>[ ]</td>
                <td>[ ]</td>
                <td>Simetría, expansibilidad, auscultación pulmonar (murmullo vesicular):</td>
            </tr>
            <tr>
                <th>6. Aparato Cardiovascular</th>
                <td>[ ]</td>
                <td>[ ]</td>
                <td>Ruidos cardíacos, soplos, pulsos periféricos, insuficiencia venosa:</td>
            </tr>
            <tr>
                <th>7. Abdomen y Región Inguinal</th>
                <td>[ ]</td>
                <td>[ ]</td>
                <td>Blando/depresible, visceromegalias, puntos dolorosos, anillos herniarios:</td>
            </tr>
            <tr>
                <th>8. Sistema Neurológico Básico</th>
                <td>[ ]</td>
                <td>[ ]</td>
                <td>Estado mental, pares craneales, fuerza muscular (Escala Daniels), reflejos, equilibrio (Romberg):</td>
            </tr>
            <tr>
                <th>9. Sistema Genitourinario / Otros</th>
                <td>[ ]</td>
                <td>[ ]</td>
                <td>Puño percusión lumbar, hallazgos relevantes:</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">4. EVALUACIÓN OSTEOMUSCULAR, POSTURAL Y CAPACIDAD FUNCIONAL</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Segmento Osteomuscular</th>
                <th>Sin Dolor</th>
                <th>Limitación ROM</th>
                <th>Maniobra / Test Específico</th>
                <th>Resultado y Observaciones</th>
            </tr>
            <tr>
                <th>Columna Cervical</th>
                <td>[ ]</td>
                <td>[ ]</td>
                <td>Spurling / Compresión</td>
                <td>[Negativo / Positivo - Detalle]</td>
            </tr>
            <tr>
                <th>Columna Dorsal y Lumbar</th>
                <td>[ ]</td>
                <td>[ ]</td>
                <td>Lasègue / Schober / Adams</td>
                <td>[Alineación, escoliosis, cifosis, dolor]</td>
            </tr>
            <tr>
                <th>Hombros y Brazos</th>
                <td>[ ]</td>
                <td>[ ]</td>
                <td>Neer / Hawkins / Jobe</td>
                <td>[Arco doloroso Der/Izq, fuerza]</td>
            </tr>
            <tr>
                <th>Codos, Muñecas y Manos</th>
                <td>[ ]</td>
                <td>[ ]</td>
                <td>Phalen / Tinel / Finkelstein</td>
                <td>[Túnel carpiano, epicondilitis, agarre]</td>
            </tr>
            <tr>
                <th>Cadera y Rodillas</th>
                <td>[ ]</td>
                <td>[ ]</td>
                <td>McMurray / Cajón / Estabilidad</td>
                <td>[Marcha, simetría, derrame articular]</td>
            </tr>
            <tr>
                <th>Tobillos y Pies</th>
                <td>[ ]</td>
                <td>[ ]</td>
                <td>Apoyo plantar / Movilidad</td>
                <td>[Pie plano/cavo, edema maleolar]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">5. RESUMEN DE EXÁMENES COMPLEMENTARIOS Y PARACLÍNICOS</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Prueba / Estudio</th>
                <th>Realizado</th>
                <th>Estado / Resultado</th>
                <th>Hallazgos Relevantes</th>
            </tr>
            <tr>
                <th>Laboratorio Clínico Básico</th>
                <td>[ ] Sí [ ] No</td>
                <td>[Normal / Alterado]</td>
                <td>Biometría, glucosa, perfil lipídico, función renal/hepática:</td>
            </tr>
            <tr>
                <th>Audiometría Tonal</th>
                <td>[ ] Sí [ ] No</td>
                <td>[Normal / Alterado]</td>
                <td>Umbral auditivo OD/OI, trauma acústico o hipoacusia:</td>
            </tr>
            <tr>
                <th>Espirometría</th>
                <td>[ ] Sí [ ] No</td>
                <td>[Normal / Alterado]</td>
                <td>Patrón ventilatorio (normal, obstructivo, restrictivo):</td>
            </tr>
            <tr>
                <th>Electrocardiograma / Rx / Otros</th>
                <td>[ ] Sí [ ] No</td>
                <td>[Normal / Alterado]</td>
                <td>Ritmo cardíaco, Rx columna/tórax, optometría:</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">6. DIAGNÓSTICO DE SALUD FÍSICA (CIE-10) Y CONCEPTO DE APTITUD LABORAL</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Código CIE-10</th>
                <th>Diagnóstico Clínico / Condición Física Identificada</th>
                <th>Tipo (Presuntivo/Def.)</th>
                <th>Origen (Común/Laboral)</th>
            </tr>
            <tr>
                <td>[1. ____]</td>
                <td>[Descripción diagnóstica]</td>
                <td>[Pres. / Def.]</td>
                <td>[Común / Lab.]</td>
            </tr>
            <tr>
                <td>[2. ____]</td>
                <td>[Descripción diagnóstica]</td>
                <td>[Pres. / Def.]</td>
                <td>[Común / Lab.]</td>
            </tr>
            <tr>
                <td>[3. ____]</td>
                <td>[Descripción diagnóstica]</td>
                <td>[Pres. / Def.]</td>
                <td>[Común / Lab.]</td>
            </tr>
            <tr>
                <th colspan="4">CONCEPTO DE APTITUD MÉDICA PARA EL PUESTO: [ ] APTO | [ ] APTO EN OBSERVACIÓN | [ ] APTO CON LIMITACIONES | [ ] NO APTO</th>
            </tr>
            <tr>
                <td colspan="4">Restricciones Laborales / Adaptaciones Ergonómicas Recomendadas (si aplica): [Especificar límite de carga, postura, uso de EPP, reubicación temporal, etc.]</td>
            </tr>
            <tr>
                <td colspan="4">Plan de Seguimiento Médico, Vigilancia Epidemiológica y Promoción de la Salud: [Control en __ meses, derivación a especialista IESS/MSP, programa de acondicionamiento físico/nutrición]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">7. DECLARACIÓN DE CONFIDENCIALIDAD Y FIRMAS DE RESPONSABILIDAD</th>
            </tr>
        </thead>
    </table>

    <p class="note">
        Nota de Confidencialidad (Reglamento SISAT – Componente 9): El contenido clínico de este diagnóstico es estrictamente confidencial y forma parte de la Historia Clínica Ocupacional del trabajador, bajo custodia exclusiva del profesional médico de la salud por el plazo legal establecido (mínimo 20 años). El empleador únicamente recibe el Certificado de Aptitud Médica Laboral sin revelación de diagnósticos clínicos.
    </p>

    <table>
        <tbody>
            <tr>
                <th>PROFESIONAL MÉDICO EVALUADOR (SISAT)</th>
                <th>CONSTANCIA DE RECEPCIÓN DEL TRABAJADOR</th>
            </tr>
            <tr>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Firma y Sello Profesional</p>
                    </div>
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Firma / Huella del Trabajador</p>
                    </div>
                </td>
            </tr>
            <tr>
                <td>Nombre: [Dr./Dra. Nombre Completo]<br>Registro ACESS / SENESCYT: [Número]</td>
                <td>Nombre: [Nombre del Trabajador]<br>Cédula: [Número] | Declaro haber sido informado de mis resultados.</td>
            </tr>
        </tbody>
    </table>

    <p class="note">

    </p>
</body>

</html>
