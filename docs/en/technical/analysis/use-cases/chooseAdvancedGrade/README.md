---
id: UC-005
name: chooseAdvancedGrade
title: Choose the result of a rubric or a marking guide
status: draft
origin: code
sourceOfTruth: code
---

# UC-005 Choose the result of a rubric or a marking guide — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/chooseAdvancedGrade/README.md) | **Analysis** | [Design](../../../design/use-cases/chooseAdvancedGrade/README.md) | [Implementation](../../../implementation/use-cases/chooseAdvancedGrade/README.md) | [Tests](../../../implementation/use-cases/chooseAdvancedGrade/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/chooseAdvancedGrade/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| ChooseAdvancedGradeView | boundary | The page that the actor uses. |
| ConfigurationController | control | Checks and saves the settings of an activity. |
| Configuration | entity | The settings of Autograder in one activity: whether it is on, the grade to assign and the time to wait. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The view goes back without calling `saveFilling`. |
| A2 | `isDefined` returns false. |
| A3 | The grading element of Moodle returns the error. |
| A4 | The view sends nothing. |

## Collaboration

![Collaboration](./collaboration.svg)
