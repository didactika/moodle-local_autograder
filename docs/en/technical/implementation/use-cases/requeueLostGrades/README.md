---
id: UC-009
name: requeueLostGrades
title: Requeue the grades that lost their task
status: draft
origin: code
sourceOfTruth: code
---

# UC-009 Requeue the grades that lost their task — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/requeueLostGrades/README.md) | [Analysis](../../../analysis/use-cases/requeueLostGrades/README.md) | [Design](../../../design/use-cases/requeueLostGrades/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/requeueLostGrades/README.md#tests) |

Design: [README](../../../design/use-cases/requeueLostGrades/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `reconcile_pending::execute` | task | `classes/task/reconcile_pending.php:45` | yes |
| `decision_repository::orphaned_pending` | method | `classes/local/decision/decision_repository.php:172` | yes |
| `decision_repository::schedule` | method | `classes/local/decision/decision_repository.php:362` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| A decision that lost its task is queued again | main flow, RN-013 | `tests/task/grade_student_test.php:308` | passing |
| Only due decisions without a task are found | A1 | `tests/local/decision_repository_test.php:211` | passing |
| No automated test | A2 |  | not run |
