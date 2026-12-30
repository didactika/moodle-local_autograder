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
| `modules_page` | output class | `classes/output/modules_page.php:35` |
| `Modules` | React component | `js/esm/src/Modules.tsx:35` |
| `set_module_type::execute` | web service | `classes/external/set_module_type.php:57` |
| `eligibility::set_module_type_enabled` | method | `classes/local/config/eligibility.php:111` |
| `eligibility::apply_type_switch` | method | `classes/local/config/eligibility.php:156` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `local_autograder_set_module_type` | `modname`, `enabled` | `modname`, `enabled` | `invalid_parameter_exception`; the capability is missing |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `config_plugins` (`enabled_modules`) | update |
| `task_adhoc` | create |
| `local_autograder_decision` | create, update |
