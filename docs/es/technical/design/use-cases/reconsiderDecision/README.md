---
id: UC-004
name: reconsiderDecision
title: Reconsiderar una decisión tras un cambio
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Reconsiderar una decisión tras un cambio — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/reconsiderDecision/README.md) | [Análisis](../../../analysis/use-cases/reconsiderDecision/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/reconsiderDecision/README.md) | [Pruebas](../../../implementation/use-cases/reconsiderDecision/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/reconsiderDecision/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `observer` | clase | `classes/observer.php:41` |
| `observer::graded` | método | `classes/observer.php:97` |
| `observer::hand_back` | método | `classes/observer.php:367` |
| `decision_repository::ensure` | método | `classes/local/decision/decision_repository.php:207` |
| `decision_repository::move` | método | `classes/local/decision/decision_repository.php:333` |
| `module_adapter::release_override` | método | `classes/local/module/module_adapter.php:262` |
| `recalculate_module` | tarea | `classes/task/recalculate_module.php:36` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `local_autograder\observer` | 26 eventos de Moodle de `db/events.php:32` | `decision_cancelled` cuando se cancela | ninguno |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_autograder_decision` | creación, cambio |
| `task_adhoc` | creación o borrado |
| `local_autograder_grade_log` | creación |
| `grade_grades` | cambio en A4 |
