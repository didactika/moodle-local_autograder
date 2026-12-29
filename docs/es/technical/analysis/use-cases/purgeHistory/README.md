---
id: UC-010
name: purgeHistory
title: Borrar el historial antiguo
status: draft
origin: code
sourceOfTruth: code
---

# UC-010 Borrar el historial antiguo — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/purgeHistory/README.md) | **Análisis** | [Diseño](../../../design/use-cases/purgeHistory/README.md) | [Implementación](../../../implementation/use-cases/purgeHistory/README.md) | [Pruebas](../../../implementation/use-cases/purgeHistory/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/purgeHistory/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| Scheduler | frontera | Donde Moodle o el cron lo inicia. |
| DecisionController | control | El único que crea, mueve y cierra decisiones. |
| GradeLogController | control | Escribe y borra las líneas del registro. |
| Política del sitio | entidad | Los ajustes del sitio: avisos, historial, roles de docente, selección del docente, calificador de reserva y exclusión. |
| Decisión | entidad | Lo que Autograder ha decidido para un estudiante en una actividad: esperar, calificar, cancelar o fallar. |
| Registro de calificación | entidad | Una línea por cada cosa que se hizo con una decisión, separada de ella. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | El control termina antes de borrar. |
| A2 | `deleteSettledBefore` se detiene en el límite. |

## Colaboración

![Colaboración](./collaboration.svg)
