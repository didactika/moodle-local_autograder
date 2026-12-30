---
id: UC-009
name: requeueLostGrades
title: Requeue the grades that lost their task
actor: Scheduler
package: Grading
status: draft
origin: code
sourceOfTruth: code
requirement: RF-009
includes:
extends:
entryPoints:
interface: api
---

# UC-009 Requeue the grades that lost their task

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/requeueLostGrades/README.md) | [Design](../../../design/use-cases/requeueLostGrades/README.md) | [Implementation](../../../implementation/use-cases/requeueLostGrades/README.md) | [Tests](../../../implementation/use-cases/requeueLostGrades/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Scheduler |
| Package | Grading |
| Goal | Grade a student even if the task of their decision was lost. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-009 |
| Domain entities | Decision |

## Context

The task runs every 30 minutes.

How it is done: [Troubleshooting](page:guides/troubleshooting).

## Preconditions

- Cron runs.

## Postconditions

- Success: Every decision that is due has a task.
- Failure: The next run looks again.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Starts the task. | Finds the pending decisions that are due and have no task. |
| 2 |  | Queues a new task for each. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | There are none. | Ends. | Step 0 |
| A2 | 2 | There are 500 or more. | Queues 500 and leaves the rest for the next run. | Step 0 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-013 | A pending decision that is due and has lost its task is queued again. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
