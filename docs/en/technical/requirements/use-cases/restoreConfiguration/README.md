---
id: UC-014
name: restoreConfiguration
title: Restore an activity with its configuration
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

# UC-014 Restore an activity with its configuration

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/restoreConfiguration/README.md) | [Design](../../../design/use-cases/restoreConfiguration/README.md) | [Implementation](../../../implementation/use-cases/restoreConfiguration/README.md) | [Tests](../../../implementation/use-cases/restoreConfiguration/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Teacher |
| Package | Data of the site |
| Goal | Get the Autograder settings back with the activity. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-011 |
| Domain entities | Configuration, Decision, ActivityType |

## Context

It is part of restoring a backup, duplicating an activity and importing a course.

How it is done: [Privacy and backup](page:reference/privacy).

## Preconditions

- The backup has Autograder settings.

## Postconditions

- Success: The activity has its settings and its students are decided again.
- Failure: The activity is restored without Autograder, or with it off.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects **Perform restore**. | Creates the activity. |
| 2 |  | Saves the settings, with the criteria and the levels of the new rubric or guide. |
| 3 |  | Queues the decision of every student. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | The site does not allow the type, or the activity has no grade. | Restores the activity without settings. | Step 0 |
| A2 | 2 | The result of the rubric or the guide does not match the new one. | Saves the settings with Autograder off. | Step 0 |
| A3 | 2 | Autograder was off in the backup. | Saves the settings and queues nothing. | Step 0 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-014 | A course backup carries the configuration, never the decisions or the log. It is restored on only if there is something to grade with, and the students are then decided again. |
| RN-017 | The result chosen for a rubric or a marking guide is used only while it matches the definition: every criterion answered, with a level or a score that still exists. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
