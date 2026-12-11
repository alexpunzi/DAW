-- Cambios en la base de datos pibd para la práctica 10.
-- Ejecutar UNA VEZ en phpMyAdmin (pestaña SQL) con la base de datos pibd seleccionada,
-- después de importar pibd.sql.

-- 1) La contraseña de juana estaba en texto plano ('1234'). Se guarda cifrada con password_hash().
--    La contraseña sigue siendo 1234.
--    (Aunque no se ejecute, la aplicación cifra la contraseña la primera vez que juana inicia sesión.)
UPDATE usuarios
SET Clave = '$2y$10$YBQ.FVqv66h39o4BAPz.feGaacks60rJu1rRdFbYNxlOFRJYxWl1i'
WHERE IdUsuario = 1;

-- 2) El email identifica al usuario en el login: no puede haber dos usuarios con el mismo email.
ALTER TABLE usuarios ADD UNIQUE KEY Email (Email);
