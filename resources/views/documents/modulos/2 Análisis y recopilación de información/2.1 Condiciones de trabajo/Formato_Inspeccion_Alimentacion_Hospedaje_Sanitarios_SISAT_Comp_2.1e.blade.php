<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FORMATO DE INSPECCIÓN Y SEGUIMIENTO DE SERVICIOS DE ALIMENTACIÓN, HOSPEDAJE E INSTALACIONES SANITARIAS</title>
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
                    <p style="text-align: center; font-weight: bold;">FORMATO DE INSPECCIÓN Y SEGUIMIENTO DE SERVICIOS DE ALIMENTACIÓN, HOSPEDAJE E INSTALACIONES SANITARIAS</p>
                    <p style="text-align: center; font-size: 8pt; color: gray;">Componente 2.1.e (Tabla 1 Art. 15) | Art. 11.10 | Aplicable: Cat. II, III, IV y V<br>Líder / Apoyo:<br>Salud / Técnico SST</p>
                </td>
                <th style="width: 25%;">Código: SISAT-FOR-2.1e-01</th>
            </tr>
            <tr>
                <th>Versión / Fecha: V1.0 / ___/___/202_</th>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th class="accent">1. DATOS GENERALES DE LA INSPECCIÓN Y CATEGORÍA SISAT</th>
            </tr>
        </thead>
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
                <th>Centro de Trabajo / Sede:</th>
                <td>[Nombre / Dirección]</td>
                <th>Fecha y Hora:</th>
                <td>[DD/MM/AAAA - HH:MM]</td>
            </tr>
            <tr>
                <th>Categoría SISAT:</th>
                <td>[ ] Cat. II [ ] Cat. III [ ] Cat. IV [ ] Cat. V</td>
                <th>Tipo de Inspección:</th>
                <td>[ ] Programada [ ] Seguimiento [ ] Extraordinaria</td>
            </tr>
            <tr>
                <th>Profesional de Salud (Líder):</th>
                <td>[Nombre / Registro ACESS]</td>
                <th>Técnico / Monitor SST (Apoyo):</th>
                <td>[Nombre / Registro]</td>
            </tr>
        </tbody>
    </table>

    <p class="note">
        Criterios de Evaluación: C = Cumple | NC = No Cumple (requiere acción correctiva) | CP = Cumple Parcialmente | NA = No Aplica en el centro de trabajo.
    </p>

    <table>
        <thead>
            <tr>
                <th class="accent">2. SERVICIOS DE ALIMENTACIÓN Y COMEDORES (Art. 11.10 / Comp. 2.1.e)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">N°</th>
                <th class="accent">Parámetro Higiénico-Sanitario a Verificar</th>
                <th class="accent">C</th>
                <th class="accent">NC</th>
                <th class="accent">CP</th>
                <th class="accent">NA</th>
                <th class="accent">Observaciones / Hallazgos Evidenciados</th>
            </tr>
            <tr>
                <th>1</th>
                <td>Permiso de funcionamiento sanitario vigente del servicio de alimentación/catering y cumplimiento normativa (Art. 11.10).</td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>2</th>
                <td>Certificados de salud vigentes y carnet/capacitación en manipulación higiénica de alimentos del personal de cocina.</td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>3</th>
                <td>Uso adecuado de indumentaria limpia (cofia, mascarilla, delantal, calzado antideslizante) y ausencia de joyas/lesiones cutáneas.</td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>4</th>
                <td>Infraestructura física del comedor y cocina: pisos, paredes y techos lavables, íntegros, sin humedad ni grietas.</td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>5</th>
                <td>Ventilación, extracción de humos/vapores e iluminación adecuadas en áreas de preparación y consumo de alimentos.</td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>6</th>
                <td>Suministro permanente de agua potable segura (control de cloro residual / análisis microbiológico periódico).</td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>7</th>
                <td>Almacenamiento adecuado de materias primas: separación de secos, refrigerados (0–4 °C) y congelados (≤ -18 °C) con registros.</td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>8</th>
                <td>Separación estricta entre alimentos crudos y cocidos; ausencia de productos caducados o envases abollados/oxidados.</td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>9</th>
                <td>Almacenamiento aislado y rotulado de productos químicos de limpieza y desinfección (fuera del área de alimentos).</td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>10</th>
                <td>Disponibilidad de lavamanos exclusivos con agua, jabón líquido, gel desinfectante y toallas desechables/secador.</td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>11</th>
                <td>Manejo sanitario de desechos sólidos: recipientes con tapa accionada a pedal, fundas plásticas y evacuación frecuente.</td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>12</th>
                <td>Programa vigente de control integrado de plagas (desratización/desinsectación) con certificados y ausencia de vectores.</td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
        </tbody>
    </table>

    <h3>3. SERVICIOS DE HOSPEDAJE / ALOJAMIENTO (Si aplica en el centro de trabajo)</h3>

    <table>
        <tbody>
            <tr>
                <th class="accent">N°</th>
                <th class="accent">Parámetro Higiénico-Sanitario a Verificar</th>
                <th class="accent">C</th>
                <th class="accent">NC</th>
                <th class="accent">CP</th>
                <th class="accent">NA</th>
                <th class="accent">Observaciones / Hallazgos Evidenciados</th>
            </tr>
            <tr>
                <th>1</th>
                <td>Aplica servicio de hospedaje/campamento en el centro de trabajo: [ ] SÍ (Completar) [ ] NO (Marcar NA en ítems)</td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>2</th>
                <td>Condiciones estructurales de dormitorios: ventilación natural/mecánica, iluminación y aislamiento térmico/acústico adecuado.</td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>3</th>
                <td>Densidad de ocupación y distanciamiento adecuado entre camas/literas, sin hacinamiento y con acceso seguro.</td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>4</th>
                <td>Estado higiénico de colchones, almohadas y lencería (sábanas/frazadas limpias, recambio periódico documentado).</td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>5</th>
                <td>Orden, limpieza diaria y ausencia de humedad, moho o plagas en habitaciones y áreas comunes de descanso.</td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>6</th>
                <td>Disponibilidad de casilleros/armarios individuales para ropa de calle y separación de ropa de trabajo contaminada.</td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>7</th>
                <td>Acceso permanente a agua potable y sistemas seguros de detección de humo/extintores en áreas de alojamiento.</td>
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
                <th class="accent">4. INSTALACIONES SANITARIAS, BATERÍAS Y VESTUARIOS</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">N°</th>
                <th class="accent">Parámetro Higiénico-Sanitario a Verificar</th>
                <th class="accent">C</th>
                <th class="accent">NC</th>
                <th class="accent">CP</th>
                <th class="accent">NA</th>
                <th class="accent">Observaciones / Hallazgos Evidenciados</th>
            </tr>
            <tr>
                <th>1</th>
                <td>Dotación suficiente de inodoros, urinarios y lavamanos según número de trabajadores y separados por sexo.</td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>2</th>
                <td>Disponibilidad de duchas funcionales con agua fría/caliente (obligatorio en actividades con exposición a contaminantes/suciedad).</td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>3</th>
                <td>Estado operativo e higiénico de aparatos sanitarios, grifería, desagües y ausencia de fugas o malos olores.</td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>4</th>
                <td>Abastecimiento continuo de insumos de higiene: papel higiénico, jabón líquido y sistema higiénico de secado de manos.</td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>5</th>
                <td>Vestuarios limpios, ventilados y con casilleros individuales suficientes para el personal operativo.</td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <th>6</th>
                <td>Cronograma de limpieza y desinfección diaria de baterías sanitarias y vestuarios visible y verificado con firmas.</td>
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
                <th class="accent">5. PLAN DE SEGUIMIENTO Y CIERRE DE HALLAZGOS (NO CONFORMIDADES)</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th class="accent">Ítem</th>
                <th class="accent">Hallazgo / No Conformidad</th>
                <th class="accent">Acción Correctiva Requerida</th>
                <th class="accent">Responsable</th>
                <th class="accent">Fecha Plazo</th>
                <th class="accent">Estado</th>
            </tr>
            @foreach (range(1, 6) as $i)
                <tr>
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
                <th class="accent">6. DICTAMEN SANITARIO Y FIRMAS DE RESPONSABILIDAD</th>
            </tr>
        </thead>
    </table>

    <table>
        <tbody>
            <tr>
                <th colspan="3">Calificación General: [ ] APROBADO (≥ 90%) [ ] CONDICIONADO (75% - 89%) [ ] CRÍTICO / RECHAZADO (&lt; 75%)<br>Fecha programada de próxima inspección de seguimiento: ____ / ____ / 202__</th>
            </tr>
            <tr>
                <th>INSPECCIONADO POR (Líder):</th>
                <th>CON EL APOYO DE:</th>
                <th>RECIBIDO / RESPONSABLE DE ÁREA:</th>
            </tr>
            <tr>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Profesional de la Salud (SISAT)</p>
                    </div>
                    Reg. ACESS:
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Monitor / Técnico de SST</p>
                    </div>
                    Registro:
                </td>
                <td>
                    <div style="text-align: center;">
                        <p class="sign">Admin. Comedor / RRHH / Gerencia</p>
                    </div>
                    Cargo:
                </td>
            </tr>
        </tbody>
    </table>
</body>

</html>
