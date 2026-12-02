<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INFORME TÉCNICO DE REVISIÓN DE DATOS DISPONIBLES DE ENFERMEDADES PROFESIONALES Y ACCIDENTES</title>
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
                    <p style="text-align: center; font-weight: bold;">INFORME TÉCNICO DE REVISIÓN DE DATOS DISPONIBLES DE ENFERMEDADES PROFESIONALES Y ACCIDENTES</p>
                    <p style="text-align: center; font-size: 8pt; color: gray;">Componente 1.e (Tabla 1, Art. 15) — Orientación y Planificación SISAT<br>SISTEMA INTEGRAL DE SALUD EN EL TRABAJO (SISAT) | ACUERDO MINISTERIAL Nro. 00004-2026 — COMPONENTE 1.e</p>
                </td>
                <th style="width: 25%;">Código: SISAT-INF-1e-001<br>Versión / Fecha: V1.0 | [DD/MM/AAAA]</th>
            </tr>
            <tr>
                <th>Aplicabilidad: Cat. II, III, IV y V</th>
            </tr>
        </tbody>
    </table>

    <p>
        <b>Base Normativa y Responsabilidad (Tabla 1 y Tabla 2, AM Nro. 00004-2026):</b> De cumplimiento obligatorio para empresas de Categorías II, III, IV y V (incluidas empresas de &lt;50 trabajadores de Alto Riesgo). Elaborado bajo liderazgo de los Profesionales de la Salud del SISAT con el apoyo técnico del Monitor o Técnico de Seguridad e Higiene del Trabajo.
    </p>

    <table>
        <thead>
            <tr>
                <th class="accent">1. DATOS GENERALES DE LA EMPRESA Y PERIODO ANALIZADO</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Razón Social:</th>
                <td>[Nombre de la Empresa]</td>
                <th>RUC:</th>
                <td>[Número de RUC]</td>
            </tr>
            <tr>
                <th>Actividad Económica:</th>
                <td>[CIIU / Descripción]</td>
                <th>Nivel de Riesgo:</th>
                <td>[ ] Bajo [ ] Medio [ ] Alto</td>
            </tr>
            <tr>
                <th>Categoría SISAT (Art. 16):</th>
                <td>[ ] Cat. II [ ] Cat. III [ ] Cat. IV [ ] Cat. V</td>
                <th>Nómina Analizada:</th>
                <td>[N° Total Trabajadores]</td>
            </tr>
            <tr>
                <th>Periodo Evaluado:</th>
                <td>[Ej. Enero – Diciembre 2025 / Histórico 3 años]</td>
                <th>Fecha de Emisión:</th>
                <td>[DD/MM/AAAA]</td>
            </tr>
            <tr>
                <th>Médico Responsable:</th>
                <td>[Nombre, Reg. SENESCYT y ACESS]</td>
                <th>Técnico SST Apoyo:</th>
                <td>[Nombre y Registro]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">2. OBJETIVO, ALCANCE Y FUENTES DE DATOS REVISADAS</th>
            </tr>
        </thead>
    </table>

    <p>
        <b>Objetivo Técnico:</b> Consolidar, auditar y analizar los registros históricos disponibles sobre accidentes de trabajo, incidentes peligrosos, eventos centinela y enfermedades profesionales o relacionadas con el trabajo, a fin de orientar el Diagnóstico General de Salud (Comp. 1.b), la conformación de Grupos de Exposición Similar - GES (Comp. 2.3.b) y el Plan Anual de Salud en el Trabajo (Art. 28).
    </p>

    <table>
        <tbody>
            <tr>
                <th class="accent">Fuente Documental / Registro Revisado</th>
                <th class="accent">Disponibilidad</th>
                <th class="accent">Periodo Cubierto</th>
                <th class="accent">Custodio / Observaciones</th>
            </tr>
            <tr>
                <td>Avisos de Accidente de Trabajo (IESS - SGRT)</td>
                <td>[ ] Sí [ ] No [ ] Parcial</td>
                <td>[Año(s)]</td>
                <td>Talento Humano / Técnico SST</td>
            </tr>
            <tr>
                <th>Informes Internos de Investigación de Accidentes e Incidentes</th>
                <th>[ ] Sí [ ] No [ ] Parcial</th>
                <th>[Año(s)]</th>
                <th>Técnico / Monitor SST</th>
            </tr>
            <tr>
                <td>Avisos y Dictámenes de Enfermedad Profesional (IESS - CVIE)</td>
                <td>[ ] Sí [ ] No [ ] Parcial</td>
                <td>[Año(s)]</td>
                <td>Médico Ocupacional (Confidencial)</td>
            </tr>
            <tr>
                <th>Registros de Atenciones de Primeros Auxilios y Consultorio</th>
                <th>[ ] Sí [ ] No [ ] Parcial</th>
                <th>[Año(s)]</th>
                <th>Médico / Enfermería SISAT</th>
            </tr>
            <tr>
                <td>Certificados de Reposo Médico y Subsidios por Incapacidad (Art. 38)</td>
                <td>[ ] Sí [ ] No [ ] Parcial</td>
                <td>[Año(s)]</td>
                <td>Médico SISAT / Talento Humano</td>
            </tr>
            <tr>
                <th>Reportes de Eventos Centinela y Actos/Condiciones Inseguras</th>
                <th>[ ] Sí [ ] No [ ] Parcial</th>
                <th>[Año(s)]</th>
                <th>Técnico SST / Comité Paritario</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">3. REVISIÓN DE DATOS DE ACCIDENTES DE TRABAJO, INCIDENTES Y EVENTOS CENTINELA</th>
            </tr>
        </thead>
    </table>

    <h3>3.1 Resumen Estadístico Multianual e Indicadores de Siniestralidad</h3>

    <table>
        <tbody>
            <tr>
                <th class="accent">Indicador / Variable de Siniestralidad</th>
                <th class="accent">Año N-2</th>
                <th class="accent">Año N-1</th>
                <th class="accent">Año Actual</th>
                <th class="accent">Variación %</th>
                <th class="accent">Meta / Ref.</th>
            </tr>
            <tr>
                <td>Promedio anual de trabajadores expuestos</td>
                <td>[0]</td>
                <td>[0]</td>
                <td>[0]</td>
                <td>[0%]</td>
                <td>Nómina real</td>
            </tr>
            <tr>
                <th>Total de horas-hombre trabajadas (HHT)</th>
                <th>[0]</th>
                <th>[0]</th>
                <th>[0]</th>
                <th>[0%]</th>
                <th>Registro RRHH</th>
            </tr>
            <tr>
                <td>N° de incidentes y eventos centinela reportados (Art. 3.14)</td>
                <td>[0]</td>
                <td>[0]</td>
                <td>[0]</td>
                <td>[0%]</td>
                <td>Control prev.</td>
            </tr>
            <tr>
                <th>N° de accidentes de trabajo sin baja laboral (atención primaria)</th>
                <th>[0]</th>
                <th>[0]</th>
                <th>[0]</th>
                <th>[0%]</th>
                <th>Reducción</th>
            </tr>
            <tr>
                <td>N° de accidentes de trabajo con baja laboral (calificados/reportados)</td>
                <td>[0]</td>
                <td>[0]</td>
                <td>[0]</td>
                <td>[0%]</td>
                <td>0 accidentes</td>
            </tr>
            <tr>
                <th>N° de accidentes in itinere / tránsito o actos de servicio (Art. 3.1)</th>
                <th>[0]</th>
                <th>[0]</th>
                <th>[0]</th>
                <th>[0%]</th>
                <th>Seg. vial</th>
            </tr>
            <tr>
                <td>Total de días perdidos por incapacidad temporal (accidentes)</td>
                <td>[0]</td>
                <td>[0]</td>
                <td>[0]</td>
                <td>[0%]</td>
                <td>Reducción</td>
            </tr>
            <tr>
                <th>Índice de Frecuencia (IF = [N° Acc. con baja × 200.000] / HHT)</th>
                <th>[0.00]</th>
                <th>[0.00]</th>
                <th>[0.00]</th>
                <th>[0%]</th>
                <th>Tendencia a 0</th>
            </tr>
            <tr>
                <td>Índice de Gravedad (IG = [Días perdidos × 200.000] / HHT)</td>
                <td>[0.00]</td>
                <td>[0.00]</td>
                <td>[0.00]</td>
                <td>[0%]</td>
                <td>Tendencia a 0</td>
            </tr>
            <tr>
                <th>Tasa de Incidencia (TI = [N° Acc. con baja / N° Trab.] × 100)</th>
                <th>[0.0%]</th>
                <th>[0.0%]</th>
                <th>[0.0%]</th>
                <th>[0%]</th>
                <th>Tendencia a 0</th>
            </tr>
        </tbody>
    </table>

    <h3>3.2 Distribución de Accidentes por Área, Puesto, Agente Causal y Tipo de Lesión</h3>

    <table>
        <tbody>
            <tr>
                <th class="accent">Área / Proceso</th>
                <th class="accent">Puesto / GES</th>
                <th class="accent">Agente Material / Causa</th>
                <th class="accent">Naturaleza Lesión / Región Anatómica</th>
                <th class="accent">Días Baja</th>
                <th class="accent">Estado IESS</th>
            </tr>
            <tr>
                <td>[Ej. Producción]</td>
                <td>[Operador Máq.]</td>
                <td>[Atrapamiento / Corte]</td>
                <td>[Herida mano derecha]</td>
                <td>[5]</td>
                <td>[Calificado]</td>
            </tr>
            <tr>
                <th>[Ej. Bodega]</th>
                <th>[Estibador]</th>
                <th>[Sobreesfuerzo / Carga]</th>
                <th>[Lumbalgia aguda]</th>
                <th>[3]</th>
                <th>[En trámite]</th>
            </tr>
            <tr>
                <td>[Área 3]</td>
                <td>[Puesto]</td>
                <td>[Agente]</td>
                <td>[Lesión]</td>
                <td>[0]</td>
                <td>[Estado]</td>
            </tr>
            <tr>
                <th>TOTAL / RESUMEN</th>
                <th>—</th>
                <th>—</th>
                <th>—</th>
                <th>[Total]</th>
                <th>—</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">4. REVISIÓN DE DATOS DE ENFERMEDADES PROFESIONALES Y RELACIONADAS CON EL TRABAJO</th>
            </tr>
        </thead>
    </table>

    <p class="note">
        <b>Nota de Confidencialidad (Art. 45 AM 00004-2026):</b> En cumplimiento de la protección de datos personales de salud, este informe consolida los casos de forma anonimizada por código de caso, Grupo de Exposición Similar (GES) y diagnóstico CIE-10, sin exponer identidades nominales en copias administrativas.
    </p>

    <h3>4.1 Consolidado de Patologías Ocupacionales, Presuntas y Relacionadas con el Trabajo</h3>

    <table>
        <tbody>
            <tr>
                <th class="accent">Cód. Caso</th>
                <th class="accent">Área / Puesto (GES)</th>
                <th class="accent">Factor de Riesgo / Agente Etiológico</th>
                <th class="accent">Diagnóstico CIE-10</th>
                <th class="accent">Clasificación (Art. 3.8-3.9)</th>
                <th class="accent">Dictamen IESS / Estado</th>
                <th class="accent">Reinserción / Restricción</th>
            </tr>
            <tr>
                <td>EP-01</td>
                <td>[Ej. Metalmecánica]</td>
                <td>[Ruido &gt; 85 dBA]</td>
                <td>[H83.3 Hipoacusia]</td>
                <td>[Enf. Profesional]</td>
                <td>[Calificada]</td>
                <td>[Reubicación]</td>
            </tr>
            <tr>
                <th>EP-02</th>
                <th>[Ej. Empaque]</th>
                <th>[Mov. Repetitivos]</th>
                <th>[G56.0 Túnel Carpiano]</th>
                <th>[Presunta EP]</th>
                <th>[En estudio]</th>
                <th>[Adaptación]</th>
            </tr>
            <tr>
                <td>ERT-01</td>
                <td>[Ej. Administración]</td>
                <td>[Carga mental / Postura]</td>
                <td>[M54.5 Lumbago]</td>
                <td>[Relacionada Trab.]</td>
                <td>[No aplica]</td>
                <td>[Pausas/Erg.]</td>
            </tr>
            <tr>
                <th>TOTAL</th>
                <th>[N° GES afectados]</th>
                <th>—</th>
                <th>[N° Patologías]</th>
                <th>—</th>
                <th>—</th>
                <th>—</th>
            </tr>
        </tbody>
    </table>

    <h3>4.2 Análisis de Hallazgos Clínicos Tempranos y Ausentismo por Morbilidad Relacionada</h3>

    <table>
        <tbody>
            <tr>
                <th class="accent">Sistema / Grupo Patológico (CIE-10)</th>
                <th class="accent">Agente Ocupacional Asociado</th>
                <th class="accent">N° Trabajadores con Hallazgos</th>
                <th class="accent">Días Reposo (Art. 38)</th>
                <th class="accent">Acción Preventiva / PMEE Requerido</th>
            </tr>
            <tr>
                <td>Trastornos musculoesqueléticos (M00-M99)</td>
                <td>Ergonómico (cargas, posturas)</td>
                <td>[0]</td>
                <td>[0]</td>
                <td>PMEE Ergonómico / Pausas activas</td>
            </tr>
            <tr>
                <th>Alteraciones auditivas (H60-H95)</th>
                <th>Físico (ruido industrial)</th>
                <th>[0]</th>
                <th>[0]</th>
                <th>PMEE Conservación Auditiva</th>
            </tr>
            <tr>
                <td>Patologías respiratorias (J00-J99)</td>
                <td>Químico / Polvos / Vapores</td>
                <td>[0]</td>
                <td>[0]</td>
                <td>PMEE Vigilancia Respiratoria</td>
            </tr>
            <tr>
                <th>Dermatosis ocupacionales (L00-L99)</th>
                <th>Químico / Biológico</th>
                <th>[0]</th>
                <th>[0]</th>
                <th>Control EPP / Sustitución química</th>
            </tr>
            <tr>
                <td>Trastornos mentales y del comportamiento (F00-F99)</td>
                <td>Psicosocial / Estrés laboral</td>
                <td>[0]</td>
                <td>[0]</td>
                <td>Programa Salud Mental (Art. 35)</td>
            </tr>
            <tr>
                <th>TOTAL CONSOLIDADO</th>
                <th>—</th>
                <th>[0]</th>
                <th>[0]</th>
                <th>—</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">5. ANÁLISIS CRÍTICO DE BRECHAS, CAUSALIDAD Y PRIORIZACIÓN PARA EL PLAN ANUAL</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>5.1 Brechas en el Subregistro o Calidad del Dato:</th>
                <td>[Detallar si existen accidentes no reportados al IESS dentro de los 10 días reglamentarios, falta de investigación de incidentes/eventos centinela, ausencia de mediciones higiénicas históricas o historias clínicas incompletas de periodos previos].</td>
            </tr>
            <tr>
                <th>5.2 Procesos Críticos y Grupos de Exposición Prioritarios (GES):</th>
                <td>[Enumerar las áreas, puestos de trabajo y agentes etiológicos que concentran la mayor frecuencia/gravedad de accidentes y manifestaciones tempranas de enfermedad profesional].</td>
            </tr>
            <tr>
                <th>5.3 Recomendaciones Directas para el Plan Anual de Salud (Art. 28):</th>
                <td>1. Actualizar la Matriz IPER (Comp. 2.1.a) y la Matriz de Exámenes Ocupacionales (Comp. 2.2.a) en los puestos críticos.<br>2. Implementar/ajustar los Programas de Monitoreo Epidemiológico Especializado (PMEE) en los GES identificados.<br>3. Reforzar la jerarquía de controles (eliminación, sustitución, ingeniería) en coordinación con el Técnico SST (Comp. 4.a).<br>4. Dar seguimiento mediante el programa 'Gestor de Casos' (Art. 40) a trabajadores con restricciones o en proceso de calificación.</td>
            </tr>
            <tr>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">6. FIRMAS DE ELABORACIÓN, REVISIÓN Y APROBACIÓN</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">ELABORADO POR (Líder Comp. 1.e)</th>
                <th class="accent">CO-ELABORADO / APOYO TÉCNICO</th>
                <th class="accent">CONOCIMIENTO Y APROBACIÓN</th>
            </tr>
            <tr>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Médico Ocupacional / Especialista SISAT</p>
                    </div>
                    Nombre: [Nombre Completo]<br>Reg. SENESCYT / ACESS: [Número]
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Técnico / Monitor de Seguridad e Higiene</p>
                    </div>
                    Nombre: [Nombre Completo]<br>Reg. Profesional: [Número]
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Representante Legal / Gerencia</p>
                    </div>
                    Nombre: [Nombre Completo]<br>C.I. / Cargo: [Detalle]
                </td>
            </tr>
        </tbody>
    </table>
</body>

</html>
