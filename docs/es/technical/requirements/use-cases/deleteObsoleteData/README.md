---
id: UC-015
name: deleteObsoleteData
title: Borrar lo que ya no pertenece a nada
actor: System
package: Upkeep
status: draft
origin: code
sourceOfTruth: code
requirement: RF-013
includes:
extends:
entryPoints:
interface: api
---

# UC-015 Borrar lo que ya no pertenece a nada

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/deleteObsoleteData/README.md) | [Diseño](../../../design/use-cases/deleteObsoleteData/README.md) | [Implementación](../../../implementation/use-cases/deleteObsoleteData/README.md) | [Pruebas](../../../implementation/use-cases/deleteObsoleteData/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Sistema |
| Paquete | Mantenimiento |
| Objetivo | No dejar datos de actividades, cursos o ediciones que terminaron. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-013 |
| Entidades del dominio | Decisión, Registro de calificación, Configuración |

## Contexto

Moodle anuncia que se borra una actividad o un curso, o que se reinicia un curso.

Cómo se hace: [Privacidad y copias de seguridad](page:reference/privacy).

## Precondiciones

- La actividad o el curso tiene datos de Autograder.

## Postcondiciones

- Éxito: No queda ninguna fila ni tarea.
- Fallo: No cambia nada.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Anuncia que se borra una actividad. | Quita las tareas de sus decisiones. |
| 2 |  | Borra sus decisiones, su registro y su configuración. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | Se borra un curso. | Borra lo mismo de todas las actividades del curso. | Paso 0 |
| A2 | 1 | Se reinicia un curso. | Borra las decisiones y el registro, conserva la configuración y decide de nuevo a todos los estudiantes. | Paso 0 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-018 | Borrar una actividad o un curso borra sus decisiones, su registro y su configuración. Reiniciar un curso conserva la configuración. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
