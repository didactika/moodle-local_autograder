---
id: UC-002
name: chooseActivityTypes
title: Choose the activity types
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 Choose the activity types — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/chooseActivityTypes/README.md) | [Analysis](../../../analysis/use-cases/chooseActivityTypes/README.md) | [Design](../../../design/use-cases/chooseActivityTypes/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/chooseActivityTypes/README.md#tests) |

Design: [README](../../../design/use-cases/chooseActivityTypes/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `modules.php` | page | `modules.php:35` | yes |
| `modules_page` | output class | `classes/output/modules_page.php:35` | yes |
| `Modules` | React component | `js/esm/src/Modules.tsx:35` | yes |
| `set_module_type::execute` | web service | `classes/external/set_module_type.php:57` | yes |
| `eligibility::set_module_type_enabled` | method | `classes/local/config/eligibility.php:111` | yes |
| `eligibility::apply_type_switch` | method | `classes/local/config/eligibility.php:156` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| A type is switched off and on | main flow, A1 | `tests/external/set_module_type_test.php:34` | passing |
| A type that cannot be graded is refused | A2 | `tests/external/set_module_type_test.php:51` | passing |
| It needs the capability to manage | RF-002 | `tests/external/set_module_type_test.php:62` | passing |
| An activity type is switched off and on in the page | main flow, A1 | `tests/behat/pages.feature:19` | passing |
| The types that take work are supported | RN-010 | `tests/local/eligibility_test.php:35` | passing |
| The other types are not supported | RN-010 | `tests/local/eligibility_test.php:45` | passing |
| An unsupported type cannot be turned on | A2 | `tests/local/eligibility_test.php:65` | passing |
| A type that is off gets no section | A1 | `tests/form/module_form_test.php:122` | passing |
| No automated test | A3 |  | not run |
