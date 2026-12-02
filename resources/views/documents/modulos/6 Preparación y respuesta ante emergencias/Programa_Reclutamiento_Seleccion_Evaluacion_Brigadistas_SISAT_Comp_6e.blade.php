<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PROGRAMA DE RECLUTAMIENTO, SELECCIÓN, CONFORMACIÓN, ENTRENAMIENTO Y EVALUACIÓN DE BRIGADISTAS</title>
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
                    <p style="text-align: center; font-weight: bold;">PROGRAMA DE RECLUTAMIENTO, SELECCIÓN, CONFORMACIÓN, ENTRENAMIENTO Y EVALUACIÓN DE BRIGADISTAS</p>
                </td>
                <th style="width: 25%;">CÓDIGO: SISAT-PRG-6e<br>VERSIÓN: 01</th>
            </tr>
            <tr>
                <th>FECHA: [DD/MM/AAAA]<br>Base Legal: Acuerdo Ministerial Nro. 00004-2026 | Tabla 1 (Art. 15) Componente 6.e | Tabla 2 (Art. 16) | Art. 28.6 y Art. 42</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">1. IDENTIFICACIÓN DEL CENTRO DE TRABAJO Y APLICABILIDAD NORMATIVA</th>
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
                <th>Centro de Trabajo / Sede:</th>
                <td>[Matriz / Sucursal / Planta]</td>
                <th>Actividad Económica:</th>
                <td>[CIIU / Descripción]</td>
            </tr>
            <tr>
                <th>Categoría SISAT (Tablas 3 y 4):</th>
                <td>[ ] Cat. I [ ] Cat. II [ ] Cat. III [ ] Cat. IV [ ] Cat. V</td>
                <th>Nivel de Riesgo Laboral:</th>
                <td>[ ] Medio [ ] Alto</td>
            </tr>
            <tr>
                <th>Total Trabajadores Activos:</th>
                <td>[N° Total] (Hombres: [N°] | Mujeres: [N°])</td>
                <th>N° Brigadistas Requeridos:</th>
                <td>[N°] (Mín. 10% - 20% nómina / turnos)</td>
            </tr>
            <tr>
                <th>Técnico / Monitor SST Líder:</th>
                <td>[Nombre, Título y Reg. SENESCYT]</td>
                <th>Médico Ocupacional Responsable:</th>
                <td>[Nombre, Reg. SENESCYT y ACESS]</td>
            </tr>
            <tr>
                <th>Psicólogo / Apoyo Salud Mental:</th>
                <td>[Nombre y Reg. ACESS / Derivación SNS]</td>
                <th>Periodo de Vigencia:</th>
                <td>Enero – Diciembre [Año]</td>
            </tr>
        </tbody>
    </table>

    <p class="note">
        Nota de Aplicabilidad (Tabla 2 - Art. 16 AM 00004-2026): Obligatorio para Categorías II, III, IV y V, así como para empresas de &lt;50 trabajadores calificadas en Nivel de Riesgo Alto.
    </p>

    <table>
        <thead>
            <tr>
                <th class="accent">2. OBJETIVO, ALCANCE Y ESTRUCTURA DE BRIGADAS ESPECIALIZADAS</th>
            </tr>
        </thead>
    </table>

    <p>
        2.1 Objetivo General: Establecer los criterios técnicos, clínicos y psicológicos para el reclutamiento, selección, conformación, entrenamiento continuo y evaluación integral de las brigadas de emergencia del centro de trabajo, garantizando una respuesta especializada eficaz, segura y oportuna ante emergencias, urgencias médicas o contingencias mayores.
    </p>

    <p>
        2.2 Alcance: Aplica a todos los trabajadores postulantes e integrantes activos de las brigadas de emergencia en todas las áreas, turnos rotativos y centros operativos de la empresa.
    </p>

    <table>
        <tbody>
            <tr>
                <th class="accent">Brigada Especializada</th>
                <th class="accent">Misión Operativa y Respuesta Especializada</th>
                <th class="accent">N° Integrantes</th>
                <th class="accent">Líder / Coordinador Asignado</th>
            </tr>
            <tr>
                <th>1. Primeros Auxilios y Atención Prehospitalaria</th>
                <td>Estabilización inicial de víctimas, soporte vital básico (SVB/RCP), control de hemorragias, inmovilización, triaje START y soporte al traslado médico (MEDEVAC).</td>
                <td>[N°]</td>
                <td>[Nombre / Cargo]</td>
            </tr>
            <tr>
                <th>2. Prevención y Combate contra Incendios</th>
                <td>Detección temprana, control inicial de conatos de incendio con extintores portátiles y gabinetes, corte de suministros energéticos y apoyo a Bomberos.</td>
                <td>[N°]</td>
                <td>[Nombre / Cargo]</td>
            </tr>
            <tr>
                <th>3. Evacuación, Búsqueda y Rescate</th>
                <td>Guía de evacuación ordenada por rutas seguras, verificación de áreas, conteo en puntos de encuentro y asistencia prioritaria a grupos vulnerables (Art. 28.4).</td>
                <td>[N°]</td>
                <td>[Nombre / Cargo]</td>
            </tr>
            <tr>
                <th>4. Materiales Peligrosos / Contingencias Específicas</th>
                <td>Contención primaria de derrames químicos/biológicos, aislamiento de zona, uso de kits antiderrames y descontaminación inicial según riesgo del centro.</td>
                <td>[N°]</td>
                <td>[Nombre / Cargo]</td>
            </tr>
            <tr>
                <th>5. Apoyo Psicosocial y Primeros Auxilios Psicológicos (PAP)</th>
                <td>Contención emocional inmediata en crisis, acompañamiento a afectados y derivación al equipo médico/psicológico conforme al Art. 35 y Art. 42.4.</td>
                <td>[N°]</td>
                <td>[Nombre / Cargo]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">3. FASES DE RECLUTAMIENTO, SELECCIÓN Y CONFORMACIÓN DE BRIGADISTAS</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Fase del Proceso</th>
                <th class="accent">Criterios de Evaluación y Requisitos Mínimos</th>
                <th class="accent">Responsable</th>
                <th class="accent">Evidencia / Registro</th>
            </tr>
            <tr>
                <th>Fase 1: Convocatoria y Reclutamiento</th>
                <td>Convocatoria abierta y voluntaria (o por perfil de puesto clave) con cobertura proporcional en todos los turnos y áreas operativas/administrativas. Antigüedad mínima sugerida: 3 meses.</td>
                <td>Técnico SST / Talento Humano</td>
                <td>Convocatoria interna y lista de postulantes</td>
            </tr>
            <tr>
                <th>Fase 2: Selección Técnica y Conductual</th>
                <td>Entrevista de motivación, liderazgo, trabajo en equipo, disciplina operativa, disponibilidad para entrenamientos y conocimiento de las instalaciones.</td>
                <td>Técnico SST / Jefe de Brigada</td>
                <td>Matriz de selección técnica</td>
            </tr>
            <tr>
                <th>Fase 3: Evaluación Médica de Aptitud</th>
                <td>Examen clínico integral, valoración osteomuscular, cardiovascular (toma de TA, FC, EKG según edad/riesgo), respiratoria y agudeza visual/auditiva. Descarte de patologías que pongan en riesgo al brigadista bajo esfuerzo extremo.</td>
                <td>Médico Ocupacional (SISAT)</td>
                <td>Certificado de Aptitud Médica de Brigadista (Art. 32.7)</td>
            </tr>
            <tr>
                <th>Fase 4: Evaluación Psicológica de Aptitud</th>
                <td>Tamizaje psicométrico y entrevista clínica para evaluar tolerancia al estrés agudo, estabilidad emocional, control de impulsos, toma de decisiones bajo presión y ausencia de fobias incapacitantes.</td>
                <td>Psicólogo Ocupacional / Médico SISAT</td>
                <td>Informe / Ficha de Aptitud Psicológica (Art. 45)</td>
            </tr>
            <tr>
                <th>Fase 5: Conformación y Juramentación</th>
                <td>Designación oficial mediante acta, entrega de distintivos (chalecos, cascos, brazaletes, credenciales), difusión del directorio de brigadistas y socialización al personal.</td>
                <td>Representante Legal / Comité SST</td>
                <td>Acta de Conformación de Brigadas</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">4. PLAN ANUAL DE ENTRENAMIENTO ESPECIALIZADO Y EVALUACIÓN CONTINUA</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Módulo / Temática Especializada</th>
                <th class="accent">Brigada Objetivo</th>
                <th class="accent">Horas</th>
                <th class="accent">Modalidad</th>
                <th class="accent">Trimestre</th>
                <th class="accent">Criterio Aprobación</th>
            </tr>
            <tr>
                <th>M1. Sistema de Comando de Incidentes (SCI) y Plan de Emergencia</th>
                <td>Todas las Brigadas</td>
                <td>4 h</td>
                <td>Teórico-Práctico</td>
                <td>Trim. I</td>
                <td>Nota &gt;= 80% + Práctica</td>
            </tr>
            <tr>
                <th>M2. Soporte Vital Básico (SVB/RCP), DEA y Control de Hemorragias</th>
                <td>Primeros Auxilios / Todas</td>
                <td>8 h</td>
                <td>Taller Práctico</td>
                <td>Trim. I</td>
                <td>Evaluación destreza 100%</td>
            </tr>
            <tr>
                <th>M3. Atención Prehospitalaria, Inmovilización, Camillaje y Triaje START</th>
                <td>Primeros Auxilios</td>
                <td>8 h</td>
                <td>Taller Práctico</td>
                <td>Trim. II</td>
                <td>Simulación clínica &gt;= 85%</td>
            </tr>
            <tr>
                <th>M4. Prevención, Química del Fuego y Combate Avanzado de Incendios</th>
                <td>Contra Incendios</td>
                <td>8 h</td>
                <td>Campo de Fuego</td>
                <td>Trim. II</td>
                <td>Maniobra aprobada 100%</td>
            </tr>
            <tr>
                <th>M5. Técnicas de Evacuación, Búsqueda, Rescate y Atención a Vulnerables</th>
                <td>Evacuación y Rescate</td>
                <td>6 h</td>
                <td>Práctico en Sitio</td>
                <td>Trim. III</td>
                <td>Tiempo y protocolo &gt;= 85%</td>
            </tr>
            <tr>
                <th>M6. Primeros Auxilios Psicológicos (PAP) e Intervención en Crisis (Art. 42.4)</th>
                <td>Apoyo PAP / Todas</td>
                <td>4 h</td>
                <td>Taller Vivencial</td>
                <td>Trim. III</td>
                <td>Role-play aprobado &gt;= 80%</td>
            </tr>
            <tr>
                <th>M7. Manejo de Materiales Peligrosos (MATPEL) y Descontaminación</th>
                <td>MATPEL / Específica</td>
                <td>6 h</td>
                <td>Teórico-Práctico</td>
                <td>Trim. IV</td>
                <td>Protocolo PPE &gt;= 85%</td>
            </tr>
            <tr>
                <th>M8. Reevaluación Anual Integral (Técnica, Médica y Psicológica) + Simulacro</th>
                <td>Todas las Brigadas</td>
                <td>8 h</td>
                <td>Evaluación Integral</td>
                <td>Trim. IV</td>
                <td>Aptitud Vigente + Simulacro</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">5. ANEXO OPERATIVO: FICHA MAESTRA DE CONFORMACIÓN Y APTITUD DE BRIGADISTAS</th>
            </tr>
        </thead>
    </table>

    <p class="note">
        Confidencialidad Clínica (Art. 45 AM 00004-2026): En esta matriz administrativa se registra únicamente el resultado de APTITUD (Apto / Apto con Restricción / No Apto) sin revelar diagnósticos médicos ni psicológicos.
    </p>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent">N°</th>
                <th class="accent">Apellidos y Nombres</th>
                <th class="accent">Cédula</th>
                <th class="accent">Área / Turno</th>
                <th class="accent">Brigada Asignada</th>
                <th class="accent">Eval. Técnica (Nota %)</th>
                <th class="accent">Aptitud Médica (Médico)</th>
                <th class="accent">Aptitud Psicológica</th>
                <th class="accent">Estado Final / Vigencia</th>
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
            </tr>
            <tr>
                <td>08</td>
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
                <th class="accent">6. INDICADORES DE GESTIÓN (KPIs) Y FIRMAS DE APROBACIÓN</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Indicador de Gestión</th>
                <th class="accent">Fórmula de Cálculo</th>
                <th class="accent">Meta Anual</th>
                <th class="accent">Frecuencia</th>
            </tr>
            <tr>
                <th>Cobertura de Brigadistas Activos</th>
                <td>(N° Brigadistas Aptos Activos / N° Brigadistas Requeridos según Riesgo) × 100</td>
                <td>&gt;= 100%</td>
                <td>Trimestral</td>
            </tr>
            <tr>
                <th>Evaluación Médica y Psicológica</th>
                <td>(N° Brigadistas con Aptitud Médica y Psicológica Vigente / Total Brigadistas) × 100</td>
                <td>100%</td>
                <td>Anual / Ingreso</td>
            </tr>
            <tr>
                <th>Cumplimiento Entrenamiento Especializado</th>
                <td>(N° Horas Ejecutadas / N° Horas Planificadas por Módulo) × 100</td>
                <td>&gt;= 95%</td>
                <td>Trimestral</td>
            </tr>
            <tr>
                <th>Eficacia Práctica en Simulacros</th>
                <td>(N° Brigadistas que Aprobaron Desempeño en Simulacro / Total Evaluados) × 100</td>
                <td>&gt;= 90%</td>
                <td>Anual</td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Elaborado por:<br>Técnico / Monitor SST</th>
                <th>Evaluación Médica:<br>Médico Ocupacional</th>
                <th>Evaluación Psicológica:<br>Psicólogo / Salud Mental</th>
                <th>Aprobado por:<br>Representante Legal</th>
            </tr>
            <tr>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Firma y Registro SENESCYT</p>
                    </div>
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Firma y Sello ACESS</p>
                    </div>
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Firma y Sello ACESS</p>
                    </div>
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Firma y Sello Empresa</p>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
</body>

</html>
