---
id: UC-002
name: chooseActivityTypes
title: Choose the activity types
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 Choose the activity types — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/chooseActivityTypes/README.md) | **Analysis** | [Design](../../../design/use-cases/chooseActivityTypes/README.md) | [Implementation](../../../implementation/use-cases/chooseActivityTypes/README.md) | [Tests](../../../implementation/use-cases/chooseActivityTypes/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/chooseActivityTypes/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| ChooseActivityTypesView | boundary | The page that the actor uses. |
| ActivityTypeController | control | Knows which types qualify and which the site allows. |
| DecisionController | control | The only one that creates, moves and settles decisions. |
| ActivityType | entity | A kind of activity that can use Autograder. |
| Configuration | entity | The settings of Autograder in one activity: whether it is on, the grade to assign and the time to wait. |
| Decision | entity | What Autograder has decided for one student in one activity: wait, grade, cancel or fail. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `cancelPending` for each activity of the type. |
| A2 | `setTypeEnabled` raises an error. |
| A3 | The view restores the switch. |

## Collaboration

![Collaboration](./collaboration.svg)
