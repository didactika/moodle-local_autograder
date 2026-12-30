---
id: UC-006
name: optOutOfGrading
title: Pedir no firmar calificaciones automáticas
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 Pedir no firmar calificaciones automáticas — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/optOutOfGrading/README.md) | [Análisis](../../../analysis/use-cases/optOutOfGrading/README.md) | [Diseño](../../../design/use-cases/optOutOfGrading/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/optOutOfGrading/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/optOutOfGrading/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `local_autograder_extend_navigation_user_settings` | función de Moodle | `lib.php:76` | sí |
| `optout.php` | página | `optout.php:36` | sí |
| `optout_form` | formulario | `classes/form/optout_form.php:32` | sí |
| `grader_picker::usable` | método | `classes/local/grading/grader_picker.php:96` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| La exclusión cuenta mientras el sitio la ofrece | flujo principal, A3, RN-011 | `tests/local/grader_picker_test.php:143` | pasa |
| Firma en su lugar el siguiente docente más cercano | RN-004, RN-011 | `tests/local/grader_picker_test.php:239` | pasa |
| Las preferencias enlazan la página solo mientras el sitio la ofrece | flujo principal, A1 | `tests/optout_test.php:39` | pasa |
| Cambiar la preferencia de otra persona exige poder editar su perfil | A2 | `tests/optout_test.php:58` | pasa |
| El formulario envía lo que se marcó | flujo principal | `tests/optout_test.php:75` | pasa |
