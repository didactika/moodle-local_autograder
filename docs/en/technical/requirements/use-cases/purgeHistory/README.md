---
id: UC-010
name: purgeHistory
title: Delete the old history
actor: Scheduler
package: Upkeep
status: draft
origin: code
sourceOfTruth: code
requirement: RF-010
includes:
extends:
entryPoints:
interface: api
---

# UC-010 Delete the old history

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/purgeHistory/README.md) | [Design](../../../design/use-cases/purgeHistory/README.md) | [Implementation](../../../implementation/use-cases/purgeHistory/README.md) | [Tests](../../../implementation/use-cases/purgeHistory/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Scheduler |
| Package | Upkeep |
| Goal | Keep no more history than the site wants. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-010 |
| Domain entities | Decision, GradeLog, SitePolicy |

## Context

The task runs every day at 3:30. **Keep history for (days)** is 120 after the installation.

How it is done: [Privacy and backup](page:reference/privacy).

## Preconditions

- Cron runs.

## Postconditions

- Success: No settled decision or log line is older than the days to keep.
- Failure: The next run goes on.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Starts the task. | Reads the days to keep. |
| 2 |  | Deletes the settled decisions and the log lines older than that. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | The setting is 0. | Keeps everything. | Step 0 |
| A2 | 2 | There are more than 50,000 rows of one kind. | Deletes 50,000 and leaves the rest for the next day. | Step 0 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-009 | Settled decisions and log lines older than the days to keep are deleted every day. With 0 days, everything is kept. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
