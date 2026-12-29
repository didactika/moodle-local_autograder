---
id: UC-001
name: configureAutograder
title: Turn Autograder on in an activity
actor: Teacher
package: Configuration
status: draft
origin: code
sourceOfTruth: code
requirement: RF-001
includes:
extends:
entryPoints:
interface: screens
---

# UC-001 Turn Autograder on in an activity

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/configureAutograder/README.md) | [Design](../../../design/use-cases/configureAutograder/README.md) | [Implementation](../../../implementation/use-cases/configureAutograder/README.md) | [Tests](../../../implementation/use-cases/configureAutograder/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Teacher |
| Package | Configuration |
| Goal | Choose the grade that the students who take part receive, and when. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-001 |
| Domain entities | Configuration, Decision, ActivityType |

## Context

The section **Autograder** is in the settings of the activity, with **Enable Autograder**, **Grade to assign** and the time to wait in **Days**, **Hours** and **Minutes**.

How it is done: [Enable Autograder on an activity](page:guides/teachers/enable-on-an-activity).

## Preconditions

- The teacher has `local/autograder:configure` in the activity.
- The site allows the type of the activity.

## Postconditions

- Success: The configuration is saved and the students who already did the activity have their decision.
- Failure: Nothing is saved, or Autograder stays off with a notice that says why.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Turns on **Enable Autograder** in the settings of the activity. | Shows the grade field that suits the activity: a number, or an item of its scale. |
| 2 | Sets the grade and the time to wait, and saves. | Checks the grade and the time. |
| 3 |  | Saves the configuration and decides every student of the activity. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 2 | The grade or the time is not valid, or the activity has no grade. | Shows the error next to the field. | Step 1 |
| A2 | 2 | The activity uses a rubric or a marking guide with no result chosen. | Leaves Autograder off and links to the page where the result is chosen. | Step 0 |
| A3 | 3 | The type is followed by completion and no condition can be met without a grade. | Saves it off and says why. | Step 0 |
| A4 | 2 | The teacher turns **Enable Autograder** off. | Saves it off and cancels the pending decisions. | Step 0 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-007 | Turning Autograder off in an activity, or its type off in the site, cancels the pending decisions. Turning it on decides every student again. |
| RN-017 | The result chosen for a rubric or a marking guide is used only while it matches the definition: every criterion answered, with a level or a score that still exists. |
| RN-019 | A type without an adapter is followed only through activity completion, with a condition that the student can meet without a grade. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
