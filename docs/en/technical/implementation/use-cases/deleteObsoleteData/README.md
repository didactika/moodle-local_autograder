---
id: UC-015
name: deleteObsoleteData
title: Delete what belongs to nothing any more
status: draft
origin: code
sourceOfTruth: code
---

# UC-015 Delete what belongs to nothing any more — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteObsoleteData/README.md) | [Analysis](../../../analysis/use-cases/deleteObsoleteData/README.md) | [Design](../../../design/use-cases/deleteObsoleteData/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/deleteObsoleteData/README.md#tests) |

Design: [README](../../../design/use-cases/deleteObsoleteData/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `observer::module_deleted` | method | `classes/observer.php:264` | yes |
| `observer::course_deleted` | method | `classes/observer.php:281` | yes |
| `observer::course_reset` | method | `classes/observer.php:301` | yes |
| `decision_repository::delete_for_cm` | method | `classes/local/decision/decision_repository.php:500` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Deleting the activity removes its decisions and configuration | main flow | `tests/observer_test.php:255` | passing |
| Deleting the course removes everything of it | A1 | `tests/observer_test.php:278` | passing |
| Resetting the course clears and decides again | A2 | `tests/observer_test.php:308` | passing |
