---
id: IMP
status: draft
origin: code
sourceOfTruth: code
---

# Implementación

El [mapa del código](./code-map.md) dice dónde está en el código cada concepto del modelo. Cada caso de uso tiene una ficha con su código y sus pruebas.

Una prueba marcada como «pasa» se ejecutó en las últimas comprobaciones automáticas de la rama. Un flujo sin prueba automática figura como «sin ejecutar».

## Casos de uso

| ID | Caso de uso | Código y pruebas |
| --- | --- | --- |
| UC-001 | Activar Autograder en una actividad | [ficha](./use-cases/configureAutograder/README.md) |
| UC-002 | Elegir los tipos de actividad | [ficha](./use-cases/chooseActivityTypes/README.md) |
| UC-003 | Calificar a un estudiante cuando llega la fecha | [ficha](./use-cases/gradeStudent/README.md) |
| UC-004 | Reconsiderar una decisión tras un cambio | [ficha](./use-cases/reconsiderDecision/README.md) |
| UC-005 | Elegir el resultado de una rúbrica o una guía de evaluación | [ficha](./use-cases/chooseAdvancedGrade/README.md) |
| UC-006 | Pedir no firmar calificaciones automáticas | [ficha](./use-cases/optOutOfGrading/README.md) |
| UC-007 | Fijar quién firma y qué se conserva | [ficha](./use-cases/setSitePolicy/README.md) |
| UC-008 | Avisar a los docentes de las calificaciones fallidas | [ficha](./use-cases/notifyFailures/README.md) |
| UC-009 | Volver a encolar las calificaciones que perdieron su tarea | [ficha](./use-cases/requeueLostGrades/README.md) |
| UC-010 | Borrar el historial antiguo | [ficha](./use-cases/purgeHistory/README.md) |
| UC-011 | Incluir la configuración en una copia de seguridad | [ficha](./use-cases/backupConfiguration/README.md) |
| UC-012 | Exportar los datos de una persona | [ficha](./use-cases/exportPersonalData/README.md) |
| UC-013 | Borrar los datos de personas | [ficha](./use-cases/deletePersonalData/README.md) |
| UC-014 | Restaurar una actividad con su configuración | [ficha](./use-cases/restoreConfiguration/README.md) |
| UC-015 | Borrar lo que ya no pertenece a nada | [ficha](./use-cases/deleteObsoleteData/README.md) |
