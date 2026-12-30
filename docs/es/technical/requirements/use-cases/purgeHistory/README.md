---
id: UC-010
name: purgeHistory
title: Borrar el historial antiguo
actor: Scheduler
package: Upkeep
status: draft
origin: code
sourceOfTruth: code
requirement: RF-010
includes:
extends:
entryPoints:
interface: api
---

# UC-010 Borrar el historial antiguo

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/purgeHistory/README.md) | [Diseño](../../../design/use-cases/purgeHistory/README.md) | [Implementación](../../../implementation/use-cases/purgeHistory/README.md) | [Pruebas](../../../implementation/use-cases/purgeHistory/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Planificador |
| Paquete | Mantenimiento |
| Objetivo | No conservar más historial del que quiere el sitio. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-010 |
| Entidades del dominio | Decisión, Registro de calificación, Política del sitio |

## Contexto

La tarea se ejecuta cada día a las 3:30. **Conservar el historial durante (días)** vale 120 tras la instalación.

Cómo se hace: [Privacidad y copias de seguridad](page:reference/privacy).

## Precondiciones

- El cron se ejecuta.

## Postcondiciones

- Éxito: Ninguna decisión cerrada ni línea del registro es más antigua que los días fijados.
- Fallo: La siguiente ejecución continúa.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Inicia la tarea. | Lee los días que se conservan. |
| 2 |  | Borra las decisiones cerradas y las líneas del registro más antiguas. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | El ajuste vale 0. | Conserva todo. | Paso 0 |
| A2 | 2 | Hay más de 50 000 filas de un tipo. | Borra 50 000 y deja el resto para el día siguiente. | Paso 0 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-009 | Las decisiones cerradas y las líneas del registro más antiguas que los días de historial se borran cada día. Con 0 días, se conserva todo. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
