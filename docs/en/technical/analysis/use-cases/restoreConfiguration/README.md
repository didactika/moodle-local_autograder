---
id: UC-014
name: restoreConfiguration
title: Restore an activity with its configuration
status: draft
origin: code
sourceOfTruth: code
---

# UC-014 Restore an activity with its configuration — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/restoreConfiguration/README.md) | **Analysis** | [Design](../../../design/use-cases/restoreConfiguration/README.md) | [Implementation](../../../implementation/use-cases/restoreConfiguration/README.md) | [Tests](../../../implementation/use-cases/restoreConfiguration/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/restoreConfiguration/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| RestoreConfigurationView | boundary | The page that the actor uses. |
| BackupConfigurationController | control | Copies the configuration to and from a backup. |
| ActivityTypeController | control | Knows which types qualify and which the site allows. |
| DecisionController | control | The only one that creates, moves and settles decisions. |
| ActivityType | entity | A kind of activity that can use Autograder. |
| Configuration | entity | The settings of Autograder in one activity: whether it is on, the grade to assign and the time to wait. |
| Decision | entity | What Autograder has decided for one student in one activity: wait, grade, cancel or fail. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The control ends before saving. |
| A2 | `save` with the switch off. |
| A3 | `decideStudents` is not called. |

## Collaboration

![Collaboration](./collaboration.svg)
