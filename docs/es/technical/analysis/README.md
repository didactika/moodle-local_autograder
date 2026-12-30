---
id: ANA
status: draft
origin: code
sourceOfTruth: code
---

# Análisis

## Clases de análisis

Cada caso de uso tiene una frontera. Cada concepto principal tiene un control, que es el único que lo cambia. Una frontera habla con controles, nunca con los conceptos.

![Clases de análisis](./class-diagram.svg)

### Configuración

![Clases de análisis de Configuración](./class-diagram-configuration.svg)

### Ajustes del sitio

![Clases de análisis de Ajustes del sitio](./class-diagram-site.svg)

### Calificación

![Clases de análisis de Calificación](./class-diagram-grading.svg)

### Mantenimiento

![Clases de análisis de Mantenimiento](./class-diagram-upkeep.svg)

### Datos del sitio

![Clases de análisis de Datos del sitio](./class-diagram-sitedata.svg)

## Realizaciones de casos de uso

| ID | Caso de uso | Colaboración |
| --- | --- | --- |
| UC-001 | [Activar Autograder en una actividad](./use-cases/configureAutograder/README.md) | [colaboración](./use-cases/configureAutograder/collaboration.svg) |
| UC-002 | [Elegir los tipos de actividad](./use-cases/chooseActivityTypes/README.md) | [colaboración](./use-cases/chooseActivityTypes/collaboration.svg) |
| UC-003 | [Calificar a un estudiante cuando llega la fecha](./use-cases/gradeStudent/README.md) | [colaboración](./use-cases/gradeStudent/collaboration.svg) |
| UC-004 | [Reconsiderar una decisión tras un cambio](./use-cases/reconsiderDecision/README.md) | [colaboración](./use-cases/reconsiderDecision/collaboration.svg) |
| UC-005 | [Elegir el resultado de una rúbrica o una guía de evaluación](./use-cases/chooseAdvancedGrade/README.md) | [colaboración](./use-cases/chooseAdvancedGrade/collaboration.svg) |
| UC-006 | [Pedir no firmar calificaciones automáticas](./use-cases/optOutOfGrading/README.md) | [colaboración](./use-cases/optOutOfGrading/collaboration.svg) |
| UC-007 | [Fijar quién firma y qué se conserva](./use-cases/setSitePolicy/README.md) | [colaboración](./use-cases/setSitePolicy/collaboration.svg) |
| UC-008 | [Avisar a los docentes de las calificaciones fallidas](./use-cases/notifyFailures/README.md) | [colaboración](./use-cases/notifyFailures/collaboration.svg) |
| UC-009 | [Volver a encolar las calificaciones que perdieron su tarea](./use-cases/requeueLostGrades/README.md) | [colaboración](./use-cases/requeueLostGrades/collaboration.svg) |
| UC-010 | [Borrar el historial antiguo](./use-cases/purgeHistory/README.md) | [colaboración](./use-cases/purgeHistory/collaboration.svg) |
| UC-011 | [Incluir la configuración en una copia de seguridad](./use-cases/backupConfiguration/README.md) | [colaboración](./use-cases/backupConfiguration/collaboration.svg) |
| UC-012 | [Exportar los datos de una persona](./use-cases/exportPersonalData/README.md) | [colaboración](./use-cases/exportPersonalData/collaboration.svg) |
| UC-013 | [Borrar los datos de personas](./use-cases/deletePersonalData/README.md) | [colaboración](./use-cases/deletePersonalData/collaboration.svg) |
| UC-014 | [Restaurar una actividad con su configuración](./use-cases/restoreConfiguration/README.md) | [colaboración](./use-cases/restoreConfiguration/collaboration.svg) |
| UC-015 | [Borrar lo que ya no pertenece a nada](./use-cases/deleteObsoleteData/README.md) | [colaboración](./use-cases/deleteObsoleteData/collaboration.svg) |
