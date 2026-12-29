USE gymrat_db;

-- Add the account role if the database still has the original schema.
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

-- Add the member contact field safely for an existing users table.
SET @gymrat_phone_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'users'
      AND COLUMN_NAME = 'phone'
);

SET @gymrat_phone_migration = IF(
    @gymrat_phone_exists = 0,
    'ALTER TABLE users ADD COLUMN phone VARCHAR(30) NULL AFTER email',
    'SELECT ''users.phone already exists'' AS migration_status'
);

PREPARE gymrat_phone_statement FROM @gymrat_phone_migration;
EXECUTE gymrat_phone_statement;
DEALLOCATE PREPARE gymrat_phone_statement;
