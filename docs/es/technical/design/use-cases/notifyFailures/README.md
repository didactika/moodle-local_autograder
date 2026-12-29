---
id: UC-008
name: notifyFailures
title: Avisar a los docentes de las calificaciones fallidas
status: draft
origin: code
sourceOfTruth: code
---

# UC-008 Avisar a los docentes de las calificaciones fallidas — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/notifyFailures/README.md) | [Análisis](../../../analysis/use-cases/notifyFailures/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/notifyFailures/README.md) | [Pruebas](../../../implementation/use-cases/notifyFailures/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/notifyFailures/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `notify_failures::execute` | tarea | `classes/task/notify_failures.php:61` |
| `notify_failures::failures_between` | método | `classes/task/notify_failures.php:132` |
| `notify_failures::recipients_for` | método | `classes/task/notify_failures.php:216` |
| `notify_failures::send` | método | `classes/task/notify_failures.php:235` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `local_autograder\task\notify_failures` | `lastnotified` | mensaje `failuredigest`, `lastnotified` | ninguno |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_autograder_decision` | lectura |
| `config_plugins` (`lastnotified`) | cambio |
| `notifications` | creación, a través de los mensajes de Moodle |
