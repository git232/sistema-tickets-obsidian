# Database

## Ubicacion

`classes/Database.php`

## Responsabilidad

Administrar la conexion con MySQL utilizando PDO.

## Patron utilizado

Singleton.

## Metodos

| Metodo | Descripcion |
|--------|-------------|
| `getConnection()` | Retorna la instancia unica de PDO |
| `disconnect()` | Cierra la conexion |

## Relaciones

Utilizada por:

- [[01 - Documentacion/Clases/Auth|Auth]]
- [[01 - Documentacion/Clases/Ticket|Ticket]]
- [[01 - Documentacion/Clases/Client|Client]]
- [[01 - Documentacion/Clases/History|History]]
- [[01 - Documentacion/Clases/User|User]]
