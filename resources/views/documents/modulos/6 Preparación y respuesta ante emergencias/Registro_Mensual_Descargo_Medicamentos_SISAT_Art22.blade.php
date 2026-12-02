<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REGISTRO MENSUAL DE DESCARGO DE MEDICAMENTOS Y DISPOSITIVOS MÉDICOS</title>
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
                    <p style="text-align: center; font-weight: bold;">REGISTRO MENSUAL DE DESCARGO DE MEDICAMENTOS Y DISPOSITIVOS MÉDICOS</p>
                    <p style="text-align: center; font-size: 8pt; color: gray;">SERVICIO INTEGRAL DE SALUD EN EL TRABAJO (SISAT - CATEGORÍAS I A V)<br>SISAT - Acuerdo Ministerial Nro. 00004-2026 (Art. 22) | Control de Medicamentos y Dispositivos Médicos</p>
                </td>
                <th style="width: 25%;">Código: SISAT-REG-09H-01<br>Base Legal: Art. 22 AM 00004-2026</th>
            </tr>
            <tr>
                <th>Mes / Año: [Mes] / [Año]</th>
            </tr>
        </tbody>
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
                <th>Categoría SISAT:</th>
                <td>[ ] Cat. I [ ] Cat. II [ ] Cat. III [ ] Cat. IV [ ] Cat. V</td>
                <th>Establecimiento / Botiquín:</th>
                <td>[Consultorio / Botiquín N°]</td>
            </tr>
            <tr>
                <th>Médico Responsable (Art. 22):</th>
                <td>[Nombre del Médico Ocupacional]</td>
                <th>Reg. SENESCYT / ACESS:</th>
                <td>[N° Registro y Habilitación]</td>
            </tr>
        </tbody>
    </table>

    <p class="note">
        Nota Normativa (Art. 22 AM Nro. 00004-2026): La solicitud de adquisición y la dispensación de medicamentos y dispositivos médicos estará a cargo exclusivo del profesional médico, debiendo conservarse este documento de descargo para control y verificación de la Autoridad Sanitaria Nacional (ACESS/MSP).
    </p>

    <table>
        <thead>
            <tr>
                <th class="accent">1. REGISTRO DIARIO DE DISPENSACIÓN Y DESCARGO POR PACIENTE</th>
            </tr>
        </thead>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent">N°</th>
                <th class="accent">Fecha</th>
                <th class="accent">Cédula / ID<br>Trabajador</th>
                <th class="accent">Nombres y Apellidos<br>del Trabajador</th>
                <th class="accent">Área / Puesto</th>
                <th class="accent">Motivo / CIE-10<br>(Uso Médico)</th>
                <th class="accent">Medicamento / Dispositivo<br>Dispensado (Nombre Genérico)</th>
                <th class="accent">Lote y Fecha<br>Caducidad</th>
                <th class="accent">Cant.<br>Entregada</th>
                <th class="accent">Firma Recepción<br>Trabajador</th>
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
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <td>09</td>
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
            <tr>
                <td>10</td>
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
            <tr>
                <td>11</td>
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
            <tr>
                <td>12</td>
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
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">2. BALANCE MENSUAL DE INVENTARIO, CADUCIDADES Y REPOSICIÓN (ART. 22)</th>
            </tr>
        </thead>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th class="accent">Ítem</th>
                <th class="accent">Nombre Genérico del Medicamento /<br>Dispositivo Médico</th>
                <th class="accent">Concentración /<br>Presentación</th>
                <th class="accent">Lote</th>
                <th class="accent">Fecha de<br>Caducidad</th>
                <th class="accent">Saldo<br>Inicial</th>
                <th class="accent">Ingresos<br>del Mes</th>
                <th class="accent">Total<br>Descargado</th>
                <th class="accent">Bajas por<br>Caducidad</th>
                <th class="accent">Saldo<br>Final</th>
                <th class="accent">Req.<br>Reposición</th>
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
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <td>09</td>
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
            <tr>
                <td>10</td>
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
            <tr>
                <td>11</td>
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
            <tr>
                <td>12</td>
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
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">3. OBSERVACIONES DE CONTROL SANITARIO, TEMPERATURA/ALMACENAMIENTO Y SOLICITUD DE ADQUISICIÓN:</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <td>
                    <ul>
                        <li>
                            Condiciones de almacenamiento verificadas (Temperatura / Humedad / Cadena de frío si aplica): _________________________________________<br>• Justificación técnica de solicitud de reposición o bajas por caducidad: ______________________________________________________________
                        </li>
                    </ul>
                </td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">RESPONSABLE DE DISPENSACIÓN Y DESCARGO<br>(Art. 22 AM Nro. 00004-2026)</th>
                <th class="accent">APOYO DE ENFERMERÍA / GESTIÓN DE INSUMOS<br>(Aplica en Categorías IV y V)</th>
                <th class="accent">RECEPCIÓN ADMINISTRATIVA / ADQUISICIONES<br>(Para trámite de reposición de stock)</th>
            </tr>
            <tr>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Dr./Dra. [Nombre del Médico Ocupacional]</p>
                    </div>
                    Médico Ocupacional / Director SISAT<br>Reg. ACESS: [Número] | Sello Profesional
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Lic. [Nombre Profesional Enfermería]</p>
                    </div>
                    Profesional de Enfermería SISAT<br>Reg. ACESS: [Número] | Firma
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">[Nombre Responsable Compras / RRHH]</p>
                    </div>
                    Cargo: [Detalle]<br>Fecha de Recepción: ____/____/202__
                </td>
            </tr>
        </tbody>
    </table>
</body>

</html>
