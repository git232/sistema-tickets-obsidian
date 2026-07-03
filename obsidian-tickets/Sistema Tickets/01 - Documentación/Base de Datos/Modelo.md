# Modelo de Base de Datos

## Tablas principales

- `users` - Usuarios del sistema
- `clientes` - Clientes
- `tickets` - Tickets de soporte
- `historial_tickets` - Historial de cambios

## Relaciones

- Un cliente puede tener muchos tickets.
- Un ticket pertenece a un unico cliente.
- Un ticket puede tener un tecnico asignado.
- Un ticket tiene muchos registros de historial.
- Un usuario puede crear muchos tickets.
- Un usuario puede registrar muchos eventos de historial.

## Diagrama conceptual

```
Clientes --< Tickets >-- Usuarios (creador)
               |
               |
               +--< Historial >-- Usuarios (actor)
```

Donde `--<` representa una relacion "uno a muchos".
