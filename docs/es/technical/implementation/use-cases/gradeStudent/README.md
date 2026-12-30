---
id: UC-003
name: gradeStudent
title: Calificar a un estudiante cuando llega la fecha
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 Calificar a un estudiante cuando llega la fecha — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/gradeStudent/README.md) | [Análisis](../../../analysis/use-cases/gradeStudent/README.md) | [Diseño](../../../design/use-cases/gradeStudent/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/gradeStudent/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/gradeStudent/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `grade_student::execute` | tarea | `classes/task/grade_student.php:56` | sí |
| `decision_planner::plan` | método | `classes/local/decision/decision_planner.php:62` | sí |
| `grader_picker::pick_for` | método | `classes/local/grading/grader_picker.php:56` | sí |
| `teacher_source::closest_to` | método | `classes/local/grading/teacher_source.php:215` | sí |
| `module_adapter::write_grade` | método | `classes/local/module/module_adapter.php:173` | sí |
| `acting_as::user` | método | `classes/local/grading/acting_as.php:61` | sí |
| `decision_repository::settle` | método | `classes/local/decision/decision_repository.php:413` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Una puesta al día y una calificación ponen la nota en el libro de calificaciones | flujo principal | `tests/task/grade_student_test.php:84` | pasa |
| Una decisión pendiente se cancela al perder el rol de estudiante | A1 | `tests/local/gradable_student_test.php:160` | pasa |
| Una calificación a mano cancela la decisión pendiente | A2, RN-003 | `tests/task/grade_student_test.php:138` | pasa |
| Una prórroga retrasa la calificación | A3, RN-002 | `tests/task/grade_student_test.php:198` | pasa |
| Sin calificador posible se registra un fallo | A4, RN-004 | `tests/task/grade_student_test.php:231` | pasa |
| Un docente que no puede publicar cede al de reserva | A5, RN-004 | `tests/task/grade_student_test.php:269` | pasa |
| Se elige al docente que comparte más grupos | RN-004 | `tests/local/grader_picker_test.php:166` | pasa |
| Nunca se elige a un administrador | RN-016 | `tests/local/grader_picker_test.php:122` | pasa |
| La calificación de un foro figura a nombre del docente | flujo principal | `tests/local/grader_identity_test.php:129` | pasa |
| Una excepción de usuario gana a la fecha de cierre | RN-002 | `tests/local/due_date_calculator_test.php:89` | pasa |
