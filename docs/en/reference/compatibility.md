---
title: Compatibility
summary: Supported Moodle versions, branches and releases, and how to move between them.
order: 50
---

| Moodle | Branch | Releases | PHP |
|---|---|---|---|
| 4.0 to 5.2 | `MOODLE_400_STABLE` | `X.Y.Z-m400` | As Moodle requires |
| 5.3 | `main` | `X.Y.Z-m503` | 8.3 or later |

Both lines do the same. The 5.3 line does not install on 5.2, nor the other one on 5.3.

Use the plugin and the [Autograder report](https://github.com/didactika/moodle-report_autograder) of the same line.

## Moving to Moodle 5.3

When you upgrade Moodle to 5.3, replace the plugin and the report with their `-m503` releases as part of the upgrade. The settings, the decisions and the history are kept.
