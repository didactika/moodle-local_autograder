---
id: UC-013
name: deletePersonalData
title: Delete the data of people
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

# UC-013 Delete the data of people

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/deletePersonalData/README.md) | [Design](../../../design/use-cases/deletePersonalData/README.md) | [Implementation](../../../implementation/use-cases/deletePersonalData/README.md) | [Tests](../../../implementation/use-cases/deletePersonalData/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Administrator |
| Package | Data of the site |
| Goal | Answer a request to delete the data that Autograder keeps about someone. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-012 |
| Domain entities | Decision, GradeLog, Configuration |

## Context

It is part of the data requests of Moodle, and of the deletion of the data that is past its retention.

How it is done: [Privacy and backup](page:reference/privacy).

## Preconditions

- There is an approved request to delete the data of the person.

## Postconditions

- Success: Nothing of the plugin names the person.
- Failure: The request stays open.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Approves the request. | Removes the tasks of the decisions of the person. |
| 2 |  | Deletes the decisions and the log of the person. |
| 3 |  | Takes their name off the grades they signed and the settings they saved. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | The data of a whole activity is deleted. | Deletes its decisions, its log and its configuration. | Step 0 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-015 | A privacy request exports and deletes the decisions and the log of a person. The grades they signed for others stay, without their name. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
