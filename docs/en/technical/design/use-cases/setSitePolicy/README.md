---
id: UC-007
name: setSitePolicy
title: Set who signs and what is kept
status: draft
origin: code
sourceOfTruth: code
---

# UC-007 Set who signs and what is kept — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/setSitePolicy/README.md) | [Analysis](../../../analysis/use-cases/setSitePolicy/README.md) | **Design** | [Implementation](../../../implementation/use-cases/setSitePolicy/README.md) | [Tests](../../../implementation/use-cases/setSitePolicy/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/setSitePolicy/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `settings.php` | settings page | `settings.php:44` |
| `fallback_grader_setting` | setting | `classes/local/config/fallback_grader_setting.php:46` |
| `search_graders::execute` | web service | `classes/external/search_graders.php:77` |
| `grader_search::search` | method | `classes/local/config/grader_search.php:57` |
| `notify_failures::setting_changed` | method | `classes/task/notify_failures.php:115` |
| `local_autograder/grader_search` | script | `amd/src/grader_search.js:41` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `local_autograder_search_graders` | `query` | `id`, `name`; 30 at most | `moodle/site:config` is missing |
| `fallback_grader_setting::write_setting(mixed)` | user id, or 0 | empty text | `setting:fallback_grader_ineligible` |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `config_plugins` | update |
| `role_assignments`, `role_capabilities`, `user` | read |
