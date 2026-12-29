---
id: UC-001
name: configureAutograder
title: Activar Autograder en una actividad
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 Activar Autograder en una actividad — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/configureAutograder/README.md) | [Análisis](../../../analysis/use-cases/configureAutograder/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/configureAutograder/README.md) | [Pruebas](../../../implementation/use-cases/configureAutograder/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/configureAutograder/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `local_autograder_coursemodule_standard_elements` | función de Moodle | `lib.php:35` |
| `autograder_section::add_elements` | método | `classes/form/autograder_section.php:62` |
| `autograder_section::validate` | método | `classes/form/autograder_section.php:442` |
| `autograder_section::save` | método | `classes/form/autograder_section.php:729` |
| `config_repository::upsert_for_cm` | método | `classes/local/config/config_repository.php:101` |
| `catch_up_module` | tarea | `classes/task/catch_up_module.php:37` |
| `cancel_module` | tarea | `classes/task/cancel_module.php:30` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `autograder_section::validate(array)` | `autograder_enabled`, `autograder_grade_point` o `autograder_grade_scale_<id>`, `autograder_days`, `autograder_hours`, `autograder_minutes` | errores por campo | ninguno |
| `autograder_section::save(stdClass)` | los datos del formulario | `config_created`, `config_updated` o `config_deleted` | sin la capacidad no hace nada |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_autograder_config` | creación, cambio o borrado |
| `local_autograder_decision` | creación, cambio |
| `task_adhoc` | creación |
