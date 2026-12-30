---
id: UC-013
name: deletePersonalData
title: Borrar los datos de personas
status: draft
origin: code
sourceOfTruth: code
---

# UC-013 Borrar los datos de personas — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deletePersonalData/README.md) | [Análisis](../../../analysis/use-cases/deletePersonalData/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/deletePersonalData/README.md) | [Pruebas](../../../implementation/use-cases/deletePersonalData/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/deletePersonalData/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `provider::delete_data_for_user` | método | `classes/privacy/provider.php:318` |
| `provider::delete_data_for_users` | método | `classes/privacy/provider.php:334` |
| `provider::delete_data_for_all_users_in_context` | método | `classes/privacy/provider.php:305` |
| `provider::purge_users_in_cm` | método | `classes/privacy/provider.php:373` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `provider::delete_data_for_user(approved_contextlist)` | la persona y sus actividades | ninguna | ninguno |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_autograder_decision`, `local_autograder_grade_log` | borrado; `graderid` pasa a nulo |
| `local_autograder_config` | `usermodified` pasa a 0; borrado en A1 |
| `task_adhoc` | borrado |
