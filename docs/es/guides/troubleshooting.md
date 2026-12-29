---
title: Solución de problemas
summary: Qué comprobar cuando algo no funciona como esperas.
order: 90
---

Mira primero la fila del estudiante en el [informe de Autograder](page:guides/teachers/review-decisions): tiene el estado, la fecha y, para quien puede ver los fallos, el motivo.

| Síntoma | Causa | Solución |
|---|---|---|
| La sección **Autograder** no está en los ajustes de la actividad | El tipo está desactivado en el sitio, o no tienes `local/autograder:configure` | Pide a un administrador que [active el tipo](page:guides/administrators/choose-activity-types) o que te dé la capacidad |
| Autograder queda desactivado al guardar | No hay resultado para la rúbrica o la guía de evaluación, o no hay una condición que diga quién hizo la actividad | [Elige el resultado](page:guides/teachers/rubrics-and-marking-guides), o añade una condición de finalización |
| Un estudiante que hizo la actividad no se califica | La fecha no ha llegado, o falta una condición de finalización | Mira la fecha de calificación en el informe y la finalización del estudiante |
| La fecha ha pasado y el estudiante sigue pendiente | El cron no se ejecuta | Comprueba el cron. Lo que ha vencido se califica cuando vuelve a ejecutarse, y una calificación que perdió su tarea se encuentra en 30 minutos |
| La calificación falló porque no hay calificador | Ningún docente del estudiante puede calificar la actividad, y no hay calificador de reserva | Da el rol o el grupo a un docente, o [fija un calificador de reserva](page:guides/administrators/choose-who-signs) |
| La calificación falló porque cambió la rúbrica | El resultado ya no coincide con los criterios | [Elige el resultado otra vez](page:guides/teachers/rubrics-and-marking-guides) y guarda la actividad |
| Un cuestionario sigue con la calificación automática tras corregir una pregunta | Otra pregunta espera corrección | Corrígelas todas |
