---
id: UC-006
name: optOutOfGrading
title: Ask not to sign automatic grades
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 Ask not to sign automatic grades — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/optOutOfGrading/README.md) | **Analysis** | [Design](../../../design/use-cases/optOutOfGrading/README.md) | [Implementation](../../../implementation/use-cases/optOutOfGrading/README.md) | [Tests](../../../implementation/use-cases/optOutOfGrading/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/optOutOfGrading/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| OptOutOfGradingView | boundary | The page that the actor uses. |
| OptOutController | control | Keeps the wish of a teacher not to sign. |
| SitePolicy | entity | The settings of the site: notices, history, teaching roles, teacher selection, fallback grader and opt-out. |
| OptOut | entity | The wish of a teacher not to have automatic grades recorded in their name. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `isOffered` returns false. |
| A2 | The view checks the capability first. |
| A3 | `savePreference` with the value off. |

## Collaboration

![Collaboration](./collaboration.svg)
