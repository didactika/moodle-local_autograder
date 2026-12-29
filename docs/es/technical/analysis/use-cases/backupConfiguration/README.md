---
id: UC-011
name: backupConfiguration
title: Incluir la configuración en una copia de seguridad
status: draft
origin: code
sourceOfTruth: code
---

# UC-011 Incluir la configuración en una copia de seguridad — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/backupConfiguration/README.md) | **Análisis** | [Diseño](../../../design/use-cases/backupConfiguration/README.md) | [Implementación](../../../implementation/use-cases/backupConfiguration/README.md) | [Pruebas](../../../implementation/use-cases/backupConfiguration/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/backupConfiguration/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| BackupConfigurationView | frontera | La página que usa el actor. |
| BackupConfigurationController | control | Copia la configuración a una copia de seguridad y desde ella. |
| Configuración | entidad | Los ajustes de Autograder en una actividad: si está activado, la calificación que asigna y el tiempo de espera. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `findByActivity` no devuelve nada. |

## Colaboración

![Colaboración](./collaboration.svg)
