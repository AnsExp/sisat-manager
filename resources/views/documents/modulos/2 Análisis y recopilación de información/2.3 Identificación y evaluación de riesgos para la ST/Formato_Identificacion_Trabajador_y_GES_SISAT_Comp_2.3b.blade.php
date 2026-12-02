<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IDENTIFICACIÓN DEL TRABAJADOR O GRUPOS DE EXPOSICIÓN SIMILAR (GES) | COMPONENTE 2.3.b Y 7.a (ARTS. 3.16 Y 29.3)</title>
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
                    <p style="text-align: center; font-weight: bold;">IDENTIFICACIÓN DEL TRABAJADOR O GRUPOS DE EXPOSICIÓN SIMILAR (GES) | COMPONENTE 2.3.b Y 7.a (ARTS. 3.16 Y 29.3)</p>
                    <p style="text-align: center; font-size: 8pt; color: gray;">SISTEMA INTEGRAL DE SALUD EN EL TRABAJO (SISAT) - ACUERDO MINISTERIAL Nro. 00004-2026</p>
                </td>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th colspan="2">Razón Social:</th>
                <td colspan="3">[Nombre de la Empresa]</td>
                <th colspan="2">RUC:</th>
                <td colspan="3">[Número de RUC]</td>
                <th colspan="2">Categoría SISAT:</th>
                <td colspan="2">Categoría III (50-99 trab.)</td>
            </tr>
            <tr>
                <th colspan="2">Líder Responsable (Tabla 1):</th>
                <td colspan="3">Profesionales de la Salud (Médico / Enfermería)</td>
                <th colspan="2">Personal de Apoyo:</th>
                <td colspan="3">Monitor o Técnico de SST</td>
                <th colspan="2">Fecha Actualización:</th>
                <td colspan="2">[DD/MM/AAAA]</td>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th colspan="14">1. MATRIZ DE CONFORMACIÓN Y CARACTERIZACIÓN DE GRUPOS DE EXPOSICIÓN SIMILAR (GES)</th>
            </tr>
            <tr>
                <th class="accent">Código GES</th>
                <th class="accent">Nombre del Grupo de Exposición Similar (GES)</th>
                <th class="accent">Proceso / Área (Comp. 1.a)</th>
                <th class="accent">Puestos de Trabajo Incluidos</th>
                <th class="accent">N° Trabajadores Expuestos (Auto)</th>
                <th class="accent">Factor de Riesgo Principal (IPER)</th>
                <th class="accent">Agente Etiológico / Peligro Específico (Art. 3.3)</th>
                <th class="accent">Vía de Entrada / Contacto</th>
                <th class="accent">Frecuencia / Tiempo Exposición</th>
                <th class="accent">Nivel Riesgo / Cumplimiento TLV</th>
                <th class="accent">Controles Existentes (Comp. 4.a)</th>
                <th class="accent">Vigilancia Médica / Exámenes (Comp. 2.2.a)</th>
                <th class="accent">PMEE Asignado (Art. 41)</th>
                <th class="accent">Observaciones Técnicas</th>
            </tr>
            <tr>
                <td>GES-01</td>
                <td>Personal Administrativo y Oficina</td>
                <td>Gestión Administrativa / Finanzas</td>
                <td>Asistentes, Contadores, Analistas, Jefaturas</td>
                <td></td>
                <td>Ergonómico / Psicosocial</td>
                <td>Postura sedente prolongada, PVD, carga mental</td>
                <td>Biomecánica / Psicosocial</td>
                <td>Continua (8 h/día)</td>
                <td>Moderado</td>
                <td>Sillas ergonómicas, pausas activas</td>
                <td>Evaluación periódica anual + tamizaje visual</td>
                <td>PMEE Osteomuscular / Psicosocial</td>
                <td>Ejemplo de referencia</td>
            </tr>
            <tr>
                <td>GES-02</td>
                <td>Operadores de Producción y Maquinaria</td>
                <td>Operaciones / Planta Industrial</td>
                <td>Operadores de línea, Auxiliares de planta</td>
                <td></td>
                <td>Físico / Mecánico</td>
                <td>Ruido continuo (&gt;85 dBA), vibración, atrapamiento</td>
                <td>Auditiva / Dérmica</td>
                <td>Continua (8 h/día)</td>
                <td>Importante</td>
                <td>Guardas fijas, protección auditiva doble</td>
                <td>Audiometría tonal, osteomuscular, valoración anual</td>
                <td>PMEE Conservación Auditiva</td>
                <td>Ejemplo de referencia</td>
            </tr>
            <tr>
                <td>GES-03</td>
                <td>Técnicos de Mantenimiento y Químicos</td>
                <td>Mantenimiento / Bodega Químicos</td>
                <td>Técnicos electromecánicos, Bodegueros</td>
                <td></td>
                <td>Químico / Físico</td>
                <td>Solventes orgánicos, humos metálicos, alturas</td>
                <td>Inhalatoria / Dérmica</td>
                <td>Intermitente (4-6 h/día)</td>
                <td>Importante</td>
                <td>Extracción localizada, respirador media cara</td>
                <td>Espirometría, biometría, perfil hepático/renal</td>
                <td>PMEE Respiratorio / Toxicológico</td>
                <td>Ejemplo de referencia</td>
            </tr>
            <tr>
                <td>GES-04</td>
                <td>Conductores y Logística de Distribución</td>
                <td>Logística / Transporte</td>
                <td>Choferes profesionales, Auxiliares de reparto</td>
                <td></td>
                <td>Ergonómico / Tránsito</td>
                <td>Vibración cuerpo entero, manipulación manual cargas</td>
                <td>Biomecánica / Física</td>
                <td>Continua (8 h/día)</td>
                <td>Moderado</td>
                <td>Mantenimiento vehicular, fajas/ayudas mecánicas</td>
                <td>Psicosensométrico, visual, EKG, osteomuscular</td>
                <td>PMEE Osteomuscular</td>
                <td>Ejemplo de referencia</td>
            </tr>
            <tr>
                <td>GES-05</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-06</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-07</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-08</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-09</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-10</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-11</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-12</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-13</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-14</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-15</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-16</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-17</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-18</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-19</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-20</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-21</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-22</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-23</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>GES-24</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <th colspan="4">TOTAL DE EXPOSICIONES REGISTRADAS POR GES (INCLUYE EXPOSICIÓN DUAL)</th>
                <th></th>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <td colspan="5">ELABORADO POR (LÍDER SISAT): _______________________________<br>Profesional de la Salud (Médico Ocupacional / Enfermería)<br>Registro SENESCYT / Habilitación ACESS:</td>
                <td colspan="5">APOYO TÉCNICO (SST): _____________________________________<br>Monitor o Técnico de Seguridad e Higiene del Trabajo<br>Registro / Certificación:</td>
                <td colspan="4">APROBADO POR (EMPLEADOR): _______________________________<br>Representante Legal / Gerencia<br>Fecha y Sello:</td>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent" colspan="13">ASIGNACIÓN INDIVIDUAL DE TRABAJADORES A GRUPOS DE EXPOSICIÓN SIMILAR (GES) - COMP. 2.3.b</th>
            </tr>
            <tr>
                <th class="accent" colspan="13">VINCULACIÓN NOMINAL DE PLANTILLA CON PERFILES DE EXPOSICIÓN, VULNERABILIDAD (2.3.e) Y VIGILANCIA MÉDICA (ART. 32)</th>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th colspan="2">Total Trabajadores Asignados:</th>
                <td></td>
                <th colspan="2">Trabajadores con Exposición Dual:</th>
                <td></td>
                <th colspan="2">Grupos Prioritarios / Vulnerables:</th>
                <td></td>
                <th colspan="3">Incluidos en PMEE (Art. 41):</th>
                <td></td>
            </tr>
        </tbody>
    </table>

    <p class="note">
        Nota: Seleccione el Código GES en las columnas F y H; el nombre del grupo y los agentes de exposición se completarán automáticamente.
    </p>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent">N°</th>
                <th class="accent">Cédula / ID</th>
                <th class="accent">Apellidos y Nombres del Trabajador</th>
                <th class="accent">Puesto de Trabajo / Cargo</th>
                <th class="accent">Área / Proceso</th>
                <th class="accent">Código GES Principal</th>
                <th class="accent">Nombre GES Principal (Auto)</th>
                <th class="accent">Código GES Secundario (Opcional)</th>
                <th class="accent">Agentes de Exposición Principales (Auto)</th>
                <th class="accent">Condición Prioritaria / Vulnerable (2.3.e)</th>
                <th class="accent">Aplica PMEE (Art. 41)</th>
                <th class="accent">Fecha Última Evaluación Médica</th>
                <th class="accent">Estado Vigilancia (Art. 32)</th>
            </tr>
            <tr>
                <td>1</td>
                <td>1710000001</td>
                <td>Pérez Gómez Juan Carlos</td>
                <td>Operador de Línea 1</td>
                <td>Operaciones</td>
                <td>GES-02</td>
                <td></td>
                <td>GES-04</td>
                <td></td>
                <td>Ninguna</td>
                <td>Sí</td>
                <td>15/06/2026</td>
                <td>Vigente</td>
            </tr>
            <tr>
                <td>2</td>
                <td>1710000002</td>
                <td>Mendoza Ruiz María Fernanda</td>
                <td>Analista Contable</td>
                <td>Administración</td>
                <td>GES-01</td>
                <td></td>
                <td></td>
                <td></td>
                <td>Embarazo / Lactancia</td>
                <td>No</td>
                <td>20/06/2026</td>
                <td>Vigente</td>
            </tr>
            <tr>
                <td>3</td>
                <td>1710000003</td>
                <td>Castro Vega Luis Alberto</td>
                <td>Técnico Electromecánico</td>
                <td>Mantenimiento</td>
                <td>GES-03</td>
                <td></td>
                <td>GES-02</td>
                <td></td>
                <td>Ninguna</td>
                <td>Sí</td>
                <td>18/06/2026</td>
                <td>Vigente</td>
            </tr>
            @foreach (range(4, 201) as $i)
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
                </tr>
            @endforeach
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">GUÍA TÉCNICA PARA LA IDENTIFICACIÓN DE TRABAJADORES Y GRUPOS DE EXPOSICIÓN SIMILAR (GES)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Aspecto Técnico</th>
                <th class="accent">Referencia Normativa</th>
                <th class="accent">Descripción y Lineamiento Operativo</th>
                <th class="accent">Impacto en Auditoría SISAT</th>
            </tr>
            <tr>
                <td><b>Base Legal</b></td>
                <td>Acuerdo Ministerial Nro. 00004-2026</td>
                <td>Artículo 3 numeral 16, Artículo 15 (Tabla 1 - Comp. 2.3.b y 7.a), Artículo 16 (Tabla 2) y Artículo 29 numeral 3.</td>
                <td>Obligatorio para Categorías II, III, IV y V (y centros de &lt;50 trabajadores de Alto Riesgo).</td>
            </tr>
            <tr>
                <td><b>Definición de GES</b></td>
                <td>Art. 3 numeral 16</td>
                <td>Conjunto de trabajadores que comparten un mismo perfil de exposición hacia un agente o conjunto de agentes físicos, químicos, biológicos, ergonómicos o psicosociales.</td>
                <td>Permite optimizar la vigilancia médica y las mediciones higiénicas sin perder precisión individual.</td>
            </tr>
            <tr>
                <td><b>Líder y Apoyo</b></td>
                <td>Tabla 1 (Art. 15)</td>
                <td>Responsable: Profesionales de la Salud del SISAT (Médico Ocupacional / Enfermería).<br>Apoyo: Monitor o Técnico de Seguridad e Higiene del Trabajo.</td>
                <td>Se construye cruzando el Mapeo de Procesos (1.a) y la Matriz IPER (2.1.a) con el libre ingreso a puestos (Art. 29.1).</td>
            </tr>
            <tr>
                <td><b>Criterios de Agrupación</b></td>
                <td>Metodología Técnica</td>
                <td>1. Similitud en las tareas y métodos de trabajo.<br>2. Uso de los mismos equipos, maquinaria o sustancias químicas.<br>3. Igual frecuencia, duración e intensidad de exposición.<br>4. Controles ambientales y EPP equivalentes.</td>
                <td>Un trabajador que realiza tareas rotativas puede pertenecer a un GES Principal y a un GES Secundario.</td>
            </tr>
            <tr>
                <td><b>Articulación con PMEE y EP</b></td>
                <td>Arts. 41 y Comp. 7.a</td>
                <td>Los GES expuestos a agentes etiológicos específicos alimentan directamente los Programas de Monitoreo Epidemiológico Especializado (PMEE) y la investigación de enfermedades profesionales.</td>
                <td>Cualquier cambio en procesos o maquinaria (Comp. 1.f) obliga a actualizar esta matriz.</td>
            </tr>
        </tbody>
    </table>
</body>

</html>
