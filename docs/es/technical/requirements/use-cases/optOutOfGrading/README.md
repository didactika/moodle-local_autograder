---
id: UC-006
name: optOutOfGrading
title: Pedir no firmar calificaciones automáticas
actor: Teacher
package: Site
status: draft
origin: code
sourceOfTruth: code
requirement: RF-007
includes:
extends:
entryPoints:
interface: screens
---

# UC-006 Pedir no firmar calificaciones automáticas

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/optOutOfGrading/README.md) | [Diseño](../../../design/use-cases/optOutOfGrading/README.md) | [Implementación](../../../implementation/use-cases/optOutOfGrading/README.md) | [Pruebas](../../../implementation/use-cases/optOutOfGrading/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Docente |
| Paquete | Ajustes del sitio |
| Objetivo | Mantener el nombre del docente fuera de las calificaciones automáticas. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-007 |
| Entidades del dominio | Exclusión, Política del sitio, Docente calificador |

## Contexto

Las preferencias del usuario tienen la página **Preferencias de Autograder** mientras el sitio ofrezca la exclusión.

Cómo se hace: [Mantener tu nombre fuera de las calificaciones automáticas](page:guides/teachers/teacher-opt-out).

## Precondiciones

- El sitio tiene activado **Permitir que los docentes se excluyan**.

## Postcondiciones

- Éxito: Las siguientes calificaciones las firma otro docente.
- Fallo: La preferencia queda como estaba.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Abre **Preferencias de Autograder**. | Muestra la casilla con su valor. |
| 2 | Marca **No registrar nunca calificaciones automáticas a mi nombre** y guarda. | Guarda la preferencia y vuelve a las preferencias del usuario. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | El sitio no ofrece la exclusión. | Oculta el enlace y rechaza la página. | Paso 0 |
| A2 | 1 | Es la página de otro usuario. | Pide la capacidad de editar ese perfil. | Paso 2 |
| A3 | 2 | El docente desmarca la casilla. | Deja que se vuelva a elegir al docente. | Paso 0 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-011 | Un docente que se excluyó nunca se elige para firmar, pero solo mientras el sitio ofrezca la exclusión. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)
