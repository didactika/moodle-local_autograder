---
id: UC-005
name: chooseAdvancedGrade
title: Elegir el resultado de una rúbrica o una guía de evaluación
status: draft
origin: code
sourceOfTruth: code
---

# UC-005 Elegir el resultado de una rúbrica o una guía de evaluación — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/chooseAdvancedGrade/README.md) | [Análisis](../../../analysis/use-cases/chooseAdvancedGrade/README.md) | [Diseño](../../../design/use-cases/chooseAdvancedGrade/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/chooseAdvancedGrade/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/chooseAdvancedGrade/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `advanced.php` | página | `advanced.php:46` | sí |
| `advanced_grading_form` | formulario | `classes/form/advanced_grading_form.php:48` | sí |
| `advanced_grading::template_instance` | método | `classes/local/grading/advanced_grading.php:114` | sí |
| `advanced_grading::encode` | método | `classes/local/grading/advanced_grading.php:251` | sí |
| `advanced_grading::filling_is_current` | método | `classes/local/grading/advanced_grading.php:271` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| La plantilla de la rúbrica se puede usar y no se guarda | flujo principal, step 1 | `tests/local/advanced_grading_test.php:60` | pasa |
| El resultado se guarda y se vuelve a leer | flujo principal, step 2 | `tests/local/advanced_grading_test.php:91` | pasa |
| No hay plantilla sin definición | A2 | `tests/local/advanced_grading_test.php:78` | pasa |
| Un resultado al que le falta un criterio ya no coincide | RN-017 | `tests/local/advanced_grading_test.php:118` | pasa |
| Sin prueba automática | A1, A3, A4 |  | sin ejecutar |
