<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CHECKLIST MENSUAL DE INSPECCIÓN DE BOTIQUINES E INSUMOS MÉDICOS (SISAT)</title>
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
                    <p style="text-align: center; font-weight: bold;">CHECKLIST MENSUAL DE INSPECCIÓN DE BOTIQUINES E INSUMOS MÉDICOS (SISAT)</p>
                    <p style="text-align: center; font-size: 8pt; color: gray;">Acuerdo Ministerial Nro. 00004-2026 | Tabla 1 - Componente 6.f (Dotación e inspección) y Art. 22 (Medicamentos y dispositivos médicos)</p>
                </td>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th colspan="2">RAZÓN SOCIAL:</th>
                <td colspan="2"></td>
                <th colspan="2">RUC:</th>
                <td colspan="2"></td>
                <th>CATEGORÍA SISAT:</th>
                <td colspan="2">Categoría III (50-99)</td>
            </tr>
            <tr>
                <th colspan="2">CENTRO DE TRABAJO / ÁREA:</th>
                <td colspan="2"></td>
                <th colspan="2">CÓDIGO / UBICACIÓN BOTIQUÍN:</th>
                <td colspan="2"></td>
                <th>MES / AÑO INSPECCIÓN:</th>
                <td colspan="2"></td>
            </tr>
            <tr>
                <th colspan="2">MÉDICO RESPONSABLE (Art. 22):</th>
                <td colspan="2"></td>
                <th colspan="2">REGISTRO ACESS / SENESCYT:</th>
                <td colspan="2"></td>
                <th>FECHA DE INSPECCIÓN:</th>
                <td colspan="2"></td>
            </tr>
            <tr>
                <th colspan="2">TÉCNICO / MONITOR SST:</th>
                <td colspan="2"></td>
                <th colspan="2">BRIGADISTA CUSTODIO:</th>
                <td colspan="2"></td>
                <th>PRÓXIMA INSPECCIÓN:</th>
                <td colspan="2"></td>
            </tr>
        </tbody>
    </table>

    <table class="wide">
        <tbody>
            <tr>
                <th colspan="11">A. VERIFICACIÓN DE CONDICIONES FÍSICAS, ACCESIBILIDAD Y SEÑALIZACIÓN DEL BOTIQUÍN</th>
            </tr>
            <tr>
                <th class="accent">N°</th>
                <th class="accent" colspan="4">Criterio de Inspección Física y Normativa</th>
                <th class="accent">Cumple</th>
                <th class="accent">No Cumple</th>
                <th class="accent">N/A</th>
                <th class="accent">Observaciones / Acción Correctiva</th>
                <th class="accent">Responsable</th>
                <th class="accent">Fecha Cierre</th>
            </tr>
            <tr>
                <td>1</td>
                <td colspan="4">Ubicación visible, de fácil acceso, libre de obstáculos y debidamente señalizada (cruz verde / blanca).</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>2</td>
                <td colspan="4">Contenedor limpio, seco, hermético, libre de polvo/humedad y con cierre funcional (sin candado con llave extraviada).</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>3</td>
                <td colspan="4">Listado actualizado del contenido adherido en el interior o exterior del botiquín.</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>4</td>
                <td colspan="4">Ausencia de medicamentos caducados, envases deteriorados, abiertos o sin etiqueta legible.</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>5</td>
                <td colspan="4">Disposición exclusiva de medicamentos/dispositivos autorizados y bajo prescripción/custodia médica (Art. 22).</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>6</td>
                <td colspan="4">Registro de uso y descargo mensual disponible y firmado por el Médico Responsable (Art. 22).</td>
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
                <th colspan="11">B. INVENTARIO DE DISPOSITIVOS MÉDICOS, INSUMOS DE CURACIÓN Y MEDICAMENTOS AUTORIZADOS (ART. 22)</th>
            </tr>
            <tr>
                <th class="accent">Ítem</th>
                <th class="accent">Descripción Genérica / Dispositivo Médico</th>
                <th class="accent">Presentación</th>
                <th class="accent">Stock Mínimo</th>
                <th class="accent">Stock Actual</th>
                <th class="accent">Déficit / Reponer</th>
                <th class="accent">N° Lote</th>
                <th class="accent">Fecha Caducidad</th>
                <th class="accent">Semáforo Caducidad</th>
                <th class="accent">Estado Envase</th>
                <th class="accent">Observaciones</th>
            </tr>
            <tr>
                <td>1</td>
                <td>Gasas estériles individuales (10x10 cm)</td>
                <td>Sobre x 5 und</td>
                <td>20</td>
                <td>20</td>
                <td></td>
                <td>L-2026A</td>
                <td>2028-06-30</td>
                <td></td>
                <td>Íntegro</td>
                <td></td>
            </tr>
            <tr>
                <td>2</td>
                <td>Apósitos estériles absorbentes</td>
                <td>Unidad</td>
                <td>10</td>
                <td>10</td>
                <td></td>
                <td>L-2026B</td>
                <td>2028-05-15</td>
                <td></td>
                <td>Íntegro</td>
                <td></td>
            </tr>
            <tr>
                <td>3</td>
                <td>Venda elástica (5 cm y 10 cm)</td>
                <td>Rollo</td>
                <td>6</td>
                <td>6</td>
                <td></td>
                <td>L-2026C</td>
                <td>2029-01-20</td>
                <td></td>
                <td>Íntegro</td>
                <td></td>
            </tr>
            <tr>
                <td>4</td>
                <td>Venda triangular de algodón (cabestrillo)</td>
                <td>Unidad</td>
                <td>4</td>
                <td>4</td>
                <td></td>
                <td>N/A</td>
                <td>2030-12-31</td>
                <td></td>
                <td>Íntegro</td>
                <td></td>
            </tr>
            <tr>
                <td>5</td>
                <td>Esparadrapo hipoalergénico microporoso</td>
                <td>Rollo</td>
                <td>4</td>
                <td>4</td>
                <td></td>
                <td>L-2026D</td>
                <td>2028-08-10</td>
                <td></td>
                <td>Íntegro</td>
                <td></td>
            </tr>
            <tr>
                <td>6</td>
                <td>Curitas / bandas adhesivas estériles</td>
                <td>Caja x 50</td>
                <td>2</td>
                <td>2</td>
                <td></td>
                <td>L-2026E</td>
                <td>2028-09-01</td>
                <td></td>
                <td>Íntegro</td>
                <td></td>
            </tr>
            <tr>
                <td>7</td>
                <td>Guantes de examinación nitrilo (tallas M/L)</td>
                <td>Caja x 100</td>
                <td>1</td>
                <td>1</td>
                <td></td>
                <td>L-2026F</td>
                <td>2028-11-30</td>
                <td></td>
                <td>Íntegro</td>
                <td></td>
            </tr>
            <tr>
                <td>8</td>
                <td>Mascarillas quirúrgicas desechables</td>
                <td>Caja x 50</td>
                <td>1</td>
                <td>1</td>
                <td></td>
                <td>L-2026G</td>
                <td>2028-10-15</td>
                <td></td>
                <td>Íntegro</td>
                <td></td>
            </tr>
            <tr>
                <td>9</td>
                <td>Solución salina fisiológica 0.9% (250/500 ml)</td>
                <td>Frasco</td>
                <td>4</td>
                <td>4</td>
                <td></td>
                <td>L-2026H</td>
                <td>2027-12-31</td>
                <td></td>
                <td>Íntegro</td>
                <td></td>
            </tr>
            <tr>
                <td>10</td>
                <td>Antiséptico tópico (Clorhexidina / Povidona)</td>
                <td>Frasco 120 ml</td>
                <td>2</td>
                <td>2</td>
                <td></td>
                <td>L-2026I</td>
                <td>2027-09-30</td>
                <td></td>
                <td>Íntegro</td>
                <td></td>
            </tr>
            <tr>
                <td>11</td>
                <td>Alcohol antiséptico al 70%</td>
                <td>Frasco 250 ml</td>
                <td>2</td>
                <td>2</td>
                <td></td>
                <td>L-2026J</td>
                <td>2028-04-30</td>
                <td></td>
                <td>Íntegro</td>
                <td></td>
            </tr>
            <tr>
                <td>12</td>
                <td>Termómetro digital clínico</td>
                <td>Unidad</td>
                <td>2</td>
                <td>2</td>
                <td></td>
                <td>N/A</td>
                <td>2030-12-31</td>
                <td></td>
                <td>Íntegro</td>
                <td></td>
            </tr>
            <tr>
                <td>13</td>
                <td>Tijera de trauma / punta roma</td>
                <td>Unidad</td>
                <td>1</td>
                <td>1</td>
                <td></td>
                <td>N/A</td>
                <td>2030-12-31</td>
                <td></td>
                <td>Íntegro</td>
                <td></td>
            </tr>
            <tr>
                <td>14</td>
                <td>Pinza de disección sin dientes</td>
                <td>Unidad</td>
                <td>1</td>
                <td>1</td>
                <td></td>
                <td>N/A</td>
                <td>2030-12-31</td>
                <td></td>
                <td>Íntegro</td>
                <td></td>
            </tr>
            <tr>
                <td>15</td>
                <td>Linterna pupilar / de exploración</td>
                <td>Unidad</td>
                <td>1</td>
                <td>1</td>
                <td></td>
                <td>N/A</td>
                <td>2030-12-31</td>
                <td></td>
                <td>Íntegro</td>
                <td></td>
            </tr>
            <tr>
                <td>16</td>
                <td>Manta térmica aluminizada de emergencia</td>
                <td>Unidad</td>
                <td>2</td>
                <td>2</td>
                <td></td>
                <td>N/A</td>
                <td>2030-12-31</td>
                <td></td>
                <td>Íntegro</td>
                <td></td>
            </tr>
            <tr>
                <td>17</td>
                <td>Bolsas rojas para desechos infecciosos</td>
                <td>Paquete x 10</td>
                <td>1</td>
                <td>1</td>
                <td></td>
                <td>N/A</td>
                <td>2030-12-31</td>
                <td></td>
                <td>Íntegro</td>
                <td></td>
            </tr>
            <tr>
                <td>18</td>
                <td>Medicamentos autorizados bajo custodia médica (Detallar)</td>
                <td>Según protocolo</td>
                <td>0</td>
                <td>0</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <th colspan="3">TOTALES DE CONTROL DE BOTIQUÍN</th>
                <th></th>
                <th></th>
                <th></th>
                <th colspan="5"></th>
            </tr>
        </tbody>
    </table>

    <p class="note">
        Nota Legal (Art. 22 AM 00004-2026): Solo el profesional médico está facultado para solicitar la adquisición de medicamentos y dispositivos médicos para el establecimiento de salud o botiquines, así como realizar su prescripción, administración y descargo mensual.
    </p>

    <table class="wide">
        <tbody>
            <tr>
                <td colspan="4" style="height: 20px;"></td>
                <td colspan="4" style="height: 20px;"></td>
                <td colspan="3" style="height: 20px;"></td>
            </tr>
            <tr>
                <th colspan="4">MÉDICO RESPONSABLE (Firma y Sello ACESS)</th>
                <th colspan="4">TÉCNICO / MONITOR SST (Firma)</th>
                <th colspan="3">BRIGADISTA / CUSTODIO (Firma)</th>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent" colspan="10">CHECKLIST MENSUAL DE INSPECCIÓN DE EQUIPOS DE EMERGENCIA, CONTRA INCENDIOS Y RESCATE</th>
            </tr>
            <tr>
                <th class="accent" colspan="10">Acuerdo Ministerial Nro. 00004-2026 | Tabla 1 - Componente 6.f (Inspección periódica de equipos de respuesta ante emergencias)</th>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th colspan="2">RAZÓN SOCIAL:</th>
                <td colspan="2"></td>
                <th colspan="2">ÁREA / PLANTA:</th>
                <td colspan="2"></td>
                <th>MES / AÑO:</th>
                <td></td>
            </tr>
            <tr>
                <th colspan="2">TÉCNICO / MONITOR SST:</th>
                <td colspan="2"></td>
                <th colspan="2">JEFE DE BRIGADAS:</th>
                <td colspan="2"></td>
                <th>FECHA INSPECCIÓN:</th>
                <td></td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">N°</th>
                <th class="accent">Categoría / Equipo de Emergencia</th>
                <th class="accent">Código / Ubicación</th>
                <th class="accent">Señalética y Acceso</th>
                <th class="accent">Integridad Física / Manómetro</th>
                <th class="accent">Sello / Seguridad</th>
                <th class="accent">Vigencia / Recarga / Prueba</th>
                <th class="accent">Estado Operativo</th>
                <th class="accent">Acción Correctiva</th>
                <th class="accent">Responsable / Plazo</th>
            </tr>
            <tr>
                <td>1</td>
                <td>Extintor PQS / CO2 / Agua - Unidad 01</td>
                <td>Área Operativa 1</td>
                <td>Conforme</td>
                <td>Conforme</td>
                <td>Conforme</td>
                <td>Vigente</td>
                <td><b>OPERATIVO</b></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>2</td>
                <td>Extintor PQS / CO2 / Agua - Unidad 02</td>
                <td>Área Administrativa</td>
                <td>Conforme</td>
                <td>Conforme</td>
                <td>Conforme</td>
                <td>Vigente</td>
                <td><b>OPERATIVO</b></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>3</td>
                <td>Gabinete Contra Incendios (BIE / Manguera / Pitón)</td>
                <td>Pasillo Principal</td>
                <td>Conforme</td>
                <td>Conforme</td>
                <td>Conforme</td>
                <td>Vigente</td>
                <td><b>OPERATIVO</b></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>4</td>
                <td>Sistema de Detección y Alarma Sonora / Estroboscópica</td>
                <td>Central / Planta</td>
                <td>Conforme</td>
                <td>Conforme</td>
                <td>N/A</td>
                <td>Vigente</td>
                <td><b>OPERATIVO</b></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>5</td>
                <td>Camilla Rígida (FEL) + Inmovilizador Cervical + Araña</td>
                <td>Tópico / Enfermería</td>
                <td>Conforme</td>
                <td>Conforme</td>
                <td>N/A</td>
                <td>Vigente</td>
                <td><b>OPERATIVO</b></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>6</td>
                <td>Silla de Ruedas / Camilla de Traslado</td>
                <td>Tópico / Enfermería</td>
                <td>Conforme</td>
                <td>Conforme</td>
                <td>N/A</td>
                <td>Vigente</td>
                <td><b>OPERATIVO</b></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>7</td>
                <td>Desfibrilador Externo Automático (DEA) + Parches/Batería</td>
                <td>Tópico / Recepción</td>
                <td>Conforme</td>
                <td>Conforme</td>
                <td>Conforme</td>
                <td>Vigente</td>
                <td><b>OPERATIVO</b></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>8</td>
                <td>Ducha de Emergencia y Lavaojos Ocular</td>
                <td>Área Químicos / Lab.</td>
                <td>Conforme</td>
                <td>Conforme</td>
                <td>N/A</td>
                <td>Vigente</td>
                <td><b>OPERATIVO</b></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>9</td>
                <td>Kit de Control de Derrames Químicos / Biológicos</td>
                <td>Bodega / Taller</td>
                <td>Conforme</td>
                <td>Conforme</td>
                <td>Conforme</td>
                <td>Vigente</td>
                <td><b>OPERATIVO</b></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>10</td>
                <td>Luces de Emergencia y Salidas de Evacuación</td>
                <td>Rutas de Escape</td>
                <td>Conforme</td>
                <td>Conforme</td>
                <td>N/A</td>
                <td>Vigente</td>
                <td><b>OPERATIVO</b></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>11</td>
                <td>Equipos de Comunicación de Brigadas (Radios / Megáfono)</td>
                <td>Garita / SST</td>
                <td>Conforme</td>
                <td>Conforme</td>
                <td>N/A</td>
                <td>Vigente</td>
                <td><b>OPERATIVO</b></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>12</td>
                <td>EPP de Brigadistas (Cascos, guantes, chalecos, linternas)</td>
                <td>Estación Brigada</td>
                <td>Conforme</td>
                <td>Conforme</td>
                <td>N/A</td>
                <td>Vigente</td>
                <td><b>OPERATIVO</b></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <th colspan="7">RESUMEN DE OPERATIVIDAD DE EQUIPOS DE EMERGENCIA</th>
                <th colspan="3"></th>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <td colspan="5" style="height: 20px;"></td>
                <td colspan="5" style="height: 20px;"></td>
            </tr>
            <tr>
                <th colspan="5">TÉCNICO / MONITOR SST (Firma)</th>
                <th colspan="5">JEFE DE BRIGADA / MÉDICO OCUPACIONAL (Firma)</th>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent" colspan="8">CHECKLIST MENSUAL DE INSPECCIÓN DE VEHÍCULOS DE EMERGENCIA / AMBULANCIA</th>
            </tr>
            <tr>
                <th class="accent" colspan="8">Acuerdo Ministerial Nro. 00004-2026 | Tabla 1 - Componente 6.f (Aplica si el centro dispone de ambulancia o vehículo de evacuación médica)</th>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th colspan="2">RAZÓN SOCIAL:</th>
                <td></td>
                <th colspan="2">TIPO VEHÍCULO / PLACA:</th>
                <td></td>
                <th>KILOMETRAJE:</th>
                <td></td>
            </tr>
            <tr>
                <th colspan="2">CONDUCTOR ASIGNADO:</th>
                <td></td>
                <th colspan="2">LICENCIA VIGENTE / TIPO:</th>
                <td></td>
                <th>PERMISO ACESS AMBULANCIA:</th>
                <td></td>
            </tr>
            <tr>
                <th colspan="2">MÉDICO / ENFERMERÍA:</th>
                <td></td>
                <th colspan="2">TÉCNICO SST:</th>
                <td></td>
                <th>FECHA INSPECCIÓN:</th>
                <td></td>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">N°</th>
                <th class="accent">Sistema / Elemento Verificado</th>
                <th class="accent">Subsistema</th>
                <th class="accent">Cumple</th>
                <th class="accent">No Cumple</th>
                <th class="accent">N/A</th>
                <th class="accent">Observaciones / Novedades</th>
                <th class="accent">Responsable / Plazo</th>
            </tr>
            <tr>
                <td>1</td>
                <td>Documentación habilitante vigente (Matrícula, RTV, Permiso ACESS /MSP si es ambulancia)</td>
                <td>Legal</td>
                <td>X</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>2</td>
                <td>Nivel de combustible superior a 3/4 de tanque de forma permanente</td>
                <td>Mecánico</td>
                <td>X</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>3</td>
                <td>Niveles de fluidos (aceite motor, líquido frenos, refrigerante, dirección hidráulica)</td>
                <td>Mecánico</td>
                <td>X</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>4</td>
                <td>Estado y presión de neumáticos (incluye llanta de emergencia, gata y llave de ruedas)</td>
                <td>Mecánico</td>
                <td>X</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>5</td>
                <td>Sistema de frenos, dirección, suspensión y batería</td>
                <td>Mecánico</td>
                <td>X</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>6</td>
                <td>Luces externas/internas, baliza/circulina de emergencia y sirena acústica operativos</td>
                <td>Señalización</td>
                <td>X</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>7</td>
                <td>Extintor vehicular vigente, triángulos de seguridad y botiquín vehicular</td>
                <td>Seguridad</td>
                <td>X</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>8</td>
                <td>Limpieza, desinfección y bioseguridad de cabina asistencial</td>
                <td>Sanitario</td>
                <td>X</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>9</td>
                <td>Cilindro de oxígeno medicinal cargado (&gt;1000 PSI), manómetro y flujómetro operativos</td>
                <td>Biomédico</td>
                <td>X</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>10</td>
                <td>Camilla telescópica con cinturones de sujeción, tabla espinal y collarines</td>
                <td>Biomédico</td>
                <td>X</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>11</td>
                <td>Monitor de signos vitales / tensiómetro / pulsioxímetro / glucómetro operativos</td>
                <td>Biomédico</td>
                <td>X</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>12</td>
                <td>Maletín de vía aérea (BVM/Ambú adulto, cánulas, aspirador portátil)</td>
                <td>Biomédico</td>
                <td>X</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <th colspan="3">PORCENTAJE DE CUMPLIMIENTO VEHICULAR</th>
                <th></th>
                <th></th>
                <th></th>
                <th colspan="2"></th>
            </tr>
        </tbody>
    </table>

    <table>
        <tbody>
            <tr>
                <td colspan="3" style="height: 20px;"></td>
                <td colspan="3" style="height: 20px;"></td>
                <td colspan="2" style="height: 20px;"></td>
            </tr>
            <tr>
                <th colspan="3">CONDUCTOR / OPERADOR (Firma)</th>
                <th colspan="3">MÉDICO / ENFERMERÍA (Firma)</th>
                <th colspan="2">TÉCNICO SST (Firma)</th>
            </tr>
        </tbody>
    </table>
</body>

</html>
