---
id: UC-010
name: purgeHistory
title: Borrar el historial antiguo
status: draft
origin: code
sourceOfTruth: code
---

# UC-010 Borrar el historial antiguo — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/purgeHistory/README.md) | [Análisis](../../../analysis/use-cases/purgeHistory/README.md) | [Diseño](../../../design/use-cases/purgeHistory/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/purgeHistory/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/purgeHistory/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `purge_history::execute` | tarea | `classes/task/purge_history.php:42` | sí |
| `decision_repository::purge_settled_before` | método | `classes/local/decision/decision_repository.php:535` | sí |
| `grade_log_repository::purge_before` | método | `classes/local/grading/grade_log_repository.php:129` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| La limpieza respeta las decisiones pendientes | flujo principal, RN-009 | `tests/local/decision_repository_test.php:233` | pasa |
| La tarea borra solo lo terminado y antiguo | flujo principal, RN-009 | `tests/task/purge_history_test.php:32` | pasa |
| Con cero días se conserva todo | A1 | `tests/task/purge_history_test.php:58` | pasa |
| Sin prueba automática | A2 |  | sin ejecutar |
