---
id: UC-015
name: deleteObsoleteData
title: Borrar lo que ya no pertenece a nada
status: draft
origin: code
sourceOfTruth: code
---

# UC-015 Borrar lo que ya no pertenece a nada — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteObsoleteData/README.md) | **Análisis** | [Diseño](../../../design/use-cases/deleteObsoleteData/README.md) | [Implementación](../../../implementation/use-cases/deleteObsoleteData/README.md) | [Pruebas](../../../implementation/use-cases/deleteObsoleteData/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/deleteObsoleteData/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| System | frontera | Donde Moodle o el cron lo inicia. |
| DecisionController | control | El único que crea, mueve y cierra decisiones. |
| GradeLogController | control | Escribe y borra las líneas del registro. |
| Decisión | entidad | Lo que Autograder ha decidido para un estudiante en una actividad: esperar, calificar, cancelar o fallar. |
| Registro de calificación | entidad | Una línea por cada cosa que se hizo con una decisión, separada de ella. |
| Configuración | entidad | Los ajustes de Autograder en una actividad: si está activado, la calificación que asigna y el tiempo de espera. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `deleteByCourse` sobre los tres conceptos. |
| A2 | `deleteByCourse` y después `decideStudents`. |

## Colaboración

![Colaboración](./collaboration.svg)
