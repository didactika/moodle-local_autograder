---
id: UC-013
name: deletePersonalData
title: Delete the data of people
status: draft
origin: code
sourceOfTruth: code
---

# UC-013 Delete the data of people — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deletePersonalData/README.md) | [Analysis](../../../analysis/use-cases/deletePersonalData/README.md) | **Design** | [Implementation](../../../implementation/use-cases/deletePersonalData/README.md) | [Tests](../../../implementation/use-cases/deletePersonalData/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/deletePersonalData/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `provider::delete_data_for_user` | method | `classes/privacy/provider.php:318` |
| `provider::delete_data_for_users` | method | `classes/privacy/provider.php:334` |
| `provider::delete_data_for_all_users_in_context` | method | `classes/privacy/provider.php:305` |
| `provider::purge_users_in_cm` | method | `classes/privacy/provider.php:373` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `provider::delete_data_for_user(approved_contextlist)` | the person and their activities | none | none |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_autograder_decision`, `local_autograder_grade_log` | delete; `graderid` becomes null |
| `local_autograder_config` | `usermodified` becomes 0; deleted in A1 |
| `task_adhoc` | delete |
