---
id: UC-002
name: chooseActivityTypes
title: Elegir los tipos de actividad
actor: Administrator
package: Site
status: draft
origin: code
sourceOfTruth: code
requirement: RF-002
includes:
extends:
entryPoints:
interface: screens
---

# UC-002 Elegir los tipos de actividad

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/chooseActivityTypes/README.md) | [Diseño](../../../design/use-cases/chooseActivityTypes/README.md) | [Implementación](../../../implementation/use-cases/chooseActivityTypes/README.md) | [Pruebas](../../../implementation/use-cases/chooseActivityTypes/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Administrador |
| Paquete | Ajustes del sitio |
| Objetivo | Decidir en qué tipos de actividad pueden usar Autograder los docentes. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-002 |
| Entidades del dominio | Tipo de actividad, Configuración, Decisión |

## Contexto

La página **Tipos de actividad** muestra los tipos que cumplen, con lo que Autograder lee en cada uno y un interruptor. Las tareas, los foros y los cuestionarios están activados tras la instalación.

Cómo se hace: [Elegir los tipos de actividad](page:guides/administrators/choose-activity-types).

## Precondiciones

- El administrador tiene `local/autograder:manage`.

## Postcondiciones

- Éxito: El tipo queda activado o desactivado, y sus actividades lo siguen.
- Fallo: El tipo conserva el estado que tenía.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Abre **Tipos de actividad**. | Muestra los tipos que cumplen. |
| 2 | Activa el interruptor de un tipo. | Lo guarda y decide de nuevo a los estudiantes de las actividades de ese tipo con Autograder activado. |
| 3 |  | Avisa de que el tipo está activado. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 2 | El administrador apaga el interruptor. | Oculta la sección en las actividades del tipo y cancela sus decisiones pendientes. Cada actividad conserva su configuración. | Paso 3 |
| A2 | 2 | El tipo no cumple. | Lo rechaza. | Paso 0 |
| A3 | 2 | No se puede guardar el cambio. | Devuelve el interruptor a su sitio y muestra el error. | Paso 2 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-007 | Desactivar Autograder en una actividad, o su tipo en el sitio, cancela las decisiones pendientes. Activarlo decide de nuevo a todos los estudiantes. |
| RN-010 | Un tipo de actividad cumple cuando tiene calificación y, además, declara que su propósito es evaluar o define la capacidad `mod/<tipo>:grade`. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)
