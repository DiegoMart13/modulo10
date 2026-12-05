# Ejercicio 3.1-01: Cookie de sesión de PHP

## Objetivo

Comprobar el funcionamiento de las cookies de sesión de PHP y la protección proporcionada por el atributo HttpOnly.

## Configuración del entorno

El ambiente Docker cuenta con los siguientes parámetros:

```ini
session.cookie_httponly = 1
session.cookie_samesite = "Lax"
session.use_strict_mode = 1
```

## Resultados obtenidos

- PHP inicia correctamente una sesión.
- La cookie existe en el almacenamiento del navegador.
- El atributo HttpOnly se encuentra activado.
- JavaScript no puede acceder al identificador de sesión.

## Conclusión

La configuración HttpOnly protege el identificador de sesión contra su lectura directa mediante JavaScript.

Se conservó la configuración segura del entorno. La configuración no segura se documentó como referencia teórica, sin aplicarla al servidor compartido de prácticas.