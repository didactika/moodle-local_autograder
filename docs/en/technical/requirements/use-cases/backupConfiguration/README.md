---
id: UC-011
name: backupConfiguration
title: Include the configuration in a backup
actor: Teacher
package: SiteData
status: draft
origin: code
sourceOfTruth: code
requirement: RF-011
includes:
extends:
entryPoints:
interface: screens
---

# UC-011 Include the configuration in a backup

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/backupConfiguration/README.md) | [Design](../../../design/use-cases/backupConfiguration/README.md) | [Implementation](../../../implementation/use-cases/backupConfiguration/README.md) | [Tests](../../../implementation/use-cases/backupConfiguration/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Teacher |
| Package | Data of the site |
| Goal | Keep the Autograder settings with the activity. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-011 |
| Domain entities | Configuration |

## Context

It is part of the backup of Moodle, and also of duplicating an activity and of importing a course.

How it is done: [Privacy and backup](page:reference/privacy).

## Preconditions

- The teacher can back up the course or the activity.

## Postconditions

- Success: The backup has the settings of each activity.
- Failure: Moodle says why the backup failed.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects **Perform backup**. | Copies the activities of the course. |
| 2 |  | Adds the Autograder settings of each one. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 2 | The activity never had Autograder settings. | Adds nothing. | Step 0 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-014 | A course backup carries the configuration, never the decisions or the log. It is restored on only if there is something to grade with, and the students are then decided again. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
