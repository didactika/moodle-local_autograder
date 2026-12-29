---
id: UC-004
name: reconsiderDecision
title: Reconsider a decision after a change
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Reconsider a decision after a change — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/reconsiderDecision/README.md) | [Analysis](../../../analysis/use-cases/reconsiderDecision/README.md) | **Design** | [Implementation](../../../implementation/use-cases/reconsiderDecision/README.md) | [Tests](../../../implementation/use-cases/reconsiderDecision/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/reconsiderDecision/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `observer` | class | `classes/observer.php:41` |
| `observer::graded` | method | `classes/observer.php:97` |
| `observer::hand_back` | method | `classes/observer.php:367` |
| `decision_repository::ensure` | method | `classes/local/decision/decision_repository.php:207` |
| `decision_repository::move` | method | `classes/local/decision/decision_repository.php:333` |
| `module_adapter::release_override` | method | `classes/local/module/module_adapter.php:262` |
| `recalculate_module` | task | `classes/task/recalculate_module.php:36` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `local_autograder\observer` | 26 Moodle events of `db/events.php:32` | `decision_cancelled` when it is called off | none |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_autograder_decision` | create, update |
| `task_adhoc` | create or delete |
| `local_autograder_grade_log` | create |
| `grade_grades` | update in A4 |
