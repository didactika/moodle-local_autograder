---
id: UC-005
name: chooseAdvancedGrade
title: Elegir el resultado de una rúbrica o una guía de evaluación
status: draft
origin: code
sourceOfTruth: code
---

# UC-005 Elegir el resultado de una rúbrica o una guía de evaluación — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/chooseAdvancedGrade/README.md) | **Análisis** | [Diseño](../../../design/use-cases/chooseAdvancedGrade/README.md) | [Implementación](../../../implementation/use-cases/chooseAdvancedGrade/README.md) | [Pruebas](../../../implementation/use-cases/chooseAdvancedGrade/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/chooseAdvancedGrade/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| ChooseAdvancedGradeView | frontera | La página que usa el actor. |
| ConfigurationController | control | Comprueba y guarda los ajustes de una actividad. |
| Configuración | entidad | Los ajustes de Autograder en una actividad: si está activado, la calificación que asigna y el tiempo de espera. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | La vista vuelve sin llamar a `saveFilling`. |
| A2 | `isDefined` devuelve falso. |
| A3 | El elemento de calificación de Moodle devuelve el error. |
| A4 | La vista no envía nada. |

## Colaboración

![Colaboración](./collaboration.svg)
