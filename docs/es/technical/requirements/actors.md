---
id: ACT
status: draft
origin: code
sourceOfTruth: code
---

# Actores

| Actor | Tipo | Objetivo | Casos de uso relacionados |
| --- | --- | --- | --- |
| Docente | Primario | Quien lleva la actividad. Activa Autograder con `local/autograder:configure` y puede pedir no firmar calificaciones automáticas. | [UC-001](./use-cases/configureAutograder/README.md), [UC-005](./use-cases/chooseAdvancedGrade/README.md), [UC-006](./use-cases/optOutOfGrading/README.md), [UC-011](./use-cases/backupConfiguration/README.md), [UC-014](./use-cases/restoreConfiguration/README.md) |
| Administrador | Primario | Quien lleva el sitio. Elige los tipos de actividad y quién firma, y atiende las solicitudes de privacidad. | [UC-002](./use-cases/chooseActivityTypes/README.md), [UC-007](./use-cases/setSitePolicy/README.md), [UC-012](./use-cases/exportPersonalData/README.md), [UC-013](./use-cases/deletePersonalData/README.md) |
| Planificador | Sistema | El cron de Moodle, que inicia las tareas del plugin. | [UC-003](./use-cases/gradeStudent/README.md), [UC-008](./use-cases/notifyFailures/README.md), [UC-009](./use-cases/requeueLostGrades/README.md), [UC-010](./use-cases/purgeHistory/README.md) |
| Sistema | Sistema | Moodle, que anuncia lo que ocurre en un curso. | [UC-004](./use-cases/reconsiderDecision/README.md), [UC-015](./use-cases/deleteObsoleteData/README.md) |
