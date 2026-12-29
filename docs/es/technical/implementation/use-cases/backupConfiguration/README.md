---
id: UC-011
name: backupConfiguration
title: Incluir la configuración en una copia de seguridad
status: draft
origin: code
sourceOfTruth: code
---

# UC-011 Incluir la configuración en una copia de seguridad — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/backupConfiguration/README.md) | [Análisis](../../../analysis/use-cases/backupConfiguration/README.md) | [Diseño](../../../design/use-cases/backupConfiguration/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/backupConfiguration/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/backupConfiguration/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `backup_local_autograder_plugin` | clase | `backup/moodle2/backup_local_autograder_plugin.class.php:43` | sí |
| `backup_local_autograder_plugin::define_module_plugin_structure` | método | `backup/moodle2/backup_local_autograder_plugin.class.php:49` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Duplicar una actividad conserva su configuración | flujo principal | `tests/backup_restore_test.php:37` | pasa |
| Duplicar no se lleva las decisiones | RN-014 | `tests/backup_restore_test.php:84` | pasa |
| Sin prueba automática | A1 |  | sin ejecutar |
