<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PROCEDIMIENTO DE INVESTIGACIÓN, REPORTE Y SEGUIMIENTO DE ENFERMEDADES PROFESIONALES Y RELACIONADAS CON EL TRABAJO</title>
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
                    <p style="text-align: center; font-weight: bold;">PROCEDIMIENTO DE INVESTIGACIÓN, REPORTE Y SEGUIMIENTO DE ENFERMEDADES PROFESIONALES Y RELACIONADAS CON EL TRABAJO</p>
                    <p style="text-align: center; font-size: 8pt; color: gray;">SERVICIO INTEGRAL DE SALUD EN EL TRABAJO (SISAT)</p>
                </td>
                <th style="width: 25%;">CÓDIGO: SISAT-PRO-EP-07<br>VERSIÓN: 01 | AÑO: [2026]</th>
            </tr>
            <tr>
                <th>REF. LEGAL: AM 00004-2026<br>Comp. 7.a–d / Art. 40, 41, 45</th>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th>
                    <b>APLICABILIDAD POR CATEGORÍA SISAT (Tabla 2, Art. 16 - Acuerdo Ministerial Nro. 00004-2026):</b> [ ] Cat. I (1-24 trab.): Aplica 7.d | [ ] Cat. II (25-49 trab.): Aplica 7.d | [ ] Cat. III (50-99 trab. / Alto Riesgo): Aplica 7.b, 7.c, 7.d | [ ] Cat. IV (100-199 trab.): Aplica 7.a, 7.b, 7.c, 7.d | [ ] Cat. V (200+ trab.): Aplica 7.a, 7.b, 7.c, 7.d
                </th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">1. OBJETIVO Y ALCANCE</th>
            </tr>
        </thead>
    </table>

    <p>
        Establecer la metodología técnica, clínica, higiénica y administrativa para la detección oportuna, investigación etiológica, reporte obligatorio y seguimiento integral de presuntas enfermedades profesionales y enfermedades relacionadas con el trabajo, garantizando la confidencialidad de los datos médicos (Art. 45), la protección de la salud del trabajador y su rehabilitación, recuperación y reinserción laboral mediante el programa 'Gestor de Casos' (Arts. 37 y 40).
    </p>

    <p>
        Aplica a todos los trabajadores, servidores, puestos operativos y administrativos de [Nombre de la Empresa], ajustando el alcance de sus subcomponentes (7.a a 7.d) según la categoría de complejidad del SISAT asignada al centro de trabajo (Tabla 2, Art. 16).
    </p>

    <table>
        <thead>
            <tr>
                <th class="accent">2. DEFINICIONES NORMATIVAS (ARTÍCULO 3 - AM 00004-2026)</th>
            </tr>
        </thead>
    </table>

    <ul>
        <li>
            <b>Enfermedad Profesional (Art. 3.8):</b> Patología médica contraída o daño sufrido como resultado de la exposición a factores de riesgo inherentes a la actividad laboral que el trabajador realiza por cuenta ajena.
        </li>
        <li>
            <b>Enfermedad Relacionada con el Trabajo (Art. 3.9):</b> Enfermedad provocada o agravada por factores del lugar y/o centro de trabajo, incluyendo patologías de origen multifactorial donde intervienen factores laborales y extralaborales.
        </li>
        <li>
            <b>Agente Etiológico (Art. 3.3):</b> Entidad biológica, física o química capaz de causar enfermedad ocupacional.
        </li>
        <li>
            <b>Grupos de Exposición Similar - GES (Art. 3.16):</b> Conjunto de trabajadores que comparten un mismo perfil de exposición hacia un agente o conjunto de agentes en su puesto.
        </li>
        <li>
            <b>Manifestaciones Tempranas (Art. 3.20):</b> Primeras expresiones de alteraciones en la salud (síntomas y/o signos) derivadas de factores de riesgo cuya detección permite intervenciones oportunas antes de convertirse en enfermedad crónica.
        </li>
    </ul>

    <table>
        <thead>
            <tr>
                <th class="accent">3. RESPONSABILIDADES TRANSDISCIPLINARIAS</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Actor / Rol</th>
                <th class="accent">Rol Tabla 1</th>
                <th class="accent">Responsabilidades Específicas</th>
            </tr>
            <tr>
                <th>Profesionales de la Salud (Médico Ocupacional / Esp. Medicina del Trabajo)</th>
                <td>Líder Responsable (7.a, 7.b, 7.c, 7.d)</td>
                <td>
                    <ul>
                        <li>
                            Liderar la investigación clínica, ocupacional y epidemiológica de todo caso sospechoso.<br>• Correlacionar hallazgos clínicos con exposiciones específicas y excluir factores no ocupacionales.<br>• Emitir el informe técnico-médico confidencial, custodiar el expediente (Art. 45) y liderar el programa 'Gestor de Casos' (Art. 40) y la adaptación/reubicación laboral.
                        </li>
                    </ul>
                </td>
            </tr>
            <tr>
                <th>Monitor o Técnico de Seguridad e Higiene del Trabajo</th>
                <th>Personal de Apoyo (7.a, 7.d)</th>
                <td>
                    <ul>
                        <li>
                            Suministrar la Matriz IPER, mediciones de higiene industrial (TLV), historial de uso de EPP y descripción técnica de métodos de trabajo del puesto investigado.<br>• Implementar medidas de control en la fuente, medio o receptor según jerarquía de controles.
                        </li>
                    </ul>
                </td>
            </tr>
            <tr>
                <th>Empleador / Talento Humano</th>
                <td>Soporte Administrativo (Art. 11)</td>
                <td>
                    <ul>
                        <li>
                            Facilitar recursos y tiempo remunerado para evaluaciones médicas, estudios especializados y exámenes complementarios sin costo para el trabajador (Art. 11.11 y 11.14).<br>• Ejecutar las recomendaciones de restricción, adaptación o reubicación laboral respetando la confidencialidad diagnóstica (Art. 32.4 y 32.5).
                        </li>
                    </ul>
                </td>
            </tr>
            <tr>
                <th>Trabajador</th>
                <th>Participante Activo (Art. 12)</th>
                <td>
                    <ul>
                        <li>
                            Reportar oportunamente cualquier signo, síntoma o afectación de salud relacionada con su labor (Art. 12.4).<br>• Informar antecedentes patológicos y cumplir las evaluaciones y restricciones médicas emitidas (Art. 12.3, 12.8, 12.9).
                        </li>
                    </ul>
                </td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">4. DESARROLLO METODOLÓGICO DEL PROCEDIMIENTO (FASES 1 A 6)</th>
            </tr>
        </thead>
    </table>

    <h3>Fase 1: Detección y Notificación de Caso Sospechoso (Manifestación Temprana o Presunta EP)</h3>

    <ul>
        <li>
            <b>Vías de ingreso:</b> Detección en evaluaciones médicas ocupacionales (periódicas o de reintegro), resultados alterados en Programas de Monitoreo Epidemiológico Especializado - PMEE (Art. 41), consulta de morbilidad general o reporte espontáneo del trabajador (Art. 12.4).
        </li>
        <li>
            <b>Apertura de expediente:</b> El Médico Ocupacional registra el caso en la Matriz Confidencial de Presuntas Enfermedades Profesionales (Comp. 9.d) y abre el Anexo 1 dentro de las primeras 48 horas de conocida la sospecha.
        </li>
    </ul>

    <h3>Fase 2: Identificación de GES y Agentes Etiológicos (Componente 7.a - Obligatorio Cat. IV y V)</h3>

    <ul>
        <li>
            <b>Caracterización del puesto:</b> En coordinación con el Técnico SST, se verifica la pertenencia del trabajador a un Grupo de Exposición Similar (GES) y se identifican los agentes etiológicos (físicos, químicos, biológicos, ergonómicos o psicosociales) a los que ha estado expuesto, tiempo de exposición, intensidad/concentración y vías de entrada (Art. 29).
        </li>
    </ul>

    <h3>Fase 3: Análisis Clínico-Ocupacional y Criterios de Causalidad (Componente 7.b - Cat. III, IV y V)</h3>

    <ul>
        <li>
            <b>Evaluación integral:</b> El médico realiza anamnesis ocupacional detallada (historial laboral actual y previo), examen físico dirigido, revisión de paraclínicos/biomarcadores y solicita estudios especializados si se requieren (Art. 11.14).
        </li>
        <li>
            <b>Aplicación de criterios científicos (Art. 41):</b> Para establecer la relación causa-efecto se analizan: fuerza de asociación, secuencia temporal (exposición previa al daño), efecto dosis-respuesta, consistencia, coherencia con el conocimiento científico actual, especificidad de la asociación y criterios higiénicos, epidemiológicos, de laboratorio y médico-legales.
        </li>
    </ul>

    <h3>Fase 4: Exclusión de Factores No Ocupacionales / Extralaborales (Componente 7.c - Cat. III, IV y V)</h3>

    <ul>
        <li>
            <b>Diagnóstico diferencial:</b> Se investigan antecedentes patológicos personales, hereditarios, hábitos de vida, actividades extralaborales, trabajos anteriores o hobbies (Art. 34) para descartar o ponderar causas ajenas al puesto de trabajo actual, diferenciando entre Enfermedad Profesional (Art. 3.8) y Enfermedad Relacionada con el Trabajo (Art. 3.9).
        </li>
    </ul>

    <h3>Fase 5: Reporte Oficial al IESS y Control Ambiental/Operativo (Componente 7.d - Cat. I a V)</h3>

    <ul>
        <li>
            <b>Aviso de Enfermedad Profesional:</b> Confirmada la presunción diagnóstica ocupacional, se elabora el informe técnico-médico y se gestiona el Aviso de Enfermedad Profesional ante el Seguro General de Riesgos del Trabajo del IESS dentro de los plazos legales vigentes (máximo 10 días laborables desde el diagnóstico presuntivo).
        </li>
        <li>
            <b>Intervención en el puesto:</b> El médico comunica al Técnico SST las condiciones de trabajo que afectan la salud (manteniendo reserva del diagnóstico nominal) para ejecutar medidas correctivas inmediatas según jerarquía de controles y vigilar a los demás integrantes del mismo GES.
        </li>
    </ul>

    <h3>Fase 6: Seguimiento 'Gestor de Casos', Rehabilitación y Reinserción Laboral (Arts. 32.4, 32.5, 37 y 40)</h3>

    <ul>
        <li>
            <b>Acompañamiento continuo:</b> Desde el primer día de detección o incapacidad, el médico activa el programa 'Gestor de Casos' (Art. 40), dando seguimiento al tratamiento, evolución clínica y calificación ante el IESS.
        </li>
        <li>
            <b>Aptitud y reubicación:</b> Previo al retorno laboral se ejecuta la Evaluación Médica de Reintegro (Art. 32.3). Si existe restricción temporal o permanente, se emite el Certificado de Salud en el Trabajo con las recomendaciones de adaptación de tareas (sin revelar diagnóstico) garantizando la estabilidad laboral (Art. 32.4). De determinarse 'No Apto', se gestiona la reubicación interna o el trámite conforme a seguridad social (Art. 32.5).
        </li>
    </ul>

    <table>
        <thead>
            <tr>
                <th class="accent">5. CUSTODIA Y CONFIDENCIALIDAD DE LA INFORMACIÓN (ARTÍCULO 45)</th>
            </tr>
        </thead>
    </table>

    <p>
        Toda historia clínica, estudio especializado e informe de investigación etiológica tiene carácter estrictamente confidencial y reposará bajo custodia exclusiva del Médico Ocupacional que dirige el SISAT (Art. 45). Ningún diagnóstico individual podrá ser entregado a Talento Humano, jefaturas o terceros sin consentimiento informado expreso del trabajador o requerimiento judicial. Para fines de gestión administrativa e inspecciones de control, se entregará únicamente el Certificado de Salud en el Trabajo (Art. 32.7) y datos estadísticos debidamente anonimizados (Art. 44.3).
    </p>

    <table>
        <tbody>
            <tr>
                <th>ELABORADO POR:</th>
                <th>REVISADO POR:</th>
                <th>APROBADO POR:</th>
            </tr>
            <tr>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Médico Ocupacional / Dir. SISAT</p>
                    </div>
                    Reg. SENESCYT / Habilitación ACESS
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Técnico / Monitor de SST</p>
                    </div>
                    Reg. Profesional SST
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Representante Legal / Empleador</p>
                    </div>
                    Sello Institucional
                </td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">ANEXO 1: FICHA DE INVESTIGACIÓN ETIOLÓGICA Y SEGUIMIENTO DE ENFERMEDAD PROFESIONAL (COMP. 7.a - 7.d)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent" colspan="4">1. IDENTIFICACIÓN DEL CASO Y DEL TRABAJADOR (USO MÉDICO CONFIDENCIAL - ART. 45)</th>
            </tr>
            <tr>
                <th>Código de Caso:</th>
                <td>[EP-2026-___]</td>
                <th>Fecha Detección / Apertura:</th>
                <td>[DD/MM/AAAA]</td>
            </tr>
            <tr>
                <th>Apellidos y Nombres:</th>
                <td>[Nombre completo del trabajador]</td>
                <th>Cédula / Edad / Sexo:</th>
                <td>[C.I.] | [__ años] | [M/F]</td>
            </tr>
            <tr>
                <th>Puesto de Trabajo Actual:</th>
                <td>[Cargo específico]</td>
                <th>Área / Antigüedad Puesto:</th>
                <td>[Área] | [__ años __ meses]</td>
            </tr>
            <tr>
                <th>Grupo Exposición (GES):</th>
                <td>[Código/Nombre GES - Comp. 7.a]</td>
                <th>Vía de Ingreso al Estudio:</th>
                <td>[ ] Periódico [ ] PMEE [ ] Consulta</td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent" colspan="2">2. ANÁLISIS DE EXPOSICIÓN OCUPACIONAL Y CORRELACIÓN CLÍNICA (COMP. 7.a y 7.b)</th>
            </tr>
            <tr>
                <th>Agente(s) Etiológico(s) Identificado(s) (Art. 3.3):</th>
                <td>[ ] Físico [ ] Químico [ ] Biológico [ ] Ergonómico [ ] Psicosocial<br>Detalle específico del agente, tarea y tiempo de exposición diaria:</td>
            </tr>
            <tr>
                <th>Mediciones Higiénicas / Nivel de Exposición (TLV):</th>
                <td>[Resultados de dosimetría, monitoreo ambiental, evaluación ergonómica/psicosocial y EPP utilizado]</td>
            </tr>
            <tr>
                <th>Cuadro Clínico y Diagnóstico Presuntivo (CIE-10):</th>
                <td>[Síntomas, signos, fecha de inicio de síntomas, examen físico y código CIE-10 presuntivo]</td>
            </tr>
            <tr>
                <th>Exámenes Paraclínicos / Estudios Especializados:</th>
                <td>[Audiometría, espirometría, laboratorio toxicológico, imagenología, interconsultas especialistas]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent" colspan="2">3. EXCLUSIÓN DE FACTORES EXTRALABORALES Y CRITERIOS DE CAUSALIDAD (COMP. 7.c y ART. 41)</th>
            </tr>
            <tr>
                <th>Historia Ocupacional Previa (Empresas anteriores):</th>
                <td>[Cargos anteriores, tiempo laborado y exposiciones previas relevantes]</td>
            </tr>
            <tr>
                <th>Exclusión de Factores No Ocupacionales (Comp. 7.c):</th>
                <td>[Antecedentes médicos personales/familiares, actividades extralaborales, deportes/hobbies evaluados para descartar origen común]</td>
            </tr>
            <tr>
                <th>Evaluación de Criterios de Causalidad (Art. 41):</th>
                <td>[ ] Secuencia temporal [ ] Fuerza de asociación [ ] Dosis-respuesta [ ] Coherencia científica [ ] Especificidad</td>
            </tr>
            <tr>
                <th>Conclusión Etiológica Preliminar:</th>
                <td>[ ] Presunta Enfermedad Profesional (Art. 3.8) [ ] Enfermedad Relacionada con el Trabajo (Art. 3.9) [ ] Enfermedad Común</td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent" colspan="2">4. REPORTE IESS, ACCIONES PREVENTIVAS Y SEGUIMIENTO 'GESTOR DE CASOS' (COMP. 7.d y ART. 40)</th>
            </tr>
            <tr>
                <th>Reporte Oficial al IESS (SGRT):</th>
                <td>N° Trámite / Aviso EP: [_____________] | Fecha envío: [DD/MM/AAAA] | Dictamen IESS: [ ] Calificada [ ] No Calificada [ ] En trámite</td>
            </tr>
            <tr>
                <th>Medidas Correctivas en Puesto y GES:</th>
                <td>[Controles de ingeniería, administrativos o EPP implementados en el puesto y vigilancia activa a otros trabajadores del GES]</td>
            </tr>
            <tr>
                <th>Plan 'Gestor de Casos' y Reinserción (Art. 40):</th>
                <td>[ ] Adaptación de puesto [ ] Restricción temporal/permanente [ ] Reubicación [ ] Rehabilitación física/mental<br>Detalle de restricciones emitidas en el Certificado de Salud en el Trabajo (sin diagnóstico):</td>
            </tr>
            <tr>
                <th>Controles Periódicos de Seguimiento:</th>
                <td>Control 1 (30 días): [Fecha / Evolución] | Control 2 (60 días): [Fecha / Evolución] | Cierre / Alta Laboral: [Fecha]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th>MÉDICO INVESTIGADOR (SISAT)</th>
                <th>APOYO TÉCNICO SST (DATOS PUESTO)</th>
                <th>CONFORMIDAD DEL TRABAJADOR</th>
            </tr>
            <tr>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Firma y Sello Médico Ocupacional</p>
                    </div>
                    Custodio Confidencial (Art. 45)
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Firma Técnico / Monitor SST</p>
                    </div>
                    (Acceso solo a datos higiénicos)
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Firma y C.I. del Trabajador</p>
                    </div>
                    (Informado de su condición - Art. 10.1)
                </td>
            </tr>
        </tbody>
    </table>
</body>

</html>
