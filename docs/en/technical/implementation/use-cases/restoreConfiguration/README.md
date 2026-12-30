---
id: UC-014
name: restoreConfiguration
title: Restore an activity with its configuration
status: draft
origin: code
sourceOfTruth: code
---

# UC-014 Restore an activity with its configuration — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/restoreConfiguration/README.md) | [Analysis](../../../analysis/use-cases/restoreConfiguration/README.md) | [Design](../../../design/use-cases/restoreConfiguration/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/restoreConfiguration/README.md#tests) |

Design: [README](../../../design/use-cases/restoreConfiguration/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `restore_local_autograder_plugin` | class | `backup/moodle2/restore_local_autograder_plugin.class.php:55` | yes |
| `restore_local_autograder_plugin::after_restore_module` | method | `backup/moodle2/restore_local_autograder_plugin.class.php:92` | yes |
| `restore_local_autograder_plugin::remapped_filling` | method | `backup/moodle2/restore_local_autograder_plugin.class.php:181` | yes |
| `catch_up_module` | task | `classes/task/catch_up_module.php:37` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Restoring an enabled activity queues a catch-up | main flow | `tests/backup_restore_test.php:135` | passing |
| Restoring a rubric marks the same levels on the new criteria | main flow, step 2 | `tests/backup_restore_test.php:234` | passing |
| A rubric with nothing to mark is restored off | A2 | `tests/backup_restore_test.php:312` | passing |
| Restoring a disabled activity queues nothing | A3 | `tests/backup_restore_test.php:184` | passing |
| No automated test | A1 |  | not run |
