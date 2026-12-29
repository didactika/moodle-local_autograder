---
id: RSK
status: draft
origin: code
sourceOfTruth: code
---

# Risks

Exposure: high, medium or low. Architecture: yes when the risk can change the structure of the plugin.

| ID | Risk | Exposure | Architecture | Mitigation | Use cases |
| --- | --- | --- | --- | --- | --- |
| R-001 | Cron does not run and no grade is given. | high | no | The guides ask to check cron; what is due is graded when it runs again. | gradeStudent, requeueLostGrades |
| R-002 | A Moodle version changes how an activity saves a grade. | high | yes | One adapter for each type and the tests of the supported versions. | gradeStudent |
| R-003 | A grade is written over the one of a teacher. | medium | yes | The grade is read again just before writing, and tests cover it. | gradeStudent, reconsiderDecision |
| R-004 | A course has nobody who can sign. | medium | no | The fallback grader, and the weekly summary of failures. | gradeStudent, setSitePolicy, notifyFailures |
| R-005 | The rubric changes after the result is chosen. | medium | no | The result is compared with the definition; if it does not match, the grading fails and says so. | chooseAdvancedGrade, gradeStudent |
| R-006 | The two lines of the plugin stop behaving the same. | low | no | Both lines share the services and their tests. | configureAutograder, chooseActivityTypes |
