---
id: UC-012
name: exportPersonalData
title: Export the data of a person
status: draft
origin: code
sourceOfTruth: code
---

# UC-012 Export the data of a person — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/exportPersonalData/README.md) | [Analysis](../../../analysis/use-cases/exportPersonalData/README.md) | **Design** | [Implementation](../../../implementation/use-cases/exportPersonalData/README.md) | [Tests](../../../implementation/use-cases/exportPersonalData/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/exportPersonalData/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `provider::get_metadata` | method | `classes/privacy/provider.php:53` |
| `provider::get_contexts_for_userid` | method | `classes/privacy/provider.php:111` |
| `provider::export_user_data` | method | `classes/privacy/provider.php:195` |
| `provider::export_user_preferences` | method | `classes/privacy/provider.php:285` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `provider::export_user_data(approved_contextlist)` | the person and their activities | `decisions`, `entries` and the configuration | none |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_autograder_decision`, `local_autograder_grade_log`, `local_autograder_config` | read |
| `user_preferences` | read |
