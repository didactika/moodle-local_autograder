---
id: UC-004
name: reconsiderDecision
title: Reconsiderar una decisión tras un cambio
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Reconsiderar una decisión tras un cambio — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/reconsiderDecision/README.md) | **Análisis** | [Diseño](../../../design/use-cases/reconsiderDecision/README.md) | [Implementación](../../../implementation/use-cases/reconsiderDecision/README.md) | [Pruebas](../../../implementation/use-cases/reconsiderDecision/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/reconsiderDecision/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| System | frontera | Donde Moodle o el cron lo inicia. |
| DecisionController | control | El único que crea, mueve y cierra decisiones. |
| DueDateController | control | Dice si el estudiante hizo la actividad y cuándo vence la calificación. |
| GradeLogController | control | Escribe y borra las líneas del registro. |
| Configuración | entidad | Los ajustes de Autograder en una actividad: si está activado, la calificación que asigna y el tiempo de espera. |
| Fecha de vencimiento | entidad | Cuándo vence una decisión: una fecha base más el tiempo de espera. |
| Decisión | entidad | Lo que Autograder ha decidido para un estudiante en una actividad: esperar, calificar, cancelar o fallar. |
| Registro de calificación | entidad | Una línea por cada cosa que se hizo con una decisión, separada de ella. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | El control termina antes de planificar. |
| A2 | `cancel` con el motivo. |
| A3 | `cancel` con el estado manual, o `move`. |
| A4 | `releaseGrade` y `recordOutcome`. |
| A5 | `move` por cada decisión pendiente. |

## Colaboración

![Colaboración](./collaboration.svg)
