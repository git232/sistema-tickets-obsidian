# Convenciones

## Codigo

- Una clase tiene una unica responsabilidad.
- No acceder directamente a PDO desde las paginas.
- Los mensajes flash se manejan exclusivamente mediante la clase [[01 - Documentacion/Clases/Auth|Auth]].
- Las validaciones se realizan en metodos estaticos dentro de cada clase.

## Arquitectura

- La pagina recibe la solicitud, llama a la clase y renderiza la vista.
- La clase ejecuta la logica y accede a la base de datos si es necesario.
- La clase [[01 - Documentacion/Clases/History|History]] se utiliza automaticamente desde [[01 - Documentacion/Clases/Ticket|Ticket]].
