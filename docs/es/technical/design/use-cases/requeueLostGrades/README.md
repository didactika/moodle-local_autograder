---
id: UC-009
name: requeueLostGrades
title: Volver a encolar las calificaciones que perdieron su tarea
status: draft
origin: code
sourceOfTruth: code
---

# UC-009 Volver a encolar las calificaciones que perdieron su tarea — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/requeueLostGrades/README.md) | [Análisis](../../../analysis/use-cases/requeueLostGrades/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/requeueLostGrades/README.md) | [Pruebas](../../../implementation/use-cases/requeueLostGrades/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/requeueLostGrades/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `reconcile_pending::execute` | tarea | `classes/task/reconcile_pending.php:45` |
| `decision_repository::orphaned_pending` | método | `classes/local/decision/decision_repository.php:172` |
| `decision_repository::schedule` | método | `classes/local/decision/decision_repository.php:362` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `local_autograder\task\reconcile_pending` | ninguna | una tarea `grade_student` por decisión | ninguno |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_autograder_decision` | lectura, cambio |
| `task_adhoc` | lectura, creación |
