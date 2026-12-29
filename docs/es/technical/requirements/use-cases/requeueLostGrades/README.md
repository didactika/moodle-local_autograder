---
id: UC-009
name: requeueLostGrades
title: Volver a encolar las calificaciones que perdieron su tarea
actor: Scheduler
package: Grading
status: draft
origin: code
sourceOfTruth: code
requirement: RF-009
includes:
extends:
entryPoints:
interface: api
---

# UC-009 Volver a encolar las calificaciones que perdieron su tarea

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/requeueLostGrades/README.md) | [Diseño](../../../design/use-cases/requeueLostGrades/README.md) | [Implementación](../../../implementation/use-cases/requeueLostGrades/README.md) | [Pruebas](../../../implementation/use-cases/requeueLostGrades/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Planificador |
| Paquete | Calificación |
| Objetivo | Calificar a un estudiante aunque se perdiera la tarea de su decisión. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-009 |
| Entidades del dominio | Decisión |

## Contexto

La tarea se ejecuta cada 30 minutos.

Cómo se hace: [Solución de problemas](page:guides/troubleshooting).

## Precondiciones

- El cron se ejecuta.

## Postcondiciones

- Éxito: Toda decisión que ha vencido tiene una tarea.
- Fallo: La siguiente ejecución vuelve a mirar.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Inicia la tarea. | Busca las decisiones pendientes que han vencido y no tienen tarea. |
| 2 |  | Encola una tarea nueva para cada una. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | No hay ninguna. | Termina. | Paso 0 |
| A2 | 2 | Hay 500 o más. | Encola 500 y deja el resto para la siguiente ejecución. | Paso 0 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-013 | Una decisión pendiente que ha vencido y ha perdido su tarea se pone de nuevo en cola. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
