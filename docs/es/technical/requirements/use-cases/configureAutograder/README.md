---
id: UC-001
name: configureAutograder
title: Activar Autograder en una actividad
actor: Teacher
package: Configuration
status: draft
origin: code
sourceOfTruth: code
requirement: RF-001
includes:
extends:
entryPoints:
interface: screens
---

# UC-001 Activar Autograder en una actividad

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/configureAutograder/README.md) | [Diseño](../../../design/use-cases/configureAutograder/README.md) | [Implementación](../../../implementation/use-cases/configureAutograder/README.md) | [Pruebas](../../../implementation/use-cases/configureAutograder/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Docente |
| Paquete | Configuración |
| Objetivo | Elegir la calificación que reciben los estudiantes que participan, y cuándo. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-001 |
| Entidades del dominio | Configuración, Decisión, Tipo de actividad |

## Contexto

La sección **Autograder** está en los ajustes de la actividad, con **Activar Autograder**, **Calificación a asignar** y el tiempo de espera en **Días**, **Horas** y **Minutos**.

Cómo se hace: [Activar Autograder en una actividad](page:guides/teachers/enable-on-an-activity).

## Precondiciones

- El docente tiene `local/autograder:configure` en la actividad.
- El sitio permite el tipo de la actividad.

## Postcondiciones

- Éxito: La configuración queda guardada y los estudiantes que ya hicieron la actividad tienen su decisión.
- Fallo: No se guarda nada, o Autograder queda desactivado con un aviso que dice por qué.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Marca **Activar Autograder** en los ajustes de la actividad. | Muestra el campo de calificación que corresponde a la actividad: un número o un elemento de su escala. |
| 2 | Pone la calificación y el tiempo de espera, y guarda. | Comprueba la calificación y el tiempo. |
| 3 |  | Guarda la configuración y decide a todos los estudiantes de la actividad. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 2 | La calificación o el tiempo no son válidos, o la actividad no se califica. | Muestra el error junto al campo. | Paso 1 |
| A2 | 2 | La actividad usa una rúbrica o una guía de evaluación sin resultado elegido. | Deja Autograder desactivado y enlaza con la página donde se elige el resultado. | Paso 0 |
| A3 | 3 | El tipo se sigue por la finalización y ninguna condición se cumple sin una calificación. | Lo guarda desactivado y dice por qué. | Paso 0 |
| A4 | 2 | El docente desmarca **Activar Autograder**. | Lo guarda desactivado y cancela las decisiones pendientes. | Paso 0 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-007 | Desactivar Autograder en una actividad, o su tipo en el sitio, cancela las decisiones pendientes. Activarlo decide de nuevo a todos los estudiantes. |
| RN-017 | El resultado elegido en una rúbrica o una guía de evaluación se usa solo mientras coincide con la definición: todos los criterios respondidos, con un nivel o una puntuación que siguen existiendo. |
| RN-019 | Un tipo sin adaptador solo se sigue mediante la finalización de la actividad, con una condición que el estudiante pueda cumplir sin una calificación. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)
