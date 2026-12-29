---
id: UC-001
name: configureAutograder
title: Turn Autograder on in an activity
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 Turn Autograder on in an activity — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/configureAutograder/README.md) | [Analysis](../../../analysis/use-cases/configureAutograder/README.md) | **Design** | [Implementation](../../../implementation/use-cases/configureAutograder/README.md) | [Tests](../../../implementation/use-cases/configureAutograder/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/configureAutograder/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `local_autograder_coursemodule_standard_elements` | callback | `lib.php:35` |
| `autograder_section::add_elements` | method | `classes/form/autograder_section.php:62` |
| `autograder_section::validate` | method | `classes/form/autograder_section.php:442` |
| `autograder_section::save` | method | `classes/form/autograder_section.php:729` |
| `config_repository::upsert_for_cm` | method | `classes/local/config/config_repository.php:101` |
| `catch_up_module` | task | `classes/task/catch_up_module.php:37` |
| `cancel_module` | task | `classes/task/cancel_module.php:30` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `autograder_section::validate(array)` | `autograder_enabled`, `autograder_grade_point` or `autograder_grade_scale_<id>`, `autograder_days`, `autograder_hours`, `autograder_minutes` | errors by field | none |
| `autograder_section::save(stdClass)` | the data of the form | `config_created`, `config_updated` or `config_deleted` | without the capability it does nothing |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_autograder_config` | create, update or delete |
| `local_autograder_decision` | create, update |
| `task_adhoc` | create |
