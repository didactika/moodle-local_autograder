---
id: UC-007
name: setSitePolicy
title: Fijar quién firma y qué se conserva
status: draft
origin: code
sourceOfTruth: code
---

# UC-007 Fijar quién firma y qué se conserva — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/setSitePolicy/README.md) | [Análisis](../../../analysis/use-cases/setSitePolicy/README.md) | [Diseño](../../../design/use-cases/setSitePolicy/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/setSitePolicy/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/setSitePolicy/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `settings.php` | página de ajustes | `settings.php:44` | sí |
| `fallback_grader_setting` | ajuste | `classes/local/config/fallback_grader_setting.php:46` | sí |
| `search_graders::execute` | servicio web | `classes/external/search_graders.php:73` | sí |
| `grader_search::search` | método | `classes/local/config/grader_search.php:57` | sí |
| `notify_failures::setting_changed` | método | `classes/task/notify_failures.php:115` | sí |
| `GraderPicker` | componente de React | `js/esm/src/GraderPicker.tsx:27` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| El calificador de reserva se busca y se guarda | flujo principal, A1 | `tests/behat/pages.feature:30` | pasa |
| El calificador de reserva firma en un curso sin nadie | RN-004 | `tests/local/grader_picker_test.php:99` | pasa |
| Entre dos docentes posibles se elige de forma predecible | flujo principal | `tests/local/grader_picker_test.php:279` | pasa |
| Activar el resumen deja fuera los fallos anteriores | A3 | `tests/task/notify_failures_test.php:151` | pasa |
| Sin prueba automática | A2 |  | sin ejecutar |
