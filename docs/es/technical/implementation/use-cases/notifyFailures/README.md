---
id: UC-008
name: notifyFailures
title: Avisar a los docentes de las calificaciones fallidas
status: draft
origin: code
sourceOfTruth: code
---

# UC-008 Avisar a los docentes de las calificaciones fallidas — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/notifyFailures/README.md) | [Análisis](../../../analysis/use-cases/notifyFailures/README.md) | [Diseño](../../../design/use-cases/notifyFailures/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/notifyFailures/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/notifyFailures/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `notify_failures::execute` | tarea | `classes/task/notify_failures.php:61` | sí |
| `notify_failures::failures_between` | método | `classes/task/notify_failures.php:132` | sí |
| `notify_failures::recipients_for` | método | `classes/task/notify_failures.php:216` | sí |
| `notify_failures::send` | método | `classes/task/notify_failures.php:235` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Un docente se entera de un fallo en su actividad | flujo principal | `tests/task/notify_failures_test.php:80` | pasa |
| No se envía nada mientras está desactivado | A1 | `tests/task/notify_failures_test.php:67` | pasa |
| Una primera ejecución sin cuenta empieza una | A2 | `tests/task/notify_failures_test.php:171` | pasa |
| Cada fallo se comunica una vez | RN-012 | `tests/task/notify_failures_test.php:136` | pasa |
| A los estudiantes no se les envía | RN-012 | `tests/task/notify_failures_test.php:118` | pasa |
| Sin prueba automática | A3 |  | sin ejecutar |
