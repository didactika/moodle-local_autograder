---
id: REQ
status: draft
origin: code
sourceOfTruth: code
---

# Requirements

## Index

- [Vision](./vision.md)
- [Actors](./actors.md)
- [Requirements catalogue](./requirements.md)

## Use cases

<!-- use-cases:start -->

15 use cases, 4 actors.

| ID | Use case | Actor | Package | Requirement | Analysis | Design | Implementation | Status |
| --- | --- | --- | --- | --- | --- | --- | --- | --- |
| UC-001 | [Turn Autograder on in an activity](./use-cases/configureAutograder/README.md) | [Teacher](./context-teacher.svg) | Configuration | RF-001 | [card](../analysis/use-cases/configureAutograder/README.md) | [card](../design/use-cases/configureAutograder/README.md) | [card](../implementation/use-cases/configureAutograder/README.md) | draft |
| UC-002 | [Choose the activity types](./use-cases/chooseActivityTypes/README.md) | [Administrator](./context-administrator.svg) | Site | RF-002 | [card](../analysis/use-cases/chooseActivityTypes/README.md) | [card](../design/use-cases/chooseActivityTypes/README.md) | [card](../implementation/use-cases/chooseActivityTypes/README.md) | draft |
| UC-003 | [Grade a student when the date arrives](./use-cases/gradeStudent/README.md) | [Scheduler](./context-scheduler.svg) | Grading | RF-003 | [card](../analysis/use-cases/gradeStudent/README.md) | [card](../design/use-cases/gradeStudent/README.md) | [card](../implementation/use-cases/gradeStudent/README.md) | draft |
| UC-004 | [Reconsider a decision after a change](./use-cases/reconsiderDecision/README.md) | [System](./context-system.svg) | Grading | RF-004 | [card](../analysis/use-cases/reconsiderDecision/README.md) | [card](../design/use-cases/reconsiderDecision/README.md) | [card](../implementation/use-cases/reconsiderDecision/README.md) | draft |
| UC-005 | [Choose the result of a rubric or a marking guide](./use-cases/chooseAdvancedGrade/README.md) | [Teacher](./context-teacher.svg) | Configuration | RF-006 | [card](../analysis/use-cases/chooseAdvancedGrade/README.md) | [card](../design/use-cases/chooseAdvancedGrade/README.md) | [card](../implementation/use-cases/chooseAdvancedGrade/README.md) | draft |
| UC-006 | [Ask not to sign automatic grades](./use-cases/optOutOfGrading/README.md) | [Teacher](./context-teacher.svg) | Site | RF-007 | [card](../analysis/use-cases/optOutOfGrading/README.md) | [card](../design/use-cases/optOutOfGrading/README.md) | [card](../implementation/use-cases/optOutOfGrading/README.md) | draft |
| UC-007 | [Set who signs and what is kept](./use-cases/setSitePolicy/README.md) | [Administrator](./context-administrator.svg) | Site | RF-008 | [card](../analysis/use-cases/setSitePolicy/README.md) | [card](../design/use-cases/setSitePolicy/README.md) | [card](../implementation/use-cases/setSitePolicy/README.md) | draft |
| UC-008 | [Report the failed grades to the teachers](./use-cases/notifyFailures/README.md) | [Scheduler](./context-scheduler.svg) | Upkeep | RF-005 | [card](../analysis/use-cases/notifyFailures/README.md) | [card](../design/use-cases/notifyFailures/README.md) | [card](../implementation/use-cases/notifyFailures/README.md) | draft |
| UC-009 | [Requeue the grades that lost their task](./use-cases/requeueLostGrades/README.md) | [Scheduler](./context-scheduler.svg) | Grading | RF-009 | [card](../analysis/use-cases/requeueLostGrades/README.md) | [card](../design/use-cases/requeueLostGrades/README.md) | [card](../implementation/use-cases/requeueLostGrades/README.md) | draft |
| UC-010 | [Delete the old history](./use-cases/purgeHistory/README.md) | [Scheduler](./context-scheduler.svg) | Upkeep | RF-010 | [card](../analysis/use-cases/purgeHistory/README.md) | [card](../design/use-cases/purgeHistory/README.md) | [card](../implementation/use-cases/purgeHistory/README.md) | draft |
| UC-011 | [Include the configuration in a backup](./use-cases/backupConfiguration/README.md) | [Teacher](./context-teacher.svg) | SiteData | RF-011 | [card](../analysis/use-cases/backupConfiguration/README.md) | [card](../design/use-cases/backupConfiguration/README.md) | [card](../implementation/use-cases/backupConfiguration/README.md) | draft |
| UC-012 | [Export the data of a person](./use-cases/exportPersonalData/README.md) | [Administrator](./context-administrator.svg) | SiteData | RF-012 | [card](../analysis/use-cases/exportPersonalData/README.md) | [card](../design/use-cases/exportPersonalData/README.md) | [card](../implementation/use-cases/exportPersonalData/README.md) | draft |
| UC-013 | [Delete the data of people](./use-cases/deletePersonalData/README.md) | [Administrator](./context-administrator.svg) | SiteData | RF-012 | [card](../analysis/use-cases/deletePersonalData/README.md) | [card](../design/use-cases/deletePersonalData/README.md) | [card](../implementation/use-cases/deletePersonalData/README.md) | draft |
| UC-014 | [Restore an activity with its configuration](./use-cases/restoreConfiguration/README.md) | [Teacher](./context-teacher.svg) | SiteData | RF-011 | [card](../analysis/use-cases/restoreConfiguration/README.md) | [card](../design/use-cases/restoreConfiguration/README.md) | [card](../implementation/use-cases/restoreConfiguration/README.md) | draft |
| UC-015 | [Delete what belongs to nothing any more](./use-cases/deleteObsoleteData/README.md) | [System](./context-system.svg) | Upkeep | RF-013 | [card](../analysis/use-cases/deleteObsoleteData/README.md) | [card](../design/use-cases/deleteObsoleteData/README.md) | [card](../implementation/use-cases/deleteObsoleteData/README.md) | draft |

### Use-case diagram

![Use cases](./use-case-overview.svg)

### By actor

#### Administrator

![Administrator](./use-cases-administrator.svg)

#### Scheduler

![Scheduler](./use-cases-scheduler.svg)

#### System

![System](./use-cases-system.svg)

#### Teacher

![Teacher](./use-cases-teacher.svg)

### By package

#### Configuration

![Configuration](./use-cases-package_configuration.svg)

#### Site

![Site](./use-cases-package_site.svg)

#### Grading

![Grading](./use-cases-package_grading.svg)

#### Upkeep

![Upkeep](./use-cases-package_upkeep.svg)

#### SiteData

![SiteData](./use-cases-package_sitedata.svg)

<!-- use-cases:end -->

## Conventions

- The context diagram of an actor shows the situations it can be in; each arrow is a use case.
- The specification of a use case is a conversation between the actor and the system: the thick line is the main flow, the dashed one an alternative and the dotted one the way out. The codes `A1`, `A2`... are those of its alternative flows.
