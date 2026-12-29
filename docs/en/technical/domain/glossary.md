---
id: GLO
status: draft
origin: code
sourceOfTruth: code
---

# Glossary

One term for each meaning, in the interface, in the model and in these pages.

| Term | Meaning | Avoid |
| --- | --- | --- |
| Autograde | To record the grade chosen for an activity when its date arrives. | auto-mark |
| Decision | What Autograder has decided for one student in one activity: wait, grade, cancel or fail. | job |
| Time to wait | The days, hours and minutes between the baseline date and the grade. | delay |
| Baseline date | The date from which the time to wait is counted. | deadline |
| Grader | The teacher in whose name a grade is recorded, or the fallback grader of the site. | reviewer |
| Fallback grader | Who signs when no teacher of the student can. | default teacher |
| Adapter | The class that tells the plugin how one activity type closes, is handed in and is graded. | driver |
| Catch-up | The task that decides every student of an activity when Autograder is turned on. | sync |
