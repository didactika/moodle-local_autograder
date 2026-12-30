---
id: UC-007
name: setSitePolicy
title: Set who signs and what is kept
status: draft
origin: code
sourceOfTruth: code
---

# UC-007 Set who signs and what is kept — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/setSitePolicy/README.md) | [Analysis](../../../analysis/use-cases/setSitePolicy/README.md) | [Design](../../../design/use-cases/setSitePolicy/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/setSitePolicy/README.md#tests) |

Design: [README](../../../design/use-cases/setSitePolicy/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `settings.php` | settings page | `settings.php:44` | yes |
| `fallback_grader_setting` | setting | `classes/local/config/fallback_grader_setting.php:46` | yes |
| `search_graders::execute` | web service | `classes/external/search_graders.php:73` | yes |
| `grader_search::search` | method | `classes/local/config/grader_search.php:57` | yes |
| `notify_failures::setting_changed` | method | `classes/task/notify_failures.php:115` | yes |
| `GraderPicker` | React component | `js/esm/src/GraderPicker.tsx:27` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| The fallback grader is searched and saved | main flow, A1 | `tests/behat/pages.feature:30` | passing |
| The fallback grader signs in a course with nobody | RN-004 | `tests/local/grader_picker_test.php:99` | passing |
| Two possible teachers are chosen between predictably | main flow | `tests/local/grader_picker_test.php:279` | passing |
| Turning the summary on leaves earlier failures out | A3 | `tests/task/notify_failures_test.php:151` | passing |
| No automated test | A2 |  | not run |
