---
id: UC-014
name: restoreConfiguration
title: Restaurar una actividad con su configuración
status: draft
origin: code
sourceOfTruth: code
---

# UC-014 Restaurar una actividad con su configuración — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/restoreConfiguration/README.md) | **Análisis** | [Diseño](../../../design/use-cases/restoreConfiguration/README.md) | [Implementación](../../../implementation/use-cases/restoreConfiguration/README.md) | [Pruebas](../../../implementation/use-cases/restoreConfiguration/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/restoreConfiguration/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| RestoreConfigurationView | frontera | La página que usa el actor. |
| BackupConfigurationController | control | Copia la configuración a una copia de seguridad y desde ella. |
| ActivityTypeController | control | Sabe qué tipos cumplen y cuáles permite el sitio. |
| DecisionController | control | El único que crea, mueve y cierra decisiones. |
| Tipo de actividad | entidad | Una clase de actividad que puede usar Autograder. |
| Configuración | entidad | Los ajustes de Autograder en una actividad: si está activado, la calificación que asigna y el tiempo de espera. |
| Decisión | entidad | Lo que Autograder ha decidido para un estudiante en una actividad: esperar, calificar, cancelar o fallar. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | El control termina antes de guardar. |
| A2 | `save` con el interruptor apagado. |
| A3 | No se llama a `decideStudents`. |

## Colaboración

![Colaboración](./collaboration.svg)
