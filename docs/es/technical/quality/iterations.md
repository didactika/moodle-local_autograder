---
id: ITP
status: draft
origin: code
sourceOfTruth: code
---

# Plan de iteraciones

La primera versión tenía todos los casos de uso. Las siguientes cambiaron las reglas y las pantallas.

| Iteración | Casos de uso | Riesgos | Terminada cuando |
| --- | --- | --- | --- |
| 1.0.1 | configureAutograder, chooseActivityTypes, gradeStudent, reconsiderDecision, chooseAdvancedGrade, optOutOfGrading, setSitePolicy, notifyFailures, requeueLostGrades, purgeHistory, backupConfiguration, exportPersonalData, deletePersonalData, restoreConfiguration, deleteObsoleteData | R-001, R-002, R-003, R-004, R-005 | Publicada el 30-09-2026, con las comprobaciones automáticas pasando. |
| 1.1.0-m400 | configureAutograder, gradeStudent | R-002, R-006 | Publicada el 19-10-2026, con una línea para Moodle 4.0 a 5.2 y otra para 5.3. |
| 1.2.0-m400 | chooseActivityTypes | R-006 | Publicada el 12-11-2026, solo con los tipos que reciben el trabajo de los estudiantes. |
