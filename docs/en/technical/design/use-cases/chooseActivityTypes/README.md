---
id: UC-002
name: chooseActivityTypes
title: Choose the activity types
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 Choose the activity types — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/chooseActivityTypes/README.md) | [Analysis](../../../analysis/use-cases/chooseActivityTypes/README.md) | **Design** | [Implementation](../../../implementation/use-cases/chooseActivityTypes/README.md) | [Tests](../../../implementation/use-cases/chooseActivityTypes/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/chooseActivityTypes/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `modules.php` | page | `modules.php:35` |
| `local_autograder/modules` | template | `templates/modules.mustache:73` |
| `local_autograder/modules (AMD)` | script | `amd/src/modules.js:97` |
| `eligibility::set_module_type_enabled` | method | `classes/local/config/eligibility.php:111` |
| `eligibility::apply_type_switch` | method | `classes/local/config/eligibility.php:156` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `modules.php` | `modname`, `enabled`, `sesskey` | redirect with a notice | `invalid_parameter_exception`; the capability is missing |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `config_plugins` (`enabled_modules`) | update |
| `task_adhoc` | create |
| `local_autograder_decision` | create, update |
