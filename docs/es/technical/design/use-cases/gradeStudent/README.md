---
id: UC-003
name: gradeStudent
title: Calificar a un estudiante cuando llega la fecha
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 Calificar a un estudiante cuando llega la fecha — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/gradeStudent/README.md) | [Análisis](../../../analysis/use-cases/gradeStudent/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/gradeStudent/README.md) | [Pruebas](../../../implementation/use-cases/gradeStudent/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/gradeStudent/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `grade_student::execute` | tarea | `classes/task/grade_student.php:56` |
| `decision_planner::plan` | método | `classes/local/decision/decision_planner.php:62` |
| `grader_picker::pick_for` | método | `classes/local/grading/grader_picker.php:56` |
| `teacher_source::closest_to` | método | `classes/local/grading/teacher_source.php:215` |
| `module_adapter::write_grade` | método | `classes/local/module/module_adapter.php:173` |
| `acting_as::user` | método | `classes/local/grading/acting_as.php:61` |
| `decision_repository::settle` | método | `classes/local/decision/decision_repository.php:413` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `local_autograder\task\grade_student` | `decisionid` | `student_graded` | `grading_failed` con `no_grader` o `grade_write_failed` |
| `module_adapter::write_grade(int, int)` | estudiante, calificador | la calificación escrita | `moodle_exception` |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_autograder_decision` | lectura, cambio |
| `local_autograder_grade_log` | creación |
| `assign_grades`, `forum_grades`, `grade_grades` | creación o cambio, a través de la actividad o del libro de calificaciones |
