---
id: UC-004
name: reconsiderDecision
title: Reconsiderar una decisión tras un cambio
actor: System
package: Grading
status: draft
origin: code
sourceOfTruth: code
requirement: RF-004
includes:
extends:
entryPoints:
interface: api
---

# UC-004 Reconsiderar una decisión tras un cambio

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/reconsiderDecision/README.md) | [Diseño](../../../design/use-cases/reconsiderDecision/README.md) | [Implementación](../../../implementation/use-cases/reconsiderDecision/README.md) | [Pruebas](../../../implementation/use-cases/reconsiderDecision/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Sistema |
| Paquete | Calificación |
| Objetivo | Mantener cada decisión al día con lo que ocurre en el curso. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-004 |
| Entidades del dominio | Decisión, Configuración, Estudiante, Fecha de vencimiento, Registro de calificación |

## Contexto

Moodle anuncia entregas, finalizaciones, calificaciones, excepciones, matrículas, grupos, roles y cambios de una actividad.

Cómo se hace: [Revisar y corregir una calificación](page:guides/teachers/review-decisions).

## Precondiciones

- Autograder está activado en la actividad.

## Postcondiciones

- Éxito: La decisión se crea, se mueve o se cierra, según el cambio.
- Fallo: No cambia nada; la calificación lo lee todo de nuevo de todos modos.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Anuncia lo que hizo el estudiante. | Comprueba que Autograder está activado en la actividad y que el estudiante se puede calificar. |
| 2 |  | Calcula de nuevo la fecha. |
| 3 |  | Crea la decisión o la mueve, con su tarea. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | Autograder está desactivado en la actividad. | No hace nada. | Paso 0 |
| A2 | 1 | El estudiante se fue, dejó de serlo o deshizo el trabajo. | Cancela la decisión pendiente. | Paso 0 |
| A3 | 1 | Un docente calificó al estudiante. | Marca la decisión como manual. Si la calificación se retira antes de la fecha, la decisión vuelve a pendiente. | Paso 0 |
| A4 | 1 | Un cuestionario que calificó Autograder ya tiene su propia calificación. | Devuelve el libro de calificaciones al cuestionario y lo registra. | Paso 0 |
| A5 | 1 | Cambiaron las fechas, los grupos o los ajustes de la actividad. | Encola el nuevo cálculo de sus decisiones pendientes. | Paso 2 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-001 | Un estudiante se califica solo después de hacer la actividad: al cumplir sus condiciones de finalización, sin contar las que piden una calificación, o al entregar algo cuando no hay seguimiento de finalización. |
| RN-002 | Una calificación vence en la fecha base más el tiempo de espera. La base es la excepción de usuario; si no, la más tardía de las de grupo; si no, la fecha de cierre; y sin fecha de cierre, el momento en que el estudiante hizo la actividad. Una excepción sin fecha quita la fecha de cierre. |
| RN-003 | Una calificación puesta por un docente siempre gana: Autograder nunca la sobrescribe, y a un estudiante ya calificado no se le vuelve a calificar. |
| RN-006 | Hay una decisión por cada estudiante y actividad. Una decisión calificada o manual no se vuelve a planificar; una cancelada o fallida sí, si el estudiante vuelve a cumplir. |
| RN-008 | Un cuestionario que se corrige solo conserva su propia calificación: Autograder lo califica solo mientras una pregunta espera corrección manual, y después devuelve el libro de calificaciones. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
