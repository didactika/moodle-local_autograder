---
title: Web services
summary: The function that the pages of the plugin use.
order: 40
---

The settings page uses this function, over AJAX. It needs a session of Moodle and is not made for other systems.

| Function | Type | Capability | What it does |
|---|---|---|---|
| `local_autograder_search_graders` | read | `moodle/site:config` | Searches the users who can be the fallback grader |

## `local_autograder_search_graders`

It takes `query`, the text to search in the name. It returns up to 30 users, each with `id` and `name`. Site administrators and users without a role that can grade are never in the list.
