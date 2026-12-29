---
id: RSK
status: draft
origin: code
sourceOfTruth: code
---

# Riesgos

Exposición: alta, media o baja. Arquitectura: sí cuando el riesgo puede cambiar la estructura del plugin.

| ID | Riesgo | Exposición | Arquitectura | Mitigación | Casos de uso |
| --- | --- | --- | --- | --- | --- |
| R-001 | El cron no se ejecuta y no se da ninguna calificación. | alta | no | Las guías piden comprobar el cron; lo que ha vencido se califica cuando vuelve a ejecutarse. | gradeStudent, requeueLostGrades |
| R-002 | Una versión de Moodle cambia cómo guarda una actividad una calificación. | alta | sí | Un adaptador por tipo y las pruebas de las versiones admitidas. | gradeStudent |
| R-003 | Una calificación se escribe sobre la de un docente. | media | sí | La calificación se lee de nuevo justo antes de escribir, y hay pruebas que lo cubren. | gradeStudent, reconsiderDecision |
| R-004 | Un curso no tiene a nadie que pueda firmar. | media | no | El calificador de reserva y el resumen semanal de fallos. | gradeStudent, setSitePolicy, notifyFailures |
| R-005 | La rúbrica cambia después de elegir el resultado. | media | no | El resultado se compara con la definición; si no coincide, la calificación falla y lo dice. | chooseAdvancedGrade, gradeStudent |
| R-006 | Las dos líneas del plugin dejan de comportarse igual. | baja | no | Las dos líneas comparten los servicios y sus pruebas. | configureAutograder, chooseActivityTypes |
