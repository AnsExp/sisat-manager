<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FORMATO DE EVALUACIÓN Y SEGUIMIENTO DE MEDIDAS DE PROMOCIÓN DE LA SALUD Y PREVENCIÓN DE ENFERMEDADES</title>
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
                    <p style="text-align: center; font-weight: bold;">FORMATO DE EVALUACIÓN Y SEGUIMIENTO DE MEDIDAS DE PROMOCIÓN DE LA SALUD Y PREVENCIÓN DE ENFERMEDADES</p>
                </td>
                <th style="width: 25%;">Código: SISAT-FOR-2.3d-01<br>Versión / Fecha: V1.0 / [DD/MM/2026]</th>
            </tr>
            <tr>
                <th>Base Legal: Acuerdo Ministerial Nro. 00004-2026 (MSP) | Art. 4, Art. 11.3, Art. 11.8, Art. 15 (Tabla 1 - Comp. 2.3.d), Art. 16 (Tabla 2)<br>Aplicabilidad: Cat. I, II, III, IV y V</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">1. DATOS GENERALES DEL CENTRO DE TRABAJO Y ARTICULACIÓN DE ROLES (TABLA 1 Y 2)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Razón Social / Institución:</th>
                <td>[Nombre de la Empresa]</td>
                <th>RUC:</th>
                <td>[Número de RUC]</td>
            </tr>
            <tr>
                <th>Centro de Trabajo / Sede:</th>
                <td>[Dirección / Planta / Agencia]</td>
                <th>Nómina Total Trabajadores:</th>
                <td>[N° Total] (Hombres: [ ] / Mujeres: [ ])</td>
            </tr>
            <tr>
                <th>Categoría SISAT (Art. 16):</th>
                <td>[ ] Cat. I (1-24) [ ] Cat. II (25-49) [ ] Cat. III (50-99) [ ] Cat. IV (100-199) [ ] Cat. V (&gt;=200)</td>
                <th>Periodo Evaluado:</th>
                <td>[Trimestre / Semestre / Año 2026]</td>
            </tr>
            <tr>
                <th>Líder Responsable (Tabla 1):</th>
                <td>Profesionales de la Salud del SISAT (Médico / Enfermería / Psicología)</td>
                <th>Personal de Apoyo (Tabla 1):</th>
                <td>Monitor o Técnico de Seguridad e Higiene del Trabajo</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">2. CRITERIOS DE EVALUACIÓN DE EFICACIA E IMPACTO DE LAS MEDIDAS IMPLEMENTADAS</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>ALTA EFICACIA (85% - 100%)</th>
                <th>EFICACIA MEDIA (60% - 84%)</th>
                <th>BAJA EFICACIA (&lt; 60%)</th>
                <th>NO EJECUTADO / PENDIENTE (0%)</th>
            </tr>
            <tr>
                <td>Cobertura &gt;=85% de la población objetivo; cumple cronograma y evidencia reducción o control del riesgo/morbilidad.</td>
                <td>Ejecución parcial (60-84%) o adherencia moderada; requiere refuerzo educativo, operativo o seguimiento trimestral.</td>
                <td>Cobertura &lt;60%, retrasos críticos o sin impacto verificable en indicadores de salud; requiere rediseño inmediato.</td>
                <td>Medida planificada en el Plan Anual (Art. 28) aún no iniciada o reprogramada por causas justificadas.</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">3. MATRIZ DE EVALUACIÓN Y SEGUIMIENTO DE MEDIDAS DE PROMOCIÓN Y PREVENCIÓN (COMP. 2.3.d)</th>
            </tr>
        </thead>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent">N°</th>
                <th class="accent">Eje / Comp. SISAT</th>
                <th class="accent">Medida de Promoción o Prevención Implementada</th>
                <th class="accent">Población Objetivo / GES</th>
                <th class="accent">Meta Planif.</th>
                <th class="accent">Ejecutado</th>
                <th class="accent">% Cobert.</th>
                <th class="accent">Resultado / Impacto Verificado en Salud</th>
                <th class="accent">Nivel de Eficacia</th>
                <th class="accent">Evidencia Auditable (Archivo SISAT)</th>
            </tr>
            <tr>
                <th>01</th>
                <td>Prevención Riesgos Laborales<br>(Comp. 3.a / 3.b)</td>
                <td>[Ej. Charlas de higiene postural y pausas activas en puestos administrativos/operativos]</td>
                <td>[Ej. GES Ergonómico - 45 trab.]</td>
                <td>[45]</td>
                <td>[42]</td>
                <th>[93.3%]</th>
                <td>[Reducción del 20% en consultas por lumbalgia/cervicalgia respecto al trimestre anterior]</td>
                <td>[Alta Eficacia]</td>
                <td>[Registros de asistencia, evaluaciones y fotos]</td>
            </tr>
            <tr>
                <th>02</th>
                <td>Vigilancia Médica Preventiva<br>(Comp. 2.2.d / Art. 32)</td>
                <td>[Ej. Ejecución de evaluaciones médicas periódicas anuales y entrega de certificados]</td>
                <td>[Ej. Plantilla Total - 65 trab.]</td>
                <td>[65]</td>
                <td>[65]</td>
                <th>[100%]</th>
                <td>[100% trabajadores con aptitud vigente; 3 casos derivados a control de especialidad]</td>
                <td>[Alta Eficacia]</td>
                <td>[Certificados de Salud Art. 32.7]</td>
            </tr>
            <tr>
                <th>03</th>
                <td>Inmunizaciones Ocupacionales<br>(Comp. 8.a / Art. 33.2)</td>
                <td>[Ej. Campaña de vacunación contra Tétanos, Hepatitis B e Influenza coordinada con MSP]</td>
                <td>[Ej. Personal operativo expuesto - 30]</td>
                <td>[30]</td>
                <td>[24]</td>
                <th>[80.0%]</th>
                <td>[6 trabajadores pendientes de 2da dosis programada para próximo mes]</td>
                <td>[Eficacia Media]</td>
                <td>[Matriz y carnets de vacunación MSP]</td>
            </tr>
            <tr>
                <th>04</th>
                <td>Salud Mental y Psicosocial<br>(Comp. 8.d / Art. 35)</td>
                <td>[Ej. Taller de Primeros Auxilios Psicológicos (PAP) y manejo de estrés laboral]</td>
                <td>[Ej. Toda la empresa - 65 trab.]</td>
                <td>[65]</td>
                <td>[58]</td>
                <th>[89.2%]</th>
                <td>[100% brigadistas capacitados en PAP; 2 tamizajes positivos en seguimiento]</td>
                <td>[Alta Eficacia]</td>
                <td>[Actas de capacitación PAP Art. 42.4]</td>
            </tr>
            <tr>
                <th>05</th>
                <td>Grupos Prioritarios y Vulnerables<br>(Comp. 2.3.e / Art. 120 LOS)</td>
                <td>[Ej. Adecuación de puestos y seguimiento mensual a embarazadas, lactancia y discapacidad]</td>
                <td>[Ej. 4 trabajadoras en gestación/lactancia]</td>
                <td>[4]</td>
                <td>[4]</td>
                <th>[100%]</th>
                <td>[0 complicaciones obstétricas ni accidentes; cumplimiento 100% permiso lactancia]</td>
                <td>[Alta Eficacia]</td>
                <td>[Fichas individuales de seguimiento]</td>
            </tr>
            <tr>
                <th>06</th>
                <td>Salud General / Crónicas<br>(Comp. 8.b / 8.c)</td>
                <td>[Ej. Tamizaje metabólico, control de hipertensión arterial y nutrición saludable en comedor]</td>
                <td>[Ej. Trabajadores con IMC &gt;30 o HTA]</td>
                <td>[12]</td>
                <td>[10]</td>
                <th>[83.3%]</th>
                <td>[8 de 10 trabajadores alcanzaron control tensional óptimo en control trimestral]</td>
                <td>[Eficacia Media]</td>
                <td>[Historias clínicas y actas comedor]</td>
            </tr>
            <tr>
                <th>07</th>
                <td>[Eje / Componente]</td>
                <td>[Describir medida preventiva o promocional]</td>
                <td>[GES / Área]</td>
                <td>[ ]</td>
                <td>[ ]</td>
                <th>[ % ]</th>
                <td>[Describir resultado cuantitativo/cualitativo]</td>
                <td>[ ]</td>
                <td>[Documento de respaldo]</td>
            </tr>
            <tr>
                <th>08</th>
                <td>[Eje / Componente]</td>
                <td>[Describir medida preventiva o promocional]</td>
                <td>[GES / Área]</td>
                <td>[ ]</td>
                <td>[ ]</td>
                <th>[ % ]</th>
                <td>[Describir resultado cuantitativo/cualitativo]</td>
                <td>[ ]</td>
                <td>[Documento de respaldo]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">4. PLAN DE REFUERZO, ACCIONES CORRECTIVAS Y MEJORA CONTINUA (ART. 46 / COMP. 10.a)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">N°</th>
                <th class="accent">Brecha o Desviación Identificada (Eficacia Media / Baja)</th>
                <th class="accent">Acción Correctiva / Medida de Refuerzo Definida</th>
                <th class="accent">Responsable (Salud / SST)</th>
                <th class="accent">Fecha Límite</th>
                <th class="accent">Verificación de Cierre</th>
            </tr>
            <tr>
                <td>01</td>
                <td>[Ej. Cobertura del 80% en esquema de inmunización Hepatitis B por rotación de turnos]</td>
                <td>[Programar jornada extraordinaria de vacunación en turno nocturno en coordinación con distrito MSP]</td>
                <td>[Médico Ocupacional / Enfermería]</td>
                <td>[DD/MM/2026]</td>
                <td>[ ] Cumplido [ ] En proceso</td>
            </tr>
            <tr>
                <td>02</td>
                <td>[Describir brecha detectada]</td>
                <td>[Describir acción preventiva o de mejora]</td>
                <td>[Responsable]</td>
                <td>[DD/MM/2026]</td>
                <td>[ ] Cumplido [ ] En proceso</td>
            </tr>
            <tr>
                <td>03</td>
                <td>[Describir brecha detectada]</td>
                <td>[Describir acción preventiva o de mejora]</td>
                <td>[Responsable]</td>
                <td>[DD/MM/2026]</td>
                <td>[ ] Cumplido [ ] En proceso</td>
            </tr>
        </tbody>
    </table>

    <p class="note">
        Nota de Confidencialidad (Art. 45 AM 00004-2026): Los resultados consolidados en este formato se presentan de forma estadísticamente anonimizada. Los registros nominales y diagnósticos clínicos individuales permanecen bajo custodia exclusiva de los Profesionales de la Salud del SISAT.
    </p>

    <table>
        <tbody>
            <tr>
                <th>ELABORADO POR (LÍDER COMP. 2.3.d):</th>
                <th>REVISADO POR (APOYO TÉCNICO):</th>
                <th>APROBADO / CONOCIMIENTO EMPLEADOR:</th>
            </tr>
            <tr>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Profesional de la Salud SISAT (Médico / Enfermería)</p>
                    </div>
                    Registro SENESCYT / Habilitación ACESS:
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Monitor o Técnico de Seguridad e Higiene del Trabajo</p>
                    </div>
                    Registro Profesional:
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Representante Legal / Gerencia / Talento Humano</p>
                    </div>
                    Sello y Fecha:
                </td>
            </tr>
            <tr>
                <td>Fecha de suscripción: [DD/MM/2026]</td>
                <td>Fecha de suscripción: [DD/MM/2026]</td>
                <td>Fecha de suscripción: [DD/MM/2026]</td>
            </tr>
        </tbody>
    </table>
</body>

</html>
