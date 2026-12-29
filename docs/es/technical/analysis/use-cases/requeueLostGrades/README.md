---
id: UC-009
name: requeueLostGrades
title: Volver a encolar las calificaciones que perdieron su tarea
status: draft
origin: code
sourceOfTruth: code
---

# UC-009 Volver a encolar las calificaciones que perdieron su tarea — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/requeueLostGrades/README.md) | **Análisis** | [Diseño](../../../design/use-cases/requeueLostGrades/README.md) | [Implementación](../../../implementation/use-cases/requeueLostGrades/README.md) | [Pruebas](../../../implementation/use-cases/requeueLostGrades/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/requeueLostGrades/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| Scheduler | frontera | Donde Moodle o el cron lo inicia. |
| DecisionController | control | El único que crea, mueve y cierra decisiones. |
| Decisión | entidad | Lo que Autograder ha decidido para un estudiante en una actividad: esperar, calificar, cancelar o fallar. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `findDueWithoutTask` no devuelve nada. |
| A2 | `findDueWithoutTask` se detiene en 500. |

## Colaboración

![Colaboración](./collaboration.svg)
