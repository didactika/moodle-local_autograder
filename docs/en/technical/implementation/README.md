---
id: IMP
status: draft
origin: code
sourceOfTruth: code
---

# Implementation

The [code map](./code-map.md) says where each concept of the model is in the code. Each use case has a card with its code and its tests.

A test marked as passing ran with the last automatic checks of the branch. A flow without an automated test is listed as not run.

## Use cases

| ID | Use case | Code and tests |
| --- | --- | --- |
| UC-001 | Turn Autograder on in an activity | [card](./use-cases/configureAutograder/README.md) |
| UC-002 | Choose the activity types | [card](./use-cases/chooseActivityTypes/README.md) |
| UC-003 | Grade a student when the date arrives | [card](./use-cases/gradeStudent/README.md) |
| UC-004 | Reconsider a decision after a change | [card](./use-cases/reconsiderDecision/README.md) |
| UC-005 | Choose the result of a rubric or a marking guide | [card](./use-cases/chooseAdvancedGrade/README.md) |
| UC-006 | Ask not to sign automatic grades | [card](./use-cases/optOutOfGrading/README.md) |
| UC-007 | Set who signs and what is kept | [card](./use-cases/setSitePolicy/README.md) |
| UC-008 | Report the failed grades to the teachers | [card](./use-cases/notifyFailures/README.md) |
| UC-009 | Requeue the grades that lost their task | [card](./use-cases/requeueLostGrades/README.md) |
| UC-010 | Delete the old history | [card](./use-cases/purgeHistory/README.md) |
| UC-011 | Include the configuration in a backup | [card](./use-cases/backupConfiguration/README.md) |
| UC-012 | Export the data of a person | [card](./use-cases/exportPersonalData/README.md) |
| UC-013 | Delete the data of people | [card](./use-cases/deletePersonalData/README.md) |
| UC-014 | Restore an activity with its configuration | [card](./use-cases/restoreConfiguration/README.md) |
| UC-015 | Delete what belongs to nothing any more | [card](./use-cases/deleteObsoleteData/README.md) |
