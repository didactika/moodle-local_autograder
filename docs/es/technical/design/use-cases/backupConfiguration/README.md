---
id: UC-011
name: backupConfiguration
title: Incluir la configuración en una copia de seguridad
status: draft
origin: code
sourceOfTruth: code
---

# UC-011 Incluir la configuración en una copia de seguridad — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/backupConfiguration/README.md) | [Análisis](../../../analysis/use-cases/backupConfiguration/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/backupConfiguration/README.md) | [Pruebas](../../../implementation/use-cases/backupConfiguration/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/backupConfiguration/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `backup_local_autograder_plugin` | clase | `backup/moodle2/backup_local_autograder_plugin.class.php:43` |
| `backup_local_autograder_plugin::define_module_plugin_structure` | método | `backup/moodle2/backup_local_autograder_plugin.class.php:49` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `define_module_plugin_structure()` | la actividad | elemento `autograder_config` | ninguno |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_autograder_config` | lectura |
