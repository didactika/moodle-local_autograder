---
id: UC-004
name: reconsiderDecision
title: Reconsider a decision after a change
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Reconsider a decision after a change — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/reconsiderDecision/README.md) | **Analysis** | [Design](../../../design/use-cases/reconsiderDecision/README.md) | [Implementation](../../../implementation/use-cases/reconsiderDecision/README.md) | [Tests](../../../implementation/use-cases/reconsiderDecision/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/reconsiderDecision/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| System | boundary | Where Moodle or the cron starts it. |
| DecisionController | control | The only one that creates, moves and settles decisions. |
| DueDateController | control | Tells whether the student did the activity and when the grade is due. |
| GradeLogController | control | Writes and deletes the lines of the log. |
| Configuration | entity | The settings of Autograder in one activity: whether it is on, the grade to assign and the time to wait. |
| DueDate | entity | When a decision is due: a baseline date plus the time to wait. |
| Decision | entity | What Autograder has decided for one student in one activity: wait, grade, cancel or fail. |
| GradeLog | entity | One line for each thing done with a decision, kept apart from it. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The control ends before planning. |
| A2 | `cancel` with the reason. |
| A3 | `cancel` with the manual status, or `move`. |
| A4 | `releaseGrade` and `recordOutcome`. |
| A5 | `move` for each pending decision. |

## Collaboration

![Collaboration](./collaboration.svg)
