---
id: UC-003
name: gradeStudent
title: Calificar a un estudiante cuando llega la fecha
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 Calificar a un estudiante cuando llega la fecha — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/gradeStudent/README.md) | **Análisis** | [Diseño](../../../design/use-cases/gradeStudent/README.md) | [Implementación](../../../implementation/use-cases/gradeStudent/README.md) | [Pruebas](../../../implementation/use-cases/gradeStudent/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/gradeStudent/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| Scheduler | frontera | Donde Moodle o el cron lo inicia. |
| DecisionController | control | El único que crea, mueve y cierra decisiones. |
| DueDateController | control | Dice si el estudiante hizo la actividad y cuándo vence la calificación. |
| GraderController | control | Elige quién firma la calificación de un estudiante. |
| GradeLogController | control | Escribe y borra las líneas del registro. |
| Decisión | entidad | Lo que Autograder ha decidido para un estudiante en una actividad: esperar, calificar, cancelar o fallar. |
| Fecha de vencimiento | entidad | Cuándo vence una decisión: una fecha base más el tiempo de espera. |
| Docente calificador | entidad | El docente a cuyo nombre se registra una calificación, o el calificador de reserva del sitio. |
| Registro de calificación | entidad | Una línea por cada cosa que se hizo con una decisión, separada de ella. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `cancel` con el motivo. |
| A2 | `cancel` con el estado manual. |
| A3 | `move` con la nueva fecha. |
| A4 | `chooseGrader` no devuelve a nadie. |
| A5 | `writeGrade` se llama de nuevo con el calificador de reserva. |

## Colaboración

![Colaboración](./collaboration.svg)
