---
id: UC-012
name: exportPersonalData
title: Exportar los datos de una persona
status: draft
origin: code
sourceOfTruth: code
---

# UC-012 Exportar los datos de una persona — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/exportPersonalData/README.md) | [Análisis](../../../analysis/use-cases/exportPersonalData/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/exportPersonalData/README.md) | [Pruebas](../../../implementation/use-cases/exportPersonalData/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/exportPersonalData/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `provider::get_metadata` | método | `classes/privacy/provider.php:53` |
| `provider::get_contexts_for_userid` | método | `classes/privacy/provider.php:111` |
| `provider::export_user_data` | método | `classes/privacy/provider.php:195` |
| `provider::export_user_preferences` | método | `classes/privacy/provider.php:285` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `provider::export_user_data(approved_contextlist)` | la persona y sus actividades | `decisions`, `entries` y la configuración | ninguno |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_autograder_decision`, `local_autograder_grade_log`, `local_autograder_config` | lectura |
| `user_preferences` | lectura |
