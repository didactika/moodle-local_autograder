---
id: REQ
status: draft
origin: code
sourceOfTruth: code
---

# Requisitos

## Índice

- [Visión](./vision.md)
- [Actores](./actors.md)
- [Catálogo de requisitos](./requirements.md)

## Casos de uso

<!-- use-cases:start -->

15 casos de uso, 4 actores.

| ID | Caso de uso | Actor | Paquete | Requisito | Análisis | Diseño | Implementación | Estado |
| --- | --- | --- | --- | --- | --- | --- | --- | --- |
| UC-001 | [Activar Autograder en una actividad](./use-cases/configureAutograder/README.md) | [Docente](./context-teacher.svg) | Configuración | RF-001 | [ficha](../analysis/use-cases/configureAutograder/README.md) | [ficha](../design/use-cases/configureAutograder/README.md) | [ficha](../implementation/use-cases/configureAutograder/README.md) | borrador |
| UC-002 | [Elegir los tipos de actividad](./use-cases/chooseActivityTypes/README.md) | [Administrador](./context-administrator.svg) | Ajustes del sitio | RF-002 | [ficha](../analysis/use-cases/chooseActivityTypes/README.md) | [ficha](../design/use-cases/chooseActivityTypes/README.md) | [ficha](../implementation/use-cases/chooseActivityTypes/README.md) | borrador |
| UC-003 | [Calificar a un estudiante cuando llega la fecha](./use-cases/gradeStudent/README.md) | [Planificador](./context-scheduler.svg) | Calificación | RF-003 | [ficha](../analysis/use-cases/gradeStudent/README.md) | [ficha](../design/use-cases/gradeStudent/README.md) | [ficha](../implementation/use-cases/gradeStudent/README.md) | borrador |
| UC-004 | [Reconsiderar una decisión tras un cambio](./use-cases/reconsiderDecision/README.md) | [Sistema](./context-system.svg) | Calificación | RF-004 | [ficha](../analysis/use-cases/reconsiderDecision/README.md) | [ficha](../design/use-cases/reconsiderDecision/README.md) | [ficha](../implementation/use-cases/reconsiderDecision/README.md) | borrador |
| UC-005 | [Elegir el resultado de una rúbrica o una guía de evaluación](./use-cases/chooseAdvancedGrade/README.md) | [Docente](./context-teacher.svg) | Configuración | RF-006 | [ficha](../analysis/use-cases/chooseAdvancedGrade/README.md) | [ficha](../design/use-cases/chooseAdvancedGrade/README.md) | [ficha](../implementation/use-cases/chooseAdvancedGrade/README.md) | borrador |
| UC-006 | [Pedir no firmar calificaciones automáticas](./use-cases/optOutOfGrading/README.md) | [Docente](./context-teacher.svg) | Ajustes del sitio | RF-007 | [ficha](../analysis/use-cases/optOutOfGrading/README.md) | [ficha](../design/use-cases/optOutOfGrading/README.md) | [ficha](../implementation/use-cases/optOutOfGrading/README.md) | borrador |
| UC-007 | [Fijar quién firma y qué se conserva](./use-cases/setSitePolicy/README.md) | [Administrador](./context-administrator.svg) | Ajustes del sitio | RF-008 | [ficha](../analysis/use-cases/setSitePolicy/README.md) | [ficha](../design/use-cases/setSitePolicy/README.md) | [ficha](../implementation/use-cases/setSitePolicy/README.md) | borrador |
| UC-008 | [Avisar a los docentes de las calificaciones fallidas](./use-cases/notifyFailures/README.md) | [Planificador](./context-scheduler.svg) | Mantenimiento | RF-005 | [ficha](../analysis/use-cases/notifyFailures/README.md) | [ficha](../design/use-cases/notifyFailures/README.md) | [ficha](../implementation/use-cases/notifyFailures/README.md) | borrador |
| UC-009 | [Volver a encolar las calificaciones que perdieron su tarea](./use-cases/requeueLostGrades/README.md) | [Planificador](./context-scheduler.svg) | Calificación | RF-009 | [ficha](../analysis/use-cases/requeueLostGrades/README.md) | [ficha](../design/use-cases/requeueLostGrades/README.md) | [ficha](../implementation/use-cases/requeueLostGrades/README.md) | borrador |
| UC-010 | [Borrar el historial antiguo](./use-cases/purgeHistory/README.md) | [Planificador](./context-scheduler.svg) | Mantenimiento | RF-010 | [ficha](../analysis/use-cases/purgeHistory/README.md) | [ficha](../design/use-cases/purgeHistory/README.md) | [ficha](../implementation/use-cases/purgeHistory/README.md) | borrador |
| UC-011 | [Incluir la configuración en una copia de seguridad](./use-cases/backupConfiguration/README.md) | [Docente](./context-teacher.svg) | Datos del sitio | RF-011 | [ficha](../analysis/use-cases/backupConfiguration/README.md) | [ficha](../design/use-cases/backupConfiguration/README.md) | [ficha](../implementation/use-cases/backupConfiguration/README.md) | borrador |
| UC-012 | [Exportar los datos de una persona](./use-cases/exportPersonalData/README.md) | [Administrador](./context-administrator.svg) | Datos del sitio | RF-012 | [ficha](../analysis/use-cases/exportPersonalData/README.md) | [ficha](../design/use-cases/exportPersonalData/README.md) | [ficha](../implementation/use-cases/exportPersonalData/README.md) | borrador |
| UC-013 | [Borrar los datos de personas](./use-cases/deletePersonalData/README.md) | [Administrador](./context-administrator.svg) | Datos del sitio | RF-012 | [ficha](../analysis/use-cases/deletePersonalData/README.md) | [ficha](../design/use-cases/deletePersonalData/README.md) | [ficha](../implementation/use-cases/deletePersonalData/README.md) | borrador |
| UC-014 | [Restaurar una actividad con su configuración](./use-cases/restoreConfiguration/README.md) | [Docente](./context-teacher.svg) | Datos del sitio | RF-011 | [ficha](../analysis/use-cases/restoreConfiguration/README.md) | [ficha](../design/use-cases/restoreConfiguration/README.md) | [ficha](../implementation/use-cases/restoreConfiguration/README.md) | borrador |
| UC-015 | [Borrar lo que ya no pertenece a nada](./use-cases/deleteObsoleteData/README.md) | [Sistema](./context-system.svg) | Mantenimiento | RF-013 | [ficha](../analysis/use-cases/deleteObsoleteData/README.md) | [ficha](../design/use-cases/deleteObsoleteData/README.md) | [ficha](../implementation/use-cases/deleteObsoleteData/README.md) | borrador |

### Diagrama de casos de uso

![Casos de uso](./use-case-overview.svg)

### Por actor

#### Administrador

![Administrador](./use-cases-administrator.svg)

#### Planificador

![Planificador](./use-cases-scheduler.svg)

#### Sistema

![Sistema](./use-cases-system.svg)

#### Docente

![Docente](./use-cases-teacher.svg)

### Por paquete

#### Configuración

![Configuración](./use-cases-package_configuration.svg)

#### Ajustes del sitio

![Ajustes del sitio](./use-cases-package_site.svg)

#### Calificación

![Calificación](./use-cases-package_grading.svg)

#### Mantenimiento

![Mantenimiento](./use-cases-package_upkeep.svg)

#### Datos del sitio

![Datos del sitio](./use-cases-package_sitedata.svg)

<!-- use-cases:end -->

## Convenciones

- El diagrama de contexto de un actor muestra las situaciones en que puede estar; cada flecha es un caso de uso.
- La especificación de un caso de uso es una conversación entre el actor y el sistema: la línea gruesa es el flujo principal, la discontinua una alternativa y la punteada el abandono. Los códigos `A1`, `A2`... son los de sus flujos alternativos.
