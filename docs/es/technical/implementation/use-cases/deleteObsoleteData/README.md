---
id: UC-015
name: deleteObsoleteData
title: Borrar lo que ya no pertenece a nada
status: draft
origin: code
sourceOfTruth: code
---

# UC-015 Borrar lo que ya no pertenece a nada — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteObsoleteData/README.md) | [Análisis](../../../analysis/use-cases/deleteObsoleteData/README.md) | [Diseño](../../../design/use-cases/deleteObsoleteData/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/deleteObsoleteData/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/deleteObsoleteData/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `observer::module_deleted` | método | `classes/observer.php:264` | sí |
| `observer::course_deleted` | método | `classes/observer.php:281` | sí |
| `observer::course_reset` | método | `classes/observer.php:301` | sí |
| `decision_repository::delete_for_cm` | método | `classes/local/decision/decision_repository.php:500` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Borrar la actividad quita sus decisiones y su configuración | flujo principal | `tests/observer_test.php:255` | pasa |
| Borrar el curso quita todo lo suyo | A1 | `tests/observer_test.php:277` | pasa |
| Reiniciar el curso limpia y decide de nuevo | A2 | `tests/observer_test.php:307` | pasa |
