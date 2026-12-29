---
id: UC-010
name: purgeHistory
title: Delete the old history
status: draft
origin: code
sourceOfTruth: code
---

# UC-010 Delete the old history — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/purgeHistory/README.md) | **Analysis** | [Design](../../../design/use-cases/purgeHistory/README.md) | [Implementation](../../../implementation/use-cases/purgeHistory/README.md) | [Tests](../../../implementation/use-cases/purgeHistory/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/purgeHistory/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| Scheduler | boundary | Where Moodle or the cron starts it. |
| DecisionController | control | The only one that creates, moves and settles decisions. |
| GradeLogController | control | Writes and deletes the lines of the log. |
| SitePolicy | entity | The settings of the site: notices, history, teaching roles, teacher selection, fallback grader and opt-out. |
| Decision | entity | What Autograder has decided for one student in one activity: wait, grade, cancel or fail. |
| GradeLog | entity | One line for each thing done with a decision, kept apart from it. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The control ends before deleting. |
| A2 | `deleteSettledBefore` stops at the limit. |

## Collaboration

![Collaboration](./collaboration.svg)
