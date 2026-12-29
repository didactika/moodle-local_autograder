---
id: UC-005
name: chooseAdvancedGrade
title: Elegir el resultado de una rúbrica o una guía de evaluación
actor: Teacher
package: Configuration
status: draft
origin: code
sourceOfTruth: code
requirement: RF-006
includes:
extends:
entryPoints:
interface: screens
---

# UC-005 Elegir el resultado de una rúbrica o una guía de evaluación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/chooseAdvancedGrade/README.md) | [Diseño](../../../design/use-cases/chooseAdvancedGrade/README.md) | [Implementación](../../../implementation/use-cases/chooseAdvancedGrade/README.md) | [Pruebas](../../../implementation/use-cases/chooseAdvancedGrade/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Docente |
| Paquete | Configuración |
| Objetivo | Decir qué niveles o puntuaciones da Autograder en cada criterio. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-006 |
| Entidades del dominio | Configuración |

## Contexto

La página **Niveles que marca Autograder** muestra la rúbrica o la guía de evaluación de la actividad, para rellenarla como al calificar a un estudiante.

Cómo se hace: [Calificar con una rúbrica o una guía de evaluación](page:guides/teachers/rubrics-and-marking-guides).

## Precondiciones

- El docente tiene `local/autograder:configure` en la actividad.
- La tarea o el foro está guardado con una rúbrica o una guía de evaluación.

## Postcondiciones

- Éxito: El resultado queda guardado y se puede activar Autograder.
- Fallo: El resultado queda como estaba.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Abre el enlace de la sección **Autograder**. | Muestra la rúbrica o la guía, con el resultado elegido antes. |
| 2 | Elige un nivel o una puntuación en cada criterio y selecciona **Guardar lo que marca Autograder**. | Guarda el resultado y vuelve a los ajustes de la actividad. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | La actividad no usa una rúbrica ni una guía de evaluación. | Vuelve a los ajustes con un aviso. | Paso 0 |
| A2 | 1 | La rúbrica o la guía no está definida. | Va a la página de Moodle donde se define. | Paso 0 |
| A3 | 2 | Un criterio no tiene respuesta o su puntuación supera el máximo. | Muestra el error de la rúbrica o la guía. | Paso 2 |
| A4 | 2 | El docente cancela. | Vuelve a los ajustes de la actividad. | Paso 0 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-017 | El resultado elegido en una rúbrica o una guía de evaluación se usa solo mientras coincide con la definición: todos los criterios respondidos, con un nivel o una puntuación que siguen existiendo. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)
