---
id: UC-008
name: notifyFailures
title: Avisar a los docentes de las calificaciones fallidas
actor: Scheduler
package: Upkeep
status: draft
origin: code
sourceOfTruth: code
requirement: RF-005
includes:
extends:
entryPoints:
interface: api
---

# UC-008 Avisar a los docentes de las calificaciones fallidas

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/notifyFailures/README.md) | [Diseño](../../../design/use-cases/notifyFailures/README.md) | [Implementación](../../../implementation/use-cases/notifyFailures/README.md) | [Pruebas](../../../implementation/use-cases/notifyFailures/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Planificador |
| Paquete | Mantenimiento |
| Objetivo | Que los docentes sepan qué estudiantes no se pudieron calificar y por qué. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-005 |
| Entidades del dominio | Decisión, Política del sitio |

## Contexto

La tarea se ejecuta los lunes, entre las 7:00 y las 7:59, y envía un mensaje a cada docente.

Cómo se hace: [Solución de problemas](page:guides/troubleshooting).

## Precondiciones

- **Avisar a los docentes de los fallos de calificación** está activado.

## Postcondiciones

- Éxito: Cada docente tiene un mensaje con las actividades y el número de estudiantes.
- Fallo: No se envía ningún mensaje.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Inicia la tarea. | Cuenta los fallos desde el último resumen, por actividad y motivo. |
| 2 |  | Busca quién puede configurar Autograder en cada actividad. |
| 3 |  | Envía un mensaje a cada persona y guarda la hora. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | El ajuste está desactivado. | No hace nada. | Paso 0 |
| A2 | 1 | Es la primera vez y no hay un resumen anterior. | Solo guarda la hora. | Paso 0 |
| A3 | 3 | Un docente tiene más de 20 actividades con fallos. | Enumera 20 y dice cuántas faltan. | Paso 3 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-012 | Cada fallo se comunica una vez, agrupado por actividad, a las personas matriculadas en el curso que pueden configurar Autograder en esa actividad. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
