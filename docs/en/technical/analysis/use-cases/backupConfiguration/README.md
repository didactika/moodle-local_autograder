---
id: UC-011
name: backupConfiguration
title: Include the configuration in a backup
status: draft
origin: code
sourceOfTruth: code
---

# UC-011 Include the configuration in a backup — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/backupConfiguration/README.md) | **Analysis** | [Design](../../../design/use-cases/backupConfiguration/README.md) | [Implementation](../../../implementation/use-cases/backupConfiguration/README.md) | [Tests](../../../implementation/use-cases/backupConfiguration/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/backupConfiguration/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| BackupConfigurationView | boundary | The page that the actor uses. |
| BackupConfigurationController | control | Copies the configuration to and from a backup. |
| Configuration | entity | The settings of Autograder in one activity: whether it is on, the grade to assign and the time to wait. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `findByActivity` returns nothing. |

## Collaboration

![Collaboration](./collaboration.svg)
