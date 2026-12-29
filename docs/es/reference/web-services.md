---
title: Servicios web
summary: La función que usan las páginas del plugin.
order: 40
---

La página de ajustes usa esta función, por AJAX. Necesita una sesión de Moodle y no está pensada para otros sistemas.

| Función | Tipo | Capacidad | Qué hace |
|---|---|---|---|
| `local_autograder_search_graders` | lectura | `moodle/site:config` | Busca los usuarios que pueden ser el calificador de reserva |

## `local_autograder_search_graders`

Recibe `query`, el texto que se busca en el nombre. Devuelve hasta 30 usuarios, cada uno con `id` y `name`. Los administradores del sitio y los usuarios sin un rol que pueda calificar nunca están en la lista.
