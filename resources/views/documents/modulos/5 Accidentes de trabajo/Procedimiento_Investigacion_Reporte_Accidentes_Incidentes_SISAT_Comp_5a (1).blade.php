<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PROCEDIMIENTO DE INVESTIGACIÓN, REPORTE Y REGISTRO DE ACCIDENTES E INCIDENTES DE TRABAJO</title>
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
                    <p style="text-align: center; font-weight: bold;">PROCEDIMIENTO DE INVESTIGACIÓN, REPORTE Y REGISTRO DE ACCIDENTES E INCIDENTES DE TRABAJO</p>
                    <p style="text-align: center; font-size: 8pt; color: gray;">Acuerdo Ministerial Nro. 00004-2026 | Tabla 1 y Tabla 2: Componente 5.a (Cat. I a V) | Arts. 37, 38, 40, 42 y Comp. 9.e<br>Aplica: Cat. I, II, III, IV y V</p>
                </td>
                <th style="width: 25%;">Código: PRO-SISAT-5A-01</th>
            </tr>
            <tr>
                <th>Versión: 01 | Vigencia: 2026</th>
            </tr>
        </tbody>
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
                <th>Centro de Trabajo:</th>
                <td>[Matriz / Sucursal]</td>
                <th>Categoría SISAT:</th>
                <td>[ ] I [ ] II [ ] III [ ] IV [ ] V</td>
            </tr>
            <tr>
                <th>Líder Técnico SST:</th>
                <td>[Nombre / Reg. MDT]</td>
                <th>Médico Ocupacional:</th>
                <td>[Nombre / Reg. ACESS]</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">1. OBJETIVO Y ALCANCE NORMATIVO (COMPONENTE 5.a)</th>
            </tr>
        </thead>
    </table>

    <p>
        1.1 Objetivo: Establecer la metodología estandarizada para la notificación interna, atención médica inmediata, investigación causal, reporte legal ante el Seguro General de Riesgos del Trabajo (IESS) y registro estadístico de todos los accidentes e incidentes de trabajo ocurridos en la empresa, garantizando la intervención preventiva y el acompañamiento integral al trabajador afectado.
    </p>

    <p>
        1.2 Alcance: De cumplimiento obligatorio en todos los centros de trabajo y niveles de complejidad del Sistema Integral de Salud en el Trabajo (Categorías I, II, III, IV y V), abarcando a trabajadores bajo relación de dependencia, personal en comisión de servicios, pasantes y contratistas dentro de las instalaciones o en desplazamientos laborales (in itinere).
    </p>

    <table>
        <thead>
            <tr>
                <th class="accent">2. DEFINICIONES CLAVE Y MARCO LEGAL</th>
            </tr>
        </thead>
    </table>

    <ul>
        <li>
            <b>Accidente de Trabajo:</b> Todo suceso imprevisto y repentino que sobrevenga por causa, consecuencia o con ocasión del trabajo originado por la actividad laboral relacionada con el puesto de trabajo, que ocasione en el afiliado lesión corporal o perturbación funcional, una incapacidad, o la muerte inmediata o posterior (incluye accidente in itinere).
        </li>
        <li>
            <b>Incidente de Trabajo:</b> Suceso acaecido en el curso del trabajo o en relación con el trabajo, en el que la persona afectada no sufre lesiones corporales, o en el que éstas sólo requieren cuidados de primeros auxilios sin generar incapacidad ni pérdida de jornada laboral.
        </li>
        <li>
            <b>Gestor de Casos (Art. 40):</b> Rol asumido por el Médico Ocupacional desde el día 1 de ocurrido un accidente grave o con incapacidad temporal/permanente para articular atención médica, rehabilitación, adaptación del puesto y reinserción laboral segura (Art. 37).
        </li>
        <li>
            <b>Control de Reposos Médicos (Art. 38):</b> Registro y validación obligatoria de todo certificado médico externo o del IESS que genere ausencia laboral, previo al reintegro del trabajador mediante evaluación médica ocupacional (Comp. 2.2.e).
        </li>
    </ul>

    <table>
        <thead>
            <tr>
                <th class="accent">3. FLUJO OPERATIVO, RESPONSABILIDADES Y PLAZOS DE EJECUCIÓN</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Fase</th>
                <th class="accent">Plazo Máximo</th>
                <th class="accent">Responsable</th>
                <th class="accent">Acciones Obligatorias y Entregables</th>
            </tr>
            <tr>
                <th>1. Atención Inicial y Contención</th>
                <td>Inmediato<br>(0 – 30 min)</td>
                <td>Brigadas / Médico / Enfermería</td>
                <td>Activar Plan MEDEVAC (Comp. 6.c). Brindar primeros auxilios físicos y Primeros Auxilios Psicológicos - PAP (Art. 42.4). Trasladar al centro de salud del IESS o red asistencial más cercana si requiere atención especializada.</td>
            </tr>
            <tr>
                <th>2. Aseguramiento de Escena y Aviso Interno</th>
                <td>Hasta 2 horas<br>post-evento</td>
                <td>Jefe Inmediato / Técnico SST</td>
                <td>Preservar la escena del accidente sin alterar evidencias físicas, maquinaria o herramientas (salvo rescate o control de riesgo inminente). Notificar inmediatamente a Técnico SST, Médico Ocupacional y Talento Humano.</td>
            </tr>
            <tr>
                <th>3. Levantamiento Preliminar</th>
                <td>Hasta 24 horas<br>post-evento</td>
                <td>Técnico/Monitor SST + Médico</td>
                <td>Tomar registro fotográfico, croquis del sitio, entrevistas reservadas a testigos presenciales y al accidentado (si su estado clínico lo permite), y recopilar orden de trabajo, matriz IPER y ficha de notificación de riesgos (Comp. 3.a).</td>
            </tr>
            <tr>
                <th>4. Reporte Oficial al IESS (SGRT)</th>
                <td>Hasta 10 días<br>laborables</td>
                <td>Empleador / RRHH / Técnico SST</td>
                <td>Ingresar el Aviso de Accidente de Trabajo en el portal institucional del Seguro General de Riesgos del Trabajo (IESS) dentro del término legal de 10 días laborables contados desde la fecha del siniestro.</td>
            </tr>
            <tr>
                <th>5. Investigación Causal y Plan de Acción</th>
                <td>Hasta 7 días<br>laborables</td>
                <td>Comité/Delegado SST + Técnico + Médico</td>
                <td>Aplicar metodología de análisis causal (Árbol de Causas / 5 Porqués) diferenciando causas inmediatas (actos y condiciones subestándar) y causas básicas (factores personales y del trabajo). Definir medidas correctivas según jerarquía de controles (Comp. 4.a) y actualizar Matriz IPER (Comp. 2.1.a).</td>
            </tr>
            <tr>
                <th>6. Seguimiento Clínico y Gestor de Casos</th>
                <td>Continuo<br>(Desde Día 1)</td>
                <td>Médico Ocupacional (Art. 40)</td>
                <td>Registrar reposo médico (Art. 38), monitorear evolución clínica y rehabilitación, emitir informe de adaptación temporal/permanente del puesto y ejecutar evaluación médica de reintegro (Comp. 2.2.e y 2.3.g).</td>
            </tr>
            <tr>
                <th>7. Registro Estadístico y Archivo</th>
                <td>Mensual / Anual<br>(Art. 46.1)</td>
                <td>Médico Ocupacional / Técnico SST</td>
                <td>Consolidar el caso en el Registro Maestro de Accidentes Presuntos y Calificados (Comp. 9.e), calcular índices de frecuencia, gravedad y tasa de riesgo (Comp. 10.d), y reportar indicadores anonimizados al MSP.</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">4. ANEXO OPERATIVO: INFORME DE INVESTIGACIÓN DE ACCIDENTE / INCIDENTE DE TRABAJO</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th>Código del Evento:</th>
                <td>ACC / INC - 2026 - [000]</td>
                <th>Clasificación:</th>
                <td>[ ] Accidente [ ] Incidente [ ] In Itinere</td>
            </tr>
            <tr>
                <th>Fecha del Evento:</th>
                <td>[DD / MM / AAAA]</td>
                <th>Hora Exacta / Turno:</th>
                <td>[HH:MM] / [Diurno / Nocturno]</td>
            </tr>
            <tr>
                <th>Lugar / Área Exacta:</th>
                <td>[Área / Línea / Puesto]</td>
                <th>¿Generó Reposo Médico?:</th>
                <td>[ ] No [ ] Sí (N° Días: ____)</td>
            </tr>
            <tr>
                <th>Trabajador Afectado:</th>
                <td>[Apellidos y Nombres]</td>
                <th>Cédula de Identidad:</th>
                <td>[Número de Cédula]</td>
            </tr>
            <tr>
                <th>Cargo / Puesto:</th>
                <td>[Nombre del Cargo]</td>
                <th>Antigüedad en el Puesto:</th>
                <td>[Años / Meses]</td>
            </tr>
            <tr>
                <th>Grupo Exposición (GES):</th>
                <td>[Código GES]</td>
                <th>Fecha Reporte IESS:</th>
                <td>[DD / MM / AAAA] / N/A</td>
            </tr>
            <tr>
                <th colspan="4">A. DESCRIPCIÓN DETALLADA DE LOS HECHOS (Qué ocurrió, tarea ejecutada, equipo/herramienta involucrada y testigos):</th>
            </tr>
            <tr>
                <th colspan="4">B. DIAGNÓSTICO CLÍNICO PRELIMINAR / NATURALEZA DE LA LESIÓN Y PARTE DEL CUERPO AFECTADA (Uso Médico Confidencial):</th>
            </tr>
            <tr>
                <th colspan="4">C. ANÁLISIS CAUSAL — CAUSAS INMEDIATAS (Actos Subestándar y Condiciones Subestándar):</th>
            </tr>
            <tr>
                <th colspan="4">D. ANÁLISIS CAUSAL — CAUSAS BÁSICAS (Factores Personales y Factores del Trabajo / Organizacionales):</th>
            </tr>
            <tr>
                <th colspan="4">E. GESTIÓN DE CASO Y APTITUD DE REINTEGRO (Art. 40 / Comp. 2.2.e): [ ] Reintegro sin restricción [ ] Reintegro con adaptación [ ] Derivación SGRT-IESS</th>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Medida Correctiva / Preventiva</th>
                <th class="accent">Nivel Jerarquía (4.a)</th>
                <th class="accent">Responsable</th>
                <th class="accent">Fecha Límite</th>
                <th class="accent">Estado</th>
            </tr>
            <tr>
                <td>1.</td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <td>2.</td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <td>3.</td>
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
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Firma</p>
                    </div>
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Firma</p>
                    </div>
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Firma</p>
                    </div>
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Firma</p>
                    </div>
                </td>
            </tr>
            <tr>
                <th>Líder Investigación<br>(Técnico / Monitor SST)</th>
                <th>Validación Médica<br>(Médico Ocupacional - ACESS)</th>
                <th>Participación Trabajadores<br>(Comité / Delegado SST)</th>
                <th>Aprobación Ejecutiva<br>(Empleador / Rep. Legal)</th>
            </tr>
        </tbody>
    </table>
</body>

</html>
