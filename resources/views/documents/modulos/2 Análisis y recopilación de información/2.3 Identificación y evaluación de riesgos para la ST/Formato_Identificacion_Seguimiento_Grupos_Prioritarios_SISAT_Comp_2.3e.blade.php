<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IDENTIFICACIÓN Y SEGUIMIENTO DE GRUPOS PRIORITARIOS Y EN CONDICIÓN DE VULNERABILIDAD (COMPONENTE 2.3.e)</title>
    <style>

        @page {
            size: A4 landscape;
        }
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
                <td style="width: 25%; padding: 0;">
                    <img src="{{ public_path('img/sisag-logo.jpeg') }}" alt="Logo SISAG S.A.S." style="width:100%;">
                </td>
                <td style="width: 75%;">
                    <p style="text-align: center; font-weight: bold;">IDENTIFICACIÓN Y SEGUIMIENTO DE GRUPOS PRIORITARIOS Y EN CONDICIÓN DE VULNERABILIDAD (COMPONENTE 2.3.e)</p>
                    <p style="text-align: center; font-size: 8pt; color: gray;">Acuerdo Ministerial Nro. 00004-2026 (MSP) | Tabla 1 Art. 15 &amp; Tabla 2 Art. 16 (Obligatorio Cat. I a V) | Art. 120 LOS | Art. 32.4 &amp; Art. 45 (Confidencialidad Clínica)</p>
                </td>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th colspan="2">RAZÓN SOCIAL:</th>
                <td colspan="3">[Nombre de la Empresa]</td>
                <th colspan="2">RUC:</th>
                <td colspan="3">[Número de RUC]</td>
                <th colspan="2">CATEGORÍA SISAT:</th>
                <td colspan="3">Categoría III (50-99 trab.)</td>
                <th colspan="2">NÓMINA TOTAL:</th>
                <td colspan="2">65</td>
            </tr>
            <tr>
                <th colspan="2">LÍDER RESPONSABLE:</th>
                <td colspan="3">Profesionales de la Salud (SISAT)</td>
                <th colspan="2">APOYO TÉCNICO:</th>
                <td colspan="3">Monitor / Técnico de SST</td>
                <th colspan="2">PERIODO / AÑO:</th>
                <td colspan="3">2026</td>
                <th colspan="2">FECHA ACTUALIZACIÓN:</th>
                <td colspan="2">26/11/2026</td>
            </tr>
            <tr>
                <th colspan="19">AVISO LEGAL DE CONFIDENCIALIDAD (ART. 45): Este registro contiene información clínica sensible. Su custodia y alimentación física/digital corresponde EXCLUSIVAMENTE al Profesional Médico que dirige los SISAT. Para Talento Humano o entes externos se emitirá únicamente el Certificado de Salud en el Trabajo (Art. 32.7) con las restricciones o adaptaciones requeridas, sin revelar diagnósticos.</th>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th colspan="19">RESUMEN ESTADÍSTICO AUTOMÁTICO DE POBLACIÓN PRIORITARIA Y VULNERABLE (ANONIMIZADO)</th>
            </tr>
            <tr>
                <th colspan="3">Total Trabajadores Registrados</th>
                <th colspan="2">% Población Vulnerable</th>
                <th colspan="2">Embarazo / Lactancia</th>
                <th colspan="2">Personas con Discapacidad</th>
                <th colspan="2">Enf. Catastrófica / Crónica</th>
                <th colspan="2">Adulto Mayor</th>
                <th colspan="2">Restricción / Reubicación</th>
                <th colspan="2">Seguimiento Vigente</th>
                <th colspan="2">Requiere Control / Alerta</th>
            </tr>
            <tr>
                <td colspan="3" style="height: 20px;"></td>
                <td colspan="2" style="height: 20px;"></td>
                <td colspan="2" style="height: 20px;"></td>
                <td colspan="2" style="height: 20px;"></td>
                <td colspan="2" style="height: 20px;"></td>
                <td colspan="2" style="height: 20px;"></td>
                <td colspan="2" style="height: 20px;"></td>
                <td colspan="2" style="height: 20px;"></td>
                <td colspan="2" style="height: 20px;"></td>
            </tr>
            <tr>
                <th class="accent">N°</th>
                <th class="accent">Cédula / ID</th>
                <th class="accent">Apellidos y Nombres</th>
                <th class="accent">Sexo / Edad</th>
                <th class="accent">Cargo / Puesto de Trabajo</th>
                <th class="accent">Área / GES (Comp. 2.3.b)</th>
                <th class="accent">Grupo Prioritario / Condición de Vulnerabilidad</th>
                <th class="accent">Detalle Clínico / % Discapacidad / Semanas Gestación (Uso Médico)</th>
                <th class="accent">Fecha Ingreso a Seguimiento</th>
                <th class="accent">Riesgos Laborales Identificados en el Puesto (IPER)</th>
                <th class="accent">Dictamen Aptitud Laboral (Art. 32)</th>
                <th class="accent">Adaptación de Puesto / Restricción Temporal o Permanente (Art. 11.9 y 32.4)</th>
                <th class="accent">Inclusión en PMEE / Gestor de Casos (Art. 40 y 41)</th>
                <th class="accent">Frecuencia de Control Médico</th>
                <th class="accent">Fecha Último Control</th>
                <th class="accent">Fecha Próximo Control</th>
                <th class="accent">Hallazgos / Evolución y Cumplimiento de Adaptación</th>
                <th class="accent">Estado de Seguimiento</th>
                <th class="accent">Responsable Seguimiento</th>
            </tr>
            <tr>
                <td>1</td>
                <td>1712345678</td>
                <td>Paredes Gómez María Elena</td>
                <td>F / 31</td>
                <td>Asistente Administrativa</td>
                <td>Administración / GES-01</td>
                <td>Embarazo</td>
                <td>Gestación de 22 semanas sin complicaciones (CIE-10: Z34.0)</td>
                <td>2026-08-15</td>
                <td>Ergonómico (sedentación prolongada), Psicosocial</td>
                <td>Apto con Restricciones</td>
                <td>Pausas activas cada 60 min, reposapiés ergonómico, exoneración de manipulación de cargas y turnos nocturnos (Art. 120 LOS)</td>
                <td>Gestor de Casos + Vigilancia Prenatal</td>
                <td>Mensual</td>
                <td>2026-11-10</td>
                <td>2026-12-10</td>
                <td>Evolución favorable, puesto adaptado verificado con SST.</td>
                <th>Al día / Vigente</th>
                <td>Médico Ocupacional</td>
            </tr>
            <tr>
                <td>2</td>
                <td>0923456789</td>
                <td>Zambrano Ortiz Carlos Alberto</td>
                <td>M / 44</td>
                <td>Operador de Empaque</td>
                <td>Producción / GES-03</td>
                <td>Discapacidad</td>
                <td>Discapacidad física 42% - Secuela poliomielitis miembro inferior derecho</td>
                <td>2026-02-01</td>
                <td>Bipedestación prolongada, desplazamiento en planta</td>
                <td>Apto con Restricciones</td>
                <td>Asignación de estación de trabajo con silla ergonómica semi-sentado y ruta accesible sin gradas</td>
                <td>PMEE Osteomuscular</td>
                <td>Trimestral</td>
                <td>2026-10-20</td>
                <td>2027-01-20</td>
                <td>Sin dolor ni sobrecarga articular; adecuada integración al puesto.</td>
                <th>Al día / Vigente</th>
                <td>Médico Ocupacional / SST</td>
            </tr>
            <tr>
                <td>3</td>
                <td>1709876543</td>
                <td>Morales Villacís Jorge Luis</td>
                <td>M / 56</td>
                <td>Técnico de Mantenimiento</td>
                <td>Mantenimiento / GES-04</td>
                <td>Enfermedad Crónica Descompensada</td>
                <td>Hipertensión Arterial Estadio II + Diabetes Mellitus Tipo 2 (CIE-10: I10 / E11)</td>
                <td>2026-09-05</td>
                <td>Trabajo en alturas, esfuerzo físico moderado, estrés térmico</td>
                <td>Apto con Restricciones</td>
                <td>Restricción temporal de trabajo en alturas (&gt;1.80 m) hasta estabilización de cifras tensionales y glicemia</td>
                <td>Gestor de Casos (Art. 40)</td>
                <td>Mensual</td>
                <td>2026-10-15</td>
                <td>2026-11-15</td>
                <td>Control mensual vencido; se convoca a reevaluación médica urgente.</td>
                <th>Alerta / Intervención</th>
                <td>Médico Ocupacional</td>
            </tr>
            <tr>
                <td>4</td>
                <td>1804561230</td>
                <td>Caiza Toapanta Rosa Beatriz</td>
                <td>F / 29</td>
                <td>Auxiliar de Calidad</td>
                <td>Laboratorio / GES-02</td>
                <td>Período de Lactancia</td>
                <td>Lactancia materna exclusiva (4 meses posparto)</td>
                <td>2026-09-20</td>
                <td>Exposición a reactivos químicos volátiles, bipedestación</td>
                <td>Apto con Restricciones</td>
                <td>Reubicación temporal fuera de área de solventes orgánicos y respeto de permiso de lactancia (Art. 120 LOS)</td>
                <td>Vigilancia Materno-Infantil</td>
                <td>Bimensual</td>
                <td>2026-11-05</td>
                <td>2027-01-05</td>
                <td>Sin exposición química; lactancia exitosa.</td>
                <th>Al día / Vigente</th>
                <td>Médico Ocupacional</td>
            </tr>
            @foreach (range(5, 26) as $i)
                <tr>
                    <td style="height: 20px;">{{ $i }}</td>
                    <td style="height: 20px;"></td>
                    <td style="height: 20px;"></td>
                    <td style="height: 20px;"></td>
                    <td style="height: 20px;"></td>
                    <td style="height: 20px;"></td>
                    <td style="height: 20px;"></td>
                    <td style="height: 20px;"></td>
                    <td style="height: 20px;"></td>
                    <td style="height: 20px;"></td>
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
            @endforeach
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th colspan="19">VALIDACIÓN Y FIRMAS DE CUSTODIA CONFIDENCIAL (ARTS. 11.9, 17, 32.4 Y 45)</th>
            </tr>
            <tr>
                <td colspan="6"><b>ELABORADO Y CUSTODIADO POR:<br>Profesional Médico / Psicólogo (SISAT)<br>Firma y Sello Habilitación ACESS:</b></td>
                <td colspan="6"><b>COORDINACIÓN ADAPTACIÓN DE PUESTOS:<br>Monitor / Técnico de Seguridad e Higiene del Trabajo<br>Firma:</b></td>
                <td colspan="7"><b>CONOCIMIENTO DE RESTRICCIONES (SIN DIAGNÓSTICOS):<br>Unidad de Talento Humano / Representante Empleador<br>Firma y Sello:</b></td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent" colspan="4">GUÍA METODOLÓGICA PARA LA GESTIÓN DE GRUPOS PRIORITARIOS Y VULNERABLES (AM 00004-2026)</th>
            </tr>
            <tr>
                <th class="accent" colspan="4">Criterios clínicos, legales y operativos para el cumplimiento del Componente 2.3.e en Categorías I a V</th>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Grupo / Condición</th>
                <th class="accent">Base Legal Aplicable</th>
                <th class="accent">Acciones Obligatorias del SISAT y Empleador</th>
                <th class="accent">Frecuencia Sugerida de Seguimiento</th>
            </tr>
            <tr>
                <th>Mujeres Embarazadas y en Período de Lactancia</th>
                <td>Art. 120 Ley Orgánica de Salud (LOS); Art. 32.4 y Comp. 2.3.e AM 00004-2026.</td>
                <td>Evaluación inmediata al notificar embarazo; adecuación obligatoria de tareas evitando exposición a agentes químicos, biológicos, radiaciones, vibración, bipedestación prolongada, carga física y turnos nocturnos; respeto del permiso de lactancia.</td>
                <td>Mensual durante el embarazo; bimensual durante lactancia.</td>
            </tr>
            <tr>
                <td><b>Personas con Discapacidad</b></td>
                <td>Ley Orgánica de Discapacidades; Art. 11.9, Art. 32.4 y Comp. 2.3.e AM 00004-2026.</td>
                <td>Evaluación de aptitud funcional y ergonómica del puesto; eliminación de barreras físicas/arquitectónicas; seguimiento de uso de ayudas técnicas y prevención de agravamiento de su condición.</td>
                <td>Trimestral o ante cambio de puesto/tarea.</td>
            </tr>
            <tr>
                <th>Trabajadores con Enfermedades Catastróficas, Raras o Crónicas Descompensadas</th>
                <td>Art. 35 Constitución; Art. 11.7, Art. 32.4, Art. 40 (Gestor de Casos) y Comp. 2.3.e AM 00004-2026.</td>
                <td>Activación del programa 'Gestor de Casos'; otorgamiento de permisos médicos para tratamientos; restricción temporal o permanente de exposiciones críticas; articulación con el Sistema Nacional de Salud.</td>
                <td>Mensual (descompensados) / Trimestral (estables).</td>
            </tr>
            <tr>
                <td><b>Adultos Mayores (65 años en adelante)</b></td>
                <td>Art. 36 Constitución; Art. 11.9 y Comp. 2.3.e AM 00004-2026.</td>
                <td>Valoración geriátrica/ocupacional integral (capacidad funcional, sensorial y cardiovascular); ajuste de cargas físicas y ritmos de trabajo.</td>
                <td>Trimestral / Semestral.</td>
            </tr>
            <tr>
                <th>Trabajadores en Rehabilitación, Reinserción o con Restricción / Reubicación Laboral</th>
                <td>Art. 326.6 Constitución; Art. 11.7, Art. 32.3-32.5, Art. 37 y Art. 40 AM 00004-2026.</td>
                <td>Evaluación médica de reintegro tras ausencia prolongada; definición de restricciones temporales o permanentes; reubicación laboral si es No Apto para su puesto habitual, garantizando estabilidad laboral.</td>
                <td>Quincenal o mensual durante los primeros 90 días de reintegro.</td>
            </tr>
            <tr>
                <td><b>Trabajadores con Deterioro de Salud Mental o Vulnerabilidad Psicosocial</b></td>
                <td>Art. 35 Ley Orgánica de Salud Mental; Art. 35 y Comp. 8.d AM 00004-2026.</td>
                <td>Atención inicial, Primeros Auxilios Psicológicos (PAP), intervención sobre factores psicosociales del puesto y referencia/seguimiento en establecimientos especializados del Sistema Nacional de Salud.</td>
                <td>Mensual o según criterio clínico psicológico.</td>
            </tr>
        </tbody>
    </table>

    <p>
        <b>REGLA DE ORO DE CONFIDENCIALIDAD (ART. 32.7 Y ART. 45): El expediente clínico y este registro nominal son de custodia exclusiva del Médico Director del SISAT. A Talento Humano y jefaturas inmediatas se les comunica únicamente las restricciones laborales o necesidades de adaptación del puesto mediante el Certificado de Salud en el Trabajo, sin divulgar diagnósticos ni historias clínicas.</b>
    </p>
</body>

</html>
