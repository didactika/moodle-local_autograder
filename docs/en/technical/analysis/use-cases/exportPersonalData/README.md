---
id: UC-012
name: exportPersonalData
title: Export the data of a person
status: draft
origin: code
sourceOfTruth: code
---

# UC-012 Export the data of a person — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/exportPersonalData/README.md) | **Analysis** | [Design](../../../design/use-cases/exportPersonalData/README.md) | [Implementation](../../../implementation/use-cases/exportPersonalData/README.md) | [Tests](../../../implementation/use-cases/exportPersonalData/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/exportPersonalData/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| ExportPersonalDataView | boundary | The page that the actor uses. |
| ExportPersonalDataController | control | Gathers the data of a person for a privacy request. |
| Decision | entity | What Autograder has decided for one student in one activity: wait, grade, cancel or fail. |
| GradeLog | entity | One line for each thing done with a decision, kept apart from it. |
| Configuration | entity | The settings of Autograder in one activity: whether it is on, the grade to assign and the time to wait. |
| OptOut | entity | The wish of a teacher not to have automatic grades recorded in their name. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `findByPerson` returns nothing. |

## Collaboration

![Collaboration](./collaboration.svg)
