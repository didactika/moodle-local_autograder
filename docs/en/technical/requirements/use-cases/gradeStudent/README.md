---
id: UC-003
name: gradeStudent
title: Grade a student when the date arrives
actor: Scheduler
package: Grading
status: draft
origin: code
sourceOfTruth: code
requirement: RF-003
includes:
extends:
entryPoints:
interface: api
---

# UC-003 Grade a student when the date arrives

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/gradeStudent/README.md) | [Design](../../../design/use-cases/gradeStudent/README.md) | [Implementation](../../../implementation/use-cases/gradeStudent/README.md) | [Tests](../../../implementation/use-cases/gradeStudent/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Scheduler |
| Package | Grading |
| Goal | Give the student the grade that the teacher chose, signed by one of their teachers. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-003 |
| Domain entities | Decision, Configuration, Student, Grader, DueDate, GradeLog |

## Context

Each pending decision has its own task, set for the moment when the grade is due.

How it is done: [When a student is graded](page:concepts/when-a-student-is-graded).

## Preconditions

- The decision is pending and its date has arrived.

## Postconditions

- Success: The grade is in the gradebook, in the name of the grader, and the decision is graded.
- Failure: The decision is failed or cancelled, with its reason in the log.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Starts the task of the decision. | Reads again the activity, its type, its configuration, the student and the date. |
| 2 |  | Chooses who signs. |
| 3 |  | Writes the grade as that teacher, through the activity. |
| 4 |  | Settles the decision and records it. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | The activity, its type or its configuration is gone or off, or the student has left, is no longer a student or has undone the work. | Cancels the decision, with the reason. | Step 0 |
| A2 | 1 | A teacher has already graded the student. | Marks the decision as manual and leaves the grade. | Step 0 |
| A3 | 1 | The date has moved to later. | Moves the decision and its task to the new date. | Step 0 |
| A4 | 2 | No teacher can sign. | Uses the fallback grader; without one, the decision fails. | Step 0 |
| A5 | 3 | Moodle refuses the grade. | Tries once more as the fallback grader; if that fails too, the decision fails. | Step 0 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-001 | A student is graded only after doing the activity: by meeting its completion conditions, leaving out those that ask for a grade, or by handing something in where completion is not tracked. |
| RN-002 | A grade is due at the baseline date plus the time to wait. The baseline is the user override; else the latest group override; else the close date; and without a close date, the moment the student did the activity. An override without a date lifts the close date. |
| RN-003 | A grade given by a teacher always wins: Autograder never overwrites it, and a student already graded is not graded again. |
| RN-004 | The grade is recorded in the name of a teacher of the course who can grade the activity and see the student. The one who shares the most groups is preferred. Without one, or if writing as them fails, the fallback grader signs; without that, the grading fails. |
| RN-005 | When a grade is due, everything is read again: the activity, its type, its configuration, the enrolment, the role, the work of the student and the date. |
| RN-011 | A teacher who opted out is never chosen to sign, but only while the site offers the opt-out. |
| RN-016 | Site administrators never sign a grade, neither as teachers nor as the fallback grader. |
| RN-017 | The result chosen for a rubric or a marking guide is used only while it matches the definition: every criterion answered, with a level or a score that still exists. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
