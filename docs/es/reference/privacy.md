---
title: Privacidad y copias de seguridad
summary: Qué guarda el plugin de las personas, cuándo se borra y qué lleva una copia de seguridad.
order: 30
---

## Qué se guarda

| Dato | Para qué |
|---|---|
| La decisión de cada estudiante en cada actividad: estado, fechas, calificación, quién la firmó y por qué falló | Calificar a tiempo y una sola vez |
| Una línea por cada calificación, fallo o cancelación, con el estudiante y quién firmó | Saber qué ocurrió |
| Quién cambió por última vez los ajustes de una actividad | Saber quién la configuró |
| La preferencia de los docentes que pidieron no firmar | Respetarla |

## Qué sale del sitio

Nada. El plugin no envía datos a servicios externos.

## Cuándo se borra

- Las decisiones terminadas y el historial, pasados los días de **Conservar el historial durante (días)**, 120 al principio.
- Todo lo de una actividad o un curso, cuando se borra.
- Las decisiones y el historial de un curso, cuando se reinicia.
- Lo de una persona, con una solicitud de privacidad de Moodle. Las calificaciones que firmó a otros se quedan, sin su nombre en los registros de Autograder.

Las solicitudes de privacidad también pueden exportarlo todo.

## Copia de seguridad y restauración

Una copia de seguridad lleva los ajustes de Autograder de cada actividad, con el resultado de la rúbrica o la guía de evaluación. Nunca lleva decisiones ni historial. Lo mismo ocurre al duplicar una actividad o importar un curso.

Tras una restauración, se decide de nuevo a los estudiantes. Autograder se restaura desactivado si el resultado no coincide con la rúbrica o la guía de evaluación, y no se restaura si el sitio no permite el tipo.
