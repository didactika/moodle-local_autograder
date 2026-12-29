---
title: Permissions
summary: The capabilities of the plugin and the roles that have them by default.
order: 20
---

| Capability | Name | Context | Default roles | What it allows |
|---|---|---|---|---|
| `local/autograder:configure` | Turn Autograder on or off for an activity | Activity | Teacher, Manager | See the section **Autograder** of an activity, change it and choose the result of the rubric or the marking guide. It also decides who gets the weekly summary |
| `local/autograder:manage` | Manage Autograder site-wide settings | System | Manager | Choose the [activity types](page:guides/administrators/choose-activity-types) |

The rest of the settings needs `moodle/site:config`, as in every plugin.

Autograder has no capability to decide who signs. It asks for the one that grades the activity, `mod/<type>:grade` or, if the type has none, `moodle/grade:edit`. In separate groups, `moodle/site:accessallgroups` lets a teacher sign for the students of every group.
