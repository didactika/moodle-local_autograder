---
id: UC-004
name: reconsiderDecision
title: Reconsider a decision after a change
actor: System
package: Grading
status: draft
origin: code
sourceOfTruth: code
requirement: RF-004
includes:
extends:
entryPoints:
interface: api
---

# UC-004 Reconsider a decision after a change

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/reconsiderDecision/README.md) | [Design](../../../design/use-cases/reconsiderDecision/README.md) | [Implementation](../../../implementation/use-cases/reconsiderDecision/README.md) | [Tests](../../../implementation/use-cases/reconsiderDecision/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | System |
| Package | Grading |
| Goal | Keep each decision in line with what happens in the course. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-004 |
| Domain entities | Decision, Configuration, Student, DueDate, GradeLog |

## Context

Moodle announces hand-ins, completions, grades, overrides, enrolments, groups, roles and changes of an activity.

How it is done: [Review and correct a grade](page:guides/teachers/review-decisions).

## Preconditions

- Autograder is on in the activity.

## Postconditions

- Success: The decision is created, moved or closed, as the change asks.
- Failure: Nothing changes; the grading reads everything again anyway.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Announces what the student did. | Checks that Autograder is on in the activity and that the student can be graded. |
| 2 |  | Works out the date again. |
| 3 |  | Creates the decision or moves it, with its task. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | Autograder is off in the activity. | Does nothing. | Step 0 |
| A2 | 1 | The student left, is no longer a student or has undone the work. | Cancels the pending decision. | Step 0 |
| A3 | 1 | A teacher graded the student. | Marks the decision as manual. If the grade is withdrawn before the date, the decision goes back to pending. | Step 0 |
| A4 | 1 | A quiz that Autograder graded has its own grade now. | Gives the gradebook back to the quiz and records it. | Step 0 |
| A5 | 1 | The dates, the groups or the settings of the activity changed. | Queues the recalculation of its pending decisions. | Step 2 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-001 | A student is graded only after doing the activity: by meeting its completion conditions, leaving out those that ask for a grade, or by handing something in where completion is not tracked. |
| RN-002 | A grade is due at the baseline date plus the time to wait. The baseline is the user override; else the latest group override; else the close date; and without a close date, the moment the student did the activity. An override without a date lifts the close date. |
| RN-003 | A grade given by a teacher always wins: Autograder never overwrites it, and a student already graded is not graded again. |
| RN-006 | There is one decision for each student and activity. A graded or manual decision is not planned again; a cancelled or failed one is, if the student qualifies again. |
| RN-008 | A quiz that marks itself keeps its own grade: Autograder grades it only while a question waits to be marked by hand, and gives the gradebook back afterwards. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
