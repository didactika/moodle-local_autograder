---
id: ITP
status: draft
origin: code
sourceOfTruth: code
---

# Iteration plan

The first release had every use case. The next ones changed the rules and the screens.

| Iteration | Use cases | Risks | Done when |
| --- | --- | --- | --- |
| 1.0.1 | configureAutograder, chooseActivityTypes, gradeStudent, reconsiderDecision, chooseAdvancedGrade, optOutOfGrading, setSitePolicy, notifyFailures, requeueLostGrades, purgeHistory, backupConfiguration, exportPersonalData, deletePersonalData, restoreConfiguration, deleteObsoleteData | R-001, R-002, R-003, R-004, R-005 | Released on 2026-09-30, with the automatic checks passing. |
| 1.1.0-m503 | configureAutograder, gradeStudent | R-002, R-006 | Released on 2026-10-19, with one line for Moodle 4.0 to 5.2 and another for 5.3. |
| 1.2.0-m503 | chooseActivityTypes | R-006 | Released on 2026-11-12, with only the types that take the work of students. |
