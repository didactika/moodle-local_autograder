---
id: UC-007
name: setSitePolicy
title: Fijar quién firma y qué se conserva
actor: Administrator
package: Site
status: draft
origin: code
sourceOfTruth: code
requirement: RF-008
includes:
extends:
entryPoints:
interface: screens
---

# UC-007 Fijar quién firma y qué se conserva

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/setSitePolicy/README.md) | [Diseño](../../../design/use-cases/setSitePolicy/README.md) | [Implementación](../../../implementation/use-cases/setSitePolicy/README.md) | [Pruebas](../../../implementation/use-cases/setSitePolicy/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Administrador |
| Paquete | Ajustes del sitio |
| Objetivo | Fijar las reglas que siguen todas las actividades. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-008 |
| Entidades del dominio | Política del sitio, Docente calificador, Exclusión |

## Contexto

Los ajustes del plugin tienen dos pestañas: **General**, con los avisos y el historial, y **Docentes**, con quién firma las calificaciones.

Cómo se hace: [Elegir quién firma las calificaciones](page:guides/administrators/choose-who-signs).

## Precondiciones

- El administrador puede cambiar los ajustes del sitio.

## Postcondiciones

- Éxito: Las siguientes calificaciones siguen la nueva política.
- Fallo: El ajuste no válido conserva su valor.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Abre los ajustes de Autograder. | Muestra las pestañas **General** y **Docentes**. |
| 2 | Cambia **Roles de docente**, **Selección del docente** o **Calificador de reserva** y guarda. | Comprueba y guarda los ajustes. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 2 | El administrador escribe un nombre en **Calificador de reserva**. | Ofrece hasta 30 usuarios con un rol que puede calificar. | Paso 2 |
| A2 | 2 | El calificador de reserva es administrador del sitio o no tiene un rol que pueda calificar. | Lo rechaza y conserva el que tenía. | Paso 2 |
| A3 | 2 | El administrador activa **Avisar a los docentes de los fallos de calificación**. | Cuenta los fallos a partir de ese momento. | Paso 0 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-004 | La calificación se registra a nombre de un docente del curso que puede calificar la actividad y ver al estudiante. Se prefiere al que comparte más grupos. Sin ninguno, o si falla al escribir a su nombre, firma el calificador de reserva; sin este, la calificación falla. |
| RN-009 | Las decisiones cerradas y las líneas del registro más antiguas que los días de historial se borran cada día. Con 0 días, se conserva todo. |
| RN-011 | Un docente que se excluyó nunca se elige para firmar, pero solo mientras el sitio ofrezca la exclusión. |
| RN-012 | Cada fallo se comunica una vez, agrupado por actividad, a las personas matriculadas en el curso que pueden configurar Autograder en esa actividad. |
| RN-016 | Los administradores del sitio nunca firman una calificación, ni como docentes ni como calificador de reserva. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)
