---
id: UC-015
name: deleteObsoleteData
title: Delete what belongs to nothing any more
status: draft
origin: code
sourceOfTruth: code
---

# UC-015 Delete what belongs to nothing any more — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteObsoleteData/README.md) | **Analysis** | [Design](../../../design/use-cases/deleteObsoleteData/README.md) | [Implementation](../../../implementation/use-cases/deleteObsoleteData/README.md) | [Tests](../../../implementation/use-cases/deleteObsoleteData/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/deleteObsoleteData/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| System | boundary | Where Moodle or the cron starts it. |
| DecisionController | control | The only one that creates, moves and settles decisions. |
| GradeLogController | control | Writes and deletes the lines of the log. |
| Decision | entity | What Autograder has decided for one student in one activity: wait, grade, cancel or fail. |
| GradeLog | entity | One line for each thing done with a decision, kept apart from it. |
| Configuration | entity | The settings of Autograder in one activity: whether it is on, the grade to assign and the time to wait. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `deleteByCourse` on the three concepts. |
| A2 | `deleteByCourse`, then `decideStudents`. |

## Collaboration

![Collaboration](./collaboration.svg)
