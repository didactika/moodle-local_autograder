---
id: UC-008
name: notifyFailures
title: Report the failed grades to the teachers
status: draft
origin: code
sourceOfTruth: code
---

# UC-008 Report the failed grades to the teachers — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/notifyFailures/README.md) | [Analysis](../../../analysis/use-cases/notifyFailures/README.md) | [Design](../../../design/use-cases/notifyFailures/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/notifyFailures/README.md#tests) |

Design: [README](../../../design/use-cases/notifyFailures/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `notify_failures::execute` | task | `classes/task/notify_failures.php:61` | yes |
| `notify_failures::failures_between` | method | `classes/task/notify_failures.php:132` | yes |
| `notify_failures::recipients_for` | method | `classes/task/notify_failures.php:216` | yes |
| `notify_failures::send` | method | `classes/task/notify_failures.php:235` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| A teacher hears about a failure in their activity | main flow | `tests/task/notify_failures_test.php:80` | passing |
| Nothing is sent while it is off | A1 | `tests/task/notify_failures_test.php:67` | passing |
| A first run without a count starts one | A2 | `tests/task/notify_failures_test.php:171` | passing |
| Each failure is reported once | RN-012 | `tests/task/notify_failures_test.php:136` | passing |
| The students are not sent it | RN-012 | `tests/task/notify_failures_test.php:118` | passing |
| No automated test | A3 |  | not run |
