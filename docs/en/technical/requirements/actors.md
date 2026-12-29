---
id: ACT
status: draft
origin: code
sourceOfTruth: code
---

# Actors

| Actor | Type | Goal | Related use cases |
| --- | --- | --- | --- |
| Teacher | Primary | Who runs the activity. Turns Autograder on with `local/autograder:configure` and can ask not to sign automatic grades. | [UC-001](./use-cases/configureAutograder/README.md), [UC-005](./use-cases/chooseAdvancedGrade/README.md), [UC-006](./use-cases/optOutOfGrading/README.md), [UC-011](./use-cases/backupConfiguration/README.md), [UC-014](./use-cases/restoreConfiguration/README.md) |
| Administrator | Primary | Who runs the site. Chooses the activity types and who signs, and answers the privacy requests. | [UC-002](./use-cases/chooseActivityTypes/README.md), [UC-007](./use-cases/setSitePolicy/README.md), [UC-012](./use-cases/exportPersonalData/README.md), [UC-013](./use-cases/deletePersonalData/README.md) |
| Scheduler | System | The cron of Moodle, which starts the tasks of the plugin. | [UC-003](./use-cases/gradeStudent/README.md), [UC-008](./use-cases/notifyFailures/README.md), [UC-009](./use-cases/requeueLostGrades/README.md), [UC-010](./use-cases/purgeHistory/README.md) |
| System | System | Moodle, which announces what happens in a course. | [UC-004](./use-cases/reconsiderDecision/README.md), [UC-015](./use-cases/deleteObsoleteData/README.md) |
