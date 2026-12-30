---
id: UC-012
name: exportPersonalData
title: Exportar los datos de una persona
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

# UC-012 Exportar los datos de una persona

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/exportPersonalData/README.md) | [Diseño](../../../design/use-cases/exportPersonalData/README.md) | [Implementación](../../../implementation/use-cases/exportPersonalData/README.md) | [Pruebas](../../../implementation/use-cases/exportPersonalData/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Administrador |
| Paquete | Datos del sitio |
| Objetivo | Atender una solicitud de los datos que Autograder guarda de alguien. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-012 |
| Entidades del dominio | Decisión, Registro de calificación, Configuración, Exclusión |

## Contexto

Forma parte de las solicitudes de datos de Moodle.

Cómo se hace: [Privacidad y copias de seguridad](page:reference/privacy).

## Precondiciones

- Hay una solicitud aprobada para exportar los datos de la persona.

## Postcondiciones

- Éxito: El fichero tiene las decisiones, el registro, las configuraciones y la preferencia de la persona.
- Fallo: La solicitud sigue abierta.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Aprueba la solicitud. | Busca las actividades con datos de la persona, como estudiante, como calificador o como quien guardó los ajustes. |
| 2 |  | Exporta los datos de cada actividad, y si la calificación la firmó la persona. |
| 3 |  | Exporta la exclusión. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | No hay datos de la persona. | No añade nada al fichero. | Paso 0 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-015 | Una solicitud de privacidad exporta y borra las decisiones y el registro de una persona. Las calificaciones que firmó a otros se quedan, sin su nombre. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)
