---
id: UC-006
name: optOutOfGrading
title: Pedir no firmar calificaciones automáticas
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 Pedir no firmar calificaciones automáticas — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/optOutOfGrading/README.md) | [Análisis](../../../analysis/use-cases/optOutOfGrading/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/optOutOfGrading/README.md) | [Pruebas](../../../implementation/use-cases/optOutOfGrading/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/optOutOfGrading/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `local_autograder_extend_navigation_user_settings` | función de Moodle | `lib.php:76` |
| `optout.php` | página | `optout.php:36` |
| `optout_form` | formulario | `classes/form/optout_form.php:32` |
| `grader_picker::usable` | método | `classes/local/grading/grader_picker.php:96` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `optout.php` | `userid`, `optout` | redirección a las preferencias | `preference:notoffered`; falta la capacidad |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `user_preferences` (`local_autograder_optout`) | creación o cambio |
