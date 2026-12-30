---
id: UC-005
name: chooseAdvancedGrade
title: Choose the result of a rubric or a marking guide
actor: Teacher
package: Configuration
status: draft
origin: code
sourceOfTruth: code
requirement: RF-006
includes:
extends:
entryPoints:
interface: screens
---

# UC-005 Choose the result of a rubric or a marking guide

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/chooseAdvancedGrade/README.md) | [Design](../../../design/use-cases/chooseAdvancedGrade/README.md) | [Implementation](../../../implementation/use-cases/chooseAdvancedGrade/README.md) | [Tests](../../../implementation/use-cases/chooseAdvancedGrade/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Teacher |
| Package | Configuration |
| Goal | Say which levels or scores Autograder gives in each criterion. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-006 |
| Domain entities | Configuration |

## Context

The page **Levels Autograder marks** shows the rubric or the marking guide of the activity, to fill in as when grading a student.

How it is done: [Grade with a rubric or a marking guide](page:guides/teachers/rubrics-and-marking-guides).

## Preconditions

- The teacher has `local/autograder:configure` in the activity.
- The assignment or the forum is saved with a rubric or a marking guide.

## Postconditions

- Success: The result is saved and Autograder can be turned on.
- Failure: The result stays as it was.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Opens the link of the section **Autograder**. | Shows the rubric or the guide, with the result chosen before. |
| 2 | Chooses a level or a score in each criterion and selects **Save what Autograder marks**. | Saves the result and goes back to the settings of the activity. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | The activity does not use a rubric or a marking guide. | Goes back to the settings with a notice. | Step 0 |
| A2 | 1 | The rubric or the guide is not defined. | Goes to the page of Moodle where it is defined. | Step 0 |
| A3 | 2 | A criterion has no answer or a score above its maximum. | Shows the error of the rubric or the guide. | Step 2 |
| A4 | 2 | The teacher cancels. | Goes back to the settings of the activity. | Step 0 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-017 | The result chosen for a rubric or a marking guide is used only while it matches the definition: every criterion answered, with a level or a score that still exists. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
