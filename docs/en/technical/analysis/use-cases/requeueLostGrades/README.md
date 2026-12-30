---
id: UC-009
name: requeueLostGrades
title: Requeue the grades that lost their task
status: draft
origin: code
sourceOfTruth: code
---

# UC-009 Requeue the grades that lost their task — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/requeueLostGrades/README.md) | **Analysis** | [Design](../../../design/use-cases/requeueLostGrades/README.md) | [Implementation](../../../implementation/use-cases/requeueLostGrades/README.md) | [Tests](../../../implementation/use-cases/requeueLostGrades/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/requeueLostGrades/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| Scheduler | boundary | Where Moodle or the cron starts it. |
| DecisionController | control | The only one that creates, moves and settles decisions. |
| Decision | entity | What Autograder has decided for one student in one activity: wait, grade, cancel or fail. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `findDueWithoutTask` returns nothing. |
| A2 | `findDueWithoutTask` stops at 500. |

## Collaboration

![Collaboration](./collaboration.svg)
