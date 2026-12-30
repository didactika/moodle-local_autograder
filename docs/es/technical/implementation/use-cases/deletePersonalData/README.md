---
id: UC-013
name: deletePersonalData
title: Borrar los datos de personas
status: draft
origin: code
sourceOfTruth: code
---

# UC-013 Borrar los datos de personas — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deletePersonalData/README.md) | [Análisis](../../../analysis/use-cases/deletePersonalData/README.md) | [Diseño](../../../design/use-cases/deletePersonalData/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/deletePersonalData/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/deletePersonalData/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `provider::delete_data_for_user` | método | `classes/privacy/provider.php:318` | sí |
| `provider::delete_data_for_users` | método | `classes/privacy/provider.php:334` | sí |
| `provider::delete_data_for_all_users_in_context` | método | `classes/privacy/provider.php:305` | sí |
| `provider::purge_users_in_cm` | método | `classes/privacy/provider.php:373` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Borrar a una persona deja la actividad configurada | flujo principal | `tests/privacy/provider_test.php:224` | pasa |
| Borrar a un docente quita su nombre de las calificaciones | flujo principal, step 3, RN-015 | `tests/privacy/provider_test.php:242` | pasa |
| Borrar toda una actividad la vacía | A1 | `tests/privacy/provider_test.php:207` | pasa |
