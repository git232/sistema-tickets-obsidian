# tickets

| Campo | Tipo | Descripcion |
|-------|------|-------------|
| id | INT (PK) | Identificador unico |
| titulo | VARCHAR(200) | Titulo del ticket |
| descripcion | TEXT | Descripcion del problema |
| estado | ENUM('abierto','en_proceso','cerrado') | Estado actual |
| prioridad | ENUM('baja','media','alta','urgente') | Prioridad |
| cliente_id | INT (FK) | Referencia al cliente |
| tecnico_id | INT (FK) | Tecnico asignado |
| usuario_creo_id | INT (FK) | Usuario que creo el ticket |
| created_at | TIMESTAMP | Fecha de creacion |
| updated_at | TIMESTAMP | Ultima actualizacion |
