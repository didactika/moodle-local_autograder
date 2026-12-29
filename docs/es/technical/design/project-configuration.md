---
id: CFG
status: draft
origin: code
sourceOfTruth: code
---

# Configuración del proyecto

| Elemento de configuración | Valor |
| --- | --- |
| Lenguaje | PHP 7.4 o posterior, JavaScript, CSS |
| Framework | Moodle 4.0 a 5.2 (`version.php:33`) |
| Persistencia | Base de datos de Moodle, tablas en `db/install.xml:7` |
| Pruebas | PHPUnit |
| Construcción | Grunt de Moodle, para los scripts AMD |
| Integración continua | `.github/workflows/ci.yml` |

## Ajustes del sitio

Están en `settings.php:44` y se describen en [Ajustes y tareas](page:reference/settings).

## Variables de entorno

Ninguna: el plugin solo lee la configuración de Moodle.
