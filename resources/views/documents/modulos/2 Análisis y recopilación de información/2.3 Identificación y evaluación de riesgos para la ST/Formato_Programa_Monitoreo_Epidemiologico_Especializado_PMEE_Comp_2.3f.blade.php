<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FORMATO DE PROGRAMA DE MONITOREO EPIDEMIOLÓGICO ESPECIALIZADO (PMEE)</title>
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
                    <p style="text-align: center; font-weight: bold;">FORMATO DE PROGRAMA DE MONITOREO EPIDEMIOLÓGICO ESPECIALIZADO (PMEE)</p>
                    <p style="text-align: center; font-size: 8pt; color: gray;">Componente 2.3.f (Tabla 1 Art. 15) • Tabla 2 (Art. 16) • Art. 3.24 y Art. 41 — Acuerdo Ministerial Nro. 00004-2026</p>
                </td>
                <th style="width: 25%;">Código: SISAT-FOR-2.3f-01<br>Versión: 01</th>
            </tr>
            <tr>
                <th>Fecha Aprob.: [DD/MM/AAAA]</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">1. IDENTIFICACIÓN DEL PROGRAMA, CATEGORÍA SISAT Y RESPONSABLES (Art. 41 y Tabla 1)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Razón Social / Institución:</th>
                <td>[Nombre completo de la empresa]</td>
                <th>RUC:</th>
                <td>[Número de RUC]</td>
            </tr>
            <tr>
                <th>Categoría SISAT (Tabla 2):</th>
                <td>[ ] Cat. IV (100-199) [ ] Cat. V (&gt;=200) [ ] Ref. Cat. I-III</td>
                <th>Periodo de Ejecución:</th>
                <td>[Año / Semestre]</td>
            </tr>
            <tr>
                <th>Nombre del PMEE Específico:</th>
                <td>[Ej. PMEE Conservación Auditiva / Osteomuscular / Químico / Psicosocial]</td>
                <th>Código del Programa:</th>
                <td>[PMEE-01]</td>
            </tr>
            <tr>
                <th>Líder Responsable (Tabla 1):</th>
                <td>Profesionales de la Salud SISAT (Médico Ocupacional / Psicólogo)</td>
                <th>Personal de Apoyo:</th>
                <td>Monitor o Técnico de Seguridad e Higiene del Trabajo</td>
            </tr>
            <tr>
                <th>Profesional a Cargo:</th>
                <td>[Nombre del Médico / Psicólogo]</td>
                <th>Reg. SENESCYT / ACESS:</th>
                <td>[N° Registro y Habilitación]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">2. CARACTERIZACIÓN SISTÉMICA DEL RIESGO Y GRUPOS DE EXPOSICIÓN SIMILAR - GES (Arts. 3.24 y 41)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Código GES<br>(Comp. 2.3.b)</th>
                <th class="accent">Puestos / Áreas Incluidas<br>(Comp. 1.a)</th>
                <th class="accent">Agente Etiológico y Factor<br>(Art. 3.3 / IPER)</th>
                <th class="accent">Condiciones de Trabajo<br>(Medición / TLV / Tiempo)</th>
                <th class="accent">Condiciones Extralaborales<br>Relevantes (Art. 34)</th>
                <th class="accent">Órgano Diana y Efectos<br>Esperados (Comp. 2.3.c)</th>
            </tr>
            <tr>
                <td>GES-01 (Ej.)</td>
                <td>Operadores de prensas y corte (Planta)</td>
                <td>Ruido continuo / impacto (&gt;85 dBA)</td>
                <td>88.5 dBA TWA (Supera TLV), 8h/día, uso doble EPP</td>
                <td>Uso de audífonos recreativos, exposición urbana</td>
                <td>Oído interno (Cóclea) / Hipoacusia neurosensorial</td>
            </tr>
            <tr>
                <td>[GES-XX]</td>
                <td>[Detallar puestos]</td>
                <td>[Agente físico/químico/ergon./psic.]</td>
                <td>[Resultado higiene / jornada]</td>
                <td>[Factores extralaborales]</td>
                <td>[Patología CIE-10]</td>
            </tr>
            <tr>
                <td>[GES-XX]</td>
                <td>[Detallar puestos]</td>
                <td>[Agente físico/químico/ergon./psic.]</td>
                <td>[Resultado higiene / jornada]</td>
                <td>[Factores extralaborales]</td>
                <td>[Patología CIE-10]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">3. CRITERIOS DE INCLUSIÓN, BATERÍA DIAGNÓSTICA Y NIVELES DE ACCIÓN EPIDEMIOLÓGICA</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Criterios de Inclusión al PMEE:</th>
                <td>[ ] Exposición a nivel de acción (&gt;=50% TLV) [ ] Hallazgo alterado en examen pre-ocupacional/periódico [ ] Sintomatología temprana [ ] Grupo vulnerable (Comp. 2.3.e)</td>
            </tr>
            <tr>
                <th>Pruebas y Herramientas del PMEE:</th>
                <td>[Detallar exámenes clínicos, pruebas funcionales (audiometría, espirometría, cuestionarios ergonómicos/psicosociales) y biomarcadores toxicológicos (BEI)]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Nivel Epidemiológico</th>
                <th class="accent">Criterio Clínico / Paraclínico</th>
                <th class="accent">Periodicidad Control</th>
                <th class="accent">Responsable</th>
                <th class="accent">Conducta Médico-Laboral y Preventiva</th>
            </tr>
            <tr>
                <th>NIVEL 0: Sano / Sin Alteración</th>
                <td>Exámenes basales y funcionales dentro de parámetros normales.</td>
                <td>Anual (Art. 32.2)</td>
                <td>Médico / Enfermería</td>
                <td>Mantener vigilancia periódica, capacitación preventiva y verificación de EPP.</td>
            </tr>
            <tr>
                <th>NIVEL 1: Vigilancia / Susceptible</th>
                <td>Condición preexistente o vulnerabilidad sin daño atribuible al trabajo.</td>
                <td>Semestral (cada 6 meses)</td>
                <td>Médico / Psicólogo</td>
                <td>Refuerzo de controles en puesto, seguimiento de hábitos y control clínico.</td>
            </tr>
            <tr>
                <th>NIVEL 2: Manifestación Temprana (Art. 3.20)</th>
                <td>Síntomas iniciales o alteración funcional leve/reversible asociada a exposición.</td>
                <td>Trimestral / Mensual</td>
                <td>Médico + Técnico SST</td>
                <td>Intervención inmediata en puesto (jerarquía controles), restricción temporal si amerita.</td>
            </tr>
            <tr>
                <th>NIVEL 3: Caso Sospechoso EP (Comp. 7)</th>
                <td>Alteración clínica/paraclínica compatible con enfermedad profesional.</td>
                <td>Quincenal / Continuo</td>
                <td>Médico Director SISAT</td>
                <td>Activar investigación Comp. 7, criterios causalidad Art. 41, reporte IESS y Gestor de Casos (Art. 40).</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">4. MATRIZ DE CRITERIOS CIENTÍFICOS PARA DIAGNÓSTICOS FINALES (Art. 41 Inciso Segundo)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">1. Fuerza de Asociación</th>
                <th class="accent">2. Secuencia Temporal</th>
                <th class="accent">3. Efecto Dosis-Respuesta</th>
                <th class="accent">4. Consistencia</th>
                <th class="accent">5. Coherencia Científica</th>
                <th class="accent">6. Especificidad</th>
                <th class="accent">7. Criterios Complementarios</th>
            </tr>
            <tr>
                <td>Magnitud de relación estadística entre exposición en GES y hallazgo clínico.</td>
                <td>Exposición ocupacional precede cronológicamente al inicio del síntoma/signo.</td>
                <td>Mayor intensidad o tiempo de exposición incrementa severidad del hallazgo.</td>
                <td>Reproducibilidad de hallazgos en trabajadores del mismo GES o estudios similares.</td>
                <td>Compatibilidad biológica y fisiopatológica con el conocimiento médico actual.</td>
                <td>Correspondencia directa entre agente etiológico y patología diagnosticada.</td>
                <td>Integración clínica, ocupacional, higiénica, laboratorio y médico-legal.</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">5. REGISTRO NOMINAL DE SEGUIMIENTO DEL PMEE (CUSTODIA EXCLUSIVA MÉDICO/PSICÓLOGO - Art. 45)</th>
            </tr>
        </thead>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent">N°</th>
                <th class="accent">Cédula</th>
                <th class="accent">Apellidos y Nombres</th>
                <th class="accent">Puesto / GES</th>
                <th class="accent">Fecha Ingreso PMEE</th>
                <th class="accent">Nivel Acción (0-3)</th>
                <th class="accent">Resultado Prueba / Hallazgo (CIE-10)</th>
                <th class="accent">Criterios Causalidad Art. 41</th>
                <th class="accent">Intervención / Restricción</th>
                <th class="accent">Próximo Control</th>
            </tr>
            <tr>
                <td>01</td>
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
            <tr>
                <td>02</td>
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
            <tr>
                <td>03</td>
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
            <tr>
                <td>04</td>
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
            <tr>
                <td>05</td>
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
            <tr>
                <td>06</td>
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
            <tr>
                <td>07</td>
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
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Cobertura del PMEE:<br>(N° Evaluados / N° Total GES) × 100 = _____%</th>
                <th>Tasa Manifestaciones Tempranas:<br>(Casos Nivel 2 / N° Evaluados) × 100 = _____%</th>
                <th>Tasa Casos Sospechosos EP:<br>(Casos Nivel 3 / N° Evaluados) × 100 = _____%</th>
                <th>Eficacia de Intervención:<br>(Casos estabilizados / Total intervenidos) × 100 = _____%</th>
            </tr>
            <tr>
                <td colspan="4">CONFIDENCIALIDAD Y PROTECCIÓN DE DATOS (Art. 45): La información nominal y diagnóstica contenida en la Sección 5 es estrictamente confidencial y queda bajo custodia exclusiva del Médico Director del SISAT. Para reportes al empleador, Talento Humano o entes de control, se emitirán únicamente datos estadísticos anonimizados (Art. 44.3) o el Certificado de Salud en el Trabajo sin diagnósticos (Art. 32.7).</td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">DISEÑADO Y EJECUTADO POR (Líder SISAT):</th>
                <th class="accent">APOYO TÉCNICO EN CONDICIONES DE TRABAJO:</th>
                <th class="accent">APROBADO POR (Recursos y Gestión):</th>
            </tr>
            <tr>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Médico Ocupacional / Psicólogo SISAT</p>
                    </div>
                    Reg. SENESCYT y Habilitación ACESS
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Monitor o Técnico de Seguridad e Higiene del Trabajo</p>
                    </div>
                    Apoyo Técnico (Tabla 1 Art. 15)
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Representante Legal / Empleador</p>
                    </div>
                    Aprobación Institucional (Art. 11.4)
                </td>
            </tr>
        </tbody>
    </table>
</body>

</html>
