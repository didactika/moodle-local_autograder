---
id: UC-012
name: exportPersonalData
title: Exportar los datos de una persona
status: draft
origin: code
sourceOfTruth: code
---

# UC-012 Exportar los datos de una persona — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/exportPersonalData/README.md) | [Análisis](../../../analysis/use-cases/exportPersonalData/README.md) | [Diseño](../../../design/use-cases/exportPersonalData/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/exportPersonalData/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/exportPersonalData/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `provider::get_metadata` | método | `classes/privacy/provider.php:53` | sí |
| `provider::get_contexts_for_userid` | método | `classes/privacy/provider.php:111` | sí |
| `provider::export_user_data` | método | `classes/privacy/provider.php:195` | sí |
| `provider::export_user_preferences` | método | `classes/privacy/provider.php:285` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Se encuentran las actividades de la persona | flujo principal, step 1 | `tests/privacy/provider_test.php:102` | pasa |
| Se exportan los datos de la persona | flujo principal, step 2 | `tests/privacy/provider_test.php:130` | pasa |
| La exportación conserva todas las decisiones que firmó un docente | RN-015 | `tests/privacy/provider_test.php:158` | pasa |
| Se exporta la exclusión | flujo principal, step 3 | `tests/privacy/provider_test.php:257` | pasa |
| Sin prueba automática | A1 |  | sin ejecutar |
