---
id: UC-010
name: purgeHistory
title: Borrar el historial antiguo
status: draft
origin: code
sourceOfTruth: code
---

# UC-010 Borrar el historial antiguo — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/purgeHistory/README.md) | [Análisis](../../../analysis/use-cases/purgeHistory/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/purgeHistory/README.md) | [Pruebas](../../../implementation/use-cases/purgeHistory/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/purgeHistory/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `purge_history::execute` | tarea | `classes/task/purge_history.php:42` |
| `decision_repository::purge_settled_before` | método | `classes/local/decision/decision_repository.php:535` |
| `grade_log_repository::purge_before` | método | `classes/local/grading/grade_log_repository.php:129` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `local_autograder\task\purge_history` | `retentiondays` | filas borradas | ninguno |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_autograder_decision`, `local_autograder_grade_log` | borrado |
