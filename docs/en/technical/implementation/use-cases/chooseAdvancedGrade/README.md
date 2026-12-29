---
id: UC-005
name: chooseAdvancedGrade
title: Choose the result of a rubric or a marking guide
status: draft
origin: code
sourceOfTruth: code
---

# UC-005 Choose the result of a rubric or a marking guide — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/chooseAdvancedGrade/README.md) | [Analysis](../../../analysis/use-cases/chooseAdvancedGrade/README.md) | [Design](../../../design/use-cases/chooseAdvancedGrade/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/chooseAdvancedGrade/README.md#tests) |

Design: [README](../../../design/use-cases/chooseAdvancedGrade/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `advanced.php` | page | `advanced.php:46` | yes |
| `advanced_grading_form` | form | `classes/form/advanced_grading_form.php:48` | yes |
| `advanced_grading::template_instance` | method | `classes/local/grading/advanced_grading.php:114` | yes |
| `advanced_grading::encode` | method | `classes/local/grading/advanced_grading.php:251` | yes |
| `advanced_grading::filling_is_current` | method | `classes/local/grading/advanced_grading.php:271` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| The template of the rubric can be used and is not saved | main flow, step 1 | `tests/local/advanced_grading_test.php:60` | passing |
| The result is saved and read again | main flow, step 2 | `tests/local/advanced_grading_test.php:91` | passing |
| There is no template without a definition | A2 | `tests/local/advanced_grading_test.php:78` | passing |
| A result with a missing criterion no longer matches | RN-017 | `tests/local/advanced_grading_test.php:118` | passing |
| No automated test | A1, A3, A4 |  | not run |
