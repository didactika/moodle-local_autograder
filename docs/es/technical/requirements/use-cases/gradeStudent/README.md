---
id: UC-003
name: gradeStudent
title: Calificar a un estudiante cuando llega la fecha
actor: Scheduler
package: Grading
status: draft
origin: code
sourceOfTruth: code
requirement: RF-003
includes:
extends:
entryPoints:
interface: api
---

# UC-003 Calificar a un estudiante cuando llega la fecha

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/gradeStudent/README.md) | [Diseño](../../../design/use-cases/gradeStudent/README.md) | [Implementación](../../../implementation/use-cases/gradeStudent/README.md) | [Pruebas](../../../implementation/use-cases/gradeStudent/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Planificador |
| Paquete | Calificación |
| Objetivo | Dar al estudiante la calificación que eligió el docente, firmada por uno de sus docentes. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-003 |
| Entidades del dominio | Decisión, Configuración, Estudiante, Docente calificador, Fecha de vencimiento, Registro de calificación |

## Contexto

Cada decisión pendiente tiene su propia tarea, fijada para el momento en que vence la calificación.

Cómo se hace: [Cuándo se califica a un estudiante](page:concepts/when-a-student-is-graded).

## Precondiciones

- La decisión está pendiente y ha llegado su fecha.

## Postcondiciones

- Éxito: La calificación está en el libro de calificaciones, a nombre del calificador, y la decisión queda calificada.
- Fallo: La decisión queda fallida o cancelada, con su motivo en el registro.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Inicia la tarea de la decisión. | Lee de nuevo la actividad, su tipo, su configuración, el estudiante y la fecha. |
| 2 |  | Elige quién firma. |
| 3 |  | Escribe la calificación como ese docente, a través de la actividad. |
| 4 |  | Cierra la decisión y lo registra. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | La actividad, su tipo o su configuración ya no están o están desactivados, o el estudiante se ha ido, ha dejado de serlo o ha deshecho el trabajo. | Cancela la decisión, con el motivo. | Paso 0 |
| A2 | 1 | Un docente ya ha calificado al estudiante. | Marca la decisión como manual y deja la calificación. | Paso 0 |
| A3 | 1 | La fecha se ha movido a más tarde. | Mueve la decisión y su tarea a la nueva fecha. | Paso 0 |
| A4 | 2 | Ningún docente puede firmar. | Usa el calificador de reserva; sin él, la decisión falla. | Paso 0 |
| A5 | 3 | Moodle rechaza la calificación. | Lo intenta otra vez como el calificador de reserva; si también falla, la decisión falla. | Paso 0 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-001 | Un estudiante se califica solo después de hacer la actividad: al cumplir sus condiciones de finalización, sin contar las que piden una calificación, o al entregar algo cuando no hay seguimiento de finalización. |
| RN-002 | Una calificación vence en la fecha base más el tiempo de espera. La base es la excepción de usuario; si no, la más tardía de las de grupo; si no, la fecha de cierre; y sin fecha de cierre, el momento en que el estudiante hizo la actividad. Una excepción sin fecha quita la fecha de cierre. |
| RN-003 | Una calificación puesta por un docente siempre gana: Autograder nunca la sobrescribe, y a un estudiante ya calificado no se le vuelve a calificar. |
| RN-004 | La calificación se registra a nombre de un docente del curso que puede calificar la actividad y ver al estudiante. Se prefiere al que comparte más grupos. Sin ninguno, o si falla al escribir a su nombre, firma el calificador de reserva; sin este, la calificación falla. |
| RN-005 | Cuando vence una calificación, todo se lee de nuevo: la actividad, su tipo, su configuración, la matrícula, el rol, el trabajo del estudiante y la fecha. |
| RN-011 | Un docente que se excluyó nunca se elige para firmar, pero solo mientras el sitio ofrezca la exclusión. |
| RN-016 | Los administradores del sitio nunca firman una calificación, ni como docentes ni como calificador de reserva. |
| RN-017 | El resultado elegido en una rúbrica o una guía de evaluación se usa solo mientras coincide con la definición: todos los criterios respondidos, con un nivel o una puntuación que siguen existiendo. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
