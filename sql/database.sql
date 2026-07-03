CREATE DATABASE IF NOT EXISTS sistema_tickets DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sistema_tickets;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    perfil ENUM('admin', 'tecnico') NOT NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telefono VARCHAR(20) DEFAULT NULL,
    empresa VARCHAR(150) DEFAULT NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    descripcion TEXT NOT NULL,
    estado ENUM('abierto', 'en_proceso', 'cerrado') NOT NULL DEFAULT 'abierto',
    prioridad ENUM('baja', 'media', 'alta', 'urgente') NOT NULL DEFAULT 'media',
    cliente_id INT NOT NULL,
    tecnico_id INT DEFAULT NULL,
    usuario_creo_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id),
    FOREIGN KEY (tecnico_id) REFERENCES users(id),
    FOREIGN KEY (usuario_creo_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE historial_tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ticket_id INT NOT NULL,
    usuario_id INT NOT NULL,
    estado_anterior VARCHAR(20) DEFAULT NULL,
    estado_nuevo VARCHAR(20) NOT NULL,
    observacion TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ticket_id) REFERENCES tickets(id) ON DELETE CASCADE,
    FOREIGN KEY (usuario_id) REFERENCES users(id)
) ENGINE=InnoDB;

INSERT INTO users (username, password, nombre, email, perfil) VALUES
('admin', '$2y$10$ducmoU0S18XIzFkC3E6TdegJdjMpOpTh2IgJkLYtsFzRMTygiOzry', 'Administrador', 'admin@sistema.com', 'admin'),
('tecnico1', '$2y$10$5.Ecf.oRq6f/78Xbq7h8tuIoMC9SHXPNjyQr7Qlqf2ffVH6xiqO/2', 'Carlos Técnico', 'carlos@sistema.com', 'tecnico'),
('tecnico2', '$2y$10$5.Ecf.oRq6f/78Xbq7h8tuIoMC9SHXPNjyQr7Qlqf2ffVH6xiqO/2', 'María Técnico', 'maria@sistema.com', 'tecnico');

INSERT INTO clientes (nombre, email, telefono, empresa) VALUES
('Juan Pérez', 'juan@empresa.com', '555-0101', 'Empresa A'),
('Ana Gómez', 'ana@empresa.com', '555-0102', 'Empresa B'),
('Luis Martínez', 'luis@empresa.com', '555-0103', 'Empresa C'),
('Sofía Ramírez', 'sofia@empresa.com', '555-0104', 'Empresa D');

INSERT INTO tickets (titulo, descripcion, estado, prioridad, cliente_id, tecnico_id, usuario_creo_id) VALUES
('Problema con el correo', 'No puedo enviar correos desde la cuenta corporativa. El servidor rechaza la conexión SMTP.', 'abierto', 'alta', 1, NULL, 1),
('Error en facturación', 'El sistema de facturación muestra un error 500 al intentar generar facturas del mes.', 'en_proceso', 'urgente', 2, 2, 1),
('Solicitud de nuevo usuario', 'Se necesita crear una cuenta de usuario para el nuevo empleado del departamento de ventas.', 'cerrado', 'baja', 3, 3, 1),
('Caída del servidor', 'El servidor de producción no responde desde las 10:00 AM. No se puede acceder a ninguna aplicación.', 'en_proceso', 'urgente', 1, 2, 1),
('Actualizar software contable', 'Solicitud de actualización del sistema contable a la versión 2026.', 'abierto', 'media', 4, NULL, 1);

INSERT INTO historial_tickets (ticket_id, usuario_id, estado_anterior, estado_nuevo, observacion, created_at) VALUES
(2, 1, 'abierto', 'en_proceso', 'Asignado a Carlos Técnico para revisión', '2026-06-30 10:00:00'),
(3, 1, 'abierto', 'en_proceso', 'Se asigna a María Técnico', '2026-06-29 09:00:00'),
(3, 2, 'en_proceso', 'cerrado', 'Usuario creado exitosamente. Ticket resuelto.', '2026-06-30 11:00:00'),
(4, 1, 'abierto', 'en_proceso', 'Se asigna a Carlos Técnico como urgente', '2026-07-01 08:00:00');
