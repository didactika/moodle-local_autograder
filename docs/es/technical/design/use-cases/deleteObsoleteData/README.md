---
id: UC-015
name: deleteObsoleteData
title: Borrar lo que ya no pertenece a nada
status: draft
origin: code
sourceOfTruth: code
---

# UC-015 Borrar lo que ya no pertenece a nada — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteObsoleteData/README.md) | [Análisis](../../../analysis/use-cases/deleteObsoleteData/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/deleteObsoleteData/README.md) | [Pruebas](../../../implementation/use-cases/deleteObsoleteData/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/deleteObsoleteData/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `observer::module_deleted` | método | `classes/observer.php:264` |
| `observer::course_deleted` | método | `classes/observer.php:281` |
| `observer::course_reset` | método | `classes/observer.php:301` |
| `decision_repository::delete_for_cm` | método | `classes/local/decision/decision_repository.php:500` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `local_autograder\observer` | `course_module_deleted`, `course_deleted`, `course_reset_ended` | filas borradas | ninguno |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_autograder_decision`, `local_autograder_grade_log` | borrado |
| `local_autograder_config` | borrado, salvo en A2 |
| `task_adhoc` | borrado; creación en A2 |
