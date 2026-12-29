---
id: UC-014
name: restoreConfiguration
title: Restaurar una actividad con su configuración
status: draft
origin: code
sourceOfTruth: code
---

# UC-014 Restaurar una actividad con su configuración — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/restoreConfiguration/README.md) | [Análisis](../../../analysis/use-cases/restoreConfiguration/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/restoreConfiguration/README.md) | [Pruebas](../../../implementation/use-cases/restoreConfiguration/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/restoreConfiguration/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `restore_local_autograder_plugin` | clase | `backup/moodle2/restore_local_autograder_plugin.class.php:55` |
| `restore_local_autograder_plugin::after_restore_module` | método | `backup/moodle2/restore_local_autograder_plugin.class.php:92` |
| `restore_local_autograder_plugin::remapped_filling` | método | `backup/moodle2/restore_local_autograder_plugin.class.php:181` |
| `catch_up_module` | tarea | `classes/task/catch_up_module.php:37` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `after_restore_module()` | elemento `autograder_config` | los ajustes guardados y `catch_up_module` | ninguno |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_autograder_config` | creación |
| `task_adhoc` | creación |
