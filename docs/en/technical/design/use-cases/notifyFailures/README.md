---
id: UC-008
name: notifyFailures
title: Report the failed grades to the teachers
status: draft
origin: code
sourceOfTruth: code
---

# UC-008 Report the failed grades to the teachers — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/notifyFailures/README.md) | [Analysis](../../../analysis/use-cases/notifyFailures/README.md) | **Design** | [Implementation](../../../implementation/use-cases/notifyFailures/README.md) | [Tests](../../../implementation/use-cases/notifyFailures/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/notifyFailures/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `notify_failures::execute` | task | `classes/task/notify_failures.php:61` |
| `notify_failures::failures_between` | method | `classes/task/notify_failures.php:132` |
| `notify_failures::recipients_for` | method | `classes/task/notify_failures.php:216` |
| `notify_failures::send` | method | `classes/task/notify_failures.php:235` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `local_autograder\task\notify_failures` | `lastnotified` | message `failuredigest`, `lastnotified` | none |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_autograder_decision` | read |
| `config_plugins` (`lastnotified`) | update |
| `notifications` | create, through the messages of Moodle |
