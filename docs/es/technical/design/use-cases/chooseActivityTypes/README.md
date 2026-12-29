---
id: UC-002
name: chooseActivityTypes
title: Elegir los tipos de actividad
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 Elegir los tipos de actividad — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/chooseActivityTypes/README.md) | [Análisis](../../../analysis/use-cases/chooseActivityTypes/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/chooseActivityTypes/README.md) | [Pruebas](../../../implementation/use-cases/chooseActivityTypes/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/chooseActivityTypes/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `modules.php` | página | `modules.php:35` |
| `modules_page` | clase de salida | `classes/output/modules_page.php:35` |
| `Modules` | componente de React | `js/esm/src/Modules.tsx:35` |
| `set_module_type::execute` | servicio web | `classes/external/set_module_type.php:57` |
| `eligibility::set_module_type_enabled` | método | `classes/local/config/eligibility.php:111` |
| `eligibility::apply_type_switch` | método | `classes/local/config/eligibility.php:156` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `local_autograder_set_module_type` | `modname`, `enabled` | `modname`, `enabled` | `invalid_parameter_exception`; falta la capacidad |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `config_plugins` (`enabled_modules`) | cambio |
| `task_adhoc` | creación |
| `local_autograder_decision` | creación, cambio |
