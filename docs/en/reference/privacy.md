---
title: Privacy and backup
summary: What the plugin keeps about people, when it is deleted and what a backup carries.
order: 30
---

## What is kept

| Data | Why |
|---|---|
| The decision of each student in each activity: status, dates, grade, who signed it and why it failed | To grade on time and only once |
| A line for each grading, failure or cancellation, with the student and who signed | To know what happened |
| Who last changed the settings of an activity | To know who configured it |
| The preference of the teachers who asked not to sign | To respect it |

## What leaves the site

Nothing. The plugin does not send data to external services.

## When it is deleted

- The finished decisions and the history, after the days of **Keep history for (days)**, 120 at first.
- Everything of an activity or a course, when it is deleted.
- The decisions and the history of a course, when it is reset.
- What belongs to a person, with a privacy request of Moodle. The grades that they signed for others stay, without their name in the records of Autograder.

The privacy requests can also export all of it.

## Backup and restore

A backup carries the settings of Autograder in each activity, with the result of the rubric or the marking guide. It never carries decisions or history. The same happens when an activity is duplicated or a course is imported.

After a restore, the students are decided again. Autograder is restored off if the result does not match the rubric or the marking guide, and is not restored if the site does not allow the type.
