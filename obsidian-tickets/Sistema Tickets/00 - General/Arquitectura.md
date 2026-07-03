# Arquitectura

## Tecnologias

- PHP 8
- MySQL
- Bootstrap 5
- PDO

## Estructura del proyecto

```
config/
classes/
includes/
pages/
sql/
index.php
```

Las clases contienen la logica de negocio.

Las paginas unicamente coordinan la interaccion entre la interfaz y las clases.

La conexion a la base de datos se realiza mediante un Singleton utilizando PDO.

## Flujo de datos

1. El usuario realiza una solicitud desde el navegador.
2. La pagina PHP correspondiente procesa la solicitud.
3. La pagina utiliza una clase para ejecutar la logica de negocio.
4. La clase accede a la base de datos mediante PDO.
5. La pagina renderiza la vista utilizando Bootstrap y envia la respuesta.
