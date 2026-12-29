---
id: RQ
status: draft
origin: code
sourceOfTruth: code
---

# Catálogo de requisitos

## Funcionales

| ID | Requisito | Prioridad | Origen | Confirmado por | Casos de uso |
| --- | --- | --- | --- | --- | --- |
| RF-001 | Un docente activa Autograder en una actividad y elige la calificación y el tiempo de espera. | Debe | `classes/form/autograder_section.php:62` | Responsable del producto | UC-001 |
| RF-002 | Un administrador elige qué tipos de actividad pueden usar Autograder. | Debe | `classes/local/config/eligibility.php:111` | Responsable del producto | UC-002 |
| RF-003 | Un estudiante que hizo una actividad se califica cuando llega su fecha, a nombre de uno de sus docentes, salvo que un docente calificara antes. | Debe | `classes/task/grade_student.php:56` | Responsable del producto | UC-003 |
| RF-004 | Las decisiones siguen las entregas, la finalización, las excepciones, las matrículas, los grupos y los roles del curso. | Debe | `db/events.php:32` | Responsable del producto | UC-004 |
| RF-005 | Los docentes pueden recibir un resumen semanal de los estudiantes que no se pudieron calificar. | Podría | `classes/task/notify_failures.php:61` | Responsable del producto | UC-008 |
| RF-006 | Un docente elige el resultado que da Autograder con una rúbrica o una guía de evaluación. | Debe | `classes/local/grading/advanced_grading.php:114` | Responsable del producto | UC-005 |
| RF-007 | Un docente puede pedir que no se registren calificaciones automáticas a su nombre, si el sitio lo ofrece. | Podría | `classes/form/optout_form.php:32` | Responsable del producto | UC-006 |
| RF-008 | Un administrador fija los avisos, el historial, quién cuenta como docente, cómo se elige y el calificador de reserva. | Debe | `classes/local/config/fallback_grader_setting.php:46`, `classes/local/grading/teacher_source.php:52` | Responsable del producto | UC-007 |
| RF-009 | Una calificación que ha vencido y perdió su tarea se pone de nuevo en cola. | Debería | `classes/task/reconcile_pending.php:45` | Responsable del producto | UC-009 |
| RF-010 | El historial más antiguo que los días fijados se borra. | Debería | `classes/task/purge_history.php:42` | Responsable del producto | UC-010 |
| RF-011 | La configuración de una actividad se guarda en una copia de seguridad y se restaura. | Debería | `backup/moodle2/backup_local_autograder_plugin.class.php:49`, `backup/moodle2/restore_local_autograder_plugin.class.php:92` | Responsable del producto | UC-011, UC-014 |
| RF-012 | Los datos de una persona se exportan y se borran con las solicitudes de privacidad. | Debe | `classes/privacy/provider.php:53` | Responsable del producto | UC-012, UC-013 |
| RF-013 | Lo que pertenecía a una actividad o un curso borrados, o a un curso que se reinicia, se borra. | Debe | `classes/observer.php:264`, `classes/observer.php:301` | Responsable del producto | UC-015 |

## No funcionales

| ID | Atributo de calidad | Requisito | Medida | Prioridad |
| --- | --- | --- | --- | --- |
| RNF-001 | Integridad | Una calificación puesta por un docente nunca se sobrescribe. | 3 pruebas automáticas de una calificación manual antes, durante y después de la espera. | Debe |
| RNF-002 | Fiabilidad | Un evento o una tarea perdidos retrasan una calificación, nunca la hacen errónea. | Una tarea perdida se encuentra en 30 minutos como mucho, 500 en cada ejecución. | Debe |
| RNF-003 | Rendimiento | Elegir el calificador de muchos estudiantes de un curso cuesta las mismas consultas que el de uno. | 1 prueba automática cuenta las consultas (`tests/local/grader_picker_test.php:476`). | Debería |
| RNF-004 | Privacidad | El plugin declara, exporta y borra los datos personales que guarda. | 3 tablas y 1 preferencia declaradas; pasan las 8 pruebas del proveedor. | Debe |
| RNF-005 | Compatibilidad | El plugin funciona en Moodle 4.0 a 5.2. | Pasan 20 trabajos de pruebas en Moodle 4.0, 4.1, 4.5 y 5.2, con PHP 7.4 a 8.4, en PostgreSQL y MariaDB. | Debe |
| RNF-006 | Localización | Todos los textos de la interfaz están en inglés, español, francés, italiano y portugués. | 5 idiomas con 147 textos cada uno. | Debería |

## Reglas de negocio

Las reglas están en el [modelo de dominio](../domain/README.md); cada caso de uso repite las que aplica.
