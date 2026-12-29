---
title: Servicios web
summary: Las funciones que usan las páginas del plugin.
order: 40
---

Las páginas de ajustes usan estas funciones, por AJAX. Necesitan una sesión de Moodle y no están pensadas para otros sistemas.

| Función | Tipo | Capacidad | Qué hace |
|---|---|---|---|
| `local_autograder_search_graders` | lectura | `moodle/site:config` | Busca los usuarios que pueden ser el calificador de reserva |
| `local_autograder_set_module_type` | escritura | `local/autograder:manage` | Activa o desactiva un tipo de actividad |

## `local_autograder_search_graders`

Recibe `query`, el texto que se busca en el nombre. Devuelve hasta 30 usuarios, cada uno con `id` y `name`. Los administradores del sitio y los usuarios sin un rol que pueda calificar nunca están en la lista.

## `local_autograder_set_module_type`

Recibe `modname`, el nombre del tipo de actividad, y `enabled`. Devuelve los dos con el estado que se guardó. Un tipo que no puede usar Autograder se rechaza con `invalid_parameter_exception`.
