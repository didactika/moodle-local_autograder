---
id: UC-004
name: reconsiderDecision
title: Reconsider a decision after a change
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Reconsider a decision after a change — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/reconsiderDecision/README.md) | [Analysis](../../../analysis/use-cases/reconsiderDecision/README.md) | [Design](../../../design/use-cases/reconsiderDecision/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/reconsiderDecision/README.md#tests) |

Design: [README](../../../design/use-cases/reconsiderDecision/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `observer` | class | `classes/observer.php:41` | yes |
| `observer::graded` | method | `classes/observer.php:97` | yes |
| `observer::hand_back` | method | `classes/observer.php:367` | yes |
| `decision_repository::ensure` | method | `classes/local/decision/decision_repository.php:207` | yes |
| `decision_repository::move` | method | `classes/local/decision/decision_repository.php:333` | yes |
| `module_adapter::release_override` | method | `classes/local/module/module_adapter.php:262` | yes |
| `recalculate_module` | task | `classes/task/recalculate_module.php:36` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| A hand-in creates the decision | main flow | `tests/observer_test.php:94` | passing |
| Unenrolling cancels the decision | A2 | `tests/observer_test.php:203` | passing |
| A grade by hand cancels the decision | A3, RN-003 | `tests/observer_test.php:108` | passing |
| Withdrawing the grade picks the decision back up | A3 | `tests/observer_test.php:126` | passing |
| Withdrawing it too late leaves the decision closed | A3 | `tests/observer_test.php:149` | passing |
| Marking the essay gives the gradebook back to the quiz | A4, RN-008 | `tests/local/quiz_test.php:72` | passing |
| A shorter wait moves the students already waiting | A5 | `tests/local/reconsider_test.php:91` | passing |
| Enrolling a student again picks their decision back up | RN-006 | `tests/observer_test.php:237` | passing |
| No automated test | A1 |  | not run |
