---
id: UC-002
name: chooseActivityTypes
title: Elegir los tipos de actividad
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 Elegir los tipos de actividad — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/chooseActivityTypes/README.md) | **Análisis** | [Diseño](../../../design/use-cases/chooseActivityTypes/README.md) | [Implementación](../../../implementation/use-cases/chooseActivityTypes/README.md) | [Pruebas](../../../implementation/use-cases/chooseActivityTypes/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/chooseActivityTypes/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| ChooseActivityTypesView | frontera | La página que usa el actor. |
| ActivityTypeController | control | Sabe qué tipos cumplen y cuáles permite el sitio. |
| DecisionController | control | El único que crea, mueve y cierra decisiones. |
| Tipo de actividad | entidad | Una clase de actividad que puede usar Autograder. |
| Configuración | entidad | Los ajustes de Autograder en una actividad: si está activado, la calificación que asigna y el tiempo de espera. |
| Decisión | entidad | Lo que Autograder ha decidido para un estudiante en una actividad: esperar, calificar, cancelar o fallar. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `cancelPending` por cada actividad del tipo. |
| A2 | `setTypeEnabled` lanza un error. |
| A3 | La vista restaura el interruptor. |

## Colaboración

![Colaboración](./collaboration.svg)
