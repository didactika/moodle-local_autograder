---
title: Troubleshooting
summary: What to check when something does not work as expected.
order: 90
---

Look at the row of the student in the [Autograder report](page:guides/teachers/review-decisions) first: it has the status, the date and, for those who can see failures, the reason.

| Symptom | Cause | Solution |
|---|---|---|
| The section **Autograder** is not in the settings of the activity | The type is off in the site, or you do not have `local/autograder:configure` | Ask an administrator to [turn the type on](page:guides/administrators/choose-activity-types) or to give you the capability |
| Autograder is off after saving | There is no result for the rubric or the marking guide, or no condition that says who did the activity | [Choose the result](page:guides/teachers/rubrics-and-marking-guides), or add a completion condition |
| A student who did the activity is not graded | The date has not arrived, or a completion condition is missing | Check the grading date in the report and the completion of the student |
| The date has passed and the student is still pending | Cron is not running | Check cron. What is due is graded when it runs again, and a grade that lost its task is found in 30 minutes |
| The grading failed because there is no grader | No teacher of the student can grade the activity, and there is no fallback grader | Give a teacher the role or the group, or [set a fallback grader](page:guides/administrators/choose-who-signs) |
| The grading failed because the rubric changed | The result no longer matches the criteria | [Choose the result again](page:guides/teachers/rubrics-and-marking-guides) and save the activity |
| A quiz still has the automatic grade after marking a question | Another question waits to be marked | Mark all of them |
