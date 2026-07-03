# Auth

## Ubicacion

`classes/Auth.php`

## Responsabilidad

Gestionar la autenticacion de usuarios, el control de sesiones y la autorizacion basada en roles.

## Metodos

| Metodo | Descripcion |
|--------|-------------|
| `login(username, password)` | Autentica al usuario e inicia sesion |
| `logout()` | Cierra la sesion y destruye los datos |
| `isAuthenticated()` | Verifica si hay una sesion activa |
| `isAdmin()` | Verifica si el usuario es administrador |
| `isTechnician()` | Verifica si el usuario es tecnico |
| `requireAuth()` | Redirige al login si no hay sesion |
| `requireAdmin()` | Redirige si no es administrador |
| `userId()` | Retorna el ID del usuario autenticado |
| `user()` | Retorna los datos del usuario autenticado |
| `setSuccess(message)` | Guarda un mensaje de exito en sesion |
| `setError(message)` | Guarda un mensaje de error en sesion |
| `flashMessages()` | Renderiza y limpia los mensajes flash |

## Dependencias

- [[01 - Documentacion/Clases/Database|Database]]
