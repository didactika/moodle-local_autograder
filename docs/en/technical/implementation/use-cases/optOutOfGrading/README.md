---
id: UC-006
name: optOutOfGrading
title: Ask not to sign automatic grades
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 Ask not to sign automatic grades — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/optOutOfGrading/README.md) | [Analysis](../../../analysis/use-cases/optOutOfGrading/README.md) | [Design](../../../design/use-cases/optOutOfGrading/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/optOutOfGrading/README.md#tests) |

Design: [README](../../../design/use-cases/optOutOfGrading/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `local_autograder_extend_navigation_user_settings` | callback | `lib.php:76` | yes |
| `optout.php` | page | `optout.php:36` | yes |
| `optout_form` | form | `classes/form/optout_form.php:32` | yes |
| `grader_picker::usable` | method | `classes/local/grading/grader_picker.php:96` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| The opt-out counts while the site offers it | main flow, A3, RN-011 | `tests/local/grader_picker_test.php:143` | passing |
| The next closest teacher signs instead | RN-004, RN-011 | `tests/local/grader_picker_test.php:239` | passing |
| No automated test | A1, A2 |  | not run |
