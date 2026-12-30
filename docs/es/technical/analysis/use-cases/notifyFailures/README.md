---
id: UC-008
name: notifyFailures
title: Avisar a los docentes de las calificaciones fallidas
status: draft
origin: code
sourceOfTruth: code
---

# UC-008 Avisar a los docentes de las calificaciones fallidas — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/notifyFailures/README.md) | **Análisis** | [Diseño](../../../design/use-cases/notifyFailures/README.md) | [Implementación](../../../implementation/use-cases/notifyFailures/README.md) | [Pruebas](../../../implementation/use-cases/notifyFailures/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/notifyFailures/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| Scheduler | frontera | Donde Moodle o el cron lo inicia. |
| NotifyFailuresController | control | Agrupa los fallos por actividad y por persona, y envía un mensaje a cada una. |
| Política del sitio | entidad | Los ajustes del sitio: avisos, historial, roles de docente, selección del docente, calificador de reserva y exclusión. |
| Decisión | entidad | Lo que Autograder ha decidido para un estudiante en una actividad: esperar, calificar, cancelar o fallar. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | El control termina en el acto. |
| A2 | El control guarda la hora. |
| A3 | `sendSummary` recorta la lista. |

## Colaboración

![Colaboración](./collaboration.svg)
