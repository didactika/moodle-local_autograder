---
id: UC-011
name: backupConfiguration
title: Include the configuration in a backup
status: draft
origin: code
sourceOfTruth: code
---

# UC-011 Include the configuration in a backup — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/backupConfiguration/README.md) | [Analysis](../../../analysis/use-cases/backupConfiguration/README.md) | **Design** | [Implementation](../../../implementation/use-cases/backupConfiguration/README.md) | [Tests](../../../implementation/use-cases/backupConfiguration/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/backupConfiguration/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `backup_local_autograder_plugin` | class | `backup/moodle2/backup_local_autograder_plugin.class.php:43` |
| `backup_local_autograder_plugin::define_module_plugin_structure` | method | `backup/moodle2/backup_local_autograder_plugin.class.php:49` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `define_module_plugin_structure()` | the activity | element `autograder_config` | none |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_autograder_config` | read |
