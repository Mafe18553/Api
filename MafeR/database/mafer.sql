-- =====================================================================
--  MafeR · Ropa deportiva  —  Base de datos MySQL / MariaDB
--  Equivalente a: php artisan migrate --seed
--  Importar en phpMyAdmin (pestaña "Importar") o: mysql -u root < mafer.sql
--  Usuarios demo: admin@mafer.local / vendedor@mafer.local  ·  clave: MafeR123!
-- =====================================================================
CREATE DATABASE IF NOT EXISTS `mafer` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `mafer`;
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `detalle_pedidos`, `pedidos`, `productos`, `categorias`, `clientes`,
  `personal_access_tokens`, `password_reset_tokens`, `users`, `migrations`;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'vendedor',
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `categorias` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(80) NOT NULL,
  `descripcion` text,
  `clima_ideal` varchar(15) NOT NULL DEFAULT 'templado' COMMENT 'frio | templado | calido | lluvia',
  `activa` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categorias_nombre_unique` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `productos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(120) NOT NULL,
  `sku` varchar(40) NOT NULL,
  `descripcion` text,
  `categoria_id` bigint unsigned DEFAULT NULL,
  `talla` varchar(10) DEFAULT NULL,
  `color` varchar(30) DEFAULT NULL,
  `precio_cop` decimal(14,2) NOT NULL,
  `stock` int unsigned NOT NULL DEFAULT 0,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `productos_sku_unique` (`sku`),
  KEY `productos_activo_nombre_index` (`activo`,`nombre`),
  KEY `productos_categoria_id_foreign` (`categoria_id`),
  CONSTRAINT `productos_categoria_id_foreign` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `clientes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(120) NOT NULL,
  `nit_o_cedula` varchar(30) NOT NULL,
  `telefono` varchar(30) NOT NULL,
  `departamento` varchar(100) NOT NULL,
  `ciudad` varchar(100) NOT NULL,
  `direccion` varchar(180) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `clientes_nit_o_cedula_unique` (`nit_o_cedula`),
  KEY `clientes_departamento_ciudad_index` (`departamento`,`ciudad`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pedidos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cliente_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL COMMENT 'vendedor que registró el pedido',
  `estado` varchar(20) NOT NULL DEFAULT 'pendiente' COMMENT 'pendiente | confirmado | despachado | cancelado',
  `total_cop` decimal(14,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pedidos_cliente_id_foreign` (`cliente_id`),
  KEY `pedidos_user_id_created_at_index` (`user_id`,`created_at`),
  KEY `pedidos_estado_index` (`estado`),
  CONSTRAINT `pedidos_cliente_id_foreign` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`),
  CONSTRAINT `pedidos_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `detalle_pedidos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pedido_id` bigint unsigned NOT NULL,
  `producto_id` bigint unsigned NOT NULL,
  `cantidad` int unsigned NOT NULL,
  `precio_unitario` decimal(14,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `detalle_pedidos_pedido_id_foreign` (`pedido_id`),
  KEY `detalle_pedidos_producto_id_foreign` (`producto_id`),
  CONSTRAINT `detalle_pedidos_pedido_id_foreign` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE,
  CONSTRAINT `detalle_pedidos_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
--  Datos de demostración
-- ---------------------------------------------------------------------
INSERT INTO `migrations` (`migration`, `batch`) VALUES
('0001_01_01_000000_create_users_table', 1),
('2026_12_09_000001_create_personal_access_tokens_table', 1),
('2026_12_09_000005_create_categorias_table', 1),
('2026_12_09_000010_create_productos_table', 1),
('2026_12_09_000020_create_clientes_table', 1),
('2026_12_09_000030_create_pedidos_table', 1),
('2026_12_09_000040_create_detalle_pedidos_table', 1);

INSERT INTO `users` (`name`, `email`, `password`, `role`, `activo`, `created_at`, `updated_at`) VALUES
('Administradora MafeR', 'admin@mafer.local', '$2y$12$EZ9ULuTqfCIeEmIER/Eo.OeaR4oAuYGNHh40x0/Tj588XBxqKGTRy', 'admin', 1, '2026-12-13 00:00:00', '2026-12-13 00:00:00'),
('Vendedor Demo', 'vendedor@mafer.local', '$2y$12$EZ9ULuTqfCIeEmIER/Eo.OeaR4oAuYGNHh40x0/Tj588XBxqKGTRy', 'vendedor', 1, '2026-12-13 00:00:00', '2026-12-13 00:00:00');

INSERT INTO `categorias` (`id`, `nombre`, `descripcion`, `clima_ideal`, `activa`, `created_at`, `updated_at`) VALUES
(1, 'Camisetas y tops', 'Camisetas dry-fit y tops deportivos.', 'calido', 1, '2026-12-13 00:00:00', '2026-12-13 00:00:00'),
(2, 'Leggings y licras', 'Leggings de compresión para gimnasio y running.', 'templado', 1, '2026-12-13 00:00:00', '2026-12-13 00:00:00'),
(3, 'Pantalonetas y shorts', 'Pantalonetas y shorts livianos.', 'calido', 1, '2026-12-13 00:00:00', '2026-12-13 00:00:00'),
(4, 'Buzos y chaquetas', 'Buzos con capota y cortavientos para clima frío.', 'frio', 1, '2026-12-13 00:00:00', '2026-12-13 00:00:00'),
(5, 'Impermeables', 'Chaquetas impermeables para entrenar bajo la lluvia.', 'lluvia', 1, '2026-12-13 00:00:00', '2026-12-13 00:00:00'),
(6, 'Accesorios', 'Gorras, medias y complementos deportivos.', 'templado', 1, '2026-12-13 00:00:00', '2026-12-13 00:00:00');

INSERT INTO `productos` (`nombre`, `sku`, `categoria_id`, `talla`, `color`, `descripcion`, `precio_cop`, `stock`, `activo`, `created_at`, `updated_at`) VALUES
('Camiseta dry-fit hombre', 'CAM-001', 1, 'M', 'Negro', 'Camiseta de secado rápido para entrenar.', 49900, 60, 1, '2026-12-13 00:00:00', '2026-12-13 00:00:00'),
('Camiseta dry-fit mujer', 'CAM-002', 1, 'S', 'Fucsia', 'Camiseta liviana y transpirable.', 49900, 55, 1, '2026-12-13 00:00:00', '2026-12-13 00:00:00'),
('Top deportivo alto impacto', 'CAM-003', 1, 'M', 'Negro', 'Top con soporte para entrenamientos intensos.', 42900, 40, 1, '2026-12-13 00:00:00', '2026-12-13 00:00:00'),
('Legging cintura alta compresión', 'LEG-001', 2, 'M', 'Negro', 'Legging de compresión media con cintura alta.', 89900, 50, 1, '2026-12-13 00:00:00', '2026-12-13 00:00:00'),
('Legging estampado', 'LEG-002', 2, 'S', 'Azul', 'Legging con estampado y bolsillo lateral.', 79900, 35, 1, '2026-12-13 00:00:00', '2026-12-13 00:00:00'),
('Pantaloneta running hombre', 'PAN-001', 3, 'L', 'Gris', 'Pantaloneta liviana con bolsillo para llaves.', 54900, 45, 1, '2026-12-13 00:00:00', '2026-12-13 00:00:00'),
('Short ciclista mujer', 'PAN-002', 3, 'M', 'Negro', 'Short ajustado tipo ciclista.', 47900, 38, 1, '2026-12-13 00:00:00', '2026-12-13 00:00:00'),
('Buzo con capota', 'BUZ-001', 4, 'L', 'Gris jaspe', 'Buzo de algodón perchado con capota.', 119900, 30, 1, '2026-12-13 00:00:00', '2026-12-13 00:00:00'),
('Chaqueta cortavientos', 'BUZ-002', 4, 'M', 'Azul', 'Chaqueta ligera cortavientos.', 139900, 25, 1, '2026-12-13 00:00:00', '2026-12-13 00:00:00'),
('Chaqueta impermeable running', 'IMP-001', 5, 'L', 'Amarillo', 'Impermeable con costuras selladas y reflectivos.', 159900, 18, 1, '2026-12-13 00:00:00', '2026-12-13 00:00:00'),
('Gorra deportiva', 'ACC-001', 6, 'Única', 'Negro', 'Gorra ajustable de secado rápido.', 29900, 70, 1, '2026-12-13 00:00:00', '2026-12-13 00:00:00'),
('Medias deportivas x3', 'ACC-002', 6, 'Única', 'Blanco', 'Paquete de tres pares de medias deportivas.', 24900, 90, 1, '2026-12-13 00:00:00', '2026-12-13 00:00:00');

INSERT INTO `clientes` (`nombre`, `nit_o_cedula`, `telefono`, `departamento`, `ciudad`, `direccion`, `created_at`, `updated_at`) VALUES
('Tienda Deportiva El Campeón', '900456789-2', '3001234567', 'Bogotá D.C.', 'Bogotá', 'Carrera 13 # 45-20', '2026-12-13 00:00:00', '2026-12-13 00:00:00'),
('Gimnasio Fit Zone', '901234567-8', '3109876543', 'Antioquia', 'Medellín', 'Calle 10 # 34-15', '2026-12-13 00:00:00', '2026-12-13 00:00:00'),
('Boutique Active Girl', '1023456789', '3205551234', 'Valle del Cauca', 'Cali', 'Avenida 6N # 25-40', '2026-12-13 00:00:00', '2026-12-13 00:00:00');

-- ---------------------------------------------------------------------
--  Consultas de ejemplo
-- ---------------------------------------------------------------------
-- Catálogo con categoría:
--   SELECT p.sku, p.nombre, c.nombre AS categoria, p.talla, p.color, p.precio_cop, p.stock
--   FROM productos p LEFT JOIN categorias c ON c.id = p.categoria_id ORDER BY c.nombre, p.nombre;
-- Valor del inventario:
--   SELECT SUM(precio_cop * stock) AS valor_inventario_cop FROM productos WHERE activo = 1;
-- Productos con poco stock:
--   SELECT sku, nombre, stock FROM productos WHERE activo = 1 AND stock <= 30 ORDER BY stock;
