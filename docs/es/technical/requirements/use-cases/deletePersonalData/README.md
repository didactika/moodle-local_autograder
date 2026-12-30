---
id: UC-013
name: deletePersonalData
title: Borrar los datos de personas
actor: Administrator
package: SiteData
status: draft
origin: code
sourceOfTruth: code
requirement: RF-012
includes:
extends:
entryPoints:
interface: screens
---

# UC-013 Borrar los datos de personas

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/deletePersonalData/README.md) | [Diseño](../../../design/use-cases/deletePersonalData/README.md) | [Implementación](../../../implementation/use-cases/deletePersonalData/README.md) | [Pruebas](../../../implementation/use-cases/deletePersonalData/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Administrador |
| Paquete | Datos del sitio |
| Objetivo | Atender una solicitud de borrar los datos que Autograder guarda de alguien. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-012 |
| Entidades del dominio | Decisión, Registro de calificación, Configuración |

## Contexto

Forma parte de las solicitudes de datos de Moodle, y del borrado de los datos que pasan su periodo de retención.

Cómo se hace: [Privacidad y copias de seguridad](page:reference/privacy).

## Precondiciones

- Hay una solicitud aprobada para borrar los datos de la persona.

## Postcondiciones

- Éxito: Nada del plugin nombra a la persona.
- Fallo: La solicitud sigue abierta.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Aprueba la solicitud. | Quita las tareas de las decisiones de la persona. |
| 2 |  | Borra las decisiones y el registro de la persona. |
| 3 |  | Quita su nombre de las calificaciones que firmó y de los ajustes que guardó. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | Se borran los datos de toda una actividad. | Borra sus decisiones, su registro y su configuración. | Paso 0 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-015 | Una solicitud de privacidad exporta y borra las decisiones y el registro de una persona. Las calificaciones que firmó a otros se quedan, sin su nombre. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)
