---
id: UC-008
name: notifyFailures
title: Report the failed grades to the teachers
actor: Scheduler
package: Upkeep
status: draft
origin: code
sourceOfTruth: code
requirement: RF-005
includes:
extends:
entryPoints:
interface: api
---

# UC-008 Report the failed grades to the teachers

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/notifyFailures/README.md) | [Design](../../../design/use-cases/notifyFailures/README.md) | [Implementation](../../../implementation/use-cases/notifyFailures/README.md) | [Tests](../../../implementation/use-cases/notifyFailures/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Scheduler |
| Package | Upkeep |
| Goal | Let the teachers know which students could not be graded, and why. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-005 |
| Domain entities | Decision, SitePolicy |

## Context

The task runs on Mondays, between 7:00 and 7:59, and sends one message to each teacher.

How it is done: [Troubleshooting](page:guides/troubleshooting).

## Preconditions

- **Notify teachers of grading failures** is turned on.

## Postconditions

- Success: Each teacher has one message with the activities and the number of students.
- Failure: No message is sent.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Starts the task. | Counts the failures since the last summary, by activity and reason. |
| 2 |  | Finds who can configure Autograder in each activity. |
| 3 |  | Sends one message to each person and keeps the time. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | The setting is off. | Does nothing. | Step 0 |
| A2 | 1 | It is the first time and there is no last summary. | Only keeps the time. | Step 0 |
| A3 | 3 | A teacher has more than 20 activities with failures. | Lists 20 and says how many are left. | Step 3 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-012 | Each failure is told once, grouped by activity, to the people enrolled in the course who can configure Autograder in that activity. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
