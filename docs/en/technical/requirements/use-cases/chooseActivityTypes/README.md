---
id: UC-002
name: chooseActivityTypes
title: Choose the activity types
actor: Administrator
package: Site
status: draft
origin: code
sourceOfTruth: code
requirement: RF-002
includes:
extends:
entryPoints:
interface: screens
---

# UC-002 Choose the activity types

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/chooseActivityTypes/README.md) | [Design](../../../design/use-cases/chooseActivityTypes/README.md) | [Implementation](../../../implementation/use-cases/chooseActivityTypes/README.md) | [Tests](../../../implementation/use-cases/chooseActivityTypes/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Administrator |
| Package | Site settings |
| Goal | Decide in which activity types the teachers can use Autograder. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-002 |
| Domain entities | ActivityType, Configuration, Decision |

## Context

The page **Activity types** lists the types that qualify, with what Autograder reads in each and a switch. Assignments, forums and quizzes are on after the installation.

How it is done: [Choose the activity types](page:guides/administrators/choose-activity-types).

## Preconditions

- The administrator has `local/autograder:manage`.

## Postconditions

- Success: The type is on or off, and its activities follow it.
- Failure: The type keeps the state it had.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Opens **Activity types**. | Lists the types that qualify. |
| 2 | Turns on the switch of a type. | Saves it and decides again the students of the activities of that type that have Autograder on. |
| 3 |  | Says that the type is on. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 2 | The administrator turns the switch off. | Hides the section in the activities of the type and cancels their pending decisions. Each activity keeps its configuration. | Step 3 |
| A2 | 2 | The type does not qualify. | Refuses it. | Step 0 |
| A3 | 2 | The change cannot be saved. | Puts the switch back and shows the error. | Step 2 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-007 | Turning Autograder off in an activity, or its type off in the site, cancels the pending decisions. Turning it on decides every student again. |
| RN-010 | An activity type qualifies when it has a grade and either declares that its purpose is assessment or defines the capability `mod/<type>:grade`. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
