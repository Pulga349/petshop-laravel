-- Script de inicialización ejecutado por el contenedor MySQL la primera vez.
-- Crea el usuario de aplicación con permisos LIMITADOS (solo DML) sobre la base petshop.
-- Las migraciones (DDL) se ejecutan como root; la app corre con este usuario de menor privilegio.

CREATE USER IF NOT EXISTS 'petshop_user'@'%' IDENTIFIED BY 'petshop_password';

GRANT SELECT, INSERT, UPDATE, DELETE ON petshop.* TO 'petshop_user'@'%';

FLUSH PRIVILEGES;
