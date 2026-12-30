---
id: UC-005
name: chooseAdvancedGrade
title: Choose the result of a rubric or a marking guide
status: draft
origin: code
sourceOfTruth: code
---

# UC-005 Choose the result of a rubric or a marking guide — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/chooseAdvancedGrade/README.md) | [Analysis](../../../analysis/use-cases/chooseAdvancedGrade/README.md) | **Design** | [Implementation](../../../implementation/use-cases/chooseAdvancedGrade/README.md) | [Tests](../../../implementation/use-cases/chooseAdvancedGrade/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/chooseAdvancedGrade/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `advanced.php` | page | `advanced.php:46` |
| `advanced_grading_form` | form | `classes/form/advanced_grading_form.php:48` |
| `advanced_grading::template_instance` | method | `classes/local/grading/advanced_grading.php:114` |
| `advanced_grading::encode` | method | `classes/local/grading/advanced_grading.php:251` |
| `advanced_grading::filling_is_current` | method | `classes/local/grading/advanced_grading.php:271` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `advanced.php` | `cmid`, `advancedgrading` | redirect to the settings of the activity | the capability is missing; the notices of A1 and A2 |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_autograder_config` (`advancedgrading`) | create or update |
| `gradingform_rubric_*`, `gradingform_guide_*` | read |
