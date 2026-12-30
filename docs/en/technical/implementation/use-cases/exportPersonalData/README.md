---
id: UC-012
name: exportPersonalData
title: Export the data of a person
status: draft
origin: code
sourceOfTruth: code
---

# UC-012 Export the data of a person — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/exportPersonalData/README.md) | [Analysis](../../../analysis/use-cases/exportPersonalData/README.md) | [Design](../../../design/use-cases/exportPersonalData/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/exportPersonalData/README.md#tests) |

Design: [README](../../../design/use-cases/exportPersonalData/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `provider::get_metadata` | method | `classes/privacy/provider.php:53` | yes |
| `provider::get_contexts_for_userid` | method | `classes/privacy/provider.php:111` | yes |
| `provider::export_user_data` | method | `classes/privacy/provider.php:195` | yes |
| `provider::export_user_preferences` | method | `classes/privacy/provider.php:285` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| The activities of the person are found | main flow, step 1 | `tests/privacy/provider_test.php:102` | passing |
| The data of the person is exported | main flow, step 2 | `tests/privacy/provider_test.php:130` | passing |
| The export keeps every decision that a teacher signed | RN-015 | `tests/privacy/provider_test.php:158` | passing |
| The opt-out is exported | main flow, step 3 | `tests/privacy/provider_test.php:257` | passing |
| No automated test | A1 |  | not run |
