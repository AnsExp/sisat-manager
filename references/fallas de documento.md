# Fallas de documento — Orientación y planificación

Este análisis compara cada plantilla de `resources/views/documents/activities/` con los datos que guarda su actividad en `resources/views/pages/sisat/guidance-planning/`. Para cada documento indica qué se puede llenar hoy y qué falta.

Leyenda:
- ✅ **Se llena hoy:** el sistema ya tiene el dato.
- 🟡 **Dato existente:** el sistema lo tiene, pero la plantilla no lo usa o está en otra actividad.
- ❌ **No existe:** hay que crear el campo o el formulario.

---

## Resumen general

| Documento | Datos que usa la plantilla | ¿Se puede llenar? |
|---|---|---|
| Diagnóstico general | Empresa y empleados | Solo en parte (secciones 1 y 2) |
| Revisión de datos | Ninguno (todo es texto fijo) | No. La actividad guarda casos, pero sin los campos que pide la plantilla |
| Planificación de gestión | Ninguno (todo es texto fijo) | No. La actividad guarda cambios, pero sin los campos que pide la plantilla |
| Diagnóstico mental | Ninguno (todo es texto fijo) | No. La actividad solo guarda un PDF por trabajador |
| Diagnóstico físico | Ninguno (todo es texto fijo) | No. La actividad solo guarda un PDF por trabajador |
| Mapeo de procesos | Datos de ejemplo fijos | No. La plantilla es una copia del certificado ocupacional |

**Problema de fondo:** las actividades guardan **evidencias** (un PDF con su tipo y su fecha) o **casos con etapas** (fecha más texto libre). Las plantillas piden **datos estructurados**: códigos CIE-10, aptitud, signos vitales, puntajes, días perdidos o factores de riesgo. Mientras esos datos no se registren como campos, el sistema no puede llenar los documentos.

---

## 0. Datos comunes que faltan en todos los documentos

Casi todos los documentos repiten estos datos en el encabezado y las firmas. Conviene guardarlos **una sola vez por empresa**, o en una configuración del sistema.

| Dato | Dónde se usa | Estado |
|---|---|---|
| Razón social, RUC, dirección, CIIU, categoría SISAT | Todos | ✅ Existen (`companies`, `ciius`, `CompanyCategory::fromCompany`) |
| Provincia, cantón y parroquia | Revisión de datos | ❌ Solo existe `address` como texto libre |
| Representante legal (nombre, C.I. y cargo) | General, Revisión de datos, Planificación, Mapeo | ❌ |
| Médico ocupacional responsable (nombre, C.I. y registro ACESS/SENESCYT) | Todos | ❌ |
| Técnico o monitor SST (nombre, C.I. y registro MDT) | Revisión de datos, Planificación, Mapeo | ❌ |
| Psicólogo clínico-laboral (nombre y registro) | Diagnóstico mental | ❌ |
| Registro ACESS/MDT de la empresa | Diagnóstico general | ❌ |
| Período evaluado (desde y hasta) | General, Revisión de datos | ❌ Se podría pedir al exportar |
| Fecha de emisión o de aprobación | Todos | 🟡 Se puede usar la fecha de exportación |
| Centro de trabajo o sede | Revisión de datos, Planificación | 🟡 Se puede usar el área (`workspaces`) o la dirección |

**Datos que faltan en el trabajador** (tabla `employees`), usados por los diagnósticos individuales:

| Dato | Estado |
|---|---|
| Nombres, cédula, fecha de nacimiento, edad, sexo, área y cargo | ✅ Existen |
| Estado civil y cargas familiares | ❌ |
| Nivel de instrucción | ❌ |
| Fecha de ingreso al puesto (para calcular la antigüedad) | ❌ |
| Grupo de atención prioritaria (embarazo, lactancia, discapacidad, enfermedad catastrófica) | 🟡 Existe en la actividad *Seguimiento de grupos vulnerables* (`vulnerable_groups_followup`, campo `condicion`) |
| Grupo de exposición similar (GES) asignado | ❌ No existe ninguna relación entre el trabajador y un GES |

---

## 1. Diagnóstico general de salud en el trabajo

- **Plantilla:** `documents/activities/general-diagnosis.blade.php`
- **Qué guarda la actividad:** por cada trabajador, un PDF, su tipo de evaluación (Ingreso, Periódico, Reintegro o Retiro) y la fecha.

| Sección | Estado | Qué falta |
|---|---|---|
| 1. Datos generales | 🟡 | Ver la sección 0: período, representante legal, registro ACESS/MDT y médico responsable |
| 2. Sexo, edad, área y cargo | ✅ | Ya se calcula a partir de los empleados |
| 2. Grupos de atención prioritaria | 🟡 | Contar desde *Seguimiento de grupos vulnerables* |
| 2. Total de población (`[N]`) | 🟡 | Se calcula; hoy está escrito a mano |
| 3. Grupos de exposición (GES) | ❌ | Catálogo de GES por empresa: código, nombre, cargos incluidos, número de trabajadores y factores de riesgo predominantes. Hoy son 4 filas de ejemplo fijas. |
| 4.1 Evaluaciones ejecutadas por tipo | 🟡 | Contar los resultados de esta actividad por `evaluation.type` |
| 4.1 Evaluaciones programadas | 🟡 | Sacarlas de las actividades `preemployment_medical_exam`, `periodic_medical_exam`, `reintegration_medical_exam` y `exit_medical_exam` |
| 4.1 Evaluaciones especiales | ❌ | `EvaluationType` no tiene un tipo "Especial" (vulnerables o cambio de puesto) |
| 4.1 Aptitud laboral | 🟡 | `medical_psychological_evaluation` guarda la aptitud con 3 opciones, pero la plantilla pide 4: falta **"Apto en observación"** |
| 4.2 Morbilidad CIE-10 | ❌ | Diagnósticos por evaluación: código CIE-10, descripción y origen (común, laboral o mixto) |
| 4.3 Audiometría, espirometría y laboratorio | ❌ | Por evaluación: si se hizo el examen, si el resultado es normal o alterado, y una observación |
| 4.3 Inmunizaciones | 🟡 | Sacarlas de `immunization_program` (vacuna y dosis) |
| 4.3 Hábitos (tabaco, alcohol, sedentarismo) | ❌ | |
| 5. Accidentes y enfermedades profesionales | 🟡 | Sacarlos de `work_accidents_records`, `occupational_diseases_records` o de *Revisión de datos* |
| 5. Días perdidos y horas-hombre trabajadas | ❌ | Sin estos dos datos no se pueden calcular el índice de frecuencia, el de gravedad ni la tasa de ausentismo |
| 5. Horas de ausencia médica y horas programadas | ❌ | |
| 6. Infraestructura y cumplimiento | ❌ | Formulario con 6 filas: estado (Cumple, Parcial, No cumple) y una observación |
| 7. Conclusiones | ❌ | Texto libre del médico |
| 8. Firmas | ❌ | Ver la sección 0 |

**Errores en lo que ya se calcula:**
- Los porcentajes dividen entre el total de empleados, así que la plantilla falla si la empresa no tiene ninguno.
- Los rangos de edad pierden personas: "18 a 29" no incluye a quien tiene 29 años y algunos meses, y lo mismo pasa en los otros rangos.
- El sexo "Otro" o vacío no se cuenta en ninguna fila, así que los porcentajes no suman 100%.

---

## 2. Revisión de datos de enfermedades profesionales y accidentes de trabajo

- **Plantilla:** `documents/activities/data-review.blade.php`. No usa ningún dato: todo es texto de ejemplo.
- **Qué guarda la actividad:** un caso con su tipo (accidente, enfermedad ocupacional o incidente), el trabajador, la fecha y una descripción. Después pasa por las etapas Registrado → Clasificado → Analizado; cada etapa guarda una fecha, un detalle en texto libre y un PDF opcional.

| Sección | Estado | Qué falta |
|---|---|---|
| 1. Datos generales | 🟡 | Ver la sección 0. El total de hombres y mujeres se puede calcular. |
| 1. Fuentes verificadas (6 casillas) | ❌ | Lista de fuentes revisadas, marcadas sí o no |
| 2. Accidentes: código, fecha, área, puesto y tipo | 🟡 | Existen en el caso (fecha, tipo y, a través del trabajador, área y cargo). Falta generar el código AT-01, AT-02, etc. |
| 2. Agente o mecanismo de lesión | ❌ | Hoy solo está en el texto libre de la etapa "Clasificado" |
| 2. Código CIE-10 | ❌ | |
| 2. Días de baja | ❌ | |
| 2. Reporte al IESS (sí o no, y número de trámite) | ❌ | |
| 3. Enfermedades: código, fecha, área y puesto | 🟡 | Igual que en los accidentes |
| 3. Factor de riesgo asociado | ❌ | |
| 3. Código CIE-10 | ❌ | |
| 3. Estado del caso (presuntivo, en el SGRT o calificada) | ❌ | Las etapas actuales (Registrado, Clasificado, Analizado) no equivalen a estos estados |
| 3. Reubicación o restricción aplicada | ❌ | |
| 4. Horas-hombre trabajadas, período actual y anterior | ❌ | |
| 4. Índices de frecuencia y de gravedad, y tasa de riesgo | ❌ | Dependen de los días de baja y de las horas-hombre |
| 4. Tasa de incidencia de enfermedades profesionales | 🟡 | Se cuentan los casos, pero falta el número de trabajadores expuestos (requiere los GES) |
| 4. Tasa de ausentismo médico | ❌ | |
| 5. Causas y brechas | 🟡 | La etapa "Analizado" las guarda como texto libre. Faltan las casillas de brechas y las áreas o GES críticos. |
| 6. Plan de acción | ❌ | Lista de acciones: hallazgo, acción, área, responsable, fecha límite y estado |
| 7. Firmas | ❌ | Ver la sección 0 |

---

## 3. Planificación de la gestión preventiva

- **Plantilla:** `documents/activities/management-planning.blade.php`. No usa ningún dato: todo es texto de ejemplo.
- **Qué guarda la actividad:** un cambio con su tipo, el trabajador que lo solicita, la fecha y una descripción. Después pasa por las etapas Solicitado → Evaluado → Medidas definidas → Autorizado; cada etapa guarda una fecha, un detalle en texto libre y un PDF opcional.

| Sección | Estado | Qué falta |
|---|---|---|
| 1. Datos generales | 🟡 | Ver la sección 0. La categoría está escrita a mano como "Categoría IV" y debería calcularse. |
| 1. Fecha de planificación | ✅ | La fecha del caso |
| 1. Fecha prevista de ejecución | ❌ | |
| 2. Tipo de intervención | 🟡 | La plantilla tiene **6 tipos** y `ManagementPlanningType` solo tiene **4**. Faltan "Inicio de nuevas actividades / proyecto" y "Nuevas sustancias químicas o agentes biológicos". Además, la plantilla permite marcar varios tipos y la actividad guarda uno solo. |
| 2. Descripción técnica | ✅ | La descripción del caso |
| 2. Trabajadores directos y contratistas | ❌ | |
| 2. Puestos o GES involucrados | ❌ | |
| 3. Peligros por factor de riesgo (6 filas) | ❌ | Por factor: fuente, puestos expuestos, efectos y nivel (bajo, medio o alto). Hoy solo está en el texto libre de la etapa "Evaluado". |
| 4. Plan preventivo (7 ámbitos) | ❌ | Por ámbito: acción, responsable, evidencia, fecha límite y estado. Hoy solo está en el texto libre de la etapa "Medidas definidas". |
| 4. Resumen de avance (total, ejecutadas y %) | ❌ | Depende de lo anterior |
| 5. Autorización y firmas | 🟡 | La etapa "Autorizado" da la fecha. Faltan los nombres y registros (ver la sección 0). |

---

## 4. Diagnóstico individual de salud mental

- **Plantilla:** `documents/activities/mental-diagnosis.blade.php`. No usa ningún dato.
- **Qué guarda la actividad:** por cada trabajador, un PDF, su tipo de evaluación y la fecha.

Es un documento **por trabajador**: se genera uno para cada empleado.

| Sección | Estado | Qué falta |
|---|---|---|
| 1. Empresa, RUC, categoría y área | 🟡 | Existen, pero no están conectados |
| 1. Nombres, cédula, fecha de nacimiento, edad y sexo | 🟡 | Existen, pero no están conectados |
| 1. Estado civil, cargas e instrucción | ❌ | Ver la sección 0 |
| 1. Puesto o GES | 🟡 | El cargo existe; el GES no |
| 1. Tipo de evaluación | 🟡 | Existe, pero la plantilla incluye "Especial" y no incluye "Retiro" |
| 2. Antecedentes (5 dimensiones: sí o no, más detalle) | ❌ | |
| 3. Examen mental (7 esferas: conservada o alterada, más descripción) | ❌ | |
| 4. Tamizajes: SRQ-20 o GHQ-12, PHQ-9, GAD-7, MBI (AE, DP y RP) e ISTAS | ❌ | Puntaje e interpretación de cada uno |
| 5. Diagnósticos CIE-10 (hasta 3) | ❌ | Código, descripción, presuntivo o definitivo, y común o laboral |
| 5. Aptitud psicolaboral (4 opciones) | ❌ | |
| 5. Plan de intervención y seguimiento | ❌ | |
| Firmas | ❌ | Psicólogo y médico (ver la sección 0) |

---

## 5. Diagnóstico de salud física

- **Plantilla:** `documents/activities/physical-diagnosis.blade.php`. No usa ningún dato.
- **Qué guarda la actividad:** igual que el diagnóstico mental: un PDF, su tipo y la fecha.

Es un documento **por trabajador**.

| Sección | Estado | Qué falta |
|---|---|---|
| 1. Empresa y datos del trabajador | 🟡 | Existen, pero no están conectados |
| 1. Fecha y tipo de evaluación | 🟡 | Existen en el resultado de la actividad |
| 1. Antigüedad en el puesto | ❌ | Fecha de ingreso (ver la sección 0) |
| 1. Grupo de atención prioritaria | 🟡 | Sacarlo de *Seguimiento de grupos vulnerables* |
| 2. Signos vitales (presión, frecuencias cardíaca y respiratoria, saturación, temperatura y glucemia) | ❌ | |
| 2. Antropometría (peso, talla y perímetros abdominal y de cuello) | ❌ | El IMC, el índice cintura/talla y su clasificación se calculan a partir de estos datos |
| 3. Examen por sistemas (9 regiones: normal o con hallazgo, más descripción) | ❌ | |
| 4. Evaluación osteomuscular (6 segmentos: dolor, limitación, prueba y resultado) | ❌ | |
| 5. Exámenes complementarios (4: si se hizo, si es normal o alterado, y hallazgo) | ❌ | |
| 6. Diagnósticos CIE-10 (hasta 3) | ❌ | |
| 6. Aptitud (4 opciones), restricciones y plan de seguimiento | ❌ | |
| 7. Firmas | ❌ | Médico (ver la sección 0) y trabajador (sale de sus datos) |

---

## 6. Mapeo de procesos

- **Plantilla:** `documents/activities/process-mapping.blade.php`
- **Qué guarda la actividad:** por cada proceso, su nombre y un PDF del mapa del proceso.

⚠️ **La plantilla está mal armada.** Es una copia del certificado ocupacional con el texto del procedimiento de mapeo encima:
- El título dice **"CERTIFICADO DE EVALUACIÓN MÉDICA OCUPACIONAL"**.
- El código es `SSO-MED-12345` y está escrito a mano.
- Al inicio hay datos de ejemplo fijos: `Employee::find(1)`, `EvaluationType::INCOME`, `WorkAptitude::FIT`.
- La nota final habla del "certificado".
- La sección 2 (Alcance) repite el mismo texto que la sección 1 (Objetivo).
- En la Fase 4, el punto "Método operativo y organización" está duplicado.

| Sección | Estado | Qué falta |
|---|---|---|
| 1 a 6. Procedimiento | ✅ | Es texto normativo fijo; solo hay que poner el nombre de la empresa en lugar de `[Nombre de la Empresa]` |
| 7. Firmas | ❌ | Ver la sección 0. Las tres firmas dicen "técnico SST". |
| Anexo 1: código y nombre del proceso | 🟡 | El nombre existe; falta un código |
| Anexo 1: tipo de proceso (estratégico, operativo o de apoyo) | ❌ | |
| Anexo 1: área, responsable y trabajadores expuestos (hombres, mujeres y total) | ❌ | El proceso no está vinculado a áreas ni a cargos |
| Anexo 1: jornada y turnos | ❌ | |
| Anexo 1: GES asignado | ❌ | |
| Anexo 1: objetivo, entradas, maquinaria, método paso a paso y controles | ❌ | Hoy todo está solo dentro del PDF subido |
| Anexo 2: matriz tarea – método – exposición – vigilancia | ❌ | Por tarea: proceso, tarea, si es rutinaria o no, agentes de exposición, frecuencia, GES y exámenes. Hoy son 7 filas vacías. |

---

## Qué conviene construir primero

Ordenado por cuántos documentos destraba cada mejora:

1. **Datos de responsables por empresa:** representante legal, médico, técnico SST y psicólogo, con su C.I. y registro. Destraba encabezados y firmas en **los 6 documentos**.
2. **Catálogo de GES por empresa,** vinculado a cargos y factores de riesgo. Lo usan el diagnóstico general, la revisión de datos, la planificación, los diagnósticos individuales y el mapeo de procesos.
3. **Registro clínico estructurado por evaluación:** aptitud con 4 opciones, diagnósticos CIE-10 y exámenes complementarios. Destraba el diagnóstico general (sección 4) y gran parte de los diagnósticos físico y mental.
4. **Campos de siniestralidad en los casos de Revisión de datos:** CIE-10, días de baja, reporte al IESS y estado de calificación. Si además se registran las **horas-hombre por período**, se pueden calcular todos los índices.
5. **Formularios propios de cada diagnóstico individual** (signos vitales, examen por sistemas, tamizajes). Es lo más grande; conviene hacerlo al final.
6. **Rehacer la plantilla de Mapeo de procesos** y alinear los tipos de cambio de Planificación de gestión (de 4 a 6).
