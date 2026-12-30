---
id: UC-007
name: setSitePolicy
title: Fijar quién firma y qué se conserva
status: draft
origin: code
sourceOfTruth: code
---

# UC-007 Fijar quién firma y qué se conserva — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/setSitePolicy/README.md) | **Análisis** | [Diseño](../../../design/use-cases/setSitePolicy/README.md) | [Implementación](../../../implementation/use-cases/setSitePolicy/README.md) | [Pruebas](../../../implementation/use-cases/setSitePolicy/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/setSitePolicy/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| SetSitePolicyView | frontera | La página que usa el actor. |
| GraderController | control | Elige quién firma la calificación de un estudiante. |
| SitePolicyController | control | Guarda los ajustes del sitio. |
| Docente calificador | entidad | El docente a cuyo nombre se registra una calificación, o el calificador de reserva del sitio. |
| Política del sitio | entidad | Los ajustes del sitio: avisos, historial, roles de docente, selección del docente, calificador de reserva y exclusión. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `searchGraders` devuelve los candidatos. |
| A2 | `saveSettings` devuelve el error. |
| A3 | `saveSettings` guarda el momento. |

## Colaboración

![Colaboración](./collaboration.svg)
