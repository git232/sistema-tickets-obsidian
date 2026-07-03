# History

## Ubicacion

`classes/History.php`

## Responsabilidad

Registrar y consultar el historial de cambios de los tickets.

## Metodos

| Metodo | Descripcion |
|--------|-------------|
| `add(data)` | Registra un nuevo evento en el historial |
| `getByTicket(ticketId)` | Obtiene el historial de un ticket |

## Estructura de un registro

- ticket_id
- usuario_id
- estado_anterior
- estado_nuevo
- observacion
- created_at

## Dependencias

- [[01 - Documentacion/Clases/Database|Database]]
