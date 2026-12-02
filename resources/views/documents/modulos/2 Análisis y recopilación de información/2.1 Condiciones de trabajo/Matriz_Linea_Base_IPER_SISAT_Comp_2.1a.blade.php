<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MATRIZ LÍNEA BASE DE IDENTIFICACIÓN DE PELIGROS, EVALUACIÓN DE RIESGOS Y MEDIDAS DE CONTROL (IPER)</title>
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
                    <p style="text-align: center; font-weight: bold;">MATRIZ LÍNEA BASE DE IDENTIFICACIÓN DE PELIGROS, EVALUACIÓN DE RIESGOS Y MEDIDAS DE CONTROL (IPER)</p>
                    <p style="text-align: center; font-size: 8pt; color: gray;">Acuerdo Ministerial Nro. 00004-2026 (MSP) | Componente 2.1.a (Tabla 1 Art. 15 y Tabla 2 Art. 16 - Obligatorio Categorías I a V) | Líder: Monitor/Técnico SST — Apoyo: Profesionales de la Salud SISAT</p>
                </td>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th colspan="3">Razón Social / Entidad:</th>
                <td colspan="5">[Completar Nombre de la Empresa]</td>
                <th colspan="2">RUC:</th>
                <td colspan="4">[Completar RUC]</td>
                <th colspan="3">Categoría SISAT (Tabla 2):</th>
                <td colspan="5">Cat. III (50-99 trab.)</td>
            </tr>
            <tr>
                <th colspan="3">Centro / Lugar de Trabajo:</th>
                <td colspan="5">[Sede / Planta / Oficina]</td>
                <th colspan="2">Nómina Total:</th>
                <td colspan="4">[N° Trabajadores]</td>
                <th colspan="3">Fecha de Elaboración / Revisión:</th>
                <td colspan="5">[DD/MM/AAAA]</td>
            </tr>
            <tr>
                <th colspan="3">Responsable Técnico SST:</th>
                <td colspan="5">[Nombre Técnico/Monitor SST]</td>
                <th colspan="2">Médico Ocupacional (Apoyo):</th>
                <td colspan="4">[Nombre Médico / Reg. ACESS]</td>
                <th colspan="3">Código Documento:</th>
                <td colspan="5">SISAT-SST-IPER-2.1a</td>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent" colspan="6">1. CARACTERIZACIÓN DEL PROCESO Y PUESTO (Comp. 1.a / Art. 29)</th>
                <th class="accent" colspan="4">2. IDENTIFICACIÓN DE PELIGROS Y SALUD</th>
                <th class="accent" colspan="3">3. CONTROLES EXISTENTES</th>
                <th class="accent" colspan="4">4. EVALUACIÓN DEL RIESGO INICIAL</th>
                <th class="accent" colspan="5">5. MEDIDAS DE CONTROL Y VINCULACIÓN SISAT (Comp. 4.a)</th>
            </tr>
            <tr>
                <th class="accent">ID</th>
                <th class="accent">Proceso / Área<br>(Comp. 1.a)</th>
                <th class="accent">Puesto de Trabajo</th>
                <th class="accent">Actividad / Tarea<br>(Rutinaria / No Rut.)</th>
                <th class="accent">Grupo Exposición<br>Similar (GES)</th>
                <th class="accent">N° Exp.<br>(H / M / Vuln.)</th>
                <th class="accent">Factor de Riesgo</th>
                <th class="accent">Peligro / Agente<br>Etiológico Específico</th>
                <th class="accent">Fuente Generadora y<br>Vía de Entrada</th>
                <th class="accent">Posible Daño / Efecto<br>en la Salud (CIE-10)</th>
                <th class="accent">Control en Fuente<br>(Existente)</th>
                <th class="accent">Control en Medio<br>(Existente)</th>
                <th class="accent">Control en Trabajador<br>/ EPP (Existente)</th>
                <th class="accent">Probabilidad<br>(P: 1-4)</th>
                <th class="accent">Severidad<br>(S: 1-4)</th>
                <th class="accent">Nivel Riesgo<br>(P x S)</th>
                <th class="accent">Valoración del<br>Riesgo</th>
                <th class="accent">Jerarquía de Control<br>Propuesta (Comp. 4.a)</th>
                <th class="accent">Medida de Control<br>Específica a Implementar</th>
                <th class="accent">Vigilancia Médica / PMEE<br>Vinculado (Comp. 2.2 / Art. 41)</th>
                <th class="accent">Responsable<br>Implementación</th>
                <th class="accent">Plazo y Estado</th>
            </tr>
            <tr>
                <td><b>IPER-01</b></td>
                <td>Producción / Planta</td>
                <td>Operador de Maquinaria</td>
                <td>Corte y prensado metálico (Rutinaria)</td>
                <td>GES-01 Ruido/Mecánico</td>
                <td>12 (10H / 2M / 0V)</td>
                <td>Físico</td>
                <td>Ruido continuo (&gt; 85 dBA)</td>
                <td>Prensa hidráulica / Vía auditiva</td>
                <td>Hipoacusia neurosensorial inducida por ruido (H83.3)</td>
                <td>Mantenimiento preventivo</td>
                <td>Encerramiento parcial</td>
                <td>Orejeras NRR 27 dB + capacitación</td>
                <td>3</td>
                <td>3</td>
                <th></th>
                <th></th>
                <td>3. Control de ingeniería</td>
                <td>Instalar cabina acústica y rotación de turnos</td>
                <td>Audiometría anual + PMEE Conservación Auditiva</td>
                <td>Técnico SST / Jefe Planta</td>
                <td>Q2 - En proceso</td>
            </tr>
            <tr>
                <td><b>IPER-02</b></td>
                <td>Bodega y Logística</td>
                <td>Auxiliar de Bodega</td>
                <td>Estiba y levantamiento manual de cargas (Rutinaria)</td>
                <td>GES-02 Carga Física</td>
                <td>8 (7H / 1M / 1V)</td>
                <td>Ergonómico</td>
                <td>Manipulación manual de cargas (&gt; 25 kg) y posturas forzadas</td>
                <td>Cajas de producto terminado / Sistema osteomuscular</td>
                <td>Lumbalgia mecánica / Trastorno musculoesquelético (M54.5)</td>
                <td>Ninguno</td>
                <td>Uso parcial de transpaleta manual</td>
                <td>Capacitación higiene postural</td>
                <td>3</td>
                <td>2</td>
                <th></th>
                <th></th>
                <td>3. Control de ingeniería</td>
                <td>Dotar apilador eléctrico y rediseñar altura de estanterías</td>
                <td>Evaluación osteomuscular + PMEE Ergonómico</td>
                <td>Técnico SST / Logística</td>
                <td>Q1 - Planificado</td>
            </tr>
            <tr>
                <td><b>IPER-03</b></td>
                <td>Mantenimiento</td>
                <td>Técnico Químico / Limpieza</td>
                <td>Manipulación de solventes y desengrasantes (Rutinaria)</td>
                <td>GES-03 Químico</td>
                <td>4 (3H / 1M / 0V)</td>
                <td>Químico</td>
                <td>Vapores orgánicos y contacto dérmico con solventes</td>
                <td>Proceso de limpieza de piezas / Inhalatoria y dérmica</td>
                <td>Dermatitis de contacto / Irritación vías respiratorias (L23 / J68)</td>
                <td>Ficha de seguridad (FDS) en área</td>
                <td>Ventilación natural</td>
                <td>Guantes nitrilo y mascarilla vapores</td>
                <td>2</td>
                <td>3</td>
                <th></th>
                <th></th>
                <td>2. Sustitución</td>
                <td>Sustituir solvente aromático por desengrasante biodegradable</td>
                <td>Espirometría, perfil hepático y examen dérmico</td>
                <td>Técnico SST / Médico</td>
                <td>Q2 - Planificado</td>
            </tr>
            <tr>
                <td><b>IPER-04</b></td>
                <td>Administración / Atención</td>
                <td>Ejecutivo de Atención al Cliente</td>
                <td>Atención al público y digitación continua (Rutinaria)</td>
                <td>GES-04 Administrativo</td>
                <td>15 (6H / 9M / 2V)</td>
                <td>Psicosocial</td>
                <td>Alta demanda emocional y carga mental</td>
                <td>Atención usuarios y metas / Psíquica</td>
                <td>Estrés laboral / Síndrome de desgaste profesional (Z73.0)</td>
                <td>Pausas activas programadas</td>
                <td>Turnos de rotación en ventanilla</td>
                <td>Taller manejo de estrés y PAP</td>
                <td>2</td>
                <td>2</td>
                <th></th>
                <th></th>
                <td>4. Control administrativo</td>
                <td>Protocolo de atención a usuarios difíciles y apoyo psicosocial</td>
                <td>Tamizaje salud mental anual + Programa Salud Mental</td>
                <td>Médico / Talento Humano</td>
                <td>Continuo</td>
            </tr>
            <tr>
                <td><b>IPER-05</b></td>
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
                <td><b>IPER-06</b></td>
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
                <td><b>IPER-07</b></td>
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
                <td><b>IPER-08</b></td>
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
                <td><b>IPER-09</b></td>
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
                <td><b>IPER-10</b></td>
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
                <td><b>IPER-11</b></td>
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
                <td><b>IPER-12</b></td>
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
                <td><b>IPER-13</b></td>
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
                <td><b>IPER-14</b></td>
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
                <td><b>IPER-15</b></td>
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
                <td><b>IPER-16</b></td>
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
                <td><b>IPER-17</b></td>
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
                <td><b>IPER-18</b></td>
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
                <td><b>IPER-19</b></td>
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
                <td><b>IPER-20</b></td>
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
                <td><b>IPER-21</b></td>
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
                <td><b>IPER-22</b></td>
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
                <td><b>IPER-23</b></td>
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
                <td><b>IPER-24</b></td>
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
                <th colspan="7">ELABORADO POR (LÍDER TÉCNICO - COMP. 2.1.a):</th>
                <th colspan="8">REVISADO Y VALIDADO POR (APOYO SALUD - SISAT):</th>
                <th colspan="7">APROBADO POR (EMPLEADOR / REPRESENTANTE LEGAL):</th>
            </tr>
            <tr>
                <td colspan="7">Firma: ___________________________<br>Monitor o Técnico de Seguridad e Higiene del Trabajo</td>
                <td colspan="8">Firma y Sello: ___________________________<br>Profesional Médico del SISAT (Habilitación ACESS)</td>
                <td colspan="7">Firma y Sello: ___________________________<br>Representante Legal / Gerente General</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">GUÍA METODOLÓGICA DE VALORACIÓN DE RIESGOS Y JERARQUÍA DE CONTROLES (AM 00004-2026)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th colspan="3">1. ESCALA DE PROBABILIDAD (P)</th>
                <td></td>
                <th colspan="2">3. INTERPRETACIÓN DEL NIVEL DE RIESGO (P x S)</th>
            </tr>
            <tr>
                <th class="accent">Valor</th>
                <th class="accent">Nivel</th>
                <th class="accent">Criterio Técnico de Exposición y Controles</th>
                <td></td>
                <th class="accent">Puntaje / Nivel</th>
                <th class="accent">Acción Requerida y Articulación con el SISAT</th>
            </tr>
            <tr>
                <td><b>1</b></td>
                <td><b>Baja</b></td>
                <td>Exposición esporádica o baja; controles existentes eficaces; sin antecedentes de incidentes.</td>
                <td></td>
                <td><b>1 a 3: TOLERABLE</b></td>
                <td>Mantener controles actuales y vigilancia médica periódica anual estándar (Comp. 2.2.d).</td>
            </tr>
            <tr>
                <td><b>2</b></td>
                <td><b>Media</b></td>
                <td>Exposición frecuente durante la jornada; controles existentes parcialmente eficaces.</td>
                <td></td>
                <td><b>4 a 6: MODERADO</b></td>
                <td>Implementar mejoras programadas; incluir en notificación de riesgos (3.a) y monitoreo preventivo.</td>
            </tr>
            <tr>
                <td><b>3</b></td>
                <td><b>Alta</b></td>
                <td>Exposición continua a niveles cercanos o superiores al TLV; controles insuficientes.</td>
                <td></td>
                <td><b>8 a 9: IMPORTANTE</b></td>
                <td>Prioridad alta de intervención; integrar al Grupo de Exposición Similar (GES) y PMEE (Art. 41).</td>
            </tr>
            <tr>
                <td><b>4</b></td>
                <td><b>Muy Alta</b></td>
                <td>Exposición crítica permanente sin controles eficaces; daño o incidente altamente probable.</td>
                <td></td>
                <td><b>12 a 16: INTOLERABLE</b></td>
                <td>Intervención inmediata obligatoria (detener o restringir tarea hasta reducir el riesgo, Art. 10.4).</td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th colspan="3">2. ESCALA DE SEVERIDAD / CONSECUENCIA EN LA SALUD (S)</th>
                <td></td>
                <th colspan="2">4. JERARQUÍA DE CONTROLES (COMPONENTE 4.a - TABLA 1)</th>
            </tr>
            <tr>
                <th class="accent">Valor</th>
                <th class="accent">Nivel</th>
                <th class="accent">Impacto en la Integridad Física y Mental del Trabajador</th>
                <td></td>
                <th class="accent">Orden de Prelación</th>
                <th class="accent">Descripción Técnica</th>
            </tr>
            <tr>
                <td><b>1</b></td>
                <td><b>Ligeramente Dañino</b></td>
                <td>Molestias leves, irritación transitoria, lesiones superficiales sin incapacidad.</td>
                <td></td>
                <td><b>1. Eliminación</b></td>
                <td>Suprimir por completo el peligro o proceso riesgoso.</td>
            </tr>
            <tr>
                <td><b>2</b></td>
                <td><b>Dañino</b></td>
                <td>Lesiones con incapacidad temporal, dermatitis, lumbalgia aguda o estrés moderado.</td>
                <td></td>
                <td><b>2. Sustitución</b></td>
                <td>Reemplazar materiales, sustancias o equipos peligrosos por otros de menor riesgo.</td>
            </tr>
            <tr>
                <td><b>3</b></td>
                <td><b>Muy Dañino</b></td>
                <td>Enfermedad profesional reversible/crónica (hipoacusia, asma ocupacional), fracturas.</td>
                <td></td>
                <td><b>3. Control de ingeniería</b></td>
                <td>Aislar la fuente, instalar extracción localizada, guardas o rediseñar el puesto.</td>
            </tr>
            <tr>
                <td><b>4</b></td>
                <td><b>Extremadamente Dañino</b></td>
                <td>Incapacidad permanente total, enfermedad profesional grave o fatalidad.</td>
                <td></td>
                <td><b>4. Control administrativo</b></td>
                <td>Rotación de personal, reducción de tiempos de exposición, señalización y procedimientos.</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td><b>5. Control sobre el trabajador</b></td>
                <td>Dotación de Equipos de Protección Personal (EPP) certificados y vigilancia médica.</td>
            </tr>
        </tbody>
    </table>
</body>

</html>
