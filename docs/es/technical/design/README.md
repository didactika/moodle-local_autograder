---
id: DES
status: draft
origin: code
sourceOfTruth: code
---

# Diseño

## Arquitectura

Autograder es un plugin local de Moodle con tres capas:

- **Puntos de entrada**: tres páginas (`advanced.php`, `modules.php`, `optout.php`), los ajustes, la sección del formulario de una actividad, dos servicios web, los observadores de eventos, tres tareas programadas, cuatro tareas ad hoc y las clases de copia, restauración y privacidad.
- **Servicios**: `local\config` conoce los ajustes de una actividad y los tipos, `local\decision` planifica y guarda las decisiones, `local\grading` elige quién firma y escribe el registro, y `local\module` tiene un adaptador por tipo de actividad.
- **Persistencia**: tres tablas del plugin, sus ajustes, una preferencia de usuario y las tareas ad hoc de Moodle.

La página de los tipos de actividad y el campo del calificador de reserva son componentes de React (`js/esm/src`); las páginas de PHP les dan sus datos.

## Cómo se decide la fecha

`decision_planner::plan()` no devuelve nada cuando el estudiante no ha hecho la actividad. Si la ha hecho, la fecha base es la primera de estas:

1. La fecha de cierre de la excepción de usuario. Si quita la fecha, el paso 4.
2. La fecha de cierre más tardía de las excepciones de grupo. Si una quita la fecha, el paso 4.
3. La fecha de cierre de la actividad.
4. El momento en que el estudiante completó la actividad, o entregó.

A esa fecha se le suma el tiempo de espera (`classes/local/decision/due_date_calculator.php:167`).

## Cómo se elige al calificador

1. Los usuarios con un rol de docente en el propio curso y una matrícula activa (`classes/local/grading/teacher_source.php:74`).
2. Sin los suspendidos, los administradores del sitio, los que se excluyeron y el propio estudiante (`classes/local/grading/grader_picker.php:96`).
3. Los que pueden calificar la actividad y, con grupos separados, comparten un grupo con el estudiante (`classes/local/grading/grader_picker.php:187`).
4. Los que comparten más grupos; si no, los que no tienen grupo; si no, todos (`classes/local/grading/teacher_source.php:215`).
5. El de menor ID de usuario, o el del acceso más reciente al curso (`classes/local/grading/grader_picker.php:343`).

## Adaptadores

| Tipo | Fecha de cierre | Trabajo del estudiante | Cómo califica |
| --- | --- | --- | --- |
| `assign` | Fecha límite; si no, fecha de entrega; con excepciones | Última entrega enviada | Como la página de calificación de la tarea |
| `forum` | Fecha límite; si no, fecha de entrega | Último mensaje | Como la calificación de todo el foro |
| `quiz` | Fecha de cierre, con excepciones | Último intento terminado | En el libro de calificaciones |
| Los demás | El primero de cinco campos habituales | Finalización de la actividad | En el libro de calificaciones |

## Clases de diseño

![Paquetes](./class-diagram.svg)

### Decisiones y fechas

![Decisiones y fechas](./class-diagram-decision.svg)

### Calificación y adaptadores

![Calificación y adaptadores](./class-diagram-grading.svg)

## Componentes

![Componentes](./components/components.svg)

## Modelo de datos

![Modelo de datos](./data-model/data-model.svg)

## Despliegue

![Despliegue](./deployment/deployment.svg)

## Configuración del proyecto

[Lenguajes, framework, pruebas y ajustes](./project-configuration.md)

## Realizaciones de casos de uso

| ID | Caso de uso | Secuencia |
| --- | --- | --- |
| UC-001 | [Activar Autograder en una actividad](./use-cases/configureAutograder/README.md) | [secuencia](./use-cases/configureAutograder/sequence.svg) |
| UC-002 | [Elegir los tipos de actividad](./use-cases/chooseActivityTypes/README.md) | [secuencia](./use-cases/chooseActivityTypes/sequence.svg) |
| UC-003 | [Calificar a un estudiante cuando llega la fecha](./use-cases/gradeStudent/README.md) | [secuencia](./use-cases/gradeStudent/sequence.svg) |
| UC-004 | [Reconsiderar una decisión tras un cambio](./use-cases/reconsiderDecision/README.md) | [secuencia](./use-cases/reconsiderDecision/sequence.svg) |
| UC-005 | [Elegir el resultado de una rúbrica o una guía de evaluación](./use-cases/chooseAdvancedGrade/README.md) | [secuencia](./use-cases/chooseAdvancedGrade/sequence.svg) |
| UC-006 | [Pedir no firmar calificaciones automáticas](./use-cases/optOutOfGrading/README.md) | [secuencia](./use-cases/optOutOfGrading/sequence.svg) |
| UC-007 | [Fijar quién firma y qué se conserva](./use-cases/setSitePolicy/README.md) | [secuencia](./use-cases/setSitePolicy/sequence.svg) |
| UC-008 | [Avisar a los docentes de las calificaciones fallidas](./use-cases/notifyFailures/README.md) | [secuencia](./use-cases/notifyFailures/sequence.svg) |
| UC-009 | [Volver a encolar las calificaciones que perdieron su tarea](./use-cases/requeueLostGrades/README.md) | [secuencia](./use-cases/requeueLostGrades/sequence.svg) |
| UC-010 | [Borrar el historial antiguo](./use-cases/purgeHistory/README.md) | [secuencia](./use-cases/purgeHistory/sequence.svg) |
| UC-011 | [Incluir la configuración en una copia de seguridad](./use-cases/backupConfiguration/README.md) | [secuencia](./use-cases/backupConfiguration/sequence.svg) |
| UC-012 | [Exportar los datos de una persona](./use-cases/exportPersonalData/README.md) | [secuencia](./use-cases/exportPersonalData/sequence.svg) |
| UC-013 | [Borrar los datos de personas](./use-cases/deletePersonalData/README.md) | [secuencia](./use-cases/deletePersonalData/sequence.svg) |
| UC-014 | [Restaurar una actividad con su configuración](./use-cases/restoreConfiguration/README.md) | [secuencia](./use-cases/restoreConfiguration/sequence.svg) |
| UC-015 | [Borrar lo que ya no pertenece a nada](./use-cases/deleteObsoleteData/README.md) | [secuencia](./use-cases/deleteObsoleteData/sequence.svg) |
