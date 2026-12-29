---
id: DOM
status: draft
origin: code
sourceOfTruth: code
---

# Domain model

## Purpose

Some activities assess whether students take part, not the quality of their work. Autograder gives those students the grade a teacher chose, on time, in the name of one of their teachers, unless a teacher graded them first. This model names the concepts behind that decision. The words are in the [glossary](./glossary.md).

## Hierarchy of entities

The vertical position of an entity expresses its importance to the project objective. It is not UML inheritance or composition.

| Level | Meaning | Entities | Why they are here |
| --- | --- | --- | --- |
| 1 | Core: the project cannot exist without them | Decision | The plugin exists to decide, for a student and an activity, whether and when to give a grade. |
| 2 | Structural: depend directly on the core | Configuration, Student, Grader | A decision follows from the configuration of an activity, is about a student and is signed by a grader. |
| 3 | Detail: qualify or specialize level 2 | GradeLog, DueDate | They say when a decision is due and what each attempt did. |
| 4 | Support: catalogues, audit, configuration | ActivityType, SitePolicy, OptOut | They limit which activities, teachers and settings apply. |

## Diagrams

![Domain model](./domain-model.svg)

![Simplified domain model](./domain-model-simple.svg)

## Entity dictionary

| Entity | Level | Definition | Key attributes | Omitted attributes and why |
| --- | --- | --- | --- | --- |
| Decision | 1 | What Autograder has decided for one student in one activity: wait, grade, cancel or fail. | `status`, `scheduledgradetime`, `graderid`, `gradedvalue`, `failurereason` | The task and the dates of creation and change are in the [data model](../design/data-model/data-model.svg). |
| Configuration | 2 | The settings of Autograder in one activity: whether it is on, the grade to assign and the time to wait. | `enabled`, `grademethod`, `gradevalue`, `advancedgrading`, `delayseconds` | None. |
| Student | 2 | A person with an active enrolment and a role that the gradebook grades. | Moodle user | It is the user of Moodle, not a table of the plugin. |
| Grader | 2 | The teacher in whose name a grade is recorded, or the fallback grader of the site. | Moodle user | It is the user of Moodle, not a table of the plugin. |
| GradeLog | 3 | One line for each thing done with a decision, kept apart from it. | `outcome`, `message`, `graderid`, `gradevalue` | None. |
| DueDate | 3 | When a decision is due: a baseline date plus the time to wait. | `baselineduedate`, `duedatereason` | It is saved in the decision. |
| ActivityType | 4 | A kind of activity that can use Autograder. | name | The types that the site allows are a setting; those that qualify come from the installed plugins. |
| SitePolicy | 4 | The settings of the site: notices, history, teaching roles, teacher selection, fallback grader and opt-out. | `teacher_source_mode`, `tiebreak`, `fallback_grader`, `allowoptout` | They are settings of the plugin, listed in [Settings](page:reference/settings). |
| OptOut | 4 | The wish of a teacher not to have automatic grades recorded in their name. | `local_autograder_optout` | It is a user preference, not a table. |

## Business rules

| ID | Rule | Entities | Source |
| --- | --- | --- | --- |
| RN-001 | A student is graded only after doing the activity: by meeting its completion conditions, leaving out those that ask for a grade, or by handing something in where completion is not tracked. | Student, Decision | `classes/local/decision/decision_planner.php:194` |
| RN-002 | A grade is due at the baseline date plus the time to wait. The baseline is the user override; else the latest group override; else the close date; and without a close date, the moment the student did the activity. An override without a date lifts the close date. | DueDate | `classes/local/decision/due_date_calculator.php:92`, `classes/local/decision/due_date_calculator.php:133` |
| RN-003 | A grade given by a teacher always wins: Autograder never overwrites it, and a student already graded is not graded again. | Decision | `classes/local/module/module_adapter.php:223`, `classes/local/decision/decision_repository.php:94` |
| RN-004 | The grade is recorded in the name of a teacher of the course who can grade the activity and see the student. The one who shares the most groups is preferred. Without one, or if writing as them fails, the fallback grader signs; without that, the grading fails. | Grader | `classes/local/grading/grader_picker.php:56`, `classes/task/grade_student.php:138` |
| RN-005 | When a grade is due, everything is read again: the activity, its type, its configuration, the enrolment, the role, the work of the student and the date. | Decision | `classes/task/grade_student.php:56` |
| RN-006 | There is one decision for each student and activity. A graded or manual decision is not planned again; a cancelled or failed one is, if the student qualifies again. | Decision | `classes/local/decision/decision_repository.php:207`, `db/install.xml:54` |
| RN-007 | Turning Autograder off in an activity, or its type off in the site, cancels the pending decisions. Turning it on decides every student again. | Configuration, ActivityType, Decision | `classes/form/autograder_section.php:859`, `classes/local/config/eligibility.php:156` |
| RN-008 | A quiz that marks itself keeps its own grade: Autograder grades it only while a question waits to be marked by hand, and gives the gradebook back afterwards. | Decision | `classes/observer.php:367`, `classes/local/module/module_adapter.php:262` |
| RN-009 | Settled decisions and log lines older than the days to keep are deleted every day. With 0 days, everything is kept. | Decision, GradeLog | `classes/task/purge_history.php:42`, `classes/local/decision/decision_repository.php:535` |
| RN-010 | An activity type qualifies when it has a grade and either declares that its purpose is assessment or defines the capability `mod/<type>:grade`. | ActivityType | `classes/local/config/eligibility.php:236` |
| RN-011 | A teacher who opted out is never chosen to sign, but only while the site offers the opt-out. | OptOut, Grader | `classes/local/grading/grader_picker.php:96` |
| RN-012 | Each failure is told once, grouped by activity, to the people enrolled in the course who can configure Autograder in that activity. | Decision | `classes/task/notify_failures.php:216`, `classes/task/notify_failures.php:132` |
| RN-013 | A pending decision that is due and has lost its task is queued again. | Decision | `classes/local/decision/decision_repository.php:172` |
| RN-014 | A course backup carries the configuration, never the decisions or the log. It is restored on only if there is something to grade with, and the students are then decided again. | Configuration, Decision | `backup/moodle2/backup_local_autograder_plugin.class.php:49`, `backup/moodle2/restore_local_autograder_plugin.class.php:92` |
| RN-015 | A privacy request exports and deletes the decisions and the log of a person. The grades they signed for others stay, without their name. | Decision, GradeLog, Configuration | `classes/privacy/provider.php:195`, `classes/privacy/provider.php:373` |
| RN-016 | Site administrators never sign a grade, neither as teachers nor as the fallback grader. | SitePolicy, Grader | `classes/local/grading/grader_picker.php:219`, `classes/local/config/fallback_grader_setting.php:62` |
| RN-017 | The result chosen for a rubric or a marking guide is used only while it matches the definition: every criterion answered, with a level or a score that still exists. | Configuration | `classes/local/grading/advanced_grading.php:271` |
| RN-018 | Deleting an activity or a course deletes its decisions, its log and its configuration. Resetting a course keeps the configuration. | Decision, GradeLog, Configuration | `classes/observer.php:264`, `classes/observer.php:281`, `classes/observer.php:301` |
| RN-019 | A type without an adapter is followed only through activity completion, with a condition that the student can meet without a grade. | Configuration, ActivityType | `classes/local/decision/decision_planner.php:105` |

## Life cycles

![Life cycle of a decision](./entity-states/entity-states.svg)
