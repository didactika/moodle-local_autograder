---
id: MAP
status: draft
origin: code
sourceOfTruth: code
---

# Mapa del código

| Elemento del modelo | Tipo | Ubicación en el código | Verificado |
| --- | --- | --- | --- |
| Decisión | entidad | `classes/local/decision/decision_repository.php:39` | sí |
| Configuración | entidad | `classes/local/config/config_repository.php:28` | sí |
| Estudiante | entidad | `classes/local/decision/decision_planner.php:250` | sí |
| Docente calificador | entidad | `classes/local/grading/grader_picker.php:42` | sí |
| Registro de calificación | entidad | `classes/local/grading/grade_log_repository.php:34` | sí |
| Fecha de vencimiento | entidad | `classes/local/decision/due_date_calculator.php:34` | sí |
| Tipo de actividad | entidad | `classes/local/config/eligibility.php:211` | sí |
| Política del sitio | entidad | `settings.php:42` | sí |
| Exclusión | entidad | `lib.php:99` | sí |
| ConfigurationController | clase | `classes/form/autograder_section.php:729` | sí |
| ActivityTypeController | clase | `classes/local/config/eligibility.php:32` | sí |
| DecisionController | clase | `classes/local/decision/decision_repository.php:39` | sí |
| DueDateController | clase | `classes/local/decision/decision_planner.php:38` | sí |
| GraderController | clase | `classes/local/grading/grader_picker.php:42` | sí |
| GradeLogController | clase | `classes/local/grading/grade_log_repository.php:34` | sí |
| SitePolicyController | clase | `settings.php:44` | sí |
| OptOutController | clase | `optout.php:29` | sí |
| NotifyFailuresController | clase | `classes/task/notify_failures.php:47` | sí |
| ExportPersonalDataController | clase | `classes/privacy/provider.php:195` | sí |
| DeletePersonalDataController | clase | `classes/privacy/provider.php:373` | sí |
| BackupConfigurationController | clase | `backup/moodle2/restore_local_autograder_plugin.class.php:55` | sí |
| Adaptador de la tarea | clase | `classes/local/module/assign_adapter.php:42` | sí |
| Adaptador del foro | clase | `classes/local/module/forum_adapter.php:37` | sí |
| Adaptador del cuestionario | clase | `classes/local/module/quiz_adapter.php:36` | sí |
| Adaptador de los demás tipos | clase | `classes/local/module/generic_adapter.php:32` | sí |
| Actuar como el calificador | clase | `classes/local/grading/acting_as.php:47` | sí |
| Quién cuenta como docente | clase | `classes/local/grading/teacher_source.php:52` | sí |
| Comprobación de permisos | fichero | `db/access.php:35` | sí |
| Eventos del registro | clase | `classes/event/student_graded.php:29` | sí |
