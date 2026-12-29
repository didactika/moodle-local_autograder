---
id: UC-015
name: deleteObsoleteData
title: Delete what belongs to nothing any more
status: draft
origin: code
sourceOfTruth: code
---

# UC-015 Delete what belongs to nothing any more — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteObsoleteData/README.md) | [Analysis](../../../analysis/use-cases/deleteObsoleteData/README.md) | **Design** | [Implementation](../../../implementation/use-cases/deleteObsoleteData/README.md) | [Tests](../../../implementation/use-cases/deleteObsoleteData/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/deleteObsoleteData/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `observer::module_deleted` | method | `classes/observer.php:264` |
| `observer::course_deleted` | method | `classes/observer.php:281` |
| `observer::course_reset` | method | `classes/observer.php:301` |
| `decision_repository::delete_for_cm` | method | `classes/local/decision/decision_repository.php:500` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `local_autograder\observer` | `course_module_deleted`, `course_deleted`, `course_reset_ended` | rows deleted | none |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_autograder_decision`, `local_autograder_grade_log` | delete |
| `local_autograder_config` | delete, except in A2 |
| `task_adhoc` | delete; create in A2 |
