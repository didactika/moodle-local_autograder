---
id: UC-015
name: deleteObsoleteData
title: Delete what belongs to nothing any more
actor: System
package: Upkeep
status: draft
origin: code
sourceOfTruth: code
requirement: RF-013
includes:
extends:
entryPoints:
interface: api
---

# UC-015 Delete what belongs to nothing any more

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/deleteObsoleteData/README.md) | [Design](../../../design/use-cases/deleteObsoleteData/README.md) | [Implementation](../../../implementation/use-cases/deleteObsoleteData/README.md) | [Tests](../../../implementation/use-cases/deleteObsoleteData/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | System |
| Package | Upkeep |
| Goal | Leave no data of activities, courses or editions that are over. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-013 |
| Domain entities | Decision, GradeLog, Configuration |

## Context

Moodle announces that an activity or a course is deleted, or that a course is reset.

How it is done: [Privacy and backup](page:reference/privacy).

## Preconditions

- The activity or the course has data of Autograder.

## Postconditions

- Success: No row or task is left behind.
- Failure: Nothing changes.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Announces that an activity is deleted. | Removes the tasks of its decisions. |
| 2 |  | Deletes its decisions, its log and its configuration. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | A course is deleted. | Deletes the same of every activity of the course. | Step 0 |
| A2 | 1 | A course is reset. | Deletes the decisions and the log, keeps the configuration and decides every student again. | Step 0 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-018 | Deleting an activity or a course deletes its decisions, its log and its configuration. Resetting a course keeps the configuration. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
