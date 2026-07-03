# Reglas del Proyecto

- No incorporar frameworks (Laravel, Symfony, etc).
- No introducir patrones complejos (Repository, DDD, CQRS).
- Mantener PHP orientado a objetos con clases simples.
- Utilizar consultas preparadas (PDO) para toda interaccion con la base de datos.
- No duplicar logica de negocio entre paginas y clases.
- Mantener Bootstrap como unico framework CSS.
- Respetar la separacion entre clases (logica) y paginas (coordinacion).
- Toda interaccion con la base de datos debe realizarse mediante la clase [[01 - Documentacion/Clases/Database|Database]].
