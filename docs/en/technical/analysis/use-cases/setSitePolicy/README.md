---
id: UC-007
name: setSitePolicy
title: Set who signs and what is kept
status: draft
origin: code
sourceOfTruth: code
---

# UC-007 Set who signs and what is kept — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/setSitePolicy/README.md) | **Analysis** | [Design](../../../design/use-cases/setSitePolicy/README.md) | [Implementation](../../../implementation/use-cases/setSitePolicy/README.md) | [Tests](../../../implementation/use-cases/setSitePolicy/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/setSitePolicy/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| SetSitePolicyView | boundary | The page that the actor uses. |
| GraderController | control | Chooses who signs the grade of a student. |
| SitePolicyController | control | Keeps the settings of the site. |
| Grader | entity | The teacher in whose name a grade is recorded, or the fallback grader of the site. |
| SitePolicy | entity | The settings of the site: notices, history, teaching roles, teacher selection, fallback grader and opt-out. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `searchGraders` returns the candidates. |
| A2 | `saveSettings` returns the error. |
| A3 | `saveSettings` keeps the moment. |

## Collaboration

![Collaboration](./collaboration.svg)
