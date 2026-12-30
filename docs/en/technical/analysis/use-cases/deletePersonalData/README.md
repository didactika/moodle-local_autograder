---
id: UC-013
name: deletePersonalData
title: Delete the data of people
status: draft
origin: code
sourceOfTruth: code
---

# UC-013 Delete the data of people — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deletePersonalData/README.md) | **Analysis** | [Design](../../../design/use-cases/deletePersonalData/README.md) | [Implementation](../../../implementation/use-cases/deletePersonalData/README.md) | [Tests](../../../implementation/use-cases/deletePersonalData/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/deletePersonalData/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| DeletePersonalDataView | boundary | The page that the actor uses. |
| DeletePersonalDataController | control | Deletes the data of a person and takes their name off the rest. |
| Decision | entity | What Autograder has decided for one student in one activity: wait, grade, cancel or fail. |
| GradeLog | entity | One line for each thing done with a decision, kept apart from it. |
| Configuration | entity | The settings of Autograder in one activity: whether it is on, the grade to assign and the time to wait. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `deleteByActivity` on the three concepts. |

## Collaboration

![Collaboration](./collaboration.svg)
