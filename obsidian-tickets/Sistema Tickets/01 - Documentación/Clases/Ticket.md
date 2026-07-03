# Ticket

## Ubicacion

`classes/Ticket.php`

## Responsabilidad

Gestionar toda la logica relacionada con tickets de soporte.

## Metodos

| Metodo | Descripcion |
|--------|-------------|
| `getAll(filters)` | Obtiene tickets con filtros opcionales |
| `getById(id)` | Obtiene un ticket por su ID |
| `create(data)` | Crea un nuevo ticket |
| `update(id, data)` | Actualiza un ticket existente |
| `changeStatus(id, estado, userId, observacion)` | Cambia el estado de un ticket |
| `getStats()` | Estadisticas generales de tickets |
| `getStatsByTechnician(userId)` | Estadisticas filtradas por tecnico |
| `getLatest(limit)` | Ultimos tickets creados |
| `getLatestByTechnician(userId, limit)` | Ultimos tickets de un tecnico |
| `validateStatusChange(actual, nuevo, perfil)` | Valida un cambio de estado |
| `validateCreateData(data)` | Valida los datos de creacion |

## Dependencias

- [[01 - Documentacion/Clases/Database|Database]]
- [[01 - Documentacion/Clases/History|History]]

## Flujo de creacion

1. Se reciben los datos del formulario.
2. Se validan mediante `validateCreateData()`.
3. Se ejecuta `create()` que inserta el ticket en la base de datos.
4. Automaticamente se registra un evento en el historial mediante [[01 - Documentacion/Clases/History|History]].
5. Se redirige a la vista del ticket creado.
