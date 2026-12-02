<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MATRIZ DE CONTROL DE RIESGOS LABORALES POR JERARQUÍA DE CONTROLES (COMPONENTE 4.a)</title>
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
                    <p style="text-align: center; font-weight: bold;">MATRIZ DE CONTROL DE RIESGOS LABORALES POR JERARQUÍA DE CONTROLES (COMPONENTE 4.a)</p>
                    <p style="text-align: center; font-size: 8pt; color: gray;">Sistema Integral de Salud en el Trabajo (SISAT) - Acuerdo Ministerial Nro. 00004-2026 (Tabla 1, Comp. 4.a | Aplicable: Cat. II, III, IV y V)</p>
                </td>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th colspan="2">RAZÓN SOCIAL / EMPRESA:</th>
                <td colspan="4"></td>
                <th colspan="2">RUC:</th>
                <td colspan="3"></td>
                <th colspan="2">CATEGORÍA SISAT:</th>
                <td colspan="3">Categoría III (50-99 trab.)</td>
            </tr>
            <tr>
                <th colspan="2">CENTRO DE TRABAJO / ÁREA:</th>
                <td colspan="4"></td>
                <th colspan="2">FECHA DE ELABORACIÓN:</th>
                <td colspan="3"></td>
                <th colspan="2">NÓMINA EXPUESTA:</th>
                <td colspan="3"></td>
            </tr>
            <tr>
                <th colspan="2">TÉCNICO / MONITOR SST:</th>
                <td colspan="4"></td>
                <th colspan="2">MÉDICO OCUPACIONAL:</th>
                <td colspan="3"></td>
                <th colspan="2">PERIODO / REVISIÓN:</th>
                <td colspan="3">Anual / Actualización IPER</td>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th colspan="2">TOTAL RIESGOS IDENTIFICADOS:</th>
                <td></td>
                <th colspan="2">CONTROLES IMPLEMENTADOS:</th>
                <td></td>
                <th colspan="2">EN PROCESO:</th>
                <td></td>
                <th colspan="2">PENDIENTES / VENCIDOS:</th>
                <td></td>
                <th colspan="3">% CUMPLIMIENTO DE CONTROLES:</th>
                <td></td>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent">N°</th>
                <th class="accent">Área / Proceso / Puesto (GES)</th>
                <th class="accent">Factor de Riesgo</th>
                <th class="accent">Peligro / Agente Específico Identificado (IPER)</th>
                <th class="accent">Nivel Riesgo Inicial</th>
                <th class="accent">1. ELIMINACIÓN<br>(Supresión total de la fuente o proceso peligroso)</th>
                <th class="accent">2. SUSTITUCIÓN<br>(Reemplazo por material, equipo o proceso menos peligroso)</th>
                <th class="accent">3. CONTROL DE INGENIERÍA<br>(Aislamiento, ventilación, guardas, rediseño técnico)</th>
                <th class="accent">4. CONTROL ADMINISTRATIVO<br>(Procedimientos, rotación, señalización, capacitación)</th>
                <th class="accent">5. CONTROL SOBRE EL TRABAJADOR<br>(EPP específico, vigilancia médica / PMEE)</th>
                <th class="accent">Responsable de Ejecución</th>
                <th class="accent">Fecha Compromiso</th>
                <th class="accent">Fecha Verificación</th>
                <th class="accent">Nivel Riesgo Residual</th>
                <th class="accent">Estado de Implementación</th>
                <th class="accent">Evidencia / Verificación de Eficacia (Comp. 2.1.b-c)</th>
            </tr>
            <tr>
                <td>1</td>
                <td>[Ej. Planta Producción / Operador Prensa - GES-01]</td>
                <td>Físico</td>
                <td>Exposición a ruido continuo &gt; 85 dBA generado por prensa hidráulica</td>
                <td>Importante</td>
                <td>No viable técnicamente sin detener línea productiva</td>
                <td>Reemplazo de boquillas neumáticas ruidosas por silenciadores de baja emisión</td>
                <td>Encapsulamiento acústico de motor hidráulico y montaje sobre amortiguadores</td>
                <td>Rotación de puestos cada 4h, señalización de uso obligatorio y capacitación anual</td>
                <td>Protección auditiva tipo copa (NRR 27 dB) + Audiometría anual (PMEE Auditivo)</td>
                <td>Técnico SST / Jefe Planta</td>
                <td>2026-03-30</td>
                <td>2026-04-15</td>
                <td>Tolerable</td>
                <td>Implementado</td>
                <td>Dosimetría de control (&lt;82 dBA) y registro entrega EPP</td>
            </tr>
            @foreach (range(2, 21) as $i)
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
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent" colspan="16">VALIDACIÓN TÉCNICA Y MÉDICA DE LA JERARQUÍA DE CONTROLES (ACUERDO MINISTERIAL NRO. 00004-2026)</th>
            </tr>
            <tr>
                <td colspan="5"><b>ELABORADO POR:<br>Técnico / Monitor de Seguridad y Salud en el Trabajo<br>Firma y Registro:</b></td>
                <td colspan="6"><b>REVISADO POR:<br>Médico Ocupacional (Validación Eficacia en Salud)<br>Firma y Sello ACESS:</b></td>
                <td colspan="5"><b>APROBADO POR:<br>Representante Legal / Gerencia General<br>Firma y Sello Empresa:</b></td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent" colspan="5">GUÍA METODOLÓGICA DE APLICACIÓN – JERARQUÍA DE CONTROLES (COMPONENTE 4.a)</th>
            </tr>
            <tr>
                <th class="accent" colspan="5">Orden de prelación obligatorio para la prevención y protección de la salud de los trabajadores (AM 00004-2026)</th>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Nivel</th>
                <th class="accent">Jerarquía de Control</th>
                <th class="accent">Definición Operativa</th>
                <th class="accent">Ejemplos Prácticos por Factor de Riesgo</th>
                <th class="accent">Rol del Equipo SISAT (Art. 15)</th>
            </tr>
            <tr>
                <th>Nivel 1<br>(Más Eficaz)</th>
                <td><b>1. ELIMINACIÓN</b></td>
                <td>Suprimir físicamente el peligro o retirar por completo la fuente generadora del riesgo en el proceso productivo.</td>
                <td>• Automatizar manipulación manual de cargas pesadas.<br>• Eliminar uso de solventes bencénicos en limpieza.<br>• Suprimir trabajos en altura mediante herramientas telescópicas.</td>
                <td>Líder: Técnico SST<br>Apoyo: Médico Ocupacional (valida eliminación de exposición en GES).</td>
            </tr>
            <tr>
                <th>Nivel 2</th>
                <td><b>2. SUSTITUCIÓN</b></td>
                <td>Reemplazar el material, sustancia, equipo o proceso peligroso por otro de menor peligrosidad o toxicidad.</td>
                <td>• Sustituir pinturas base solvente por pinturas base agua.<br>• Cambiar maquinaria ruidosa por equipos de baja emisión acústica.<br>• Reemplazar sustancias cancerígenas/mutagénicas por alternativas inocuas.</td>
                <td>Líder: Técnico SST<br>Apoyo: Médico Ocupacional (evalúa ficha toxicológica SDS de la alternativa).</td>
            </tr>
            <tr>
                <th>Nivel 3</th>
                <td><b>3. CONTROL DE INGENIERÍA</b></td>
                <td>Aislar a las personas del peligro mediante barreras físicas, rediseño del puesto o sistemas de extracción/control.</td>
                <td>• Campanas de extracción localizada para vapores/polvos.<br>• Encapsulamiento acústico y guardas fijas en partes móviles.<br>• Mesas regulables en altura y ayudas mecánicas ergonómicas.</td>
                <td>Líder: Técnico SST<br>Apoyo: Médico Ocupacional (verifica reducción de carga física/ambiental en Comp. 2.1.c).</td>
            </tr>
            <tr>
                <th>Nivel 4</th>
                <td><b>4. CONTROL ADMINISTRATIVO</b></td>
                <td>Modificar la forma en que las personas trabajan mediante normas, tiempos de exposición, señalización y formación.</td>
                <td>• Rotación de personal para reducir dosis diaria de ruido/carga.<br>• Permisos de trabajo de alto riesgo, pausas activas y señalización.<br>• Notificación de riesgos (Comp. 3.a) y capacitación SST (Comp. 3.b).</td>
                <td>Líder: Técnico SST<br>Apoyo: Médico Ocupacional (define tiempos máximos de exposición y capacitación en salud).</td>
            </tr>
            <tr>
                <th>Nivel 5<br>(Última Barrera)</th>
                <td><b>5. CONTROL SOBRE EL TRABAJADOR</b></td>
                <td>Provisión de Equipos de Protección Personal (EPP) certificados y vigilancia médica específica cuando los niveles previos no controlan el riesgo residual.</td>
                <td>• Respiradores con filtros específicos, protección auditiva, guantes, calzado.<br>• Vigilancia médica periódica y PMEE (Art. 41).<br>• Seguimiento a grupos prioritarios/vulnerables (Comp. 2.3.e).</td>
                <td>Líder: Técnico SST (dotación/eficacia EPP Comp. 2.1.b) y Médico Ocupacional (aptitud uso EPP y vigilancia clínica).</td>
            </tr>
        </tbody>
    </table>
</body>

</html>
