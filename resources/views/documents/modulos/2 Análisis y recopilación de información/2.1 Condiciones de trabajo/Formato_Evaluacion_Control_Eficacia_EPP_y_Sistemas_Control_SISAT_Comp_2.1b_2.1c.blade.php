<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FORMATO DE EVALUACIÓN Y CONTROL DE EFICACIA DE EPP, PROTECCIÓN COLECTIVA Y SISTEMAS DE CONTROL</title>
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
                    <p style="text-align: center; font-weight: bold;">FORMATO DE EVALUACIÓN Y CONTROL DE EFICACIA DE EPP, PROTECCIÓN COLECTIVA Y SISTEMAS DE CONTROL</p>
                    <p style="text-align: center; font-size: 8pt; color: gray;">SISTEMA INTEGRAL DE SALUD EN EL TRABAJO (SISAT)  |  ACUERDO MINISTERIAL Nro. 00004-2026 (MSP)</p>
                </td>
                <th style="width: 25%;">CÓDIGO: SISAT-SST-04<br>VERSIÓN: 01 - 2026</th>
            </tr>
            <tr>
                <th>Base Legal: Acuerdo Ministerial Nro. 00004-2026 (Art. 15, Tabla 1: Comp. 2.1.b, 2.1.c y 4.a; Art. 16, Tabla 2; Art. 29)<br>FECHA: [DD/MM/AAAA]</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">1. DATOS GENERALES DEL CENTRO DE TRABAJO Y ARTICULACIÓN DE ROLES (TABLA 1 - ART. 15)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Razón Social / RUC:</th>
                <td>[Nombre / RUC]</td>
                <th>Categoría SISAT (Art. 16):</th>
                <td>[ ] Cat. II (25-49) [ ] Cat. III (50-99 / Alto Riesgo)<br>[ ] Cat. IV (100-199) [ ] Cat. V (&gt;=200)</td>
            </tr>
            <tr>
                <th>Centro / Área Evaluada:</th>
                <td>[Planta / Bodega / Obra / Oficina]</td>
                <th>N° Trabajadores Expuestos:</th>
                <td>[Cantidad] | GES Asociados: [Códigos GES]</td>
            </tr>
            <tr>
                <th>Líder Responsable (Tabla 1):</th>
                <td>[Nombre Monitor / Técnico SST - Reg. MDT]</td>
                <th>Apoyo Técnico (Tabla 1):</th>
                <td>[Nombre Profesional Salud SISAT - Reg. ACESS]</td>
            </tr>
            <tr>
                <th>Tipo de Evaluación:</th>
                <td>[ ] Periódica Programada [ ] Por Cambio/Nuevo Equipo (1.f)<br>[ ] Post-Accidente / Incidente [ ] Hallazgo Vigilancia Médica</td>
                <th>Periodo / Fecha de Verificación:</th>
                <td>[DD/MM/AAAA] | Próxima Revisión: [DD/MM/AAAA]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">2. EVALUACIÓN Y SEGUIMIENTO DE SISTEMAS DE CONTROL DE RIESGOS LABORALES (COMPONENTE 2.1.c Y 4.a)</th>
            </tr>
        </thead>
    </table>

    <p class="note">
        Instrucción: Evalúe los sistemas implementados para eliminar o reducir la exposición a riesgos identificados en la Matriz IPER (Comp. 2.1.a) según la jerarquía de controles (Comp. 4.a: Eliminación, Sustitución, Ingeniería, Administrativos).
    </p>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent">N°</th>
                <th class="accent">Área / Puesto y GES</th>
                <th class="accent">Peligro / Agente de Exposición (IPER)</th>
                <th class="accent">Nivel Jerarquía (4.a)</th>
                <th class="accent">Descripción del Sistema de Control Implementado</th>
                <th class="accent">Método de Verificación (Medición / Inspección)</th>
                <th class="accent">Estado Operativo</th>
                <th class="accent">Eficacia del Control</th>
                <th class="accent">Observaciones / Hallazgos en Campo</th>
            </tr>
            <tr>
                <th>1</th>
                <td>[Ej. Línea Producción / GES-01]</td>
                <td>[Ej. Ruido continuo &gt;85 dBA]</td>
                <td>[Ej. Ingeniería]</td>
                <td>[Ej. Encerramiento acústico de compresor y mantenimiento preventivo]</td>
                <td>[Ej. Sonometría / Inspección visual]</td>
                <td>[ ] Óptimo<br>[ ] Parcial<br>[ ] Inoperativo</td>
                <td>[ ] Eficaz<br>[ ] Parcial<br>[ ] No Eficaz</td>
                <td>[Ej. Sellos de puerta acústica requieren ajuste]</td>
            </tr>
            <tr>
                <th>2</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td>[ ] Óptimo<br>[ ] Parcial<br>[ ] Inoperativo</td>
                <td>[ ] Eficaz<br>[ ] Parcial<br>[ ] No Eficaz</td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>3</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td>[ ] Óptimo<br>[ ] Parcial<br>[ ] Inoperativo</td>
                <td>[ ] Eficaz<br>[ ] Parcial<br>[ ] No Eficaz</td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>4</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td>[ ] Óptimo<br>[ ] Parcial<br>[ ] Inoperativo</td>
                <td>[ ] Eficaz<br>[ ] Parcial<br>[ ] No Eficaz</td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>5</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td>[ ] Óptimo<br>[ ] Parcial<br>[ ] Inoperativo</td>
                <td>[ ] Eficaz<br>[ ] Parcial<br>[ ] No Eficaz</td>
                <td style="height: 20px;"></td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">3. EVALUACIÓN Y CONTROL DE EFICACIA DE EQUIPOS DE PROTECCIÓN PERSONAL (EPP) Y COLECTIVA (COMPONENTE 2.1.b)</th>
            </tr>
        </thead>
    </table>

    <p class="note">
        Instrucción: Verifique la idoneidad técnica, nivel de atenuación/protección real, ajuste anatómico, estado físico y cumplimiento de uso en puesto de trabajo conforme a los Arts. 118 LOS y 12.6 del Acuerdo Ministerial Nro. 00004-2026.
    </p>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent">N°</th>
                <th class="accent">Puesto / GES Evaluado</th>
                <th class="accent">Equipo de Protección (EPP / Colectiva)</th>
                <th class="accent">Norma Técnica / Nivel Atenuación (NRR, Filtro, etc.)</th>
                <th class="accent">Idoneidad frente al Riesgo y Ajuste Anatómico</th>
                <th class="accent">Estado Físico, Limpieza y Reposición</th>
                <th class="accent">Uso Efectivo en Jornada (%)</th>
                <th class="accent">Dictamen de Eficacia</th>
                <th class="accent">Observaciones / Necesidad de Cambio</th>
            </tr>
            <tr>
                <th>1</th>
                <td>[Ej. Soldadura / GES-04]</td>
                <td>[Ej. Respirador media cara + filtros P100/vapores]</td>
                <td>[Ej. NIOSH P100 / OV-AG]</td>
                <td>[ ] Adecuado<br>[ ] Inadecuado</td>
                <td>[ ] Buen estado<br>[ ] Desgastado</td>
                <td>[Ej. 95%]</td>
                <td>[ ] Eficaz<br>[ ] Parcial<br>[ ] No Eficaz</td>
                <td>[Ej. Reforzar prueba de ajuste facial y recambio de cartuchos]</td>
            </tr>
            <tr>
                <th>2</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td>[ ] Adecuado<br>[ ] Inadecuado</td>
                <td>[ ] Buen estado<br>[ ] Desgastado</td>
                <td style="height: 20px;"></td>
                <td>[ ] Eficaz<br>[ ] Parcial<br>[ ] No Eficaz</td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>3</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td>[ ] Adecuado<br>[ ] Inadecuado</td>
                <td>[ ] Buen estado<br>[ ] Desgastado</td>
                <td style="height: 20px;"></td>
                <td>[ ] Eficaz<br>[ ] Parcial<br>[ ] No Eficaz</td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>4</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td>[ ] Adecuado<br>[ ] Inadecuado</td>
                <td>[ ] Buen estado<br>[ ] Desgastado</td>
                <td style="height: 20px;"></td>
                <td>[ ] Eficaz<br>[ ] Parcial<br>[ ] No Eficaz</td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>5</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td>[ ] Adecuado<br>[ ] Inadecuado</td>
                <td>[ ] Buen estado<br>[ ] Desgastado</td>
                <td style="height: 20px;"></td>
                <td>[ ] Eficaz<br>[ ] Parcial<br>[ ] No Eficaz</td>
                <td style="height: 20px;"></td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">4. CORRELACIÓN CON VIGILANCIA DE LA SALUD Y HALLAZGOS MÉDICOS (APOYO PROFESIONALES DE LA SALUD SISAT)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Análisis Epidemiológico / Manifestaciones Tempranas Detectadas en GES (Anonimizado - Art. 45)</th>
                <th>Recomendaciones Médico-Ergonómicas sobre Sistemas de Control y Especificaciones de EPP</th>
            </tr>
            <tr>
                <td>[Detallar si en los exámenes periódicos, PMEE o consultas se evidencian signos tempranos de afectación (ej. desplazamientos temporales de umbral auditivo, irritación dérmica/respiratoria, fatiga visual o sobrecarga postural) que sugieran falla en los controles o EPP actuales]</td>
                <td>[Indicar ajustes técnicos requeridos desde el punto de vista de salud en el trabajo: cambio de tipo de protector auditivo/respiratorio, pausas activas, rediseño ergonómico de estación, rotación de tareas o restricción temporal]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">5. PLAN DE ACCIÓN CORRECTIVA Y SEGUIMIENTO DE CONTROLES / EPP</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">N°</th>
                <th class="accent">Hallazgo / Brecha de Eficacia Detectada</th>
                <th class="accent">Acción Correctiva / Preventiva Propuesta</th>
                <th class="accent">Responsable de Ejecución</th>
                <th class="accent">Fecha Límite</th>
                <th class="accent">Estado / Cierre</th>
            </tr>
            <tr>
                <th>1</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td>[ ] Abierto [ ] Cerrado</td>
            </tr>
            <tr>
                <th>2</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td>[ ] Abierto [ ] Cerrado</td>
            </tr>
            <tr>
                <th>3</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td>[ ] Abierto [ ] Cerrado</td>
            </tr>
            <tr>
                <th>4</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td>[ ] Abierto [ ] Cerrado</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">6. FIRMAS DE RESPONSABILIDAD Y APROBACIÓN (TABLA 1 - ART. 15)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>ELABORADO POR (LÍDER RESPONSABLE - TABLA 1):</th>
                <th>REVISADO POR (APOYO TÉCNICO - TABLA 1):</th>
                <th>APROBADO POR (EMPLEADOR / DIRECCIÓN):</th>
            </tr>
            <tr>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Monitor o Técnico de Seguridad e Higiene del Trabajo</p>
                    </div>
                    Nombre: [Nombre Completo]<br>Registro MDT: [Número]
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Profesional de la Salud (SISAT)</p>
                    </div>
                    Nombre: [Nombre Completo]<br>Registro SENESCYT / ACESS: [Número]
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Representante Legal / Gerente de Operaciones</p>
                    </div>
                    Nombre: [Nombre Completo]<br>Cargo: [Cargo]
                </td>
            </tr>
        </tbody>
    </table>
</body>

</html>
