# users

| Campo | Tipo | Descripcion |
|-------|------|-------------|
| id | INT (PK) | Identificador unico |
| username | VARCHAR(50) | Nombre de usuario |
| password | VARCHAR(255) | Hash bcrypt de la contrasena |
| nombre | VARCHAR(100) | Nombre completo |
| email | VARCHAR(100) | Correo electronico |
| perfil | ENUM('admin','tecnico') | Rol del usuario |
| activo | TINYINT(1) | Estado del registro |
| created_at | TIMESTAMP | Fecha de creacion |
