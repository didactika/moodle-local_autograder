---
id: LOG
status: draft
origin: code
sourceOfTruth: code
---

# Decisiones e ideas descartadas

## Decisiones

| ID | Decisión | Motivo | Código |
| --- | --- | --- | --- |
| DEC-001 | Cada decisión es una fila con su propia tarea, fijada para el momento en que vence. | La calificación llega a tiempo sin recorrer a todos los estudiantes cada vez. | `classes/local/decision/decision_repository.php:362` |
| DEC-002 | La calificación lo lee todo de nuevo antes de escribir. | Un evento que no llegó puede retrasar una calificación, pero no hacerla errónea. | `classes/task/grade_student.php:56` |
| DEC-003 | Un adaptador por tipo de actividad, y uno para todos los demás. | Las tareas, los foros y los cuestionarios saben qué se entregó y tienen su propia forma de calificar. | `classes/local/module/module_adapter.php:88` |
| DEC-004 | La calificación se escribe como el docente, a través de la calificación de la actividad. | El libro de calificaciones, su historial y los avisos muestran al docente, como en cualquier calificación. | `classes/local/grading/acting_as.php:61` |
| DEC-005 | El registro es una tabla aparte de las decisiones. | Una decisión se puede planificar de nuevo sin perder lo que ocurrió antes. | `db/install.xml:62` |
| DEC-006 | Los tipos salen de lo que declara cada plugin de actividad. | Una actividad nueva del sitio se puede usar sin cambiar nada aquí. | `classes/local/config/eligibility.php:236` |

## Descartadas

| Idea | Por qué se descartó |
| --- | --- |
| Una capacidad del plugin para calificar a nombre de alguien. | Las capacidades de Moodle ya dicen quién puede calificar, y una segunda respuesta podría contradecirlas. |
| Ofrecer todos los tipos de actividad con calificación. | Algunos dan una calificación sin un trabajo del estudiante que califique un docente. |
