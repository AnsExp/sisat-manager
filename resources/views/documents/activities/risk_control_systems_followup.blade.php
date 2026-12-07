<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EVALUACIÓN Y SEGUIMIENTO DE LOS SISTEMAS DE CONTROL DE RIESGOS LABORALES</title>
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
                    <p style="text-align: center; font-weight: bold;">EVALUACIÓN Y SEGUIMIENTO DE LOS SISTEMAS DE CONTROL DE RIESGOS LABORALES</p>
                    <p style="text-align: center; font-size: 8pt; color: gray;">SISTEMA INTEGRAL DE SALUD EN EL TRABAJO (SISAT)<br>Referencia Normativa: Acuerdo Ministerial Nro. 00004-2026 | Tabla 1 (Art. 15) – Componente 2.1.c | Tabla 2 (Art. 16)</p>
                </td>
                <th style="width: 25%;">CÓDIGO: SISAT-SST-FOR-2.1c<br>VERSIÓN: 01 - 2026</th>
            </tr>
            <tr>
                <th>FECHA: [DD/MM/AAAA]</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">1. DATOS GENERALES DEL CENTRO DE TRABAJO Y ARTICULACIÓN DE ROLES (ART. 15, 16 Y 29)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Razón Social / RUC:</th>
                <td>[Nombre de la Empresa / RUC]</td>
                <th>Centro de Trabajo / Área Evaluada:</th>
                <td>[Planta / Bodega / Obra / Sede]</td>
            </tr>
            <tr>
                <th>Categoría SISAT (Tabla 2):</th>
                <td>[ ] Cat. II (25-49) [ ] Cat. III (50-99) [ ] Cat. IV (100-199) [ ] Cat. V (≥200)</td>
                <th>Nivel de Riesgo Laboral:</th>
                <td>[ ] Medio [ ] Alto (Aplica Cat. III si &lt;50 trab.)</td>
            </tr>
            <tr>
                <th>Responsable Líder (Tabla 1):</th>
                <td>Monitor o Técnico de Seguridad e Higiene del Trabajo:<br>[Nombre y Registro]</td>
                <th>Personal de Apoyo (Tabla 1):</th>
                <td>Profesionales de la Salud (SISAT):<br>[Nombre Médico Ocupacional / Enfermería]</td>
            </tr>
            <tr>
                <th>Periodo / Frecuencia Evaluación:</th>
                <td>[ ] Trimestral [ ] Semestral [ ] Anual [ ] Post-Cambio</td>
                <th>N° Total de Trabajadores / GES:</th>
                <td>[N° Trabajadores] / [N° GES evaluados]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">2. CRITERIOS DE EVALUACIÓN DE EFICACIA DE LOS SISTEMAS DE CONTROL (JERARQUÍA DE CONTROLES - COMP. 4.a)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>ALTA EFICACIA (85% - 100%)</th>
                <th>EFICACIA MEDIA / PARCIAL (60% - 84%)</th>
                <th>BAJA EFICACIA (&lt; 60%)</th>
                <th>NO IMPLEMENTADO / FUERA DE SERVICIO (0%)</th>
            </tr>
            <tr>
                <td>El sistema opera continuamente, reduce la exposición por debajo del nivel de acción (&lt;50% TLV), tiene mantenimiento al día y cero casos de afectación clínica en el GES.</td>
                <td>El sistema funciona, pero presenta desviaciones operativas, mantenimiento atrasado o reducción insuficiente de la exposición (50%-100% TLV). Requiere ajuste.</td>
                <td>El control no reduce significativamente el agente de exposición (&gt;100% TLV), presenta fallas mecánicas/estructurales o existen manifestaciones tempranas en el GES.</td>
                <td>El control diseñado en la Matriz IPER (2.1.a) no ha sido instalado, fue retirado o se encuentra inoperativo. Exige intervención inmediata.</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">3. MATRIZ DE EVALUACIÓN Y SEGUIMIENTO DE SISTEMAS DE CONTROL (ELIMINACIÓN, SUSTITUCIÓN, INGENIERÍA Y ADMINISTRATIVOS)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">ID</th>
                <th class="accent">Puesto / Área y GES Expuesto</th>
                <th class="accent">Factor de Riesgo y Agente Etiológico (IPER 2.1.a)</th>
                <th class="accent">Sistema de Control Diseñado y Nivel Jerárquico (4.a)</th>
                <th class="accent">Criterios Verificados en Campo (Operatividad, Mantenimiento, Medición TLV)</th>
                <th class="accent">Correlación Salud SISAT (Vigilancia / PMEE / Síntomas)</th>
                <th class="accent">% Eficacia y Nivel</th>
                <th class="accent">Estado del Control</th>
            </tr>
            <tr>
                <th>EJ-1</th>
                <td>Operadores de Molino<br>(GES-01: 12 trab.)</td>
                <td>Físico: Ruido continuo<br>(92 dBA sin control)</td>
                <td>[Ingeniería] Encerramiento acústico de motor y silenciadores en ductos.</td>
                <td>Paneles íntegros sin fugas; mantenimiento semestral vigente; dosimetría post-control = 81 dBA (&lt;85 dBA).</td>
                <td>Audiometrías periódicas sin desplazamiento temporal/permanente del umbral (PMEE Auditivo estable).</td>
                <td>92%<br>(Alta)</td>
                <td>[X] Eficaz / Mantener<br>[ ] Requiere Mejora<br>[ ] Ineficaz / Rediseñar</td>
            </tr>
            <tr>
                <th>EJ-2</th>
                <td>Cabina de Pintura<br>(GES-03: 6 trab.)</td>
                <td>Químico: Vapores orgánicos (Tolueno / Xileno)</td>
                <td>[Ingeniería] Sistema de extracción localizada y cortina de agua.</td>
                <td>Motor extractor operativo, pero filtros saturados en un 40%; velocidad de captura reducida a 0.35 m/s.</td>
                <td>2 trabajadores reportan cefalea leve al final de turno; biometría y pruebas hepáticas normales.</td>
                <td>68%<br>(Media)</td>
                <td>[ ] Eficaz / Mantener<br>[X] Requiere Mejora<br>[ ] Ineficaz / Rediseñar</td>
            </tr>
            <tr>
                <th>01</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td>[Eliminación / Sustitución / Ingeniería / Administrativo]</td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td>___%<br>( )</td>
                <td>[ ] Eficaz / Mantener<br>[ ] Requiere Mejora<br>[ ] Ineficaz / Rediseñar</td>
            </tr>
            <tr>
                <th>02</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td>[Eliminación / Sustitución / Ingeniería / Administrativo]</td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td>___%<br>( )</td>
                <td>[ ] Eficaz / Mantener<br>[ ] Requiere Mejora<br>[ ] Ineficaz / Rediseñar</td>
            </tr>
            <tr>
                <th>03</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td>[Eliminación / Sustitución / Ingeniería / Administrativo]</td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td>___%<br>( )</td>
                <td>[ ] Eficaz / Mantener<br>[ ] Requiere Mejora<br>[ ] Ineficaz / Rediseñar</td>
            </tr>
            <tr>
                <th>04</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td>[Eliminación / Sustitución / Ingeniería / Administrativo]</td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td>___%<br>( )</td>
                <td>[ ] Eficaz / Mantener<br>[ ] Requiere Mejora<br>[ ] Ineficaz / Rediseñar</td>
            </tr>
            <tr>
                <th>05</th>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td>[Eliminación / Sustitución / Ingeniería / Administrativo]</td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td>___%<br>( )</td>
                <td>[ ] Eficaz / Mantener<br>[ ] Requiere Mejora<br>[ ] Ineficaz / Rediseñar</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">4. PLAN DE ACCIÓN CORRECTIVA Y SEGUIMIENTO DE DESVIACIONES EN SISTEMAS DE CONTROL</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">ID Control</th>
                <th class="accent">Hallazgo / Desviación Detectada</th>
                <th class="accent">Acción Correctiva o Rediseño Propuesto (Jerarquía 4.a)</th>
                <th class="accent">Responsable de Ejecución</th>
                <th class="accent">Fecha Compromiso</th>
                <th class="accent">Fecha Cierre Real</th>
                <th class="accent">Evidencia de Verificación y Firma</th>
            </tr>
            <tr>
                <th>EJ-2</th>
                <td>Saturación de filtros y baja velocidad de captura en cabina de pintura.</td>
                <td>Cambio inmediato de banco de filtros, limpieza de ductos y ajuste de frecuencia de mantenimiento preventivo a mensual.</td>
                <td>Jefe Mantenimiento / Técnico SST</td>
                <td>[DD/MM/AAAA]</td>
                <td>[DD/MM/AAAA]</td>
                <td>Orden de trabajo + medición anemométrica &gt;0.5 m/s</td>
            </tr>
            <tr>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td>[DD/MM/AAAA]</td>
                <td>[DD/MM/AAAA]</td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td>[DD/MM/AAAA]</td>
                <td>[DD/MM/AAAA]</td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td>[DD/MM/AAAA]</td>
                <td>[DD/MM/AAAA]</td>
                <td style="height: 20px;"></td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th>ELABORADO POR (LÍDER COMP. 2.1.c):</th>
                <th>VALIDACIÓN TÉCNICA DE SALUD (APOYO SISAT):</th>
                <th>APROBADO POR (EMPLEADOR / GERENCIA):</th>
            </tr>
            <tr>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Monitor o Técnico de Seguridad e Higiene del Trabajo</p>
                    </div>
                    Nombre:<br>Cédula / Registro:
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Profesional de la Salud (Médico Ocupacional SISAT)</p>
                    </div>
                    Nombre:<br>Registro SENESCYT / Habilitación ACESS:
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Representante Legal / Gerente de Operaciones</p>
                    </div>
                    Nombre:<br>Cargo / Sello:
                </td>
            </tr>
        </tbody>
    </table>
</body>

</html>
