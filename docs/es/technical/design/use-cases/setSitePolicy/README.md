---
id: UC-007
name: setSitePolicy
title: Fijar quién firma y qué se conserva
status: draft
origin: code
sourceOfTruth: code
---

# UC-007 Fijar quién firma y qué se conserva — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/setSitePolicy/README.md) | [Análisis](../../../analysis/use-cases/setSitePolicy/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/setSitePolicy/README.md) | [Pruebas](../../../implementation/use-cases/setSitePolicy/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/setSitePolicy/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `settings.php` | página de ajustes | `settings.php:44` |
| `fallback_grader_setting` | ajuste | `classes/local/config/fallback_grader_setting.php:46` |
| `search_graders::execute` | servicio web | `classes/external/search_graders.php:77` |
| `grader_search::search` | método | `classes/local/config/grader_search.php:57` |
| `notify_failures::setting_changed` | método | `classes/task/notify_failures.php:115` |
| `local_autograder/grader_search` | script | `amd/src/grader_search.js:41` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `local_autograder_search_graders` | `query` | `id`, `name`; 30 como mucho | falta `moodle/site:config` |
| `fallback_grader_setting::write_setting(mixed)` | id del usuario, o 0 | texto vacío | `setting:fallback_grader_ineligible` |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `config_plugins` | cambio |
| `role_assignments`, `role_capabilities`, `user` | lectura |
