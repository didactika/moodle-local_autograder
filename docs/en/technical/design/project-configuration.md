---
id: CFG
status: draft
origin: code
sourceOfTruth: code
---

# Project configuration

| Item | Value |
| --- | --- |
| Language | PHP 8.3 or later, TypeScript, SCSS |
| Framework | Moodle 5.3 (`version.php:33`) |
| Persistence | Database of Moodle, tables in `db/install.xml:7` |
| Tests | PHPUnit, Behat |
| Build | The React and SCSS build of Moodle |
| Continuous integration | `.github/workflows/ci.yml` |

## Site settings

They are in `settings.php:44` and described in [Settings and tasks](page:reference/settings).

## Environment variables

None: the plugin only reads the configuration of Moodle.
