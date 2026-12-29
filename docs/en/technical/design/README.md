---
id: DES
status: draft
origin: code
sourceOfTruth: code
---

# Design

## Architecture

Autograder is a Moodle local plugin with three layers:

- **Entry points**: three pages (`advanced.php`, `modules.php`, `optout.php`), the settings, the section in the form of an activity, two web services, the event observers, three scheduled tasks, four ad hoc tasks, and the backup, restore and privacy classes.
- **Services**: `local\config` knows the settings of an activity and the types, `local\decision` plans and keeps the decisions, `local\grading` chooses who signs and writes the log, and `local\module` has one adapter for each activity type.
- **Persistence**: three tables of the plugin, its settings, one user preference and the ad hoc tasks of Moodle.

The activity types page and the field of the fallback grader are React components (`js/esm/src`); the pages of PHP give them their data.

## How the date is decided

`decision_planner::plan()` returns nothing when the student has not done the activity. Otherwise the baseline is the first of these:

1. The close date of the user override. With the date lifted, step 4.
2. The latest close date of the group overrides. If one lifts the date, step 4.
3. The close date of the activity.
4. The moment the student completed the activity, or handed in.

The time to wait is added to it (`classes/local/decision/due_date_calculator.php:167`).

## How the grader is chosen

1. The users with a teaching role in the course itself and an active enrolment (`classes/local/grading/teacher_source.php:74`).
2. Without the suspended ones, site administrators, those who opted out and the student (`classes/local/grading/grader_picker.php:96`).
3. Those who can grade the activity and, with separate groups, share a group with the student (`classes/local/grading/grader_picker.php:187`).
4. Those who share the most groups; else, those in no group; else, all (`classes/local/grading/teacher_source.php:215`).
5. The one with the lowest user ID, or the most recent access to the course (`classes/local/grading/grader_picker.php:343`).

## Adapters

| Type | Close date | Work of the student | How it grades |
| --- | --- | --- | --- |
| `assign` | Cut-off date, else due date, with overrides | Last submission sent | As the grading page of the assignment |
| `forum` | Cut-off date, else due date | Last post | As the whole forum grading |
| `quiz` | Close date, with overrides | Last attempt finished | In the gradebook |
| The others | The first of five usual fields | Activity completion | In the gradebook |

## Design classes

![Packages](./class-diagram.svg)

### Decisions and dates

![Decisions and dates](./class-diagram-decision.svg)

### Grading and adapters

![Grading and adapters](./class-diagram-grading.svg)

## Components

![Components](./components/components.svg)

## Data model

![Data model](./data-model/data-model.svg)

## Deployment

![Deployment](./deployment/deployment.svg)

## Project configuration

[Languages, framework, tests and settings](./project-configuration.md)

## Use-case realizations

| ID | Use case | Sequence |
| --- | --- | --- |
| UC-001 | [Turn Autograder on in an activity](./use-cases/configureAutograder/README.md) | [sequence](./use-cases/configureAutograder/sequence.svg) |
| UC-002 | [Choose the activity types](./use-cases/chooseActivityTypes/README.md) | [sequence](./use-cases/chooseActivityTypes/sequence.svg) |
| UC-003 | [Grade a student when the date arrives](./use-cases/gradeStudent/README.md) | [sequence](./use-cases/gradeStudent/sequence.svg) |
| UC-004 | [Reconsider a decision after a change](./use-cases/reconsiderDecision/README.md) | [sequence](./use-cases/reconsiderDecision/sequence.svg) |
| UC-005 | [Choose the result of a rubric or a marking guide](./use-cases/chooseAdvancedGrade/README.md) | [sequence](./use-cases/chooseAdvancedGrade/sequence.svg) |
| UC-006 | [Ask not to sign automatic grades](./use-cases/optOutOfGrading/README.md) | [sequence](./use-cases/optOutOfGrading/sequence.svg) |
| UC-007 | [Set who signs and what is kept](./use-cases/setSitePolicy/README.md) | [sequence](./use-cases/setSitePolicy/sequence.svg) |
| UC-008 | [Report the failed grades to the teachers](./use-cases/notifyFailures/README.md) | [sequence](./use-cases/notifyFailures/sequence.svg) |
| UC-009 | [Requeue the grades that lost their task](./use-cases/requeueLostGrades/README.md) | [sequence](./use-cases/requeueLostGrades/sequence.svg) |
| UC-010 | [Delete the old history](./use-cases/purgeHistory/README.md) | [sequence](./use-cases/purgeHistory/sequence.svg) |
| UC-011 | [Include the configuration in a backup](./use-cases/backupConfiguration/README.md) | [sequence](./use-cases/backupConfiguration/sequence.svg) |
| UC-012 | [Export the data of a person](./use-cases/exportPersonalData/README.md) | [sequence](./use-cases/exportPersonalData/sequence.svg) |
| UC-013 | [Delete the data of people](./use-cases/deletePersonalData/README.md) | [sequence](./use-cases/deletePersonalData/sequence.svg) |
| UC-014 | [Restore an activity with its configuration](./use-cases/restoreConfiguration/README.md) | [sequence](./use-cases/restoreConfiguration/sequence.svg) |
| UC-015 | [Delete what belongs to nothing any more](./use-cases/deleteObsoleteData/README.md) | [sequence](./use-cases/deleteObsoleteData/sequence.svg) |
