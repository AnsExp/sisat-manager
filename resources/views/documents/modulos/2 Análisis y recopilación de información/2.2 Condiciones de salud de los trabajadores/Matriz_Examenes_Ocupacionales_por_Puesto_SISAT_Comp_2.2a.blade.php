<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MATRIZ DE EXÁMENES OCUPACIONALES POR PUESTO DE TRABAJO Y RIESGOS LABORALES (COMPONENTE 2.2.a)</title>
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
                    <p style="text-align: center; font-weight: bold;">MATRIZ DE EXÁMENES OCUPACIONALES POR PUESTO DE TRABAJO Y RIESGOS LABORALES (COMPONENTE 2.2.a)</p>
                    <p style="text-align: center; font-size: 8pt; color: gray;">Acuerdo Ministerial Nro. 00004-2026 (Reglamento SISAT) | Tabla 1 (Art. 15), Tabla 2 (Art. 16 - Obligatorio Cat. II a V) y Art. 32 | Responsable: Profesionales de la Salud (SISAT)</p>
                </td>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th colspan="3">RAZÓN SOCIAL:</th>
                <td colspan="6">[Nombre de la Empresa]</td>
                <th colspan="3">RUC:</th>
                <td colspan="6">[Número de RUC]</td>
                <th colspan="3">CATEGORÍA SISAT:</th>
                <td colspan="6">[Cat. I / II / III / IV / V]</td>
            </tr>
            <tr>
                <th colspan="3">ACTIVIDAD ECONÓMICA:</th>
                <td colspan="6">[Detalle actividad / Nivel riesgo]</td>
                <th colspan="3">NÓMINA TOTAL:</th>
                <td colspan="6">[N° Trabajadores]</td>
                <th colspan="3">FECHA ELABORACIÓN / REVISIÓN:</th>
                <td colspan="6">[DD/MM/AAAA]</td>
            </tr>
            <tr>
                <th colspan="3">MÉDICO RESPONSABLE:</th>
                <td colspan="6">[Nombre Médico Ocupacional / Esp. Med. Trabajo]</td>
                <th colspan="3">REGISTRO SENESCYT / ACESS:</th>
                <td colspan="6">[N° Registro y Habilitación]</td>
                <th colspan="3">APOYO TÉCNICO SST:</th>
                <td colspan="6">[Nombre Técnico / Monitor SST]</td>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent" colspan="6">1. IDENTIFICACIÓN DEL PUESTO Y EXPOSICIÓN (IPER / GES)</th>
                <th class="accent" colspan="4">2. EVALUACIÓN CLÍNICA Y PSICOLÓGICA</th>
                <th class="accent" colspan="5">3. LABORATORIO CLÍNICO Y TOXICOLOGÍA</th>
                <th class="accent" colspan="6">4. PRUEBAS FUNCIONALES E IMAGENOLOGÍA</th>
                <th class="accent" colspan="4">5. APLICACIÓN POR MOMENTO (ART. 32)</th>
                <th class="accent" colspan="2">6. PERIODICIDAD Y VIGILANCIA</th>
            </tr>
            <tr>
                <th>N°</th>
                <th>Área / Proceso<br>(Comp. 1.a)</th>
                <th>Puesto de Trabajo</th>
                <th>N° Trab.</th>
                <th>Código GES<br>(Comp. 2.3.b)</th>
                <th>Factores de Riesgo y Agentes Etiológicos Principales<br>(Matriz IPER - Comp. 2.1.a)</th>
                <th>Valoración Médica Ocupacional</th>
                <th>Evaluación Salud Mental / Psicológica</th>
                <th>Valoración Osteomuscular / Ergonómica</th>
                <th>Tamizaje Visual / Agudeza</th>
                <th>Biometría Hemática Completa</th>
                <th>Química Sanguínea Básica (Glucosa, Perfil Lipídico, Renal)</th>
                <th>Perfil Hepático (TGO, TGP, GGT)</th>
                <th>Biomarcadores Toxicológicos / Específicos (BEI)</th>
                <th>Coproparasitario / Examen Físico-Químico Orina</th>
                <th>Audiometría Tonal (Vía Aérea/Ósea)</th>
                <th>Espirometría Basal</th>
                <th>Electrocardiograma (EKG)</th>
                <th>Radiografía de Tórax (OIT)</th>
                <th>Radiografía Columna / Osteomuscular (Según criterio médico)</th>
                <th>Otros Estudios Especializados (Pruebas vestibulares, etc.)</th>
                <th>Pre-Ocupacional (Inicio)<br>[Art. 32.1]</th>
                <th>Periódico Anual<br>[Art. 32.2]</th>
                <th>Reintegro / Especial<br>[Art. 32.3]</th>
                <th>Retiro (≤ 5 días)<br>[Art. 32.6]</th>
                <th>Frecuencia Periódica</th>
                <th>PMEE / Inmunización Asociada<br>(Art. 41 / Comp. 8.a)</th>
            </tr>
            <tr>
                <td>1</td>
                <td>Administración y Finanzas</td>
                <td>Asistente Administrativo / Contable</td>
                <td>12</td>
                <td>GES-ADM-01</td>
                <td>Ergonómico (PVD, sedentarismo), Psicosocial (carga mental), Físico (iluminación)</td>
                <td>X</td>
                <td>X</td>
                <td>X</td>
                <td>X</td>
                <td>X</td>
                <td>X</td>
                <td>-</td>
                <td>-</td>
                <td>X</td>
                <td>-</td>
                <td>-</td>
                <td>-</td>
                <td>-</td>
                <td>-</td>
                <td>-</td>
                <td>X</td>
                <td>X</td>
                <td>X</td>
                <td>X</td>
                <td>Anual</td>
                <td>PMEE Ergonomía / Salud Mental</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Producción y Manufactura</td>
                <td>Operador de Maquinaria Industrial</td>
                <td>25</td>
                <td>GES-PROD-01</td>
                <td>Físico (ruido &gt;85 dBA, vibración), Mecánico (atrapamiento), Ergonómico (bipedestación)</td>
                <td>X</td>
                <td>X</td>
                <td>X</td>
                <td>X</td>
                <td>X</td>
                <td>X</td>
                <td>-</td>
                <td>-</td>
                <td>X</td>
                <td>X</td>
                <td>-</td>
                <td>X</td>
                <td>-</td>
                <td>-</td>
                <td>-</td>
                <td>X</td>
                <td>X</td>
                <td>X</td>
                <td>X</td>
                <td>Anual</td>
                <td>PMEE Conservación Auditiva / Tétanos</td>
            </tr>
            <tr>
                <td>3</td>
                <td>Bodega y Logística</td>
                <td>Estibador / Operador de Montacargas</td>
                <td>14</td>
                <td>GES-LOG-01</td>
                <td>Ergonómico (manejo manual de cargas), Mecánico (vehículos), Físico (polvo inorgánico)</td>
                <td>X</td>
                <td>X</td>
                <td>X</td>
                <td>X</td>
                <td>X</td>
                <td>X</td>
                <td>-</td>
                <td>-</td>
                <td>X</td>
                <td>X</td>
                <td>X</td>
                <td>X</td>
                <td>X</td>
                <td>Según clínica</td>
                <td>Prueba vestibular (altura/montacargas)</td>
                <td>X</td>
                <td>X</td>
                <td>X</td>
                <td>X</td>
                <td>Anual</td>
                <td>PMEE Osteomuscular / Tétanos</td>
            </tr>
            <tr>
                <td>4</td>
                <td>Mantenimiento y Servicios</td>
                <td>Técnico Químico / Soldador / Pintor</td>
                <td>8</td>
                <td>GES-MANT-01</td>
                <td>Químico (solventes, humos metálicos, COV), Físico (radiación no ionizante, ruido)</td>
                <td>X</td>
                <td>X</td>
                <td>X</td>
                <td>X</td>
                <td>X</td>
                <td>X</td>
                <td>X</td>
                <td>Ácido hipúrico / Metales (BEI)</td>
                <td>X</td>
                <td>X</td>
                <td>X</td>
                <td>X</td>
                <td>X</td>
                <td>-</td>
                <td>-</td>
                <td>X</td>
                <td>X</td>
                <td>X</td>
                <td>X</td>
                <td>Semestral / Anual</td>
                <td>PMEE Respiratorio y Toxicológico / Hep. B</td>
            </tr>
            @foreach (range(5, 25) as $i)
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
            <tr>
                <th colspan="3">TOTAL TRABAJADORES / FRECUENCIA DE EXÁMENES POR TIPO:</th>
                <th></th>
                <td colspan="2">Conteo puestos marcados con 'X':</td>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <td></td>
                <td></td>
            </tr>
        </tbody>
    </table>

    <p class="note">
        NOTAS LEGALES (AM Nro. 00004-2026): 1) Todos los exámenes ocupacionales son gratuitos para el trabajador y se realizarán preferentemente en jornada laboral (Art. 11.11 y Art. 30). 2) Las evaluaciones periódicas tienen frecuencia mínima anual (Art. 32.2). 3) La evaluación de retiro se ejecuta dentro de los 5 días posteriores a la desvinculación (Art. 32.6). 4) Como resultado se emitirá exclusivamente el Certificado de Salud en el Trabajo sin diagnósticos específicos (Art. 32.7).
    </p>

    <table class="wide">
        <tbody>
            <tr>
                <th colspan="9" rowspan="2">ELABORADO POR (LÍDER COMP. 2.2.a):<br>Médico Ocupacional / Especialista en Medicina del Trabajo<br>Firma y Sello ACESS:</th>
                <th colspan="9" rowspan="2">REVISADO POR (APOYO IPER / GES):<br>Monitor o Técnico de Seguridad e Higiene del Trabajo<br>Firma:</th>
                <th colspan="9" rowspan="2">APROBADO POR (RECURSOS Y GRATUIDAD - ART. 11):<br>Representante Legal / Empleador<br>Firma y Sello:</th>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent" colspan="6">GUÍA DE REFERENCIA MÉDICA PARA DEFINICIÓN DE EXÁMENES POR FACTOR DE RIESGO</th>
            </tr>
            <tr>
                <th class="accent" colspan="6">Criterios técnicos para la elaboración de la Matriz de Exámenes Ocupacionales (Art. 32 y Art. 41 - AM Nro. 00004-2026)</th>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Factor de Riesgo / Agente</th>
                <th class="accent">Puestos / Actividades Típicas</th>
                <th class="accent">Exámenes Clínicos Obligatorios</th>
                <th class="accent">Pruebas Paraclínicas y Funcionales</th>
                <th class="accent">Biomarcadores / Estudios Específicos</th>
                <th class="accent">Normativa / Referencia Técnica</th>
            </tr>
            <tr>
                <th>Ruido Ocupacional (≥ 80-85 dBA)</th>
                <td>Operadores de maquinaria, talleres, plantas industriales, aeropuertos</td>
                <td>Historia clínica otológica, otoscopia bilateral</td>
                <td>Audiometría tonal liminar (vía aérea y ósea)</td>
                <td>Evaluación de ajuste y atenuación de protección auditiva</td>
                <td>Art. 32 AM 00004-2026 / Protocolos MSP / NIOSH</td>
            </tr>
            <tr>
                <td><b>Polvos, Humos, Gases y Vapores</b></td>
                <td>Soldadura, pintura, minería, construcción, agricultura, bodegas químicas</td>
                <td>Evaluación clínica respiratoria y dermatológica</td>
                <td>Espirometría basal, Radiografía de tórax (criterios OIT)</td>
                <td>Perfil hepático/renal, Indicadores Biológicos de Exposición (BEI - ACGIH)</td>
                <td>Art. 29.4, Art. 41 AM 00004-2026 / ACGIH</td>
            </tr>
            <tr>
                <th>Sobrecarga Biomecánica / Ergonómica</th>
                <td>Estibadores, digitadores (PVD), líneas de ensamblaje, conductores</td>
                <td>Evaluación osteomuscular funcional (columna y miembros), agudeza visual</td>
                <td>Pruebas funcionales osteomusculares; imagenología solo bajo criterio clínico</td>
                <td>Evaluación ergonómica de puesto (REBA, RULA, NIOSH)</td>
                <td>Art. 32 / Protocolos Ergonomía MSP</td>
            </tr>
            <tr>
                <td><b>Riesgo Biológico</b></td>
                <td>Personal sanitario, limpieza, manejo de desechos, laboratorio, alimentos</td>
                <td>Evaluación clínica integral, estado inmunológico</td>
                <td>Biometría hemática, serologías (Hepatitis B, C, VIH según exposición), coproparasitario (alimentos)</td>
                <td>Esquema de vacunación MSP (Hepatitis B, Tétanos, Influenza, Fiebre Amarilla)</td>
                <td>Comp. 8.a / Art. 33.2 AM 00004-2026</td>
            </tr>
            <tr>
                <th>Trabajo en Alturas / Espacios Confinados / Conducción</th>
                <td>Mantenimiento en altura, técnicos eléctricos, choferes profesionales</td>
                <td>Evaluación neurológica, cardiovascular, visual y psicológica</td>
                <td>Electrocardiograma (EKG), glucosa, biometría, agudeza visual y campimetría</td>
                <td>Pruebas vestibulares / equilibrio, tamizaje psicosensométrico</td>
                <td>Art. 32.1 / Normativa SST vigente</td>
            </tr>
            <tr>
                <td><b>Factores Psicosociales y Carga Mental</b></td>
                <td>Atención al cliente, turnos nocturnos, cargos directivos, emergencias</td>
                <td>Evaluación de salud mental y tamizaje clínico psicológico</td>
                <td>Instrumentos estandarizados de riesgo psicosocial y estrés laboral</td>
                <td>Seguimiento en Programa de Salud Mental y PAP</td>
                <td>Art. 35, Comp. 1.d y 8.d AM 00004-2026</td>
            </tr>
        </tbody>
    </table>
</body>

</html>
