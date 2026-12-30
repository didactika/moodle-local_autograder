---
id: UC-014
name: restoreConfiguration
title: Restore an activity with its configuration
status: draft
origin: code
sourceOfTruth: code
---

# UC-014 Restore an activity with its configuration — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/restoreConfiguration/README.md) | [Analysis](../../../analysis/use-cases/restoreConfiguration/README.md) | **Design** | [Implementation](../../../implementation/use-cases/restoreConfiguration/README.md) | [Tests](../../../implementation/use-cases/restoreConfiguration/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/restoreConfiguration/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `restore_local_autograder_plugin` | class | `backup/moodle2/restore_local_autograder_plugin.class.php:55` |
| `restore_local_autograder_plugin::after_restore_module` | method | `backup/moodle2/restore_local_autograder_plugin.class.php:92` |
| `restore_local_autograder_plugin::remapped_filling` | method | `backup/moodle2/restore_local_autograder_plugin.class.php:181` |
| `catch_up_module` | task | `classes/task/catch_up_module.php:37` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `after_restore_module()` | element `autograder_config` | the settings saved and `catch_up_module` | none |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_autograder_config` | create |
| `task_adhoc` | create |
