---
id: UC-013
name: deletePersonalData
title: Borrar los datos de personas
status: draft
origin: code
sourceOfTruth: code
---

# UC-013 Borrar los datos de personas — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deletePersonalData/README.md) | **Análisis** | [Diseño](../../../design/use-cases/deletePersonalData/README.md) | [Implementación](../../../implementation/use-cases/deletePersonalData/README.md) | [Pruebas](../../../implementation/use-cases/deletePersonalData/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/deletePersonalData/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| DeletePersonalDataView | frontera | La página que usa el actor. |
| DeletePersonalDataController | control | Borra los datos de una persona y quita su nombre del resto. |
| Decisión | entidad | Lo que Autograder ha decidido para un estudiante en una actividad: esperar, calificar, cancelar o fallar. |
| Registro de calificación | entidad | Una línea por cada cosa que se hizo con una decisión, separada de ella. |
| Configuración | entidad | Los ajustes de Autograder en una actividad: si está activado, la calificación que asigna y el tiempo de espera. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `deleteByActivity` sobre los tres conceptos. |

## Colaboración

![Colaboración](./collaboration.svg)
