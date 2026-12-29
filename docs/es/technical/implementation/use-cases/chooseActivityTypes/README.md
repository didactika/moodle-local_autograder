---
id: UC-002
name: chooseActivityTypes
title: Elegir los tipos de actividad
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 Elegir los tipos de actividad — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/chooseActivityTypes/README.md) | [Análisis](../../../analysis/use-cases/chooseActivityTypes/README.md) | [Diseño](../../../design/use-cases/chooseActivityTypes/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/chooseActivityTypes/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/chooseActivityTypes/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `modules.php` | página | `modules.php:35` | sí |
| `modules_page` | clase de salida | `classes/output/modules_page.php:35` | sí |
| `Modules` | componente de React | `js/esm/src/Modules.tsx:35` | sí |
| `set_module_type::execute` | servicio web | `classes/external/set_module_type.php:57` | sí |
| `eligibility::set_module_type_enabled` | método | `classes/local/config/eligibility.php:111` | sí |
| `eligibility::apply_type_switch` | método | `classes/local/config/eligibility.php:156` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Un tipo se apaga y se enciende | flujo principal, A1 | `tests/external/set_module_type_test.php:34` | pasa |
| Se rechaza un tipo que no se puede calificar | A2 | `tests/external/set_module_type_test.php:51` | pasa |
| Necesita la capacidad de gestión | RF-002 | `tests/external/set_module_type_test.php:62` | pasa |
| Un tipo de actividad se apaga y se enciende en la página | flujo principal, A1 | `tests/behat/pages.feature:19` | pasa |
| Se admiten los tipos que reciben trabajo | RN-010 | `tests/local/eligibility_test.php:35` | pasa |
| No se admiten los demás tipos | RN-010 | `tests/local/eligibility_test.php:45` | pasa |
| No se puede activar un tipo no admitido | A2 | `tests/local/eligibility_test.php:65` | pasa |
| Un tipo desactivado no tiene sección | A1 | `tests/form/module_form_test.php:122` | pasa |
| Sin prueba automática | A3 |  | sin ejecutar |
