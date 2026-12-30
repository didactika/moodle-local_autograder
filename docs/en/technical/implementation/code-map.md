---
id: MAP
status: draft
origin: code
sourceOfTruth: code
---

# Code map

| Model element | Kind | Code location | Verified |
| --- | --- | --- | --- |
| Decision | entity | `classes/local/decision/decision_repository.php:39` | yes |
| Configuration | entity | `classes/local/config/config_repository.php:28` | yes |
| Student | entity | `classes/local/decision/decision_planner.php:250` | yes |
| Grader | entity | `classes/local/grading/grader_picker.php:42` | yes |
| GradeLog | entity | `classes/local/grading/grade_log_repository.php:34` | yes |
| DueDate | entity | `classes/local/decision/due_date_calculator.php:34` | yes |
| ActivityType | entity | `classes/local/config/eligibility.php:211` | yes |
| SitePolicy | entity | `settings.php:42` | yes |
| OptOut | entity | `lib.php:99` | yes |
| ConfigurationController | class | `classes/form/autograder_section.php:729` | yes |
| ActivityTypeController | class | `classes/local/config/eligibility.php:32` | yes |
| DecisionController | class | `classes/local/decision/decision_repository.php:39` | yes |
| DueDateController | class | `classes/local/decision/decision_planner.php:38` | yes |
| GraderController | class | `classes/local/grading/grader_picker.php:42` | yes |
| GradeLogController | class | `classes/local/grading/grade_log_repository.php:34` | yes |
| SitePolicyController | class | `settings.php:44` | yes |
| OptOutController | class | `optout.php:29` | yes |
| NotifyFailuresController | class | `classes/task/notify_failures.php:47` | yes |
| ExportPersonalDataController | class | `classes/privacy/provider.php:195` | yes |
| DeletePersonalDataController | class | `classes/privacy/provider.php:373` | yes |
| BackupConfigurationController | class | `backup/moodle2/restore_local_autograder_plugin.class.php:55` | yes |
| Adapter of the assignment | class | `classes/local/module/assign_adapter.php:42` | yes |
| Adapter of the forum | class | `classes/local/module/forum_adapter.php:37` | yes |
| Adapter of the quiz | class | `classes/local/module/quiz_adapter.php:36` | yes |
| Adapter of the other types | class | `classes/local/module/generic_adapter.php:32` | yes |
| Acting as the grader | class | `classes/local/grading/acting_as.php:47` | yes |
| Who counts as a teacher | class | `classes/local/grading/teacher_source.php:52` | yes |
| Permission checks | file | `db/access.php:35` | yes |
| Events of the log | class | `classes/event/student_graded.php:29` | yes |
