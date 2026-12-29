---
id: UC-011
name: backupConfiguration
title: Incluir la configuración en una copia de seguridad
actor: Teacher
package: SiteData
status: draft
origin: code
sourceOfTruth: code
requirement: RF-011
includes:
extends:
entryPoints:
interface: screens
---

# UC-011 Incluir la configuración en una copia de seguridad

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/backupConfiguration/README.md) | [Diseño](../../../design/use-cases/backupConfiguration/README.md) | [Implementación](../../../implementation/use-cases/backupConfiguration/README.md) | [Pruebas](../../../implementation/use-cases/backupConfiguration/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Docente |
| Paquete | Datos del sitio |
| Objetivo | Conservar los ajustes de Autograder con la actividad. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-011 |
| Entidades del dominio | Configuración |

## Contexto

Forma parte de la copia de seguridad de Moodle, y también de duplicar una actividad y de importar un curso.

Cómo se hace: [Privacidad y copias de seguridad](page:reference/privacy).

## Precondiciones

- El docente puede hacer una copia de seguridad del curso o de la actividad.

## Postcondiciones

- Éxito: La copia tiene los ajustes de cada actividad.
- Fallo: Moodle dice por qué falló la copia.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona **Ejecutar copia de seguridad**. | Copia las actividades del curso. |
| 2 |  | Añade los ajustes de Autograder de cada una. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 2 | La actividad nunca tuvo ajustes de Autograder. | No añade nada. | Paso 0 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-014 | La copia de seguridad lleva la configuración, nunca las decisiones ni el registro. Se restaura activada solo si hay con qué calificar, y entonces se decide de nuevo a los estudiantes. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)
