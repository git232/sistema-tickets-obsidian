# historial_tickets

| Campo | Tipo | Descripcion |
|-------|------|-------------|
| id | INT (PK) | Identificador unico |
| ticket_id | INT (FK) | Referencia al ticket |
| usuario_id | INT (FK) | Usuario que realizo el cambio |
| estado_anterior | VARCHAR(20) | Estado previo |
| estado_nuevo | VARCHAR(20) | Nuevo estado |
| observacion | TEXT | Comentario adicional |
| created_at | TIMESTAMP | Fecha del cambio |
