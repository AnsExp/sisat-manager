<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DIAGNÓSTICO INDIVIDUAL DE SALUD MENTAL Y RIESGO PSICOSOCIAL DEL TRABAJADOR</title>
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
                    <p style="text-align: center; font-weight: bold;">DIAGNÓSTICO INDIVIDUAL DE SALUD MENTAL Y RIESGO PSICOSOCIAL DEL TRABAJADOR</p>
                    <p style="text-align: center; font-size: 8pt; color: gray;">Reglamento SISAT – Acuerdo Ministerial MSP Nro. 00004-2026<br>Ley Orgánica de Salud Mental<br>Confidencialidad:<br>ESTRICTA (HC-SST)</p>
                </td>
                <th style="width: 25%;">Código: SISAT-C2-REG-003<br>Versión: 01</th>
            </tr>
            <tr>
                <th>Fecha: ____ / ____ / 202__</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">1. IDENTIFICACIÓN DE LA ORGANIZACIÓN Y DEL TRABAJADOR</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Razón Social / Empresa:</th>
                <td style="height: 20px;"></td>
                <th>RUC:</th>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>Categoría SISAT:</th>
                <td><div class="checkbox"></div> I <div class="checkbox"></div> II <div class="checkbox"></div> III <div class="checkbox"></div> IV <div class="checkbox"></div> V</td>
                <th>Centro de Trabajo / Área:</th>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>Apellidos y Nombres:</th>
                <td style="height: 20px;"></td>
                <th>Cédula / Pasaporte:</th>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>Fecha de Nacimiento:</th>
                <td>____ / ____ / ______</td>
                <th>Edad / Sexo:</th>
                <td>____ años | <div class="checkbox"></div> M <div class="checkbox"></div> F</td>
            </tr>
            <tr>
                <th>Estado Civil / Cargas:</th>
                <td style="height: 20px;"></td>
                <th>Nivel de Instrucción:</th>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>Puesto de Trabajo / GES:</th>
                <td style="height: 20px;"></td>
                <th>Tipo de Evaluación:</th>
                <td><div class="checkbox"></div> Inicio <div class="checkbox"></div> Periódica <div class="checkbox"></div> Reintegro <div class="checkbox"></div> Especial</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">2. ANTECEDENTES CLÍNICOS DE SALUD MENTAL Y FACTORES PROTECTORES / DE RIESGO</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Dimensión Evaluada</th>
                <th class="accent">Estado</th>
                <th class="accent">Detalle Clínico / Observaciones Relevantes</th>
            </tr>
            <tr>
                <th>Antecedentes Personales Psiquiátricos / Psicológicos</th>
                <td><div class="checkbox"></div> Sí <div class="checkbox"></div> No</td>
                <td>Diagnóstico previo, hospitalizaciones, tratamiento farmacológico o psicoterapéutico actual:</td>
            </tr>
            <tr>
                <th>Antecedentes Familiares de Salud Mental</th>
                <td><div class="checkbox"></div> Sí <div class="checkbox"></div> No</td>
                <td>Trastornos afectivos, psicóticos, demencias o antecedentes de conducta suicida en familia:</td>
            </tr>
            <tr>
                <th>Eventos Vitales Estresantes Recientes (últimos 6 meses)</th>
                <td><div class="checkbox"></div> Sí <div class="checkbox"></div> No</td>
                <td>Duelo, divorcio, enfermedad grave propia/familiar, problemas financieros o legales:</td>
            </tr>
            <tr>
                <th>Consumo de Sustancias Psicoactivas / Automedicación</th>
                <td><div class="checkbox"></div> Sí <div class="checkbox"></div> No</td>
                <td>Alcohol, tabaco, psicofármacos sin prescripción, otras sustancias (Frecuencia/Cantidad):</td>
            </tr>
            <tr>
                <th>Red de Apoyo Sociofamiliar y Hábitos de Sueño</th>
                <td><div class="checkbox"></div> Adecuada<br><div class="checkbox"></div> Limitada</td>
                <td>Calidad y horas de sueño promedio (___ h/día), actividades recreativas, soporte familiar:</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">3. EVALUACIÓN DEL ESTADO MENTAL (EXAMEN PSICOPATOLÓGICO)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Esfera Mental</th>
                <th class="accent">Hallazgo</th>
                <th class="accent">Descripción Semiológica</th>
            </tr>
            <tr>
                <th>Apariencia, Porte y Actitud</th>
                <td><div class="checkbox"></div> Conservada <div class="checkbox"></div> Alterada</td>
                <td>Higiene, vestimenta, contacto visual, actitud colaboradora, defensiva o inhibida:</td>
            </tr>
            <tr>
                <th>Conciencia y Orientación</th>
                <td><div class="checkbox"></div> Conservada <div class="checkbox"></div> Alterada</td>
                <td>Nivel de alerta (vigil/somnoliento), orientación en tiempo, espacio y persona:</td>
            </tr>
            <tr>
                <th>Atención y Memoria</th>
                <td><div class="checkbox"></div> Conservada <div class="checkbox"></div> Alterada</td>
                <td>Concentración durante la entrevista, memoria inmediata, reciente y remota:</td>
            </tr>
            <tr>
                <th>Lenguaje y Pensamiento</th>
                <td><div class="checkbox"></div> Conservado <div class="checkbox"></div> Alterado</td>
                <td>Curso (taquilalia/bradilalia), coherencia, contenido (ideas sobrevaloradas, obsesivas, delirantes):</td>
            </tr>
            <tr>
                <th>Afecto y Estado de Ánimo</th>
                <td><div class="checkbox"></div> Eutímico <div class="checkbox"></div> Alterado</td>
                <td>Eutimia, hipotimia/tristeza, ansiedad, irritabilidad, labilidad afectiva, anhedonia:</td>
            </tr>
            <tr>
                <th>Sensopercepción</th>
                <td><div class="checkbox"></div> Conservada <div class="checkbox"></div> Alterada</td>
                <td>Ausencia o presencia de ilusiones o alucinaciones (auditivas, visuales, cenestésicas):</td>
            </tr>
            <tr>
                <th>Juicio, Introspección y Riesgo</th>
                <td><div class="checkbox"></div> Conservado <div class="checkbox"></div> Alterado</td>
                <td>Conciencia de enfermedad/estrés, control de impulsos, ideación autolítica o heteroagresiva:</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">4. RESULTADOS DE INSTRUMENTOS DE TAMIZAJE Y EXPOSICIÓN PSICOSOCIAL LABORAL</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Instrumento / Escala Aplicada</th>
                <th class="accent">Puntaje</th>
                <th class="accent">Interpretación / Nivel</th>
                <th class="accent">Observaciones / Dimensión Afectada</th>
            </tr>
            <tr>
                <th>Cuestionario de Síntomas (SRQ-20 / GHQ-12)</th>
                <td>____ / ____</td>
                <td><div class="checkbox"></div> Normal <div class="checkbox"></div> Caso probable</td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>Tamizaje de Depresión (PHQ-9)</th>
                <td>____ / 27</td>
                <td><div class="checkbox"></div> Mínima <div class="checkbox"></div> Leve <div class="checkbox"></div> Mod <div class="checkbox"></div> Sev</td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>Tamizaje de Ansiedad (GAD-7)</th>
                <td>____ / 21</td>
                <td><div class="checkbox"></div> Mínima <div class="checkbox"></div> Leve <div class="checkbox"></div> Mod <div class="checkbox"></div> Sev</td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>Desgaste Profesional (Maslach Burnout - MBI)</th>
                <td>AE:__ DP:__ RP:__</td>
                <td><div class="checkbox"></div> Bajo <div class="checkbox"></div> Medio <div class="checkbox"></div> Alto</td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>Factores Psicosociales Laborales (MDT / ISTAS)</th>
                <td>Nivel: _______</td>
                <td><div class="checkbox"></div> Bajo <div class="checkbox"></div> Medio <div class="checkbox"></div> Alto</td>
                <td>Carga mental, ritmo, liderazgo, acoso/violencia:</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">5. IMPRESIÓN DIAGNÓSTICA (CIE-10), CONCEPTO DE APTITUD Y PLAN DE INTERVENCIÓN</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Código CIE-10</th>
                <th class="accent">Diagnóstico Clínico / Psicológico (Confidencial)</th>
                <th class="accent">Tipo / Origen Presuntivo</th>
            </tr>
            <tr>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td><div class="checkbox"></div> Presuntivo <div class="checkbox"></div> Definitivo | <div class="checkbox"></div> Común <div class="checkbox"></div> Laboral</td>
            </tr>
            <tr>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td><div class="checkbox"></div> Presuntivo <div class="checkbox"></div> Definitivo | <div class="checkbox"></div> Común <div class="checkbox"></div> Laboral</td>
            </tr>
            <tr>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td><div class="checkbox"></div> Presuntivo <div class="checkbox"></div> Definitivo | <div class="checkbox"></div> Común <div class="checkbox"></div> Laboral</td>
            </tr>
            <tr>
                <td colspan="3">CONCEPTO DE APTITUD PSICOLABORAL PARA EL PUESTO:<br><div class="checkbox"></div> APTO SIN RESTRICCIONES <div class="checkbox"></div> APTO EN OBSERVACIÓN (Seguimiento) <div class="checkbox"></div> APTO CON RESTRICCIONES / REUBICACIÓN TEMPORAL <div class="checkbox"></div> NO APTO<br><br>PLAN DE INTERVENCIÓN, DERIVACIÓN Y SEGUIMIENTO (Componente 4 y Componente 8 SISAT):<br>• Acción clínica / derivación: <div class="checkbox"></div> Consejería psicológica interna <div class="checkbox"></div> Derivación a Psicología Clínica / Psiquiatría (MSP / IESS / Red) <div class="checkbox"></div> Activación protocolo crisis<br>• Recomendaciones organizacionales (sin revelar diagnóstico): _____________________________________________________________________________<br>• Próximo control / seguimiento programado: ____ / ____ / 202__</td>
            </tr>
        </tbody>
    </table>

    <p class="note">
        CLÁUSULA DE CONFIDENCIALIDAD (Componente 9 SISAT y Ley Orgánica de Protección de Datos Personales): La información clínica y psicométrica contenida en este registro forma parte de la Historia Clínica Ocupacional y es estrictamente confidencial. Su custodia corresponde exclusivamente al personal sanitario del SISAT por un período mínimo de 20 años. Al empleador se entregará únicamente el Certificado de Aptitud Médica Laboral sin diagnósticos ni datos clínicos sensibles.
    </p>

    <table>
        <tbody>
            <tr>
                <th>Evaluado por (Psicólogo/a Clínico-Laboral)</th>
                <th>Validado por (Médico Ocupacional SISAT)</th>
                <th>Consentimiento Informado del Trabajador</th>
            </tr>
            <tr>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Nombre y Firma</p>
                    </div>
                    Registro ACESS / SENESCYT:
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Nombre y Firma</p>
                    </div>
                    Registro ACESS:
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Firma / Huella Digital</p>
                    </div>
                    C.I.:
                </td>
            </tr>
        </tbody>
    </table>
</body>

</html>
