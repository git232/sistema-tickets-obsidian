# Client

## Ubicacion

`classes/Client.php`

## Responsabilidad

Gestionar la logica relacionada con clientes.

## Metodos

| Metodo | Descripcion |
|--------|-------------|
| `getAll()` | Obtiene todos los clientes activos |
| `getById(id)` | Obtiene un cliente por su ID |
| `create(data)` | Crea un nuevo cliente |
| `update(id, data)` | Actualiza un cliente existente |
| `getAllWithTicketCount()` | Obtiene clientes con cantidad de tickets |
| `validateData(data)` | Valida los datos del cliente |

## Dependencias

- [[01 - Documentacion/Clases/Database|Database]]
