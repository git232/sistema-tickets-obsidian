# ADR-002: Organizacion del proyecto

## Contexto

Se necesita una estructura de carpetas que sea clara y mantenible sin recurrir a frameworks.

## Decision

Se organiza el proyecto en las siguientes carpetas:

| Carpeta | Proposito |
|---------|-----------|
| `config/` | Configuracion y constantes |
| `classes/` | Logica de negocio en clases PHP |
| `includes/` | Fragmentos reutilizables de la interfaz |
| `pages/` | Paginas del sistema |
| `sql/` | Scripts de base de datos |
| `assets/` | Archivos estaticos (CSS, JS) |

## Consecuencias

- Separacion clara entre logica y presentacion.
- No requiere un cargador automatico complejo.
- Facil de entender para desarrolladores sin experiencia en frameworks.
- Escalable para proyectos pequenos y medianos.
