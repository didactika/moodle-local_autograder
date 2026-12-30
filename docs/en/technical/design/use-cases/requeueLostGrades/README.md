---
id: UC-009
name: requeueLostGrades
title: Requeue the grades that lost their task
status: draft
origin: code
sourceOfTruth: code
---

# UC-009 Requeue the grades that lost their task — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/requeueLostGrades/README.md) | [Analysis](../../../analysis/use-cases/requeueLostGrades/README.md) | **Design** | [Implementation](../../../implementation/use-cases/requeueLostGrades/README.md) | [Tests](../../../implementation/use-cases/requeueLostGrades/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/requeueLostGrades/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `reconcile_pending::execute` | task | `classes/task/reconcile_pending.php:45` |
| `decision_repository::orphaned_pending` | method | `classes/local/decision/decision_repository.php:172` |
| `decision_repository::schedule` | method | `classes/local/decision/decision_repository.php:362` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `local_autograder\task\reconcile_pending` | none | a `grade_student` task for each decision | none |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_autograder_decision` | read, update |
| `task_adhoc` | read, create |
