<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FORMATO DE EVALUACIÓN DE HIGIENE DEL TRABAJO Y ANÁLISIS DE AGENTES DE EXPOSICIÓN (TLV)</title>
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
                    <p style="text-align: center; font-weight: bold;">FORMATO DE EVALUACIÓN DE HIGIENE DEL TRABAJO Y ANÁLISIS DE AGENTES DE EXPOSICIÓN (TLV)</p>
                    <p style="text-align: center; font-size: 8pt; color: gray;">SISAT – Acuerdo Ministerial Nro. 00004-2026 | Componentes 2.1.d y 2.3.c (Art. 15 y Art. 29)</p>
                </td>
                <th style="width: 25%;">CÓDIGO: SISAT-FOR-2.1d-2.3c<br>VERSIÓN: 01 - 2026<br>Base Legal: Acuerdo Ministerial Nro. 00004-2026 (Tabla 1: Comp. 2.1.d y 2.3.c; Art. 29.4–29.5)</th>
            </tr>
            <tr>
                <th>Aplicabilidad Obligatoria: Categorías IV y V (Referencia técnica para Categorías I a III)<br>FECHA: [DD/MM/AAAA]</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">1. DATOS GENERALES DEL CENTRO DE TRABAJO Y TRAZABILIDAD DE MEDICIONES</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>RUC:</th>
                <td>[Número de RUC]</td>
                <th>Categoría SISAT:</th>
                <td>[ ] Cat. IV [ ] Cat. V [ ] Otra</td>
                <th>N° Trabajadores:</th>
                <td>[Total nómina]</td>
            </tr>
            <tr>
                <th>Área / Proceso Evaluado:</th>
                <td>[Nombre del área o planta]</td>
                <th>Tipo de Evaluación:</th>
                <td>[ ] Inicial [ ] Periódica [ ] Control</td>
                <th>Fecha de Medición:</th>
                <td>[DD/MM/AAAA]</td>
            </tr>
            <tr>
                <th>Líder Técnico (SST):</th>
                <td>[Nombre Técnico/Monitor SST]</td>
                <th>Apoyo Salud (SISAT):</th>
                <td>[Nombre Médico Ocupacional]</td>
                <th>Laboratorio / Consultor:</th>
                <td>[Interno / Externo acreditado]</td>
            </tr>
            <tr>
                <th>Equipos Utilizados:</th>
                <td>[Sonómetro, dosímetro, bomba, luxómetro...]</td>
                <th>Cert. Calibración Vigente:</th>
                <td>[N° Certificado y fecha vigencia]</td>
                <th>Norma Referencia TLV:</th>
                <td>[INEN / ACGIH / NIOSH / OSHA]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">2. RESULTADOS DE EVALUACIONES DE HIGIENE DEL TRABAJO Y SEGUIMIENTO DE CONTROLES (COMPONENTE 2.1.d)</th>
            </tr>
        </thead>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent">N°</th>
                <th class="accent">Puesto de Trabajo / Área</th>
                <th class="accent">Código y Nombre GES</th>
                <th class="accent">Factor de Riesgo*</th>
                <th class="accent">Agente Específico Medido</th>
                <th class="accent">Valor Medido (Unidad)</th>
                <th class="accent">Límite Permisible (TLV)</th>
                <th class="accent">% Dosis / Índice</th>
                <th class="accent">Estado Cumplimiento</th>
                <th class="accent">Control Implementado y Seguimiento (2.1.d)</th>
            </tr>
            <tr>
                <th>01</th>
                <td>[Ej. Operador Prensa]</td>
                <td>[GES-01 Ruido]</td>
                <td>Físico</td>
                <td>[Ruido continuo]</td>
                <td>[88.5 dBA]</td>
                <td>[85.0 dBA (8h)]</td>
                <td>[104%]</td>
                <td>[ ] Cumple<br>[X] Supera TLV</td>
                <td>[Encerramiento acústico + EPP NRR 28 dB; verificar atenuación]</td>
            </tr>
            <tr>
                <th>02</th>
                <td>[Ej. Pintor Industrial]</td>
                <td>[GES-02 Químico]</td>
                <td>Químico</td>
                <td>[Tolueno / Xileno]</td>
                <td>[18 ppm]</td>
                <td>[20 ppm TWA]</td>
                <td>[90%]</td>
                <td>[ ] Cumple<br>[X] Acción (&gt;50%)</td>
                <td>[Cabina extracción localizada; reforzar mantenimiento filtros]</td>
            </tr>
            <tr>
                <th>03</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td>[ ] Cumple<br>[ ] Acción<br>[ ] Supera TLV</td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>04</th>
                <th style="height: 20px;"></th>
                <th style="height: 20px;"></th>
                <th style="height: 20px;"></th>
                <th style="height: 20px;"></th>
                <th style="height: 20px;"></th>
                <th style="height: 20px;"></th>
                <th style="height: 20px;"></th>
                <td>[ ] Cumple<br>[ ] Acción<br>[ ] Supera TLV</td>
                <th style="height: 20px;"></th>
            </tr>
            <tr>
                <th>05</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td>[ ] Cumple<br>[ ] Acción<br>[ ] Supera TLV</td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>06</th>
                <th style="height: 20px;"></th>
                <th style="height: 20px;"></th>
                <th style="height: 20px;"></th>
                <th style="height: 20px;"></th>
                <th style="height: 20px;"></th>
                <th style="height: 20px;"></th>
                <th style="height: 20px;"></th>
                <td>[ ] Cumple<br>[ ] Acción<br>[ ] Supera TLV</td>
                <th style="height: 20px;"></th>
            </tr>
        </tbody>
    </table>

    <p class="note">
        *Factor de Riesgo: Físico (ruido, vibraciones, estrés térmico, iluminación, radiaciones) | Químico (polvos, humos, gases, vapores, neblinas) | Biológico (virus, bacterias, hongos, parásitos). Nivel de Acción: &gt;= 50% del TLV.
    </p>

    <table>
        <thead>
            <tr>
                <th class="accent">3. ANÁLISIS TÉCNICO-MÉDICO DE AGENTES DE EXPOSICIÓN EN LOS TRABAJADORES (COMPONENTE 2.3.c)</th>
            </tr>
        </thead>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent">N°</th>
                <th class="accent">Agente de Exposición</th>
                <th class="accent">GES / N° Expuestos</th>
                <th class="accent">Vías de Entrada al Organismo</th>
                <th class="accent">Tipo y Tiempo de Exposición</th>
                <th class="accent">Valores Límite Permisibles (TWA / STEL / C)</th>
                <th class="accent">Órganos Diana y Efectos Adversos en la Salud</th>
                <th class="accent">Manifestaciones Tempranas / Eventos Centinela (Art. 3)</th>
                <th class="accent">Protocolo Vigilancia Médica / PMEE Vinculado (Art. 41)</th>
            </tr>
            <tr>
                <th>01</th>
                <td>[Ruido industrial &gt;85 dBA]</td>
                <td>[GES-01 / 14 trab.]</td>
                <td>Auditiva (vía aérea)</td>
                <td>Continua / 8 h diarias</td>
                <td>TLV-TWA: 85 dBA<br>Techo: 115 dBA</td>
                <td>Oído interno (células ciliadas). Hipoacusia neurosensorial inducida por ruido, acúfenos, estrés.</td>
                <td>Fatiga auditiva temporal, caída umbral en 4000 Hz en audiometría.</td>
                <td>PMEE Conservación Auditiva: Audiometría tonal semestral/anual + otoscopia.</td>
            </tr>
            <tr>
                <th>02</th>
                <td>[Tolueno / Solventes orgánicos]</td>
                <td>[GES-02 / 6 trab.]</td>
                <td>Inhalatoria y Dérmica</td>
                <td>Intermitente / 5 h diarias</td>
                <td>TLV-TWA: 20 ppm<br>BEI: Ác. hipúrico / o-cresol</td>
                <td>SNC, hígado, riñón, piel. Neurotoxicidad central, cefalea, dermatitis de contacto, hepatotoxicidad.</td>
                <td>Mareo, somnolencia, irritación mucosas, alteración transaminasas.</td>
                <td>PMEE Riesgo Químico: Biometría, perfil hepático/renal, biomarcador urinario.</td>
            </tr>
            <tr>
                <th>03</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>04</th>
                <th style="height: 20px;"></th>
                <th style="height: 20px;"></th>
                <th style="height: 20px;"></th>
                <th style="height: 20px;"></th>
                <th style="height: 20px;"></th>
                <th style="height: 20px;"></th>
                <th style="height: 20px;"></th>
                <th style="height: 20px;"></th>
            </tr>
            <tr>
                <th>05</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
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
                <th class="accent">4. PLAN DE ACCIÓN PREVENTIVA / CORRECTIVA Y APROBACIÓN TRANSDISCIPLINARIA</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Item</th>
                <th class="accent">Hallazgo / Agente que Supera TLV o Nivel Acción</th>
                <th class="accent">Jerarquía de Control (Comp. 4.a)</th>
                <th class="accent">Acción Técnica / Médica Requerida</th>
                <th class="accent">Responsable</th>
                <th class="accent">Fecha Límite y Estado</th>
            </tr>
            <tr>
                <th>01</th>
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
            </tr>
            <tr>
                <th>03</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th>ELABORADO POR (LÍDER COMP. 2.1.d y 2.3.c):</th>
                <th>VALIDADO POR (APOYO CLÍNICO-EPIDEMIOLÓGICO):</th>
                <th>APROBADO POR (EMPLEADOR / DIRECCIÓN):</th>
            </tr>
            <tr>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Monitor / Técnico de Seguridad e Higiene del Trabajo</p>
                    </div>
                    Nombre: _____________________________________<br>Registro / Licencia SST: ______________________
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Médico Ocupacional / Especialista Med. del Trabajo</p>
                    </div>
                    Nombre: _____________________________________<br>Registro SENESCYT / ACESS: ___________________
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Representante Legal / Gerente de Operaciones</p>
                    </div>
                    Nombre: _____________________________________<br>C.I. / Cargo: ________________________________
                </td>
            </tr>
        </tbody>
    </table>
</body>

</html>
