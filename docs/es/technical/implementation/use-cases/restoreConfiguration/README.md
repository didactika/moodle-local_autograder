---
id: UC-014
name: restoreConfiguration
title: Restaurar una actividad con su configuración
status: draft
origin: code
sourceOfTruth: code
---

# UC-014 Restaurar una actividad con su configuración — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/restoreConfiguration/README.md) | [Análisis](../../../analysis/use-cases/restoreConfiguration/README.md) | [Diseño](../../../design/use-cases/restoreConfiguration/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/restoreConfiguration/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/restoreConfiguration/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `restore_local_autograder_plugin` | clase | `backup/moodle2/restore_local_autograder_plugin.class.php:55` | sí |
| `restore_local_autograder_plugin::after_restore_module` | método | `backup/moodle2/restore_local_autograder_plugin.class.php:92` | sí |
| `restore_local_autograder_plugin::remapped_filling` | método | `backup/moodle2/restore_local_autograder_plugin.class.php:181` | sí |
| `catch_up_module` | tarea | `classes/task/catch_up_module.php:37` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Restaurar una actividad activada encola una puesta al día | flujo principal | `tests/backup_restore_test.php:135` | pasa |
| Restaurar una rúbrica marca los mismos niveles en los nuevos criterios | flujo principal, step 2 | `tests/backup_restore_test.php:234` | pasa |
| Una rúbrica sin nada que marcar se restaura desactivada | A2 | `tests/backup_restore_test.php:312` | pasa |
| Restaurar una actividad desactivada no encola nada | A3 | `tests/backup_restore_test.php:184` | pasa |
| Sin prueba automática | A1 |  | sin ejecutar |
