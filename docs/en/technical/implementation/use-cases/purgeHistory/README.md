---
id: UC-010
name: purgeHistory
title: Delete the old history
status: draft
origin: code
sourceOfTruth: code
---

# UC-010 Delete the old history — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/purgeHistory/README.md) | [Analysis](../../../analysis/use-cases/purgeHistory/README.md) | [Design](../../../design/use-cases/purgeHistory/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/purgeHistory/README.md#tests) |

Design: [README](../../../design/use-cases/purgeHistory/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `purge_history::execute` | task | `classes/task/purge_history.php:42` | yes |
| `decision_repository::purge_settled_before` | method | `classes/local/decision/decision_repository.php:535` | yes |
| `grade_log_repository::purge_before` | method | `classes/local/grading/grade_log_repository.php:129` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| The purge spares pending decisions | main flow, RN-009 | `tests/local/decision_repository_test.php:233` | passing |
| The task deletes only what is finished and old | main flow, RN-009 | `tests/task/purge_history_test.php:32` | passing |
| A retention of zero keeps everything | A1 | `tests/task/purge_history_test.php:58` | passing |
| No automated test | A2 |  | not run |
