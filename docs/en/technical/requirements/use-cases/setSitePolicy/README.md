---
id: UC-007
name: setSitePolicy
title: Set who signs and what is kept
actor: Administrator
package: Site
status: draft
origin: code
sourceOfTruth: code
requirement: RF-008
includes:
extends:
entryPoints:
interface: screens
---

# UC-007 Set who signs and what is kept

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/setSitePolicy/README.md) | [Design](../../../design/use-cases/setSitePolicy/README.md) | [Implementation](../../../implementation/use-cases/setSitePolicy/README.md) | [Tests](../../../implementation/use-cases/setSitePolicy/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Administrator |
| Package | Site settings |
| Goal | Set the rules that every activity follows. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-008 |
| Domain entities | SitePolicy, Grader, OptOut |

## Context

The settings of the plugin have two tabs: **General**, with the notices and the history, and **Teachers**, with who signs the grades.

How it is done: [Choose who signs the grades](page:guides/administrators/choose-who-signs).

## Preconditions

- The administrator can change the settings of the site.

## Postconditions

- Success: The next grades follow the new policy.
- Failure: The setting that is not valid keeps its value.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Opens the settings of Autograder. | Shows the tabs **General** and **Teachers**. |
| 2 | Changes **Teaching roles**, **Teacher selection** or **Fallback grader** and saves. | Checks and saves the settings. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 2 | The administrator types a name in **Fallback grader**. | Offers up to 30 users with a role that can grade. | Step 2 |
| A2 | 2 | The fallback grader is a site administrator or has no role that can grade. | Refuses it and keeps the one it had. | Step 2 |
| A3 | 2 | The administrator turns on **Notify teachers of grading failures**. | Counts the failures from that moment on. | Step 0 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-004 | The grade is recorded in the name of a teacher of the course who can grade the activity and see the student. The one who shares the most groups is preferred. Without one, or if writing as them fails, the fallback grader signs; without that, the grading fails. |
| RN-009 | Settled decisions and log lines older than the days to keep are deleted every day. With 0 days, everything is kept. |
| RN-011 | A teacher who opted out is never chosen to sign, but only while the site offers the opt-out. |
| RN-012 | Each failure is told once, grouped by activity, to the people enrolled in the course who can configure Autograder in that activity. |
| RN-016 | Site administrators never sign a grade, neither as teachers nor as the fallback grader. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
