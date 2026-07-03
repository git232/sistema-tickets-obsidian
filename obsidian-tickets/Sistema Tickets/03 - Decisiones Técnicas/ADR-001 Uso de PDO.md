# ADR-001: Uso de PDO para acceso a base de datos

## Contexto

Se necesita una forma segura y confiable de acceder a MySQL desde PHP.

## Decision

Se utiliza PDO con las siguientes caracteristicas:

- Consultas preparadas para prevenir SQL injection.
- Manejo de excepciones mediante `PDO::ERRMODE_EXCEPTION`.
- Modo de fetch asociativo por defecto.
- Emulacion de preparaciones desactivada para usar prepared statements reales.
- Patron Singleton para reutilizar la conexion.

## Consecuencias

- Proteccion contra SQL injection.
- Codigo de base de datos uniforme en todo el proyecto.
- La conexion se abre una sola vez por solicitud.
- No hay dependencia de un ORM externo.
