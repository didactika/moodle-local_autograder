---
id: LOG
status: draft
origin: code
sourceOfTruth: code
---

# Decisions and discarded ideas

## Decisions

| ID | Decision | Why | Code |
| --- | --- | --- | --- |
| DEC-001 | Each decision is a row with its own task, set for the moment the grade is due. | The grade is on time without going through every student each time. | `classes/local/decision/decision_repository.php:362` |
| DEC-002 | The grading reads everything again before it writes. | An event that did not arrive can delay a grade, but not make it wrong. | `classes/task/grade_student.php:56` |
| DEC-003 | One adapter for each activity type, and one for all the others. | Assignments, forums and quizzes know what was handed in and have their own way of grading. | `classes/local/module/module_adapter.php:88` |
| DEC-004 | The grade is written as the teacher, through the grading of the activity. | The gradebook, its history and the notices show the teacher, as with any grade. | `classes/local/grading/acting_as.php:61` |
| DEC-005 | The log is a table apart from the decisions. | A decision can be planned again without losing what happened before. | `db/install.xml:62` |
| DEC-006 | The types come from what each activity plugin declares. | A new activity of the site can be used with no change here. | `classes/local/config/eligibility.php:236` |

## Discarded

| Idea | Why it was discarded |
| --- | --- |
| A capability of the plugin to be graded in the name of someone. | The capabilities of Moodle already say who can grade, and a second answer could contradict them. |
| Offering every activity type with a grade. | Some give a grade without any work of the student that a teacher grades. |
