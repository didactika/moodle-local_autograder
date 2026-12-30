---
id: UC-001
name: configureAutograder
title: Activar Autograder en una actividad
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 Activar Autograder en una actividad — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/configureAutograder/README.md) | [Análisis](../../../analysis/use-cases/configureAutograder/README.md) | [Diseño](../../../design/use-cases/configureAutograder/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/configureAutograder/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/configureAutograder/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `local_autograder_coursemodule_standard_elements` | función de Moodle | `lib.php:35` | sí |
| `autograder_section::add_elements` | método | `classes/form/autograder_section.php:62` | sí |
| `autograder_section::validate` | método | `classes/form/autograder_section.php:442` | sí |
| `autograder_section::save` | método | `classes/form/autograder_section.php:729` | sí |
| `config_repository::upsert_for_cm` | método | `classes/local/config/config_repository.php:101` | sí |
| `catch_up_module` | tarea | `classes/task/catch_up_module.php:37` | sí |
| `cancel_module` | tarea | `classes/task/cancel_module.php:30` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| La sección aparece al añadir una actividad | flujo principal, step 1 | `tests/form/module_form_test.php:45` | pasa |
| La configuración guardada se vuelve a mostrar | flujo principal | `tests/form/module_form_test.php:140` | pasa |
| Se rechazan las calificaciones no válidas | A1 | `tests/form/autograder_section_test.php:126` | pasa |
| Se rechazan los tiempos no válidos | A1 | `tests/form/autograder_section_test.php:194` | pasa |
| Una rúbrica sin nada elegido se guarda desactivada | A2, RN-017 | `tests/form/autograder_section_test.php:303` | pasa |
| Un tipo que no puede seguir se guarda desactivado | A3, RN-019 | `tests/form/autograder_section_test.php:354` | pasa |
| Desactivarlo cancela todo lo pendiente | A4, RN-007 | `tests/task/grade_student_test.php:176` | pasa |
| Guardar el formulario mueve al momento a los estudiantes que esperan | RN-007 | `tests/local/reconsider_test.php:164` | pasa |
| Sin la capacidad no se toca la configuración | RF-001 | `tests/form/autograder_section_test.php:383` | pasa |
