---
id: UC-006
name: optOutOfGrading
title: Ask not to sign automatic grades
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 Ask not to sign automatic grades — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/optOutOfGrading/README.md) | [Analysis](../../../analysis/use-cases/optOutOfGrading/README.md) | **Design** | [Implementation](../../../implementation/use-cases/optOutOfGrading/README.md) | [Tests](../../../implementation/use-cases/optOutOfGrading/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/optOutOfGrading/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `local_autograder_extend_navigation_user_settings` | callback | `lib.php:76` |
| `optout.php` | page | `optout.php:36` |
| `optout_form` | form | `classes/form/optout_form.php:32` |
| `grader_picker::usable` | method | `classes/local/grading/grader_picker.php:96` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `optout.php` | `userid`, `optout` | redirect to the preferences | `preference:notoffered`; the capability is missing |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `user_preferences` (`local_autograder_optout`) | create or update |
