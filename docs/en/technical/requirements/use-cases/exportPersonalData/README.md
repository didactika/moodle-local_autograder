---
id: UC-012
name: exportPersonalData
title: Export the data of a person
actor: Administrator
package: SiteData
status: draft
origin: code
sourceOfTruth: code
requirement: RF-012
includes:
extends:
entryPoints:
interface: screens
---

# UC-012 Export the data of a person

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/exportPersonalData/README.md) | [Design](../../../design/use-cases/exportPersonalData/README.md) | [Implementation](../../../implementation/use-cases/exportPersonalData/README.md) | [Tests](../../../implementation/use-cases/exportPersonalData/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Administrator |
| Package | Data of the site |
| Goal | Answer a request for the data that Autograder keeps about someone. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-012 |
| Domain entities | Decision, GradeLog, Configuration, OptOut |

## Context

It is part of the data requests of Moodle.

How it is done: [Privacy and backup](page:reference/privacy).

## Preconditions

- There is an approved request to export the data of the person.

## Postconditions

- Success: The file has the decisions, the log, the configurations and the preference of the person.
- Failure: The request stays open.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Approves the request. | Finds the activities with data of the person, as a student, as the grader or as who saved the settings. |
| 2 |  | Exports the data of each activity, and whether the grade was signed by the person. |
| 3 |  | Exports the opt-out. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | There is no data of the person. | Adds nothing to the file. | Step 0 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-015 | A privacy request exports and deletes the decisions and the log of a person. The grades they signed for others stay, without their name. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
