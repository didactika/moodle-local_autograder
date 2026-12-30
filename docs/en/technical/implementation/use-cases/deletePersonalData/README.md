---
id: UC-013
name: deletePersonalData
title: Delete the data of people
status: draft
origin: code
sourceOfTruth: code
---

# UC-013 Delete the data of people — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deletePersonalData/README.md) | [Analysis](../../../analysis/use-cases/deletePersonalData/README.md) | [Design](../../../design/use-cases/deletePersonalData/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/deletePersonalData/README.md#tests) |

Design: [README](../../../design/use-cases/deletePersonalData/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `provider::delete_data_for_user` | method | `classes/privacy/provider.php:318` | yes |
| `provider::delete_data_for_users` | method | `classes/privacy/provider.php:334` | yes |
| `provider::delete_data_for_all_users_in_context` | method | `classes/privacy/provider.php:305` | yes |
| `provider::purge_users_in_cm` | method | `classes/privacy/provider.php:373` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Deleting a person leaves the activity configured | main flow | `tests/privacy/provider_test.php:224` | passing |
| Deleting a teacher takes their name off the grades | main flow, step 3, RN-015 | `tests/privacy/provider_test.php:242` | passing |
| Deleting a whole activity empties it | A1 | `tests/privacy/provider_test.php:207` | passing |
