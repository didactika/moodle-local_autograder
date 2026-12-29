---
id: UC-003
name: gradeStudent
title: Grade a student when the date arrives
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 Grade a student when the date arrives — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/gradeStudent/README.md) | **Analysis** | [Design](../../../design/use-cases/gradeStudent/README.md) | [Implementation](../../../implementation/use-cases/gradeStudent/README.md) | [Tests](../../../implementation/use-cases/gradeStudent/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/gradeStudent/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| Scheduler | boundary | Where Moodle or the cron starts it. |
| DecisionController | control | The only one that creates, moves and settles decisions. |
| DueDateController | control | Tells whether the student did the activity and when the grade is due. |
| GraderController | control | Chooses who signs the grade of a student. |
| GradeLogController | control | Writes and deletes the lines of the log. |
| Decision | entity | What Autograder has decided for one student in one activity: wait, grade, cancel or fail. |
| DueDate | entity | When a decision is due: a baseline date plus the time to wait. |
| Grader | entity | The teacher in whose name a grade is recorded, or the fallback grader of the site. |
| GradeLog | entity | One line for each thing done with a decision, kept apart from it. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `cancel` with the reason. |
| A2 | `cancel` with the manual status. |
| A3 | `move` with the new date. |
| A4 | `chooseGrader` returns nobody. |
| A5 | `writeGrade` is called again with the fallback grader. |

## Collaboration

![Collaboration](./collaboration.svg)
