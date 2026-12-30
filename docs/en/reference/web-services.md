---
title: Web services
summary: The functions that the pages of the plugin use.
order: 40
---

The settings pages use these functions, over AJAX. They need a session of Moodle and are not made for other systems.

| Function | Type | Capability | What it does |
|---|---|---|---|
| `local_autograder_search_graders` | read | `moodle/site:config` | Searches the users who can be the fallback grader |
| `local_autograder_set_module_type` | write | `local/autograder:manage` | Turns an activity type on or off |

## `local_autograder_search_graders`

It takes `query`, the text to search in the name. It returns up to 30 users, each with `id` and `name`. Site administrators and users without a role that can grade are never in the list.

## `local_autograder_set_module_type`

It takes `modname`, the name of the activity type, and `enabled`. It returns both with the state that was saved. A type that cannot use Autograder is refused with `invalid_parameter_exception`.
