---
id: RQ
status: draft
origin: code
sourceOfTruth: code
---

# Requirements catalogue

## Functional

| ID | Requirement | Priority | Origin | Confirmed by | Use cases |
| --- | --- | --- | --- | --- | --- |
| RF-001 | A teacher turns Autograder on in an activity and chooses the grade and the time to wait. | Must | `classes/form/autograder_section.php:62` | Product owner | UC-001 |
| RF-002 | An administrator chooses which activity types can use Autograder. | Must | `classes/local/config/eligibility.php:111` | Product owner | UC-002 |
| RF-003 | A student who did an activity is graded when its date arrives, in the name of one of their teachers, unless a teacher graded first. | Must | `classes/task/grade_student.php:56` | Product owner | UC-003 |
| RF-004 | The decisions follow the submissions, the completion, the overrides, the enrolments, the groups and the roles of the course. | Must | `db/events.php:32` | Product owner | UC-004 |
| RF-005 | Teachers can get a weekly summary of the students who could not be graded. | Could | `classes/task/notify_failures.php:61` | Product owner | UC-008 |
| RF-006 | A teacher chooses the result that Autograder gives with a rubric or a marking guide. | Must | `classes/local/grading/advanced_grading.php:114` | Product owner | UC-005 |
| RF-007 | A teacher can ask not to have automatic grades recorded in their name, where the site offers it. | Could | `classes/form/optout_form.php:32` | Product owner | UC-006 |
| RF-008 | An administrator sets the notices, the history, who counts as a teacher, how one is chosen and the fallback grader. | Must | `classes/local/config/fallback_grader_setting.php:46`, `classes/local/grading/teacher_source.php:52` | Product owner | UC-007 |
| RF-009 | A grade that is due and lost its task is queued again. | Should | `classes/task/reconcile_pending.php:45` | Product owner | UC-009 |
| RF-010 | The history older than the days to keep is deleted. | Should | `classes/task/purge_history.php:42` | Product owner | UC-010 |
| RF-011 | The configuration of an activity is kept in a backup and restored. | Should | `backup/moodle2/backup_local_autograder_plugin.class.php:49`, `backup/moodle2/restore_local_autograder_plugin.class.php:92` | Product owner | UC-011, UC-014 |
| RF-012 | The data of a person is exported and deleted with the privacy requests. | Must | `classes/privacy/provider.php:53` | Product owner | UC-012, UC-013 |
| RF-013 | What belonged to a deleted activity or course, or to a course that is reset, is deleted. | Must | `classes/observer.php:264`, `classes/observer.php:301` | Product owner | UC-015 |

## Non-functional

| ID | Quality attribute | Requirement | Measure | Priority |
| --- | --- | --- | --- | --- |
| RNF-001 | Integrity | A grade given by a teacher is never overwritten. | 3 automatic tests of a grade by hand before, during and after the wait. | Must |
| RNF-002 | Reliability | A lost event or task delays a grade, never makes it wrong. | A lost task is found in 30 minutes at most, 500 in each run. | Must |
| RNF-003 | Performance | Choosing the grader of many students of a course costs the same queries as of one. | 1 automatic test counts the queries (`tests/local/grader_picker_test.php:476`). | Should |
| RNF-004 | Privacy | The plugin declares, exports and deletes the personal data it keeps. | 3 tables and 1 preference declared; the 8 tests of the provider pass. | Must |
| RNF-005 | Compatibility | The plugin works on Moodle 4.0 to 5.2. | 20 test jobs pass on Moodle 4.0, 4.1, 4.5 and 5.2, with PHP 7.4 to 8.4, on PostgreSQL and MariaDB. | Must |
| RNF-006 | Localization | Every text of the interface is in English, Spanish, French, Italian and Portuguese. | 5 languages with 147 texts each. | Should |

## Business rules

The rules are in the [domain model](../domain/README.md); each use case repeats those it applies.
