---
id: UC-008
name: notifyFailures
title: Report the failed grades to the teachers
status: draft
origin: code
sourceOfTruth: code
---

# UC-008 Report the failed grades to the teachers — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/notifyFailures/README.md) | **Analysis** | [Design](../../../design/use-cases/notifyFailures/README.md) | [Implementation](../../../implementation/use-cases/notifyFailures/README.md) | [Tests](../../../implementation/use-cases/notifyFailures/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/notifyFailures/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| Scheduler | boundary | Where Moodle or the cron starts it. |
| NotifyFailuresController | control | Groups the failures by activity and by person, and sends one message to each. |
| SitePolicy | entity | The settings of the site: notices, history, teaching roles, teacher selection, fallback grader and opt-out. |
| Decision | entity | What Autograder has decided for one student in one activity: wait, grade, cancel or fail. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The control ends at once. |
| A2 | The control saves the time. |
| A3 | `sendSummary` cuts the list. |

## Collaboration

![Collaboration](./collaboration.svg)
