---
id: UC-012
name: exportPersonalData
title: Exportar los datos de una persona
status: draft
origin: code
sourceOfTruth: code
---

# UC-012 Exportar los datos de una persona — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/exportPersonalData/README.md) | **Análisis** | [Diseño](../../../design/use-cases/exportPersonalData/README.md) | [Implementación](../../../implementation/use-cases/exportPersonalData/README.md) | [Pruebas](../../../implementation/use-cases/exportPersonalData/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/exportPersonalData/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| ExportPersonalDataView | frontera | La página que usa el actor. |
| ExportPersonalDataController | control | Reúne los datos de una persona para una solicitud de privacidad. |
| Decisión | entidad | Lo que Autograder ha decidido para un estudiante en una actividad: esperar, calificar, cancelar o fallar. |
| Registro de calificación | entidad | Una línea por cada cosa que se hizo con una decisión, separada de ella. |
| Configuración | entidad | Los ajustes de Autograder en una actividad: si está activado, la calificación que asigna y el tiempo de espera. |
| Exclusión | entidad | El deseo de un docente de que no se registren calificaciones automáticas a su nombre. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `findByPerson` no devuelve nada. |

## Colaboración

![Colaboración](./collaboration.svg)
