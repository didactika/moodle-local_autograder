---
id: UC-003
name: gradeStudent
title: Grade a student when the date arrives
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 Grade a student when the date arrives — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/gradeStudent/README.md) | [Analysis](../../../analysis/use-cases/gradeStudent/README.md) | [Design](../../../design/use-cases/gradeStudent/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/gradeStudent/README.md#tests) |

Design: [README](../../../design/use-cases/gradeStudent/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `grade_student::execute` | task | `classes/task/grade_student.php:56` | yes |
| `decision_planner::plan` | method | `classes/local/decision/decision_planner.php:62` | yes |
| `grader_picker::pick_for` | method | `classes/local/grading/grader_picker.php:56` | yes |
| `teacher_source::closest_to` | method | `classes/local/grading/teacher_source.php:215` | yes |
| `module_adapter::write_grade` | method | `classes/local/module/module_adapter.php:173` | yes |
| `acting_as::user` | method | `classes/local/grading/acting_as.php:61` | yes |
| `decision_repository::settle` | method | `classes/local/decision/decision_repository.php:413` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| A catch-up and a grading put the grade in the gradebook | main flow | `tests/task/grade_student_test.php:84` | passing |
| A pending decision is called off once the student role is gone | A1 | `tests/local/gradable_student_test.php:160` | passing |
| A grade by hand cancels the pending decision | A2, RN-003 | `tests/task/grade_student_test.php:138` | passing |
| An extension pushes the grading back | A3, RN-002 | `tests/task/grade_student_test.php:198` | passing |
| No eligible grader is recorded as a failure | A4, RN-004 | `tests/task/grade_student_test.php:231` | passing |
| A teacher who cannot post hands over to the fallback | A5, RN-004 | `tests/task/grade_student_test.php:269` | passing |
| The teacher sharing the most groups is chosen | RN-004 | `tests/local/grader_picker_test.php:166` | passing |
| An administrator is never chosen | RN-016 | `tests/local/grader_picker_test.php:122` | passing |
| A forum grade reads as the teacher in the gradebook | main flow | `tests/local/grader_identity_test.php:129` | passing |
| A user override wins over the close date | RN-002 | `tests/local/due_date_calculator_test.php:89` | passing |
