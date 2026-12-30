---
id: UC-006
name: optOutOfGrading
title: Pedir no firmar calificaciones automáticas
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 Pedir no firmar calificaciones automáticas — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/optOutOfGrading/README.md) | **Análisis** | [Diseño](../../../design/use-cases/optOutOfGrading/README.md) | [Implementación](../../../implementation/use-cases/optOutOfGrading/README.md) | [Pruebas](../../../implementation/use-cases/optOutOfGrading/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/optOutOfGrading/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| OptOutOfGradingView | frontera | La página que usa el actor. |
| OptOutController | control | Guarda el deseo de un docente de no firmar. |
| Política del sitio | entidad | Los ajustes del sitio: avisos, historial, roles de docente, selección del docente, calificador de reserva y exclusión. |
| Exclusión | entidad | El deseo de un docente de que no se registren calificaciones automáticas a su nombre. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `isOffered` devuelve falso. |
| A2 | La vista comprueba antes la capacidad. |
| A3 | `savePreference` con el valor desactivado. |

## Colaboración

![Colaboración](./collaboration.svg)
