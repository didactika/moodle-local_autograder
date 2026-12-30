---
id: UC-001
name: configureAutograder
title: Turn Autograder on in an activity
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 Turn Autograder on in an activity — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/configureAutograder/README.md) | **Analysis** | [Design](../../../design/use-cases/configureAutograder/README.md) | [Implementation](../../../implementation/use-cases/configureAutograder/README.md) | [Tests](../../../implementation/use-cases/configureAutograder/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/configureAutograder/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| ConfigureAutograderView | boundary | The page that the actor uses. |
| ConfigurationController | control | Checks and saves the settings of an activity. |
| DueDateController | control | Tells whether the student did the activity and when the grade is due. |
| DecisionController | control | The only one that creates, moves and settles decisions. |
| Configuration | entity | The settings of Autograder in one activity: whether it is on, the grade to assign and the time to wait. |
| Decision | entity | What Autograder has decided for one student in one activity: wait, grade, cancel or fail. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The view shows the errors that `checkSettings` returns. |
| A2 | `saveConfiguration` with the switch off. |
| A3 | `canTellWhenDone` returns false. |
| A4 | `cancelPending` in place of `decideStudents`. |

## Collaboration

![Collaboration](./collaboration.svg)
