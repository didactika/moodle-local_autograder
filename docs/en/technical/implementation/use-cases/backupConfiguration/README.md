---
id: UC-011
name: backupConfiguration
title: Include the configuration in a backup
status: draft
origin: code
sourceOfTruth: code
---

# UC-011 Include the configuration in a backup — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/backupConfiguration/README.md) | [Analysis](../../../analysis/use-cases/backupConfiguration/README.md) | [Design](../../../design/use-cases/backupConfiguration/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/backupConfiguration/README.md#tests) |

Design: [README](../../../design/use-cases/backupConfiguration/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `backup_local_autograder_plugin` | class | `backup/moodle2/backup_local_autograder_plugin.class.php:43` | yes |
| `backup_local_autograder_plugin::define_module_plugin_structure` | method | `backup/moodle2/backup_local_autograder_plugin.class.php:49` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Duplicating an activity keeps its configuration | main flow | `tests/backup_restore_test.php:37` | passing |
| Duplicating does not carry the decisions | RN-014 | `tests/backup_restore_test.php:84` | passing |
| No automated test | A1 |  | not run |
