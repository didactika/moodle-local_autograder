---
id: UC-003
name: gradeStudent
title: Grade a student when the date arrives
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 Grade a student when the date arrives — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/gradeStudent/README.md) | [Analysis](../../../analysis/use-cases/gradeStudent/README.md) | **Design** | [Implementation](../../../implementation/use-cases/gradeStudent/README.md) | [Tests](../../../implementation/use-cases/gradeStudent/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/gradeStudent/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `grade_student::execute` | task | `classes/task/grade_student.php:56` |
| `decision_planner::plan` | method | `classes/local/decision/decision_planner.php:62` |
| `grader_picker::pick_for` | method | `classes/local/grading/grader_picker.php:56` |
| `teacher_source::closest_to` | method | `classes/local/grading/teacher_source.php:215` |
| `module_adapter::write_grade` | method | `classes/local/module/module_adapter.php:173` |
| `acting_as::user` | method | `classes/local/grading/acting_as.php:61` |
| `decision_repository::settle` | method | `classes/local/decision/decision_repository.php:413` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `local_autograder\task\grade_student` | `decisionid` | `student_graded` | `grading_failed` with `no_grader` or `grade_write_failed` |
| `module_adapter::write_grade(int, int)` | student, grader | the grade written | `moodle_exception` |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_autograder_decision` | read, update |
| `local_autograder_grade_log` | create |
| `assign_grades`, `forum_grades`, `grade_grades` | create or update, through the activity or the gradebook |
