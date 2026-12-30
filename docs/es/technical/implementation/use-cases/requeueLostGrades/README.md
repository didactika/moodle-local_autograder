---
id: UC-009
name: requeueLostGrades
title: Volver a encolar las calificaciones que perdieron su tarea
status: draft
origin: code
sourceOfTruth: code
---

# UC-009 Volver a encolar las calificaciones que perdieron su tarea — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/requeueLostGrades/README.md) | [Análisis](../../../analysis/use-cases/requeueLostGrades/README.md) | [Diseño](../../../design/use-cases/requeueLostGrades/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/requeueLostGrades/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/requeueLostGrades/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `reconcile_pending::execute` | tarea | `classes/task/reconcile_pending.php:45` | sí |
| `decision_repository::orphaned_pending` | método | `classes/local/decision/decision_repository.php:172` | sí |
| `decision_repository::schedule` | método | `classes/local/decision/decision_repository.php:362` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Una decisión que perdió su tarea se vuelve a encolar | flujo principal, RN-013 | `tests/task/grade_student_test.php:308` | pasa |
| Solo se encuentran decisiones vencidas sin tarea | A1 | `tests/local/decision_repository_test.php:211` | pasa |
| Sin prueba automática | A2 |  | sin ejecutar |
