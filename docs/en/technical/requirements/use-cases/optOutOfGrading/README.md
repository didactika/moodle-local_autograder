---
id: UC-006
name: optOutOfGrading
title: Ask not to sign automatic grades
actor: Teacher
package: Site
status: draft
origin: code
sourceOfTruth: code
requirement: RF-007
includes:
extends:
entryPoints:
interface: screens
---

# UC-006 Ask not to sign automatic grades

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/optOutOfGrading/README.md) | [Design](../../../design/use-cases/optOutOfGrading/README.md) | [Implementation](../../../implementation/use-cases/optOutOfGrading/README.md) | [Tests](../../../implementation/use-cases/optOutOfGrading/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Teacher |
| Package | Site settings |
| Goal | Keep the name of the teacher out of the automatic grades. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-007 |
| Domain entities | OptOut, SitePolicy, Grader |

## Context

The preferences of the user have the page **Autograder preferences** while the site offers the opt-out.

How it is done: [Keep your name out of automatic grades](page:guides/teachers/teacher-opt-out).

## Preconditions

- The site has **Allow teachers to opt out** turned on.

## Postconditions

- Success: The next grades are signed by another teacher.
- Failure: The preference stays as it was.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Opens **Autograder preferences**. | Shows the checkbox with its value. |
| 2 | Ticks **Never record automatic grades in my name** and saves. | Saves the preference and goes back to the preferences of the user. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | The site does not offer the opt-out. | Hides the link and refuses the page. | Step 0 |
| A2 | 1 | It is the page of another user. | Asks for the capability to edit that profile. | Step 2 |
| A3 | 2 | The teacher unticks the checkbox. | Lets the teacher be chosen again. | Step 0 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-011 | A teacher who opted out is never chosen to sign, but only while the site offers the opt-out. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
