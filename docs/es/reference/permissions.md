---
title: Permisos
summary: Las capacidades del plugin y los roles que las tienen por defecto.
order: 20
---

| Capacidad | Nombre | Contexto | Roles por defecto | Qué permite |
|---|---|---|---|---|
| `local/autograder:configure` | Activar o desactivar Autograder en una actividad | Actividad | Profesor, Gestor | Ver la sección **Autograder** de una actividad, cambiarla y elegir el resultado de la rúbrica o la guía de evaluación. También decide quién recibe el resumen semanal |
| `local/autograder:manage` | Gestionar los ajustes de Autograder de todo el sitio | Sistema | Gestor | Elegir los [tipos de actividad](page:guides/administrators/choose-activity-types) |

El resto de los ajustes necesita `moodle/site:config`, como en todos los plugins.

Autograder no tiene ninguna capacidad para decidir quién firma. Pide la que califica la actividad, `mod/<tipo>:grade` o, si el tipo no la tiene, `moodle/grade:edit`. Con grupos separados, `moodle/site:accessallgroups` permite que un docente firme para los estudiantes de todos los grupos.
