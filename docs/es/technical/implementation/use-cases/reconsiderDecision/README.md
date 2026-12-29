---
id: UC-004
name: reconsiderDecision
title: Reconsiderar una decisión tras un cambio
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Reconsiderar una decisión tras un cambio — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/reconsiderDecision/README.md) | [Análisis](../../../analysis/use-cases/reconsiderDecision/README.md) | [Diseño](../../../design/use-cases/reconsiderDecision/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/reconsiderDecision/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/reconsiderDecision/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `observer` | clase | `classes/observer.php:41` | sí |
| `observer::graded` | método | `classes/observer.php:97` | sí |
| `observer::hand_back` | método | `classes/observer.php:367` | sí |
| `decision_repository::ensure` | método | `classes/local/decision/decision_repository.php:207` | sí |
| `decision_repository::move` | método | `classes/local/decision/decision_repository.php:333` | sí |
| `module_adapter::release_override` | método | `classes/local/module/module_adapter.php:262` | sí |
| `recalculate_module` | tarea | `classes/task/recalculate_module.php:36` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Una entrega crea la decisión | flujo principal | `tests/observer_test.php:94` | pasa |
| Dar de baja cancela la decisión | A2 | `tests/observer_test.php:203` | pasa |
| Una calificación a mano cancela la decisión | A3, RN-003 | `tests/observer_test.php:108` | pasa |
| Retirar la calificación recupera la decisión | A3 | `tests/observer_test.php:126` | pasa |
| Retirarla demasiado tarde deja la decisión cerrada | A3 | `tests/observer_test.php:149` | pasa |
| Corregir el ensayo devuelve el libro de calificaciones al cuestionario | A4, RN-008 | `tests/local/quiz_test.php:72` | pasa |
| Una espera más corta mueve a los estudiantes que ya esperan | A5 | `tests/local/reconsider_test.php:91` | pasa |
| Volver a matricular a un estudiante recupera su decisión | RN-006 | `tests/observer_test.php:237` | pasa |
| Sin prueba automática | A1 |  | sin ejecutar |
