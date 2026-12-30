---
id: UC-001
name: configureAutograder
title: Activar Autograder en una actividad
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 Activar Autograder en una actividad — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/configureAutograder/README.md) | **Análisis** | [Diseño](../../../design/use-cases/configureAutograder/README.md) | [Implementación](../../../implementation/use-cases/configureAutograder/README.md) | [Pruebas](../../../implementation/use-cases/configureAutograder/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/configureAutograder/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| ConfigureAutograderView | frontera | La página que usa el actor. |
| ConfigurationController | control | Comprueba y guarda los ajustes de una actividad. |
| DueDateController | control | Dice si el estudiante hizo la actividad y cuándo vence la calificación. |
| DecisionController | control | El único que crea, mueve y cierra decisiones. |
| Configuración | entidad | Los ajustes de Autograder en una actividad: si está activado, la calificación que asigna y el tiempo de espera. |
| Decisión | entidad | Lo que Autograder ha decidido para un estudiante en una actividad: esperar, calificar, cancelar o fallar. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | La vista muestra los errores que devuelve `checkSettings`. |
| A2 | `saveConfiguration` con el interruptor apagado. |
| A3 | `canTellWhenDone` devuelve falso. |
| A4 | `cancelPending` en lugar de `decideStudents`. |

## Colaboración

![Colaboración](./collaboration.svg)
