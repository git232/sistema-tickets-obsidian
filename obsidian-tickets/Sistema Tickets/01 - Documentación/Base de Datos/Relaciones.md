# Relaciones

## Esquema de claves foraneas

| Tabla | Columna | Referencia |
|-------|---------|------------|
| tickets | cliente_id | clientes(id) |
| tickets | tecnico_id | users(id) |
| tickets | usuario_creo_id | users(id) |
| historial_tickets | ticket_id | tickets(id) ON DELETE CASCADE |
| historial_tickets | usuario_id | users(id) |

## Reglas de integridad

- Al eliminar un ticket, se elimina su historial en cascada.
- No se puede crear un ticket sin un cliente valido.
- Un tecnico debe ser un usuario con perfil 'tecnico'.
- El historial es de solo lectura una vez creado.
