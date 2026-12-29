---
id: ANA
status: draft
origin: code
sourceOfTruth: code
---

# Analysis

## Analysis classes

Each use case has one boundary. Each main concept has a control, the only one that changes it. A boundary talks to controls, never to the concepts.

![Analysis classes](./class-diagram.svg)

### Configuration

![Analysis classes of Configuration](./class-diagram-configuration.svg)

### Site settings

![Analysis classes of Site settings](./class-diagram-site.svg)

### Grading

![Analysis classes of Grading](./class-diagram-grading.svg)

### Upkeep

![Analysis classes of Upkeep](./class-diagram-upkeep.svg)

### Data of the site

![Analysis classes of Data of the site](./class-diagram-sitedata.svg)

## Use-case realizations

| ID | Use case | Collaboration |
| --- | --- | --- |
| UC-001 | [Turn Autograder on in an activity](./use-cases/configureAutograder/README.md) | [collaboration](./use-cases/configureAutograder/collaboration.svg) |
| UC-002 | [Choose the activity types](./use-cases/chooseActivityTypes/README.md) | [collaboration](./use-cases/chooseActivityTypes/collaboration.svg) |
| UC-003 | [Grade a student when the date arrives](./use-cases/gradeStudent/README.md) | [collaboration](./use-cases/gradeStudent/collaboration.svg) |
| UC-004 | [Reconsider a decision after a change](./use-cases/reconsiderDecision/README.md) | [collaboration](./use-cases/reconsiderDecision/collaboration.svg) |
| UC-005 | [Choose the result of a rubric or a marking guide](./use-cases/chooseAdvancedGrade/README.md) | [collaboration](./use-cases/chooseAdvancedGrade/collaboration.svg) |
| UC-006 | [Ask not to sign automatic grades](./use-cases/optOutOfGrading/README.md) | [collaboration](./use-cases/optOutOfGrading/collaboration.svg) |
| UC-007 | [Set who signs and what is kept](./use-cases/setSitePolicy/README.md) | [collaboration](./use-cases/setSitePolicy/collaboration.svg) |
| UC-008 | [Report the failed grades to the teachers](./use-cases/notifyFailures/README.md) | [collaboration](./use-cases/notifyFailures/collaboration.svg) |
| UC-009 | [Requeue the grades that lost their task](./use-cases/requeueLostGrades/README.md) | [collaboration](./use-cases/requeueLostGrades/collaboration.svg) |
| UC-010 | [Delete the old history](./use-cases/purgeHistory/README.md) | [collaboration](./use-cases/purgeHistory/collaboration.svg) |
| UC-011 | [Include the configuration in a backup](./use-cases/backupConfiguration/README.md) | [collaboration](./use-cases/backupConfiguration/collaboration.svg) |
| UC-012 | [Export the data of a person](./use-cases/exportPersonalData/README.md) | [collaboration](./use-cases/exportPersonalData/collaboration.svg) |
| UC-013 | [Delete the data of people](./use-cases/deletePersonalData/README.md) | [collaboration](./use-cases/deletePersonalData/collaboration.svg) |
| UC-014 | [Restore an activity with its configuration](./use-cases/restoreConfiguration/README.md) | [collaboration](./use-cases/restoreConfiguration/collaboration.svg) |
| UC-015 | [Delete what belongs to nothing any more](./use-cases/deleteObsoleteData/README.md) | [collaboration](./use-cases/deleteObsoleteData/collaboration.svg) |
