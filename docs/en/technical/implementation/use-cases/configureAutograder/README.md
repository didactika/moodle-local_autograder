---
id: UC-001
name: configureAutograder
title: Turn Autograder on in an activity
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 Turn Autograder on in an activity — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/configureAutograder/README.md) | [Analysis](../../../analysis/use-cases/configureAutograder/README.md) | [Design](../../../design/use-cases/configureAutograder/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/configureAutograder/README.md#tests) |

Design: [README](../../../design/use-cases/configureAutograder/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `local_autograder_coursemodule_standard_elements` | callback | `lib.php:35` | yes |
| `autograder_section::add_elements` | method | `classes/form/autograder_section.php:62` | yes |
| `autograder_section::validate` | method | `classes/form/autograder_section.php:442` | yes |
| `autograder_section::save` | method | `classes/form/autograder_section.php:729` | yes |
| `config_repository::upsert_for_cm` | method | `classes/local/config/config_repository.php:101` | yes |
| `catch_up_module` | task | `classes/task/catch_up_module.php:37` | yes |
| `cancel_module` | task | `classes/task/cancel_module.php:30` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| The section shows when an activity is added | main flow, step 1 | `tests/form/module_form_test.php:45` | passing |
| A saved configuration is shown again | main flow | `tests/form/module_form_test.php:140` | passing |
| Unacceptable grades are refused | A1 | `tests/form/autograder_section_test.php:126` | passing |
| Unacceptable times are refused | A1 | `tests/form/autograder_section_test.php:194` | passing |
| A rubric with nothing chosen is saved off | A2, RN-017 | `tests/form/autograder_section_test.php:303` | passing |
| A type it cannot follow is saved off | A3, RN-019 | `tests/form/autograder_section_test.php:354` | passing |
| Turning it off cancels everything pending | A4, RN-007 | `tests/task/grade_student_test.php:176` | passing |
| Saving the form moves the waiting students at once | RN-007 | `tests/local/reconsider_test.php:164` | passing |
| Without the capability the configuration is left alone | RF-001 | `tests/form/autograder_section_test.php:383` | passing |
