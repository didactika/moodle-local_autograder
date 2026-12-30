---
id: UC-005
name: chooseAdvancedGrade
title: Elegir el resultado de una rúbrica o una guía de evaluación
status: draft
origin: code
sourceOfTruth: code
---

# UC-005 Elegir el resultado de una rúbrica o una guía de evaluación — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/chooseAdvancedGrade/README.md) | [Análisis](../../../analysis/use-cases/chooseAdvancedGrade/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/chooseAdvancedGrade/README.md) | [Pruebas](../../../implementation/use-cases/chooseAdvancedGrade/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/chooseAdvancedGrade/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `advanced.php` | página | `advanced.php:46` |
| `advanced_grading_form` | formulario | `classes/form/advanced_grading_form.php:48` |
| `advanced_grading::template_instance` | método | `classes/local/grading/advanced_grading.php:114` |
| `advanced_grading::encode` | método | `classes/local/grading/advanced_grading.php:251` |
| `advanced_grading::filling_is_current` | método | `classes/local/grading/advanced_grading.php:271` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `advanced.php` | `cmid`, `advancedgrading` | redirección a los ajustes de la actividad | falta la capacidad; los avisos de A1 y A2 |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_autograder_config` (`advancedgrading`) | creación o cambio |
| `gradingform_rubric_*`, `gradingform_guide_*` | lectura |
