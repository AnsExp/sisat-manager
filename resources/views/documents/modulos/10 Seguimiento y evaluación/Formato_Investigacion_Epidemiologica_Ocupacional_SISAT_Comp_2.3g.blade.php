<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PROTOCOLO Y FORMATO DE INVESTIGACIÓN EPIDEMIOLÓGICA OCUPACIONAL EN ÁMBITOS DE SALUD EN EL TRABAJO</title>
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
                    <p style="text-align: center; font-weight: bold;">PROTOCOLO Y FORMATO DE INVESTIGACIÓN EPIDEMIOLÓGICA OCUPACIONAL EN ÁMBITOS DE SALUD EN EL TRABAJO</p>
                    <p style="text-align: center; font-size: 8pt; color: gray;">SISTEMA INTEGRADO DE SALUD EN EL TRABAJO (SISAT) | A.M. Nro. 00004-2026 (MSP) – Comp. 2.3.g</p>
                </td>
                <th style="width: 25%;">Código: SISAT-EPI-2.3g-01<br>Versión: 01 | Fecha: ___/___/202_</th>
            </tr>
            <tr>
                <th>Base Legal: Acuerdo Ministerial Nro. 00004-2026 (MSP) – Tabla 1 (Comp. 2.3.g), Tabla 2, Arts. 3, 32, 34, 41 y 45<br>Página: 1 de 4</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">1. IDENTIFICACIÓN DEL CENTRO DE TRABAJO, CLASIFICACIÓN SISAT Y GOBERNANZA</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Razón Social / Entidad:</th>
                <td style="height: 20px;"></td>
                <th>RUC / Unicódigo ACESS:</th>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>Centro de Trabajo / Sede:</th>
                <td style="height: 20px;"></td>
                <th>Actividad Económica (CIIU):</th>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>Categoría SISAT (Art. 15):</th>
                <td><div class="checkbox"></div> Cat. I <div class="checkbox"></div> Cat. II <div class="checkbox"></div> Cat. III<br><div class="checkbox"></div> Cat. IV <div class="checkbox"></div> Cat. V</td>
                <th>Nivel de Riesgo Laboral:</th>
                <td><div class="checkbox"></div> Bajo <div class="checkbox"></div> Medio <div class="checkbox"></div> Alto<br>(Obligatorio Cat. III, IV, V y &lt;50 Alto)</td>
            </tr>
            <tr>
                <th>Nómina Total Activa:</th>
                <td>H: ____ | M: ____ | Total: ____</td>
                <th>Código de Estudio / Brote:</th>
                <td>EPI-OCC-202__-____</td>
            </tr>
            <tr>
                <th>Líder de Investigación<br>(Médico Salud Trabajo):</th>
                <td>Nombre:<br>Reg. SENESCYT / ACESS:</td>
                <th>Apoyo Técnico y Social<br>(Tabla 2 y Art. 27):</th>
                <td>Téc. SST:<br>Comité/Delegado SST:</td>
            </tr>
            <tr>
                <th>Período Analizado:</th>
                <td>Del ___/___/202_ al ___/___/202_</td>
                <th>Fecha de Apertura Estudio:</th>
                <td>___ / ___ / 202_</td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th>
                    CLÁUSULA DE RESERVA CLÍNICA Y PROTECCIÓN DE DATOS (Arts. 10.3, 32.7 y 45 del A.M. 00004-2026): La base nominal de sujetos investigados, historias clínicas y diagnósticos individuales permanecen bajo custodia exclusiva del Médico de Salud en el Trabajo. Los informes dirigidos al empleador, Comité Paritario o autoridades deben presentarse únicamente de forma estadística y anonimizada.
                </th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">2. DISPARADOR DE LA INVESTIGACIÓN EPIDEMIOLÓGICA, HIPÓTESIS Y DISEÑO DEL ESTUDIO</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Criterio / Disparador de<br>Activación Epidemiológica:</th>
                <td><div class="checkbox"></div> Detección de Evento Centinela en salud ocupacional (Art. 3.14)<br><div class="checkbox"></div> Incremento inusual / clúster de Manifestaciones Tempranas en un GES (Art. 3.20)<br><div class="checkbox"></div> Superación sostenida de Límites Permisibles (TLV/BEI) con afectación clínica (Comp. 9.b)<br><div class="checkbox"></div> Brote de enfermedad transmisible / vectorial en el centro de trabajo (Comp. 8.b)<br><div class="checkbox"></div> Alteración significativa de indicadores de Salud Mental / Psicosocial (Art. 35)<br><div class="checkbox"></div> Requerimiento de Autoridad Sanitaria (MSP) o Seguridad Social (SGRT-IESS)</td>
            </tr>
            <tr>
                <th>Diseño Epidemiológico<br>Seleccionado:</th>
                <td><div class="checkbox"></div> Estudio Descriptivo Transversal (Prevalencia por GES) <div class="checkbox"></div> Estudio de Cohorte Retrospectiva/Prospectiva<br><div class="checkbox"></div> Estudio de Casos y Controles Ocupacionales <div class="checkbox"></div> Investigación de Brote / Clúster Laboral</td>
            </tr>
            <tr>
                <th>Objetivo General y<br>Específicos del Estudio:</th>
                <td>Determinar la magnitud, distribución temporal/espacial y asociación causal entre la exposición ocupacional al agente __________________________ en el GES ______________ y la aparición de __________________________ (CIE-10: _______).</td>
            </tr>
            <tr>
                <th>Definición Operativa de<br>Caso (Criterios Clínicos,<br>Paraclínicos y Exposición):</th>
                <td>
                    <ul>
                        <li>
                            Caso Sospechoso: Trabajador del GES _______ con síntomas/signos compatibles desde ___/___/202_.<br>• Caso Probable: Caso sospechoso con hallazgo paraclínico/biomarcador alterado (______________).<br>• Caso Confirmado: Caso probable con exclusión de factores extralaborales (Art. 34) y nexo causal demostrado.
                        </li>
                    </ul>
                </td>
            </tr>
            <tr>
                <th>Hipótesis Epidemiológica<br>Inicial:</th>
                <td>Los trabajadores expuestos a ________________________ en el área/proceso _______________________ presentan un riesgo significativamente mayor (OR / RR &gt; 1) de desarrollar _______________________ frente a trabajadores no expuestos.</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">3. CARACTERIZACIÓN EPIDEMIOLÓGICA POR GRUPO DE EXPOSICIÓN SIMILAR (GES)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Código GES /<br>Área</th>
                <th class="accent">Agente Etiológico<br>(Fís/Quím/Bio/Erg/Psi)</th>
                <th class="accent">Medición Ambiental /<br>TLV (Comp. 9.b)</th>
                <th class="accent">Población<br>Expuesta (N)</th>
                <th class="accent">Casos<br>Detectados (n)</th>
                <th class="accent">Tasa Ataque /<br>Prevalencia (%)</th>
                <th class="accent">Riesgo Relativo<br>(RR) / OR (IC 95%)</th>
            </tr>
            <tr>
                <th>GES-01<br>(Ej. Pintura)</th>
                <td>Químico: Vapores orgánicos (Tolueno)</td>
                <td>65 ppm<br>(TLV: 20 ppm – 325%)</td>
                <td>24</td>
                <td>6</td>
                <td>25.0%</td>
                <td>RR = 4.2<br>(1.5 – 11.8)</td>
            </tr>
            @foreach (range(1, 4) as $i)
                <tr>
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
                <th>GES-REF<br>(No Expuestos)</th>
                <th>Sin exposición al agente estudiado</th>
                <th>&lt; 10% TLV / Basal</th>
                <th style="height: 20px;"></th>
                <th style="height: 20px;"></th>
                <th style="height: 20px;"></th>
                <th>1.00 (Ref.)</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">4. ANÁLISIS DE CAUSALIDAD EPIDEMIOLÓGICA Y EXCLUSIÓN DE FACTORES NO OCUPACIONALES (Art. 34)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Criterio Epidemiológico (Bradford Hill / Art. 41)</th>
                <th class="accent">Evidencia Recopilada en la Investigación de Campo y Clínica</th>
                <th class="accent">Cumplimiento</th>
            </tr>
            <tr>
                <th>1. Fuerza de Asociación Estadística</th>
                <td>
                    Valor de RR / OR, intervalo de confianza (IC 95%) y valor p (Chi-cuadrado / Fisher):
                    <div style="text-align: center;">
                        <p class="sign">Firma</p>
                    </div>
                </td>
                <td><div class="checkbox"></div> Sí <div class="checkbox"></div> Parcial<br><div class="checkbox"></div> No</td>
            </tr>
            <tr>
                <th>2. Secuencia Temporal (Temporalidad)</th>
                <td>
                    Verificación en historias clínicas de ingreso (Comp. 9.c) de ausencia de patología previa al inicio de exposición:
                    <div style="text-align: center;">
                        <p class="sign">Firma</p>
                    </div>
                </td>
                <td><div class="checkbox"></div> Sí <div class="checkbox"></div> Parcial<br><div class="checkbox"></div> No</td>
            </tr>
            <tr>
                <th>3. Gradiente Biológico (Dosis–Respuesta)</th>
                <td>
                    Relación entre antigüedad en el puesto, horas de exposición o nivel de TLV y severidad clínica:
                    <div style="text-align: center;">
                        <p class="sign">Firma</p>
                    </div>
                </td>
                <td><div class="checkbox"></div> Sí <div class="checkbox"></div> Parcial<br><div class="checkbox"></div> No</td>
            </tr>
            <tr>
                <th>4. Plausibilidad y Coherencia Biológica</th>
                <td>
                    Correspondencia toxicológica/fisiopatológica entre el agente etiológico, órgano diana y CIE-10:
                    <div style="text-align: center;">
                        <p class="sign">Firma</p>
                    </div>
                </td>
                <td><div class="checkbox"></div> Sí <div class="checkbox"></div> Parcial<br><div class="checkbox"></div> No</td>
            </tr>
            <tr>
                <th>5. Consistencia en el GES</th>
                <td>
                    Repetición del patrón clínico/paraclínico en trabajadores que comparten las mismas condiciones del GES:
                    <div style="text-align: center;">
                        <p class="sign">Firma</p>
                    </div>
                </td>
                <td><div class="checkbox"></div> Sí <div class="checkbox"></div> Parcial<br><div class="checkbox"></div> No</td>
            </tr>
            <tr>
                <th>6. Exclusión de Factores Extralaborales (Art. 34)</th>
                <td>
                    Descarte documentado (Comp. 7.c) de patologías comunes, segundo empleo, hábitos o fármacos:
                    <div style="text-align: center;">
                        <p class="sign">Firma</p>
                    </div>
                </td>
                <td><div class="checkbox"></div> Sí <div class="checkbox"></div> Parcial<br><div class="checkbox"></div> No</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">5. CONCLUSIONES EPIDEMIOLÓGICAS Y PLAN DE INTERVENCIÓN PREVENTIVA Y MÉDICA</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Dictamen Epidemiológico<br>Conclusivo:</th>
                <td><div class="checkbox"></div> Se confirma asociación causal ocupacional → Activar PMEE (Art. 41) e investigación individual (Comp. 7.d / SGRT-IESS).<br><div class="checkbox"></div> Asociación mixta / concausa laboral → Implementar controles ambientales y vigilancia médica reforzada.<br><div class="checkbox"></div> Origen común / no ocupacional demostrado → Derivar a red de salud MSP/IESS y cerrar alerta laboral.</td>
            </tr>
            <tr>
                <th>Síntesis de Hallazgos y<br>Recomendaciones Clave:</th>
                <td style="height: 20px;"></td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Ámbito de Intervención<br>(Comp. 4.a / Art. 41)</th>
                <th class="accent">Medida Correctiva / Preventiva / Vigilancia</th>
                <th class="accent">Responsable</th>
                <th class="accent">Fecha Límite</th>
                <th class="accent">Indicador / Verificador</th>
            </tr>
            <tr>
                <th>1. Eliminación / Sustitución</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>2. Control de Ingeniería</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>3. Control Administrativo / EPP</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>4. Vigilancia Médica / PMEE (Art. 41)</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>5. Notificación SGRT-IESS / MSP</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">6. ANEXO DE REGISTRO NOMINAL DE CASOS INVESTIGADOS (CUSTODIA EXCLUSIVA MÉDICA – Art. 45)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Nro.</th>
                <th class="accent">Apellidos y Nombres</th>
                <th class="accent">Cédula</th>
                <th class="accent">GES / Puesto</th>
                <th class="accent">Fecha Inicio<br>Síntomas</th>
                <th class="accent">Diagnóstico<br>CIE-10</th>
                <th class="accent">Clasificación Caso /<br>Conducta (PMEE/IESS)</th>
            </tr>
            <tr>
                <th>01</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>02</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>03</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>04</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>05</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">7. FIRMAS DE ELABORACIÓN, ARTICULACIÓN TÉCNICA Y REVISIÓN PARTICIPATIVA (Art. 27)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>ELABORADO Y LIDERADO POR:</th>
                <th>ARTICULACIÓN TÉCNICA SST:</th>
                <th>REVISADO / CONOCIMIENTO (Art. 27):</th>
            </tr>
            <tr>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Médico de Salud en el Trabajo</p>
                    </div>
                    Nombre: ___________________________<br>Reg. SENESCYT / ACESS: _____________
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Técnico / Monitor de SST</p>
                    </div>
                    Nombre: ___________________________<br>Reg. MDT / SENESCYT: _______________
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Representante Empleador / Comité SST</p>
                    </div>
                    Nombre: ___________________________<br>Cargo: _____________________________
                </td>
            </tr>
        </tbody>
    </table>
</body>

</html>
