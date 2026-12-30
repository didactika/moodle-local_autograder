---
id: DOM
status: draft
origin: code
sourceOfTruth: code
---

# Modelo de dominio

## Propósito

Algunas actividades valoran que el estudiante participe, no la calidad de su trabajo. Autograder da a esos estudiantes la calificación que eligió un docente, a tiempo y a nombre de uno de sus docentes, salvo que un docente los califique antes. Este modelo nombra los conceptos que hay detrás de esa decisión. Las palabras están en el [glosario](./glossary.md).

## Jerarquía de entidades

La posición vertical de una entidad expresa su importancia para el objetivo del proyecto. No es herencia ni composición UML.

| Nivel | Significado | Entidades | Por qué están aquí |
| --- | --- | --- | --- |
| 1 | Núcleo: el proyecto no puede existir sin ellas | Decisión | El plugin existe para decidir, para un estudiante y una actividad, si se da una calificación y cuándo. |
| 2 | Estructurales: dependen directamente del núcleo | Configuración, Estudiante, Docente calificador | Una decisión sale de la configuración de una actividad, trata de un estudiante y la firma un calificador. |
| 3 | Detalle: cualifican o especializan el nivel 2 | Registro de calificación, Fecha de vencimiento | Dicen cuándo vence una decisión y qué hizo cada intento. |
| 4 | Apoyo: catálogos, auditoría, configuración | Tipo de actividad, Política del sitio, Exclusión | Limitan qué actividades, docentes y ajustes se aplican. |

## Diagramas

![Modelo de dominio](./domain-model.svg)

![Modelo de dominio simplificado](./domain-model-simple.svg)

## Diccionario de entidades

| Entidad | Nivel | Definición | Atributos clave | Atributos omitidos y motivo |
| --- | --- | --- | --- | --- |
| Decisión | 1 | Lo que Autograder ha decidido para un estudiante en una actividad: esperar, calificar, cancelar o fallar. | `status`, `scheduledgradetime`, `graderid`, `gradedvalue`, `failurereason` | La tarea y las fechas de creación y cambio están en el [modelo de datos](../design/data-model/data-model.svg). |
| Configuración | 2 | Los ajustes de Autograder en una actividad: si está activado, la calificación que asigna y el tiempo de espera. | `enabled`, `grademethod`, `gradevalue`, `advancedgrading`, `delayseconds` | Ninguno. |
| Estudiante | 2 | Una persona con una matrícula activa y un rol que el libro de calificaciones califica. | usuario de Moodle | Es el usuario de Moodle, no una tabla del plugin. |
| Docente calificador | 2 | El docente a cuyo nombre se registra una calificación, o el calificador de reserva del sitio. | usuario de Moodle | Es el usuario de Moodle, no una tabla del plugin. |
| Registro de calificación | 3 | Una línea por cada cosa que se hizo con una decisión, separada de ella. | `outcome`, `message`, `graderid`, `gradevalue` | Ninguno. |
| Fecha de vencimiento | 3 | Cuándo vence una decisión: una fecha base más el tiempo de espera. | `baselineduedate`, `duedatereason` | Se guarda en la decisión. |
| Tipo de actividad | 4 | Una clase de actividad que puede usar Autograder. | nombre | Los tipos que el sitio permite son un ajuste; los que cumplen salen de los plugins instalados. |
| Política del sitio | 4 | Los ajustes del sitio: avisos, historial, roles de docente, selección del docente, calificador de reserva y exclusión. | `teacher_source_mode`, `tiebreak`, `fallback_grader`, `allowoptout` | Son ajustes del plugin y están en [Ajustes](page:reference/settings). |
| Exclusión | 4 | El deseo de un docente de que no se registren calificaciones automáticas a su nombre. | `local_autograder_optout` | Es una preferencia de usuario, no una tabla. |

## Reglas de negocio

| ID | Regla | Entidades | Fuente |
| --- | --- | --- | --- |
| RN-001 | Un estudiante se califica solo después de hacer la actividad: al cumplir sus condiciones de finalización, sin contar las que piden una calificación, o al entregar algo cuando no hay seguimiento de finalización. | Estudiante, Decisión | `classes/local/decision/decision_planner.php:194` |
| RN-002 | Una calificación vence en la fecha base más el tiempo de espera. La base es la excepción de usuario; si no, la más tardía de las de grupo; si no, la fecha de cierre; y sin fecha de cierre, el momento en que el estudiante hizo la actividad. Una excepción sin fecha quita la fecha de cierre. | Fecha de vencimiento | `classes/local/decision/due_date_calculator.php:92`, `classes/local/decision/due_date_calculator.php:133` |
| RN-003 | Una calificación puesta por un docente siempre gana: Autograder nunca la sobrescribe, y a un estudiante ya calificado no se le vuelve a calificar. | Decisión | `classes/local/module/module_adapter.php:223`, `classes/local/decision/decision_repository.php:94` |
| RN-004 | La calificación se registra a nombre de un docente del curso que puede calificar la actividad y ver al estudiante. Se prefiere al que comparte más grupos. Sin ninguno, o si falla al escribir a su nombre, firma el calificador de reserva; sin este, la calificación falla. | Docente calificador | `classes/local/grading/grader_picker.php:56`, `classes/task/grade_student.php:138` |
| RN-005 | Cuando vence una calificación, todo se lee de nuevo: la actividad, su tipo, su configuración, la matrícula, el rol, el trabajo del estudiante y la fecha. | Decisión | `classes/task/grade_student.php:56` |
| RN-006 | Hay una decisión por cada estudiante y actividad. Una decisión calificada o manual no se vuelve a planificar; una cancelada o fallida sí, si el estudiante vuelve a cumplir. | Decisión | `classes/local/decision/decision_repository.php:207`, `db/install.xml:54` |
| RN-007 | Desactivar Autograder en una actividad, o su tipo en el sitio, cancela las decisiones pendientes. Activarlo decide de nuevo a todos los estudiantes. | Configuración, Tipo de actividad, Decisión | `classes/form/autograder_section.php:859`, `classes/local/config/eligibility.php:156` |
| RN-008 | Un cuestionario que se corrige solo conserva su propia calificación: Autograder lo califica solo mientras una pregunta espera corrección manual, y después devuelve el libro de calificaciones. | Decisión | `classes/observer.php:367`, `classes/local/module/module_adapter.php:262` |
| RN-009 | Las decisiones cerradas y las líneas del registro más antiguas que los días de historial se borran cada día. Con 0 días, se conserva todo. | Decisión, Registro de calificación | `classes/task/purge_history.php:42`, `classes/local/decision/decision_repository.php:535` |
| RN-010 | Un tipo de actividad cumple cuando tiene calificación y, además, declara que su propósito es evaluar o define la capacidad `mod/<tipo>:grade`. | Tipo de actividad | `classes/local/config/eligibility.php:236` |
| RN-011 | Un docente que se excluyó nunca se elige para firmar, pero solo mientras el sitio ofrezca la exclusión. | Exclusión, Docente calificador | `classes/local/grading/grader_picker.php:96` |
| RN-012 | Cada fallo se comunica una vez, agrupado por actividad, a las personas matriculadas en el curso que pueden configurar Autograder en esa actividad. | Decisión | `classes/task/notify_failures.php:216`, `classes/task/notify_failures.php:132` |
| RN-013 | Una decisión pendiente que ha vencido y ha perdido su tarea se pone de nuevo en cola. | Decisión | `classes/local/decision/decision_repository.php:172` |
| RN-014 | La copia de seguridad lleva la configuración, nunca las decisiones ni el registro. Se restaura activada solo si hay con qué calificar, y entonces se decide de nuevo a los estudiantes. | Configuración, Decisión | `backup/moodle2/backup_local_autograder_plugin.class.php:49`, `backup/moodle2/restore_local_autograder_plugin.class.php:92` |
| RN-015 | Una solicitud de privacidad exporta y borra las decisiones y el registro de una persona. Las calificaciones que firmó a otros se quedan, sin su nombre. | Decisión, Registro de calificación, Configuración | `classes/privacy/provider.php:195`, `classes/privacy/provider.php:373` |
| RN-016 | Los administradores del sitio nunca firman una calificación, ni como docentes ni como calificador de reserva. | Política del sitio, Docente calificador | `classes/local/grading/grader_picker.php:219`, `classes/local/config/fallback_grader_setting.php:62` |
| RN-017 | El resultado elegido en una rúbrica o una guía de evaluación se usa solo mientras coincide con la definición: todos los criterios respondidos, con un nivel o una puntuación que siguen existiendo. | Configuración | `classes/local/grading/advanced_grading.php:271` |
| RN-018 | Borrar una actividad o un curso borra sus decisiones, su registro y su configuración. Reiniciar un curso conserva la configuración. | Decisión, Registro de calificación, Configuración | `classes/observer.php:264`, `classes/observer.php:281`, `classes/observer.php:301` |
| RN-019 | Un tipo sin adaptador solo se sigue mediante la finalización de la actividad, con una condición que el estudiante pueda cumplir sin una calificación. | Configuración, Tipo de actividad | `classes/local/decision/decision_planner.php:105` |

## Ciclos de vida

![Ciclo de vida de una decisión](./entity-states/entity-states.svg)
