USE gymrat_db;

-- Safe to run if you imported an earlier schema; leaves an existing role column alone.
SET @gymrat_role_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'users'
      AND COLUMN_NAME = 'role'
);

SET @gymrat_role_migration = IF(
    @gymrat_role_exists = 0,
    'ALTER TABLE users ADD COLUMN role ENUM(''admin'', ''staff'', ''member'') NOT NULL DEFAULT ''member'' AFTER auth_provider',
    'SELECT ''users.role already exists'' AS migration_status'
);

PREPARE gymrat_role_statement FROM @gymrat_role_migration;
EXECUTE gymrat_role_statement;
DEALLOCATE PREPARE gymrat_role_statement;
