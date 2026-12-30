---
id: UC-014
name: restoreConfiguration
title: Restaurar una actividad con su configuración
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

# UC-014 Restaurar una actividad con su configuración

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/restoreConfiguration/README.md) | [Diseño](../../../design/use-cases/restoreConfiguration/README.md) | [Implementación](../../../implementation/use-cases/restoreConfiguration/README.md) | [Pruebas](../../../implementation/use-cases/restoreConfiguration/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Docente |
| Paquete | Datos del sitio |
| Objetivo | Recuperar los ajustes de Autograder con la actividad. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-011 |
| Entidades del dominio | Configuración, Decisión, Tipo de actividad |

## Contexto

Forma parte de restaurar una copia, duplicar una actividad e importar un curso.

Cómo se hace: [Privacidad y copias de seguridad](page:reference/privacy).

## Precondiciones

- La copia tiene ajustes de Autograder.

## Postcondiciones

- Éxito: La actividad tiene sus ajustes y sus estudiantes se deciden de nuevo.
- Fallo: La actividad se restaura sin Autograder, o con él desactivado.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona **Ejecutar restauración**. | Crea la actividad. |
| 2 |  | Guarda los ajustes, con los criterios y los niveles de la nueva rúbrica o guía. |
| 3 |  | Encola la decisión de todos los estudiantes. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | El sitio no permite el tipo, o la actividad no se califica. | Restaura la actividad sin ajustes. | Paso 0 |
| A2 | 2 | El resultado de la rúbrica o la guía no coincide con la nueva. | Guarda los ajustes con Autograder desactivado. | Paso 0 |
| A3 | 2 | Autograder estaba desactivado en la copia. | Guarda los ajustes y no encola nada. | Paso 0 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-014 | La copia de seguridad lleva la configuración, nunca las decisiones ni el registro. Se restaura activada solo si hay con qué calificar, y entonces se decide de nuevo a los estudiantes. |
| RN-017 | El resultado elegido en una rúbrica o una guía de evaluación se usa solo mientras coincide con la definición: todos los criterios respondidos, con un nivel o una puntuación que siguen existiendo. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)
